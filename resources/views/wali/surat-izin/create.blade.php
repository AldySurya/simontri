@extends('layouts.app')
@section('title', 'Ajukan Surat Izin')
@section('content')
<div class="mx-auto max-w-3xl">
    <a href="{{ route('wali.surat-izin.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Surat Izin</a>
    <div class="card mt-3 p-5 md:p-7">
        <div class="mb-5">
            <h1 class="text-2xl font-extrabold text-emerald-950">Ajukan Surat Izin Keluar</h1>
            <p class="mt-1 text-sm text-slate-500">Pengajuan untuk <b>{{ $santri->nama }}</b> • NIS {{ $santri->nis }}. Pondok akan meninjau pengajuan sebelum surat dapat dicetak.</p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc space-y-1 pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form action="{{ route('wali.surat-izin.store') }}" method="POST" class="space-y-4">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="block text-sm font-bold text-slate-700">Nama orang tua / pemohon
                    <input name="nama_pemohon" value="{{ old('nama_pemohon', $santri->nama_orangtua) }}" required maxlength="100" class="input mt-1" autocomplete="name">
                </label>
                <label class="block text-sm font-bold text-slate-700">Nomor HP pemohon
                    <input name="no_hp_pemohon" value="{{ old('no_hp_pemohon', $santri->no_hp_orangtua) }}" required maxlength="20" class="input mt-1" inputmode="tel" autocomplete="tel">
                </label>
                <label class="block text-sm font-bold text-slate-700">Waktu keluar
                    <input type="datetime-local" name="waktu_keluar" value="{{ old('waktu_keluar') }}" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" required class="input mt-1">
                </label>
                <label class="block text-sm font-bold text-slate-700">Perkiraan kembali
                    <input type="datetime-local" name="waktu_kembali" value="{{ old('waktu_kembali') }}" min="{{ now()->addMinute()->format('Y-m-d\TH:i') }}" required class="input mt-1">
                </label>
                <label class="block text-sm font-bold text-slate-700 sm:col-span-2">Tujuan
                    <input name="tujuan" value="{{ old('tujuan') }}" required maxlength="150" class="input mt-1" placeholder="Contoh: Rumah orang tua, acara keluarga">
                </label>
                <label class="block text-sm font-bold text-slate-700 sm:col-span-2">Alasan izin
                    <select name="alasan" required class="input mt-1">
                        <option value="">Pilih alasan</option>
                        <option value="Pulang ke rumah orang tua" @selected(old('alasan') === 'Pulang ke rumah orang tua')>Pulang ke rumah orang tua</option>
                        <option value="Acara keluarga / pernikahan" @selected(old('alasan') === 'Acara keluarga / pernikahan')>Acara keluarga / pernikahan</option>
                        <option value="Kunjungan kerabat / sanak saudara" @selected(old('alasan') === 'Kunjungan kerabat / sanak saudara')>Kunjungan kerabat / sanak saudara</option>
                        <option value="Kegiatan pendidikan / sekolah" @selected(old('alasan') === 'Kegiatan pendidikan / sekolah')>Kegiatan pendidikan / sekolah</option>
                        <option value="Lainnya" @selected(old('alasan') === 'Lainnya')>Lainnya</option>
                    </select> 
                </label>
                <label class="block text-sm font-bold text-slate-700">Nama penjemput <span class="font-medium text-slate-400">(opsional)</span>
                    <input name="nama_penjemput" value="{{ old('nama_penjemput') }}" maxlength="100" class="input mt-1" autocomplete="off">
                </label>
                <label class="block text-sm font-bold text-slate-700">Nomor HP penjemput <span class="font-medium text-slate-400">(opsional)</span>
                    <input name="no_hp_penjemput" value="{{ old('no_hp_penjemput') }}" maxlength="20" class="input mt-1" inputmode="tel" autocomplete="off">
                </label>
            </div>
            <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">
                <a href="{{ route('wali.surat-izin.index') }}" class="btn border border-slate-200 bg-white text-slate-700">Batal</a>
                <button class="btn bg-emerald-700 text-white hover:bg-emerald-600">Kirim Pengajuan</button>
            </div>
        </form>
    </div>
</div>
@endsection
