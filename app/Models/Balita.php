<?php

namespace App\Models;

use App\Models\Traits\BelumDihapusPadaAkhirBulan;
use App\Models\Traits\MencatatRiwayatPosyandu;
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
    use BelumDihapusPadaAkhirBulan, HasFactory, LogsActivity, MencatatRiwayatPosyandu, SoftDeletes;
    use PosyanduTenantScope;

    /**
     * KELAYAKAN: umur dinilai pada tanggal kegiatan (tanggal sesi posyandu).
     * Balita adalah sasaran pada tanggal X bila sudah lahir dan umurnya < 60 bulan pada X.
     * Dipakai bersama oleh check-in, daftar belum hadir, auto-mangkir, dan S dashboard.
     */
    public static function batasLahirSasaranPada($tanggal): Carbon
    {
        return Carbon::parse($tanggal)->startOfDay()->subMonthsNoOverflow(60);
    }

    public function scopeSasaranPadaTanggal($query, $tanggal)
    {
        return $query->whereDate('tgl_lahir', '<=', Carbon::parse($tanggal)->toDateString())
            ->whereDate('tgl_lahir', '>', self::batasLahirSasaranPada($tanggal)->toDateString());
    }

    public function isSasaranPadaTanggal($tanggal): bool
    {
        $lahir = Carbon::parse($this->tgl_lahir)->startOfDay();

        return $lahir->lte(Carbon::parse($tanggal)->startOfDay()) && $lahir->gt(self::batasLahirSasaranPada($tanggal));
    }

    /**
     * RETENSI: kapan data diluluskan (soft delete). Anak diluluskan pada awal bulan pertama
     * di mana ia sudah 60 bulan sejak tanggal 1, sehingga tidak mungkin lagi menjadi sasaran
     * sesi mana pun di bulan itu. Sampai saat itu identitasnya tetap bisa dikoreksi dan
     * laporan bulan berjalan tetap utuh.
     */
    public static function batasLahirKelulusan(): Carbon
    {
        return now()->startOfMonth()->subMonths(60);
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
