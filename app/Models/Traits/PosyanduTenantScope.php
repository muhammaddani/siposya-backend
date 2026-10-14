<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait PosyanduTenantScope
{
    protected static function bootPosyanduTenantScope()
    {
        static::addGlobalScope('posyandu_tenant', function (Builder $builder) {
            if (auth()->hasUser()) {
                $user = auth()->user();
                if ($user->isLocalRole()) {
                    $posyanduIds = $user->posyandus->pluck('id')->toArray();
                    $table = $builder->getModel()->getTable();

                    $directTables = ['balitas', 'ibu_hamils', 'jadwal_posyandus'];
                    if (in_array($table, $directTables)) {
                        $builder->whereIn($table.'.posyandu_id', $posyanduIds);
                    } elseif (in_array($table, ['kunjungan_balitas', 'kunjungan_bumils', 'kunjungan_nifas'])) {
                        // Kunjungan milik posyandu TEMPAT LAYANAN (jadwal sesi), bukan posyandu
                        // sasaran saat ini, agar tidak "pindah" ikut sasaran yang dimutasi.
                        $builder->whereIn($table.'.jadwal_posyandu_id', function ($sub) use ($posyanduIds) {
                            $sub->select('id')->from('jadwal_posyandus')->whereIn('posyandu_id', $posyanduIds);
                        });
                    } elseif ($table === 'jadwal_monitoring_mpasis') {
                        $builder->whereHas('jadwalPosyandu', function ($q) use ($posyanduIds) {
                            $q->whereIn('posyandu_id', $posyanduIds);
                        });
                    }
                }
            }
        });
    }
}
