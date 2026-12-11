<?php

namespace App\Http\Controllers;

use App\Models\Pelanggaran;
use App\Models\Santri;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PelanggaranController extends Controller
{
    public function store(Request $request, Santri $santri): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis_pelanggaran' => 'required|string|max:150',
            'tingkat' => 'required|in:ringan,sedang,berat',
            'poin' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'tindak_lanjut' => 'nullable|string|max:150',
            'dilaporkan_oleh' => 'nullable|string|max:100',
        ]);

        $santri->pelanggarans()->create($data);

        return back()->with('success', 'Pelanggaran berhasil dicatat.');
    }

    public function edit(Pelanggaran $pelanggaran): View
    {
        return view('admin.santri.note-edit', [
            'santri' => $pelanggaran->santri,
            'catatan' => $pelanggaran,
            'jenis' => 'pelanggaran',
            'jenisLabel' => 'Pelanggaran',
        ]);
    }

    public function update(Request $request, Pelanggaran $pelanggaran): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'jenis_pelanggaran' => 'required|string|max:150',
            'tingkat' => 'required|in:ringan,sedang,berat',
            'poin' => 'required|integer|min:0',
            'keterangan' => 'nullable|string',
            'tindak_lanjut' => 'nullable|string|max:150',
            'dilaporkan_oleh' => 'nullable|string|max:100',
        ]);

        $pelanggaran->update($data);

        return redirect()->route('admin.santri.show', ['santri' => $pelanggaran->santri, 'tab' => 'pelanggaran'])
            ->with('success', 'Pelanggaran diperbarui.');
    }

    public function destroy(Pelanggaran $pelanggaran): RedirectResponse
    {
        $pelanggaran->delete();

        return back()->with('success', 'Data pelanggaran dihapus.');
    }
}
