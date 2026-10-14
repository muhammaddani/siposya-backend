<?php

namespace Tests\Unit\Services;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use App\Services\DashboardService;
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

    private function balita(string $tglLahir, ?Posyandu $posyandu = null): Balita
    {
        return Balita::factory()->create(['posyandu_id' => ($posyandu ?? $this->posyandu)->id, 'tgl_lahir' => $tglLahir]);
    }

    private function ibuDenganKehamilan(array $kehamilan): IbuHamil
    {
        $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id]);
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
