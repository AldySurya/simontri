@extends('layouts.app')
@section('title', 'Login Ustadz')
@section('content')
<div class="max-w-3xl mx-auto">
<a href="{{ route('home') }}" class="mb-3 inline-flex items-center gap-1.5 text-sm font-bold text-emerald-800 hover:text-emerald-600"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Beranda</a>
<div class="card overflow-hidden !p-0 grid md:grid-cols-[.9fr_1.1fr]">
<div class="bg-gradient-to-br from-[#022c22] to-emerald-800 pattern-islamic text-white p-6 sm:p-8 relative overflow-hidden flex flex-col justify-center">
<div class="absolute -left-10 -bottom-12 w-44 h-44 bg-amber-400/20 rounded-full blur-2xl"></div>
<div class="relative">
<span class="grid h-12 w-12 place-items-center rounded-2xl bg-amber-400 text-emerald-950"><x-icon name="graduation-cap" class="h-6 w-6" /></span>
<h1 class="mt-3 font-extrabold text-xl leading-tight">Assalamu'alaikum,<br>Ustadz / Ustadzah</h1>
<p class="mt-2 text-sm text-emerald-100 leading-relaxed">Catat setoran, prestasi & kesehatan santri dalam <b>1 menit</b>.</p>
<div class="mt-4 rounded-2xl bg-white/10 border border-white/15 p-3 text-xs leading-relaxed">Gunakan <b>Nama + PIN 6 digit</b> dari admin pondok.<br>Jaga PIN, jangan dibagikan ke santri.</div>
</div>
</div>
<form action="{{ route('admin.login.post') }}" method="POST" class="p-6 sm:p-8 space-y-4">@csrf
<div><h2 class="font-extrabold text-lg text-emerald-950">Masuk Dashboard Ustadz</h2><p class="text-xs text-slate-500">Kelola data pondok dengan aman & cepat.</p></div>
<div><label class="text-xs font-bold uppercase tracking-wide text-slate-500" for="nama">Nama pengguna</label><input id="nama" name="nama" value="{{ old('nama') }}" required class="input mt-1.5" placeholder="cth: admin" autocomplete="username"></div>
<div><label class="text-xs font-bold uppercase tracking-wide text-slate-500" for="pin">PIN 6 digit</label>
<div class="relative"><input id="pin" name="pin" type="password" required inputmode="numeric" minlength="6" maxlength="6" class="input mt-1.5 tracking-[.4em] text-center font-extrabold pr-14" placeholder="••••••"><button type="button" onclick="const i=document.getElementById('pin');i.type=i.type==='password'?'text':'password';this.textContent=i.type==='password'?'Lihat':'Tutup'" class="absolute right-2 top-1/2 -translate-y-1/2 mt-0.5 text-[11px] font-bold bg-slate-100 hover:bg-slate-200 rounded-lg px-2.5 py-2">Lihat</button></div>
</div>
@if($errors->any())<div class="text-red-700 bg-red-50 border border-red-200 rounded-xl px-4 py-2.5 text-sm"><ul class="list-disc ml-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<button class="btn-primary inline-flex w-full items-center justify-center gap-2 py-3.5 text-sm">Masuk Dashboard <x-icon name="arrow-right" class="h-4 w-4" /></button>
<p class="text-center text-[11px] text-slate-400">Lupa PIN? Hubungi admin pondok untuk reset.</p>
</form>
</div>
</div>
@endsection
