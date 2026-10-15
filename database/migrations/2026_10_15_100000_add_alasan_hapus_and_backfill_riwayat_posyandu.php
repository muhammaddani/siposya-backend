<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * 1. alasan_hapus pada sasaran: pindah / meninggal / dobel / lainnya (pilihan petugas) dan lulus
 *    (sistem). Data "dobel" tidak dihitung D/S dan tidak diekspor; alasan lain tetap dihitung
 *    untuk bulan-bulan saat sasaran masih aktif. Kolom e-PPGBM hapus/pindah TIDAK diisi.
 * 2. Backfill riwayat_posyandu_sasaran untuk sasaran yang belum punya baris riwayat (DB yang
 *    sudah berisi data sebelum tabel riwayat dibuat): satu baris sejak tanggal created_at.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (['balitas', 'ibu_hamils'] as $tabel) {
            Schema::table($tabel, function (Blueprint $table) {
                $table->string('alasan_hapus', 20)->nullable()->after('deleted_at');
            });
        }

        $sekarang = now();
        foreach (['balitas' => 'App\\Models\\Balita', 'ibu_hamils' => 'App\\Models\\IbuHamil'] as $tabel => $tipe) {
            DB::table($tabel)
                ->whereNotNull('posyandu_id')
                ->whereNotExists(fn ($q) => $q->selectRaw('1')->from('riwayat_posyandu_sasaran as rp')
                    ->whereColumn('rp.sasaran_id', "{$tabel}.id")->where('rp.sasaran_type', $tipe))
                ->orderBy('id')
                ->select('id', 'posyandu_id', 'created_at')
                ->chunk(500, function ($baris) use ($tipe, $sekarang) {
                    DB::table('riwayat_posyandu_sasaran')->insert($baris->map(fn ($s) => [
                        'sasaran_type' => $tipe,
                        'sasaran_id' => $s->id,
                        'posyandu_id' => $s->posyandu_id,
                        'mulai' => substr((string) ($s->created_at ?? $sekarang), 0, 10),
                        'selesai' => null,
                        'created_at' => $sekarang,
                        'updated_at' => $sekarang,
                    ])->all());
                });
        }
    }

    public function down(): void
    {
        foreach (['balitas', 'ibu_hamils'] as $tabel) {
            Schema::table($tabel, fn (Blueprint $table) => $table->dropColumn('alasan_hapus'));
        }
    }
};
