<?php

namespace Tests\Feature\Api\Jadwal;

use App\Models\Balita;
use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Audit ulang 2026-10-15, kelompok 3: jadwal, sesi, sweeping (J1, J3, J5, J7, J8). */
class JadwalSesiAuditUlangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->posyanduLain = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($this->posyandu->id);
    }

    private function jadwal(array $atribut = []): JadwalPosyandu
    {
        return JadwalPosyandu::create(array_merge([
            'posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => Carbon::today()->toDateString(),
            'status_acc' => 'disetujui', 'status' => 'terjadwal',
        ], $atribut));
    }

    public function test_sweeping_berisi_data_tidak_kembali_jadi_mangkir_setelah_sesi_dibuka_ulang_lalu_ditutup()
    {
        // J1: dulu tutup sesi (paksa / otomatis 23:59) mengubah sweeping yang sudah diukur menjadi mangkir.
        $sesi = $this->jadwal(['status' => 'aktif']);
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => now()->subMonths(10)->toDateString()]);

        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/jadwal-posyandu/close', ['posyandu_id' => $this->posyandu->id])->assertOk();
        $kunjungan = KunjunganBalita::where('balita_id', $balita->id)->firstOrFail();
        $this->assertSame('mangkir', $kunjungan->status_pelayanan);

        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$kunjungan->id}/mulai-sweeping")->assertOk();
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$kunjungan->id}/ukur", ['berat' => 8.5, 'tinggi' => 71, 'cara_ukur' => 'terlentang'])->assertOk();

        // Bidan membuka ulang sesi lalu menutupnya lagi (tanpa paksa: sweeping bukan antrean sesi).
        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/jadwal-posyandu/start', ['posyandu_id' => $this->posyandu->id])->assertOk();
        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/jadwal-posyandu/close', ['posyandu_id' => $this->posyandu->id])->assertOk();

        $kunjungan->refresh();
        $this->assertSame('kunjungan_rumah', $kunjungan->jenis_kunjungan);
        $this->assertSame('antri_meja_3', $kunjungan->status_pelayanan);
        $this->assertEquals(8.5, (float) $kunjungan->berat);
        $this->assertSame(1, KunjunganBalita::where('balita_id', $balita->id)->count());
        $this->assertSame('selesai', $sesi->fresh()->status);
    }

    public function test_buka_sesi_ditolak_bila_sesi_lama_masih_aktif_dan_tutup_memilih_sesi_terbaru()
    {
        // J8: dulu bisa dua sesi aktif sekaligus, dan tutup sesi memakai first() tanpa urutan.
        $lama = $this->jadwal(['tanggal_sesi' => Carbon::today()->subMonth()->toDateString(), 'status' => 'aktif']);
        $hariIni = $this->jadwal();

        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/jadwal-posyandu/start', ['posyandu_id' => $this->posyandu->id])
            ->assertStatus(422)->assertJsonPath('success', false);
        $this->assertSame('terjadwal', $hariIni->fresh()->status);

        // Tutup sesi lama dulu, lalu sesi hari ini bisa dibuka; tutup berikutnya mengenai sesi hari ini.
        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/jadwal-posyandu/close', ['posyandu_id' => $this->posyandu->id])->assertOk();
        $this->assertSame('selesai', $lama->fresh()->status);
        $this->actingAs($this->bidan, 'sanctum')->postJson('/api/v1/jadwal-posyandu/start', ['posyandu_id' => $this->posyandu->id])->assertOk();
        $this->assertSame('aktif', $hariIni->fresh()->status);
    }

    public function test_persetujuan_mpasi_menolak_petugas_gizi_yang_bentrok_di_tanggal_induk()
    {
        // J3: tanggal induk dipindah ke hari yang sama dengan tugas MPASI petugas di posyandu lain.
        $kepala = User::factory()->create(['role' => 'kepala_puskesmas']);
        $gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $tanggal = $this->tanggalTriwulanBerikutnya(12);

        $indukLain = $this->jadwal(['posyandu_id' => $this->posyanduLain->id, 'tanggal_sesi' => $tanggal]);
        $mpasiLain = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $indukLain->id, 'status_acc' => 'disetujui']);
        $mpasiLain->petugas()->attach($gizi->id);

        $induk = $this->jadwal(['tanggal_sesi' => $tanggal]); // seolah sudah dipindah ke tanggal yang sama
        $mpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $induk->id, 'status_acc' => 'menunggu']);
        $mpasi->petugas()->attach($gizi->id);

        $this->actingAs($kepala, 'sanctum')->patchJson("/api/v1/jadwal-mpasi/{$mpasi->id}/approve", ['status_acc' => 'disetujui'])
            ->assertStatus(422);
        $this->assertSame('menunggu', $mpasi->fresh()->status_acc);
    }

    public function test_jadwal_ditolak_tidak_lagi_memakai_petugas()
    {
        // J7
        $koorImunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $nakes = User::factory()->create(['role' => 'nakes']);
        $tanggal = $this->tanggalTriwulanBerikutnya(14);
        $ditolak = $this->jadwal(['posyandu_id' => $this->posyanduLain->id, 'tanggal_sesi' => $tanggal, 'status_acc' => 'ditolak']);
        $ditolak->petugas()->attach($nakes->id);

        $this->actingAs($koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', ['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => $tanggal, 'petugas' => [$nakes->id]])
            ->assertStatus(201);
    }

    public function test_petugas_gizi_tidak_melihat_sesi_induk_bila_mpasinya_belum_disetujui()
    {
        // J5
        $gizi = User::factory()->create(['role' => 'petugas_gizi']);
        $induk = $this->jadwal(['tanggal_sesi' => $this->tanggalTriwulanBerikutnya(9)]);
        $mpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $induk->id, 'status_acc' => 'ditolak']);
        $mpasi->petugas()->attach($gizi->id);

        $ids = collect($this->actingAs($gizi, 'sanctum')->getJson('/api/v1/jadwal-posyandu')->assertOk()->json('data'))->pluck('id');
        $this->assertFalse($ids->contains($induk->id));

        $mpasi->update(['status_acc' => 'disetujui']);
        $ids = collect($this->actingAs($gizi, 'sanctum')->getJson('/api/v1/jadwal-posyandu')->assertOk()->json('data'))->pluck('id');
        $this->assertTrue($ids->contains($induk->id));
    }
}
