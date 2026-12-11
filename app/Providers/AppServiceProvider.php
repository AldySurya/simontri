<?php

namespace App\Providers;

use App\Models\SuratIzin;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin', function (ViewContract $view): void {
            $jumlahSuratIzinBelumDilihat = in_array(session('admin_role'), ['admin', 'super_admin'], true)
                ? SuratIzin::where('status', 'menunggu')->whereNull('dilihat_pada')->count()
                : 0;

            $view->with('jumlahSuratIzinBelumDilihat', $jumlahSuratIzinBelumDilihat);
        });
    }
}
