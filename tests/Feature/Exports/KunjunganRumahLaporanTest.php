<?php

namespace Tests\Feature\Exports;

use App\Exports\BalitaUkurExport;
use App\Exports\BumilAncExport;
use App\Exports\NifasPncExport;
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
use App\Services\DashboardService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Keputusan pengguna 2026-10-18: kunjungan rumah yang sudah diukur (Langkah 2) masuk ekspor
 * Format 2/5/6 dan dihitung D walau langkah lain belum lengkap. Syaratnya sama dengan yang dipakai
 * penutupan otomatis akhir bulan, jadi tidak lagi bergantung pada scheduler atau tanggal unduh.
 */
class KunjunganRumahLaporanTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $posyandu;

    private JadwalPosyandu $sesi;

    private User $kader;

    private User $nakes;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-08-15 10:00'); // kunjungan rumah bertanggal pengukuran pertama
        $nagari = Nagari::factory()->create();
        $this->posyandu = Posyandu::factory()->create(['nagari_id' => $nagari->id]);
        $this->sesi = JadwalPosyandu::create(['posyandu_id' => $this->posyandu->id, 'tanggal_sesi' => '2026-08-10', 'status_acc' => 'disetujui', 'status' => 'selesai']);
        $this->kader = User::factory()->create(['role' => 'kader']);
        $this->nakes = User::factory()->create(['role' => 'nakes']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Kunjungan rumah balita; status dihitung ulang oleh trait dari langkah yang terisi. */
    private function kunjunganRumahBalita(bool $diukur, bool $langkah4 = false): Balita
    {
        $balita = Balita::factory()->create(['posyandu_id' => $this->posyandu->id, 'tgl_lahir' => '2025-01-01', 'created_at' => '2026-01-02']);
        KunjunganBalita::create([
            'balita_id' => $balita->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tgl_kunjungan' => '2026-08-15',
            'jenis_kunjungan' => 'kunjungan_rumah', 'status_pelayanan' => 'antri_meja_2',
            'berat' => $diukur ? 9 : null, 'tinggi' => $diukur ? 75 : null, 'cara_ukur' => $diukur ? 'terlentang' : null,
            'kader_pengukur_id' => $diukur ? $this->kader->id : null,
            'kader_pencatat_id' => $diukur ? $this->kader->id : null,
            'nakes_tindakan_id' => $langkah4 ? $this->nakes->id : null,
            'kader_penyuluh_id' => $diukur ? $this->kader->id : null, // Langkah 5 diisi, Langkah 4 dilewati
        ]);

        return $balita;
    }

    private function nikUkur(): array
    {
        $export = new BalitaUkurExport(8, 2026, $this->posyandu->id);

        return $export->query()->get()->map(fn ($k) => $export->map($k)[1])->all();
    }

    public function test_kunjungan_rumah_yang_sudah_diukur_masuk_ekspor_ukur_walau_langkah_4_kosong()
    {
        $diukur = $this->kunjunganRumahBalita(diukur: true);
        $belumDiukur = $this->kunjunganRumahBalita(diukur: false);

        $this->assertSame('antri_meja_4', KunjunganBalita::where('balita_id', $diukur->id)->value('status_pelayanan'));
        $this->assertSame([$diukur->nik], $this->nikUkur());
        $this->assertNotContains($belumDiukur->nik, $this->nikUkur());
    }

    public function test_kunjungan_rumah_yang_sudah_diukur_dihitung_datang_di_dasbor()
    {
        $this->kunjunganRumahBalita(diukur: true);
        $this->kunjunganRumahBalita(diukur: false);
        $kepala = User::factory()->create(['role' => 'kepala_puskesmas']);

        $hasil = (new DashboardService)->getKinerjaPosyandu(['bulan' => 8, 'tahun' => 2026, 'posyandu_id' => $this->posyandu->id], $kepala);

        $this->assertSame(1, $hasil['balita']['datang_d']);
    }

    public function test_kunjungan_rumah_bumil_dan_nifas_yang_sudah_diukur_masuk_ekspor()
    {
        $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'nagari_id' => $this->posyandu->nagari_id]);
        $hamil = Kehamilan::forceCreate(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => '2026-03-01', 'status' => 'aktif']);
        $anc = KunjunganBumil::create([
            'ibu_hamil_id' => $ibu->id, 'kehamilan_id' => $hamil->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tanggal_anc' => '2026-08-15',
            'jenis_kunjungan' => 'kunjungan_rumah', 'status_pelayanan' => 'antri_meja_2', 'berat' => 60,
            'kader_pengukur_id' => $this->kader->id, 'kader_pencatat_id' => $this->kader->id,
        ]);

        $ibuNifas = IbuHamil::factory()->create(['posyandu_id' => $this->posyandu->id, 'nagari_id' => $this->posyandu->nagari_id]);
        $bersalin = Kehamilan::forceCreate(['ibu_hamil_id' => $ibuNifas->id, 'kehamilan_ke' => 1, 'hpht' => '2025-11-01', 'status' => 'selesai', 'tanggal_selesai' => '2026-08-05']);
        $pnc = KunjunganNifas::create([
            'kehamilan_id' => $bersalin->id, 'jadwal_posyandu_id' => $this->sesi->id, 'tanggal_kunjungan' => '2026-08-15',
            'jenis_kunjungan' => 'kunjungan_rumah', 'status_pelayanan' => 'antri_meja_2', 'kader_pengukur_id' => $this->kader->id,
        ]);

        $this->assertSame('antri_meja_4', $anc->fresh()->status_pelayanan);
        $this->assertSame('antri_meja_3', $pnc->fresh()->status_pelayanan);
        $this->assertSame([$anc->id], (new BumilAncExport(8, 2026, $this->posyandu->id))->query()->pluck('id')->all());
        $this->assertSame([$pnc->id], (new NifasPncExport(8, 2026, $this->posyandu->id))->query()->pluck('id')->all());
    }
}
