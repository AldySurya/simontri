<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use Illuminate\Contracts\View\View;

class WaliDashboardController extends Controller
{
    public function index(): View
    {
        $santri = Santri::with(['setorans', 'prestasis', 'pelanggarans', 'kesehatans', 'kesehatanTerakhir'])
            ->findOrFail(session('wali_santri_id'));

        $kesehatanTerakhir = $santri->kesehatanTerakhir;

        return view('wali.dashboard', compact('santri', 'kesehatanTerakhir'));
    }
}
