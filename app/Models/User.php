<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, LogsActivity, Notifiable, SoftDeletes;

    protected $guarded = ['id'];

    /** Kolom user yang aman dikirim ke role lain (mis. daftar petugas di jadwal). */
    public const KOLOM_PUBLIK = 'users.id,users.nama_lengkap,users.role';

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Mengecek apakah role user bersifat global (bisa melihat data seluruh posyandu).
     */
    public function isGlobalRole(): bool
    {
        return in_array($this->role, ['admin', 'kepala_puskesmas', 'koordinator_imunisasi', 'koordinator_gizi', 'nakes', 'petugas_gizi']);
    }

    /**
     * Mengecek apakah role user bersifat lokal (terikat erat dengan wilayah posyandu tertentu).
     */
    public function isLocalRole(): bool
    {
        return in_array($this->role, ['bidan', 'kader']);
    }

    /**
     * Mengecek apakah role user bersifat global secara klinis (membutuhkan Active Context).
     */
    public function isClinicalGlobalRole(): bool
    {
        return in_array($this->role, ['nakes', 'petugas_gizi']);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['nip', 'username', 'nama_lengkap', 'jenis_kelamin', 'no_hp', 'alamat_lengkap', 'role'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function posyandus()
    {
        return $this->belongsToMany(Posyandu::class, 'posyandu_user')->withTimestamps();
    }

    // ==========================================
    // RELASI KE MASTER SASARAN (Tracking Opsi A)
    // ==========================================
    public function balitasDibuat(): HasMany
    {
        return $this->hasMany(Balita::class, 'created_by');
    }

    public function balitasDiperbarui(): HasMany
    {
        return $this->hasMany(Balita::class, 'updated_by');
    }

    public function ibuHamilsDibuat(): HasMany
    {
        return $this->hasMany(IbuHamil::class, 'created_by');
    }

    public function ibuHamilsDiperbarui(): HasMany
    {
        return $this->hasMany(IbuHamil::class, 'updated_by');
    }

    // ==========================================
    // RELASI KE TRANSAKSI (PIC Meja)
    // ==========================================
    public function pendaftaranBalitas(): HasMany
    {
        return $this->hasMany(KunjunganBalita::class, 'kader_pendaftaran_id');
    }

    public function pengukuranBalitas(): HasMany
    {
        return $this->hasMany(KunjunganBalita::class, 'kader_pengukur_id');
    }

    public function tindakanBalitas(): HasMany
    {
        return $this->hasMany(KunjunganBalita::class, 'nakes_tindakan_id');
    }

    public function pendaftaranBumils(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class, 'kader_pendaftaran_id');
    }

    public function pengukuranBumils(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class, 'kader_pengukur_id');
    }

    public function tindakanBumils(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class, 'nakes_tindakan_id');
    }

    public function pencatatBalitas(): HasMany
    {
        return $this->hasMany(KunjunganBalita::class, 'kader_pencatat_id');
    }

    public function pencatatBumils(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class, 'kader_pencatat_id');
    }

    public function penyuluhBalitas(): HasMany
    {
        return $this->hasMany(KunjunganBalita::class, 'kader_penyuluh_id');
    }

    public function penyuluhBumils(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class, 'kader_penyuluh_id');
    }

    public function jadwalPosyandus(): BelongsToMany
    {
        return $this->belongsToMany(JadwalPosyandu::class, 'jadwal_posyandu_petugas', 'user_id', 'jadwal_posyandu_id');
    }

    public function jadwalMonitoringMpasis(): BelongsToMany
    {
        return $this->belongsToMany(JadwalMonitoringMpasi::class, 'jadwal_mpasi_petugas', 'user_id', 'jadwal_mpasi_id')->withTimestamps();
    }
}
