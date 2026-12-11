<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AdminAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('admin_id')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'pin' => 'required|digits:6',
        ], [
            'pin.digits' => 'PIN harus 6 digit angka.',
        ]);

        $admin = Admin::whereRaw('LOWER(nama) = ?', [strtolower(trim($request->nama))])
            ->where('is_active', true)
            ->first();

        Log::info('admin login attempt', [
            'input_nama' => $request->nama,
            'normalized' => strtolower(trim($request->nama)),
            'found_id' => $admin?->id,
            'found_nama' => $admin?->nama,
            'is_active' => $admin?->is_active,
            'pin_input_len' => strlen($request->pin),
            'hash_check' => $admin ? Hash::check($request->pin, $admin->pin) : null,
        ]);

        if (! $admin || ! Hash::check($request->pin, $admin->pin)) {
            return back()->withInput()->with('error', 'Nama atau PIN salah.');
        }

        session([
            'admin_id' => $admin->id,
            'admin_nama' => $admin->nama,
            'admin_role' => $admin->role,
            'admin_can_manage_records' => $admin->canManageRecords(),
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Selamat datang, '.$admin->nama.'!');
    }

    public function logout()
    {
        session()->forget(['admin_id', 'admin_nama', 'admin_role', 'admin_can_manage_records']);

        return redirect()->route('admin.login')->with('success', 'Berhasil keluar.');
    }
}
