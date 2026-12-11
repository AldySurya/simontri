<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#022c22">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<title>@yield('title', 'SIMONTRI') — {{ \App\Models\Setting::current()->nama_pesantren }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo-pesantren.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Amiri:wght@700&display=swap" rel="stylesheet">
@vite('resources/css/app.css')
</head>
<body class="app-layout bg-slate-100 text-slate-800 min-h-screen antialiased">
<div class="bg-gradient-to-br from-[#022c22] via-emerald-800 to-teal-800 text-white relative overflow-hidden hero-animated hero-dome">
<div class="absolute inset-0 pattern-islamic opacity-60"></div>
<div class="absolute -right-20 -top-24 w-96 h-96 bg-emerald-400/20 rounded-full blur-3xl blob"></div>
<div class="absolute -left-16 bottom-0 w-72 h-72 bg-amber-400/10 rounded-full blur-3xl"></div>
{{-- kaligrafi halus --}}
<div class="absolute right-6 top-2 font-arab text-3xl text-white/10 select-none hidden sm:block" aria-hidden="true">بِسْمِ اللَّهِ الرَّحْمَٰنِ الرَّحِيمِ</div>
<nav class="relative max-w-6xl mx-auto px-4 pt-[max(1rem,env(safe-area-inset-top))] pb-5 flex flex-wrap items-center gap-3">
<a href="{{ route('home') }}" class="flex items-center gap-2.5 min-w-0">
<img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo Pondok Pesantren Darus Su'ada Banyuasin" class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 rounded-full bg-white shadow-soft">
<span class="min-w-0"><span class="block font-extrabold leading-tight text-sm sm:text-base truncate">SIMONTRI <span class="font-medium text-emerald-200 hidden md:inline">• {{ \App\Models\Setting::current()->nama_pesantren }}</span></span>
<span class="block text-[10px] sm:text-[11px] uppercase tracking-[.2em] text-amber-200/90">Sistem Monitoring Santri</span></span>
</a>
<div class="flex items-center gap-1.5 text-sm ml-auto">
<a href="{{ route('home') }}" class="nav-top hidden sm:inline-block {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
@if(session()->has('wali_santri_id'))
<a href="{{ route('wali.dashboard') }}" class="px-3.5 sm:px-4 py-2.5 min-h-[2.75rem] inline-flex items-center rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 font-semibold backdrop-blur {{ request()->routeIs('wali.dashboard') ? 'ring-2 ring-amber-300' : '' }}">Dashboard</a>
<a href="{{ route('wali.surat-izin.index') }}" class="px-3.5 sm:px-4 py-2.5 min-h-[2.75rem] inline-flex items-center rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 font-semibold backdrop-blur {{ request()->routeIs('wali.surat-izin.*') ? 'ring-2 ring-amber-300' : '' }}">Surat Izin</a>
@else
<a href="{{ route('wali.login') }}" class="px-3.5 sm:px-4 py-2.5 min-h-[2.75rem] inline-flex items-center rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 font-semibold backdrop-blur">Cek Santri</a>
@endif
<a href="{{ route('admin.login') }}" class="px-3.5 sm:px-4 py-2.5 min-h-[2.75rem] inline-flex items-center rounded-xl bg-amber-400 hover:bg-amber-300 text-emerald-950 font-bold">Login Ustadz</a>
</div>
</nav>
</div>
<main class="max-w-6xl mx-auto px-4 sm:px-4 -mt-2 py-6 sm:py-8">
@if(session('success'))<div class="card js-toast !border-emerald-200 bg-emerald-50 text-emerald-900 px-4 py-3 mb-4 text-sm font-medium"><x-icon name="circle-check" class="mr-2 inline-block h-5 w-5 align-[-0.15em]" />{{ session('success') }}</div>@endif
@if(session('error'))<div class="card js-toast !border-red-200 bg-red-50 text-red-800 px-4 py-3 mb-4 text-sm font-medium"><x-icon name="circle-alert" class="mr-2 inline-block h-5 w-5 align-[-0.15em]" />{{ session('error') }}</div>@endif
@yield('content')
</main>
<footer class="max-w-6xl mx-auto px-4 text-center">
<div class="gold-divider text-xs font-bold mb-2"><span>Barakallahu fiikum</span></div>
<p class="text-xs text-slate-400">SIMONTRI • {{ \App\Models\Setting::current()->nama_pesantren }} • {{ date('Y') }} • Assalamu'alaikum, semoga Allah mudahkan urusan pondok</p>
</footer>
<button id="toTop" aria-label="Kembali ke atas"><x-icon name="arrow-up" class="h-5 w-5" /></button>
<script src="{{ asset('js/simontri.js') }}" defer></script>
</body>
</html>
