<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected $model = User::class;
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'username' => fake()->unique()->userName(),
            'password' => static::$password ??= Hash::make('password123'),
            'nama_lengkap' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'no_hp' => fake()->phoneNumber(),
            'alamat_lengkap' => fake()->address(),
            'role' => fake()->randomElement(['kader', 'bidan', 'nakes', 'petugas_gizi']),
            'remember_token' => Str::random(10),
        ];
    }
}
