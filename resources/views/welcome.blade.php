@extends('layouts.app')
@section('title', 'Selamat Datang di SIMONTRI')
@section('content')
{{-- HERO ala referensi: kiri teks, kanan visual lengkung Islami --}}
<div class="card overflow-hidden !p-0">
<div class="grid lg:grid-cols-2">
{{-- Kiri: teks ala "Landing Page Creative Design" --}}
<div class="p-6 sm:p-10 flex flex-col justify-center">
<p class="font-arab text-xl text-emerald-700" lang="ar">اَلسَّلَامُ عَلَيْكُمْ وَرَحْمَةُ اللهِ وَبَرَكَاتُهُ</p>
<span class="mt-2 inline-flex w-fit items-center gap-2 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1.5 text-[11px] font-extrabold uppercase tracking-widest text-emerald-800"><x-icon name="landmark" class="h-4 w-4" />{{ $setting->nama_pesantren }}</span>
<h1 class="mt-3 text-4xl sm:text-5xl font-extrabold tracking-tight text-emerald-950 leading-[1.05]">Pantau Santri<br><span class="text-emerald-700">Mudah & Amanah.</span></h1>
<p class="mt-1 text-sm sm:text-base text-slate-500 font-semibold">SIMONTRI — Sistem Monitoring Santri</p>
<p class="mt-3 text-sm sm:text-[15px] text-slate-600 leading-relaxed">Orang tua bisa cek <b>hafalan, prestasi & kesehatan</b> anak kapan saja. Ustadz bisa catat setoran dalam 1 menit. Tanpa aplikasi tambahan, cukup browser HP.</p>
<div class="mt-5 flex flex-col sm:flex-row gap-2.5">
<a href="{{ route('wali.login') }}" class="btn-primary flex-1 px-6 py-3.5 text-sm">Masuk sebagai Orang Tua <x-icon name="arrow-right" class="ml-1 inline-block h-4 w-4 align-[-0.15em]" /></a>
<a href="{{ route('admin.login') }}" class="btn-gold flex-1 px-6 py-3.5 text-sm">Masuk sebagai Ustadz <x-icon name="arrow-right" class="ml-1 inline-block h-4 w-4 align-[-0.15em]" /></a>
</div>
<p class="mt-2.5 text-[11px] text-slate-400 text-center sm:text-left">Orang tua: Nama + NIS + Tanggal Lahir • Ustadz: Nama + PIN 6 digit</p>
<div class="mt-4 flex flex-wrap gap-2 text-[11px] font-bold">
<span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-100 bg-emerald-50 px-3 py-1.5 text-emerald-800"><x-icon name="shield-check" class="h-3.5 w-3.5" />Data khusus anak sendiri</span>
<span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 bg-amber-50 px-3 py-1.5 text-amber-900"><x-icon name="smartphone" class="h-3.5 w-3.5" />Nyaman di HP</span>
<span class="inline-flex items-center gap-1.5 rounded-full border border-sky-200 bg-sky-50 px-3 py-1.5 text-sky-900"><x-icon name="printer" class="h-3.5 w-3.5" />Bisa dicetak</span>
</div>
</div>
{{-- Kanan: visual lengkung Islami pengganti gelombang abu referensi --}}
<div class="relative auth-side pattern-islamic overflow-hidden min-h-[22rem] flex items-center justify-center p-8">
<div class="absolute -left-16 top-0 bottom-0 w-24 bg-slate-100 rounded-r-[100%] hidden lg:block"></div>
<div class="absolute -right-20 -bottom-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
<div class="relative text-center text-white max-w-xs">
<img src="{{ asset('images/logo-pesantren.png') }}" alt="Logo Pondok Pesantren Darus Su'ada Banyuasin" class="mx-auto w-28 h-28 rounded-full bg-white border border-white/25 shadow-soft float-slow">
<p class="mt-3 font-arab text-2xl text-amber-200">طَلَبُ الْعِلْمِ فَرِيضَةٌ</p>
<p class="text-xs text-emerald-100 italic">"Menuntut ilmu itu wajib" — HR. Ibnu Majah</p>
<div class="mt-4 grid grid-cols-2 gap-2 text-left">
<div class="rounded-2xl bg-white p-3 text-emerald-950"><x-icon name="book-open" class="mb-2 h-6 w-6 text-emerald-700" /><div class="text-xs font-extrabold">Juz & Setoran</div><div class="text-[10px] text-slate-500">Riwayat harian</div></div>
<div class="rounded-2xl bg-amber-400 p-3 text-emerald-950"><x-icon name="heart-pulse" class="mb-2 h-6 w-6" /><div class="text-xs font-extrabold">Kesehatan</div><div class="text-[10px]">Pantau kondisi</div></div>
</div>
</div>
</div>
</div>
</div>

{{-- 3 LANGKAH MUDAH — bahasa super sederhana untuk orang tua --}}
<div class="max-w-3xl mx-auto mt-4">
<div class="card p-5 sm:p-6">
<h2 class="font-extrabold text-center text-emerald-950">Cara cek data anak — 3 langkah saja</h2>
<div class="mt-4 grid sm:grid-cols-3 gap-3 text-center">
<div class="rounded-2xl bg-slate-50 border border-slate-200 p-4"><span class="step-num mx-auto">1</span><p class="mt-2 text-sm font-bold text-slate-700">Klik “Masuk sebagai Orang Tua”</p></div>
<div class="rounded-2xl bg-slate-50 border border-slate-200 p-4"><span class="step-num mx-auto">2</span><p class="mt-2 text-sm font-bold text-slate-700">Isi Nama + NIS + Tgl Lahir</p><p class="text-[11px] text-slate-400">Contoh NIS: 2024001</p></div>
<div class="rounded-2xl bg-slate-50 border border-slate-200 p-4"><span class="step-num mx-auto">3</span><p class="mt-2 text-sm font-bold text-slate-700">Lihat hafalan & kesehatan</p></div>
</div>
<details class="mt-3 rounded-2xl bg-emerald-50 border border-emerald-200 text-sm">
<summary class="px-4 py-3.5 font-bold text-emerald-900 cursor-pointer list-none flex items-center justify-between min-h-[3rem]">Belum tahu NIS anak? <x-icon name="chevron-down" class="h-4 w-4 text-emerald-600" /></summary>
<p class="px-4 pb-4 text-sm text-slate-600">Hubungi ustadz / admin pondok via WhatsApp. Data yang tampil hanya milik anak sendiri.</p>
</details>
</div>
</div>
@endsection
