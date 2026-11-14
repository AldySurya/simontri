<?php

namespace App\Http\Controllers;

use App\Models\Kesehatan;
use App\Models\Santri;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KesehatanController extends Controller
{
    public function index(): View
    {
        $santris = Santri::where('status', 'aktif')
            ->withWhereHas('kesehatanTerakhir', fn ($query) => $query->whereIn('status', Kesehatan::STATUSES_REQUIRING_ATTENTION))
            ->orderBy('nama')
            ->paginate(12);

        return view('admin.kesehatan.index', compact('santris'));
    }

    public function store(Request $request, Santri $santri): RedirectResponse
    {
        $data = $request->validate([
            'tanggal_lapor' => 'required|date',
            'keluhan' => 'required|string|max:150',
            'diagnosa' => 'nullable|string|max:150',
            'tindakan' => 'nullable|string',
            'lokasi' => 'nullable|string|max:50',
            'status' => 'required|in:sakit,rawat_jalan,dirawat',
            'penanggung_jawab' => 'nullable|string|max:100',
        ]);

        $santri->kesehatans()->create($data);

        return back()->with('success', 'Data kesehatan berhasil dicatat.');
    }

    public function markRecovered(Kesehatan $kesehatan): RedirectResponse
    {
        $santri = $kesehatan->santri;

        abort_unless($santri->kesehatanTerakhir?->is($kesehatan), 404);

        $kesehatan->update(['status' => 'sembuh']);

        return redirect()->route('admin.kesehatan.index')
            ->with('success', 'Status kesehatan diperbarui. Santri ditandai sudah sembuh.');
    }

    public function destroy(Kesehatan $kesehatan): RedirectResponse
    {
        $kesehatan->delete();

        return back()->with('success', 'Data kesehatan dihapus.');
    }
}
