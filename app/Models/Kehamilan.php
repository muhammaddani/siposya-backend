<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Kehamilan extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'ibu_hamil_id',
        'kehamilan_ke',
        'jarak_tahun',
        'jarak_bulan',
        'berat_badan_sebelum_hamil',
        'lila_baseline',
        'hpht',
        'kepemilikan_buku_kia',
        'status',
        'tanggal_selesai',
        'persalinan_ke',
        'tempat_persalinan',
        'catatan',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'hpht' => 'date:Y-m-d',
        'tanggal_selesai' => 'date:Y-m-d',
        'berat_badan_sebelum_hamil' => 'decimal:2',
        'lila_baseline' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function ibu(): BelongsTo
    {
        return $this->belongsTo(IbuHamil::class, 'ibu_hamil_id')->withTrashed();
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class);
    }

    public function kunjunganNifas(): HasMany
    {
        return $this->hasMany(KunjunganNifas::class, 'kehamilan_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
