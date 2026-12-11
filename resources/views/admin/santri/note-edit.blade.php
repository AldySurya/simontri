@extends('layouts.admin')
@section('title', 'Edit Catatan '.$jenisLabel)
@section('content')
<div class="space-y-4">
    <a href="{{ route('admin.santri.show', ['santri' => $santri, 'tab' => $jenis]) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Detail Santri</a>

    <section class="card overflow-hidden">
        <div class="bg-gradient-to-br from-emerald-800 to-teal-700 p-5 text-white md:p-6">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-200">Pencatatan Santri</p>
            <h2 class="mt-1 text-xl font-extrabold md:text-2xl">Edit Catatan {{ $jenisLabel }}</h2>
            <p class="mt-1 text-sm text-emerald-100">{{ $santri->nama }} <span class="text-emerald-300">•</span> NIS {{ $santri->nis }}</p>
        </div>

        <div class="p-4 md:p-6">
            <form action="{{ route('admin.'.$jenis.'.update', $catatan) }}" method="POST" class="grid gap-3 rounded-2xl border border-slate-200 bg-slate-50/60 p-4 sm:grid-cols-2 lg:grid-cols-3">
                @csrf
                @method('PUT')

                @switch($jenis)
                    @case('setoran')
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', $catatan->tanggal->format('Y-m-d')) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Juz<input type="number" name="juz" min="1" max="30" value="{{ old('juz', $catatan->juz) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Surat<input name="surat" value="{{ old('surat', $catatan->surat) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Penyimak<input name="penyimak" value="{{ old('penyimak', $catatan->penyimak) }}" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Ayat mulai<input name="ayat_mulai" value="{{ old('ayat_mulai', $catatan->ayat_mulai) }}" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Ayat selesai<input name="ayat_selesai" value="{{ old('ayat_selesai', $catatan->ayat_selesai) }}" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Jenis<select name="jenis" class="input mt-1"><option value="ziyadah" @selected(old('jenis', $catatan->jenis) === 'ziyadah')>Ziyadah</option><option value="murojaah" @selected(old('jenis', $catatan->jenis) === 'murojaah')>Murojaah</option><option value="tasmi" @selected(old('jenis', $catatan->jenis) === 'tasmi')>Tasmi'</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Status<select name="status" class="input mt-1"><option value="lancar" @selected(old('status', $catatan->status) === 'lancar')>Lancar</option><option value="mengulang" @selected(old('status', $catatan->status) === 'mengulang')>Mengulang</option><option value="tidak_lancar" @selected(old('status', $catatan->status) === 'tidak_lancar')>Tidak lancar</option></select></label>
                        <label class="text-xs font-bold text-slate-600 sm:col-span-2 lg:col-span-3">Catatan<input name="catatan" value="{{ old('catatan', $catatan->catatan) }}" class="input mt-1"></label>
                        @break
                    @case('prestasi')
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', $catatan->tanggal->format('Y-m-d')) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Kategori<select name="kategori" class="input mt-1"><option value="tahfidz" @selected(old('kategori', $catatan->kategori) === 'tahfidz')>Tahfidz</option><option value="akademik" @selected(old('kategori', $catatan->kategori) === 'akademik')>Akademik</option><option value="ekstrakurikuler" @selected(old('kategori', $catatan->kategori) === 'ekstrakurikuler')>Ekstrakurikuler</option><option value="lomba" @selected(old('kategori', $catatan->kategori) === 'lomba')>Lomba</option><option value="hadist"@selected(old('kategori', $catatan->kategori) === 'hadist')>Hadist</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Tingkat<select name="tingkat" required class="input mt-1"><option value="">Pilih tingkat prestasi</option>@if($catatan->tingkat && !array_key_exists($catatan->tingkat, $tingkatOptions))<option value="{{ $catatan->tingkat }}" @selected(old('tingkat', $catatan->tingkat) === $catatan->tingkat)>{{ $catatan->tingkat }} (data lama)</option>@endif @foreach($tingkatOptions as $value => $label)<option value="{{ $value }}" @selected(old('tingkat', $catatan->tingkat) === $value)>{{ $label }}</option>@endforeach</select></label>
                        <label class="text-xs font-bold text-slate-600">Poin prestasi<input type="number" name="poin" min="0" step="1" value="{{ old('poin', $catatan->poin ?? 0) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600 sm:col-span-2">Judul<input name="judul" value="{{ old('judul', $catatan->judul) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Deskripsi<input name="deskripsi" value="{{ old('deskripsi', $catatan->deskripsi) }}" class="input mt-1"></label>
                        @break
                    @case('pelanggaran')
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', $catatan->tanggal->format('Y-m-d')) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Jenis pelanggaran<input name="jenis_pelanggaran" value="{{ old('jenis_pelanggaran', $catatan->jenis_pelanggaran) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Tingkat<select name="tingkat" required class="input mt-1"><option value="ringan" @selected(old('tingkat', $catatan->tingkat) === 'ringan')>Ringan</option><option value="sedang" @selected(old('tingkat', $catatan->tingkat) === 'sedang')>Sedang</option><option value="berat" @selected(old('tingkat', $catatan->tingkat) === 'berat')>Berat</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Poin pengurangan<input type="number" name="poin" min="0" step="1" value="{{ old('poin', $catatan->poin ?? 0) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Dilaporkan oleh<input name="dilaporkan_oleh" value="{{ old('dilaporkan_oleh', $catatan->dilaporkan_oleh) }}" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Keterangan<input name="keterangan" value="{{ old('keterangan', $catatan->keterangan) }}" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Tindak lanjut<input name="tindak_lanjut" value="{{ old('tindak_lanjut', $catatan->tindak_lanjut) }}" class="input mt-1"></label>
                        @break
                @endswitch

                <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-3">
                    <button class="btn justify-center bg-emerald-700 text-white hover:bg-emerald-600">Simpan Perubahan</button>
                    <a href="{{ route('admin.santri.show', ['santri' => $santri, 'tab' => $jenis]) }}" class="btn justify-center bg-slate-100 text-slate-700 hover:bg-slate-200">Batal</a>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
