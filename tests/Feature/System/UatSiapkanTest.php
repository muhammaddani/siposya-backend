<?php

namespace Tests\Feature\System;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalMonitoringMpasi;
use App\Models\JadwalPosyandu;
use App\Models\Kehamilan;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Perintah prasyarat UAT (uat:siapkan): sesi hari ini, MPASI, petugas, data acuan, antrean contoh. */
class UatSiapkanTest extends TestCase
{
    use RefreshDatabase;

    private Posyandu $utama;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow('2026-03-11 08:00'); // Rabu; tanggal tetap agar berkas pilihan tidak bentrok
        $nagari = Nagari::factory()->create();
        foreach (['admin', 'kepala_puskesmas', 'koordinator_gizi', 'koordinator_imunisasi'] as $r) {
            User::factory()->create(['role' => $r]);
        }
        User::factory()->count(2)->create(['role' => 'nakes']);
        User::factory()->count(2)->create(['role' => 'petugas_gizi']);

        $posyandus = Posyandu::factory()->count(8)->create(['nagari_id' => $nagari->id]);
        foreach ($posyandus as $i => $p) {
            User::factory()->create(['role' => 'bidan'])->posyandus()->attach($p->id);
            // Jadwal bulan depan berstatus menunggu (seperti seeder) untuk test case kepala/koordinator.
            JadwalPosyandu::create(['posyandu_id' => $p->id, 'tanggal_sesi' => '2026-04-1'.$i, 'status' => 'terjadwal', 'status_acc' => 'menunggu']);
        }
        $this->utama = $posyandus[0];
        User::factory()->create(['role' => 'kader'])->posyandus()->attach($this->utama->id);
        JadwalPosyandu::create(['posyandu_id' => $this->utama->id, 'tanggal_sesi' => '2026-03-21', 'status' => 'terjadwal', 'status_acc' => 'disetujui']);

        foreach ([10, 24, 30, 40, 50] as $bulan) {
            Balita::factory()->create(['posyandu_id' => $this->utama->id, 'tgl_lahir' => now()->subMonthsNoOverflow($bulan)->toDateString()]);
        }
        foreach ([30, 12, 16] as $minggu) {
            $ibu = IbuHamil::factory()->create(['posyandu_id' => $this->utama->id, 'nagari_id' => $nagari->id]);
            Kehamilan::create(['ibu_hamil_id' => $ibu->id, 'kehamilan_ke' => 1, 'hpht' => now()->subWeeks($minggu)->toDateString(), 'status' => 'aktif', 'kepemilikan_buku_kia' => 1]);
        }
        IbuHamil::factory()->create(['posyandu_id' => $this->utama->id, 'nagari_id' => $nagari->id]);
    }

    protected function tearDown(): void
    {
        foreach (glob(storage_path('app/uat/*-2026-03-11.*')) ?: [] as $f) {
            @unlink($f);
        }
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_menolak_berjalan_di_produksi()
    {
        $this->app['env'] = 'production';
        $this->artisan('uat:siapkan')->assertFailed();
        $this->assertFalse(JadwalPosyandu::whereDate('tanggal_sesi', today())->exists());
    }

    public function test_menyiapkan_sesi_hari_ini_dan_antrean_contoh()
    {
        $this->artisan('uat:siapkan')->assertSuccessful();

        // Sesi bulan ini digeser ke hari ini: belum dibuka, disetujui, ada nakes dan MPASI ber-petugas gizi.
        $sesi = JadwalPosyandu::where('posyandu_id', $this->utama->id)->whereDate('tanggal_sesi', today())->firstOrFail();
        $this->assertSame(['terjadwal', 'disetujui'], [$sesi->status, $sesi->status_acc]);
        $this->assertSame('nakes', $sesi->petugas()->first()->role);
        $mpasi = $sesi->jadwalMonitoringMpasi;
        $this->assertSame('disetujui', $mpasi->status_acc);
        $this->assertSame('petugas_gizi', $mpasi->petugas()->first()->role);
        $this->assertFileExists(storage_path('app/uat/data-uji-2026-03-11.md'));
        $this->assertStringNotContainsStringIgnoringCase('password', file_get_contents(storage_path('app/uat/data-uji-2026-03-11.md')));

        // Cadangan KPS-03: satu jadwal MPASI menunggu di posyandu lain.
        $this->assertSame(1, JadwalMonitoringMpasi::where('status_acc', 'menunggu')->count());

        // Tahap 2 menolak bila sesi belum dibuka; dengan --buka-sesi mengisi antrean lewat service.
        $this->artisan('uat:siapkan --antrean')->assertFailed();
        $this->artisan('uat:siapkan --antrean --buka-sesi')->assertSuccessful();
        $this->assertSame('aktif', $sesi->fresh()->status);
        $this->assertSame(['antri_meja_4', 'selesai'], KunjunganBalita::where('jadwal_posyandu_id', $sesi->id)->orderBy('status_pelayanan')->pluck('status_pelayanan')->all());
        $this->assertSame('antri_meja_4', KunjunganBumil::where('jadwal_posyandu_id', $sesi->id)->value('status_pelayanan'));

        // Diulang: tidak menggandakan antrean, lembar data tetap sama.
        $lembar = file_get_contents(storage_path('app/uat/data-uji-2026-03-11.md'));
        $this->artisan('uat:siapkan --antrean')->assertSuccessful();
        $this->artisan('uat:siapkan')->assertSuccessful();
        $this->assertSame(2, KunjunganBalita::where('jadwal_posyandu_id', $sesi->id)->count());
        $tabel = fn (string $isi) => strstr(strstr($isi, '## Akun per peran'), 'Jangan memakai', true);
        $this->assertSame($tabel($lembar), $tabel(file_get_contents(storage_path('app/uat/data-uji-2026-03-11.md'))));
    }
}
