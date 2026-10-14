<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluasi_mpasi_balitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balitas')->onDelete('cascade');
            $table->foreignId('jadwal_mpasi_id')->nullable()->constrained('jadwal_monitoring_mpasis')->nullOnDelete();
            $table->date('tanggal_monitoring');

            $table->boolean('asi')->nullable()->default(null);
            $table->boolean('mpasi_sereal')->nullable()->default(null);
            $table->boolean('mpasi_kacang')->nullable()->default(null);
            $table->boolean('mpasi_susu')->nullable()->default(null);
            $table->boolean('mpasi_daging_unggas')->nullable()->default(null);
            $table->boolean('mpasi_telur')->nullable()->default(null);
            $table->boolean('mpasi_buah_sayur_vita')->nullable()->default(null);
            $table->boolean('mpasi_buah_sayur_lain')->nullable()->default(null);

            $table->boolean('dapat_intervensi')->nullable()->default(null);


            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluasi_mpasi_balitas');
    }
};
