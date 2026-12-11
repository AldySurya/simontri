<?php

namespace Database\Factories;

use App\Models\Santri;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Santri>
 */
class SantriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nis' => fake()->unique()->numerify('########'),
            'nama' => fake()->name(),
            'jenis_kelamin' => fake()->randomElement(['L', 'P']),
            'tanggal_lahir' => fake()->dateTimeBetween('-18 years', '-10 years')->format('Y-m-d'),
            'nama_orangtua' => fake()->name(),
            'no_hp_orangtua' => fake()->numerify('08##########'),
            'pekerjaan_orangtua' => fake()->jobTitle(),
            'status' => 'aktif',
            'total_juz' => 0,
        ];
    }
}
