<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/** Lihat migrasi create_riwayat_posyandu_sasaran_table dan Traits\MencatatRiwayatPosyandu. */
class RiwayatPosyanduSasaran extends Model
{
    protected $table = 'riwayat_posyandu_sasaran';

    protected $fillable = ['posyandu_id', 'mulai', 'selesai'];

    protected $casts = [
        'mulai' => 'date:Y-m-d',
        'selesai' => 'date:Y-m-d',
    ];

    public function sasaran(): MorphTo
    {
        return $this->morphTo()->withTrashed()->withoutGlobalScope('posyandu_tenant');
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }
}
