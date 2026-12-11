<?php

namespace Tests\Feature;

use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PelanggaranPointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_ustadz_can_record_severity_and_points_accumulate_for_santri(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->santriData());
        $tingkatDanPoin = [
            'ringan' => 5,
            'sedang' => 8,
            'berat' => 13,
        ];

        foreach ($tingkatDanPoin as $tingkat => $poin) {
            $this->withAdminSession($admin)
                ->post(route('admin.pelanggaran.store', $santri), [
                    'tanggal' => now()->toDateString(),
                    'jenis_pelanggaran' => 'Catatan '.$tingkat,
                    'tingkat' => $tingkat,
                    'poin' => $poin,
                ])
                ->assertRedirect();

            $this->assertDatabaseHas('pelanggarans', [
                'santri_id' => $santri->id,
                'tingkat' => $tingkat,
                'poin' => $poin,
            ]);
        }

        $this->assertSame(26, $santri->pelanggarans()->get()->sum('poin'));

        $adminDetail = $this->withAdminSession($admin)->get(route('admin.santri.show', $santri));
        $adminDetail->assertOk()
            ->assertSee('26 Poin')
            ->assertSee('Berat • -13 poin');

        $waliDashboard = $this->withSession(['wali_santri_id' => $santri->id])->get(route('wali.dashboard'));
        $waliDashboard->assertOk()
            ->assertSee('26 poin terakumulasi')
            ->assertSee('Sedang • -8 poin');

        $dashboard = $this->withAdminSession($admin)->get(route('admin.dashboard'));
        $dashboard->assertOk()->assertSee('3 pelanggaran • 26 poin bulan ini');
    }

    public function test_pelanggaran_must_have_a_valid_severity(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->santriData());

        $response = $this->withAdminSession($admin)->post(route('admin.pelanggaran.store', $santri), [
            'tanggal' => now()->toDateString(),
            'jenis_pelanggaran' => 'Catatan tanpa tingkat',
        ]);

        $response->assertSessionHasErrors('tingkat');
        $this->assertDatabaseCount('pelanggarans', 0);
    }

    public function test_pelanggaran_points_must_be_a_non_negative_integer(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->santriData());

        $response = $this->withAdminSession($admin)->post(route('admin.pelanggaran.store', $santri), [
            'tanggal' => now()->toDateString(),
            'jenis_pelanggaran' => 'Catatan poin tidak valid',
            'tingkat' => 'ringan',
            'poin' => -1,
        ]);

        $response->assertSessionHasErrors('poin');
        $this->assertDatabaseCount('pelanggarans', 0);
    }

    public function test_old_unclassified_violations_are_excluded_from_point_totals(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->santriData());
        $pelanggaranLama = $santri->pelanggarans()->create([
            'tanggal' => now()->toDateString(),
            'jenis_pelanggaran' => 'Catatan lama',
        ]);

        $this->assertSame(0, $pelanggaranLama->poin);

        $response = $this->withAdminSession($admin)->get(route('admin.santri.show', $santri));

        $response->assertOk()
            ->assertSee('Belum diklasifikasikan')
            ->assertSee('Catatan lama yang belum diklasifikasikan tidak masuk hitungan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function santriData(): array
    {
        return [
            'nis' => '2026001',
            'nama' => 'Ahmad Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
            'status' => 'aktif',
        ];
    }
}
