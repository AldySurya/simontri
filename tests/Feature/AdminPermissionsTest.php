<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Santri;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_super_admin_can_create_edit_and_delete_accounts(): void
    {
        $superAdmin = $this->createAdminAccount();

        $this->withAdminSession($superAdmin)->get(route('admin.ustadz.create'))
            ->assertOk()
            ->assertSee('Tambah Akun Admin / Ustadz')
            ->assertSee('Izinkan ustadz menambah, mengedit, dan menghapus data santri serta catatan');

        $createResponse = $this->withAdminSession($superAdmin)->post(route('admin.ustadz.store'), [
            'nama' => 'Ustadz Baru',
            'role' => 'ustadz',
            'pin' => '654321',
            'pin_confirmation' => '654321',
            'is_active' => '1',
        ]);

        $createResponse->assertRedirect(route('admin.ustadz.index'));
        $this->assertDatabaseHas('admins', [
            'nama' => 'Ustadz Baru',
            'role' => 'ustadz',
            'can_manage_records' => false,
            'is_active' => true,
        ]);

        $this->withAdminSession($superAdmin)->get(route('admin.ustadz.index'))
            ->assertOk()
            ->assertSee('Lihat saja');

        $ustadz = Admin::where('nama', 'Ustadz Baru')->firstOrFail();

        $updateResponse = $this->withAdminSession($superAdmin)->put(route('admin.ustadz.update', $ustadz), [
            'nama' => 'Ustadz Berizin',
            'role' => 'ustadz',
            'can_manage_records' => '1',
            'is_active' => '1',
        ]);

        $updateResponse->assertRedirect(route('admin.ustadz.index'));
        $this->assertDatabaseHas('admins', [
            'id' => $ustadz->id,
            'nama' => 'Ustadz Berizin',
            'can_manage_records' => true,
        ]);

        $deleteResponse = $this->withAdminSession($superAdmin)->delete(route('admin.ustadz.destroy', $ustadz));

        $deleteResponse->assertRedirect(route('admin.ustadz.index'));
        $this->assertDatabaseMissing('admins', ['id' => $ustadz->id]);

        $createAdminResponse = $this->withAdminSession($superAdmin)->post(route('admin.ustadz.store'), [
            'nama' => 'Admin Operasional Baru',
            'role' => 'admin',
            'pin' => '123456',
            'pin_confirmation' => '123456',
            'is_active' => '1',
        ]);

        $createAdminResponse->assertRedirect(route('admin.ustadz.index'));
        $this->assertDatabaseHas('admins', [
            'nama' => 'Admin Operasional Baru',
            'role' => 'admin',
            'can_manage_records' => true,
        ]);

        $this->withAdminSession($superAdmin)->get(route('admin.ustadz.index'))
            ->assertOk()
            ->assertSee('Super Admin')
            ->assertSee('Admin Operasional Baru');
    }

    public function test_admin_username_logs_in_with_super_admin_role(): void
    {
        $superAdmin = $this->createAdminAccount();

        $response = $this->post(route('admin.login.post'), [
            'nama' => 'admin',
            'pin' => '123456',
        ]);

        $response->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_role', 'super_admin')
            ->assertSessionHas('admin_can_manage_records', true);
    }

    public function test_regular_admin_can_manage_santri_but_not_other_accounts(): void
    {
        $admin = $this->createAdminAccount([
            'nama' => 'admin-operasional',
            'role' => 'admin',
            'can_manage_records' => true,
        ]);
        $targetAccount = $this->createAdminAccount([
            'nama' => 'ustadz-lain',
            'role' => 'ustadz',
            'can_manage_records' => true,
        ]);

        $createResponse = $this->withAdminSession($admin)->post(route('admin.santri.store'), $this->validSantriPayload());
        $createResponse->assertRedirect(route('admin.santri.index'));
        $this->assertDatabaseHas('santris', ['nis' => '2026001']);

        $this->withAdminSession($admin)->get(route('admin.setting.edit'))->assertOk();
        $this->withAdminSession($admin)->get(route('admin.ustadz.index'))->assertForbidden();
        $this->withAdminSession($admin)->post(route('admin.ustadz.store'), [
            'nama' => 'Akun Tidak Sah',
            'role' => 'ustadz',
            'pin' => '123456',
            'pin_confirmation' => '123456',
        ])->assertForbidden();
        $this->withAdminSession($admin)->put(route('admin.ustadz.update', $targetAccount), [
            'nama' => 'Ustadz Diubah',
            'role' => 'ustadz',
            'is_active' => '1',
        ])->assertForbidden();
        $this->withAdminSession($admin)->delete(route('admin.ustadz.destroy', $targetAccount))->assertForbidden();
    }

    public function test_view_only_ustadz_can_read_but_cannot_change_operational_data(): void
    {
        $ustadz = $this->createAdminAccount([
            'nama' => 'ustadz-lihat',
            'role' => 'ustadz',
            'can_manage_records' => false,
        ]);
        $santri = Santri::create($this->validSantriPayload());

        $indexResponse = $this->withAdminSession($ustadz)->get(route('admin.santri.index'));
        $indexResponse->assertOk()
            ->assertSee('Detail')
            ->assertDontSee('Tambah Santri')
            ->assertDontSee('Tambah/Edit Catatan');

        $this->withAdminSession($ustadz)->get(route('admin.santri.show', $santri))
            ->assertOk()
            ->assertDontSee('Catat Pelanggaran');

        $this->withAdminSession($ustadz)->get(route('admin.santri.notes', $santri))->assertForbidden();

        $this->get(route('admin.santri.create'))->assertForbidden();

        $this->withSession([
            'admin_id' => $ustadz->id,
            'admin_role' => 'super_admin',
            'admin_can_manage_records' => true,
        ])->post(route('admin.santri.store'), $this->validSantriPayload([
            'nis' => '2026002',
        ]))->assertForbidden();

        $this->withAdminSession($ustadz)->post(route('admin.pelanggaran.store', $santri), [
            'tanggal' => now()->toDateString(),
            'jenis_pelanggaran' => 'Catatan',
            'tingkat' => 'ringan',
        ])->assertForbidden();

        $this->withAdminSession($ustadz)->delete(route('admin.santri.destroy', $santri))->assertForbidden();
    }

    public function test_ustadz_with_permission_can_manage_records_but_not_accounts(): void
    {
        $ustadz = $this->createAdminAccount([
            'nama' => 'ustadz-kelola',
            'role' => 'ustadz',
            'can_manage_records' => true,
        ]);

        $response = $this->withAdminSession($ustadz)->post(route('admin.santri.store'), $this->validSantriPayload());

        $response->assertRedirect(route('admin.santri.index'));
        $this->assertDatabaseHas('santris', ['nis' => '2026001']);
        $this->withAdminSession($ustadz)->get(route('admin.setting.edit'))->assertForbidden();
        $this->withAdminSession($ustadz)->get(route('admin.ustadz.create'))->assertForbidden();
    }

    public function test_super_admin_account_cannot_be_edited_or_deleted(): void
    {
        $superAdmin = $this->createAdminAccount();

        $this->withAdminSession($superAdmin)->get(route('admin.ustadz.edit', $superAdmin))->assertForbidden();
        $this->withAdminSession($superAdmin)->put(route('admin.ustadz.update', $superAdmin), [
            'nama' => 'admin',
            'role' => 'admin',
        ])->assertForbidden();
        $this->withAdminSession($superAdmin)->delete(route('admin.ustadz.destroy', $superAdmin))->assertForbidden();

        $this->assertDatabaseHas('admins', ['id' => $superAdmin->id, 'role' => 'super_admin']);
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
