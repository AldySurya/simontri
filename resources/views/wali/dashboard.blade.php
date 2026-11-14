@extends('layouts.app')
@section('title', 'Data Santri')
@section('content')
<div class="card overflow-hidden !p-0">
<div class="bg-gradient-to-br from-[#022c22] via-emerald-800 to-teal-700 pattern-islamic text-white p-6 md:p-8 relative overflow-hidden">
<div class="absolute -right-14 -top-14 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
<div class="absolute left-6 top-4 font-arab text-xl text-white/15 select-none" aria-hidden="true">بَارَكَ اللهُ فِيكَ</div>
<div class="relative flex items-start justify-between gap-4 flex-wrap">
<div class="flex items-center gap-4">
<span class="w-16 h-16 rounded-3xl bg-amber-400 grid place-items-center text-3xl">👳</span>
<div><p class="text-[11px] font-bold uppercase tracking-[.18em] text-amber-200">NIS {{ $santri->nis }} • {{ $santri->kelas ?? 'Kelas -' }} • {{ $santri->kamar ?? 'Kamar -' }}</p>
<h1 class="text-2xl md:text-3xl font-extrabold leading-tight">{{ $santri->nama }}</h1>
<p class="text-sm text-emerald-100 mt-1">Alhamdulillah 🤲, ananda sudah mencapai <b class="text-amber-300">{{ $santri->total_juz }} Juz</b> 🎉 — semoga istiqomah.</p></div>
</div>
<form action="{{ route('wali.logout') }}" method="POST" class="flex gap-2">@csrf<button type="button" onclick="window.print()" class="no-print text-sm font-bold bg-amber-400 hover:bg-amber-300 text-emerald-950 px-4 py-2 rounded-xl min-h-[2.75rem]">🖨️ Cetak</button><button class="text-sm font-bold bg-white/15 hover:bg-white/25 border border-white/25 px-4 py-2 rounded-xl backdrop-blur min-h-[2.75rem]">Keluar</button></form>
</div>
<div class="relative grid grid-cols-2 md:grid-cols-4 gap-3 mt-6">
<div class="rounded-2xl bg-white text-emerald-950 p-4 text-center"><div class="text-3xl font-extrabold"><span data-count="{{ $santri->total_juz }}">0</span></div><div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Juz Dihafal</div><div class="text-[10px] text-slate-400">total tercapai</div><a href="#riwayat-setoran" class="inline-block mt-1.5 text-[11px] font-bold text-emerald-700 hover:text-emerald-500 underline underline-offset-2">Lihat rincian ↓</a></div>
<div class="rounded-2xl bg-amber-400 text-emerald-950 p-4 text-center"><div class="text-3xl font-extrabold"><span data-count="{{ $santri->prestasis->count() }}">0</span></div><div class="text-[11px] font-bold uppercase tracking-wider">Prestasi 🏆</div><div class="text-[10px]">penghargaan</div><a href="#detail-prestasi" class="inline-block mt-1.5 text-[11px] font-extrabold text-emerald-950 hover:text-emerald-800 underline underline-offset-2">Lihat rincian ↓</a></div>
<div class="rounded-2xl bg-white/15 border border-white/25 p-4 text-center backdrop-blur"><div class="text-3xl font-extrabold"><span data-count="{{ $santri->pelanggarans->count() }}">0</span></div><div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Pelanggaran ⚠️</div><div class="text-[10px] text-emerald-200">{{ $santri->pelanggarans->sum('poin') }} poin terakumulasi</div><a href="#detail-pelanggaran" class="inline-block mt-1.5 text-[11px] font-bold text-amber-300 hover:text-amber-200 underline underline-offset-2">Lihat rincian ↓</a></div>
<div class="rounded-2xl bg-white/15 border border-white/25 p-4 text-center backdrop-blur"><div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Kondisi Santri</div><div class="text-base font-extrabold leading-tight mt-1">{{ !$kesehatanTerakhir || $kesehatanTerakhir->status === 'sembuh' ? 'Sehat ✅' : ucwords(str_replace('_',' ',$kesehatanTerakhir->status)) }}</div></div>
</div>
</div>
</div>

<div class="grid lg:grid-cols-2 gap-4 mt-4">
<div class="card p-5 md:p-6" id="riwayat-setoran" style="scroll-margin-top:5rem">
<h2 class="font-extrabold text-emerald-950">📖 Riwayat Setoran <span class="ml-1 text-xs bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">{{ $santri->setorans->count() }} catatan</span></h2>
@if($santri->setorans->isEmpty())<p class="text-sm text-slate-400 mt-3">Belum ada setoran.</p>@else
<div class="mt-3 space-y-2.5 max-h-[28rem] overflow-auto pr-1 text-sm">
@foreach($santri->setorans as $s)
<div class="border border-slate-100 bg-slate-50/60 rounded-2xl p-3">
<div class="flex items-center gap-2 flex-wrap"><span class="text-xs font-extrabold bg-emerald-700 text-white px-2.5 py-1 rounded-full">Juz {{ $s->juz }}</span><b>{{ $s->surat }}</b><span class="text-slate-400 text-xs">{{ $s->ayat_mulai ?? '-' }}–{{ $s->ayat_selesai ?? '-' }}</span>
<span class="ml-auto text-[11px] font-bold px-2 py-0.5 rounded-full {{ $s->status=='lancar'?'bg-emerald-100 text-emerald-800':'bg-amber-100 text-amber-800' }}">{{ ucfirst(str_replace('_',' ',$s->status)) }}</span></div>
<div class="text-xs text-slate-500 mt-1.5">{{ $s->tanggal->format('d M Y') }} • {{ ucfirst($s->jenis) }} • Penyimak: {{ $s->penyimak ?? '-' }}</div>
@if($s->catatan)<div class="text-xs italic text-slate-600 mt-1">“{{ $s->catatan }}”</div>@endif
</div>
@endforeach
</div>
@endif
</div>
<div class="space-y-4">
<div class="card p-5 md:p-6" id="detail-prestasi" style="scroll-margin-top:5rem">
<h2 class="font-extrabold text-emerald-950">🏆 Rincian Prestasi <span class="ml-1 text-xs bg-amber-100 text-amber-900 px-2 py-0.5 rounded-full">{{ $santri->prestasis->count() }} penghargaan</span></h2>
@if($santri->prestasis->isEmpty())<p class="text-sm text-slate-400 mt-2">Belum ada pencapaian. Semangat! 💪</p>@else
<ul class="mt-3 space-y-2 text-sm">@foreach($santri->prestasis as $p)<li class="rounded-2xl border border-amber-200 bg-amber-50 p-3"><b>{{ $p->judul }}</b> <span class="text-[11px] font-bold bg-white border px-2 py-0.5 rounded-full">{{ ucfirst($p->kategori) }}</span><div class="text-xs text-slate-500 mt-1">{{ $p->tanggal->format('d M Y') }} • {{ $p->tingkat ?? '-' }} — {{ $p->deskripsi }}</div></li>@endforeach</ul>
@endif
</div>
<div class="card p-5 md:p-6" id="detail-pelanggaran" style="scroll-margin-top:5rem">
<h2 class="font-extrabold text-emerald-950">⚠️ Rincian Pelanggaran <span class="ml-1 text-xs bg-red-100 text-red-800 px-2 py-0.5 rounded-full">{{ $santri->pelanggarans->count() }} catatan • {{ $santri->pelanggarans->sum('poin') }} poin</span></h2>
@if($santri->pelanggarans->isEmpty())<p class="text-sm text-emerald-700 bg-emerald-50 border border-emerald-200 rounded-2xl px-3 py-2.5 mt-3">Alhamdulillah, tidak ada pelanggaran 👍</p>@else
<p class="mt-2 text-xs text-slate-500">Catatan lama yang belum diklasifikasikan tidak masuk hitungan poin.</p>
<ul class="mt-3 space-y-2 text-sm">@foreach($santri->pelanggarans as $pl)<li class="rounded-2xl border border-red-200 bg-red-50 p-3"><div class="flex items-center justify-between gap-2 flex-wrap"><b>{{ $pl->jenis_pelanggaran }}</b><span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $pl->tingkat === 'berat' ? 'bg-red-100 text-red-800' : ($pl->tingkat === 'sedang' ? 'bg-amber-100 text-amber-800' : ($pl->tingkat === 'ringan' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600')) }}">{{ $pl->tingkat ? ucfirst($pl->tingkat).' • '.$pl->poin.' poin' : 'Belum diklasifikasikan' }}</span></div><div class="text-xs text-slate-500 mt-1">{{ $pl->tanggal->format('d M Y') }} • {{ $pl->keterangan }} • Tindak lanjut: {{ $pl->tindak_lanjut ?? '-' }}</div></li>@endforeach</ul>
@endif
</div>
<div class="card p-5 md:p-6">
<h2 class="font-extrabold text-emerald-950">💊 Kesehatan</h2>
@if($santri->kesehatans->isEmpty())<p class="text-sm text-slate-400 mt-2">Belum ada riwayat kesehatan.</p>@else
<ul class="mt-3 space-y-2 text-sm">@foreach($santri->kesehatans as $k)<li class="rounded-2xl border border-slate-200 p-3"><div class="flex items-center gap-2 flex-wrap"><b>{{ $k->keluhan }}</b><span class="ml-auto text-[11px] font-bold px-2 py-0.5 rounded-full {{ $k->status=='sembuh' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">{{ $k->status === 'sembuh' ? 'Sudah sembuh' : ucwords(str_replace('_',' ',$k->status)) }}</span></div><div class="text-xs text-slate-500 mt-1">{{ $k->tanggal_lapor->format('d M Y') }} • {{ $k->diagnosa ?? '-' }} • {{ $k->tindakan }} • Lokasi: {{ $k->lokasi ?? '-' }}</div>@if($k->status === 'sembuh')<p class="mt-2 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800">✅ Ananda sudah sembuh dari catatan kesehatan ini.</p>@endif</li>@endforeach</ul>
@endif
</div>
</div>
</div>
@endsection
