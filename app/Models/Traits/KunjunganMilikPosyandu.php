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

    /** Posyandu pemilik kunjungan; jatuh ke posyandu sasaran bila kunjungan tidak terikat sesi. */
    public function posyanduPemilikId(): ?int
    {
        $pemilik = $this->jadwal_posyandu_id
            ? JadwalPosyandu::withoutGlobalScopes()->whereKey($this->jadwal_posyandu_id)->value('posyandu_id')
            : null;

        return $pemilik ?? $this->posyanduSasaranSaatIni();
    }
}
