<?php

namespace Database\Seeders;

use App\Models\Santri;
use App\Models\SuratIzin;
use Illuminate\Database\Seeder;

class SuratIzinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $santri = Santri::where('nis', '2024001')->first();

        if (! $santri || $santri->suratIzins()->exists()) {
            return;
        }

        SuratIzin::factory()->for($santri)->create();
    }
}
