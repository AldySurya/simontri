<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="theme-color" content="#022c22">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-capable" content="yes">
<title>@yield('title', 'Admin') — SIMONTRI • {{ \App\Models\Setting::current()->nama_pesantren }}</title>
<link rel="icon" type="image/png" href="{{ asset('images/logo-pesantren.png') }}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
@vite('resources/css/app.css')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="admin-layout bg-slate-100 text-slate-800 antialiased" x-data="{ open:false }">
<div class="flex min-h-screen">
{{-- Sidebar desktop --}}
<aside class="w-64 shrink-0 hidden md:flex flex-col bg-gradient-to-b from-[#022c22] via-emerald-900 to-emerald-900 text-white p-4 sticky top-0 h-screen relative overflow-hidden">
<div class="absolute inset-0 pattern-islamic opacity-40 pointer-events-none"></div>
<div class="relative flex items-center gap-3 px-2 py-2">
<img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo Pondok Pesantren Darus Su'ada Banyuasin" class="w-11 h-11 shrink-0 rounded-full bg-white">
 <div><div class="font-extrabold text-sm leading-tight">{{ session('admin_role') === 'super_admin' ? 'Panel Super Admin' : (session('admin_role') === 'admin' ? 'Panel Admin' : 'Panel Ustadz') }}</div><div class="text-[11px] text-amber-200/90 leading-tight">{{ \App\Models\Setting::current()->nama_pesantren }}</div></div>
</div>
<nav class="relative mt-5 space-y-1.5">
<a href="{{ route('admin.dashboard') }}" class="navlink {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 <span>Beranda / Ringkasan</span></a>
<a href="{{ route('admin.santri.index') }}" class="navlink {{ request()->routeIs('admin.santri.*') ? 'active' : '' }}">🔍 <span>Cari Santri</span></a>
@if(session('admin_can_manage_records'))<a href="{{ route('admin.santri.create') }}" class="navlink">➕ <span>Santri Baru</span></a>@endif
@if(session('admin_role') === 'super_admin')<a href="{{ route('admin.ustadz.index') }}" class="navlink {{ request()->routeIs('admin.ustadz.*') ? 'active' : '' }}">🧑‍🏫 <span>Kelola Akun</span></a>@endif
@if(in_array(session('admin_role'), ['admin', 'super_admin'], true))<a href="{{ route('admin.setting.edit') }}" class="navlink {{ request()->routeIs('admin.setting.*') ? 'active' : '' }}">⚙️ <span>Pengaturan Pondok</span></a>@endif
<a href="{{ route('home') }}" class="navlink">🌐 <span>Lihat Web Publik</span></a>
</nav>
<p class="relative mt-4 text-[11px] text-emerald-200/80 px-2 italic">“Mudahkan, jangan persulit” — HR. Bukhari</p>
<div class="mt-auto card !bg-white/10 !border-white/10 p-3 text-xs relative">
<div class="flex items-center gap-2">
<span class="w-9 h-9 rounded-full bg-amber-400 text-emerald-950 grid place-items-center font-extrabold">{{ strtoupper(substr(session('admin_nama','U'),0,1)) }}</span>
 <div><div class="font-bold text-white text-sm">{{ session('admin_nama') }} — Assalamu'alaikum 👋</div><div class="text-amber-200/90">{{ ucwords(str_replace('_', ' ', session('admin_role', 'ustadz'))) }}</div></div>
</div>
<form action="{{ route('admin.logout') }}" method="POST" class="mt-3">@csrf<button class="w-full btn justify-center bg-red-500/90 hover:bg-red-500 text-white">Keluar</button></form>
</div>
</aside>

{{-- Mobile drawer --}}
<div x-show="open" x-cloak class="fixed inset-0 z-50 md:hidden">
<div class="absolute inset-0 bg-black/50" @click="open=false"></div>
<div class="absolute left-0 top-0 bottom-0 w-72 bg-emerald-950 text-white p-4 space-y-1.5">
<div class="font-extrabold mb-3 flex items-center gap-2"><img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo Pondok Pesantren Darus Su'ada Banyuasin" class="w-8 h-8 rounded-full bg-white"><span>{{ \App\Models\Setting::current()->nama_pesantren }}</span></div>
<a href="{{ route('admin.dashboard') }}" class="navlink">📊 Dashboard</a>
<a href="{{ route('admin.santri.index') }}" class="navlink">🔍 Cari Santri</a>
@if(session('admin_can_manage_records'))<a href="{{ route('admin.santri.create') }}" class="navlink">➕ Santri Baru</a>@endif
@if(session('admin_role') === 'super_admin')<a href="{{ route('admin.ustadz.index') }}" class="navlink">🧑‍🏫 Kelola Akun</a>@endif
@if(in_array(session('admin_role'), ['admin', 'super_admin'], true))<a href="{{ route('admin.setting.edit') }}" class="navlink">⚙️ Pengaturan</a>@endif
<form action="{{ route('admin.logout') }}" method="POST" class="pt-2">@csrf<button class="w-full btn justify-center bg-red-500 text-white">Keluar</button></form>
</div>
</div>

<div class="flex-1 min-w-0">
{{-- Topbar --}}
<header class="sticky top-0 z-30 backdrop-blur bg-white/85 border-b border-slate-200">
<div class="max-w-6xl mx-auto px-4 py-3 flex items-center gap-3">
<button class="md:hidden btn bg-slate-900 text-white" @click="open=true">☰</button>
<div class="min-w-0">
<h1 class="font-extrabold text-emerald-950 leading-tight truncate">@yield('title', 'Dashboard')</h1>
<p class="text-xs text-slate-500 flex items-center gap-1.5"><span class="live-dot"></span><span data-clock>--:--:--</span> • {{ now()->translatedFormat('l, d F Y') }}</p>
</div>
<form action="{{ route('admin.santri.index') }}" method="GET" class="ml-auto hidden sm:flex items-center gap-2">
<input name="q" value="{{ request('q') }}" placeholder="Cari nama / NIS…" class="input !w-56 !py-2">
<button class="btn bg-emerald-700 hover:bg-emerald-600 text-white">Cari</button>
</form>
</div>
</header>
<main class="max-w-6xl mx-auto p-4 md:p-6">
@if(session('success'))<div class="card js-toast !border-emerald-200 bg-emerald-50 text-emerald-900 px-4 py-3 mb-4 text-sm font-medium">✅ {{ session('success') }}</div>@endif
@if(session('error'))<div class="card js-toast !border-red-200 bg-red-50 text-red-800 px-4 py-3 mb-4 text-sm font-medium">⚠️ {{ session('error') }}</div>@endif
@if($errors->any())<div class="card js-toast !border-red-200 bg-red-50 text-red-800 px-4 py-3 mb-4 text-sm"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
@yield('content')
</main>
</div>
</div>
{{-- Bottom nav HP (Android/iOS) --}}
<nav class="bottomnav md:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur border-t border-slate-200">
<div class="grid {{ session('admin_role') === 'super_admin' ? 'grid-cols-4' : (session('admin_can_manage_records') ? 'grid-cols-3' : 'grid-cols-2') }} max-w-md mx-auto px-2">
<a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"><span class="text-xl">📊</span>Dashboard</a>
<a href="{{ route('admin.santri.index') }}" class="{{ request()->routeIs('admin.santri.*') ? 'active' : '' }}"><span class="text-xl">🔍</span>Cari</a>
@if(session('admin_can_manage_records'))<a href="{{ route('admin.santri.create') }}" class="{{ request()->routeIs('admin.santri.create') ? 'active' : '' }}"><span class="text-xl">➕</span>Tambah</a>@endif
@if(session('admin_role') === 'super_admin')<a href="{{ route('admin.ustadz.index') }}" class="{{ request()->routeIs('admin.ustadz.*') ? 'active' : '' }}"><span class="text-xl">🧑‍🏫</span>Akun</a>@endif
</div>
</nav>
@stack('scripts')
<button id="toTop" aria-label="Kembali ke atas">↑</button>
<script src="{{ asset('js/simontri.js') }}" defer></script>
</body>
</html>
