<?php

namespace App\Models;

use App\Models\Traits\KunjunganMilikPosyandu;
use App\Models\Traits\PosyanduTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class KunjunganBumil extends Model
{
    use LogsActivity, SoftDeletes;
    use PosyanduTenantScope;
    use KunjunganMilikPosyandu;

    /** Relasi ke sasaran, dipakai KunjunganMilikPosyandu::scopeDapatDibacaOleh. */
    public const RELASI_SASARAN = 'ibuHamil';

    protected function posyanduSasaranSaatIni(): ?int
    {
        return $this->ibuHamil?->posyandu_id;
    }

    protected $fillable = [
        'jadwal_posyandu_id',
        'ibu_hamil_id',
        'kehamilan_id',
        'tanggal_anc',
        'status_pelayanan',
        'jenis_kunjungan',

        'berat', 'tinggi', 'lila', 'tekanan_darah',

        'ttd_diterima', 'mbg', 'mt_bumil_kek',

        'mengikuti_kelas_ibu_hamil', 'edukasi', 'rujuk',

        'kader_pendaftaran_id', 'kader_pengukur_id', 'kader_pencatat_id',
        'nakes_tindakan_id', 'kader_penyuluh_id',
    ];

    protected $casts = [
        'tanggal_anc' => 'date:Y-m-d',
        'mt_bumil_kek' => 'boolean',
        'mengikuti_kelas_ibu_hamil' => 'boolean',
        'rujuk' => 'boolean',
        'edukasi' => 'boolean',
    ];

    // Preserve Frontend API compatibility
    protected $appends = ['nik_ibu'];

    public function getNikIbuAttribute()
    {
        return $this->ibuHamil ? $this->ibuHamil->nik : null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function ibuHamil(): BelongsTo
    {
        // Tanpa filter tenant: lihat KunjunganBalita::balita().
        return $this->belongsTo(IbuHamil::class)->withTrashed()->withoutGlobalScope('posyandu_tenant');
    }

    public function kehamilan(): BelongsTo
    {
        return $this->belongsTo(Kehamilan::class)->withTrashed();
    }

    public function kaderPendaftaran(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_pendaftaran_id');
    }

    public function kaderPengukur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_pengukur_id');
    }

    public function nakesTindakan(): BelongsTo
    {
        return $this->belongsTo(User::class, 'nakes_tindakan_id');
    }

    public function kaderPencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_pencatat_id');
    }

    public function kaderPenyuluh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'kader_penyuluh_id');
    }

    public function jadwalPosyandu(): BelongsTo
    {
        return $this->belongsTo(JadwalPosyandu::class, 'jadwal_posyandu_id');
    }
}
