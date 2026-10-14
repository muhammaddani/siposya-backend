<?php

namespace Tests\Feature\Api\Pelayanan;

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

/**
 * Integritas sesi & mangkir: buka ulang sesi tidak boleh menghapus data sweeping yang sudah
 * diisi, record mangkir harus di-sweeping dulu sebelum diisi, pembatalan kunjungan hanya untuk
 * check-in hari ini, dan jadwal tidak boleh bertanggal lampau.
 */
class SesiMangkirTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $posyandu;

    private User $bidan;

    private User $kader;

    private User $koorImunisasi;

    private User $kepalaPuskesmas;

    protected function setUp(): void
    {
        parent::setUp();

        $nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($this->posyandu->id);
        $this->koorImunisasi = User::factory()->create(['role' => 'koordinator_imunisasi']);
        $this->kepalaPuskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);
    }

    private function sesi(string $tanggal, string $status, string $acc = 'disetujui'): JadwalPosyandu
    {
        return JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => $tanggal, 'status_acc' => $acc, 'status' => $status]);
    }

    private function kunjungan(JadwalPosyandu $sesi, array $attr): KunjunganBalita
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id]);

        return KunjunganBalita::create(array_merge([
            'balita_id' => $balita->id,
            'jadwal_posyandu_id' => $sesi->id,
            'tgl_kunjungan' => Carbon::parse($sesi->tanggal_sesi)->toDateString(),
        ], $attr));
    }

    // ---------- BE5#9: buka ulang sesi ----------

    public function test_buka_ulang_sesi_tidak_menghapus_sweeping_yang_sudah_diisi()
    {
        $sesi = $this->sesi(Carbon::today()->toDateString(), 'selesai');
        $placeholder = $this->kunjungan($sesi, ['status_pelayanan' => 'mangkir', 'jenis_kunjungan' => null]);
        $sweepingKosong = $this->kunjungan($sesi, ['status_pelayanan' => 'antri_meja_2', 'jenis_kunjungan' => 'kunjungan_rumah']);
        $sweepingTerisi = $this->kunjungan($sesi, [
            'status_pelayanan' => 'antri_meja_3', 'jenis_kunjungan' => 'kunjungan_rumah',
            'berat' => 9.4, 'tinggi' => 75, 'kader_pengukur_id' => $this->kader->id,
        ]);

        $this->actingAs($this->bidan, 'sanctum')
             ->postJson('/api/v1/jadwal-posyandu/start', ['posyandu_id' => $this->posyandu->id])
             ->assertStatus(200);

        // Placeholder buatan sistem tanpa data boleh dihapus (dibuat ulang saat sesi ditutup lagi).
        $this->assertDatabaseMissing('kunjungan_balitas', ['id' => $placeholder->id]);
        $this->assertDatabaseMissing('kunjungan_balitas', ['id' => $sweepingKosong->id]);
        // Sweeping yang sudah berisi pengukuran tetap ada beserta datanya.
        $this->assertDatabaseHas('kunjungan_balitas', ['id' => $sweepingTerisi->id, 'kader_pengukur_id' => $this->kader->id, 'deleted_at' => null]);
        $this->assertEquals(9.4, (float) KunjunganBalita::find($sweepingTerisi->id)->berat);
    }

    // ---------- BE4#6: record mangkir harus di-sweeping dulu ----------

    public function test_langkah_pelayanan_ditolak_untuk_record_mangkir_sebelum_sweeping()
    {
        $sesi = $this->sesi(Carbon::today()->toDateString(), 'selesai');
        $mangkir = $this->kunjungan($sesi, ['status_pelayanan' => 'mangkir', 'jenis_kunjungan' => null]);

        $response = $this->actingAs($this->kader, 'sanctum')
             ->putJson('/api/v1/kunjungan/balita/' . $mangkir->id . '/ukur', ['berat' => 9, 'tinggi' => 75, 'cara_ukur' => 'terlentang']);

        $response->assertStatus(422);
        $this->assertStringContainsString('sweeping', $response->json('message'));
        $this->assertNull(KunjunganBalita::find($mangkir->id)->berat);
    }

    public function test_setelah_mulai_sweeping_record_mangkir_bisa_diukur()
    {
        $sesi = $this->sesi(Carbon::today()->toDateString(), 'selesai');
        $mangkir = $this->kunjungan($sesi, ['status_pelayanan' => 'mangkir', 'jenis_kunjungan' => null]);

        $this->actingAs($this->kader, 'sanctum')->putJson('/api/v1/kunjungan/balita/' . $mangkir->id . '/mulai-sweeping')->assertStatus(200);
        $this->actingAs($this->kader, 'sanctum')
             ->putJson('/api/v1/kunjungan/balita/' . $mangkir->id . '/ukur', ['berat' => 9, 'tinggi' => 75, 'cara_ukur' => 'terlentang'])
             ->assertStatus(200);
    }

    // ---------- BE4#7: pembatalan kunjungan ----------

    public function test_kader_tidak_bisa_membatalkan_kunjungan_sweeping()
    {
        $sesi = $this->sesi(Carbon::today()->toDateString(), 'selesai');
        $sweeping = $this->kunjungan($sesi, ['status_pelayanan' => 'antri_meja_2', 'jenis_kunjungan' => 'kunjungan_rumah']);

        $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/kunjungan/balita/' . $sweeping->id)->assertStatus(422);
        $this->assertDatabaseHas('kunjungan_balitas', ['id' => $sweeping->id, 'deleted_at' => null]);
    }

    public function test_kader_tidak_bisa_membatalkan_check_in_dari_sesi_lampau()
    {
        $sesi = $this->sesi(Carbon::yesterday()->toDateString(), 'aktif');
        $checkIn = $this->kunjungan($sesi, ['status_pelayanan' => 'antri_meja_2', 'jenis_kunjungan' => 'posyandu', 'kader_pendaftaran_id' => $this->kader->id]);

        $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/kunjungan/balita/' . $checkIn->id)->assertStatus(422);
    }

    public function test_kader_bisa_membatalkan_check_in_hari_ini()
    {
        $sesi = $this->sesi(Carbon::today()->toDateString(), 'aktif');
        $checkIn = $this->kunjungan($sesi, ['status_pelayanan' => 'antri_meja_2', 'jenis_kunjungan' => 'posyandu', 'kader_pendaftaran_id' => $this->kader->id]);

        $this->actingAs($this->kader, 'sanctum')->deleteJson('/api/v1/kunjungan/balita/' . $checkIn->id)->assertStatus(200);
        $this->assertSoftDeleted('kunjungan_balitas', ['id' => $checkIn->id]);
    }

    // ---------- BE5#11: jadwal bertanggal lampau ----------

    public function test_jadwal_tidak_bisa_dibuat_dengan_tanggal_lampau()
    {
        $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => Carbon::yesterday()->toDateString(),
            'petugas' => [$this->bidan->id],
        ])->assertStatus(422);
    }

    public function test_jadwal_lampau_tidak_bisa_disetujui()
    {
        $jadwal = $this->sesi(Carbon::yesterday()->toDateString(), 'terjadwal', 'menunggu');
        $jadwal->petugas()->attach($this->bidan->id);

        $this->actingAs($this->kepalaPuskesmas, 'sanctum')
             ->patchJson('/api/v1/jadwal-posyandu/' . $jadwal->id . '/approve', ['status_acc' => 'disetujui'])
             ->assertStatus(422);
    }

    public function test_jadwal_disetujui_yang_kedaluwarsa_bisa_dihapus_dan_diganti_di_bulan_yang_sama()
    {
        // Jadwal disetujui tetapi tidak pernah dibuka dan tanggalnya lewat: sebelumnya macet
        // (tidak bisa dihapus) dan menghalangi jadwal pengganti di bulan yang sama.
        $kemarin = Carbon::yesterday();
        if (! $kemarin->isSameMonth(Carbon::today())) {
            $this->markTestSkipped('Hari ini tanggal 1; tidak ada tanggal lampau di bulan yang sama.');
        }
        $macet = $this->sesi($kemarin->toDateString(), 'terjadwal');

        $this->actingAs($this->koorImunisasi, 'sanctum')->deleteJson('/api/v1/jadwal-posyandu/' . $macet->id)->assertStatus(200);
        $this->assertSoftDeleted('jadwal_posyandus', ['id' => $macet->id]);

        $this->actingAs($this->koorImunisasi, 'sanctum')->postJson('/api/v1/jadwal-posyandu', [
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => Carbon::today()->toDateString(),
            'petugas' => [$this->bidan->id],
        ])->assertStatus(201);
    }

    public function test_jadwal_terjadwal_yang_kedaluwarsa_tidak_muncul_di_sesi_saat_ini()
    {
        $macet = $this->sesi(Carbon::today()->subDays(3)->toDateString(), 'terjadwal');
        $aktifBasi = $this->sesi(Carbon::today()->subDays(40)->toDateString(), 'aktif');

        $ids = collect($this->actingAs($this->bidan, 'sanctum')->getJson('/api/v1/jadwal-posyandu/current')->json('data'))->pluck('id');

        $this->assertNotContains($macet->id, $ids);
        // Sesi aktif yang lupa ditutup tetap tampil agar bisa ditutup.
        $this->assertContains($aktifBasi->id, $ids);
    }

    // ---------- BE5#10: jadwal induk pindah posyandu ----------

    public function test_ganti_posyandu_jadwal_induk_mereset_persetujuan_mpasi()
    {
        $posyanduLain = Posyandu::factory()->create(['nagari_id' => $this->posyandu->nagari_id]);
        $jadwal = $this->sesi(Carbon::today()->addDays(5)->toDateString(), 'terjadwal', 'menunggu');
        $mpasi = JadwalMonitoringMpasi::create(['jadwal_posyandu_id' => $jadwal->id, 'status_acc' => 'disetujui']);

        $this->actingAs($this->koorImunisasi, 'sanctum')->putJson('/api/v1/jadwal-posyandu/' . $jadwal->id, [
            'posyandu_id' => $posyanduLain->id,
            'tanggal_sesi' => Carbon::parse($jadwal->tanggal_sesi)->toDateString(),
            'petugas' => [],
        ])->assertStatus(200);

        $this->assertDatabaseHas('jadwal_monitoring_mpasis', ['id' => $mpasi->id, 'status_acc' => 'menunggu']);
    }
}
