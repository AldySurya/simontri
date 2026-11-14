<?php

namespace Tests\Feature;

use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KesehatanIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_list_shows_current_health_details_to_read_only_ustadz(): void
    {
        $ustadz = $this->createAdminAccount([
            'nama' => 'ustadz-lihat',
            'role' => 'ustadz',
            'can_manage_records' => false,
        ]);
        $santriSakit = Santri::create($this->validSantriPayload([
            'nis' => '2026002',
            'nama' => 'Santri Sakit',
        ]));
        $santriSakit->kesehatans()->create([
            'tanggal_lapor' => '2026-11-10',
            'keluhan' => 'Demam tinggi',
            'diagnosa' => 'Flu',
            'tindakan' => 'Istirahat dan obat',
            'lokasi' => 'UKS',
            'status' => 'dirawat',
            'penanggung_jawab' => 'Ustadz Ali',
        ]);

        $santriSembuh = Santri::create($this->validSantriPayload([
            'nis' => '2026003',
            'nama' => 'Santri Sudah Sembuh',
        ]));
        $santriSembuh->kesehatans()->create([
            'tanggal_lapor' => '2026-11-08',
            'keluhan' => 'Batuk',
            'status' => 'sakit',
        ]);
        $santriSembuh->kesehatans()->create([
            'tanggal_lapor' => '2026-11-09',
            'keluhan' => 'Batuk',
            'status' => 'sembuh',
        ]);

        Santri::create($this->validSantriPayload([
            'nis' => '2026004',
            'nama' => 'Santri Alumni',
            'status' => 'alumni',
        ]))->kesehatans()->create([
            'tanggal_lapor' => '2026-11-10',
            'keluhan' => 'Cedera',
            'status' => 'sakit',
        ]);

        $response = $this->withAdminSession($ustadz)->get(route('admin.kesehatan.index'));

        $response->assertOk()
            ->assertSee('Santri yang Sedang Sakit')
            ->assertSee('Santri Sakit')
            ->assertSee('Demam tinggi')
            ->assertSee('Flu')
            ->assertSee('Istirahat dan obat')
            ->assertSee('UKS')
            ->assertSee('Ustadz Ali')
            ->assertSee('Budi Santoso')
            ->assertSee('081234567890')
            ->assertDontSee('Santri Sudah Sembuh')
            ->assertDontSee('Santri Alumni')
            ->assertDontSee(route('admin.kesehatan.recover', $santriSakit->kesehatanTerakhir));
    }

    public function test_dashboard_health_cards_link_to_the_current_health_list(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload([
            'nis' => '2026002',
            'nama' => 'Santri Sakit',
        ]));
        $kesehatan = $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-11-10',
            'keluhan' => 'Demam tinggi',
            'status' => 'sakit',
        ]);

        $dashboard = $this->withAdminSession($admin)->get(route('admin.dashboard'));

        $dashboard->assertOk()
            ->assertSee(route('admin.kesehatan.index'))
            ->assertSee('Perlu Perhatian')
            ->assertSee('Santri Sakit Terbaru')
            ->assertSee('Lihat daftar →')
            ->assertSee('Santri Sakit');

        $healthList = $this->withAdminSession($admin)->get(route('admin.kesehatan.index'));
        $healthList->assertOk()->assertSee(route('admin.kesehatan.recover', $kesehatan));
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validSantriPayload(array $overrides = []): array
    {
        return array_merge([
            'nis' => '2026001',
            'nama' => 'Ahmad Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
            'pekerjaan_orangtua' => 'Wiraswasta',
            'status' => 'aktif',
        ], $overrides);
    }
}
