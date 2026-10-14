<?php

namespace Tests;

use Carbon\Carbon;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Tanggal di bulan monitoring MPASI (Maret/Juni/September/Desember) triwulan berikutnya,
     * sehingga selalu di masa depan dan valid kapan pun test dijalankan.
     */
    protected function tanggalBulanMonitoringMpasi(int $hari = 5): string
    {
        return Carbon::now()->startOfQuarter()->addQuarter()->endOfQuarter()->startOfMonth()->addDays($hari - 1)->format('Y-m-d');
    }
}
