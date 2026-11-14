<?php

namespace Tests;

use App\Models\Admin;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    protected function createAdminAccount(array $attributes = []): Admin
    {
        return Admin::create(array_merge([
            'nama' => 'admin',
            'pin' => Hash::make('123456'),
            'role' => 'super_admin',
            'is_active' => true,
            'can_manage_records' => true,
        ], $attributes));
    }

    protected function withAdminSession(Admin $admin): static
    {
        return $this->withSession([
            'admin_id' => $admin->id,
            'admin_nama' => $admin->nama,
            'admin_role' => $admin->role,
            'admin_can_manage_records' => $admin->canManageRecords(),
        ]);
    }
}
