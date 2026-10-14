<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Riwayat keanggotaan posyandu sasaran (balita, ibu hamil). Hanya berubah saat posyandu_id
 * berubah (edit / restore mutasi); hapus dan lulus tidak menyentuhnya (status sasaran memakai
 * deleted_at dan aturan umur/kehamilan). Dipakai untuk S dasbor per tanggal sesi dan posyandu
 * pendaftaran pada ekspor identitas. Diisi otomatis oleh Traits\MencatatRiwayatPosyandu.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_posyandu_sasaran', function (Blueprint $table) {
            $table->id();
            $table->morphs('sasaran');
            $table->foreignId('posyandu_id')->constrained('posyandus');
            $table->date('mulai');
            $table->date('selesai')->nullable(); // null = masih tercatat di posyandu ini
            $table->timestamps();

            $table->index(['posyandu_id', 'mulai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_posyandu_sasaran');
    }
};
