<?php

namespace Tests;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Pengaman: RefreshDatabase menghapus SEMUA tabel. Tolak berjalan bila koneksi test
     * bukan SQLite dan nama database tidak berakhiran "_test" (mis. salah konfigurasi
     * sehingga menunjuk database dev/produksi).
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $koneksi = $app['config']->get('database.default');
        $database = (string) $app['config']->get("database.connections.{$koneksi}.database");

        if ($koneksi !== 'sqlite' && ! str_ends_with($database, '_test')) {
            throw new \RuntimeException("Test dibatalkan: database '{$database}' ({$koneksi}) bukan database test. Gunakan nama berakhiran _test.");
        }

        return $app;
    }

    /**
     * Tanggal di bulan monitoring MPASI (Maret/Juni/September/Desember) triwulan berikutnya,
     * sehingga selalu di masa depan dan valid kapan pun test dijalankan.
     */
    protected function tanggalBulanMonitoringMpasi(int $hari = 5): string
    {
        return Carbon::now()->startOfQuarter()->addQuarter()->endOfQuarter()->startOfMonth()->addDays($hari - 1)->format('Y-m-d');
    }
}
