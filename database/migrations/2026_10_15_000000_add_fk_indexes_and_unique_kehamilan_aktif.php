<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * 1. Index FK yang belum ada (BE1#11). PostgreSQL tidak membuat index otomatis untuk FK; kolom ini
 *    dipakai join/whereHas di antrean, riwayat, dasbor, dan ekspor.
 * 2. Satu kehamilan AKTIF per ibu (BE3#14): pengaman terakhir terhadap dua permintaan "Hamil Baru"
 *    bersamaan (cek di aplikasi bersifat check-then-insert). Pola sama dengan index unik parsial
 *    jadwal/kunjungan (2026_10_14_100000).
 *
 * Sintaks index parsial (WHERE) didukung PostgreSQL (produksi) dan SQLite (test).
 */
return new class extends Migration
{
    private array $indexFk = [
        'kehamilans_ibu_hamil_id_index' => ['kehamilans', 'ibu_hamil_id'],
        'kunjungan_balitas_jadwal_posyandu_id_index' => ['kunjungan_balitas', 'jadwal_posyandu_id'],
        'kunjungan_bumils_kehamilan_id_index' => ['kunjungan_bumils', 'kehamilan_id'],
        'kunjungan_bumils_jadwal_posyandu_id_index' => ['kunjungan_bumils', 'jadwal_posyandu_id'],
        'kunjungan_nifas_jadwal_posyandu_id_index' => ['kunjungan_nifas', 'jadwal_posyandu_id'],
        'evaluasi_mpasi_balitas_balita_id_index' => ['evaluasi_mpasi_balitas', 'balita_id'],
        'evaluasi_mpasi_balitas_jadwal_mpasi_id_index' => ['evaluasi_mpasi_balitas', 'jadwal_mpasi_id'],
    ];

    private string $indexKehamilanAktif = 'kehamilans_ibu_aktif_unique';

    public function up(): void
    {
        foreach ($this->indexFk as $nama => [$tabel, $kolom]) {
            DB::statement("create index if not exists {$nama} on {$tabel} ({$kolom})");
        }

        $ganda = DB::table('kehamilans')
            ->where('status', 'aktif')
            ->whereNull('deleted_at')
            ->select('ibu_hamil_id')
            ->groupBy('ibu_hamil_id')
            ->havingRaw('count(*) > 1')
            ->pluck('ibu_hamil_id');
        if ($ganda->isNotEmpty()) {
            throw new \RuntimeException('Migrasi dibatalkan: ibu_hamil_id berikut punya lebih dari satu kehamilan aktif, rapikan dulu: '.$ganda->implode(', '));
        }

        DB::statement("create unique index {$this->indexKehamilanAktif} on kehamilans (ibu_hamil_id) where status = 'aktif' and deleted_at is null");
    }

    public function down(): void
    {
        DB::statement("drop index if exists {$this->indexKehamilanAktif}");
        foreach (array_keys($this->indexFk) as $nama) {
            DB::statement("drop index if exists {$nama}");
        }
    }
};
