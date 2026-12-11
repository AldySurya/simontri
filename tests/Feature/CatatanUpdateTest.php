<?php

namespace Tests\Feature;

use App\Models\Kesehatan;
use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CatatanUpdateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_each_editable_note_type(): void
    {
        $admin = $this->createAdminAccount([
            'nama' => 'admin-operasional',
            'role' => 'admin',
            'can_manage_records' => true,
        ]);
        $santri = Santri::create($this->validSantriPayload());
        $setoran = $santri->setorans()->create([
            'tanggal' => '2026-06-20',
            'juz' => 2,
            'surat' => 'Al-Baqarah',
            'jenis' => 'ziyadah',
            'status' => 'lancar',
        ]);
        $prestasi = $santri->prestasis()->create([
            'tanggal' => '2026-06-19',
            'kategori' => 'tahfidz',
            'judul' => 'Juara Tahfidz',
            'tingkat' => 'kelas',
            'poin' => 3,
        ]);
        $pelanggaran = $santri->pelanggarans()->create([
            'tanggal' => '2026-06-18',
            'jenis_pelanggaran' => 'Terlambat kembali',
            'tingkat' => 'ringan',
            'poin' => 1,
        ]);
        $kesehatan = $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-06-17',
            'keluhan' => 'Demam',
            'status' => 'sakit',
        ]);

        $detail = $this->withAdminSession($admin)->get(route('admin.santri.show', $santri));

        $detail->assertOk()
            ->assertSee(route('admin.setoran.edit', $setoran))
            ->assertSee(route('admin.prestasi.edit', $prestasi))
            ->assertSee(route('admin.pelanggaran.edit', $pelanggaran))
            ->assertSee(route('admin.kesehatan.recover', $kesehatan))
            ->assertSee('Sudah sembuh');

        $setoranEdit = $this->withAdminSession($admin)->get(route('admin.setoran.edit', $setoran));
        $setoranEdit->assertOk()->assertSee('value="Al-Baqarah"', false);

        $prestasiEdit = $this->withAdminSession($admin)->get(route('admin.prestasi.edit', $prestasi));
        $prestasiEdit->assertOk()
            ->assertSee('value="Juara Tahfidz"', false)
            ->assertSee('name="poin"', false)
            ->assertSee('value="3"', false);

        $pelanggaranEdit = $this->withAdminSession($admin)->get(route('admin.pelanggaran.edit', $pelanggaran));
        $pelanggaranEdit->assertOk()
            ->assertSee('value="Terlambat kembali"', false)
            ->assertSee('name="poin"', false)
            ->assertSee('value="1"', false);

        $this->withAdminSession($admin)->put(route('admin.setoran.update', $setoran), [
            'tanggal' => '2026-06-21',
            'juz' => 3,
            'surat' => 'Ali Imran',
            'ayat_mulai' => '1',
            'ayat_selesai' => '10',
            'jenis' => 'murojaah',
            'status' => 'lancar',
            'penyimak' => 'Ustadz Ali',
            'catatan' => 'Perlu pengulangan',
        ])->assertRedirect(route('admin.santri.show', ['santri' => $santri, 'tab' => 'setoran']));

        $this->assertDatabaseHas('setorans', [
            'id' => $setoran->id,
            'surat' => 'Ali Imran',
            'juz' => 3,
            'status' => 'lancar',
        ]);
        $this->assertDatabaseHas('santris', ['id' => $santri->id, 'total_juz' => 3]);

        $this->withAdminSession($admin)->put(route('admin.prestasi.update', $prestasi), [
            'tanggal' => '2026-06-21',
            'kategori' => 'akademik',
            'judul' => 'Juara Olimpiade',
            'deskripsi' => 'Juara tingkat kabupaten',
            'tingkat' => 'kota',
            'poin' => 17,
        ])->assertRedirect(route('admin.santri.show', ['santri' => $santri, 'tab' => 'prestasi']));

        $this->assertDatabaseHas('prestasis', [
            'id' => $prestasi->id,
            'judul' => 'Juara Olimpiade',
            'kategori' => 'akademik',
            'tingkat' => 'kota',
            'poin' => 17,
        ]);

        $this->withAdminSession($admin)->put(route('admin.pelanggaran.update', $pelanggaran), [
            'tanggal' => '2026-06-21',
            'jenis_pelanggaran' => 'Tidak mengikuti kegiatan',
            'tingkat' => 'berat',
            'poin' => 23,
            'keterangan' => 'Tidak hadir tanpa izin',
            'tindak_lanjut' => 'Pembinaan',
            'dilaporkan_oleh' => 'Ustadz Ali',
        ])->assertRedirect(route('admin.santri.show', ['santri' => $santri, 'tab' => 'pelanggaran']));

        $this->assertDatabaseHas('pelanggarans', [
            'id' => $pelanggaran->id,
            'jenis_pelanggaran' => 'Tidak mengikuti kegiatan',
            'tingkat' => 'berat',
            'poin' => 23,
        ]);

    }

    #[DataProvider('recordManagerRoles')]
    public function test_super_admin_and_admin_can_mark_health_notes_as_recovered(string $role): void
    {
        $admin = $this->createAdminAccount([
            'nama' => $role.'-kelola',
            'role' => $role,
            'can_manage_records' => true,
        ]);
        $santri = Santri::create($this->validSantriPayload());
        $kesehatan = $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-06-17',
            'keluhan' => 'Demam',
            'status' => 'sakit',
        ]);

        $response = $this->withAdminSession($admin)->patch(route('admin.kesehatan.recover', $kesehatan));

        $response->assertRedirect(route('admin.kesehatan.index'));
        $this->assertDatabaseHas('kesehatans', ['id' => $kesehatan->id, 'status' => 'sembuh']);
    }

    public function test_read_only_ustadz_cannot_mark_a_health_note_as_recovered(): void
    {
        $ustadz = $this->createAdminAccount([
            'nama' => 'ustadz-lihat',
            'role' => 'ustadz',
            'can_manage_records' => false,
        ]);
        $santri = Santri::create($this->validSantriPayload());
        $kesehatan = $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-06-17',
            'keluhan' => 'Demam',
            'status' => 'sakit',
        ]);

        $response = $this->withAdminSession($ustadz)->patch(route('admin.kesehatan.recover', $kesehatan));

        $response->assertForbidden();
        $this->assertDatabaseHas('kesehatans', [
            'id' => $kesehatan->id,
            'keluhan' => 'Demam',
            'status' => 'sakit',
        ]);
    }

    public function test_health_note_cannot_be_created_as_already_recovered(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload());

        $response = $this->withAdminSession($admin)->post(route('admin.kesehatan.store', $santri), [
            'tanggal_lapor' => '2026-06-17',
            'keluhan' => 'Demam',
            'status' => 'sembuh',
        ]);

        $response->assertSessionHasErrors('status');
        $this->assertDatabaseCount('kesehatans', 0);
    }

    public function test_old_health_note_cannot_be_marked_recovered_instead_of_the_latest_note(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload());
        $riwayatLama = $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-06-16',
            'keluhan' => 'Demam',
            'status' => 'sakit',
        ]);
        $kesehatanTerbaru = $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-06-17',
            'keluhan' => 'Batuk',
            'status' => 'sakit',
        ]);

        $detail = $this->withAdminSession($admin)->get(route('admin.santri.show', $santri));
        $detail->assertOk()
            ->assertDontSee(route('admin.kesehatan.recover', $riwayatLama))
            ->assertSee(route('admin.kesehatan.recover', $kesehatanTerbaru));

        $response = $this->withAdminSession($admin)->patch(route('admin.kesehatan.recover', $riwayatLama));

        $response->assertNotFound();
        $this->assertDatabaseHas('kesehatans', [
            'id' => $riwayatLama->id,
            'status' => 'sakit',
        ]);
    }

    public function test_marking_santri_recovered_updates_parent_and_admin_current_health_status(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload());
        $riwayatSakit = $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-06-17',
            'keluhan' => 'Demam',
            'status' => 'sakit',
        ]);

        $response = $this->withAdminSession($admin)->patch(route('admin.kesehatan.recover', $riwayatSakit));
        $response->assertRedirect(route('admin.kesehatan.index'));

        $riwayatSakit->refresh();
        $adminDetail = $this->withAdminSession($admin)->get(route('admin.santri.show', $santri));
        $adminDetail->assertOk()
            ->assertSee('Sudah sembuh')
            ->assertDontSee(route('admin.kesehatan.recover', $riwayatSakit));

        $waliResponse = $this->withSession(['wali_santri_id' => $santri->id])->get(route('wali.dashboard'));

        $waliResponse->assertOk()
            ->assertSee('Sehat')
            ->assertSee('Sudah sembuh')
            ->assertSee('Ananda sudah sembuh dari catatan kesehatan ini.')
            ->assertSee('Demam')
            ->assertViewHas('kesehatanTerakhir', fn ($latest): bool => $latest instanceof Kesehatan && $latest->is($riwayatSakit));
        $this->assertModelExists($riwayatSakit);
        $this->assertDatabaseCount('kesehatans', 1);
        $this->assertDatabaseHas('kesehatans', ['id' => $riwayatSakit->id, 'status' => 'sembuh']);

        $dashboard = $this->withAdminSession($admin)->get(route('admin.dashboard'));

        $dashboard->assertOk()
            ->assertSee('Tidak ada santri sakit.')
            ->assertViewHas('sakitHariIni', fn (int $count): bool => $count === 0)
            ->assertViewHas('santriSakit', fn ($santris): bool => $santris->isEmpty());
    }

    /**
     * @return array<string, array{string}>
     */
    public static function recordManagerRoles(): array
    {
        return [
            'super admin' => ['super_admin'],
            'admin' => ['admin'],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function validSantriPayload(): array
    {
        return [
            'nis' => '2026001',
            'nama' => 'Ahmad Santoso',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
            'pekerjaan_orangtua' => 'Wiraswasta',
            'status' => 'aktif',
        ];
    }
}
