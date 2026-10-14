<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehamilans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ibu_hamil_id')->constrained('ibu_hamils')->onDelete('cascade');
            $table->integer('kehamilan_ke');

            $table->date('hpht');
            $table->integer('jarak_tahun')->nullable();
            $table->integer('jarak_bulan')->nullable();

            $table->decimal('berat_badan_sebelum_hamil', 5, 2)->nullable();
            $table->decimal('lila_baseline', 5, 2)->nullable();

            $table->integer('kepemilikan_buku_kia')->nullable();

            $table->enum('status', ['aktif', 'selesai', 'keguguran'])->default('aktif');
            $table->date('tanggal_selesai')->nullable();
            $table->integer('persalinan_ke')->nullable();
            $table->string('tempat_persalinan')->nullable();
            $table->text('catatan')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('created_at');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehamilans');
    }
};
