<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UstadzController extends Controller
{
    public function index()
    {
        $ustadz = Admin::orderBy('nama')->paginate(12);

        return view('admin.ustadz.index', compact('ustadz'));
    }

    public function create()
    {
        return view('admin.ustadz.form', ['admin' => new Admin([
            'role' => 'ustadz',
            'can_manage_records' => false,
        ])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:admins,nama',
            'pin' => 'required|digits:6|confirmed',
            'role' => 'required|in:admin,ustadz',
            'is_active' => 'nullable|boolean',
            'can_manage_records' => 'nullable|boolean',
        ]);

        Admin::create([
            'nama' => trim($data['nama']),
            'pin' => Hash::make($data['pin']),
            'role' => $data['role'],
            'is_active' => $request->has('is_active'),
            'can_manage_records' => $data['role'] === 'admin' || (bool) ($data['can_manage_records'] ?? false),
        ]);

        return redirect()->route('admin.ustadz.index')->with('success', 'Data ustadz berhasil ditambahkan.');
    }

    public function edit(Admin $ustadz)
    {
        abort_if($ustadz->isSuperAdmin(), 403);

        return view('admin.ustadz.form', ['admin' => $ustadz]);
    }

    public function update(Request $request, Admin $ustadz)
    {
        abort_if($ustadz->isSuperAdmin(), 403);

        $data = $request->validate([
            'nama' => 'required|string|max:100|unique:admins,nama,'.$ustadz->id,
            'pin' => 'nullable|digits:6|confirmed',
            'role' => 'required|in:admin,ustadz',
            'is_active' => 'nullable|boolean',
            'can_manage_records' => 'nullable|boolean',
        ]);

        $ustadz->nama = trim($data['nama']);
        $ustadz->role = $data['role'];
        $ustadz->is_active = $request->has('is_active');
        $ustadz->can_manage_records = $data['role'] === 'admin' || (bool) ($data['can_manage_records'] ?? false);
        if (! empty($data['pin'])) {
            $ustadz->pin = Hash::make($data['pin']);
        }
        $ustadz->save();

        return redirect()->route('admin.ustadz.index')->with('success', 'Data ustadz diperbarui.');
    }

    public function destroy(Admin $ustadz)
    {
        abort_if($ustadz->isSuperAdmin(), 403);

        $ustadz->delete();

        return redirect()->route('admin.ustadz.index')->with('success', 'Data ustadz dihapus.');
    }
}
