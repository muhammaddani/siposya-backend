<?php

namespace Database\Factories;

use App\Models\IbuHamil;
use App\Models\Nagari;
use App\Models\Posyandu;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IbuHamil>
 */
class IbuHamilFactory extends Factory
{
    protected $model = IbuHamil::class;

    public function definition(): array
    {
        return [
            'nik' => $this->faker->numerify('13010###########'),
            'no_kk' => $this->faker->numerify('13010###########'),
            'nama_ibu' => $this->faker->name('female'),
            'tanggal_lahir' => $this->faker->date('Y-m-d', '-20 years'),
            'tinggi_badan' => $this->faker->randomFloat(2, 140, 175),
            'riwayat_penyakit' => null,
            'alergi' => null,
            'nik_suami' => $this->faker->numerify('13010###########'),
            'nama_suami' => $this->faker->name('male'),
            'no_telp' => $this->faker->phoneNumber(),
            'alamat_lengkap' => $this->faker->address(),
            'nagari_id' => Nagari::factory(),
            'posyandu_id' => Posyandu::factory(),
        ];
    }
}
