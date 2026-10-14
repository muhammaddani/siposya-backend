<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class SystemUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = 'password123';

        // 1. MANAJEMEN TINGKAT PUSKESMAS (Global Roles)
        User::create(['username' => 'admin', 'password' => $password, 'nama_lengkap' => 'Administrator Sistem', 'jenis_kelamin' => 'L', 'role' => 'admin']);
        User::create(['username' => 'kepala_puskesmas', 'password' => $password, 'nama_lengkap' => 'Kepala Puskesmas', 'jenis_kelamin' => 'P', 'role' => 'kepala_puskesmas']);
        User::create(['username' => 'koord_imunisasi', 'password' => $password, 'nama_lengkap' => 'Koordinator Imunisasi', 'jenis_kelamin' => 'P', 'role' => 'koordinator_imunisasi']);
        User::create(['username' => 'koord_gizi', 'password' => $password, 'nama_lengkap' => 'Koordinator Gizi', 'jenis_kelamin' => 'P', 'role' => 'koordinator_gizi']);

        // 2. TENAGA KESEHATAN KELILING (Clinical Global Roles)
        // 30 Nakes
        for ($i = 1; $i <= 30; $i++) {
            User::create([
                'username' => 'nakes_' . $i,
                'password' => $password,
                'nama_lengkap' => 'Nakes Puskesmas ' . $i,
                'jenis_kelamin' => 'P',
                'role' => 'nakes'
            ]);
        }

        // 10 Petugas Gizi
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'username' => 'gizi_' . $i,
                'password' => $password,
                'nama_lengkap' => 'Petugas Gizi ' . $i,
                'jenis_kelamin' => 'P',
                'role' => 'petugas_gizi'
            ]);
        }
    }
}
