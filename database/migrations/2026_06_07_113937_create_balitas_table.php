<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('balitas', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();
            $table->string('nomor_kk', 16)->nullable();
            $table->string('nama_anak');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->date('tgl_lahir');
            $table->integer('anak_ke');

            $table->integer('usia_hamil');
            $table->decimal('berat_lahir', 5, 2)->nullable();
            $table->decimal('panjang_lahir', 5, 2)->nullable();
            $table->decimal('lingkar_kepala_lahir', 5, 2)->nullable();

            $table->boolean('punya_buku_kia')->nullable()->default(null);
            $table->boolean('kia_bayi_kecil')->nullable()->default(null);
            $table->boolean('imd')->nullable()->default(null);

            $table->string('nik_ortu', 16);
            $table->string('nama_ortu');
            $table->string('hp_ortu', 20)->nullable();

            $table->text('alamat_lengkap');
            $table->foreignId('nagari_id')->constrained('nagaris');
            $table->foreignId('posyandu_id')->constrained('posyandus');

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('posyandu_id');
            $table->index('nagari_id');
            $table->index('tgl_lahir');
            $table->index('created_at');
            $table->index('deleted_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('balitas');
    }
};
