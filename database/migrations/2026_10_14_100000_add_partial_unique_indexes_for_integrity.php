<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Index unik parsial (hanya baris yang belum dihapus) untuk integritas data:
 * - jadwal_posyandus: satu jadwal per posyandu per tanggal. Index lama ikut menghitung
 *   baris soft-deleted, sehingga tanggal yang jadwalnya dihapus tidak bisa dijadwalkan ulang (500).
 * - kunjungan_*: satu kunjungan per sasaran per sesi; pengaman terakhir terhadap check-in
 *   bersamaan (cek di aplikasi bersifat check-then-insert).
 * (jadwal_monitoring_mpasis sudah punya index parsial serupa sejak migrasi 2026_07_27.)
 *
 * Sintaks CREATE UNIQUE INDEX ... WHERE didukung PostgreSQL (produksi) dan SQLite (test).
 */
return new class extends Migration
{
    private array $indexBaru = [
        'jadwal_posyandus_posyandu_tanggal_aktif_unique' => ['jadwal_posyandus', 'posyandu_id, tanggal_sesi'],
        'kunjungan_balitas_balita_sesi_unique' => ['kunjungan_balitas', 'balita_id, jadwal_posyandu_id'],
        'kunjungan_bumils_ibu_sesi_unique' => ['kunjungan_bumils', 'ibu_hamil_id, jadwal_posyandu_id'],
        'kunjungan_nifas_kehamilan_sesi_unique' => ['kunjungan_nifas', 'kehamilan_id, jadwal_posyandu_id'],
    ];

    public function up(): void
    {
        Schema::table('jadwal_posyandus', function (Blueprint $table) {
            $table->dropUnique(['posyandu_id', 'tanggal_sesi']);
        });

        foreach ($this->indexBaru as $nama => [$tabel, $kolom]) {
            DB::statement("create unique index {$nama} on {$tabel} ({$kolom}) where deleted_at is null");
        }
    }

    public function down(): void
    {
        // Index unik penuh yang lama tidak bisa dipasang kembali bila sudah ada jadwal terhapus
        // yang tanggalnya sama dengan jadwal aktif (justru kasus yang diperbaiki migrasi ini).
        $bentrok = DB::table('jadwal_posyandus')
            ->select('posyandu_id', 'tanggal_sesi')
            ->groupBy('posyandu_id', 'tanggal_sesi')
            ->havingRaw('count(*) > 1')
            ->exists();
        if ($bentrok) {
            throw new \RuntimeException('Rollback dibatalkan: ada jadwal terhapus dengan posyandu & tanggal yang sama dengan jadwal lain, sehingga unique index lama tidak bisa dipasang kembali.');
        }

        foreach (array_keys($this->indexBaru) as $nama) {
            DB::statement("drop index if exists {$nama}");
        }

        Schema::table('jadwal_posyandus', function (Blueprint $table) {
            $table->unique(['posyandu_id', 'tanggal_sesi']);
        });
    }
};
