<?php

namespace Tests\Feature;

use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SantriParentsAndNotesTest extends TestCase
{
    use RefreshDatabase;

    public function test_santri_can_be_created_without_optional_second_parent(): void
    {
        $admin = $this->createAdminAccount();
        $response = $this->withAdminSession($admin)->post(route('admin.santri.store'), $this->validSantriPayload());

        $response->assertRedirect(route('admin.santri.index'));
        $this->assertDatabaseHas('santris', [
            'nis' => '2026001',
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
            'pekerjaan_orangtua' => 'Wiraswasta',
            'nama_orangtua_kedua' => null,
            'no_hp_orangtua_kedua' => null,
            'pekerjaan_orangtua_kedua' => null,
        ]);
    }

    public function test_primary_parent_name_phone_and_occupation_are_required(): void
    {
        $admin = $this->createAdminAccount();
        $response = $this->withAdminSession($admin)->post(route('admin.santri.store'), $this->validSantriPayload([
            'nama_orangtua' => '',
            'no_hp_orangtua' => '',
            'pekerjaan_orangtua' => '',
        ]));

        $response->assertSessionHasErrors(['nama_orangtua', 'no_hp_orangtua', 'pekerjaan_orangtua']);
        $this->assertDatabaseCount('santris', 0);
    }

    public function test_second_parent_occupation_is_required_when_second_parent_data_is_entered(): void
    {
        $admin = $this->createAdminAccount();
        $response = $this->withAdminSession($admin)->post(route('admin.santri.store'), $this->validSantriPayload([
            'nama_orangtua_kedua' => 'Siti Santoso',
            'no_hp_orangtua_kedua' => '081298765432',
        ]));

        $response->assertSessionHasErrors('pekerjaan_orangtua_kedua');
        $this->assertDatabaseCount('santris', 0);
    }

    public function test_detail_shows_student_and_parent_data_without_note_entry_controls(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload([
            'nama_orangtua_kedua' => 'Siti Santoso',
            'no_hp_orangtua_kedua' => '081298765432',
            'pekerjaan_orangtua_kedua' => 'Guru',
        ]));
        $santri->setorans()->create([
            'tanggal' => '2026-06-22',
            'juz' => 2,
            'surat' => 'Al-Baqarah',
            'ayat_mulai' => '1',
            'ayat_selesai' => '20',
            'jenis' => 'ziyadah',
            'status' => 'lancar',
            'penyimak' => 'Ustadz Ali',
            'catatan' => 'Hafalan lancar',
        ]);
        $santri->prestasis()->create([
            'tanggal' => '2026-06-20',
            'kategori' => 'tahfidz',
            'judul' => 'Juara Tahfidz',
            'deskripsi' => 'Juara tingkat kabupaten',
            'tingkat' => 'Kabupaten',
        ]);
        $santri->pelanggarans()->create([
            'tanggal' => '2026-06-18',
            'jenis_pelanggaran' => 'Terlambat kembali',
            'tingkat' => 'ringan',
            'keterangan' => 'Kembali setelah batas waktu',
            'tindak_lanjut' => 'Pembinaan',
            'dilaporkan_oleh' => 'Ustadz Ali',
        ]);
        $santri->kesehatans()->create([
            'tanggal_lapor' => '2026-06-17',
            'keluhan' => 'Demam',
            'diagnosa' => 'Flu',
            'tindakan' => 'Istirahat dan obat',
            'lokasi' => 'UKS',
            'status' => 'rawat_jalan',
            'penanggung_jawab' => 'Ustadzah Siti',
        ]);

        $response = $this->withAdminSession($admin)->get(route('admin.santri.show', $santri));

        $response->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('081234567890')
            ->assertSee('Wiraswasta')
            ->assertSee('Siti Santoso')
            ->assertSee('081298765432')
            ->assertSee('Guru')
            ->assertSee('Hafalan lancar')
            ->assertSee('Juara Tahfidz')
            ->assertSee('Juara tingkat kabupaten')
            ->assertSee('Terlambat kembali')
            ->assertSee('Pembinaan')
            ->assertSee('Demam')
            ->assertSee('Istirahat dan obat')
            ->assertSee(route('admin.santri.print', $santri))
            ->assertSee('Cetak / Simpan PDF')
            ->assertDontSee('Tambah/Edit Catatan')
            ->assertDontSee(route('admin.setoran.store', $santri))
            ->assertDontSee(route('admin.prestasi.store', $santri))
            ->assertDontSee(route('admin.pelanggaran.store', $santri))
            ->assertDontSee(route('admin.kesehatan.store', $santri));
    }

    public function test_note_entry_page_contains_separate_forms_for_each_note_type(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload());

        $response = $this->withAdminSession($admin)->get(route('admin.santri.notes', $santri));

        $response->assertOk()
            ->assertSee('Tambah/Edit Catatan')
            ->assertSee(route('admin.setoran.store', $santri))
            ->assertSee(route('admin.prestasi.store', $santri))
            ->assertSee(route('admin.pelanggaran.store', $santri))
            ->assertSee(route('admin.kesehatan.store', $santri))
            ->assertSee('Catat Setoran Hafalan')
            ->assertSee('Catat Prestasi')
            ->assertSee('Catat Pelanggaran')
            ->assertSee('name="poin"', false)
            ->assertSee('value="internasional"', false)
            ->assertSee('Catat Kesehatan');
    }

    public function test_read_only_admin_can_open_student_and_parent_pdf_print_view(): void
    {
        $admin = $this->createAdminAccount([
            'nama' => 'ustadz-lihat',
            'role' => 'ustadz',
            'can_manage_records' => false,
        ]);
        $santri = Santri::create($this->validSantriPayload([
            'tanggal_lahir' => '2012-05-10',
            'alamat' => 'Jl. Mawar No. 1',
            'kelas' => 'VII A',
            'kamar' => 'B-2',
            'angkatan' => '2026',
            'total_juz' => 5,
            'nama_orangtua_kedua' => 'Siti Santoso',
            'no_hp_orangtua_kedua' => '081298765432',
            'pekerjaan_orangtua_kedua' => 'Guru',
        ]));

        $response = $this->withAdminSession($admin)->get(route('admin.santri.print', $santri));

        $response->assertOk()
            ->assertSee('Data Santri')
            ->assertSee('<table', false)
            ->assertSee('Identitas Santri')
            ->assertSee('Data Orang Tua / Wali')
            ->assertSee('NIS')
            ->assertSee('2026001')
            ->assertSee('Ahmad Santoso')
            ->assertSee('Budi Santoso')
            ->assertSee('Siti Santoso')
            ->assertSee('081298765432')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('window.print()');
    }

    public function test_student_pdf_print_view_requires_admin_login(): void
    {
        $santri = Santri::create($this->validSantriPayload());

        $response = $this->get(route('admin.santri.print', $santri));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_student_pdf_print_view_escapes_untrusted_data(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload(['nama' => '<script>alert(1)</script>']));

        $response = $this->withAdminSession($admin)->get(route('admin.santri.print', $santri));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_santri_search_offers_detail_edit_delete_and_add_note_actions(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::create($this->validSantriPayload());

        $response = $this->withAdminSession($admin)->get(route('admin.santri.index'));

        $response->assertOk()
            ->assertSee('Detail')
            ->assertSee('Edit')
            ->assertSee('Hapus')
            ->assertSee('Tambah/Edit Catatan')
            ->assertSee(route('admin.santri.notes', $santri));
    }

    public function test_create_form_requires_primary_parent_and_keeps_second_parent_optional(): void
    {
        $admin = $this->createAdminAccount();
        $response = $this->withAdminSession($admin)->get(route('admin.santri.create'));

        $response->assertOk()
            ->assertSee('Orang Tua / Wali Utama')
            ->assertSee('Orang Tua / Wali Kedua')
            ->assertSee('name="nama_orangtua" value="" required', false)
            ->assertSee('name="no_hp_orangtua" value="" required', false)
            ->assertSee('name="pekerjaan_orangtua" value="" required', false)
            ->assertSee('wajib jika data wali kedua diisi')
            ->assertSee('name="nama_orangtua_kedua" value="" class="input mt-1"', false);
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
