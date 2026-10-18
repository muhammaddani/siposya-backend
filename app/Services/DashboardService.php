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
use App\Models\RiwayatPosyanduSasaran;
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
            'balitas_count' => $this->hitungSasaranPerPosyandu('balita', $bulan, $tahun, $acuan, $akhirBulan),
            'ibu_hamils_count' => $this->hitungSasaranPerPosyandu('bumil', $bulan, $tahun, $acuan, $akhirBulan),
            'ibu_nifas_count' => $this->hitungSasaranPerPosyandu('nifas', $bulan, $tahun, $acuan, $akhirBulan),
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
     * S per posyandu, setiap sasaran dihitung TEPAT SEKALI per bulan (keputusan pengguna):
     *  1. pernah datang bulan itu (kunjungan kategori ini, bukan mangkir) -> posyandu kunjungan
     *     TERAKHIR (pindah posyandu biasanya terjadi saat kunjungan; bila datang ke dua posyandu,
     *     posyandu terakhir yang menjadi tempatnya);
     *  2. tidak datang -> posyandu tempat ia terdaftar pada AKHIR BULAN (riwayat keanggotaan),
     *     asalkan sudah TERDAFTAR DI SISTEM (created_at) pada tanggal sesi posyandu tersebut.
     *     Pendaftar baru setelah sesi belum menjadi sasaran sesi itu (masuk S bulan berikutnya);
     *     pindahan yang sudah lama terdaftar tetap dihitung sekali di posyandu tujuan.
     * Syarat sasaran (umur, hamil, nifas, belum dihapus) tetap dinilai pada tanggal sesi posyandu
     * tersebut, atau akhir bulan bila posyandu itu tidak punya sesi.
     *
     * @param  'balita'|'bumil'|'nifas'  $kategori
     * @return array<int, int> posyandu_id => jumlah
     */
    private function hitungSasaranPerPosyandu(string $kategori, int $bulan, int $tahun, array $acuan, string $akhirBulan): array
    {
        $jumlah = [];
        foreach ($this->penempatanSasaran($kategori, $bulan, $tahun, $acuan, $akhirBulan) as $posyanduId) {
            $jumlah[$posyanduId] = ($jumlah[$posyanduId] ?? 0) + 1;
        }

        return $jumlah;
    }

    /**
     * Penempatan sasaran bulan itu: sasaran_id => posyandu_id, hanya sasaran yang memenuhi syarat
     * (dasar S dan D). Aturannya dijelaskan di hitungSasaranPerPosyandu.
     *
     * @return array<int, int>
     */
    private function penempatanSasaran(string $kategori, int $bulan, int $tahun, array $acuan, string $akhirBulan): array
    {
        [$modelClass, $syarat] = match ($kategori) {
            'balita' => [Balita::class, $this->syaratBalita()],
            'bumil' => [IbuHamil::class, $this->syaratBumil()],
            'nifas' => [IbuHamil::class, $this->syaratNifas()],
        };

        // sasaran_id => posyandu_id; kunjungan terakhir menimpa keanggotaan akhir bulan.
        $posyanduSasaran = $this->anggotaPadaTanggal($modelClass, $akhirBulan);
        $datang = $this->posyanduKunjunganTerakhir($kategori, $bulan, $tahun);
        foreach ($datang as $sasaranId => $posyanduId) {
            $posyanduSasaran[$sasaranId] = $posyanduId;
        }

        // Kelompokkan per tanggal acuan dan per datang/tidak, agar syarat dinilai dalam satu query.
        $kelompok = [];
        foreach ($posyanduSasaran as $sasaranId => $posyanduId) {
            $kelompok[$acuan[$posyanduId] ?? $akhirBulan][isset($datang[$sasaranId]) ? 'datang' : 'tidak'][] = $sasaranId;
        }
        if ($kelompok === []) {
            return [];
        }

        $tabel = (new $modelClass)->getTable();
        $memenuhi = $modelClass::withTrashed()
            ->withoutGlobalScope('posyandu_tenant')
            ->where(function ($w) use ($kelompok, $syarat, $tabel) {
                foreach ($kelompok as $tanggal => $perStatus) {
                    if (! empty($perStatus['datang'])) {
                        $w->orWhere(fn ($q) => $syarat($q->whereIn("{$tabel}.id", $perStatus['datang']), $tanggal));
                    }
                    if (! empty($perStatus['tidak'])) {
                        $w->orWhere(fn ($q) => $syarat(
                            $q->whereIn("{$tabel}.id", $perStatus['tidak'])->whereDate("{$tabel}.created_at", '<=', $tanggal),
                            $tanggal
                        ));
                    }
                }
            })
            ->pluck("{$tabel}.id");

        $penempatan = [];
        foreach ($memenuhi as $sasaranId) {
            $penempatan[(int) $sasaranId] = $posyanduSasaran[$sasaranId];
        }

        return $penempatan;
    }

    /**
     * D per posyandu dengan penempatan yang SAMA dengan S (keputusan pengguna): sasaran dihitung
     * datang di posyandu penempatannya bila punya kunjungan yang masuk laporan (selesai, atau kunjungan
     * rumah yang sudah diukur; lihat scopeMasukLaporan) di posyandu itu bulan ini.
     * Anak yang dilayani di A lalu di B pada bulan yang sama dihitung di B saja, sehingga D/S per
     * posyandu tidak melebihi 100%. Kunjungan sasaran yang dihapus SESUDAHNYA (pindah, meninggal)
     * tetap dihitung, karena kunjungannya memang terjadi; data dobel tidak pernah dihitung (syarat).
     *
     * @param  array<int, int>  $penempatan  sasaran_id => posyandu_id
     * @return array<int, int> posyandu_id => jumlah
     */
    private function hitungDatangPerPosyandu(string $kategori, int $bulan, int $tahun, array $penempatan): array
    {
        [$query, $kolomSasaran, $kolomTanggal] = $this->kunjunganKategori($kategori);
        $tabel = $query->getModel()->getTable();

        $selesai = [];
        $query->withoutGlobalScope('posyandu_tenant')
            ->join('jadwal_posyandus as jp', 'jp.id', '=', "{$tabel}.jadwal_posyandu_id")
            ->masukLaporan()
            ->whereMonth($kolomTanggal, $bulan)
            ->whereYear($kolomTanggal, $tahun)
            ->toBase()
            ->get(["{$kolomSasaran} as sasaran_id", 'jp.posyandu_id as posyandu_id'])
            ->each(function ($k) use (&$selesai) {
                $selesai[(int) $k->sasaran_id][(int) $k->posyandu_id] = true;
            });

        $jumlah = [];
        foreach ($penempatan as $sasaranId => $posyanduId) {
            if (isset($selesai[$sasaranId][$posyanduId])) {
                $jumlah[$posyanduId] = ($jumlah[$posyanduId] ?? 0) + 1;
            }
        }

        return $jumlah;
    }

    /** [query kunjungan, kolom id sasaran, kolom tanggal] per kategori (nifas: sasaran = ibu). */
    private function kunjunganKategori(string $kategori): array
    {
        return match ($kategori) {
            'balita' => [KunjunganBalita::query(), 'kunjungan_balitas.balita_id', 'kunjungan_balitas.tgl_kunjungan'],
            'bumil' => [KunjunganBumil::query(), 'kunjungan_bumils.ibu_hamil_id', 'kunjungan_bumils.tanggal_anc'],
            'nifas' => [
                KunjunganNifas::query()->join('kehamilans as kh', 'kh.id', '=', 'kunjungan_nifas.kehamilan_id'),
                'kh.ibu_hamil_id',
                'kunjungan_nifas.tanggal_kunjungan',
            ],
        };
    }

    /** sasaran_id => posyandu_id tempat sasaran tercatat pada tanggal (riwayat keanggotaan). */
    private function anggotaPadaTanggal(string $modelClass, string $tanggal): array
    {
        return RiwayatPosyanduSasaran::where('sasaran_type', $modelClass)
            ->whereDate('mulai', '<=', $tanggal)
            ->where(fn ($q) => $q->whereNull('selesai')->orWhereDate('selesai', '>', $tanggal))
            ->pluck('posyandu_id', 'sasaran_id')
            ->all();
    }

    /**
     * sasaran_id => posyandu_id kunjungan TERAKHIR bulan itu (bukan mangkir; termasuk kunjungan
     * rumah, yang milik posyandu sesinya). Bulan memakai tanggal kunjungan, sama dengan D.
     */
    private function posyanduKunjunganTerakhir(string $kategori, int $bulan, int $tahun): array
    {
        [$query, $kolomSasaran, $kolomTanggal] = $this->kunjunganKategori($kategori);
        $tabel = $query->getModel()->getTable();

        $terakhir = [];
        $query->withoutGlobalScope('posyandu_tenant')
            ->join('jadwal_posyandus as jp', 'jp.id', '=', "{$tabel}.jadwal_posyandu_id")
            ->where("{$tabel}.status_pelayanan", '!=', 'mangkir')
            ->whereMonth($kolomTanggal, $bulan)
            ->whereYear($kolomTanggal, $tahun)
            ->orderBy($kolomTanggal)
            ->orderBy("{$tabel}.id")
            ->toBase()
            ->get(["{$kolomSasaran} as sasaran_id", 'jp.posyandu_id as posyandu_id'])
            // Urut naik tanggal lalu id: baris terakhir per sasaran menimpa yang sebelumnya.
            ->each(function ($k) use (&$terakhir) {
                $terakhir[(int) $k->sasaran_id] = (int) $k->posyandu_id;
            });

        return $terakhir;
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

    /** Sasaran yang dihapus sebagai data dobel tidak pernah dihitung (bulan mana pun). */
    private function bukanDobel($query)
    {
        $kolom = $query->qualifyColumn('alasan_hapus');

        return $query->where(fn ($q) => $q->whereNull($kolom)->orWhere($kolom, '!=', 'dobel'));
    }

    private function syaratBalita(): callable
    {
        return fn ($q, string $tgl) => $this->bukanDobel($this->belumDihapusPada($q, $tgl))->sasaranPadaTanggal($tgl);
    }

    private function syaratBumil(): callable
    {
        return fn ($q, string $tgl) => $this->bukanDobel($this->belumDihapusPada($q, $tgl))
            ->whereHas('kehamilans', fn ($k) => $this->belumDihapusPada($k->withTrashed(), $tgl)->berlangsungPada($tgl));
    }

    private function syaratNifas(): callable
    {
        return fn ($q, string $tgl) => $this->bukanDobel($this->belumDihapusPada($q, $tgl))
            ->whereHas('kehamilans', fn ($k) => $this->belumDihapusPada($k->withTrashed(), $tgl)->nifasPada($tgl));
    }

    /**
     * Dapatkan Kinerja Posyandu (D/S)
     */
    public function getKinerjaPosyandu(array $filters, $user): array
    {
        $bulan = (int) ($filters['bulan'] ?? now()->month);
        $tahun = (int) ($filters['tahun'] ?? now()->year);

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

        $acuan = $this->tanggalSesiPerPosyandu($bulan, $tahun);
        $akhirBulan = Carbon::createFromDate($tahun, $bulan, 1)->endOfMonth()->toDateString();
        $filterPosyandu = (! $isGlobal || $posyanduId) ? $posyanduIds : null;

        // S & D dari penempatan yang sama: tiap sasaran tepat sekali per bulan, D selalu bagian dari S.
        $kinerja = [];
        foreach (['balita' => 'balita', 'ibu_hamil' => 'bumil', 'ibu_nifas' => 'nifas'] as $kunci => $kategori) {
            $penempatan = $this->penempatanSasaran($kategori, $bulan, $tahun, $acuan, $akhirBulan);
            $perPosyandu = [];
            foreach ($penempatan as $pid) {
                $perPosyandu[$pid] = ($perPosyandu[$pid] ?? 0) + 1;
            }
            $s = $this->totalSasaran($perPosyandu, $filterPosyandu);
            $d = $this->totalSasaran($this->hitungDatangPerPosyandu($kategori, $bulan, $tahun, $penempatan), $filterPosyandu);
            $kinerja[$kunci] = [
                'sasaran_s' => $s,
                'datang_d' => $d,
                'persentase_kehadiran' => $s > 0 ? round(($d / $s) * 100, 2) : 0,
            ];
        }

        return [
            'periode' => [
                'bulan' => $bulan,
                'tahun' => $tahun,
            ],
            'balita' => $kinerja['balita'],
            'ibu_hamil' => $kinerja['ibu_hamil'],
            'ibu_nifas' => $kinerja['ibu_nifas'],
        ];
    }
}
