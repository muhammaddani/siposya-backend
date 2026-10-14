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

        // posyandu_id => jumlah, per kategori (nama atribut dipertahankan untuk FE).
        $jumlah = [
            'balitas_count' => $this->hitungSasaranPerPosyandu(Balita::class, $this->syaratBalita(), $acuan, $akhirBulan),
            'ibu_hamils_count' => $this->hitungSasaranPerPosyandu(IbuHamil::class, $this->syaratBumil(), $acuan, $akhirBulan),
            'ibu_nifas_count' => $this->hitungSasaranPerPosyandu(IbuHamil::class, $this->syaratNifas(), $acuan, $akhirBulan),
        ];
        $isiJumlah = function ($model, array $posyanduIds) use ($jumlah) {
            foreach ($jumlah as $atribut => $perPosyandu) {
                $model->setAttribute($atribut, array_sum(array_intersect_key($perPosyandu, array_flip($posyanduIds))));
            }

            return $model;
        };

        if ($user->isGlobalRole()) {
            // Nagari = nagari posyandu tempat sasaran tercatat pada tanggal acuan.
            $posyanduPerNagari = Posyandu::withTrashed()->get(['id', 'nagari_id'])->groupBy('nagari_id');

            return [
                'data' => Nagari::get()->map(fn ($nagari) => $isiJumlah($nagari, $posyanduPerNagari->get($nagari->id)?->pluck('id')->all() ?? [])),
                'type' => 'nagari',
            ];
        }

        return [
            'data' => Posyandu::whereIn('id', $user->posyandus->pluck('id')->toArray())->get()->map(fn ($p) => $isiJumlah($p, [$p->id])),
            'type' => 'posyandu',
        ];
    }

    /**
     * S per posyandu: sasaran yang TERCATAT di posyandu itu (riwayat keanggotaan) pada tanggal
     * acuan posyandu tersebut dan memenuhi $syarat pada tanggal itu. Posyandu tanpa sesi di
     * bulan laporan memakai $tanpaSesi (akhir bulan). Anak yang pindah di tengah bulan dihitung
     * di posyandu tempat ia tercatat pada tanggal sesi masing-masing posyandu.
     *
     * @return array<int, int> posyandu_id => jumlah
     */
    private function hitungSasaranPerPosyandu(string $modelClass, callable $syarat, array $acuan, string $tanpaSesi): array
    {
        $tabel = (new $modelClass)->getTable();

        return $modelClass::withTrashed()
            // Keanggotaan diambil dari riwayat, bukan posyandu_id saat ini (yang dipakai tenant scope).
            ->withoutGlobalScope('posyandu_tenant')
            ->join('riwayat_posyandu_sasaran as rp', function ($j) use ($tabel, $modelClass) {
                $j->on('rp.sasaran_id', '=', "{$tabel}.id")->where('rp.sasaran_type', '=', $modelClass);
            })
            ->where(function ($w) use ($acuan, $tanpaSesi, $syarat) {
                foreach ($acuan as $posyanduId => $tanggal) {
                    $w->orWhere(fn ($q) => $syarat($this->tercatatPada($q->where('rp.posyandu_id', $posyanduId), $tanggal), $tanggal));
                }
                $w->orWhere(fn ($q) => $syarat($this->tercatatPada($q->whereNotIn('rp.posyandu_id', array_keys($acuan)), $tanpaSesi), $tanpaSesi));
            })
            ->groupBy('rp.posyandu_id')
            ->selectRaw("rp.posyandu_id as posyandu_riwayat, count(distinct {$tabel}.id) as jumlah")
            ->toBase()
            ->get()
            ->mapWithKeys(fn ($r) => [(int) $r->posyandu_riwayat => (int) $r->jumlah])
            ->all();
    }

    /** Baris riwayat (alias rp) yang berlaku pada tanggal: mulai <= tanggal < selesai. */
    private function tercatatPada($query, string $tanggal)
    {
        return $query->whereDate('rp.mulai', '<=', $tanggal)
            ->where(fn ($q) => $q->whereNull('rp.selesai')->orWhereDate('rp.selesai', '>', $tanggal));
    }

    /** Jumlahkan S untuk posyandu tertentu, atau semua posyandu bila $posyanduIds null. */
    private function totalSasaran(array $perPosyandu, ?array $posyanduIds): int
    {
        return $posyanduIds === null
            ? array_sum($perPosyandu)
            : array_sum(array_intersect_key($perPosyandu, array_flip(array_map('intval', $posyanduIds))));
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

        // S dinilai pada tanggal sesi tiap posyandu, menurut riwayat keanggotaan posyandu.
        $filterPosyandu = (! $isGlobal || $posyanduId) ? $posyanduIds : null;
        $sasaranBalita = $this->totalSasaran($this->hitungSasaranPerPosyandu(Balita::class, $this->syaratBalita(), $acuan, $akhirBulan), $filterPosyandu);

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
        $sasaranBumil = $this->totalSasaran($this->hitungSasaranPerPosyandu(IbuHamil::class, $this->syaratBumil(), $acuan, $akhirBulan), $filterPosyandu);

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
        $sasaranNifas = $this->totalSasaran($this->hitungSasaranPerPosyandu(IbuHamil::class, $this->syaratNifas(), $acuan, $akhirBulan), $filterPosyandu);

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
