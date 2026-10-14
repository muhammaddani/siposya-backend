<?php

namespace App\Services;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use App\Models\Nagari;
use App\Models\Posyandu;
use Carbon\Carbon;

class DashboardService
{
    /**
     * Dapatkan Statistik Total Sasaran (Balita dan Ibu Hamil)
     */
    public function getStatistikSasaran(array $filters, $user): array
    {
        $bulan = $filters['bulan'] ?? now()->month;
        $tahun = $filters['tahun'] ?? now()->year;
        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();

        $targetDate = $startDate->copy()->endOfMonth();

        $ibuHamilFilter = function ($query) use ($targetDate) {
            $query->withTrashed()
                ->where(function ($q) use ($targetDate) {
                    $q->whereNull('deleted_at')
                        ->orWhere('deleted_at', '>', $targetDate);
                })
                ->whereHas('kehamilans', function ($q) use ($targetDate) {
                    $q->withTrashed()
                      ->where(function ($qdel) use ($targetDate) {
                          $qdel->whereNull('deleted_at')
                               ->orWhere('deleted_at', '>', $targetDate);
                      })
                      ->where('hpht', '<=', $targetDate)
                      ->where(function ($q2) use ($targetDate) {
                          $q2->where('status', 'aktif')
                             ->orWhere(function ($q3) use ($targetDate) {
                                 $q3->whereIn('status', ['selesai', 'keguguran'])
                                    ->where('tanggal_selesai', '>=', $targetDate->copy()->startOfMonth());
                             });
                      });
                });
        };

        $ibuNifasFilter = function ($query) use ($startDate, $targetDate) {
            $query->withTrashed()
                ->where(function ($q) use ($targetDate) {
                    $q->whereNull('deleted_at')
                        ->orWhere('deleted_at', '>', $targetDate);
                })
                ->whereHas('kehamilans', function ($q) use ($startDate, $targetDate) {
                    $q->withTrashed()
                        ->where(function ($qdel) use ($targetDate) {
                            $qdel->whereNull('deleted_at')
                                 ->orWhere('deleted_at', '>', $targetDate);
                        })
                        ->where('status', 'selesai')
                        ->whereNotNull('tanggal_selesai')
                        ->whereDate('tanggal_selesai', '<=', $targetDate)
                        ->whereDate('tanggal_selesai', '>=', $startDate->copy()->subDays(42));
                });
        };

        $isGlobal = $user->isGlobalRole();

        if ($isGlobal) {
            $nagaris = Nagari::withCount([
                'balitas' => function ($q) use ($targetDate) {
                    $q->withTrashed()
                      ->where('tgl_lahir', '<=', $targetDate)
                      ->where(function ($q2) use ($targetDate) {
                          $q2->whereNull('deleted_at')
                             ->orWhere('deleted_at', '>', $targetDate);
                      })
                      ->where('tgl_lahir', '>', $targetDate->copy()->subMonths(60)->startOfMonth());
                },
                'ibuHamils' => $ibuHamilFilter,
                'ibuHamils as ibu_nifas_count' => $ibuNifasFilter,
            ])->get();

            return [
                'data' => $nagaris,
                'type' => 'nagari',
            ];
        } else {
            $posyanduIds = $user->posyandus->pluck('id')->toArray();

            $posyandus = Posyandu::whereIn('id', $posyanduIds)
                ->withCount([
                    'balitas' => function ($q) use ($targetDate) {
                        $q->withTrashed()
                          ->where('tgl_lahir', '<=', $targetDate)
                          ->where(function ($q2) use ($targetDate) {
                              $q2->whereNull('deleted_at')
                                 ->orWhere('deleted_at', '>', $targetDate);
                          })
                          ->where('tgl_lahir', '>', $targetDate->copy()->subMonths(60)->startOfMonth());
                    },
                    'ibuHamils' => $ibuHamilFilter,
                    'ibuHamils as ibu_nifas_count' => $ibuNifasFilter,
                ])->get();

            return [
                'data' => $posyandus,
                'type' => 'posyandu',
            ];
        }
    }

    /**
     * Dapatkan Kinerja Posyandu (D/S)
     */
    public function getKinerjaPosyandu(array $filters, $user): array
    {
        $bulan = $filters['bulan'] ?? now()->month;
        $tahun = $filters['tahun'] ?? now()->year;

        $isGlobal = $user->isGlobalRole();
        $posyanduId = $filters['posyandu_id'] ?? null;

        $posyanduIds = [];
        if (! $isGlobal) {
            $posyanduIds = $user->posyandus->pluck('id')->toArray();
        }

        if ($posyanduId) {
            if ($isGlobal || in_array($posyanduId, $posyanduIds)) {
                $posyanduIds = [$posyanduId];
            } else {
                $posyanduIds = [0];
            }
        }

        // ==========================================
        // MENGHITUNG KINERJA BALITA (D/S)
        // ==========================================
        $targetDate = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth();

        $querySasaranBalita = Balita::withTrashed()
            ->where('tgl_lahir', '<=', $targetDate)
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('deleted_at')
                    ->orWhere('deleted_at', '>', $targetDate);
            })
            // BUGFIX: Kebal dari "Mass-Cleanup" Zombie.
            // Pastikan pada targetDate, usianya BENAR-BENAR belum 60 bulan.
            ->where('tgl_lahir', '>', $targetDate->copy()->subMonths(60)->startOfMonth());

        if (! $isGlobal || $posyanduId) {
            $querySasaranBalita->whereIn('posyandu_id', $posyanduIds);
        }
        $sasaranBalita = $querySasaranBalita->count();

        $queryDatangBalita = KunjunganBalita::whereMonth('tgl_kunjungan', $bulan)
            ->whereYear('tgl_kunjungan', $tahun)
            ->where('status_pelayanan', 'selesai')
            ->whereHas('jadwalPosyandu', function ($q) use ($isGlobal, $posyanduId, $posyanduIds) {
                if (! $isGlobal || $posyanduId) {
                    $q->whereIn('posyandu_id', $posyanduIds);
                }
            })
            ->whereHas('balita', function ($q) use ($targetDate) {
                $q->withTrashed()
                    ->where(function ($q2) use ($targetDate) {
                        $q2->whereNull('deleted_at')
                            ->orWhere('deleted_at', '>', $targetDate);
                    });
            });
        $datangBalita = $queryDatangBalita->distinct('balita_id')->count('balita_id');
        $persentaseBalita = $sasaranBalita > 0 ? round(($datangBalita / $sasaranBalita) * 100, 2) : 0;

        // ==========================================
        // MENGHITUNG KINERJA IBU HAMIL (D/S)
        // ==========================================
        $querySasaranBumil = IbuHamil::withTrashed()
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('deleted_at')
                    ->orWhere('deleted_at', '>', $targetDate);
            })
            ->whereHas('kehamilans', function ($q) use ($targetDate) {
                $q->withTrashed()
                    ->where(function ($qdel) use ($targetDate) {
                        $qdel->whereNull('deleted_at')
                             ->orWhere('deleted_at', '>', $targetDate);
                    })
                    ->where('hpht', '<=', $targetDate)
                    ->where(function ($q2) use ($targetDate) {
                        $q2->where('status', 'aktif')
                            ->orWhere(function ($q3) use ($targetDate) {
                                $q3->whereIn('status', ['selesai', 'keguguran'])
                                    ->where('tanggal_selesai', '>=', $targetDate->copy()->startOfMonth());
                            });
                    });
            });

        if (! $isGlobal || $posyanduId) {
            $querySasaranBumil->whereIn('posyandu_id', $posyanduIds);
        }
        $sasaranBumil = $querySasaranBumil->count();

        $queryDatangBumil = KunjunganBumil::whereMonth('tanggal_anc', $bulan)
            ->whereYear('tanggal_anc', $tahun)
            ->where('status_pelayanan', 'selesai')
            ->whereHas('jadwalPosyandu', function ($q) use ($isGlobal, $posyanduId, $posyanduIds) {
                if (! $isGlobal || $posyanduId) {
                    $q->whereIn('posyandu_id', $posyanduIds);
                }
            })
            ->whereHas('kehamilan', function ($q) use ($targetDate) {
                $q->withTrashed()
                    ->where(function ($qdel) use ($targetDate) {
                        $qdel->whereNull('deleted_at')
                             ->orWhere('deleted_at', '>', $targetDate);
                    });
            })
            ->whereHas('ibuHamil', function ($q) use ($targetDate) {
                $q->withTrashed()
                    ->where(function ($q2) use ($targetDate) {
                        $q2->whereNull('deleted_at')
                            ->orWhere('deleted_at', '>', $targetDate);
                    });
            });
        $datangBumil = $queryDatangBumil->distinct('ibu_hamil_id')->count('ibu_hamil_id');
        $persentaseBumil = $sasaranBumil > 0 ? round(($datangBumil / $sasaranBumil) * 100, 2) : 0;

        // ==========================================
        // MENGHITUNG KINERJA IBU NIFAS (D/S)
        // ==========================================
        $startDate = Carbon::createFromDate($tahun, $bulan, 1)->startOfMonth();

        $querySasaranNifas = IbuHamil::withTrashed()
            ->where(function ($q) use ($targetDate) {
                $q->whereNull('deleted_at')
                    ->orWhere('deleted_at', '>', $targetDate);
            })
            ->whereHas('kehamilans', function ($q) use ($startDate, $targetDate) {
                $q->withTrashed()
                    ->where(function ($qdel) use ($targetDate) {
                        $qdel->whereNull('deleted_at')
                             ->orWhere('deleted_at', '>', $targetDate);
                    })
                    ->where('status', 'selesai')
                    ->whereNotNull('tanggal_selesai')
                    ->whereDate('tanggal_selesai', '<=', $targetDate)
                    ->whereDate('tanggal_selesai', '>=', $startDate->copy()->subDays(42));
            });

        if (! $isGlobal || $posyanduId) {
            $querySasaranNifas->whereIn('posyandu_id', $posyanduIds);
        }
        $sasaranNifas = $querySasaranNifas->count();

        $queryDatangNifas = KunjunganNifas::whereMonth('tanggal_kunjungan', $bulan)
            ->whereYear('tanggal_kunjungan', $tahun)
            ->where('status_pelayanan', 'selesai')
            ->whereHas('jadwalPosyandu', function ($q) use ($isGlobal, $posyanduId, $posyanduIds) {
                if (! $isGlobal || $posyanduId) {
                    $q->whereIn('posyandu_id', $posyanduIds);
                }
            })
            ->whereHas('kehamilan', function ($q) use ($targetDate) {
                $q->withTrashed()
                    ->where(function ($qdel) use ($targetDate) {
                        $qdel->whereNull('deleted_at')
                             ->orWhere('deleted_at', '>', $targetDate);
                    })
                    ->whereHas('ibu', function ($q2) use ($targetDate) {
                        $q2->withTrashed()
                            ->where(function ($q3) use ($targetDate) {
                                $q3->whereNull('deleted_at')
                                    ->orWhere('deleted_at', '>', $targetDate);
                            });
                    });
            });
        $datangNifas = $queryDatangNifas->distinct('kehamilan_id')->count('kehamilan_id');
        $persentaseNifas = $sasaranNifas > 0 ? round(($datangNifas / $sasaranNifas) * 100, 2) : 0;

        return [
            'periode' => [
                'bulan' => (int) $bulan,
                'tahun' => (int) $tahun,
            ],
            'balita' => [
                'sasaran_s' => $sasaranBalita,
                'datang_d' => $datangBalita,
                'persentase_kehadiran' => $persentaseBalita,
            ],
            'ibu_hamil' => [
                'sasaran_s' => $sasaranBumil,
                'datang_d' => $datangBumil,
                'persentase_kehadiran' => $persentaseBumil,
            ],
            'ibu_nifas' => [
                'sasaran_s' => $sasaranNifas,
                'datang_d' => $datangNifas,
                'persentase_kehadiran' => $persentaseNifas,
            ],
        ];
    }
}
