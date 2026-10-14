<?php

use App\Services\JadwalPosyanduService;
use App\Services\System\SasaranGraduationService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Spatie\Activitylog\Models\Activity;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(function () {
    Activity::where('created_at', '<', now()->subYears(3))->delete();
})->daily()->name('purge-old-audit-logs');

// Menutup sesi posyandu yang masih "aktif" secara otomatis pada pukul 23:59 setiap harinya
Schedule::call(function () {
    app(JadwalPosyanduService::class)->autoCloseAllActiveSessions();
})->dailyAt('23:59')->name('auto-close-posyandu-sessions');

// Kelulusan (Pensiun) Sasaran Posyandu
Schedule::call(function () {
    app(SasaranGraduationService::class)->executeGraduation();
})->dailyAt('01:00')->name('sasaran-graduation');

// Pembersihan Sweeping Menggantung pada pukul 23:59 di hari terakhir setiap bulan
Schedule::call(function () {
    app(JadwalPosyanduService::class)->autoCloseHangingSweeping();
})->monthlyOn(date('t'), '23:59')->name('auto-close-hanging-sweeping');

Artisan::command('sasaran:graduate', function () {
    app(SasaranGraduationService::class)->executeGraduation();
    $this->info('Sasaran graduation completed successfully.');
})->purpose('Menjalankan proses pensiun sasaran balita dan kehamilan');

