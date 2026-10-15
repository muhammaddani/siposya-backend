<?php

namespace Tests\Unit\Services;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganBalita;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\DashboardService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Sasaran (S) dinilai pada TANGGAL SESI posyandu di bulan laporan, sama dengan aturan
 * yang dipakai saat check-in dan saat mangkir dibuat ketika sesi ditutup.
 * Bulan laporan: Agustus 2026, sesi posyandu A tanggal 10 Agustus 2026.
 */
class DashboardSasaranTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $posyandu;

    private Posyandu $posyanduTanpaSesi;

    private User $kepalaPuskesmas;

    protected function setUp(): void
    {
        parent::setUp();

        $nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->posyanduTanpaSesi = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->kepalaPuskesmas = User::factory()->create(['role' => 'kepala_puskesmas']);

        JadwalPosyandu::create([
            'posyandu_id' => $this->posyandu->id,
            'tanggal_sesi' => '2026-08-10',
            'status_acc' => 'disetujui',
            'status' => 'selesai',
        ]);
    }

    // Terdaftar sebelum bulan laporan: S hanya menghitung sasaran yang sudah tercatat di posyandu
    // (riwayat keanggotaan) pada tanggal sesi.
    private const TERDAFTAR = '2026-01-02 09:00:00';

    private function balita(string $tglLahir, ?Posyandu $posyandu = null, string $terdaftar = self::TERDAFTAR): Balita
    {
        return Balita::factory()->create(['posyandu_id' => ($posyandu ?? $this->posyandu)->id, 'tgl_lahir' => $tglLahir, 'created_at' => $terdaftar]);
    }

    private function ibuDenganKehamilan(array $kehamilan): IbuHamil
    {
        $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'created_at' => self::TERDAFTAR]);
        Kehamilan::forceCreate(array_merge(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1], $kehamilan));

        return $ibu;
    }

    private function kinerja(int $posyanduId): array
    {
        return (new DashboardService)->getKinerjaPosyandu(
            ['bulan' => 8, 'tahun' => 2026, 'posyandu_id' => $posyanduId],
            $this->kepalaPuskesmas
        );
    }

    public function test_sasaran_balita_berdasarkan_umur_pada_tanggal_sesi()
    {
        $this->balita('2021-08-15'); // 59 bln 26 hr pada 10 Agu -> sasaran (genap 60 bln setelah sesi)
        $this->balita('2021-08-05'); // sudah 60 bln pada 10 Agu -> bukan sasaran
        $this->balita('2026-08-20'); // lahir setelah sesi -> belum sasaran sesi ini
        $this->balita('2025-01-01'); // sasaran

        $this->assertSame(2, $this->kinerja($this->posyandu->id)['balita']['sasaran_s']);
    }

    public function test_posyandu_tanpa_sesi_memakai_akhir_bulan()
    {
        $this->balita('2021-09-15', $this->posyanduTanpaSesi); // 59 bln pada 31 Agu -> sasaran
        $this->balita('2021-08-20', $this->posyanduTanpaSesi); // 60 bln pada 31 Agu -> bukan

        $this->assertSame(1, $this->kinerja($this->posyanduTanpaSesi->id)['balita']['sasaran_s']);
    }

    public function test_sasaran_bumil_dan_nifas_berdasarkan_tanggal_sesi()
    {
        $this->ibuDenganKehamilan(['hpht' => '2026-03-01', 'status' => 'aktif']);                                    // bumil
        $this->ibuDenganKehamilan(['hpht' => '2026-06-01', 'status' => 'keguguran', 'tanggal_selesai' => '2026-08-20']); // masih hamil saat sesi -> bumil
        $this->ibuDenganKehamilan(['hpht' => '2026-08-15', 'status' => 'aktif']);                                    // HPHT setelah sesi -> belum
        $this->ibuDenganKehamilan(['hpht' => '2025-11-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-08-05']); // bersalin sebelum sesi -> nifas
        $this->ibuDenganKehamilan(['hpht' => '2025-09-20', 'status' => 'selesai', 'tanggal_selesai' => '2026-06-25']); // 46 hari sebelum sesi -> bukan nifas

        $hasil = $this->kinerja($this->posyandu->id);

        $this->assertSame(2, $hasil['ibu_hamil']['sasaran_s']);
        $this->assertSame(1, $hasil['ibu_nifas']['sasaran_s']);
    }

    private function posyanduLain(string $tanggalSesi): array
    {
        $posyandu = Posyandu::factory()->create(['nagari_id' => $this->posyandu->nagari_id]);
        $sesi = JadwalPosyandu::create(['posyandu_id' => $posyandu->id, 'tanggal_sesi' => $tanggalSesi, 'status_acc' => 'disetujui', 'status' => 'selesai']);

        return [$posyandu, $sesi];
    }

    private function sesiA(): JadwalPosyandu
    {
        return JadwalPosyandu::where('posyandu_id', $this->posyandu->id)->firstOrFail();
    }

    private function datang(Balita $balita, JadwalPosyandu $sesi): void
    {
        KunjunganBalita::create([
            'balita_id' => $balita->id, 'jadwal_posyandu_id' => $sesi->id,
            'tgl_kunjungan' => Carbon::parse($sesi->tanggal_sesi)->toDateString(),
            'status_pelayanan' => 'selesai', 'jenis_kunjungan' => 'posyandu',
        ]);
    }

    private function pindahPada(Balita $balita, Posyandu $tujuan, string $tanggal): void
    {
        $this->travelTo($tanggal.' 08:00:00');
        $balita->update(['posyandu_id' => $tujuan->id]);
        $this->travelBack();
    }

    // ---- Aturan S (keputusan pengguna): tiap sasaran TEPAT SEKALI per bulan. ----

    public function test_pendaftar_baru_setelah_sesi_belum_dihitung_bulan_itu()
    {
        $this->balita('2025-01-01');                                              // terdaftar Januari -> S
        $this->balita('2025-01-01', null, '2026-08-10 13:00:00');                  // didaftarkan di hari sesi -> S
        $this->balita('2025-01-01', null, '2026-08-25 09:00:00');                  // didaftarkan 25 Agu, setelah sesi 10 Agu -> bukan
        $this->balita('2025-01-01', $this->posyanduTanpaSesi, '2026-08-25 09:00:00'); // posyandu tanpa sesi: acuan akhir bulan -> S

        $this->assertSame(2, $this->kinerja($this->posyandu->id)['balita']['sasaran_s']);
        $this->assertSame(1, $this->kinerja($this->posyanduTanpaSesi->id)['balita']['sasaran_s']);
    }

    public function test_pendaftar_baru_setelah_sesi_tetap_dihitung_bila_datang()
    {
        // Didaftarkan setelah sesi tetapi dilayani bulan itu (mis. kunjungan rumah): ia hadir -> S.
        $anak = $this->balita('2025-01-01', null, '2026-08-25 09:00:00');
        KunjunganBalita::create([
            'balita_id' => $anak->id, 'jadwal_posyandu_id' => $this->sesiA()->id, 'tgl_kunjungan' => '2026-08-26',
            'status_pelayanan' => 'selesai', 'jenis_kunjungan' => 'kunjungan_rumah',
        ]);

        $this->assertSame(1, $this->kinerja($this->posyandu->id)['balita']['sasaran_s']);
    }

    public function test_datang_tanpa_pindah_dihitung_di_posyandu_tempat_dilayani()
    {
        [$posyanduB] = $this->posyanduLain('2026-08-25');
        $this->datang($this->balita('2025-01-01'), $this->sesiA());

        $this->assertSame(1, $this->kinerja($this->posyandu->id)['balita']['sasaran_s']);
        $this->assertSame(1, $this->kinerja($this->posyandu->id)['balita']['datang_d']);
        $this->assertSame(0, $this->kinerja($posyanduB->id)['balita']['sasaran_s']);
    }

    public function test_dilayani_di_posyandu_lain_dihitung_di_posyandu_kunjungan_bukan_tempat_terdaftar()
    {
        // Terdaftar di A sampai akhir bulan, tetapi bulan ini dilayani di B: S ikut B (D juga di B).
        [$posyanduB, $sesiB] = $this->posyanduLain('2026-08-25');
        $this->datang($this->balita('2025-01-01'), $sesiB);

        $this->assertSame(0, $this->kinerja($this->posyandu->id)['balita']['sasaran_s']);
        $this->assertSame(1, $this->kinerja($posyanduB->id)['balita']['sasaran_s']);
        $this->assertSame(1, $this->kinerja($posyanduB->id)['balita']['datang_d']);
    }

    public function test_pindah_di_luar_kunjungan_tidak_hilang_dan_tidak_ganda()
    {
        // Sesi B 5 Agu, sesi A 10 Agu, pindah A -> B tanggal 8 Agu tanpa datang ke mana pun.
        // Per tanggal sesi, anak ini hilang dari keduanya; kini dihitung sekali di posyandu akhir bulan (B).
        // Ia pindah setelah sesi B, tetapi sudah lama terdaftar di sistem, jadi tetap sasaran (bukan pendaftar baru).
        [$posyanduB] = $this->posyanduLain('2026-08-05');
        $this->pindahPada($this->balita('2025-01-01'), $posyanduB, '2026-08-08');

        $this->assertSame(0, $this->kinerja($this->posyandu->id)['balita']['sasaran_s']);
        $this->assertSame(1, $this->kinerja($posyanduB->id)['balita']['sasaran_s']);
    }

    public function test_pindah_saat_kunjungan_dihitung_sekali_di_posyandu_tujuan()
    {
        // Sesi A 10 Agu, sesi B 5 Agu. Anak dimutasi ke B pada hari sesi B dan dilayani di sana.
        [$posyanduB, $sesiB] = $this->posyanduLain('2026-08-05');
        $anak = $this->balita('2025-01-01');
        $this->pindahPada($anak, $posyanduB, '2026-08-05');
        $this->datang($anak, $sesiB);

        $this->assertSame(0, $this->kinerja($this->posyandu->id)['balita']['sasaran_s']);
        $this->assertSame(1, $this->kinerja($posyanduB->id)['balita']['sasaran_s']);
    }

    public function test_datang_ke_dua_posyandu_dihitung_di_posyandu_kunjungan_terakhir()
    {
        // Dilayani di A (10 Agu), pindah, lalu dilayani di B (25 Agu): S dan D di B saja
        // (keputusan pengguna 2026-10-15: D mengikuti penempatan S; dulu D tetap dihitung di A).
        [$posyanduB, $sesiB] = $this->posyanduLain('2026-08-25');
        $anak = $this->balita('2025-01-01');
        $this->datang($anak, $this->sesiA());
        $this->pindahPada($anak, $posyanduB, '2026-08-20');
        $this->datang($anak, $sesiB);

        $kinerjaA = $this->kinerja($this->posyandu->id)['balita'];
        $this->assertSame(0, $kinerjaA['sasaran_s']);
        $this->assertSame(0, $kinerjaA['datang_d']);
        $kinerjaB = $this->kinerja($posyanduB->id)['balita'];
        $this->assertSame(1, $kinerjaB['sasaran_s']);
        $this->assertSame(1, $kinerjaB['datang_d']);
    }

    public function test_kunjungan_sasaran_yang_dihapus_sesudahnya_tetap_dihitung_kecuali_data_dobel()
    {
        // D dulu membuang sasaran yang dihapus s.d. akhir bulan, padahal S menghitungnya.
        $pindah = $this->balita('2025-01-01');
        $meninggal = $this->balita('2025-02-01');
        $dobel = $this->balita('2025-03-01');
        foreach ([$pindah, $meninggal, $dobel] as $anak) {
            $this->datang($anak, $this->sesiA());
        }
        foreach ([[$pindah, 'pindah'], [$meninggal, 'meninggal'], [$dobel, 'dobel']] as [$anak, $alasan]) {
            $anak->forceFill(['alasan_hapus' => $alasan, 'deleted_at' => '2026-08-20 10:00:00'])->saveQuietly();
        }

        $kinerja = $this->kinerja($this->posyandu->id)['balita'];
        $this->assertSame(2, $kinerja['sasaran_s']);
        $this->assertSame(2, $kinerja['datang_d']);
    }

    public function test_statistik_sasaran_memakai_definisi_yang_sama()
    {
        $bidan = User::factory()->create(['role' => 'bidan']);
        $bidan->posyandus()->attach($this->posyandu->id);

        $this->balita('2021-08-15');
        $this->balita('2021-08-05');
        $this->ibuDenganKehamilan(['hpht' => '2026-03-01', 'status' => 'aktif']);
        $this->ibuDenganKehamilan(['hpht' => '2025-11-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-08-05']);

        $data = (new DashboardService)->getStatistikSasaran(['bulan' => 8, 'tahun' => 2026], $bidan)['data'];
        $baris = $data->firstWhere('id', $this->posyandu->id);

        $this->assertSame(1, (int) $baris->balitas_count);
        $this->assertSame(1, (int) $baris->ibu_hamils_count);
        $this->assertSame(1, (int) $baris->ibu_nifas_count);
    }
}
