<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ibu_hamils', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('no_kk', 16)->nullable();
            $table->string('nama_ibu');
            $table->date('tanggal_lahir');

            $table->decimal('tinggi_badan', 5, 2)->nullable();

            $table->text('riwayat_penyakit')->nullable();
            $table->text('alergi')->nullable();

            $table->string('nik_suami', 16)->nullable();
            $table->string('nama_suami')->nullable();

            $table->string('no_telp', 20)->nullable();
            $table->text('alamat_lengkap');
            $table->foreignId('nagari_id')->constrained('nagaris');
            $table->foreignId('posyandu_id')->constrained('posyandus');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('posyandu_id');
            $table->index('nagari_id');
            $table->index('created_at');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ibu_hamils');
    }
};
