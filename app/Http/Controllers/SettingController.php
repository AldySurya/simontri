<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        $setting = Setting::current();

        return view('admin.setting', compact('setting'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'nama_pesantren' => 'required|string|max:150',
            'alamat' => 'nullable|string',
            'telepon' => 'nullable|string|max:30',
            'tahun_ajaran' => 'nullable|string|max:20',
        ]);

        Setting::current()->update($data);

        return back()->with('success', 'Pengaturan pesantren diperbarui. Nama baru langsung tampil di semua halaman.');
    }
}
