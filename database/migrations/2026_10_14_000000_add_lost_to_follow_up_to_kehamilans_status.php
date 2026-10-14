<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Menambah status 'lost_to_follow_up' untuk kehamilan yang ditutup otomatis oleh sistem
 * (melewati 12 bulan tanpa catatan persalinan/keguguran). Sebelumnya kasus ini dicatat
 * sebagai 'selesai' sehingga ikut terhitung sebagai persalinan dan sasaran nifas.
 */
return new class extends Migration
{
    private array $statusLama = ['aktif', 'selesai', 'keguguran'];

    private array $statusBaru = ['aktif', 'selesai', 'keguguran', 'lost_to_follow_up'];

    public function up(): void
    {
        $this->gantiStatus($this->statusBaru);

        // Data lama hasil safety net: sebelumnya ditutup sebagai 'selesai' dengan catatan sistem ini.
        DB::table('kehamilans')
            ->where('status', 'selesai')
            ->where('catatan', 'like', 'Sistem: Ditutup otomatis karena usia kehamilan%')
            ->update(['status' => 'lost_to_follow_up']);
    }

    public function down(): void
    {
        DB::table('kehamilans')
            ->where('status', 'lost_to_follow_up')
            ->update(['status' => 'selesai']);

        $this->gantiStatus($this->statusLama);
    }

    private function gantiStatus(array $allowed): void
    {
        if (DB::getDriverName() === 'pgsql') {
            // enum() di PostgreSQL = varchar + CHECK constraint. Cari constraint status yang ada
            // berdasarkan definisinya agar tidak bergantung pada nama otomatis.
            $constraints = DB::select("
                select conname from pg_constraint
                where conrelid = 'kehamilans'::regclass and contype = 'c'
                  and pg_get_constraintdef(oid) ilike '%status%'
            ");
            foreach ($constraints as $c) {
                DB::statement('alter table kehamilans drop constraint "'.$c->conname.'"');
            }

            $daftar = implode(', ', array_map(fn ($s) => "'".$s."'", $allowed));
            DB::statement("alter table kehamilans add constraint kehamilans_status_check check (status in ($daftar))");

            return;
        }

        // SQLite (test) & MySQL: rebuild/modify kolom. Matikan FK agar rebuild tabel di SQLite
        // tidak memicu cascade ke kunjungan_bumils / kunjungan_nifas.
        Schema::disableForeignKeyConstraints();
        Schema::table('kehamilans', function (Blueprint $table) use ($allowed) {
            $table->enum('status', $allowed)->default('aktif')->change();
        });
        Schema::enableForeignKeyConstraints();
    }
};
