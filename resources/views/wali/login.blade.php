@extends('layouts.app')
@section('title', 'Login Orang Tua')
@section('content')
<div class="max-w-3xl mx-auto">
<a href="{{ route('home') }}" class="mb-3 inline-flex items-center gap-1.5 text-sm font-bold text-emerald-800 hover:text-emerald-600"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Beranda</a>
<div class="card overflow-hidden !p-0 grid md:grid-cols-[.9fr_1.1fr]">
{{-- Sisi Islami --}}
<div class="auth-side pattern-islamic text-white p-6 sm:p-8 relative overflow-hidden flex flex-col justify-center">
<div class="absolute -right-12 -top-12 w-44 h-44 bg-white/10 rounded-full blur-2xl"></div>
<div class="relative">
<span class="grid h-12 w-12 place-items-center rounded-2xl bg-amber-400 text-emerald-950"><x-icon name="users" class="h-6 w-6" /></span>
<h1 class="mt-3 font-extrabold text-xl leading-tight">Assalamu'alaikum,<br>Ayah / Bunda</h1>
<p class="mt-2 text-sm text-emerald-100 leading-relaxed">Cek hafalan, prestasi & kesehatan <b>ananda sendiri</b> dengan 3 isian mudah.</p>
<ul class="mt-4 space-y-2 text-[13px]">
<li class="flex gap-2 items-center"><span class="step-num !bg-amber-400 !text-emerald-950 !w-6 !h-6 text-xs">1</span> Isi nama santri</li>
<li class="flex gap-2 items-center"><span class="step-num !bg-amber-400 !text-emerald-950 !w-6 !h-6 text-xs">2</span> Isi NIS (angka di kartu santri)</li>
<li class="flex gap-2 items-center"><span class="step-num !bg-amber-400 !text-emerald-950 !w-6 !h-6 text-xs">3</span> Pilih tanggal lahir</li>
</ul>
<p class="mt-4 flex items-center gap-1.5 text-[11px] text-emerald-200"><x-icon name="lock" class="h-3.5 w-3.5" />Aman: hanya data anak sendiri yang tampil.</p>
</div>
</div>
{{-- Form --}}
<form action="{{ route('wali.login.post') }}" method="POST" class="p-6 sm:p-8 space-y-4">@csrf
<div><h2 class="font-extrabold text-lg text-emerald-950">Cek Perkembangan Santri</h2><p class="text-xs text-slate-500">Contoh: Ahmad Fauzi • 2024001 • 10 Mei 2012</p></div>
<div><label class="text-xs font-bold uppercase tracking-wide text-slate-500" for="nama">Nama Santri (sesuai rapor)</label><input id="nama" name="nama" value="{{ old('nama') }}" required class="input mt-1.5" placeholder="cth: Ahmad Fauzi" autocomplete="name"></div>
<div><label class="text-xs font-bold uppercase tracking-wide text-slate-500" for="nis">NIS — angka saja</label><input id="nis" name="nis" value="{{ old('nis') }}" required inputmode="numeric" pattern="[0-9]+" class="input mt-1.5" placeholder="cth: 2024001"><p class="text-[11px] text-slate-400 mt-1">Lihat di kartu santri / tanya ustadz bila lupa.</p></div>
<div><label class="text-xs font-bold uppercase tracking-wide text-slate-500" for="tgl">Tanggal Lahir Ananda</label><input id="tgl" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required class="input mt-1.5"></div>
@if($errors->any())<div class="text-red-700 bg-red-50 border border-red-200 rounded-xl px-4 py-2.5 text-sm"><b>Maaf, data belum ditemukan.</b><ul class="list-disc ml-5 mt-1">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul><p class="mt-1 text-xs">Cek lagi ejaan nama, NIS & tanggal lahir.</p></div>@endif
<button class="btn-primary attention inline-flex w-full items-center justify-center gap-2 py-3.5 text-sm">Lihat Data Anak Saya <x-icon name="arrow-right" class="h-4 w-4" /></button>
</form>
</div>
</div>
@endsection
