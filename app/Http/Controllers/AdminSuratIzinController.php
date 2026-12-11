<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Setting;
use App\Models\SuratIzin;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminSuratIzinController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $status = in_array($status, SuratIzin::STATUSES, true) ? $status : null;

        $suratIzins = SuratIzin::with('santri')
            ->when($status, fn ($query) => $query->where('status', $status))
            ->latest()
            ->paginate(12)
            ->withQueryString();
        $jumlahMenunggu = SuratIzin::where('status', 'menunggu')->count();
        $jumlahBelumDilihat = SuratIzin::where('status', 'menunggu')->whereNull('dilihat_pada')->count();

        return view('admin.surat-izin.index', compact('suratIzins', 'status', 'jumlahMenunggu', 'jumlahBelumDilihat'));
    }

    public function show(SuratIzin $suratIzin): View
    {
        SuratIzin::query()
            ->whereKey($suratIzin->getKey())
            ->whereNull('dilihat_pada')
            ->update(['dilihat_pada' => now()]);

        $suratIzin->refresh();
        $suratIzin->load(['santri', 'reviewer']);

        return view('admin.surat-izin.show', compact('suratIzin'));
    }

    public function print(SuratIzin $suratIzin): View
    {
        abort_unless(in_array($suratIzin->status, ['disetujui', 'selesai'], true), 404);

        $suratIzin->load(['santri', 'reviewer']);

        $setting = Setting::current();

        return view('surat-izin.print', compact('suratIzin', 'setting'));
    }

    public function approve(Request $request, SuratIzin $suratIzin): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $admin = $request->attributes->get('authenticated_admin');
        abort_unless($admin instanceof Admin, 403);

        if (! $this->review($suratIzin, $admin, 'disetujui', $validated['catatan_admin'] ?? null)) {
            return $this->alreadyReviewed($suratIzin);
        }

        return redirect()->route('admin.surat-izin.show', $suratIzin)
            ->with('success', 'Surat izin disetujui. Orang tua sekarang dapat mencetak suratnya.');
    }

    public function reject(Request $request, SuratIzin $suratIzin): RedirectResponse
    {
        $validated = $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi agar orang tua mengetahui alasannya.',
        ]);

        $admin = $request->attributes->get('authenticated_admin');
        abort_unless($admin instanceof Admin, 403);

        if (! $this->review($suratIzin, $admin, 'ditolak', $validated['catatan_admin'])) {
            return $this->alreadyReviewed($suratIzin);
        }

        return redirect()->route('admin.surat-izin.show', $suratIzin)
            ->with('success', 'Pengajuan surat izin ditolak dan catatan sudah disimpan.');
    }

    public function markReturned(SuratIzin $suratIzin): RedirectResponse
    {
        $updated = SuratIzin::query()
            ->whereKey($suratIzin->getKey())
            ->where('status', 'disetujui')
            ->update([
                'status' => 'selesai',
                'selesai_pada' => now(),
            ]);

        if ($updated === 0) {
            return $this->alreadyReviewed($suratIzin);
        }

        return redirect()->route('admin.surat-izin.show', $suratIzin)
            ->with('success', 'Santri ditandai sudah kembali ke pondok.');
    }

    private function review(SuratIzin $suratIzin, Admin $admin, string $status, ?string $catatan): bool
    {
        return SuratIzin::query()
            ->whereKey($suratIzin->getKey())
            ->where('status', 'menunggu')
            ->update([
                'status' => $status,
                'reviewed_by' => $admin->id,
                'catatan_admin' => $catatan,
                'ditinjau_pada' => now(),
            ]) === 1;
    }

    private function alreadyReviewed(SuratIzin $suratIzin): RedirectResponse
    {
        return redirect()->route('admin.surat-izin.show', $suratIzin)
            ->with('error', 'Pengajuan ini sudah diproses atau statusnya tidak dapat diubah lagi.');
    }
}
