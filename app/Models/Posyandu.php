<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Posyandu extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $guarded = ['id'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logUnguarded()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function nagari(): BelongsTo
    {
        return $this->belongsTo(Nagari::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'posyandu_user')->withTimestamps();
    }

    public function balitas(): HasMany
    {
        return $this->hasMany(Balita::class);
    }

    public function ibuHamils(): HasMany
    {
        return $this->hasMany(IbuHamil::class);
    }

    public function jadwalPosyandus(): HasMany
    {
        return $this->hasMany(JadwalPosyandu::class);
    }
}
