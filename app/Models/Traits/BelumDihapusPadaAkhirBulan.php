<?php

namespace App\Models\Traits;

use Carbon\Carbon;

/**
 * Untuk laporan bulanan atas model soft delete: data yang sudah dihapus pada atau sebelum akhir
 * bulan laporan (mis. salah input yang langsung dihapus) tidak ikut, sedangkan yang dihapus
 * sesudahnya (lulus, mutasi belakangan) tetap ikut. Ekspor ulang bulan lama memberi hasil sama.
 * Dipakai bersama withTrashed().
 */
trait BelumDihapusPadaAkhirBulan
{
    public function scopeBelumDihapusPadaAkhirBulan($query, int $bulan, int $tahun)
    {
        $akhirBulan = Carbon::create($tahun, $bulan, 1)->endOfMonth();
        $kolom = $query->qualifyColumn($this->getDeletedAtColumn());

        return $query->where(function ($q) use ($kolom, $akhirBulan) {
            $q->whereNull($kolom)->orWhere($kolom, '>', $akhirBulan);
        });
    }
}
