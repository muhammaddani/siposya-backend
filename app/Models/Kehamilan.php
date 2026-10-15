<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class Kehamilan extends Model
{
    use LogsActivity, SoftDeletes;

    protected $fillable = [
        'ibu_hamil_id',
        'kehamilan_ke',
        'jarak_tahun',
        'jarak_bulan',
        'berat_badan_sebelum_hamil',
        'lila_baseline',
        'hpht',
        'kepemilikan_buku_kia',
        'status',
        'tanggal_selesai',
        'persalinan_ke',
        'tempat_persalinan',
        'catatan',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'hpht' => 'date:Y-m-d',
        'tanggal_selesai' => 'date:Y-m-d',
        'berat_badan_sebelum_hamil' => 'decimal:2',
        'lila_baseline' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    /**
     * Kehamilan yang sedang berlangsung pada tanggal kegiatan: HPHT sudah lewat dan
     * kehamilan belum berakhir per tanggal itu (yang kemudian ditutup sesudahnya tetap dihitung).
     */
    public function scopeBerlangsungPada($query, $tanggal)
    {
        $tgl = Carbon::parse($tanggal)->toDateString();

        return $query->whereDate('hpht', '<=', $tgl)
            ->where(function ($q) use ($tgl) {
                $q->where('status', 'aktif')
                    ->orWhere(function ($q2) use ($tgl) {
                        $q2->whereIn('status', ['selesai', 'keguguran', 'lost_to_follow_up'])
                            ->whereDate('tanggal_selesai', '>', $tgl);
                    });
            });
    }

    /** Sama dengan scopeBerlangsungPada, untuk record yang sudah dimuat. */
    public function berlangsungPadaTanggal($tanggal): bool
    {
        $tgl = Carbon::parse($tanggal)->startOfDay();
        if (! $this->hpht || Carbon::parse($this->hpht)->startOfDay()->gt($tgl)) {
            return false;
        }

        return $this->status === 'aktif'
            || (in_array($this->status, ['selesai', 'keguguran', 'lost_to_follow_up'], true)
                && $this->tanggal_selesai && Carbon::parse($this->tanggal_selesai)->startOfDay()->gt($tgl));
    }

    /** Sama dengan scopeNifasPada, untuk record yang sudah dimuat. */
    public function nifasPadaTanggal($tanggal): bool
    {
        $tgl = Carbon::parse($tanggal)->startOfDay();
        if ($this->status !== 'selesai' || ! $this->tanggal_selesai) {
            return false;
        }
        $lahir = Carbon::parse($this->tanggal_selesai)->startOfDay();

        return $lahir->lte($tgl) && $lahir->gte($tgl->copy()->subDays(42));
    }

    /** Masa nifas pada tanggal kegiatan: persalinan (status selesai) 0-42 hari sebelumnya. */
    public function scopeNifasPada($query, $tanggal)
    {
        $tgl = Carbon::parse($tanggal);

        return $query->where('status', 'selesai')
            ->whereDate('tanggal_selesai', '<=', $tgl->toDateString())
            ->whereDate('tanggal_selesai', '>=', $tgl->copy()->subDays(42)->toDateString());
    }

    public function ibu(): BelongsTo
    {
        // Tanpa filter tenant: akses ke kehamilan selalu lewat induk yang sudah terotorisasi
        // (ibu atau kunjungan milik posyandu).
        return $this->belongsTo(IbuHamil::class, 'ibu_hamil_id')->withTrashed()->withoutGlobalScope('posyandu_tenant');
    }

    /**
     * Tanggal kunjungan ANC terakhir yang benar-benar dilayani (bukan mangkir) SESUDAH tanggal itu,
     * atau null. Kehamilan tidak boleh ditutup per tanggal sebelum kunjungan ANC yang sudah
     * terjadi: dulu persalinan yang dicatat belakangan dengan tanggal lebih awal meninggalkan
     * kunjungan ANC sesudah melahirkan (ikut D bumil & ekspor ANC).
     */
    public function kunjunganAncSesudah($tanggal): ?Carbon
    {
        $terakhir = $this->kunjungans()->where('status_pelayanan', '!=', 'mangkir')
            ->whereDate('tanggal_anc', '>', Carbon::parse($tanggal)->toDateString())
            ->max('tanggal_anc');

        return $terakhir ? Carbon::parse($terakhir) : null;
    }

    public function kunjungans(): HasMany
    {
        return $this->hasMany(KunjunganBumil::class);
    }

    public function kunjunganNifas(): HasMany
    {
        return $this->hasMany(KunjunganNifas::class, 'kehamilan_id');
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
