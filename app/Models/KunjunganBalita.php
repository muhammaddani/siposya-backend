<?php

namespace App\Models;

use App\Models\Traits\KunjunganMilikPosyandu;
use App\Models\Traits\PosyanduTenantScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity;

class KunjunganBalita extends Model
{
    use LogsActivity, SoftDeletes;
    use PosyanduTenantScope;
    use KunjunganMilikPosyandu;

    /** Relasi ke sasaran, dipakai KunjunganMilikPosyandu::scopeDapatDibacaOleh. */
    public const RELASI_SASARAN = 'balita';

    protected function posyanduSasaranSaatIni(): ?int
    {
        return $this->balita?->posyandu_id;
    }

    protected $fillable = [
        'jadwal_posyandu_id',
        'balita_id',
        'tgl_kunjungan',
        'status_pelayanan',
        'jenis_kunjungan',

        'berat', 'tinggi', 'lila', 'lingkar_kepala', 'cara_ukur', 'pitting_edema',

        'vit_a', 'imunisasi', 'detail_imunisasi', 'obat_cacing', 'rujuk',
        'checklist_perkembangan_lengkap', 'catatan_kesehatan',

        'asi_eksklusif', 'mt_pangan_lokal', 'mpasi_mbs_prohe',
        'mbg', 'kelas_ibu_balita', 'edukasi',

        'kader_pendaftaran_id', 'kader_pengukur_id', 'kader_pencatat_id',
        'nakes_tindakan_id', 'kader_penyuluh_id',
    ];

    protected $casts = [
        'tgl_kunjungan' => 'date:Y-m-d',

        'vit_a' => 'boolean',
        'imunisasi' => 'boolean',
        'checklist_perkembangan_lengkap' => 'boolean',
        'obat_cacing' => 'boolean',
        'rujuk' => 'boolean',

        'asi_eksklusif' => 'boolean',
        'mt_pangan_lokal' => 'boolean',
        'mpasi_mbs_prohe' => 'boolean',
        'mbg' => 'boolean',
        'kelas_ibu_balita' => 'boolean',
        'edukasi' => 'boolean',
    ];

    // Preserve Frontend API compatibility by appending nik_balita
    protected $appends = ['nik_balita'];

    public function getNikBalitaAttribute()
    {
        return $this->balita ? $this->balita->nik : null;
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logFillable()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function balita(): BelongsTo
    {
        // Tanpa filter tenant: posyandu pemilik kunjungan tetap melihat identitas pengunjungnya
        // walau sasaran sudah pindah posyandu.
        return $this->belongsTo(Balita::class)->withTrashed()->withoutGlobalScope('posyandu_tenant');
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

    /**
     * Isian bersyarat umur (sama dengan FE yang menonaktifkannya): nilai "ya" ditolak bila umur
     * bulan penuh pada TANGGAL KUNJUNGAN di luar batas. Dulu hanya FE yang membatasi, sehingga
     * lewat API bayi 10 bulan bisa tercatat mendapat obat cacing dan ikut ke ekspor. Dipanggil
     * service SESUDAH cek peran & urutan langkah (403 untuk peran yang salah, apa pun isiannya).
     *
     * @param  array<string, array{0: ?int, 1: ?int, 2: string}>  $batas  field => [min, max, pesan]
     */
    public function tolakIsianDiLuarUmur(array $data, array $batas): void
    {
        if (! $this->balita?->tgl_lahir || ! $this->tgl_kunjungan) {
            return;
        }
        $umur = (int) \Carbon\Carbon::parse($this->balita->tgl_lahir)->diffInMonths(\Carbon\Carbon::parse($this->tgl_kunjungan));

        $galat = [];
        foreach ($batas as $field => [$min, $max, $pesan]) {
            if (! empty($data[$field]) && (($min !== null && $umur < $min) || ($max !== null && $umur > $max))) {
                $galat[$field] = "{$pesan} (usia saat kunjungan: {$umur} bulan).";
            }
        }
        if ($galat) {
            throw \Illuminate\Validation\ValidationException::withMessages($galat);
        }
    }
}
