<?php

namespace App\Models\Traits;

use App\Models\JadwalPosyandu;
use Carbon\Carbon;

/**
 * Kepemilikan kunjungan (balita, bumil, nifas).
 *
 * Kunjungan MILIK posyandu tempat layanan diberikan (posyandu jadwal sesi), bukan posyandu
 * tempat sasaran terdaftar saat ini. Pemilik yang boleh mengubah, dan kunjungan masuk ke
 * laporan/ekspor/dashboard pemilik. Posyandu tempat sasaran terdaftar saat ini hanya boleh
 * MEMBACA riwayatnya (kesinambungan pemantauan setelah mutasi).
 *
 * Model pemakai mendefinisikan RELASI_SASARAN dan posyanduSasaranSaatIni().
 */
trait KunjunganMilikPosyandu
{
    /**
     * Kunjungan rumah (sweeping) boleh diisi tidak berurutan. Status dihitung dari langkah yang
     * sudah terisi (langkah pertama yang kosong; semua terisi = selesai). Dulu status hanya maju
     * dari status persis sebelumnya, sehingga sweeping yang melewati satu langkah tidak pernah
     * selesai sampai cron akhir bulan. Tanggal kunjungan rumah = tanggal pengukuran pertama
     * (dulu tanggal tombol "Kunjungan Rumah" ditekan, walau diukur di hari lain).
     */
    protected static function bootKunjunganMilikPosyandu(): void
    {
        static::saving(function ($kunjungan) {
            if ($kunjungan->jenis_kunjungan !== 'kunjungan_rumah'
                || ! str_starts_with((string) $kunjungan->status_pelayanan, 'antri_meja_')) {
                return;
            }

            if ($kunjungan->kader_pengukur_id && $kunjungan->isDirty('kader_pengukur_id')
                && $kunjungan->getOriginal('kader_pengukur_id') === null) {
                $kunjungan->{$kunjungan->kolomTanggalKunjungan()} = Carbon::today();
            }

            $kunjungan->status_pelayanan = match (true) {
                ! $kunjungan->kader_pengukur_id => 'antri_meja_2',
                ! $kunjungan->kader_pencatat_id => 'antri_meja_3',
                ! $kunjungan->nakes_tindakan_id => 'antri_meja_4',
                ! $kunjungan->kader_penyuluh_id => 'antri_meja_5',
                default => 'selesai',
            };
        });
    }

    /** Kolom sasaran kunjungan (nifas: kehamilan, satu ibu per kehamilan). */
    public function kolomSasaranKunjungan(): string
    {
        return [
            'kunjungan_balitas' => 'balita_id',
            'kunjungan_bumils' => 'ibu_hamil_id',
            'kunjungan_nifas' => 'kehamilan_id',
        ][$this->getTable()];
    }

    /**
     * Kunjungan yang masuk laporan (ekspor Format 2/5/6 dan D dasbor): selesai, atau kunjungan rumah
     * yang sudah diukur (Langkah 2) walau langkah lain belum lengkap. Syaratnya sama dengan
     * autoCloseHangingSweeping, sehingga hasil tidak bergantung pada scheduler atau tanggal unduh
     * (keputusan pengguna 2026-10-18). Kolom dari langkah yang belum diisi diekspor kosong.
     */
    public function scopeMasukLaporan($query)
    {
        $tabel = $this->getTable();

        return $query->where(fn ($q) => $q->where("{$tabel}.status_pelayanan", 'selesai')
            ->orWhere(fn ($w) => $w->where("{$tabel}.jenis_kunjungan", 'kunjungan_rumah')
                ->where("{$tabel}.status_pelayanan", '!=', 'mangkir')
                ->whereNotNull("{$tabel}.kader_pengukur_id")));
    }

    /**
     * Hanya kunjungan di posyandu kunjungan TERAKHIR sasaran pada bulan itu (aturan penempatan
     * S/D, keputusan pengguna): anak yang dilayani di A lalu di B pada bulan yang sama hanya
     * masuk ekspor B, agar tidak tercatat dua kali di e-PPGBM.
     */
    public function scopeTerakhirDiBulan($query, int $bulan, int $tahun)
    {
        $tabel = $this->getTable();
        $sasaran = $this->kolomSasaranKunjungan();
        $tgl = $this->kolomTanggalKunjungan();

        return $query->whereNotExists(function ($q) use ($tabel, $sasaran, $tgl, $bulan, $tahun) {
            $q->selectRaw('1')->from("{$tabel} as lain")
                ->join('jadwal_posyandus as jp_lain', 'jp_lain.id', '=', 'lain.jadwal_posyandu_id')
                ->join('jadwal_posyandus as jp_ini', 'jp_ini.id', '=', "{$tabel}.jadwal_posyandu_id")
                ->whereColumn("lain.{$sasaran}", "{$tabel}.{$sasaran}")
                ->whereNull('lain.deleted_at')
                ->where('lain.status_pelayanan', '!=', 'mangkir')
                ->whereColumn('jp_lain.posyandu_id', '!=', 'jp_ini.posyandu_id')
                ->whereMonth("lain.{$tgl}", $bulan)
                ->whereYear("lain.{$tgl}", $tahun)
                ->where(fn ($w) => $w->whereColumn("lain.{$tgl}", '>', "{$tabel}.{$tgl}")
                    ->orWhere(fn ($w2) => $w2->whereColumn("lain.{$tgl}", "{$tabel}.{$tgl}")->whereColumn('lain.id', '>', "{$tabel}.id")));
        });
    }

    public function kolomTanggalKunjungan(): string
    {
        return [
            'kunjungan_balitas' => 'tgl_kunjungan',
            'kunjungan_bumils' => 'tanggal_anc',
            'kunjungan_nifas' => 'tanggal_kunjungan',
        ][$this->getTable()];
    }

    /**
     * Alasan kunjungan rumah tidak boleh dimulai HARI INI. Tanggal kegiatan pindah ke hari ini,
     * jadi kelayakan dinilai ulang (umur balita < 60 bulan, kehamilan masih berlangsung, nifas
     * 0-42 hari), dan hanya untuk mangkir dari sesi bulan berjalan (daftar mangkir & penutupan
     * sweeping akhir bulan per bulan berjalan). Dulu: nifas hari ke-55 / ANC sesudah melahirkan
     * tetap tercatat dan terekspor.
     */
    public function alasanTidakBisaSweeping(): ?string
    {
        $hariIni = Carbon::today();
        $tanggalSesi = $this->relationLoaded('jadwalPosyandu')
            ? $this->jadwalPosyandu?->tanggal_sesi
            : JadwalPosyandu::withoutGlobalScopes()->whereKey($this->jadwal_posyandu_id)->value('tanggal_sesi');
        if (! $tanggalSesi || ! Carbon::parse($tanggalSesi)->isSameMonth($hariIni)) {
            return 'Kunjungan rumah hanya dapat dilakukan untuk sasaran yang tidak hadir di sesi bulan berjalan.';
        }

        return match ($this->getTable()) {
            'kunjungan_balitas' => $this->balita?->isSasaranPadaTanggal($hariIni)
                ? null : 'Anak ini sudah tidak termasuk sasaran balita pada hari ini (usia 60 bulan atau lebih).',
            'kunjungan_bumils' => $this->kehamilan?->berlangsungPadaTanggal($hariIni)
                ? null : 'Kehamilan ini sudah berakhir (persalinan/keguguran), sehingga kunjungan ANC tidak dapat dilakukan. Ibu masuk sasaran nifas pada sesi posyandu berikutnya.',
            'kunjungan_nifas' => $this->kehamilan?->nifasPadaTanggal($hariIni)
                ? null : 'Masa nifas ibu ini (42 hari pasca-salin) sudah terlewati pada hari ini.',
            default => null,
        };
    }

    /**
     * Hari terakhir kunjungan rumah masih bisa dilakukan, bila jatuh sebelum akhir bulan berjalan
     * (setelah itu sweeping ditutup): balita sehari sebelum genap 60 bulan, nifas hari ke-42.
     * Ibu hamil: tidak diketahui (tergantung tanggal persalinan), null.
     */
    public function batasKunjunganRumah(): ?Carbon
    {
        $batas = match ($this->getTable()) {
            'kunjungan_balitas' => $this->balita?->tgl_lahir
                ? Carbon::parse($this->balita->tgl_lahir)->startOfDay()->addMonthsNoOverflow(60)->subDay() : null,
            'kunjungan_nifas' => $this->kehamilan?->status === 'selesai' && $this->kehamilan?->tanggal_selesai
                ? Carbon::parse($this->kehamilan->tanggal_selesai)->startOfDay()->addDays(42) : null,
            default => null,
        };

        return $batas && $batas->lt(Carbon::today()->endOfMonth()->startOfDay()) ? $batas : null;
    }

    /** Info kunjungan rumah untuk daftar mangkir (FE menonaktifkan tombol / memberi penanda). */
    public function infoKunjunganRumah(): array
    {
        $alasan = $this->alasanTidakBisaSweeping();

        return [
            'bisa_kunjungan_rumah' => $alasan === null,
            'alasan_tidak_bisa_kunjungan_rumah' => $alasan,
            'batas_kunjungan_rumah' => $alasan === null ? $this->batasKunjunganRumah()?->toDateString() : null,
        ];
    }

    /** Kunjungan sesi (bukan kunjungan rumah/sweeping yang berjalan sampai akhir bulan). */
    public function scopeBukanKunjunganRumah($query)
    {
        $kolom = $query->qualifyColumn('jenis_kunjungan');

        return $query->where(fn ($q) => $q->whereNull($kolom)->orWhere($kolom, '!=', 'kunjungan_rumah'));
    }

    /** Kunjungan yang terjadi di sesi milik posyandu-posyandu ini. */
    public function scopeMilikPosyandu($query, array $posyanduIds)
    {
        return $query->whereIn($query->qualifyColumn('jadwal_posyandu_id'), function ($sub) use ($posyanduIds) {
            $sub->select('id')->from('jadwal_posyandus')->whereIn('posyandu_id', $posyanduIds);
        });
    }

    /**
     * Kunjungan yang boleh DIBACA user: milik posyandu user, atau sasarannya kini terdaftar
     * di posyandu user (riwayat). Role global tidak dibatasi (sama seperti sebelumnya).
     */
    public function scopeDapatDibacaOleh($query, $user)
    {
        $query->withoutGlobalScope('posyandu_tenant');

        if (! $user->isLocalRole()) {
            return $query;
        }

        $ids = $user->posyandus->pluck('id')->all();

        return $query->where(function ($q) use ($ids) {
            $q->milikPosyandu($ids)
                ->orWhereHas(static::RELASI_SASARAN, fn ($s) => $s->whereIn('posyandu_id', $ids));
        });
    }

    /**
     * Record mangkir (catatan ketidakhadiran) tidak boleh diisi langsung. Sweeping harus dimulai
     * dulu agar menjadi kunjungan rumah; data pada record mangkir tidak pernah terekspor.
     *
     * @throws \Exception 422
     */
    public function pastikanBukanMangkir(): void
    {
        if ($this->status_pelayanan === 'mangkir') {
            throw new \Exception('Sasaran ini tercatat tidak hadir (mangkir). Mulai sweeping (kunjungan rumah) terlebih dahulu sebelum mengisi data pelayanan.', 422);
        }
    }

    /**
     * Alasan kunjungan tidak boleh dibatalkan (dihapus), atau null bila boleh. Pembatalan hanya
     * untuk salah daftar: check-in di sesi posyandu HARI INI yang belum masuk Langkah 2.
     * Kunjungan rumah (sweeping) dan catatan ketidakhadiran adalah bukti layanan, bukan salah daftar.
     */
    public function alasanTidakBisaDibatalkan(): ?string
    {
        if ($this->status_pelayanan !== 'antri_meja_2') {
            return 'Tidak dapat membatalkan kunjungan karena pelayanan sudah berjalan di Langkah 3, 4, atau 5.';
        }

        if ($this->jenis_kunjungan !== 'posyandu') {
            return 'Hanya pendaftaran (check-in) di sesi posyandu yang dapat dibatalkan. Kunjungan rumah (sweeping) tidak dapat dihapus.';
        }

        $tanggalSesi = JadwalPosyandu::withoutGlobalScopes()->whereKey($this->jadwal_posyandu_id)->value('tanggal_sesi');
        if (! $tanggalSesi || ! \Carbon\Carbon::parse($tanggalSesi)->isToday()) {
            return 'Pendaftaran dari sesi yang sudah lewat tidak dapat dibatalkan.';
        }

        return null;
    }

    /** Posyandu pemilik kunjungan; jatuh ke posyandu sasaran bila kunjungan tidak terikat sesi. */
    public function posyanduPemilikId(): ?int
    {
        $pemilik = $this->jadwal_posyandu_id
            ? JadwalPosyandu::withoutGlobalScopes()->whereKey($this->jadwal_posyandu_id)->value('posyandu_id')
            : null;

        return $pemilik ?? $this->posyanduSasaranSaatIni();
    }
}
