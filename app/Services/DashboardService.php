<?php

namespace App\Services;

use App\Models\Balita;
use App\Models\IbuHamil;
use App\Models\JadwalPosyandu;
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
        $bulan = (int) ($filters['bulan'] ?? now()->month);
        $tahun = (int) ($filters['tahun'] ?? now()->year);
        $acuan = $this->tanggalSesiPerPosyandu($bulan, $tahun);
        $akhirBulan = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();

        $hitung = [
            'balitas' => fn ($q) => $this->sasaranPadaTanggalAcuan($q->withTrashed(), $acuan, $akhirBulan, $this->syaratBalita()),
            'ibuHamils' => fn ($q) => $this->sasaranPadaTanggalAcuan($q->withTrashed(), $acuan, $akhirBulan, $this->syaratBumil()),
            'ibuHamils as ibu_nifas_count' => fn ($q) => $this->sasaranPadaTanggalAcuan($q->withTrashed(), $acuan, $akhirBulan, $this->syaratNifas()),
        ];

        if ($user->isGlobalRole()) {
            return [
                'data' => Nagari::withCount($hitung)->get(),
                'type' => 'nagari',
            ];
        }

        return [
            'data' => Posyandu::whereIn('id', $user->posyandus->pluck('id')->toArray())->withCount($hitung)->get(),
            'type' => 'posyandu',
        ];
    }

    /**
     * Tanggal acuan sasaran tiap posyandu dalam satu bulan = tanggal sesi posyandu yang disetujui.
     * Umur dan status sasaran dinilai pada tanggal kegiatan, sama dengan aturan check-in dan
     * pembuatan mangkir saat sesi ditutup, sehingga S dan D memakai definisi yang sama.
     *
     * @return array<int, string> posyandu_id => Y-m-d
     */
    private function tanggalSesiPerPosyandu(int $bulan, int $tahun): array
    {
        return JadwalPosyandu::whereMonth('tanggal_sesi', $bulan)
            ->whereYear('tanggal_sesi', $tahun)
            ->where('status_acc', 'disetujui')
            ->get(['posyandu_id', 'tanggal_sesi'])
            ->groupBy('posyandu_id')
            ->map(fn ($sesi) => $sesi->map(fn ($j) => Carbon::parse($j->tanggal_sesi)->toDateString())->min())
            ->all();
    }

    /**
     * Batasi query ke sasaran pada tanggal acuan masing-masing posyandu. Posyandu tanpa sesi
     * di bulan laporan memakai $tanpaSesi (akhir bulan). Query harus sudah withTrashed().
     */
    private function sasaranPadaTanggalAcuan($query, array $acuan, string $tanpaSesi, callable $syarat)
    {
        $kolomPosyandu = $query->qualifyColumn('posyandu_id');

        return $query->where(function ($w) use ($acuan, $tanpaSesi, $syarat, $kolomPosyandu) {
            foreach ($acuan as $posyanduId => $tanggal) {
                $w->orWhere(fn ($q) => $syarat($q->where($kolomPosyandu, $posyanduId), $tanggal));
            }
            $w->orWhere(fn ($q) => $syarat($q->whereNotIn($kolomPosyandu, array_keys($acuan)), $tanpaSesi));
        });
    }

    /** Data yang dihapus (lulus/mutasi) setelah tanggal acuan tetap dihitung untuk tanggal itu. */
    private function belumDihapusPada($query, string $tanggal)
    {
        $kolom = $query->qualifyColumn('deleted_at');

        return $query->where(fn ($q) => $q->whereNull($kolom)->orWhereDate($kolom, '>', $tanggal));
    }

    private function syaratBalita(): callable
    {
        return fn ($q, string $tgl) => $this->belumDihapusPada($q, $tgl)->sasaranPadaTanggal($tgl);
    }

    private function syaratBumil(): callable
    {
        return fn ($q, string $tgl) => $this->belumDihapusPada($q, $tgl)
            ->whereHas('kehamilans', fn ($k) => $this->belumDihapusPada($k->withTrashed(), $tgl)->berlangsungPada($tgl));
    }

    private function syaratNifas(): callable
    {
        return fn ($q, string $tgl) => $this->belumDihapusPada($q, $tgl)
            ->whereHas('kehamilans', fn ($k) => $this->belumDihapusPada($k->withTrashed(), $tgl)->nifasPada($tgl));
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
        $acuan = $this->tanggalSesiPerPosyandu((int) $bulan, (int) $tahun);
        $akhirBulan = $targetDate->toDateString();

        // S dinilai pada tanggal sesi tiap posyandu (lihat tanggalSesiPerPosyandu).
        $querySasaranBalita = $this->sasaranPadaTanggalAcuan(Balita::withTrashed(), $acuan, $akhirBulan, $this->syaratBalita());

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
        $querySasaranBumil = $this->sasaranPadaTanggalAcuan(IbuHamil::withTrashed(), $acuan, $akhirBulan, $this->syaratBumil());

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
        $querySasaranNifas = $this->sasaranPadaTanggalAcuan(IbuHamil::withTrashed(), $acuan, $akhirBulan, $this->syaratNifas());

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
