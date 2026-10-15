<?php

namespace App\Models\Traits;

use App\Models\JadwalPosyandu;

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
    /** Kunjungan yang terjadi di sesi milik posyandu-posyandu ini. */
    /** Kunjungan sesi (bukan kunjungan rumah/sweeping yang berjalan sampai akhir bulan). */
    public function scopeBukanKunjunganRumah($query)
    {
        $kolom = $query->qualifyColumn('jenis_kunjungan');

        return $query->where(fn ($q) => $q->whereNull($kolom)->orWhere($kolom, '!=', 'kunjungan_rumah'));
    }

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
