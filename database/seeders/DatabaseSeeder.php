<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            SystemUserSeeder::class,
            WilayahDanPosyanduSeeder::class,
            JadwalPosyanduSeeder::class,
            BalitaKlinisSeeder::class,
            BumilKlinisSeeder::class,
        ]);
    }
}
