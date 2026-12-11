<?php

namespace Tests\Feature;

use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrestasiPointsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_record_prestasi_with_manual_points_and_level(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create([
            'nis' => '2026001',
            'nama' => 'Ahmad Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
            'status' => 'aktif',
        ]);

        $response = $this->withAdminSession($admin)->post(route('admin.prestasi.store', $santri), [
            'tanggal' => '2026-06-20',
            'kategori' => 'akademik',
            'judul' => 'Juara Olimpiade',
            'tingkat' => 'internasional',
            'poin' => 45,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('prestasis', [
            'santri_id' => $santri->id,
            'judul' => 'Juara Olimpiade',
            'tingkat' => 'internasional',
            'poin' => 45,
        ]);
    }

    public function test_prestasi_requires_a_supported_level(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create([
            'nis' => '2026001',
            'nama' => 'Ahmad Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
            'status' => 'aktif',
        ]);

        $response = $this->withAdminSession($admin)->post(route('admin.prestasi.store', $santri), [
            'tanggal' => '2026-06-20',
            'kategori' => 'akademik',
            'judul' => 'Juara Olimpiade',
            'tingkat' => 'nasional',
            'poin' => 45,
        ]);

        $response->assertSessionHasErrors('tingkat');
        $this->assertDatabaseCount('prestasis', 0);
    }

    public function test_prestasi_points_must_be_a_non_negative_integer(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create([
            'nis' => '2026001',
            'nama' => 'Ahmad Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
            'status' => 'aktif',
        ]);

        $response = $this->withAdminSession($admin)->post(route('admin.prestasi.store', $santri), [
            'tanggal' => '2026-06-20',
            'kategori' => 'akademik',
            'judul' => 'Juara Olimpiade',
            'tingkat' => 'internasional',
            'poin' => -1,
        ]);

        $response->assertSessionHasErrors('poin');
        $this->assertDatabaseCount('prestasis', 0);
    }
}
