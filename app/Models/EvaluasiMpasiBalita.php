<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class EvaluasiMpasiBalita extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'balita_id',
        'jadwal_mpasi_id',
        'tanggal_monitoring',
        'asi',
        'mpasi_sereal',
        'mpasi_kacang',
        'mpasi_susu',
        'mpasi_daging_unggas',
        'mpasi_telur',
        'mpasi_buah_sayur_vita',
        'mpasi_buah_sayur_lain',
        'dapat_intervensi',

        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_monitoring' => 'date:Y-m-d',
        'asi' => 'boolean',
        'mpasi_sereal' => 'boolean',
        'mpasi_kacang' => 'boolean',
        'mpasi_susu' => 'boolean',
        'mpasi_daging_unggas' => 'boolean',
        'mpasi_telur' => 'boolean',
        'mpasi_buah_sayur_vita' => 'boolean',
        'mpasi_buah_sayur_lain' => 'boolean',
        'dapat_intervensi' => 'boolean',
    ];

    protected $appends = ['umur_bulan', 'nik_balita'];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function balita(): BelongsTo
    {
        // Tanpa filter tenant: evaluasi tetap terbaca utuh oleh pemilik jadwal walau balita pindah.
        return $this->belongsTo(Balita::class)->withTrashed()->withoutGlobalScope('posyandu_tenant');
    }

    /**
     * Posyandu pemilik evaluasi: posyandu jadwal sesi tempat monitoring dilakukan,
     * bukan posyandu balita saat ini (sama dengan KunjunganMilikPosyandu).
     */
    public function posyanduPemilikId(): ?int
    {
        // Pakai relasi yang sudah di-eager-load (daftar evaluasi) agar tidak query per baris.
        if ($this->relationLoaded('jadwalMpasi') && $this->jadwalMpasi?->relationLoaded('jadwalPosyandu')) {
            return $this->jadwalMpasi->jadwalPosyandu?->posyandu_id ?? $this->balita?->posyandu_id;
        }

        $jadwalPosyanduId = $this->jadwalPosyanduIdSesi();
        $pemilik = $jadwalPosyanduId
            ? JadwalPosyandu::withoutGlobalScopes()->whereKey($jadwalPosyanduId)->value('posyandu_id')
            : null;

        return $pemilik ?? $this->balita?->posyandu_id;
    }

    /** jadwal_posyandu_id sesi tempat monitoring dilakukan (lewat jadwal MPASI-nya). */
    private function jadwalPosyanduIdSesi(): ?int
    {
        if (! $this->jadwal_mpasi_id) {
            return null;
        }
        if ($this->relationLoaded('jadwalMpasi')) {
            return $this->jadwalMpasi?->jadwal_posyandu_id;
        }

        return JadwalMonitoringMpasi::withoutGlobalScopes()->whereKey($this->jadwal_mpasi_id)->value('jadwal_posyandu_id');
    }

    /**
     * Kunjungan tempat monitoring dilakukan: kunjungan balita di sesi jadwal MPASI-nya, pada
     * tanggal monitoring (tanggal sesi untuk check-in, tanggal kunjungan rumah untuk sweeping).
     */
    public static function kunjunganUntuk(int $balitaId, ?int $jadwalPosyanduId, $tanggal): ?KunjunganBalita
    {
        if (! $jadwalPosyanduId) {
            return null;
        }

        return KunjunganBalita::withoutGlobalScope('posyandu_tenant')
            ->where('balita_id', $balitaId)
            ->where('jadwal_posyandu_id', $jadwalPosyanduId)
            ->whereDate('tgl_kunjungan', Carbon::parse($tanggal)->toDateString())
            ->first();
    }

    public function kunjunganTerkait(): ?KunjunganBalita
    {
        return static::kunjunganUntuk($this->balita_id, $this->jadwalPosyanduIdSesi(), $this->tanggal_monitoring);
    }

    public function jadwalMpasi(): BelongsTo
    {
        return $this->belongsTo(JadwalMonitoringMpasi::class, 'jadwal_mpasi_id');
    }

    public function getNikBalitaAttribute()
    {
        return $this->balita ? $this->balita->nik : null;
    }

    public function getUmurBulanAttribute()
    {
        if (! $this->balita || ! $this->balita->tgl_lahir || ! $this->tanggal_monitoring) {
            return null;
        }

        $birthDate = Carbon::parse($this->balita->tgl_lahir);
        $monitoringDate = Carbon::parse($this->tanggal_monitoring);

        return (int) $birthDate->diffInMonths($monitoringDate);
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
