<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $kelas = $request->get('kelas');

        $santris = Santri::when($q, function ($query) use ($q) {
            $query->where(fn ($w) => $w->where('nama', 'like', "%{$q}%")->orWhere('nis', 'like', "%{$q}%"));
        })->when($kelas, fn ($query) => $query->where('kelas', $kelas))
            ->orderBy('nama')->paginate(12)->withQueryString();

        $daftarKelas = Santri::select('kelas')->distinct()->whereNotNull('kelas')->pluck('kelas');

        return view('admin.santri.index', compact('santris', 'daftarKelas', 'q', 'kelas'));
    }

    public function create()
    {
        return view('admin.santri.form', ['santri' => new Santri]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('santri', 'public');
        }

        Santri::create($data);

        return redirect()->route('admin.santri.index')->with('success', 'Data santri berhasil ditambahkan.');
    }

    public function show(Santri $santri)
    {
        $relations = ['setorans', 'prestasis', 'pelanggarans', 'kesehatans', 'kesehatanTerakhir', 'hafalans'];

        if (in_array(session('admin_role'), ['admin', 'super_admin'], true)) {
            $relations[] = 'suratIzins';
        }

        $santri->load($relations);

        return view('admin.santri.show', compact('santri'));
    }

    public function notes(Santri $santri): View
    {
        return view('admin.santri.notes', compact('santri'));
    }

    public function printPdf(Santri $santri): View
    {
        return view('admin.santri.print', compact('santri'));
    }

    public function edit(Santri $santri)
    {
        return view('admin.santri.form', compact('santri'));
    }

    public function update(Request $request, Santri $santri)
    {
        $data = $this->validated($request, $santri->id);

        if ($request->hasFile('foto')) {
            if ($santri->foto) {
                Storage::disk('public')->delete($santri->foto);
            }
            $data['foto'] = $request->file('foto')->store('santri', 'public');
        }

        $santri->update($data);

        return redirect()->route('admin.santri.show', $santri)->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(Santri $santri)
    {
        if ($santri->foto) {
            Storage::disk('public')->delete($santri->foto);
        }
        $santri->delete();

        return redirect()->route('admin.santri.index')->with('success', 'Data santri dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $uniqueNis = 'required|regex:/^[0-9]+$/|max:30|unique:santris,nis'.($ignoreId !== null ? ','.$ignoreId : '');

        $validated = $request->validate([
            'nis' => $uniqueNis,
            'nama' => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:L,P',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'nullable|string',
            'nama_orangtua' => 'required|string|max:100',
            'no_hp_orangtua' => 'required|string|max:20',
            'pekerjaan_orangtua' => 'required|string|max:100',
            'nama_orangtua_kedua' => 'nullable|string|max:100',
            'no_hp_orangtua_kedua' => 'nullable|string|max:20',
            'pekerjaan_orangtua_kedua' => 'nullable|required_with:nama_orangtua_kedua,no_hp_orangtua_kedua|string|max:100',
            'kelas' => 'nullable|string|max:50',
            'kamar' => 'nullable|string|max:50',
            'angkatan' => 'nullable|string|max:20',
            'foto' => 'nullable|image|max:2048',
            'status' => 'required|in:aktif,alumni,keluar',
            'total_juz' => 'nullable|integer|min:0|max:30',
        ], ['nis.regex' => 'NIS hanya boleh berisi angka.']);

        $validated['total_juz'] = $validated['total_juz'] ?? 0;

        return $validated;
    }
}
