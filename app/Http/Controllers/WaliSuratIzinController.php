<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Setting;
use App\Models\SuratIzin;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WaliSuratIzinController extends Controller
{
    public function index(): View
    {
        $santri = Santri::findOrFail(session('wali_santri_id'));
        $suratIzins = $santri->suratIzins()->paginate(10);

        return view('wali.surat-izin.index', compact('santri', 'suratIzins'));
    }

    public function create(): View
    {
        $santri = Santri::findOrFail(session('wali_santri_id'));

        abort_unless($santri->status === 'aktif', 403);

        return view('wali.surat-izin.create', compact('santri'));
    }

    public function store(Request $request): RedirectResponse
    {
        $santri = Santri::findOrFail(session('wali_santri_id'));

        abort_unless($santri->status === 'aktif', 403);

        $validated = $request->validate([
            'nama_pemohon' => 'required|string|max:100',
            'no_hp_pemohon' => 'required|string|max:20',
            'waktu_keluar' => 'required|date|after_or_equal:now',
            'waktu_kembali' => 'required|date|after:waktu_keluar',
            'tujuan' => 'required|string|max:150',
            'alasan' => 'required|in:Ortu meninggal,Nikah keluarga kandung,Sakit perlu Rawat di RS',
            'nama_penjemput' => 'nullable|string|max:100',
            'no_hp_penjemput' => 'nullable|string|max:20',
        ], [
            'waktu_keluar.after_or_equal' => 'Waktu keluar harus hari ini atau setelahnya.',
            'waktu_kembali.after' => 'Perkiraan kembali harus setelah waktu keluar.',
        ]);

        $santri->suratIzins()->create($validated);

        return redirect()->route('wali.surat-izin.index')
            ->with('success', 'Pengajuan surat izin berhasil dikirim dan menunggu persetujuan pondok.');
    }

    public function print(SuratIzin $suratIzin): View
    {
        abort_unless($suratIzin->santri_id === (int) session('wali_santri_id'), 404);
        abort_unless(in_array($suratIzin->status, ['disetujui', 'selesai'], true), 404);

        $suratIzin->load(['santri', 'reviewer']);

        $setting = Setting::current();

        return view('surat-izin.print', compact('suratIzin', 'setting'));
    }
}
