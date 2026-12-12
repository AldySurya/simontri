<?php

namespace Database\Factories;

use App\Models\Santri;
use App\Models\SuratIzin;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SuratIzin>
 */
class SuratIzinFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'santri_id' => Santri::factory(),
            'nama_pemohon' => fake()->name(),
            'no_hp_pemohon' => fake()->numerify('08##########'),
            'waktu_keluar' => now()->addDay()->setTime(8, 0),
            'waktu_kembali' => now()->addDay()->setTime(18, 0),
            'tujuan' => fake()->city(),
            'alasan' => fake()->randomElement(['Ortu meninggal', 'Nikah keluarga kandung', 'Sakit perlu Rawat di RS']),
            'nama_penjemput' => fake()->name(),
            'no_hp_penjemput' => fake()->numerify('08##########'),
            'status' => 'menunggu',
        ];
    }
}
