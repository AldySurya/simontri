<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminSuratIzinController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HafalanController;
use App\Http\Controllers\KesehatanController;
use App\Http\Controllers\PelanggaranController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\SantriController;
use App\Http\Controllers\SetoranController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UstadzController;
use App\Http\Controllers\WaliAuthController;
use App\Http\Controllers\WaliDashboardController;
use App\Http\Controllers\WaliSuratIzinController;
use App\Models\Setting;
use Illuminate\Support\Facades\Route;

// Landing
Route::get('/', function () {
    $setting = Setting::current();

    return view('welcome', compact('setting'));
})->name('home');

// Orang tua
Route::prefix('wali')->name('wali.')->group(function () {
    Route::get('/login', [WaliAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [WaliAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::post('/logout', [WaliAuthController::class, 'logout'])->name('logout');

    Route::middleware('wali.auth')->group(function () {
        Route::get('/dashboard', [WaliDashboardController::class, 'index'])->name('dashboard');
        Route::get('/surat-izin', [WaliSuratIzinController::class, 'index'])->name('surat-izin.index');
        Route::get('/surat-izin/create', [WaliSuratIzinController::class, 'create'])->name('surat-izin.create');
        Route::post('/surat-izin', [WaliSuratIzinController::class, 'store'])->name('surat-izin.store');
        Route::get('/surat-izin/{suratIzin}/cetak', [WaliSuratIzinController::class, 'print'])->name('surat-izin.print');
    });
});

// Admin / Ustadz
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1')->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/kesehatan', [KesehatanController::class, 'index'])->name('kesehatan.index');

        Route::middleware('admin.role')->group(function () {
            Route::get('/surat-izin', [AdminSuratIzinController::class, 'index'])->name('surat-izin.index');
            Route::get('/surat-izin/{suratIzin}', [AdminSuratIzinController::class, 'show'])->name('surat-izin.show');
            Route::get('/surat-izin/{suratIzin}/cetak', [AdminSuratIzinController::class, 'print'])->name('surat-izin.print');
            Route::post('/surat-izin/{suratIzin}/setujui', [AdminSuratIzinController::class, 'approve'])->name('surat-izin.approve');
            Route::post('/surat-izin/{suratIzin}/tolak', [AdminSuratIzinController::class, 'reject'])->name('surat-izin.reject');
            Route::post('/surat-izin/{suratIzin}/selesai', [AdminSuratIzinController::class, 'markReturned'])->name('surat-izin.returned');
        });

        Route::middleware('records.manage')->group(function () {
            Route::resource('santri', SantriController::class)->except(['index', 'show']);
            Route::get('/santri/{santri}/catatan', [SantriController::class, 'notes'])->name('santri.notes');

            Route::post('/santri/{santri}/setoran', [SetoranController::class, 'store'])->name('setoran.store');
            Route::get('/setoran/{setoran}/edit', [SetoranController::class, 'edit'])->name('setoran.edit');
            Route::put('/setoran/{setoran}', [SetoranController::class, 'update'])->name('setoran.update');
            Route::delete('/setoran/{setoran}', [SetoranController::class, 'destroy'])->name('setoran.destroy');

            Route::post('/santri/{santri}/prestasi', [PrestasiController::class, 'store'])->name('prestasi.store');
            Route::get('/prestasi/{prestasi}/edit', [PrestasiController::class, 'edit'])->name('prestasi.edit');
            Route::put('/prestasi/{prestasi}', [PrestasiController::class, 'update'])->name('prestasi.update');
            Route::delete('/prestasi/{prestasi}', [PrestasiController::class, 'destroy'])->name('prestasi.destroy');

            Route::post('/santri/{santri}/pelanggaran', [PelanggaranController::class, 'store'])->name('pelanggaran.store');
            Route::get('/pelanggaran/{pelanggaran}/edit', [PelanggaranController::class, 'edit'])->name('pelanggaran.edit');
            Route::put('/pelanggaran/{pelanggaran}', [PelanggaranController::class, 'update'])->name('pelanggaran.update');
            Route::delete('/pelanggaran/{pelanggaran}', [PelanggaranController::class, 'destroy'])->name('pelanggaran.destroy');

            Route::post('/santri/{santri}/kesehatan', [KesehatanController::class, 'store'])->name('kesehatan.store');
            Route::patch('/kesehatan/{kesehatan}/sembuh', [KesehatanController::class, 'markRecovered'])->name('kesehatan.recover');
            Route::delete('/kesehatan/{kesehatan}', [KesehatanController::class, 'destroy'])->name('kesehatan.destroy');

            Route::post('/santri/{santri}/hafalan', [HafalanController::class, 'store'])->name('hafalan.store');
            Route::get('/hafalan/{hafalan}/edit', [HafalanController::class, 'edit'])->name('hafalan.edit');
            Route::put('/hafalan/{hafalan}', [HafalanController::class, 'update'])->name('hafalan.update');
            Route::delete('/hafalan/{hafalan}', [HafalanController::class, 'destroy'])->name('hafalan.destroy');

        });

        Route::middleware('admin.role')->group(function () {
            Route::get('/pengaturan', [SettingController::class, 'edit'])->name('setting.edit');
            Route::put('/pengaturan', [SettingController::class, 'update'])->name('setting.update');
        });

        Route::get('/santri/{santri}/cetak', [SantriController::class, 'printPdf'])->name('santri.print');
        Route::resource('santri', SantriController::class)->only(['index', 'show']);

        Route::middleware('super.admin')->group(function () {
            Route::resource('ustadz', UstadzController::class)->parameters(['ustadz' => 'ustadz'])->except(['show']);
        });
    });
});
