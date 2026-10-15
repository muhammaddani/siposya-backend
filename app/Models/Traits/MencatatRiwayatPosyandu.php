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
 * - posyandu_id berubah: tutup baris aktif dan buka baris baru per hari ini (koreksi di hari
 *   yang sama mengganti posyandu baris aktif);
 * - hapus / lulus: TIDAK mengubah riwayat (status sasaran memakai deleted_at & aturan umur);
 * - dipulihkan: baris lama ditutup per tanggal hapus, baris baru dibuka hari ini.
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
            $hariIni = Carbon::today();
            $kolomHapus = method_exists($model, 'getDeletedAtColumn') ? $model->getDeletedAtColumn() : null;

            // Dipulihkan (restore mutasi): selama terhapus, sasaran bukan anggota posyandu mana pun.
            // Baris aktif ditutup per TANGGAL HAPUS (bukan hari ini), agar S & ekspor bulan-bulan
            // ketika ia terhapus tidak berubah surut setelah dipulihkan.
            if ($kolomHapus && $model->wasChanged($kolomHapus) && $model->{$kolomHapus} === null) {
                $dihapusPada = $model->getPrevious()[$kolomHapus] ?? null;
                if ($dihapusPada) {
                    $model->riwayatPosyandu()->whereNull('selesai')
                        ->update(['selesai' => Carbon::parse($dihapusPada)->toDateString()]);
                }
                if ($model->posyandu_id) {
                    $model->bukaRiwayatPosyandu($hariIni);
                }

                return;
            }

            if ($model->wasChanged('posyandu_id')) {
                $aktif = $model->riwayatPosyandu()->whereNull('selesai')->latest('id')->first();

                // Koreksi di hari yang sama (mis. salah pilih posyandu saat mendaftar): ganti
                // posyandu baris itu, jangan meninggalkan baris nol hari yang lalu terbaca sebagai
                // posyandu pendaftaran di ekspor identitas.
                if ($aktif && Carbon::parse($aktif->mulai)->isSameDay($hariIni)) {
                    $model->posyandu_id
                        ? $aktif->update(['posyandu_id' => $model->posyandu_id])
                        : $aktif->update(['selesai' => $hariIni->toDateString()]);

                    return;
                }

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
     * Sasaran yang tercatat sebagai anggota posyandu mana pun pada tanggal itu (baris riwayat
     * aktif). Sasaran yang dipulihkan tidak tercatat selama masa terhapusnya.
     */
    public function scopeTerdaftarPadaTanggal($query, $tanggal)
    {
        $tabel = $this->getTable();
        $tipe = static::class;
        $tgl = Carbon::parse($tanggal)->toDateString();

        return $query->whereExists(fn ($q) => $q->selectRaw('1')->from('riwayat_posyandu_sasaran as rpt')
            ->whereColumn('rpt.sasaran_id', "{$tabel}.id")->where('rpt.sasaran_type', $tipe)
            ->whereDate('rpt.mulai', '<=', $tgl)
            ->where(fn ($w) => $w->whereNull('rpt.selesai')->orWhereDate('rpt.selesai', '>', $tgl)));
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
