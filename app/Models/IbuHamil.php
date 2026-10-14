<?php

namespace App\Models;

use App\Models\Traits\BelumDihapusPadaAkhirBulan;
use App\Models\Traits\MencatatRiwayatPosyandu;
use App\Models\Traits\PosyanduTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class IbuHamil extends Model
{
    use BelumDihapusPadaAkhirBulan, HasFactory, LogsActivity, MencatatRiwayatPosyandu, SoftDeletes;
    use PosyanduTenantScope;

    /**
     * Bind route automatically using NIK so Frontend API calls don't break.
     */
    public function getRouteKeyName()
    {
        return 'nik';
    }

    protected $casts = [
        'tanggal_lahir' => 'date:Y-m-d',
        'tinggi_badan' => 'decimal:2',
    ];

    /**
     * Hanya kolom-kolom di bawah ini yang diizinkan untuk diisi via Mass Assignment.
     */
    protected $fillable = [
        'nik',
        'no_kk',
        'nama_ibu',
        'tanggal_lahir',
        'tinggi_badan',
        'riwayat_penyakit',
        'alergi',
        'nama_suami',
        'nik_suami',
        'no_telp',
        'alamat_lengkap',
        'nagari_id',
        'posyandu_id',
        'created_by',
        'updated_by',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function nagari(): BelongsTo
    {
        return $this->belongsTo(Nagari::class);
    }

    public function posyandu(): BelongsTo
    {
        return $this->belongsTo(Posyandu::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class);
    }

    public function kehamilans(): HasMany
    {
        return $this->hasMany(Kehamilan::class);
    }

    public function kehamilanAktif()
    {
        return $this->hasOne(Kehamilan::class)->ofMany([
            'id' => 'max',
        ], function ($query) {
            $query->where('status', 'aktif');
        });
    }

    public function kehamilanTerbaru()
    {
        return $this->hasOne(Kehamilan::class)->ofMany([
            'id' => 'max',
        ]);
    }
}
