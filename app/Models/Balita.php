<?php

namespace App\Models;

use App\Models\Traits\PosyanduTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Balita extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;
    use PosyanduTenantScope;

    /**
     * Bind route automatically using NIK so Frontend API calls don't break.
     */
    public function getRouteKeyName()
    {
        return 'nik';
    }

    /**
     * Hanya kolom-kolom di bawah ini yang diizinkan untuk diisi via Mass Assignment.
     */
    protected $fillable = [
        'nik',
        'nomor_kk',
        'nama_anak',
        'anak_ke',
        'tgl_lahir',
        'jenis_kelamin',
        'usia_hamil',
        'berat_lahir',
        'panjang_lahir',
        'lingkar_kepala_lahir',
        'punya_buku_kia',
        'kia_bayi_kecil',
        'imd',
        'nama_ortu',
        'nik_ortu',
        'hp_ortu',
        'alamat_lengkap',
        'nagari_id',
        'posyandu_id',
        'created_by',
        'updated_by',
    ];

    // Konfigurasi Spatie Activitylog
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
        return $this->hasMany(KunjunganBalita::class);
    }

    public function evaluasiMpasi(): HasMany
    {
        return $this->hasMany(EvaluasiMpasiBalita::class, 'balita_id');
    }
}
