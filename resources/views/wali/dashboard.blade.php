@extends('layouts.app')
@section('title', 'Data Santri')
@section('content')
<div class="card overflow-hidden !p-0">
<div class="bg-gradient-to-br from-[#022c22] via-emerald-800 to-teal-700 pattern-islamic text-white p-6 md:p-8 relative overflow-hidden">
<div class="absolute -right-14 -top-14 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
<div class="absolute left-6 top-4 font-arab text-xl text-white/15 select-none" aria-hidden="true">بَارَكَ اللهُ فِيكَ</div>
<div class="relative flex items-start justify-between gap-4 flex-wrap">
<div class="flex items-center gap-4">
<span class="grid h-16 w-16 place-items-center rounded-3xl bg-amber-400"><x-icon name="user-round" class="h-8 w-8 text-emerald-950" /></span>
<div><p class="text-[11px] font-bold uppercase tracking-[.18em] text-amber-200">NIS {{ $santri->nis }} • {{ $santri->kelas ?? 'Kelas -' }} • {{ $santri->kamar ?? 'Kamar -' }}</p>
<h1 class="text-2xl md:text-3xl font-extrabold leading-tight">{{ $santri->nama }}</h1>
<p class="text-xs text-emerald-100 mt-1">Tanggal Lahir: <b class="text-amber-200">{{ $santri->tanggal_lahir?->format('d/m/Y') ?? '—' }}</b> • Format dd/mm/yyyy</p>
<p class="text-sm text-emerald-100 mt-1">Alhamdulillah, ananda sudah mencapai <b class="text-amber-300">{{ $santri->total_juz }} Juz</b> — semoga istiqomah.</p></div>
</div>
<form action="{{ route('wali.logout') }}" method="POST" class="flex gap-2">@csrf<button type="button" onclick="window.print()" class="no-print inline-flex items-center gap-2 text-sm font-bold bg-amber-400 hover:bg-amber-300 text-emerald-950 px-4 py-2 rounded-xl min-h-[2.75rem]"><x-icon name="printer" class="h-4 w-4" />Cetak</button><button class="text-sm font-bold bg-white/15 hover:bg-white/25 border border-white/25 px-4 py-2 rounded-xl backdrop-blur min-h-[2.75rem]">Keluar</button></form>
</div>
<div class="relative grid grid-cols-2 md:grid-cols-4 gap-3 mt-6">
<div class="rounded-2xl bg-white text-emerald-950 p-4 text-center"><div class="text-3xl font-extrabold"><span data-count="{{ $santri->total_juz }}">0</span></div><div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Juz Dihafal</div><div class="text-[10px] text-slate-400">total tercapai</div><a href="#riwayat-setoran" class="mt-1.5 inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 underline underline-offset-2 hover:text-emerald-500">Lihat rincian <x-icon name="chevron-down" class="h-3 w-3" /></a></div>
<div class="rounded-2xl bg-amber-400 text-emerald-950 p-4 text-center"><div class="text-3xl font-extrabold"><span data-count="{{ $santri->prestasis->count() }}">0</span></div><div class="text-[11px] font-bold uppercase tracking-wider">Prestasi</div><div class="text-[10px]">penghargaan</div><a href="#detail-prestasi" class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-extrabold text-emerald-950 hover:text-emerald-800 underline underline-offset-2">Lihat rincian <x-icon name="chevron-down" class="h-3 w-3" /></a></div>
<div class="rounded-2xl bg-white/15 border border-white/25 p-4 text-center backdrop-blur"><div class="text-3xl font-extrabold"><span data-count="{{ $santri->pelanggarans->count() }}">0</span></div><div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Pelanggaran</div><div class="text-[10px] text-emerald-200">{{ $santri->pelanggarans->sum('poin') }} poin terakumulasi</div><a href="#detail-pelanggaran" class="inline-flex items-center gap-1 mt-1.5 text-[11px] font-bold text-amber-300 hover:text-amber-200 underline underline-offset-2">Lihat rincian <x-icon name="chevron-down" class="h-3 w-3" /></a></div>
<div class="rounded-2xl bg-white/15 border border-white/25 p-4 text-center backdrop-blur"><div class="text-[11px] font-bold uppercase tracking-wider text-emerald-100">Kondisi Santri</div><div class="mt-1 flex items-center justify-center gap-1 text-base font-extrabold leading-tight"><x-icon name="circle-check" class="h-4 w-4" />{{ !$kesehatanTerakhir || $kesehatanTerakhir->status === 'sembuh' ? 'Sehat' : ucwords(str_replace('_',' ',$kesehatanTerakhir->status)) }}</div></div>
</div>
</div>
</div>

<div class="mt-4 grid gap-4 lg:grid-cols-[1.4fr_1fr]" id="peringkat-santri">
<section class="card p-5 md:p-6">
<div class="flex flex-wrap items-start justify-between gap-2">
<div><h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="trophy" class="h-5 w-5 text-amber-500" />Peringkat Santri</h2><p class="mt-1 text-xs text-slate-500">Skor bersih 6 bulan terakhir • {{ $rentangPoin }}</p></div>
<span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-800">{{ $jumlahSantriAktif }} santri aktif</span>
</div>
<ol class="mt-4 space-y-2">
@forelse($papanPeringkat as $dataPeringkat)
<li class="flex items-center gap-3 rounded-2xl border border-slate-100 bg-slate-50 p-3">
<span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl {{ $dataPeringkat['peringkat'] === 1 ? 'bg-amber-300 text-amber-950' : ($dataPeringkat['peringkat'] === 2 ? 'bg-slate-300 text-slate-800' : 'bg-orange-200 text-orange-900') }} text-sm font-extrabold">#{{ $dataPeringkat['peringkat'] }}</span>
<div class="min-w-0 flex-1"><p class="truncate font-bold text-emerald-950">{{ $dataPeringkat['santri']->nama }}</p><p class="text-xs text-slate-500">{{ $dataPeringkat['santri']->kelas ?: 'Kelas belum diisi' }}</p></div>
<strong class="whitespace-nowrap text-sm {{ $dataPeringkat['poin'] < 0 ? 'text-rose-700' : 'text-emerald-700' }}">{{ $dataPeringkat['poin'] > 0 ? '+' : '' }}{{ $dataPeringkat['poin'] }} poin</strong>
</li>
@empty
<li class="rounded-2xl border border-dashed border-slate-200 p-4 text-sm text-slate-500">Belum ada santri aktif dalam peringkat.</li>
@endforelse
</ol>
</section>

<section class="card flex flex-col justify-between border-emerald-200 bg-emerald-50/70 p-5 md:p-6">
<div><p class="text-xs font-bold uppercase tracking-wider text-emerald-700">Posisi Ananda</p><h2 class="mt-1 text-lg font-extrabold text-emerald-950">{{ $santri->nama }}</h2></div>
<div class="mt-5 flex items-end justify-between gap-3">
<div><p class="text-sm text-slate-600">Peringkat <strong>#{{ $peringkatAnanda['peringkat'] }}</strong> dari {{ $jumlahSantriAktif }} santri aktif</p><p class="mt-1 text-xs text-slate-500">{{ $rentangPoin }}</p></div>
<strong class="text-2xl font-extrabold {{ $peringkatAnanda['poin'] < 0 ? 'text-rose-700' : 'text-emerald-800' }}">{{ $peringkatAnanda['poin'] > 0 ? '+' : '' }}{{ $peringkatAnanda['poin'] }} <span class="text-sm">poin</span></strong>
</div>
</section>
</div>

<div class="card mt-4 flex flex-wrap items-center justify-between gap-4 border-emerald-200 bg-emerald-50/70 p-5">
<div><h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="file-text" class="h-5 w-5 text-emerald-700" />Perlu izin keluar pondok?</h2><p class="mt-1 text-sm text-slate-600">Ajukan surat izin dan pantau keputusan pondok di satu tempat.</p>
@if($jumlahSuratIzinMenunggu > 0)<p class="mt-2 text-xs font-bold text-amber-700">{{ $jumlahSuratIzinMenunggu }} pengajuan sedang menunggu persetujuan.</p>@endif
</div>
<a href="{{ route('wali.surat-izin.index') }}" class="btn inline-flex items-center gap-2 bg-emerald-700 text-white hover:bg-emerald-600">Kelola Surat Izin <x-icon name="arrow-right" class="h-4 w-4" /></a>
</div>

<div class="grid lg:grid-cols-2 gap-4 mt-4">
<div class="card p-5 md:p-6" id="hifzil-kutub" style="scroll-margin-top:5rem">
<h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="library" class="h-5 w-5 text-teal-700" />Hifzil Kutub <span class="ml-1 text-xs bg-teal-100 text-teal-800 px-2 py-0.5 rounded-full">{{ $santri->hafalans->where('kategori','hifzil_kutub')->count() }} catatan</span></h2>
@php $hifzilKutubs = $santri->hafalans->where('kategori','hifzil_kutub'); @endphp
@if($hifzilKutubs->isEmpty())<p class="text-sm text-slate-400 mt-3">Belum ada hafalan Hifzil Kutub.</p>@else
<div class="mt-3 space-y-2.5 max-h-[28rem] overflow-auto pr-1 text-sm">
@foreach($hifzilKutubs as $h)
<div class="border border-teal-100 bg-teal-50/60 rounded-2xl p-3">
<div class="flex items-center gap-2 flex-wrap"><b>{{ $h->nama_kitab }}</b><span class="ml-auto text-[11px] font-bold px-2 py-0.5 rounded-full bg-teal-100 text-teal-800">{{ $h->satuan === 'per_bab' ? 'Per Bab' : 'Per Baris' }}</span></div>
<div class="text-xs text-slate-500 mt-1.5">{{ $h->tanggal->format('d/m/Y') }} • {{ $h->jumlah_hafalan_baru }} {{ $h->satuan === 'per_bab' ? 'bab' : 'baris' }} • Penerima: {{ $h->penerima_setoran }}</div>
@if($h->keterangan_hafalan_baru)<div class="text-xs italic text-slate-600 mt-1">“{{ $h->keterangan_hafalan_baru }}”</div>@endif
</div>
@endforeach
</div>
@endif
</div>
<div class="card p-5 md:p-6" id="tahfidz-quran" style="scroll-margin-top:5rem">
<h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="book-marked" class="h-5 w-5 text-indigo-700" />Tahfidz Al Quran <span class="ml-1 text-xs bg-indigo-100 text-indigo-800 px-2 py-0.5 rounded-full">{{ $santri->hafalans->where('kategori','tahfidz_quran')->count() }} catatan</span></h2>
@php $tahfidzQurans = $santri->hafalans->where('kategori','tahfidz_quran'); @endphp
@if($tahfidzQurans->isEmpty())<p class="text-sm text-slate-400 mt-3">Belum ada hafalan Tahfidz Quran.</p>@else
<div class="mt-3 space-y-2.5 max-h-[28rem] overflow-auto pr-1 text-sm">
@foreach($tahfidzQurans as $h)
<div class="border border-indigo-100 bg-indigo-50/60 rounded-2xl p-3">
<div class="flex items-center gap-2 flex-wrap"><b>{{ $h->nama_kitab }}</b><span class="ml-auto text-[11px] font-bold px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-800">{{ $h->satuan === 'per_bab' ? 'Per Bab' : 'Per Baris' }}</span></div>
<div class="text-xs text-slate-500 mt-1.5">{{ $h->tanggal->format('d/m/Y') }} • {{ $h->jumlah_hafalan_baru }} {{ $h->satuan === 'per_bab' ? 'bab' : 'baris' }} • Penerima: {{ $h->penerima_setoran }}</div>
@if($h->keterangan_hafalan_baru)<div class="text-xs italic text-slate-600 mt-1">“{{ $h->keterangan_hafalan_baru }}”</div>@endif
</div>
@endforeach
</div>
@endif
</div>
</div>

<div class="grid lg:grid-cols-2 gap-4 mt-4">
<div class="card p-5 md:p-6" id="riwayat-setoran" style="scroll-margin-top:5rem">
<h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="book-open" class="h-5 w-5 text-emerald-700" />Riwayat Setoran <span class="ml-1 text-xs bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full">{{ $santri->setorans->count() }} catatan</span></h2>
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
<h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="trophy" class="h-5 w-5 text-amber-500" />Rincian Prestasi <span class="ml-1 text-xs bg-amber-100 text-amber-900 px-2 py-0.5 rounded-full">{{ $santri->prestasis->count() }} penghargaan</span></h2>
@if($santri->prestasis->isEmpty())<p class="text-sm text-slate-400 mt-2">Belum ada pencapaian.</p>@else
<ul class="mt-3 space-y-2 text-sm">@foreach($santri->prestasis as $p)<li class="rounded-2xl border border-amber-200 bg-amber-50 p-3"><div class="flex flex-wrap items-center justify-between gap-2"><b>{{ $p->judul }}</b><strong class="text-xs text-emerald-700">+{{ $p->poin }} poin</strong></div><span class="text-[11px] font-bold bg-white border px-2 py-0.5 rounded-full">{{ ucfirst($p->kategori) }}</span><div class="text-xs text-slate-500 mt-1">{{ $p->tanggal->format('d M Y') }} • {{ $p->tingkat ? ucfirst(str_replace('_', ' ', $p->tingkat)) : '-' }} — {{ $p->deskripsi }}</div></li>@endforeach</ul>
@endif
</div>
<div class="card p-5 md:p-6" id="detail-pelanggaran" style="scroll-margin-top:5rem">
<h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="circle-alert" class="h-5 w-5 text-rose-600" />Rincian Pelanggaran <span class="ml-1 text-xs bg-red-100 text-red-800 px-2 py-0.5 rounded-full">{{ $santri->pelanggarans->count() }} catatan • {{ $santri->pelanggarans->sum('poin') }} poin</span></h2>
@if($santri->pelanggarans->isEmpty())<p class="mt-3 flex items-center gap-2 rounded-2xl border border-emerald-200 bg-emerald-50 px-3 py-2.5 text-sm text-emerald-700"><x-icon name="circle-check" class="h-4 w-4" />Alhamdulillah, tidak ada pelanggaran.</p>@else
<p class="mt-2 text-xs text-slate-500">Catatan lama yang belum diklasifikasikan tidak masuk hitungan poin.</p>
<ul class="mt-3 space-y-2 text-sm">@foreach($santri->pelanggarans as $pl)<li class="rounded-2xl border border-red-200 bg-red-50 p-3"><div class="flex items-center justify-between gap-2 flex-wrap"><b>{{ $pl->jenis_pelanggaran }}</b><span class="text-[11px] font-bold px-2.5 py-1 rounded-full {{ $pl->tingkat === 'berat' ? 'bg-red-100 text-red-800' : ($pl->tingkat === 'sedang' ? 'bg-amber-100 text-amber-800' : ($pl->tingkat === 'ringan' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600')) }}">{{ $pl->tingkat ? ucfirst($pl->tingkat).' • -'.$pl->poin.' poin' : 'Belum diklasifikasikan • -'.$pl->poin.' poin' }}</span></div><div class="text-xs text-slate-500 mt-1">{{ $pl->tanggal->format('d M Y') }} • {{ $pl->keterangan }} • Tindak lanjut: {{ $pl->tindak_lanjut ?? '-' }}</div></li>@endforeach</ul>
@endif
</div>
<div class="card p-5 md:p-6">
<h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="heart-pulse" class="h-5 w-5 text-rose-600" />Kesehatan</h2>
@if($santri->kesehatans->isEmpty())<p class="text-sm text-slate-400 mt-2">Belum ada riwayat kesehatan.</p>@else
<ul class="mt-3 space-y-2 text-sm">@foreach($santri->kesehatans as $k)<li class="rounded-2xl border border-slate-200 p-3"><div class="flex items-center gap-2 flex-wrap"><b>{{ $k->keluhan }}</b><span class="ml-auto text-[11px] font-bold px-2 py-0.5 rounded-full {{ $k->status=='sembuh' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-700' }}">{{ $k->status === 'sembuh' ? 'Sudah sembuh' : ucwords(str_replace('_',' ',$k->status)) }}</span></div><div class="text-xs text-slate-500 mt-1">{{ $k->tanggal_lapor->format('d M Y') }} • {{ $k->diagnosa ?? '-' }} • {{ $k->tindakan }} • Lokasi: {{ $k->lokasi ?? '-' }}</div>@if($k->status === 'sembuh')<p class="mt-2 flex items-center gap-2 rounded-xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-800"><x-icon name="circle-check" class="h-4 w-4" />Ananda sudah sembuh dari catatan kesehatan ini.</p>@endif</li>@endforeach</ul>
@endif
</div>
</div>
</div>
@endsection
