<?php

namespace App\Models;

use App\Models\Traits\KunjunganMilikPosyandu;
use App\Models\Traits\PosyanduTenantScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class KunjunganNifas extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;
    use PosyanduTenantScope;
    use KunjunganMilikPosyandu;

    /** Relasi ke sasaran, dipakai KunjunganMilikPosyandu::scopeDapatDibacaOleh. */
    public const RELASI_SASARAN = 'kehamilan.ibu';

    protected function posyanduSasaranSaatIni(): ?int
    {
        return $this->kehamilan?->ibu?->posyandu_id;
    }

    protected $guarded = ['id'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logUnguarded()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    protected $casts = [
        'tanggal_kunjungan' => 'date:Y-m-d',
        'berat_badan' => 'decimal:2',
        'lila' => 'decimal:2',
        'pemberian_vit_a' => 'boolean',
        'menyusui' => 'boolean',
    ];

    public function kehamilan()
    {
        return $this->belongsTo(Kehamilan::class, 'kehamilan_id')->withTrashed();
    }

    public function jadwalPosyandu()
    {
        return $this->belongsTo(JadwalPosyandu::class, 'jadwal_posyandu_id');
    }

    public function kaderPendaftaran()
    {
        return $this->belongsTo(User::class, 'kader_pendaftaran_id');
    }

    public function kaderPengukur()
    {
        return $this->belongsTo(User::class, 'kader_pengukur_id');
    }

    public function kaderPencatat()
    {
        return $this->belongsTo(User::class, 'kader_pencatat_id');
    }

    public function nakesTindakan()
    {
        return $this->belongsTo(User::class, 'nakes_tindakan_id');
    }

    public function kaderPenyuluh()
    {
        return $this->belongsTo(User::class, 'kader_penyuluh_id');
    }
}
