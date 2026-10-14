<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel Anak: Jadwal Monitoring MPASI (bergantung pada Jadwal Posyandu)
        Schema::create('jadwal_monitoring_mpasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_posyandu_id')->constrained('jadwal_posyandus')->cascadeOnDelete();
            $table->foreignId('dijadwalkan_oleh')->nullable()->constrained('users')->nullOnDelete(); // koordinator_gizi
            $table->enum('status_acc', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->foreignId('acc_oleh')->nullable()->constrained('users')->nullOnDelete(); // admin / kepala puskesmas
            $table->text('alasan_penolakan')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });

        // Partial unique index agar jadwal posyandu unik hanya pada data aktif (tidak terhapus)
        if (in_array(DB::getDriverName(), ['pgsql', 'sqlite'])) {
            DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS jadwal_mpasis_posyandu_id_unique ON jadwal_monitoring_mpasis (jadwal_posyandu_id) WHERE deleted_at IS NULL');
        } else {
            Schema::table('jadwal_monitoring_mpasis', function (Blueprint $table) {
                $table->unique('jadwal_posyandu_id');
            });
        }

        // Tabel Pivot: Penugasan Petugas Gizi
        Schema::create('jadwal_mpasi_petugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_mpasi_id')->constrained('jadwal_monitoring_mpasis')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete(); // petugas_gizi
            $table->timestamps();

            $table->unique(['jadwal_mpasi_id', 'user_id'], 'jdwl_mpasi_user_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['pgsql', 'sqlite'])) {
            DB::statement('DROP INDEX IF EXISTS jadwal_mpasis_posyandu_id_unique');
        }
        Schema::dropIfExists('jadwal_mpasi_petugas');
        Schema::dropIfExists('jadwal_monitoring_mpasis');
    }
};
