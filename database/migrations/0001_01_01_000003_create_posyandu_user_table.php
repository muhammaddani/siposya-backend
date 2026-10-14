<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posyandu_user', function (Blueprint $table) {
            $table->id();
            // Relasi ke tabel users
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Relasi ke tabel posyandus
            $table->foreignId('posyandu_id')->constrained('posyandus')->onDelete('cascade');
            $table->timestamps();

            // Mencegah duplikasi data (1 user tidak bisa di-assign ke posyandu yang sama 2x)
            $table->unique(['user_id', 'posyandu_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posyandu_user');
    }
};
