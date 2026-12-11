@extends('layouts.app')
@section('title', 'Surat Izin Keluar')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <a href="{{ route('wali.dashboard') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Dashboard orang tua</a>
        <h1 class="mt-2 flex items-center gap-2 text-2xl font-extrabold text-emerald-950"><x-icon name="file-text" class="h-6 w-6 text-emerald-700" />Surat Izin Keluar Pesantren</h1>
        <p class="mt-1 text-sm text-slate-500">Pengajuan izin untuk <b>{{ $santri->nama }}</b> • NIS {{ $santri->nis }}</p>
    </div>
    <a href="{{ route('wali.surat-izin.create') }}" class="btn inline-flex items-center gap-2 bg-emerald-700 text-white shadow-soft hover:bg-emerald-600"><x-icon name="plus" class="h-4 w-4" />Ajukan Surat Izin</a>
</div>

<section class="mt-5 space-y-3">
    @forelse($suratIzins as $suratIzin)
        <article class="card p-5 md:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <h2 class="font-extrabold text-emerald-950">{{ $suratIzin->tujuan }}</h2>
                    <p class="mt-1 text-xs text-slate-500">Diajukan {{ $suratIzin->created_at->translatedFormat('d F Y, H:i') }}</p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-extrabold {{ $suratIzin->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($suratIzin->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800') }}">
                    {{ match ($suratIzin->status) { 'menunggu' => 'Menunggu persetujuan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'selesai' => 'Sudah kembali', default => ucfirst($suratIzin->status) } }}
                </span>
            </div>
            <dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                <div><dt class="text-xs text-slate-400">Waktu keluar</dt><dd class="font-semibold">{{ $suratIzin->waktu_keluar->translatedFormat('l, d F Y • H:i') }}</dd></div>
                <div><dt class="text-xs text-slate-400">Perkiraan kembali</dt><dd class="font-semibold">{{ $suratIzin->waktu_kembali->translatedFormat('l, d F Y • H:i') }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-slate-400">Alasan</dt><dd class="whitespace-pre-line font-semibold">{{ $suratIzin->alasan }}</dd></div>
            </dl>
            @if($suratIzin->catatan_admin)
                <p class="mt-4 rounded-xl border {{ $suratIzin->status === 'ditolak' ? 'border-red-200 bg-red-50 text-red-800' : 'border-emerald-200 bg-emerald-50 text-emerald-800' }} px-3 py-2.5 text-sm"><b>Catatan pondok:</b> {{ $suratIzin->catatan_admin }}</p>
            @endif
            @if(in_array($suratIzin->status, ['disetujui', 'selesai'], true))
                <a href="{{ route('wali.surat-izin.print', $suratIzin) }}" target="_blank" rel="noopener" class="btn mt-4 inline-flex items-center gap-2 border border-emerald-200 bg-white text-emerald-800 hover:bg-emerald-50"><x-icon name="printer" class="h-4 w-4" />Cetak Surat yang Disetujui</a>
            @endif
        </article>
    @empty
        <div class="card border-dashed p-8 text-center">
            <p class="text-lg font-extrabold text-emerald-950">Belum ada pengajuan surat izin</p>
            <p class="mt-1 text-sm text-slate-500">Buat pengajuan baru untuk mengajukan izin keluar pesantren.</p>
            <a href="{{ route('wali.surat-izin.create') }}" class="btn mt-4 bg-emerald-700 text-white hover:bg-emerald-600">Ajukan Surat Izin</a>
        </div>
    @endforelse
</section>

<div class="mt-4">{{ $suratIzins->links() }}</div>
@endsection
