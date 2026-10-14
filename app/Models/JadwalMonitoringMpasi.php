<?php

namespace App\Models;

use App\Models\Traits\PosyanduTenantScope;
use Carbon\Carbon;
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

    /**
     * Monitoring MPASI di lapangan hanya dilaksanakan pada bulan terakhir tiap triwulan
     * kalender (Maret, Juni, September, Desember).
     */
    public const BULAN_MONITORING = [3, 6, 9, 12];

    public static function isBulanMonitoring($tanggal): bool
    {
        return in_array(Carbon::parse($tanggal)->month, self::BULAN_MONITORING, true);
    }

    /** @throws \Exception 422 jika tanggal di luar bulan monitoring. */
    public static function pastikanBulanMonitoring($tanggal, string $konteks): void
    {
        if (! self::isBulanMonitoring($tanggal)) {
            throw new \Exception($konteks.' Jadwal MPASI hanya dapat dilaksanakan pada bulan Maret, Juni, September, atau Desember.', 422);
        }
    }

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
