<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_bumils', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_posyandu_id')->nullable()->constrained('jadwal_posyandus')->onDelete('cascade');
            $table->foreignId('ibu_hamil_id')->constrained('ibu_hamils')->onDelete('cascade');
            $table->foreignId('kehamilan_id')->constrained('kehamilans')->onDelete('cascade');
            $table->date('tanggal_anc')->nullable(); // Boleh null saat dibuat otomatis (mangkir)
            $table->enum('status_pelayanan', ['antri_meja_2', 'antri_meja_3', 'antri_meja_4', 'antri_meja_5', 'selesai', 'mangkir']);
            $table->enum('jenis_kunjungan', ['posyandu', 'kunjungan_rumah'])->nullable()->default(null);

            $table->decimal('berat', 5, 2)->nullable();
            $table->decimal('tinggi', 5, 2)->nullable();
            $table->decimal('lila', 5, 2)->nullable();
            $table->string('tekanan_darah', 15)->nullable();

            $table->integer('ttd_diterima')->nullable();
            $table->integer('mbg')->nullable();
            $table->boolean('mt_bumil_kek')->nullable()->default(null);

            $table->boolean('mengikuti_kelas_ibu_hamil')->nullable()->default(null);
            $table->boolean('edukasi')->nullable()->default(null);
            $table->boolean('rujuk')->nullable()->default(null);

            $table->foreignId('kader_pendaftaran_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_pengukur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_pencatat_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('nakes_tindakan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_penyuluh_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('tanggal_anc');
            $table->index('status_pelayanan');
            $table->index(['tanggal_anc', 'status_pelayanan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_bumils');
    }
};
