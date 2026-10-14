<?php

namespace Database\Factories;

use App\Models\Balita;
use App\Models\Nagari;
use App\Models\Posyandu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Balita>
 */
class BalitaFactory extends Factory
{
    protected $model = Balita::class;

    public function definition(): array
    {
        return [
            'nik' => $this->faker->numerify('13010###########'),
            'nomor_kk' => $this->faker->numerify('13010###########'),
            'nama_anak' => $this->faker->name(),
            'jenis_kelamin' => $this->faker->randomElement(['L', 'P']),
            'tgl_lahir' => $this->faker->dateTimeBetween('-58 months', '-1 month')->format('Y-m-d'), // umur balita realistis (1-58 bulan)
            'anak_ke' => $this->faker->numberBetween(1, 3),
            'usia_hamil' => $this->faker->numberBetween(36, 40),
            'berat_lahir' => $this->faker->randomFloat(2, 2.5, 4.0),
            'panjang_lahir' => $this->faker->randomFloat(2, 45, 55),
            'lingkar_kepala_lahir' => $this->faker->randomFloat(2, 30, 35),
            'punya_buku_kia' => true,
            'kia_bayi_kecil' => false,
            'imd' => true,
            'nik_ortu' => $this->faker->numerify('13010###########'),
            'nama_ortu' => $this->faker->name('female'),
            'hp_ortu' => $this->faker->phoneNumber(),
            'alamat_lengkap' => $this->faker->address(),
            'nagari_id' => Nagari::factory(),
            'posyandu_id' => Posyandu::factory(),
        ];
    }
}
