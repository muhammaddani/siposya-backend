<?php

namespace App\Models;

use App\Models\Traits\PosyanduTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JadwalMonitoringMpasi extends Model
{
    use LogsActivity, SoftDeletes;
    use PosyanduTenantScope;

    protected $table = 'jadwal_monitoring_mpasis';

    protected $guarded = ['id'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['jadwal_posyandu_id', 'status_acc'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function jadwalPosyandu(): BelongsTo
    {
        return $this->belongsTo(JadwalPosyandu::class);
    }

    public function dijadwalkanOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dijadwalkan_oleh');
    }

    public function accOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acc_oleh');
    }

    public function petugas(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'jadwal_mpasi_petugas', 'jadwal_mpasi_id', 'user_id')->withTimestamps();
    }
}
