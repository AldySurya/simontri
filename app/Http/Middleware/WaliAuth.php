<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class WaliAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (! session()->has('wali_santri_id')) {
            return redirect()->route('wali.login')->with('error', 'Silakan masukkan Nama dan NIS santri dulu.');
        }

        return $next($request);
    }
}
