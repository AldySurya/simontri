<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\Setoran;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SetoranController extends Controller
{
    public function store(Request $request, Santri $santri): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'juz' => 'required|integer|min:1|max:30',
            'surat' => 'required|string|max:100',
            'ayat_mulai' => 'nullable|string|max:20',
            'ayat_selesai' => 'nullable|string|max:20',
            'jenis' => 'required|in:ziyadah,murojaah,tasmi',
            'status' => 'required|in:lancar,mengulang,tidak_lancar',
            'penyimak' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        $santri->setorans()->create($data);
        $this->syncJuz($santri);

        return back()->with('success', 'Setoran berhasil dicatat.');
    }

    public function edit(Setoran $setoran): View
    {
        return view('admin.santri.note-edit', [
            'santri' => $setoran->santri,
            'catatan' => $setoran,
            'jenis' => 'setoran',
            'jenisLabel' => 'Setoran Hafalan',
        ]);
    }

    public function update(Request $request, Setoran $setoran): RedirectResponse
    {
        $data = $request->validate([
            'tanggal' => 'required|date',
            'juz' => 'required|integer|min:1|max:30',
            'surat' => 'required|string|max:100',
            'ayat_mulai' => 'nullable|string|max:20',
            'ayat_selesai' => 'nullable|string|max:20',
            'jenis' => 'required|in:ziyadah,murojaah,tasmi',
            'status' => 'required|in:lancar,mengulang,tidak_lancar',
            'penyimak' => 'nullable|string|max:100',
            'catatan' => 'nullable|string',
        ]);

        $setoran->update($data);
        $this->syncJuz($setoran->santri);

        return redirect()->route('admin.santri.show', ['santri' => $setoran->santri, 'tab' => 'setoran'])
            ->with('success', 'Setoran diperbarui.');
    }

    public function destroy(Setoran $setoran): RedirectResponse
    {
        $santri = $setoran->santri;
        $setoran->delete();
        $this->syncJuz($santri);

        return back()->with('success', 'Setoran dihapus.');
    }

    private function syncJuz(Santri $santri): void
    {
        $maxJuz = $santri->setorans()->where('status', 'lancar')->max('juz') ?? 0;
        $santri->update(['total_juz' => (int) $maxJuz]);
    }
}
