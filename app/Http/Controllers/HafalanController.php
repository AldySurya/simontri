<?php

namespace App\Http\Controllers;

use App\Models\Hafalan;
use App\Models\Santri;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HafalanController extends Controller
{
    public function store(Request $request, Santri $santri): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'nama_kitab' => 'required|string|max:200',
            'jumlah_hafalan_baru' => 'required|integer|min:1',
            'keterangan_hafalan_baru' => 'nullable|string|max:1000',
            'penerima_setoran' => 'required|string|max:100',
            'satuan' => 'required|in:per_bab,per_baris',
            'kategori' => 'required|in:hifzil_kutub,tahfidz_quran',
        ]);

        $santri->hafalans()->create($data);

        $tab = $data['kategori'] === 'hifzil_kutub' ? 'hifzil_kutub' : 'tahfidz_quran';

        return back()->with('success', 'Hafalan '.str_replace('_', ' ', $data['kategori']).' berhasil dicatat.')
            ->with('tab', $tab);
    }

    public function edit(Hafalan $hafalan): View
    {
        return view('admin.santri.hafalan-edit', [
            'santri' => $hafalan->santri,
            'hafalan' => $hafalan,
        ]);
    }

    public function update(Request $request, Hafalan $hafalan): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'nama_kitab' => 'required|string|max:200',
            'jumlah_hafalan_baru' => 'required|integer|min:1',
            'keterangan_hafalan_baru' => 'nullable|string|max:1000',
            'penerima_setoran' => 'required|string|max:100',
            'satuan' => 'required|in:per_bab,per_baris',
            'kategori' => 'required|in:hifzil_kutub,tahfidz_quran',
        ]);

        $hafalan->update($data);

        $tab = $data['kategori'] === 'hifzil_kutub' ? 'hifzil_kutub' : 'tahfidz_quran';

        return redirect()->route('admin.santri.show', ['santri' => $hafalan->santri, 'tab' => $tab])
            ->with('success', 'Hafalan diperbarui.');
    }

    public function destroy(Hafalan $hafalan): RedirectResponse
    {
        $hafalan->delete();

        return back()->with('success', 'Hafalan dihapus.');
    }
}
