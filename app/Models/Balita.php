<?php

namespace App\Models;

use App\Models\Traits\PosyanduTenantScope;
use Carbon\Carbon;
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
     * Definisi tunggal sasaran balita: belum genap 60 bulan pada AWAL bulan acuan.
     * Dipakai bersama oleh S dashboard, daftar belum hadir, auto-mangkir, edit identitas,
     * dan kelulusan otomatis, sehingga anak yang genap 60 bulan di tengah bulan tetap
     * dilayani & dihitung sampai akhir bulan itu, lalu diluluskan awal bulan berikutnya.
     *
     * Mengembalikan batas tgl_lahir: sasaran jika tgl_lahir > batas ini.
     * (startOfMonth dulu agar subMonths tidak overflow pada 29-31.)
     */
    public static function batasLahirSasaran($tanggalAcuan = null): Carbon
    {
        return Carbon::parse($tanggalAcuan ?? now())->startOfMonth()->subMonths(60);
    }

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
