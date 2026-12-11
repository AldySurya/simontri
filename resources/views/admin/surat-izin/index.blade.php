@extends('layouts.admin')
@section('title', 'Surat Izin Santri')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-emerald-700"><x-icon name="file-text" class="h-4 w-4" />Layanan Orang Tua</p>
        <h2 class="mt-1 text-2xl font-extrabold text-emerald-950">Pengajuan Surat Izin</h2>
        <p class="mt-1 text-sm text-slate-500">Tinjau permohonan izin keluar dan perbarui status santri.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm"><b class="text-2xl text-red-700">{{ $jumlahBelumDilihat }}</b><span class="ml-2 font-semibold text-red-900">belum dilihat</span></div>
        <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm"><b class="text-2xl text-amber-700">{{ $jumlahMenunggu }}</b><span class="ml-2 font-semibold text-amber-900">menunggu ditinjau</span></div>
    </div>
</div>

<form method="GET" action="{{ route('admin.surat-izin.index') }}" class="card mt-4 flex flex-wrap items-end gap-3 p-4">
    <label class="min-w-52 flex-1 text-xs font-bold uppercase tracking-wide text-slate-500">Filter status
        <select name="status" class="input mt-1">
            <option value="">Semua pengajuan</option>
            <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
            <option value="disetujui" @selected($status === 'disetujui')>Disetujui</option>
            <option value="ditolak" @selected($status === 'ditolak')>Ditolak</option>
            <option value="selesai" @selected($status === 'selesai')>Sudah kembali</option>
        </select>
    </label>
    <button class="btn bg-emerald-700 text-white hover:bg-emerald-600">Terapkan</button>
    @if($status)<a href="{{ route('admin.surat-izin.index') }}" class="btn border border-slate-200 bg-white text-slate-700">Reset</a>@endif
</form>

<div class="mt-4 space-y-3">
    @forelse($suratIzins as $suratIzin)
        <article class="card p-4 md:p-5">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="font-extrabold text-emerald-950">{{ $suratIzin->santri->nama }}</h3>
                        <span class="rounded-full px-2.5 py-1 text-[11px] font-bold {{ $suratIzin->status === 'menunggu' ? 'bg-amber-100 text-amber-800' : ($suratIzin->status === 'ditolak' ? 'bg-red-100 text-red-800' : 'bg-emerald-100 text-emerald-800') }}">{{ match ($suratIzin->status) { 'menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'selesai' => 'Sudah kembali', default => ucfirst($suratIzin->status) } }}</span>
                        @if($suratIzin->status === 'menunggu' && ! $suratIzin->dilihat_pada)<span class="rounded-full bg-red-100 px-2.5 py-1 text-[11px] font-extrabold text-red-800">Baru • belum dibuka</span>@endif
                    </div>
                    <p class="mt-1 text-xs text-slate-500">NIS {{ $suratIzin->santri->nis }} • {{ $suratIzin->santri->kelas ?: 'Kelas —' }} • Diajukan {{ $suratIzin->created_at->translatedFormat('d M Y, H:i') }}</p>
                </div>
                <a href="{{ route('admin.surat-izin.show', $suratIzin) }}" class="btn inline-flex items-center gap-1.5 border border-emerald-200 bg-white text-emerald-800 hover:bg-emerald-50">Tinjau <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
            <div class="mt-3 grid gap-2 text-sm sm:grid-cols-3">
                <p><span class="text-xs text-slate-400">Tujuan</span><br><b>{{ $suratIzin->tujuan }}</b></p>
                <p><span class="text-xs text-slate-400">Waktu keluar</span><br><b>{{ $suratIzin->waktu_keluar->translatedFormat('d M Y, H:i') }}</b></p>
                <p><span class="text-xs text-slate-400">Perkiraan kembali</span><br><b>{{ $suratIzin->waktu_kembali->translatedFormat('d M Y, H:i') }}</b></p>
            </div>
        </article>
    @empty
        <div class="card border-dashed p-8 text-center">
            <p class="font-extrabold text-emerald-950">Tidak ada pengajuan surat izin</p>
            <p class="mt-1 text-sm text-slate-500">Pengajuan baru dari orang tua akan muncul di sini.</p>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $suratIzins->links() }}</div>
@endsection
