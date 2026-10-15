<?php

// {id} non-numerik -> 404, bukan TypeError 500 di service bertipe int.
\Illuminate\Support\Facades\Route::pattern('id', '[0-9]+');

use App\Http\Controllers\Api\AntreanController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BalitaController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EvaluasiMpasiBalitaController;
use App\Http\Controllers\Api\ExportController;
use App\Http\Controllers\Api\IbuHamilController;
use App\Http\Controllers\Api\Jadwal\JadwalMonitoringMpasiController;
use App\Http\Controllers\Api\Jadwal\JadwalPosyanduController;
use App\Http\Controllers\Api\KunjunganBalitaController;
use App\Http\Controllers\Api\KunjunganBumilController;
use App\Http\Controllers\Api\KunjunganNifasController;
use App\Http\Controllers\Api\MasterData\MasterWilayahController;
use App\Http\Controllers\Api\MasterData\UserController;
use App\Http\Controllers\Api\System\AuditLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes: SIPOSYA (Sistem Informasi Posyandu)
|--------------------------------------------------------------------------
| Struktur: DOMAIN-DRIVEN
| Endpoint dikelompokkan berdasarkan Resource/Entitas. Middleware untuk akses
| disematkan langsung pada baris rute agar mudah dibaca oleh Frontend Engineer.
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {

    // ==========================================
    // 🔓 RUTE PUBLIK (Tanpa Token)
    // ==========================================
    Route::post('/auth/login', [AuthController::class, 'login'])
        // Batas kasar per IP. Percobaan GAGAL dikunci per username+IP (5x/menit) di AuthService,
        // sehingga login sah berulang (mis. Playwright) tetap aman.
        ->middleware('throttle:60,1');

    // ==========================================
    // 🔒 RUTE TERPROTEKSI (Wajib Token Sanctum)
    // ==========================================
    Route::middleware('auth:sanctum')->group(function () {

        // ==========================================
        // 1. AUTHENTICATION & PROFILE
        // ==========================================
        Route::prefix('auth')->group(function () {
            Route::get('/me', [AuthController::class, 'me']);
            Route::post('/logout', [AuthController::class, 'logout']);
            Route::post('/logout-all', [AuthController::class, 'logoutAll']);
            Route::put('/profile', [AuthController::class, 'updateProfile']);
            Route::put('/password', [AuthController::class, 'password']);
        });

        // ==========================================
        // 2. MASTER DATA (WILAYAH & USER)
        // ==========================================
        Route::prefix('master')->group(function () {
            // Nagari
            Route::get('/nagari', [MasterWilayahController::class, 'getNagari']);
            Route::middleware('role:admin')->group(function () {
                Route::post('/nagari', [MasterWilayahController::class, 'storeNagari']);
                Route::put('/nagari/{id}', [MasterWilayahController::class, 'updateNagari']);
                Route::delete('/nagari/{id}', [MasterWilayahController::class, 'destroyNagari']);
            });

            // Posyandu
            Route::get('/posyandu', [MasterWilayahController::class, 'indexPosyandu']);
            Route::get('/posyandu/{id}', [MasterWilayahController::class, 'showPosyandu']);
            Route::middleware('role:admin')->group(function () {
                Route::post('/posyandu', [MasterWilayahController::class, 'storePosyandu']);
                Route::put('/posyandu/{id}', [MasterWilayahController::class, 'updatePosyandu']);
                Route::delete('/posyandu/{id}', [MasterWilayahController::class, 'destroyPosyandu']);
            });

            // User Management
            Route::prefix('user')->group(function () {
                Route::get('/', [UserController::class, 'index'])->middleware('role:admin,koordinator_imunisasi,koordinator_gizi');
                Route::middleware('role:admin')->group(function () {
                    Route::post('/', [UserController::class, 'store']);
                    Route::get('/{id}', [UserController::class, 'show']);
                    Route::put('/{id}', [UserController::class, 'update']);
                    Route::delete('/{id}', [UserController::class, 'destroy']);
                });
            });
        });

        // ==========================================
        // 3. JADWAL (POSYANDU & MPASI)
        // ==========================================
        Route::prefix('jadwal-posyandu')->group(function () {
            Route::get('/', [JadwalPosyanduController::class, 'index']); // Terbuka
            Route::get('/current', [JadwalPosyanduController::class, 'current'])->middleware('role:bidan,nakes,kader,petugas_gizi');
            
            Route::middleware('role:bidan')->group(function () {
                Route::post('/start', [JadwalPosyanduController::class, 'start']);
                Route::post('/close', [JadwalPosyanduController::class, 'close']);
            });

            Route::middleware('role:koordinator_imunisasi')->group(function () {
                Route::post('/', [JadwalPosyanduController::class, 'store']);
                Route::put('/{id}', [JadwalPosyanduController::class, 'update']);
                Route::delete('/{id}', [JadwalPosyanduController::class, 'destroy']);
            });

            Route::patch('/{id}/approve', [JadwalPosyanduController::class, 'approve'])->middleware('role:kepala_puskesmas');
        });

        Route::prefix('jadwal-mpasi')->group(function () {
            Route::get('/', [JadwalMonitoringMpasiController::class, 'index']); // Terbuka
            
            Route::middleware('role:koordinator_gizi')->group(function () {
                Route::post('/', [JadwalMonitoringMpasiController::class, 'store']);
                Route::put('/{id}', [JadwalMonitoringMpasiController::class, 'update']);
                Route::delete('/{id}', [JadwalMonitoringMpasiController::class, 'destroy']);
            });

            Route::patch('/{id}/approve', [JadwalMonitoringMpasiController::class, 'approve'])->middleware('role:kepala_puskesmas');
        });

        // ==========================================
        // 4. SASARAN (BALITA & BUMIL)
        // ==========================================
        // Throttle per user: mencegah enumerasi NIK.
        Route::get('/sasaran/check-nik/{nik}', [\App\Http\Controllers\Api\SasaranCheckController::class, 'checkNik'])->middleware(['role:bidan,kader', 'throttle:30,1']);
        Route::get('/sasaran/check-duplikat', [\App\Http\Controllers\Api\SasaranCheckController::class, 'checkDuplikat'])->middleware(['role:bidan,kader', 'throttle:30,1']);

        Route::prefix('sasaran/balita')->group(function () {
            // Read-Only
            Route::get('/', [BalitaController::class, 'index']);
            Route::get('/{id}', [BalitaController::class, 'show']);
            Route::get('/{id}/riwayat', [BalitaController::class, 'riwayat']);
            
            // Operasional (Mutasi)
            Route::middleware('role:bidan,kader')->group(function () {
                Route::post('/restore-mutasi', [BalitaController::class, 'restoreMutasi']);
                Route::post('/', [BalitaController::class, 'store']);
                Route::put('/{id}', [BalitaController::class, 'update']);
            });

            // Destruktif
            Route::delete('/{id}', [BalitaController::class, 'destroy'])->middleware('role:bidan');
        });

        // ==========================================
        // 4B. PEMANTAUAN MPASI
        // ==========================================
        Route::prefix('monitoring-mpasi')->group(function () {
            // Read-Only
            Route::get('/balita/{id}', [EvaluasiMpasiBalitaController::class, 'index']);
            
            // Operasional & Evaluasi
            Route::middleware('role:bidan,kader,petugas_gizi,koordinator_gizi,nakes')->group(function () {
                Route::post('/', [EvaluasiMpasiBalitaController::class, 'store']);
                Route::put('/{id}', [EvaluasiMpasiBalitaController::class, 'update']);
                Route::delete('/{id}', [EvaluasiMpasiBalitaController::class, 'destroy']);
            });
        });

        Route::prefix('sasaran/bumil')->group(function () {
            // Read-Only
            Route::get('/', [IbuHamilController::class, 'index']);
            Route::get('/overdue', [IbuHamilController::class, 'getOverdue'])->middleware('role:bidan');
            Route::get('/{id}', [IbuHamilController::class, 'show']);
            Route::get('/{id}/riwayat', [IbuHamilController::class, 'riwayat']);
            
            // Operasional (Mutasi)
            Route::middleware('role:bidan,kader')->group(function () {
                Route::post('/restore-mutasi', [IbuHamilController::class, 'restoreMutasi']);
                Route::post('/', [IbuHamilController::class, 'store']);
                Route::put('/{id}', [IbuHamilController::class, 'update']);
                Route::post('/{id}/kehamilan', [IbuHamilController::class, 'tambahKehamilan']);
                Route::put('/{id}/tutup-kehamilan', [IbuHamilController::class, 'tutupKehamilan']);
            });

            // Destruktif
            Route::delete('/{id}', [IbuHamilController::class, 'destroy'])->middleware('role:bidan');
        });

        // ==========================================
        // 5. ANTREAN
        // ==========================================
        Route::prefix('antrean')->group(function () {
            Route::get('/hari-ini', [AntreanController::class, 'hariIni']); // Terbuka
            Route::get('/mangkir', [AntreanController::class, 'mangkir']); // Terbuka
        });

        // ==========================================
        // 6. KUNJUNGAN (BALITA, BUMIL, NIFAS)
        // ==========================================
        Route::prefix('kunjungan/balita')->group(function () {
            Route::get('/{id}', [KunjunganBalitaController::class, 'show']); // Terbuka
            
            Route::post('/check-in', [KunjunganBalitaController::class, 'checkIn'])->middleware('role:kader');
            Route::delete('/{id}', [KunjunganBalitaController::class, 'destroy'])->middleware('role:kader');

            Route::middleware('role:bidan,nakes,kader')->group(function () {
                Route::put('/{id}/ukur', [KunjunganBalitaController::class, 'ukur']);
                Route::put('/{id}/catat', [KunjunganBalitaController::class, 'catat']);
                Route::put('/{id}/tindakan', [KunjunganBalitaController::class, 'tindakan']);
                Route::put('/{id}/edukasi', [KunjunganBalitaController::class, 'edukasi']);
                Route::put('/{id}/mulai-sweeping', [KunjunganBalitaController::class, 'mulaiSweeping']);
            });
        });

        Route::prefix('kunjungan/bumil')->group(function () {
            Route::get('/{id}', [KunjunganBumilController::class, 'show']); // Terbuka
            
            Route::post('/check-in', [KunjunganBumilController::class, 'checkIn'])->middleware('role:kader');
            Route::delete('/{id}', [KunjunganBumilController::class, 'destroy'])->middleware('role:kader');

            Route::middleware('role:bidan,nakes,kader')->group(function () {
                Route::put('/{id}/ukur', [KunjunganBumilController::class, 'ukur']);
                Route::put('/{id}/catat', [KunjunganBumilController::class, 'catat']);
                Route::put('/{id}/tindakan', [KunjunganBumilController::class, 'tindakan']);
                Route::put('/{id}/edukasi', [KunjunganBumilController::class, 'edukasi']);
                Route::put('/{id}/mulai-sweeping', [KunjunganBumilController::class, 'mulaiSweeping']);
            });
        });

        Route::prefix('kunjungan/nifas')->group(function () {
            Route::get('/{id}', [KunjunganNifasController::class, 'show']); // Terbuka
            
            Route::post('/check-in', [KunjunganNifasController::class, 'checkIn'])->middleware('role:kader');
            Route::delete('/{id}', [KunjunganNifasController::class, 'destroy'])->middleware('role:kader');

            Route::middleware('role:bidan,nakes,kader')->group(function () {
                Route::put('/{id}/ukur', [KunjunganNifasController::class, 'ukur']);
                Route::put('/{id}/catat', [KunjunganNifasController::class, 'catat']);
                Route::put('/{id}/tindakan', [KunjunganNifasController::class, 'tindakan']);
                Route::put('/{id}/edukasi', [KunjunganNifasController::class, 'edukasi']);
                Route::put('/{id}/mulai-sweeping', [KunjunganNifasController::class, 'mulaiSweeping']);
            });
        });

        // ==========================================
        // 7. DASBOR
        // ==========================================
        Route::prefix('dashboard')->middleware('role:kepala_puskesmas,bidan,koordinator_imunisasi,koordinator_gizi')->group(function () {
            Route::get('/statistik-sasaran', [DashboardController::class, 'statistikSasaran']);
            Route::get('/kinerja-posyandu', [DashboardController::class, 'kinerjaPosyandu']);
        });

        // ==========================================
        // 8. EKSPOR e-PPGBM
        // ==========================================
        Route::prefix('export/eppgbm')->middleware('role:kepala_puskesmas,bidan,petugas_gizi,koordinator_imunisasi,koordinator_gizi')->group(function () {
            Route::get('/format-1-balita-identitas', [ExportController::class, 'exportBalitaIdentitas']);
            Route::get('/format-2-balita-ukur', [ExportController::class, 'exportBalitaUkur']);
            Route::get('/format-3-balita-mpasi', [ExportController::class, 'exportBalitaMpasi']);
            Route::get('/format-4-bumil-identitas', [ExportController::class, 'exportBumilIdentitas']);
            Route::get('/format-5-bumil-anc', [ExportController::class, 'exportBumilAnc']);
            Route::get('/format-6-nifas', [ExportController::class, 'exportNifasPnc']);
        });

        // ==========================================
        // 9. AUDIT LOG
        // ==========================================
        Route::get('/audit-log', [AuditLogController::class, 'index'])->middleware('role:admin');
    });
});
