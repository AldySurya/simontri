@extends('layouts.admin')
@section('title', 'Beranda — Ringkasan Pondok')
@section('content')
<div class="flex items-end justify-between flex-wrap gap-3">
<div><p class="flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-emerald-700"><x-icon name="landmark" class="h-4 w-4" /> {{ \App\Models\Setting::current()->nama_pesantren }}</p>
<h2 class="text-2xl font-extrabold text-emerald-950"><span data-greeting>Assalamu'alaikum</span>, {{ session('admin_nama') }}</h2><p class="text-sm text-slate-500">Semua kondisi pondok hari ini dalam satu layar — tinggal klik angkanya.</p></div>
<a href="{{ route('admin.santri.create') }}" class="btn bg-emerald-700 hover:bg-emerald-600 text-white shadow-soft"><x-icon name="plus" class="mr-1 inline-block h-4 w-4 align-[-0.15em]" />Tambah Santri Baru</a>
</div>
{{-- Kartu statistik ala referensi beranda, tapi modern + Islami + mudah dipahami --}}
<div class="grid grid-cols-2 {{ in_array(session('admin_role'), ['admin', 'super_admin'], true) ? 'lg:grid-cols-5' : 'lg:grid-cols-4' }} gap-3 mt-5">
<a href="{{ route('admin.santri.index') }}" class="card p-5 relative overflow-hidden hover:-translate-y-0.5 transition">
<div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-emerald-600 to-teal-500"></div>
<div class="flex items-start justify-between gap-2"><div><div class="text-xs font-bold uppercase tracking-wider text-slate-400">Santri Aktif</div><div class="text-xs text-slate-400">yang mondok saat ini</div></div><span class="stat-icon bg-emerald-100"><x-icon name="users" class="h-5 w-5" /></span></div>
<div class="text-4xl font-extrabold text-emerald-950 mt-1"><span data-count="{{ $totalSantri }}">0</span></div><div class="text-xs mt-1 text-slate-500">{{ $totalPutra }} putra • {{ $totalPutri }} putri • Klik untuk cari <x-icon name="arrow-right" class="inline-block h-3.5 w-3.5 align-[-0.15em]" /></div>
</a>
<div class="card p-5 relative overflow-hidden">
<div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-400 to-yellow-500"></div>
<div class="flex items-start justify-between gap-2"><div><div class="text-xs font-bold uppercase tracking-wider text-slate-400">Rata-rata Hafalan</div><div class="text-xs text-slate-400">per santri aktif</div></div><span class="stat-icon bg-amber-100"><x-icon name="book-open" class="h-5 w-5" /></span></div>
<div class="text-4xl font-extrabold text-emerald-950 mt-1"><span data-count="{{ $rataJuz }}" data-decimals="1">0</span> <span class="text-base font-bold text-slate-400">Juz</span></div><div class="text-xs mt-1 text-slate-500">Target hafalan terus meningkat.</div>
</div>
<a href="{{ route('admin.kesehatan.index') }}" class="card p-5 relative block overflow-hidden transition hover:-translate-y-0.5 {{ $sakitHariIni>0?'!border-red-200':'' }}">
<div class="absolute inset-x-0 top-0 h-1 {{ $sakitHariIni>0?'bg-gradient-to-r from-red-500 to-orange-400':'bg-gradient-to-r from-emerald-500 to-teal-400' }}"></div>
<div class="flex items-start justify-between gap-2"><div><div class="text-xs font-bold uppercase tracking-wider text-slate-400">Perlu Perhatian</div><div class="text-xs text-slate-400">sakit / dirawat</div></div><span class="stat-icon {{ $sakitHariIni>0?'bg-red-100':'bg-emerald-100' }}"><x-icon name="heart-pulse" class="h-5 w-5" /></span></div>
<div class="text-4xl font-extrabold {{ $sakitHariIni>0?'text-red-600':'text-emerald-700' }} mt-1"><span data-count="{{ $sakitHariIni }}">0</span></div><div class="text-xs mt-1 {{ $sakitHariIni>0?'text-red-600 font-bold':'text-slate-500' }}">{{ $sakitHariIni>0?'Segera jenguk / hubungi ortu':'Semua dalam kondisi sehat' }} <x-icon name="circle-check" class="inline-block h-3.5 w-3.5 align-[-0.15em]" /></div>
</a>
<div class="card p-5 relative overflow-hidden">
<div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-sky-500 to-emerald-500"></div>
<div class="flex items-start justify-between gap-2"><div><div class="text-xs font-bold uppercase tracking-wider text-slate-400">Setoran Bulan Ini</div><div class="text-xs text-slate-400">total tercatat</div></div><span class="stat-icon bg-sky-100"><x-icon name="book-open" class="h-5 w-5" /></span></div>
<div class="text-4xl font-extrabold text-emerald-950 mt-1"><span data-count="{{ $setoranBulanIni }}">0</span></div><div class="text-xs mt-1 text-slate-500"><x-icon name="circle-alert" class="mr-1 inline-block h-3.5 w-3.5 align-[-0.15em]" />{{ $jumlahPelanggaranBulanIni }} pelanggaran • {{ $poinPelanggaranBulanIni }} poin bulan ini</div>
</div>
@if(in_array(session('admin_role'), ['admin', 'super_admin'], true))
<a href="{{ route('admin.surat-izin.index', ['status' => 'menunggu']) }}" class="card p-5 relative overflow-hidden block transition hover:-translate-y-0.5 {{ $jumlahSuratIzinMenunggu > 0 ? '!border-amber-200' : '' }}">
<div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-amber-400 to-orange-500"></div>
<div class="flex items-start justify-between gap-2"><div><div class="text-xs font-bold uppercase tracking-wider text-slate-400">Surat Izin</div><div class="text-xs text-slate-400">menunggu ditinjau</div></div><span class="stat-icon bg-amber-100"><x-icon name="file-text" class="h-5 w-5" /></span></div>
<div class="text-4xl font-extrabold {{ $jumlahSuratIzinMenunggu > 0 ? 'text-amber-600' : 'text-emerald-700' }} mt-1"><span data-count="{{ $jumlahSuratIzinMenunggu }}">0</span></div><div class="text-xs mt-1 text-slate-500">{{ $jumlahSuratIzinMenunggu > 0 ? 'Perlu keputusan admin' : 'Tidak ada antrean' }} • Buka daftar <x-icon name="arrow-right" class="inline-block h-3.5 w-3.5 align-[-0.15em]" /></div>
</a>
@endif
</div>
<div class="grid lg:grid-cols-[1.2fr_.8fr] gap-4 mt-4">
<div class="card p-5">
<div class="flex items-center justify-between"><h3 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="chart" class="h-5 w-5 text-emerald-700" />Grafik Setoran — 6 Bulan Terakhir</h3><span class="text-xs bg-emerald-100 text-emerald-800 font-bold px-2.5 py-1 rounded-full">otomatis</span></div>
<p class="text-xs text-slate-400 mt-1">Semakin tinggi batang, semakin rajin setoran. Barakallah!</p>
<div class="mt-3"><canvas id="chartSetoran" height="120"></canvas></div>
</div>
<div class="space-y-4">
<div class="card p-5">
<h3 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="trophy" class="h-5 w-5 text-amber-500" />5 Hafalan Tertinggi <span class="text-xs font-medium text-slate-400">— target hafalan</span></h3>
<ul class="mt-3 space-y-2">@foreach($topHafalan as $i=>$s)<li class="flex items-center gap-3 bg-slate-50 border border-slate-100 rounded-xl px-3 py-2.5"><span class="w-7 h-7 rounded-full {{ $i==0?'bg-amber-400 text-emerald-950':'bg-emerald-700 text-white' }} grid place-items-center text-xs font-extrabold">{{ $i+1 }}</span><span class="text-sm flex-1 min-w-0"><b class="block truncate">{{ $s->nama }}</b><span class="text-xs text-slate-400">NIS {{ $s->nis }}</span></span><span class="text-sm font-extrabold text-emerald-700 whitespace-nowrap">{{ $s->total_juz }} Juz</span></li>@endforeach</ul>
</div>
<div class="card p-5 {{ $santriSakit->isEmpty()?'!border-emerald-200 !bg-emerald-50/50':'' }}">
<div class="flex items-center justify-between gap-3"><h3 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="heart-pulse" class="h-5 w-5 text-rose-600" />Santri Sakit Terbaru</h3><a href="{{ route('admin.kesehatan.index') }}" class="inline-flex items-center gap-1 text-xs font-bold text-emerald-700 hover:text-emerald-900">Lihat daftar <x-icon name="arrow-right" class="h-3.5 w-3.5" /></a></div>
<ul class="mt-3 space-y-2 text-sm">@forelse($santriSakit as $santri)<li><a href="{{ route('admin.kesehatan.index') }}" class="block rounded-xl border border-red-100 bg-red-50 px-3 py-2.5 hover:border-red-200 hover:bg-red-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500"><b>{{ $santri->nama }}</b> — {{ $santri->kesehatanTerakhir->keluhan }} <span class="text-xs font-bold text-red-600">({{ $santri->kesehatanTerakhir->status }})</span></a></li>@empty<li class="text-emerald-800 text-sm bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2.5 font-medium">Tidak ada santri sakit. Semoga semua selalu sehat.</li>@endforelse</ul>
</div>
</div>
</div>
@push('scripts')
<script>
const ctx = document.getElementById('chartSetoran');
const grad = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
grad.addColorStop(0, '#10b981'); grad.addColorStop(1, '#065f46');
new Chart(ctx, {type:'bar', data:{labels:{!! json_encode(array_column($grafik,'bulan')) !!}, datasets:[{label:'Setoran', data:{!! json_encode(array_column($grafik,'jumlah')) !!}, backgroundColor:grad, hoverBackgroundColor:'#047857', borderRadius:10, maxBarThickness:38}]}, options:{animation:{duration:1200,easing:'easeOutQuart'}, plugins:{legend:{display:false}}, scales:{y:{beginAtZero:true,ticks:{precision:0},grid:{color:'#eef2f7'}},x:{grid:{display:false}}}}});
</script>
@endpush
@endsection
