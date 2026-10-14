<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_posyandus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('posyandu_id')->constrained()->cascadeOnDelete();
            $table->date('tanggal_sesi');
            $table->dateTime('waktu_buka')->nullable(); // Bidan membuka sesi
            $table->dateTime('waktu_tutup')->nullable();

            // Siapa yang mengontrol jadwal dan sesi
            $table->foreignId('dijadwalkan_oleh')->nullable()->constrained('users')->nullOnDelete(); // Admin
            $table->foreignId('dibuka_oleh')->nullable()->constrained('users')->nullOnDelete(); // Bidan
            $table->foreignId('ditutup_oleh')->nullable()->constrained('users')->nullOnDelete(); // Bidan

            $table->enum('status_acc', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->foreignId('acc_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->text('alasan_penolakan')->nullable();

            $table->enum('status', ['terjadwal', 'aktif', 'selesai'])->default('terjadwal');
            $table->timestamps();
            $table->softDeletes();

            // Pastikan satu posyandu hanya punya satu sesi/jadwal dalam satu hari yang sama
            $table->unique(['posyandu_id', 'tanggal_sesi']);
        });

        // Tabel Pivot: Penugasan Petugas Posyandu (Nakes Keliling & Kader)
        Schema::create('jadwal_posyandu_petugas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_posyandu_id')->constrained('jadwal_posyandus')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['jadwal_posyandu_id', 'user_id'], 'jdwl_posyandu_user_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_posyandu_petugas');
        Schema::dropIfExists('jadwal_posyandus');
    }
};
