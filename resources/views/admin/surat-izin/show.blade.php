@extends('layouts.admin')
@section('title', 'Tinjau Surat Izin')
@section('content')
<div class="mx-auto max-w-4xl">
    <a href="{{ route('admin.surat-izin.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke daftar surat izin</a>
    <div class="card mt-3 overflow-hidden">
        <div class="flex flex-wrap items-start justify-between gap-4 bg-gradient-to-br from-emerald-800 to-teal-700 p-5 text-white md:p-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-emerald-200">Pengajuan #{{ str_pad((string) $suratIzin->id, 5, '0', STR_PAD_LEFT) }}</p>
                <h1 class="mt-1 text-2xl font-extrabold">{{ $suratIzin->santri->nama }}</h1>
                <p class="mt-1 text-sm text-emerald-100">NIS {{ $suratIzin->santri->nis }} • {{ $suratIzin->santri->kelas ?: 'Kelas —' }} • {{ $suratIzin->santri->kamar ?: 'Kamar —' }}</p>
            </div>
            <span class="rounded-full px-3 py-1.5 text-xs font-extrabold {{ $suratIzin->status === 'menunggu' ? 'bg-amber-300 text-amber-950' : ($suratIzin->status === 'ditolak' ? 'bg-red-200 text-red-900' : 'bg-white text-emerald-900') }}">{{ match ($suratIzin->status) { 'menunggu' => 'Menunggu persetujuan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'selesai' => 'Sudah kembali', default => ucfirst($suratIzin->status) } }}</span>
        </div>

        <div class="grid gap-4 p-5 md:grid-cols-2 md:p-6">
            <section class="rounded-2xl border border-slate-100 bg-slate-50 p-4">
                <h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="users" class="h-4 w-4 text-emerald-700" />Orang Tua / Pemohon</h2>
                <dl class="mt-3 space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-400">Nama</dt><dd class="font-semibold">{{ $suratIzin->nama_pemohon }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Nomor HP</dt><dd class="font-semibold">{{ $suratIzin->no_hp_pemohon }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Penjemput</dt><dd class="font-semibold">{{ $suratIzin->nama_penjemput ?: '—' }}{{ $suratIzin->no_hp_penjemput ? ' • '.$suratIzin->no_hp_penjemput : '' }}</dd></div>
                </dl>
            </section>
            <section class="rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4">
                <h2 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="calendar" class="h-4 w-4 text-emerald-700" />Rencana Izin</h2>
                <dl class="mt-3 space-y-3 text-sm">
                    <div><dt class="text-xs text-slate-400">Waktu keluar</dt><dd class="font-semibold">{{ $suratIzin->waktu_keluar->translatedFormat('l, d F Y • H:i') }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Perkiraan kembali</dt><dd class="font-semibold">{{ $suratIzin->waktu_kembali->translatedFormat('l, d F Y • H:i') }}</dd></div>
                    <div><dt class="text-xs text-slate-400">Tujuan</dt><dd class="font-semibold">{{ $suratIzin->tujuan }}</dd></div>
                </dl>
            </section>
            <section class="rounded-2xl border border-slate-100 p-4 md:col-span-2">
                <h2 class="font-extrabold text-emerald-950">Alasan Izin</h2>
                <p class="mt-2 whitespace-pre-line text-sm text-slate-700">{{ $suratIzin->alasan }}</p>
            </section>
            @if($suratIzin->catatan_admin)
                <section class="rounded-2xl border {{ $suratIzin->status === 'ditolak' ? 'border-red-200 bg-red-50' : 'border-amber-200 bg-amber-50' }} p-4 md:col-span-2">
                    <h2 class="font-extrabold {{ $suratIzin->status === 'ditolak' ? 'text-red-900' : 'text-amber-900' }}">Catatan pondok</h2>
                    <p class="mt-2 whitespace-pre-line text-sm">{{ $suratIzin->catatan_admin }}</p>
                </section>
            @endif
        </div>

        <div class="border-t border-slate-100 bg-slate-50 p-5 md:p-6">
            @if($suratIzin->status === 'menunggu')
                <div class="grid gap-4 md:grid-cols-2">
                    <form action="{{ route('admin.surat-izin.approve', $suratIzin) }}" method="POST" class="rounded-2xl border border-emerald-200 bg-white p-4">
                        @csrf
                        <h2 class="font-extrabold text-emerald-950">Setujui pengajuan</h2>
                        <label class="mt-3 block text-sm font-semibold text-slate-700">Catatan untuk orang tua <span class="font-normal text-slate-400">(opsional)</span>
                            <textarea name="catatan_admin" rows="3" maxlength="1000" class="input mt-1" placeholder="Contoh: Silakan menunjukkan surat ini saat keluar.">{{ old('catatan_admin') }}</textarea>
                        </label>
                        <button class="btn mt-3 inline-flex w-full items-center justify-center gap-2 bg-emerald-700 text-white hover:bg-emerald-600"><x-icon name="check" class="h-4 w-4" />Setujui Surat Izin</button>
                    </form>
                    <form action="{{ route('admin.surat-izin.reject', $suratIzin) }}" method="POST" class="rounded-2xl border border-red-200 bg-white p-4">
                        @csrf
                        <h2 class="font-extrabold text-red-900">Tolak pengajuan</h2>
                        <label class="mt-3 block text-sm font-semibold text-slate-700">Alasan penolakan <span class="text-red-600">wajib diisi</span>
                            <textarea name="catatan_admin" rows="3" maxlength="1000" required class="input mt-1" placeholder="Jelaskan alasan penolakan agar orang tua mendapat informasi.">{{ old('catatan_admin') }}</textarea>
                        </label>
                        <button class="btn mt-3 w-full justify-center bg-red-600 text-white hover:bg-red-500">Tolak Pengajuan</button>
                    </form>
                </div>
            @elseif($suratIzin->status === 'disetujui')
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm text-emerald-800">Disetujui oleh {{ $suratIzin->reviewer?->nama ?: 'admin pondok' }} pada {{ $suratIzin->ditinjau_pada?->translatedFormat('d F Y, H:i') ?: '—' }}.</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.surat-izin.print', $suratIzin) }}" target="_blank" rel="noopener" class="btn inline-flex items-center gap-2 border border-emerald-200 bg-white text-emerald-800"><x-icon name="printer" class="h-4 w-4" />Cetak Surat</a>
                        <form action="{{ route('admin.surat-izin.returned', $suratIzin) }}" method="POST">@csrf<button class="btn inline-flex items-center gap-2 bg-emerald-700 text-white hover:bg-emerald-600"><x-icon name="check" class="h-4 w-4" />Tandai Sudah Kembali</button></form>
                    </div>
                </div>
            @elseif($suratIzin->status === 'selesai')
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="text-sm font-semibold text-emerald-800">Santri sudah kembali pada {{ $suratIzin->selesai_pada?->translatedFormat('d F Y, H:i') ?: '—' }}.</p>
                    <a href="{{ route('admin.surat-izin.print', $suratIzin) }}" target="_blank" rel="noopener" class="btn inline-flex items-center gap-2 border border-emerald-200 bg-white text-emerald-800"><x-icon name="printer" class="h-4 w-4" />Cetak Surat</a>
                </div>
            @else
                <p class="text-sm text-slate-500">Pengajuan diproses oleh {{ $suratIzin->reviewer?->nama ?: 'admin pondok' }} pada {{ $suratIzin->ditinjau_pada?->translatedFormat('d F Y, H:i') ?: '—' }}.</p>
            @endif
        </div>
    </div>
</div>
@endsection
