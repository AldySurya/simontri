<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Http\Request;

class WaliAuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('wali_santri_id')) {
            return redirect()->route('wali.dashboard');
        }

        return view('wali.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nis' => 'required|regex:/^[0-9]+$/|max:30',
            'tanggal_lahir' => 'required|date',
        ], [
            'nis.regex' => 'NIS hanya boleh berisi angka.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi untuk verifikasi.',
        ]);

        $nama = strtolower(trim($request->nama));
        $nis = trim($request->nis);

        $santri = Santri::where('nis', $nis)->first();

        // 3 faktor harus cocok: nama + NIS + tanggal lahir.
        // Pesan error dibuat umum agar tidak membocorkan field mana yang salah.
        $cocok = $santri
            && strtolower(trim($santri->nama)) === $nama
            && $santri->tanggal_lahir
            && $santri->tanggal_lahir->format('Y-m-d') === date('Y-m-d', strtotime($request->tanggal_lahir));

        if (! $cocok) {
            return back()->withInput()->with('error', 'Data tidak cocok. Periksa Nama, NIS, dan Tanggal Lahir ananda.');
        }

        if ($santri->status !== 'aktif') {
            return back()->withInput()->with('error', 'Status santri tidak aktif.');
        }

        session([
            'wali_santri_id' => $santri->id,
            'wali_nama' => $santri->nama,
        ]);

        return redirect()->route('wali.dashboard');
    }

    public function logout()
    {
        session()->forget(['wali_santri_id', 'wali_nama']);

        return redirect()->route('home')->with('success', 'Terima kasih sudah memantau ananda.');
    }
}
