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
        Schema::create('kunjungan_nifas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kehamilan_id')->constrained('kehamilans')->onDelete('cascade');
            $table->foreignId('jadwal_posyandu_id')->nullable()->constrained('jadwal_posyandus')->onDelete('cascade');

            $table->date('tanggal_kunjungan')->nullable(); // Waktu ke Posyandu
            $table->enum('status_pelayanan', ['antri_meja_2', 'antri_meja_3', 'antri_meja_4', 'antri_meja_5', 'selesai', 'mangkir'])->default('antri_meja_2');
            $table->enum('jenis_kunjungan', ['posyandu', 'kunjungan_rumah'])->nullable();

            // Meja 2
            $table->decimal('berat_badan', 5, 2)->nullable();
            $table->decimal('lila', 5, 2)->nullable();

            // Meja 4
            $table->string('tekanan_darah', 10)->nullable();
            $table->boolean('pemberian_vit_a')->nullable()->default(null);
            $table->boolean('menyusui')->nullable()->default(null);
            $table->string('kb_pasca_persalinan')->nullable(); // Pil, Kondom, dll

            // Meja 5
            $table->text('edukasi')->nullable();

            // Pelaksana (Petugas)
            $table->foreignId('kader_pendaftaran_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_pengukur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_pencatat_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('nakes_tindakan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_penyuluh_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('tanggal_kunjungan');
            $table->index('status_pelayanan');
            $table->index(['tanggal_kunjungan', 'status_pelayanan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kunjungan_nifas');
    }
};
