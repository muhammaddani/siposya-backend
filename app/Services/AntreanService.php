<?php

namespace App\Services;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
use App\Models\KunjunganBalita;
use App\Models\KunjunganBumil;
use App\Models\KunjunganNifas;
use Carbon\Carbon;

class AntreanService
{
    /**
     * Dapatkan daftar Posyandu ID yang diizinkan untuk user ini.
     * Mengelola filter posyandu_id dari Request.
     */
    private function getAllowedPosyanduIds($user, ?int $requestedPosyanduId): array
    {
        $posyanduIds = [];

        if (! in_array($user->role, ['admin', 'kepala_puskesmas', 'koordinator_imunisasi', 'koordinator_gizi'])) {
            // Nakes/petugas gizi: posyandu dari jadwal (dan jadwal MPASI) bulan ini yang DISETUJUI,
            // sumber yang sama dengan middleware & profil. Sebelumnya jadwal yang belum/tidak
            // disetujui ikut memberi akses antrean.
            $allowedIds = $user->isClinicalGlobalRole()
                ? $user->posyanduPenugasanJadwal()->pluck('id')->all()
                : $user->posyandus->pluck('id')->toArray();

            if ($requestedPosyanduId) {
                if (! in_array($requestedPosyanduId, $allowedIds)) {
                    throw new \Exception('Akses ditolak. Anda tidak ditugaskan di Posyandu ini.', 403);
                }
                $posyanduIds = [$requestedPosyanduId];
            } else {
                $posyanduIds = $allowedIds;
            }

            if (empty($posyanduIds)) {
                return [-1]; // Cegah akses ke semua posyandu jika tidak punya akses ke manapun
            }
        } else {
            if ($requestedPosyanduId) {
                $posyanduIds = [$requestedPosyanduId];
            }
        }

        return $posyanduIds;
    }

    /**
     * Ambil data antrean berdasarkan status meja
     */
    public function getAntreanByStatus(string $status, $user, ?int $requestedPosyanduId): array
    {
        $posyanduIds = $this->getAllowedPosyanduIds($user, $requestedPosyanduId);

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $sessionQuery = JadwalPosyandu::when(! empty($posyanduIds), fn ($q) => $q->whereIn('posyandu_id', $posyanduIds));

        if ($status === 'selesai') {
            $sessionQuery->whereMonth('tanggal_sesi', $currentMonth)
                ->whereYear('tanggal_sesi', $currentYear);
        } else {
            $sessionQuery->where('status', 'aktif');
        }

        $targetSessions = $sessionQuery->pluck('id')->toArray();

        // Ambil Antrean Balita
        $balitas = KunjunganBalita::with('balita')
            ->where(function ($q) use ($targetSessions, $currentMonth, $currentYear) {
                $q->whereIn('jadwal_posyandu_id', $targetSessions)
                    ->orWhere(function ($subQ) use ($currentMonth, $currentYear) {
                        $subQ->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->whereMonth('tgl_kunjungan', $currentMonth)
                            ->whereYear('tgl_kunjungan', $currentYear);
                    });
            })
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->where('status_pelayanan', $status)
            ->get();

        // Ambil Antrean Ibu Hamil
        $bumils = KunjunganBumil::with('ibuHamil.kehamilanAktif')
            ->where(function ($q) use ($targetSessions, $currentMonth, $currentYear) {
                $q->whereIn('jadwal_posyandu_id', $targetSessions)
                    ->orWhere(function ($subQ) use ($currentMonth, $currentYear) {
                        $subQ->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->whereMonth('tanggal_anc', $currentMonth)
                            ->whereYear('tanggal_anc', $currentYear);
                    });
            })
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->where('status_pelayanan', $status)
            ->get();

        // Ambil Antrean Ibu Nifas
        $nifas = KunjunganNifas::with('kehamilan.ibu')
            ->where(function ($q) use ($targetSessions, $currentMonth, $currentYear) {
                $q->whereIn('jadwal_posyandu_id', $targetSessions)
                    ->orWhere(function ($subQ) use ($currentMonth, $currentYear) {
                        $subQ->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->whereMonth('tanggal_kunjungan', $currentMonth)
                            ->whereYear('tanggal_kunjungan', $currentYear);
                    });
            })
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->where('status_pelayanan', $status)
            ->get();

        return [
            'total_antrean' => $balitas->count() + $bumils->count() + $nifas->count(),
            'balita' => $balitas,
            'ibu_hamil' => $bumils,
            'ibu_nifas' => $nifas,
        ];
    }

    /**
     * Ambil seluruh antrean hari ini
     */
    public function getAntreanHariIni($user, ?int $requestedPosyanduId): array
    {
        $posyanduIds = $this->getAllowedPosyanduIds($user, $requestedPosyanduId);

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        $targetSessions = JadwalPosyandu::whereMonth('tanggal_sesi', $currentMonth)
            ->whereYear('tanggal_sesi', $currentYear)
            ->when(! empty($posyanduIds), fn ($q) => $q->whereIn('posyandu_id', $posyanduIds))
            ->pluck('id')->toArray();

        $balitas = KunjunganBalita::with('balita')
            ->where(function ($q) use ($targetSessions) {
                $currentMonth = Carbon::now()->month;
                $currentYear = Carbon::now()->year;
                $q->whereIn('jadwal_posyandu_id', $targetSessions)
                    ->orWhere(function ($subQ) use ($currentMonth, $currentYear) {
                        $subQ->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->whereMonth('tgl_kunjungan', $currentMonth)
                            ->whereYear('tgl_kunjungan', $currentYear);
                    });
            })
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->where('status_pelayanan', '!=', 'mangkir') // Jangan tampilkan mangkir di hari_ini
            ->get();

        $bumils = KunjunganBumil::with('ibuHamil.kehamilanAktif')
            ->where(function ($q) use ($targetSessions) {
                $currentMonth = Carbon::now()->month;
                $currentYear = Carbon::now()->year;
                $q->whereIn('jadwal_posyandu_id', $targetSessions)
                    ->orWhere(function ($subQ) use ($currentMonth, $currentYear) {
                        $subQ->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->whereMonth('tanggal_anc', $currentMonth)
                            ->whereYear('tanggal_anc', $currentYear);
                    });
            })
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->where('status_pelayanan', '!=', 'mangkir')
            ->get();

        $nifas = KunjunganNifas::with('kehamilan.ibu')
            ->where(function ($q) use ($targetSessions) {
                $currentMonth = Carbon::now()->month;
                $currentYear = Carbon::now()->year;
                $q->whereIn('jadwal_posyandu_id', $targetSessions)
                    ->orWhere(function ($subQ) use ($currentMonth, $currentYear) {
                        $subQ->where('jenis_kunjungan', 'kunjungan_rumah')
                            ->whereMonth('tanggal_kunjungan', $currentMonth)
                            ->whereYear('tanggal_kunjungan', $currentYear);
                    });
            })
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->where('status_pelayanan', '!=', 'mangkir')
            ->get();

        return [
            'total_hadir' => $balitas->count() + $bumils->count() + $nifas->count(),
            'balita' => $balitas,
            'ibu_hamil' => $bumils,
            'ibu_nifas' => $nifas,
        ];
    }

    /**
     * Ambil data sasaran mangkir
     */
    public function getAntreanMangkir($user, ?int $requestedPosyanduId): array
    {
        $posyanduIds = $this->getAllowedPosyanduIds($user, $requestedPosyanduId);

        $currentMonth = Carbon::now()->month;
        $currentYear = Carbon::now()->year;

        // 1. Mangkir Permanen
        // Kelayakan kunjungan rumah dihitung di BE (satu sumber aturan dengan mulai-sweeping).
        $mangkirPermanenBalita = KunjunganBalita::with(['balita', 'jadwalPosyandu' => fn ($q) => $q->withoutGlobalScopes()])
            ->where('status_pelayanan', 'mangkir')
            ->whereMonth('tgl_kunjungan', $currentMonth)
            ->whereYear('tgl_kunjungan', $currentYear)
            // Role global tanpa posyandu_id: [] berarti semua posyandu (sama dengan bagian lain).
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->get()
            ->map(function ($k) {
                $balita = $k->balita;
                $balita->kunjungan_id = $k->id;
                $balita->is_permanen = true;
                $balita->forceFill($k->infoKunjunganRumah());

                return $balita;
            });

        $mangkirPermanenBumil = KunjunganBumil::with(['ibuHamil.kehamilanAktif', 'kehamilan', 'jadwalPosyandu' => fn ($q) => $q->withoutGlobalScopes()])
            ->where('status_pelayanan', 'mangkir')
            ->whereMonth('tanggal_anc', $currentMonth)
            ->whereYear('tanggal_anc', $currentYear)
            // Role global tanpa posyandu_id: [] berarti semua posyandu (sama dengan bagian lain).
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->get()
            ->map(function ($k) {
                $bumil = $k->ibuHamil;
                $bumil->kunjungan_id = $k->id;
                $bumil->is_permanen = true;
                $bumil->forceFill($k->infoKunjunganRumah());

                return $bumil;
            });

        $mangkirPermanenNifas = KunjunganNifas::with(['kehamilan.ibu', 'jadwalPosyandu' => fn ($q) => $q->withoutGlobalScopes()])
            ->where('status_pelayanan', 'mangkir')
            ->whereMonth('tanggal_kunjungan', $currentMonth)
            ->whereYear('tanggal_kunjungan', $currentYear)
            // Role global tanpa posyandu_id: [] berarti semua posyandu (sama dengan bagian lain).
            ->when(! empty($posyanduIds), fn ($q) => $q->milikPosyandu($posyanduIds))
            ->get()
            ->map(function ($k) {
                $bumil = $k->kehamilan->ibu;
                $bumil->kunjungan_id = $k->id;
                $bumil->is_permanen = true;
                $bumil->forceFill($k->infoKunjunganRumah());
                $bumil->setRelation('kehamilans', collect([$k->kehamilan]));

                return $bumil;
            });

        // 2. Belum Hadir Dinamis
        $activeSessions = JadwalPosyandu::where('status', 'aktif')
            ->when(! empty($posyanduIds), fn ($q) => $q->whereIn('posyandu_id', $posyanduIds))
            ->get();

        $dynamicBalita = collect();
        $dynamicBumil = collect();
        $dynamicNifas = collect();

        if ($activeSessions->isNotEmpty()) {
            $activePosyanduIds = $activeSessions->pluck('posyandu_id')->toArray();
            $activeSessionIds = $activeSessions->pluck('id')->toArray();

            $dynamicBalita = Balita::whereIn('posyandu_id', $activePosyanduIds)
                ->sasaranPadaTanggal(Carbon::today()) // Umur dinilai pada tanggal sesi (hari ini)
                ->whereDoesntHave('kunjungans', function ($q) use ($activeSessionIds) {
                    $q->whereIn('jadwal_posyandu_id', $activeSessionIds);
                })->get()->map(function ($b) {
                    $b->is_permanen = false;

                    return $b;
                });

            $dynamicBumil = IbuHamil::whereIn('posyandu_id', $activePosyanduIds)
                ->with('kehamilanAktif')
                ->whereHas('kehamilans', fn ($k) => $k->where('status', 'aktif'))
                ->whereDoesntHave('kunjungans', function ($q) use ($activeSessionIds) {
                    $q->whereIn('jadwal_posyandu_id', $activeSessionIds);
                })->get()->map(function ($b) {
                    $b->is_permanen = false;

                    return $b;
                });

            $dynamicNifas = IbuHamil::whereIn('posyandu_id', $activePosyanduIds)
                ->with(['kehamilans' => fn ($q) => $q->where('status', 'selesai')->latest('tanggal_selesai')])
                ->whereHas('kehamilans', fn ($k) => $k->nifasPada(Carbon::today())) // sama dengan check-in & auto-mangkir
                ->whereDoesntHave('kehamilans.kunjunganNifas', function ($q) use ($activeSessionIds) {
                    $q->whereIn('jadwal_posyandu_id', $activeSessionIds);
                })->get()->map(function ($b) {
                    $b->is_permanen = false;

                    return $b;
                });
        }

        // Gabungkan
        $mergedBalita = $mangkirPermanenBalita->concat($dynamicBalita);
        $mergedBumil = $mangkirPermanenBumil->concat($dynamicBumil);
        $mergedNifas = $mangkirPermanenNifas->concat($dynamicNifas);

        return [
            'balita' => $mergedBalita,
            'ibu_hamil' => $mergedBumil,
            'ibu_nifas' => $mergedNifas,
        ];
    }
}
