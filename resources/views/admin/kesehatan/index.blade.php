@extends('layouts.admin')
@section('title', 'Santri yang Sedang Sakit')
@section('content')
<div class="space-y-4">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <p class="flex items-center gap-1.5 text-xs font-bold uppercase tracking-widest text-red-600"><x-icon name="heart-pulse" class="h-4 w-4" />Pemantauan kesehatan</p>
            <h2 class="mt-1 text-2xl font-extrabold text-emerald-950">Santri yang Sedang Sakit</h2>
            <p class="text-sm text-slate-500">Daftar kondisi kesehatan terbaru yang masih perlu perhatian.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn inline-flex items-center gap-1.5 border border-slate-200 bg-white text-slate-700 hover:bg-slate-50"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Dashboard</a>
    </div>

    <div class="card p-4 text-sm text-slate-600">
        <span class="font-extrabold text-red-600">{{ $santris->total() }}</span> santri memerlukan perhatian kesehatan.
    </div>

    @forelse($santris as $santri)
        @php($kesehatan = $santri->kesehatanTerakhir)
        <article class="card overflow-hidden">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-100 bg-red-50/70 p-4 md:p-5">
                <div>
                    <h3 class="text-lg font-extrabold text-emerald-950">{{ $santri->nama }}</h3>
                    <p class="mt-1 text-xs text-slate-500">NIS {{ $santri->nis }} • {{ $santri->kelas ?? 'Belum ada kelas' }} • Kamar {{ $santri->kamar ?? '—' }}</p>
                </div>
                <span class="rounded-full bg-red-100 px-3 py-1 text-xs font-bold text-red-700">{{ ucwords(str_replace('_', ' ', $kesehatan->status)) }}</span>
            </div>

            <div class="p-4 md:p-5">
                <dl class="grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-3">
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Tanggal laporan</dt><dd class="mt-1 font-semibold text-slate-700">{{ $kesehatan->tanggal_lapor->format('d M Y') }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Keluhan</dt><dd class="mt-1 font-semibold text-slate-700">{{ $kesehatan->keluhan }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Diagnosa</dt><dd class="mt-1 font-semibold text-slate-700">{{ $kesehatan->diagnosa ?: '—' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Tindakan / obat</dt><dd class="mt-1 whitespace-pre-line font-semibold text-slate-700">{{ $kesehatan->tindakan ?: '—' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Lokasi</dt><dd class="mt-1 font-semibold text-slate-700">{{ $kesehatan->lokasi ?: '—' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Penanggung jawab</dt><dd class="mt-1 font-semibold text-slate-700">{{ $kesehatan->penanggung_jawab ?: '—' }}</dd></div>
                    <div><dt class="text-xs font-bold uppercase tracking-wide text-slate-400">Orang tua / wali</dt><dd class="mt-1 font-semibold text-slate-700">{{ $santri->nama_orangtua ?: '—' }} • {{ $santri->no_hp_orangtua ?: '—' }}</dd></div>
                </dl>

                <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                    <a href="{{ route('admin.santri.show', ['santri' => $santri, 'tab' => 'kesehatan']) }}" class="btn border border-emerald-200 bg-emerald-50 text-emerald-800 hover:bg-emerald-100">Lihat Detail Santri</a>
                    @if(session('admin_can_manage_records'))
                        <form action="{{ route('admin.kesehatan.recover', $kesehatan) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn inline-flex items-center gap-1.5 border border-emerald-200 bg-white text-emerald-800 hover:bg-emerald-50"><x-icon name="circle-check" class="h-4 w-4" />Sudah sembuh</button>
                        </form>
                    @endif
                </div>
            </div>
        </article>
    @empty
        <div class="card border border-emerald-200 bg-emerald-50/60 p-8 text-center">
            <x-icon name="circle-check" class="mx-auto h-10 w-10 text-emerald-600" />
            <h3 class="mt-2 font-extrabold text-emerald-900">Tidak ada santri yang sedang sakit</h3>
            <p class="mt-1 text-sm text-emerald-800">Alhamdulillah, semua kondisi kesehatan terbaru dalam keadaan baik.</p>
        </div>
    @endforelse

    <div>{{ $santris->links() }}</div>
</div>
@endsection
