<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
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

    /**
     * Apakah nakes/petugas gizi ditugaskan di posyandu ini pada bulan $tanggal: sebagai petugas
     * jadwal posyandu yang disetujui, atau petugas gizi jadwal MPASI yang disetujui.
     * Dipakai untuk hak tulis (Controller::checkPosyanduAccess) dan penanda tombol di FE.
     */
    public function ditugaskanDiPosyandu(int $posyanduId, $tanggal = null): bool
    {
        $date = $tanggal ? Carbon::parse($tanggal) : now();

        $diJadwalPosyandu = JadwalPosyandu::where('posyandu_id', $posyanduId)
            ->whereMonth('tanggal_sesi', $date->month)
            ->whereYear('tanggal_sesi', $date->year)
            ->where('status_acc', 'disetujui')
            ->whereHas('petugas', fn ($q) => $q->where('users.id', $this->id))
            ->exists();

        if ($diJadwalPosyandu) {
            return true;
        }

        return JadwalMonitoringMpasi::where('status_acc', 'disetujui')
            ->whereHas('jadwalPosyandu', function ($q) use ($posyanduId, $date) {
                $q->where('posyandu_id', $posyanduId)->whereMonth('tanggal_sesi', $date->month)->whereYear('tanggal_sesi', $date->year);
            })
            ->whereHas('petugas', fn ($q) => $q->where('users.id', $this->id))
            ->exists();
    }

    /**
     * Posyandu penugasan nakes/petugas gizi pada satu bulan. Role ini tidak terikat ke posyandu
     * (pivot posyandu_user), hanya ke jadwal: jadwal posyandu yang disetujui tempat ia menjadi
     * petugas, atau jadwal MPASI yang disetujui tempat ia menjadi petugas gizi.
     *
     * Satu sumber untuk hak akses (InjectDynamicPosyandu) dan profil yang dikirim ke FE
     * (/auth/me, login). Tiap posyandu membawa tanggal_sesi_penugasan (urut) agar FE bisa
     * memilih posyandu aktif, mis. "Posyandu A (5 Okt)".
     */
    public function posyanduPenugasanJadwal($bulan = null, $tahun = null): Collection
    {
        $jadwal = JadwalPosyandu::whereMonth('tanggal_sesi', $bulan ?? now()->month)
            ->whereYear('tanggal_sesi', $tahun ?? now()->year)
            ->where('status_acc', 'disetujui')
            ->where(function ($q) {
                $q->whereHas('petugas', fn ($p) => $p->where('users.id', $this->id))
                    ->orWhereHas('jadwalMonitoringMpasi', function ($m) {
                        $m->where('status_acc', 'disetujui')
                            ->whereHas('petugas', fn ($p) => $p->where('users.id', $this->id));
                    });
            })
            ->orderBy('tanggal_sesi')
            ->get(['id', 'posyandu_id', 'tanggal_sesi']);

        $tanggalPerPosyandu = $jadwal->groupBy('posyandu_id')
            ->map(fn ($sesi) => $sesi->map(fn ($j) => Carbon::parse($j->tanggal_sesi)->toDateString())->values()->all());

        return Posyandu::with('nagari')
            ->whereIn('id', $tanggalPerPosyandu->keys())
            ->get()
            ->each(fn ($posyandu) => $posyandu->setAttribute('tanggal_sesi_penugasan', $tanggalPerPosyandu[$posyandu->id]));
    }

    /** Pasang daftar posyandu yang sesuai role: dari jadwal untuk nakes/petugas gizi, dari pivot untuk lainnya. */
    public function muatPosyanduPenugasan(): static
    {
        return $this->isClinicalGlobalRole()
            ? $this->setRelation('posyandus', $this->posyanduPenugasanJadwal())
            : $this->load('posyandus.nagari');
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
