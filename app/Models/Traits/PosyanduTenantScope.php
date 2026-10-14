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
                    } elseif ($table === 'kunjungan_balitas') {
                        $builder->whereHas('balita', function ($q) use ($posyanduIds) {
                            $q->whereIn('posyandu_id', $posyanduIds);
                        });
                    } elseif ($table === 'kunjungan_bumils') {
                        $builder->whereHas('ibuHamil', function ($q) use ($posyanduIds) {
                            $q->whereIn('posyandu_id', $posyanduIds);
                        });
                    } elseif ($table === 'kunjungan_nifas') {
                        $builder->whereHas('kehamilan', function ($q) use ($posyanduIds) {
                            $q->whereHas('ibu', function ($q2) use ($posyanduIds) {
                                $q2->whereIn('posyandu_id', $posyanduIds);
                            });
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
