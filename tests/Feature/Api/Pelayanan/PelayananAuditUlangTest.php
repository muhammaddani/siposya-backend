<?php

namespace Tests\Feature\Api\Pelayanan;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Audit ulang 2026-10-15, kelompok 4: pelayanan (P1, P3, P5-P9). */
class PelayananAuditUlangTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => Nagari::factory()->create()->id]);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($this->posyandu->id);
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function sesi(string $tanggal, string $status = 'selesai'): JadwalPosyandu
    {
        return JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => $tanggal, 'status_acc' => 'disetujui', 'status' => $status]);
    }

    private function ibu(): IbuHamil
    {
        return IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'nagari_id' => $this->posyandu->nagari_id]);
    }

    public function test_kunjungan_rumah_ditolak_bila_sasaran_tidak_layak_pada_hari_sweeping()
    {
        // P1: tanggal kegiatan pindah ke hari sweeping, kelayakan dinilai ulang.
        Carbon::setTestNow('2026-10-20 09:00');
        $sesi = $this->sesi('2026-10-03');

        // Nifas: persalinan 3 Sep (hari ke-30 saat sesi), sweeping 20 Okt = hari ke-47.
        $ibuNifas = $this->ibu();
        $kehNifas = Kehamilan::create(['ibu_hamil_id' => $ibuNifas->id, 'kehamilan_ke' => 1, 'hpht' => '2025-12-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-09-03', 'kepemilikan_buku_kia' => 1]);
        $nifas = KunjunganNifas::create(['kehamilan_id' => $kehNifas->id, 'jadwal_posyandu_id' => $sesi->id, 'tanggal_kunjungan' => '2026-10-03', 'status_pelayanan' => 'mangkir']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/nifas/{$nifas->id}/mulai-sweeping")
            ->assertStatus(422)->assertJsonPath('message', 'Masa nifas ibu ini (42 hari pasca-salin) sudah terlewati pada hari ini.');

        // ANC: kehamilan sudah berakhir 10 Okt.
        $ibuAnc = $this->ibu();
        $kehAnc = Kehamilan::create(['ibu_hamil_id' => $ibuAnc->id, 'kehamilan_ke' => 1, 'hpht' => '2026-01-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-10-10', 'kepemilikan_buku_kia' => 1]);
        $anc = KunjunganBumil::create(['ibu_hamil_id' => $ibuAnc->id, 'kehamilan_id' => $kehAnc->id, 'jadwal_posyandu_id' => $sesi->id, 'tanggal_anc' => '2026-10-03', 'status_pelayanan' => 'mangkir']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/bumil/{$anc->id}/mulai-sweeping")->assertStatus(422);

        // Balita: genap 60 bulan di antara sesi dan sweeping.
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => '2021-10-15']);
        $kb = KunjunganBalita::create(['balita_id' => $balita->id, 'jadwal_posyandu_id' => $sesi->id, 'tgl_kunjungan' => '2026-10-03', 'status_pelayanan' => 'mangkir']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$kb->id}/mulai-sweeping")->assertStatus(422);

        // Mangkir bulan lalu.
        $sesiLalu = $this->sesi('2026-09-05');
        $balitaMuda = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => '2025-10-01']);
        $kLalu = KunjunganBalita::create(['balita_id' => $balitaMuda->id, 'jadwal_posyandu_id' => $sesiLalu->id, 'tgl_kunjungan' => '2026-09-05', 'status_pelayanan' => 'mangkir']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$kLalu->id}/mulai-sweeping")
            ->assertStatus(422)->assertJsonPath('message', 'Kunjungan rumah hanya dapat dilakukan untuk sasaran yang tidak hadir di sesi bulan berjalan.');

        // Yang layak tetap bisa.
        $kOk = KunjunganBalita::create(['balita_id' => $balitaMuda->id, 'jadwal_posyandu_id' => $sesi->id, 'tgl_kunjungan' => '2026-10-03', 'status_pelayanan' => 'mangkir']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$kOk->id}/mulai-sweeping")->assertOk();
    }

    public function test_ibu_nifas_hari_ke_42_bisa_check_in()
    {
        // P3: dulu ditolak (diffInDays pecahan + jam) lalu dicatat mangkir.
        Carbon::setTestNow('2026-10-15 09:30');
        $this->sesi('2026-10-15', 'aktif');
        $ibu = $this->ibu();
        Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => '2025-12-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-09-03', 'kepemilikan_buku_kia' => 1]);

        // Tampil di Belum Hadir ...
        $belumHadir = $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/antrean/mangkir')->assertOk()->json('data');
        $this->assertContains($ibu->id, collect($belumHadir['ibu_nifas'] ?? $belumHadir['nifas'] ?? [])->pluck('id')->all());
        // ... dan bisa check-in.
        $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/kunjungan/nifas/check-in', ['id' => $ibu->id])->assertStatus(201);
    }

    public function test_tekanan_darah_harus_sistolik_per_diastolik()
    {
        // P5: "120-80" dulu tersimpan dan kode TD ekspornya kosong tanpa peringatan.
        $sesi = $this->sesi(now()->toDateString(), 'aktif');
        $ibu = $this->ibu();
        $keh = Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => now()->subMonths(4)->toDateString(), 'status' => 'aktif', 'kepemilikan_buku_kia' => 1]);
        $k = KunjunganBumil::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_id' => $keh->id, 'jadwal_posyandu_id' => $sesi->id, 'tanggal_anc' => now()->toDateString(), 'status_pelayanan' => 'antri_meja_4', 'jenis_kunjungan' => 'posyandu']);

        foreach (['120-80', '12080', 'abc'] as $salah) {
            $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/kunjungan/bumil/{$k->id}/tindakan", ['tekanan_darah' => $salah, 'ttd_diterima' => 30])
                ->assertStatus(422)->assertJsonValidationErrors(['tekanan_darah']);
        }
    }

    public function test_sweeping_tidak_berurutan_tetap_selesai_dan_tanggalnya_hari_pengukuran()
    {
        // P6 & P7
        Carbon::setTestNow('2026-10-05 09:00');
        $sesi = $this->sesi('2026-10-03');
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => '2025-10-01']);
        $k = KunjunganBalita::create(['balita_id' => $balita->id, 'jadwal_posyandu_id' => $sesi->id, 'tgl_kunjungan' => '2026-10-03', 'status_pelayanan' => 'mangkir']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/mulai-sweeping")->assertOk();
        $this->assertSame('2026-10-05', Carbon::parse($k->fresh()->tgl_kunjungan)->toDateString());

        // Diukur 12 Okt: tanggal kunjungan rumah ikut menjadi 12 Okt.
        Carbon::setTestNow('2026-10-12 10:00');
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/ukur", ['berat' => 8.4, 'tinggi' => 72, 'cara_ukur' => 'terlentang'])->assertOk();
        $this->assertSame('2026-10-12', Carbon::parse($k->fresh()->tgl_kunjungan)->toDateString());

        // Langkah 3 dilewati, Langkah 4 & 5 diisi: menunggu Langkah 3; setelah diisi -> selesai.
        $tindakan = ['imunisasi' => false, 'checklist_perkembangan_lengkap' => true, 'rujuk' => false];
        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/tindakan", $tindakan)->assertOk();
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/edukasi", ['mt_pangan_lokal' => false, 'mbg' => false, 'kelas_ibu_balita' => false, 'edukasi' => true])->assertOk();
        $this->assertSame('antri_meja_3', $k->fresh()->status_pelayanan);

        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/catat")->assertOk();
        $this->assertSame('selesai', $k->fresh()->status_pelayanan);
    }

    public function test_revisi_lila_bumil_ke_normal_membatalkan_mt_kek()
    {
        // P8
        $sesi = $this->sesi(now()->toDateString(), 'aktif');
        $ibu = $this->ibu();
        $keh = Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => now()->subMonths(4)->toDateString(), 'status' => 'aktif', 'kepemilikan_buku_kia' => 1]);
        $k = KunjunganBumil::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_id' => $keh->id, 'jadwal_posyandu_id' => $sesi->id, 'tanggal_anc' => now()->toDateString(),
            'status_pelayanan' => 'selesai', 'jenis_kunjungan' => 'posyandu', 'lila' => 22, 'mt_bumil_kek' => true, 'berat' => 50]);

        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/bumil/{$k->id}/ukur", ['berat' => 50, 'tinggi' => 155, 'lila' => 25])->assertOk();
        $this->assertFalse((bool) $k->fresh()->mt_bumil_kek);
    }

    public function test_peran_salah_tetap_403_walau_isian_di_luar_batas_umur()
    {
        // Cek peran & urutan langkah dulu, baru aturan umur (dulu umur lebih dulu -> 422 menutupi 403).
        $sesi = $this->sesi(now()->toDateString(), 'aktif');
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => now()->subMonths(30)->toDateString()]);
        $k = KunjunganBalita::create(['balita_id' => $balita->id, 'jadwal_posyandu_id' => $sesi->id, 'tgl_kunjungan' => now()->toDateString(), 'status_pelayanan' => 'antri_meja_5', 'jenis_kunjungan' => 'posyandu']);

        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/edukasi", ['asi_eksklusif' => true, 'mt_pangan_lokal' => false, 'mbg' => false, 'kelas_ibu_balita' => false, 'edukasi' => true])
            ->assertStatus(403);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/edukasi", ['asi_eksklusif' => true, 'mt_pangan_lokal' => false, 'mbg' => false, 'kelas_ibu_balita' => false, 'edukasi' => true])
            ->assertStatus(422)->assertJsonValidationErrors(['asi_eksklusif']);
        $this->assertSame('antri_meja_5', $k->fresh()->status_pelayanan);
    }

    public function test_lila_balita_di_bawah_6_bulan_ditolak()
    {
        // P9
        $sesi = $this->sesi(now()->toDateString(), 'aktif');
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => now()->subMonths(3)->toDateString()]);
        $k = KunjunganBalita::create(['balita_id' => $balita->id, 'jadwal_posyandu_id' => $sesi->id, 'tgl_kunjungan' => now()->toDateString(), 'status_pelayanan' => 'antri_meja_2', 'jenis_kunjungan' => 'posyandu']);

        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/ukur", ['berat' => 6, 'tinggi' => 60, 'cara_ukur' => 'terlentang', 'lila' => 11])
            ->assertStatus(422)->assertJsonValidationErrors(['lila']);
        $this->actingAs($this->kader, 'sanctum')->putJson("/api/v1/kunjungan/balita/{$k->id}/ukur", ['berat' => 6, 'tinggi' => 60, 'cara_ukur' => 'terlentang'])
            ->assertOk();
    }
}
