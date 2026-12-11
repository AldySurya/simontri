<?php

namespace App\Http\Controllers;

use App\Models\Kesehatan;
use App\Models\Pelanggaran;
use App\Models\Santri;
use App\Models\Setoran;
use App\Models\SuratIzin;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalSantri = Santri::where('status', 'aktif')->count();
        $totalPutra = Santri::where('status', 'aktif')->where('jenis_kelamin', 'L')->count();
        $totalPutri = Santri::where('status', 'aktif')->where('jenis_kelamin', 'P')->count();
        $rataJuz = round(Santri::where('status', 'aktif')->avg('total_juz') ?? 0, 1);

        $santriPerluPerhatian = Santri::where('status', 'aktif')
            ->whereHas('kesehatanTerakhir', fn ($query) => $query->whereIn('status', Kesehatan::STATUSES_REQUIRING_ATTENTION));
        $sakitHariIni = (clone $santriPerluPerhatian)->count();

        $pelanggaranBulanIni = Pelanggaran::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)->get(['tingkat', 'poin']);
        $jumlahPelanggaranBulanIni = $pelanggaranBulanIni->count();
        $poinPelanggaranBulanIni = $pelanggaranBulanIni->sum('poin');

        $setoranBulanIni = Setoran::whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)->count();

        $jumlahSuratIzinMenunggu = SuratIzin::where('status', 'menunggu')->count();

        $topHafalan = Santri::where('status', 'aktif')->orderByDesc('total_juz')->limit(5)->get();

        // Grafik setoran 6 bulan terakhir
        $grafik = [];
        for ($i = 5; $i >= 0; $i--) {
            $tgl = now()->subMonths($i);
            $grafik[] = [
                'bulan' => $tgl->translatedFormat('M Y'),
                'jumlah' => Setoran::whereMonth('tanggal', $tgl->month)->whereYear('tanggal', $tgl->year)->count(),
            ];
        }

        $santriSakit = (clone $santriPerluPerhatian)
            ->with('kesehatanTerakhir')
            ->orderBy('nama')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalSantri', 'totalPutra', 'totalPutri', 'rataJuz',
            'sakitHariIni', 'jumlahPelanggaranBulanIni', 'poinPelanggaranBulanIni', 'setoranBulanIni',
            'topHafalan', 'grafik', 'santriSakit', 'jumlahSuratIzinMenunggu'
        ));
    }
}
