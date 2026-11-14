<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Santri;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PrestasiController extends Controller
{
    public function store(Request $request, Santri $santri): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|in:tahfidz,akademik,ekstrakurikuler,lomba',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'tingkat' => 'nullable|string|max:50',
        ]);

        $santri->prestasis()->create($data);

        return back()->with('success', 'Pencapaian berhasil ditambahkan.');
    }

    public function edit(Prestasi $prestasi): View
    {
        return view('admin.santri.note-edit', [
            'santri' => $prestasi->santri,
            'catatan' => $prestasi,
            'jenis' => 'prestasi',
            'jenisLabel' => 'Prestasi',
        ]);
    }

    public function update(Request $request, Prestasi $prestasi): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|in:tahfidz,akademik,ekstrakurikuler,lomba',
            'judul' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'tingkat' => 'nullable|string|max:50',
        ]);

        $prestasi->update($data);

        return redirect()->route('admin.santri.show', ['santri' => $prestasi->santri, 'tab' => 'prestasi'])
            ->with('success', 'Prestasi diperbarui.');
    }

    public function destroy(Prestasi $prestasi): RedirectResponse
    {
        $prestasi->delete();

        return back()->with('success', 'Pencapaian dihapus.');
    }
}
