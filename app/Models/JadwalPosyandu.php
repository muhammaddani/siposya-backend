<?php

namespace App\Models;

use App\Models\Traits\PosyanduTenantScope;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class JadwalPosyandu extends Model
{
    use LogsActivity, SoftDeletes;
    use PosyanduTenantScope;

    protected $table = 'jadwal_posyandus';

    protected $guarded = ['id'];

    /**
     * Sesi tempat check-in hari ini: berstatus aktif DAN bertanggal hari ini.
     * Sesi lama yang lupa ditutup tidak boleh menerima kunjungan baru, karena tanggal
     * kunjungan, umur sasaran, dan laporan bulanan mengikuti tanggal sesi.
     *
     * @throws \Exception 422 bila tidak ada sesi aktif hari ini
     */
    public static function sesiCheckInHariIni(int $posyanduId): self
    {
        $sesi = self::where('posyandu_id', $posyanduId)
            ->where('status', 'aktif')
            ->whereDate('tanggal_sesi', Carbon::today()->toDateString())
            ->first();

        if ($sesi) {
            return $sesi;
        }

        $sesiLama = self::where('posyandu_id', $posyanduId)
            ->where('status', 'aktif')
            ->whereDate('tanggal_sesi', '<', Carbon::today()->toDateString())
            ->orderBy('tanggal_sesi')
            ->first();

        if ($sesiLama) {
            throw new \Exception('Gagal Mendaftar: sesi Posyandu tanggal '.Carbon::parse($sesiLama->tanggal_sesi)->format('d-m-Y')
                .' masih aktif dan belum ditutup. Tutup sesi tersebut terlebih dahulu, lalu buka sesi hari ini.', 422);
        }

        throw new \Exception('Gagal Mendaftar: Sesi Posyandu belum dibuka oleh Bidan.', 422);
    }

    protected $casts = [
        'tanggal_sesi' => 'date:Y-m-d',
        'waktu_buka' => 'datetime',
        'waktu_tutup' => 'datetime',
    ];

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function dijadwalkanOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dijadwalkan_oleh');
    }

    public function dibukaOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibuka_oleh');
    }

    public function ditutupOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditutup_oleh');
    }

    public function accOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'acc_oleh');
    }

    public function petugas(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'jadwal_posyandu_petugas', 'jadwal_posyandu_id', 'user_id')->withTimestamps();
    }

    public function jadwalMonitoringMpasi(): HasOne
    {
        return $this->hasOne(JadwalMonitoringMpasi::class);
    }

    public function kunjunganBalitas(): HasMany
    {
        return $this->hasMany(KunjunganBalita::class);
    }

    public function kunjunganBumils(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class);
    }

    public function kunjunganNifas(): HasMany
    {
        return $this->hasMany(KunjunganNifas::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logUnguarded()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }
}
