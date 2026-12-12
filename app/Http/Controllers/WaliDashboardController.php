<?php

namespace App\Http\Controllers;

use App\Models\Pelanggaran;
use App\Models\Prestasi;
use App\Models\Santri;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class WaliDashboardController extends Controller
{
    public function index(): View
    {
        $santri = Santri::with(['setorans', 'prestasis', 'pelanggarans', 'kesehatans', 'kesehatanTerakhir', 'hafalans'])
            ->findOrFail(session('wali_santri_id'));

        $kesehatanTerakhir = $santri->kesehatanTerakhir;
        $jumlahSuratIzinMenunggu = $santri->suratIzins()->where('status', 'menunggu')->count();
        $hariIni = now();
        $tanggalMulaiPoin = $hariIni->copy()->subMonths(6)->toDateString();
        $tanggalAkhirPoin = $hariIni->copy()->endOfDay()->toDateTimeString();
        $rentangPoin = $hariIni->copy()->subMonths(6)->translatedFormat('d M Y').' – '.$hariIni->translatedFormat('d M Y');

        $santriAktif = Santri::query()
            ->where('status', 'aktif')
            ->get(['id', 'nama', 'nis', 'kelas']);

        $riwayatPoinPerSantri = Prestasi::query()
            ->whereBetween('tanggal', [$tanggalMulaiPoin, $tanggalAkhirPoin])
            ->where('poin', '>', 0)
            ->get(['santri_id', 'poin', 'created_at', 'id'])
            ->map(fn (Prestasi $prestasi): array => [
                'santri_id' => (int) $prestasi->santri_id,
                'perubahan_poin' => (int) $prestasi->poin,
                'dibuat_pada' => $prestasi->created_at->toDateTimeString(),
                'id' => (int) $prestasi->id,
                'jenis' => 0,
            ])
            ->concat(
                Pelanggaran::query()
                    ->whereBetween('tanggal', [$tanggalMulaiPoin, $tanggalAkhirPoin])
                    ->where('poin', '>', 0)
                    ->get(['santri_id', 'poin', 'created_at', 'id'])
                    ->map(fn (Pelanggaran $pelanggaran): array => [
                        'santri_id' => (int) $pelanggaran->santri_id,
                        'perubahan_poin' => -(int) $pelanggaran->poin,
                        'dibuat_pada' => $pelanggaran->created_at->toDateTimeString(),
                        'id' => (int) $pelanggaran->id,
                        'jenis' => 1,
                    ])
            )
            ->groupBy('santri_id')
            ->map(function (Collection $riwayatSantri): array {
                $riwayatSantri = $riwayatSantri
                    ->sort(fn (array $catatanA, array $catatanB): int => strcmp($catatanA['dibuat_pada'], $catatanB['dibuat_pada'])
                        ?: ($catatanA['jenis'] <=> $catatanB['jenis'])
                        ?: ($catatanA['id'] <=> $catatanB['id']))
                    ->values();

                $totalPoin = (int) $riwayatSantri->sum('perubahan_poin');
                $poinBerjalan = 0;
                $waktuPencapaianSkor = null;

                foreach ($riwayatSantri as $catatan) {
                    $poinBerjalan += $catatan['perubahan_poin'];

                    if ($poinBerjalan === $totalPoin) {
                        $waktuPencapaianSkor = $catatan['dibuat_pada'];

                        break;
                    }
                }

                return [
                    'poin' => $totalPoin,
                    'waktu_pencapaian' => $waktuPencapaianSkor,
                ];
            })
            ->all();

        $peringkatSementara = $santriAktif
            ->map(fn (Santri $santriAktif): array => [
                'santri' => $santriAktif,
                'poin' => $riwayatPoinPerSantri[$santriAktif->id]['poin'] ?? 0,
                'waktu_pencapaian' => $riwayatPoinPerSantri[$santriAktif->id]['waktu_pencapaian'] ?? null,
            ])
            ->sort(function (array $santriA, array $santriB): int {
                $perbandinganPoin = $santriB['poin'] <=> $santriA['poin'];

                if ($perbandinganPoin !== 0) {
                    return $perbandinganPoin;
                }

                $waktuSantriA = $santriA['waktu_pencapaian'];
                $waktuSantriB = $santriB['waktu_pencapaian'];

                if ($waktuSantriA !== $waktuSantriB) {
                    if ($waktuSantriA === null) {
                        return 1;
                    }

                    if ($waktuSantriB === null) {
                        return -1;
                    }

                    return strcmp($waktuSantriA, $waktuSantriB);
                }

                return strcasecmp($santriA['santri']->nama, $santriB['santri']->nama)
                    ?: ($santriA['santri']->id <=> $santriB['santri']->id);
            })
            ->values();

        $daftarPeringkat = $peringkatSementara
            ->map(fn (array $dataPeringkat, int $index): array => [
                ...$dataPeringkat,
                'peringkat' => $index + 1,
            ]);

        $papanPeringkat = $daftarPeringkat
            ->filter(fn (array $dataPeringkat): bool => $dataPeringkat['peringkat'] <= 3)
            ->values();
        $peringkatAnanda = $daftarPeringkat->first(
            fn (array $dataPeringkat): bool => $dataPeringkat['santri']->is($santri)
        );
        $jumlahSantriAktif = $santriAktif->count();

        return view('wali.dashboard', compact(
            'santri',
            'kesehatanTerakhir',
            'jumlahSuratIzinMenunggu',
            'rentangPoin',
            'papanPeringkat',
            'peringkatAnanda',
            'jumlahSantriAktif'
        ));
    }
}
