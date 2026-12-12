@extends('layouts.admin')
@section('title', 'Edit Hafalan '.($hafalan->kategori === 'hifzil_kutub' ? 'Hifzil Kutub' : 'Tahfidz Quran'))
@section('content')
<div class="space-y-4">
    <a href="{{ route('admin.santri.show', ['santri' => $santri, 'tab' => $hafalan->kategori]) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Detail Santri</a>

    <section class="card overflow-hidden">
        <div class="bg-gradient-to-br from-emerald-800 to-teal-700 p-5 text-white md:p-6">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-200">Hafalan Santri</p>
            <h2 class="mt-1 text-xl font-extrabold md:text-2xl">Edit Hafalan {{ $hafalan->kategori === 'hifzil_kutub' ? 'Hifzil Kutub' : 'Tahfidz Quran' }}</h2>
            <p class="mt-1 text-sm text-emerald-100">{{ $santri->nama }} <span class="text-emerald-300">•</span> NIS {{ $santri->nis }}</p>
        </div>

        <div class="p-4 md:p-6">
            <form action="{{ route('admin.hafalan.update', $hafalan) }}" method="POST" class="grid gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 p-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                @method('PUT')

                <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', $hafalan->tanggal->format('Y-m-d')) }}" required class="input mt-1"></label>
                <label class="text-xs font-bold text-slate-600">Nama kitab<input name="nama_kitab" value="{{ old('nama_kitab', $hafalan->nama_kitab) }}" required class="input mt-1"></label>
                <label class="text-xs font-bold text-slate-600">Jumlah hafalan baru<input type="number" name="jumlah_hafalan_baru" min="1" value="{{ old('jumlah_hafalan_baru', $hafalan->jumlah_hafalan_baru) }}" required class="input mt-1"></label>
                <label class="text-xs font-bold text-slate-600">Satuan<select name="satuan" required class="input mt-1"><option value="per_bab" @selected(old('satuan', $hafalan->satuan) === 'per_bab')>Per Bab</option><option value="per_baris" @selected(old('satuan', $hafalan->satuan) === 'per_baris')>Per Baris</option></select></label>
                <label class="text-xs font-bold text-slate-600">Penerima setoran<input name="penerima_setoran" value="{{ old('penerima_setoran', $hafalan->penerima_setoran) }}" required class="input mt-1"></label>
                <label class="text-xs font-bold text-slate-600">Kategori<select name="kategori" required class="input mt-1"><option value="hifzil_kutub" @selected(old('kategori', $hafalan->kategori) === 'hifzil_kutub')>Hifzil Kutub</option><option value="tahfidz_quran" @selected(old('kategori', $hafalan->kategori) === 'tahfidz_quran')>Tahfidz Quran</option></select></label>
                <label class="text-xs font-bold text-slate-600 sm:col-span-2 lg:col-span-3">Keterangan hafalan baru<textarea name="keterangan_hafalan_baru" class="input mt-1">{{ old('keterangan_hafalan_baru', $hafalan->keterangan_hafalan_baru) }}</textarea></label>

                <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-3">
                    <button class="btn justify-center bg-emerald-700 text-white hover:bg-emerald-600">Simpan Perubahan</button>
                    <a href="{{ route('admin.santri.show', ['santri' => $santri, 'tab' => $hafalan->kategori]) }}" class="btn justify-center bg-slate-100 text-slate-700 hover:bg-slate-200">Batal</a>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
