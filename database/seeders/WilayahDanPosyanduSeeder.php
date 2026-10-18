<?php

namespace Database\Seeders;

use App\Models\Nagari;
use App\Models\Posyandu;
use App\Models\User;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class WilayahDanPosyanduSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $password = 'password123';

        // 1. DATA NAGARI
        $namaNagari = ['Palangki', 'Muaro Bodi', 'Koto Baru', 'Mundam Sakti', 'Koto Tuo'];
        $posyanduList = [];

        foreach ($namaNagari as $nagari) {
            $n = Nagari::create(['nama_nagari' => $nagari]);
            for ($i = 1; $i <= 3; $i++) {
                $posyanduList[] = Posyandu::create([
                    // unique(): nama acak bisa kembar antar-nagari, dan UI hanya menampilkan nama posyandu.
                    'nama_posyandu' => 'Posyandu ' . $faker->unique()->colorName() . ' ' . $i,
                    'alamat_lengkap' => $faker->streetAddress(),
                    'nagari_id' => $n->id,
                ]);
            }
        }

        // 2. PEMBUATAN BIDAN DESA (Local Role - Bidan)
        // Dibuat 10 Bidan untuk 15 Posyandu agar ada yang merangkap
        $bidanList = [];
        for ($i = 1; $i <= 10; $i++) {
            $bidanList[] = User::create([
                'username' => 'bidan_' . $i,
                'password' => $password,
                'nama_lengkap' => 'Bidan ' . $faker->firstNameFemale(),
                'jenis_kelamin' => 'P',
                'role' => 'bidan'
            ]);
        }

        // 3. ATTACH BIDAN & BUAT KADER PER POSYANDU
        foreach ($posyanduList as $index => $posyandu) {
            
            // Pilih Bidan secara round-robin atau acak (round-robin menjamin semua bidan terpakai, sisanya merangkap)
            $bidanIndex = $index % count($bidanList);
            $selectedBidan = $bidanList[$bidanIndex];
            $selectedBidan->posyandus()->attach($posyandu->id);

            // Buat 10 Kader khusus untuk Posyandu ini
            for ($k = 1; $k <= 10; $k++) {
                $kader = User::create([
                    'username' => 'kader_' . $posyandu->id . '_' . $k,
                    'password' => $password,
                    'nama_lengkap' => 'Kader ' . $faker->firstNameFemale(),
                    'jenis_kelamin' => 'P',
                    'role' => 'kader'
                ]);
                $kader->posyandus()->attach($posyandu->id);
            }
        }
    }
}
