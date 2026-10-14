<?php

namespace App\Models\Traits;

use App\Models\RiwayatPosyanduSasaran;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Riwayat keanggotaan posyandu untuk sasaran (Balita, IbuHamil). posyandu_id tetap sumber
 * kebenaran untuk "saat ini"; trait ini mencatat masa lalunya secara otomatis lewat event model,
 * sehingga semua jalur (service, seeder, factory, restore mutasi) ikut tercatat.
 *
 * - created: buka baris pertama sejak tanggal created_at (tanggal pendaftaran);
 * - posyandu_id berubah: tutup baris aktif dan buka baris baru per hari ini;
 * - hapus / lulus: TIDAK mengubah riwayat (status sasaran memakai deleted_at & aturan umur).
 */
trait MencatatRiwayatPosyandu
{
    public static function bootMencatatRiwayatPosyandu(): void
    {
        static::created(function ($model) {
            if ($model->posyandu_id) {
                $model->bukaRiwayatPosyandu($model->created_at ?? now());
            }
        });

        static::updated(function ($model) {
            if ($model->wasChanged('posyandu_id')) {
                $hariIni = Carbon::today();
                $model->riwayatPosyandu()->whereNull('selesai')->update(['selesai' => $hariIni->toDateString()]);
                if ($model->posyandu_id) {
                    $model->bukaRiwayatPosyandu($hariIni);
                }
            }
        });
    }

    public function riwayatPosyandu(): MorphMany
    {
        return $this->morphMany(RiwayatPosyanduSasaran::class, 'sasaran');
    }

    protected function bukaRiwayatPosyandu($mulai): void
    {
        $this->riwayatPosyandu()->create([
            'posyandu_id' => $this->posyandu_id,
            'mulai' => Carbon::parse($mulai)->toDateString(),
        ]);
    }

    /**
     * Sasaran yang DIDAFTARKAN di posyandu ini: baris riwayat pertamanya di posyandu tersebut.
     * Untuk ekspor identitas (tidak berubah walaupun sasaran kemudian dimutasi).
     */
    public function scopeDidaftarkanDiPosyandu($query, int $posyanduId)
    {
        $tabel = $this->getTable();
        $tipe = static::class;

        return $query->whereExists(function ($q) use ($tabel, $tipe, $posyanduId) {
            $q->selectRaw('1')->from('riwayat_posyandu_sasaran as rp')
                ->whereColumn('rp.sasaran_id', "{$tabel}.id")
                ->where('rp.sasaran_type', $tipe)
                ->where('rp.posyandu_id', $posyanduId)
                ->whereRaw('rp.id = (select min(rp2.id) from riwayat_posyandu_sasaran rp2 where rp2.sasaran_type = rp.sasaran_type and rp2.sasaran_id = rp.sasaran_id)');
        });
    }
}
