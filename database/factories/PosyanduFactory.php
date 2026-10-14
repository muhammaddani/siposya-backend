<?php

namespace Database\Factories;

use App\Models\Posyandu;
use App\Models\Nagari;
use Illuminate\Database\Eloquent\Factories\Factory;

class PosyanduFactory extends Factory
{
    protected $model = Posyandu::class;

    public function definition(): array
    {
        return [
            'nama_posyandu' => 'Posyandu ' . fake()->unique()->company(),
            'alamat_lengkap' => fake()->address(),
            'nagari_id' => Nagari::factory(),
        ];
    }
}
