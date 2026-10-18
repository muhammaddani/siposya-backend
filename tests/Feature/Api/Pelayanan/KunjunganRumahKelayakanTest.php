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

/**
 * Keputusan pengguna 2026-10-15 (aturan A): kelayakan kunjungan rumah dinilai pada tanggal
 * kunjungan rumah. Daftar mangkir membawa info kelayakan (FE menonaktifkan tombol / memberi
 * penanda "hanya bisa hari ini"). Penutupan kehamilan tidak boleh lebih awal dari ANC yang dilayani.
 */
class KunjunganRumahKelayakanTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-10-15 10:00');
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => Nagari::factory()->create()->id]);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->kader->posyandus()->attach($this->posyandu->id);
        $this->bidan = User::factory()->create(['role' => 'bidan']);
        $this->bidan->posyandus()->attach($this->posyandu->id);
        $this->sesi = JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => '2026-10-15', 'status_acc' => 'disetujui', 'status' => 'selesai']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function ibu(): IbuHamil
    {
        return IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'nagari_id' => $this->posyandu->nagari_id]);
    }

    private function mangkirNifas(string $tanggalPersalinan): array
    {
        $ibu = $this->ibu();
        $keh = Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => '2025-12-01', 'status' => 'selesai', 'tanggal_selesai' => $tanggalPersalinan, 'kepemilikan_buku_kia' => 1]);
        KunjunganNifas::create(['kehamilan_id' => $keh->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tanggal_kunjungan' => '2026-10-15', 'status_pelayanan' => 'mangkir']);

        return [$ibu, $keh];
    }

    private function daftarMangkir(): array
    {
        return $this->actingAs($this->kader, 'sanctum')->getJson('/api/v1/antrean/mangkir')->assertOk()->json('data');
    }

    public function test_daftar_mangkir_membawa_info_kelayakan_kunjungan_rumah()
    {
        // Nifas hari ke-42 hari ini: masih bisa, tetapi hanya hari ini.
        [$ibu42] = $this->mangkirNifas('2026-09-03');
        // Balita genap 60 bulan besok (16 Okt): bisa sampai hari ini.
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => '2021-10-16']);
        KunjunganBalita::create(['balita_id' => $balita->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tgl_kunjungan' => '2026-10-15', 'status_pelayanan' => 'mangkir']);
        // Bumil yang sudah melahirkan 12 Okt (tercatat): tidak bisa ANC.
        $ibuLahir = $this->ibu();
        $kehLahir = Kehamilan::create(['ibu_hamil_id' => $ibuLahir->id, 'kehamilan_ke' => 1, 'hpht' => '2026-01-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-10-12', 'kepemilikan_buku_kia' => 1]);
        KunjunganBumil::create(['ibu_hamil_id' => $ibuLahir->id, 'kehamilan_id' => $kehLahir->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tanggal_anc' => '2026-10-15', 'status_pelayanan' => 'mangkir']);

        $data = $this->daftarMangkir();
        $nifas = collect($data['ibu_nifas'])->firstWhere('id', $ibu42->id);
        $this->assertTrue($nifas['bisa_kunjungan_rumah']);
        $this->assertSame('2026-10-15', $nifas['batas_kunjungan_rumah']);

        $anak = collect($data['balita'])->firstWhere('id', $balita->id);
        $this->assertTrue($anak['bisa_kunjungan_rumah']);
        $this->assertSame('2026-10-15', $anak['batas_kunjungan_rumah']);

        $bumil = collect($data['ibu_hamil'])->firstWhere('id', $ibuLahir->id);
        $this->assertFalse($bumil['bisa_kunjungan_rumah']);
        $this->assertStringContainsString('Kehamilan ini sudah berakhir', $bumil['alasan_tidak_bisa_kunjungan_rumah']);

        // Besok: nifas hari ke-43 & anak genap 60 bulan -> tidak bisa, dengan alasan.
        Carbon::setTestNow('2026-10-16 08:00');
        $data = $this->daftarMangkir();
        $this->assertFalse(collect($data['ibu_nifas'])->firstWhere('id', $ibu42->id)['bisa_kunjungan_rumah']);
        $this->assertFalse(collect($data['balita'])->firstWhere('id', $balita->id)['bisa_kunjungan_rumah']);
    }

    public function test_persalinan_tidak_boleh_sebelum_kunjungan_anc_yang_dilayani()
    {
        // Celah: persalinan dicatat belakangan dengan tanggal lebih awal dari ANC yang sudah terjadi.
        $ibu = $this->ibu();
        $keh = Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => '2026-01-01', 'status' => 'aktif', 'kepemilikan_buku_kia' => 1]);
        $sesiLain = JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => '2026-09-12', 'status_acc' => 'disetujui', 'status' => 'selesai']);
        KunjunganBumil::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_id' => $keh->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tanggal_anc' => '2026-10-12', 'status_pelayanan' => 'selesai', 'jenis_kunjungan' => 'kunjungan_rumah']);
        // Mangkir sesudahnya tidak menghalangi (tidak ada pelayanan).
        KunjunganBumil::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_id' => $keh->id, 'jadwal_posyandu_id' => $sesiLain->id, 'tanggal_anc' => '2026-10-14', 'status_pelayanan' => 'mangkir']);
        $data = ['status' => 'selesai', 'persalinan_ke' => 1, 'tempat_persalinan' => 'Puskesmas'];

        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/sasaran/bumil/{$ibu->id}/tutup-kehamilan", $data + ['tanggal_selesai' => '2026-10-10'])
            ->assertStatus(422)->assertJsonPath('message', 'Ada kunjungan ANC tanggal 12 Okt 2026 sesudah tanggal yang diisi. Periksa kembali tanggal persalinan/keguguran, atau minta bidan merevisi kunjungan tersebut.');
        $this->assertSame('aktif', $keh->fresh()->status);

        $this->actingAs($this->bidan, 'sanctum')->putJson("/api/v1/sasaran/bumil/{$ibu->id}/tutup-kehamilan", $data + ['tanggal_selesai' => '2026-10-13'])
            ->assertOk();
    }

    public function test_pendaftaran_bayi_tidak_menutup_kehamilan_bila_ada_anc_sesudah_tanggal_lahir()
    {
        $ibu = $this->ibu();
        $keh = Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => '2026-01-01', 'status' => 'aktif', 'kepemilikan_buku_kia' => 1]);
        KunjunganBumil::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_id' => $keh->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tanggal_anc' => '2026-10-12', 'status_pelayanan' => 'selesai', 'jenis_kunjungan' => 'posyandu']);

        $this->actingAs($this->kader, 'sanctum')->postJson('/api/v1/sasaran/balita', [
            'nik' => '1301021010260001', 'nama_anak' => 'Bayi Uji', 'jenis_kelamin' => 'L', 'tgl_lahir' => '2026-10-10',
            'anak_ke' => 1, 'usia_hamil' => 39, 'berat_lahir' => 3.2, 'nama_ortu' => $ibu->nama_ibu, 'nik_ortu' => $ibu->nik,
            'alamat_lengkap' => 'Jl. Uji', 'posyandu_id' => $this->posyandu->id, 'nagari_id' => $this->posyandu->nagari_id,
            'punya_buku_kia' => true, 'kia_bayi_kecil' => false, 'imd' => true,
        ])->assertStatus(201);

        // Bayi tetap terdaftar, kehamilan dibiarkan aktif untuk diperiksa bidan.
        $this->assertSame('aktif', $keh->fresh()->status);
    }

    public function test_versi_php_kelayakan_kehamilan_sama_dengan_scope()
    {
        $kasus = [
            ['status' => 'aktif', 'hpht' => '2026-03-01', 'tanggal_selesai' => null],
            ['status' => 'selesai', 'hpht' => '2026-01-01', 'tanggal_selesai' => '2026-10-15'],
            ['status' => 'selesai', 'hpht' => '2026-01-01', 'tanggal_selesai' => '2026-09-03'],
            ['status' => 'selesai', 'hpht' => '2026-01-01', 'tanggal_selesai' => '2026-09-02'],
            ['status' => 'keguguran', 'hpht' => '2026-06-01', 'tanggal_selesai' => '2026-10-20'],
            ['status' => 'aktif', 'hpht' => '2026-10-16', 'tanggal_selesai' => null],
        ];
        foreach ($kasus as $i => $k) {
            $keh = Kehamilan::create($k + ['ibu_hamil_id' => $this->ibu()->id, 'kehamilan_ke' => 1, 'kepemilikan_buku_kia' => 1]);
            foreach (['2026-09-03', '2026-10-14', '2026-10-15', '2026-10-16'] as $tgl) {
                $this->assertSame(Kehamilan::whereKey($keh->id)->berlangsungPada($tgl)->exists(), $keh->berlangsungPadaTanggal($tgl), "berlangsung #{$i} {$tgl}");
                $this->assertSame(Kehamilan::whereKey($keh->id)->nifasPada($tgl)->exists(), $keh->nifasPadaTanggal($tgl), "nifas #{$i} {$tgl}");
            }
        }
    }
}
