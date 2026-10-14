<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_balitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_posyandu_id')->nullable()->constrained('jadwal_posyandus')->onDelete('cascade');
            $table->foreignId('balita_id')->constrained('balitas')->onDelete('cascade');
            $table->date('tgl_kunjungan')->nullable(); // Boleh null saat dibuat otomatis (mangkir)
            $table->enum('status_pelayanan', ['antri_meja_2', 'antri_meja_3', 'antri_meja_4', 'antri_meja_5', 'selesai', 'mangkir']);
            $table->enum('jenis_kunjungan', ['posyandu', 'kunjungan_rumah'])->nullable()->default(null);

            $table->decimal('berat', 5, 2)->nullable();
            $table->decimal('tinggi', 5, 2)->nullable();
            $table->decimal('lila', 5, 2)->nullable();
            $table->decimal('lingkar_kepala', 5, 2)->nullable();
            $table->enum('cara_ukur', ['berdiri', 'terlentang'])->nullable();
            $table->tinyInteger('pitting_edema')->nullable();



            $table->boolean('vit_a')->nullable()->default(null);
            $table->boolean('obat_cacing')->nullable()->default(null);
            $table->boolean('imunisasi')->nullable()->default(null);
            $table->text('detail_imunisasi')->nullable();

            $table->boolean('asi_eksklusif')->nullable()->default(null);
            $table->boolean('mbg')->nullable()->default(null);
            $table->boolean('mt_pangan_lokal')->nullable()->default(null);
            $table->boolean('mpasi_mbs_prohe')->nullable()->default(null);

            $table->boolean('edukasi')->nullable()->default(null);
            $table->boolean('kelas_ibu_balita')->nullable()->default(null);
            $table->boolean('checklist_perkembangan_lengkap')->nullable()->default(null);
            $table->boolean('rujuk')->nullable()->default(null);
            $table->text('catatan_kesehatan')->nullable();

            $table->foreignId('kader_pendaftaran_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_pengukur_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_pencatat_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('nakes_tindakan_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('kader_penyuluh_id')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('tgl_kunjungan');
            $table->index('balita_id');
            $table->index('status_pelayanan');
            $table->index(['tgl_kunjungan', 'status_pelayanan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_balitas');
    }
};
