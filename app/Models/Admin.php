<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = ['nama', 'pin', 'role', 'is_active', 'can_manage_records'];

    protected $hidden = ['pin'];

    protected $casts = [
        'is_active' => 'boolean',
        'can_manage_records' => 'boolean',
    ];

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function canManageRecords(): bool
    {
        return $this->isSuperAdmin() || $this->role === 'admin' || $this->can_manage_records;
    }
}
