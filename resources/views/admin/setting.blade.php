@extends('layouts.admin')
@section('title', 'Pengaturan')
@section('content')
<h2 class="flex items-center gap-2 text-2xl font-extrabold text-emerald-950"><x-icon name="settings" class="h-6 w-6 text-emerald-700" />Pengaturan Pesantren</h2>
<p class="text-sm text-slate-500">Ganti nama pesantren di sini, langsung tampil di semua halaman tanpa edit kode.</p>
<form action="{{ route('admin.setting.update') }}" method="POST" class="card p-5 md:p-7 mt-4 space-y-4 max-w-lg">@csrf @method('PUT')
<div><label class="text-xs font-bold text-slate-500">NAMA PESANTREN *</label><input name="nama_pesantren" value="{{ old('nama_pesantren',$setting->nama_pesantren) }}" required class="input mt-1"></div>
<div><label class="text-xs font-bold text-slate-500">ALAMAT</label><textarea name="alamat" rows="2" class="input mt-1">{{ old('alamat',$setting->alamat) }}</textarea></div>
<div class="grid grid-cols-2 gap-3"><div><label class="text-xs font-bold text-slate-500">TELEPON</label><input name="telepon" value="{{ old('telepon',$setting->telepon) }}" class="input mt-1"></div>
<div><label class="text-xs font-bold text-slate-500">TAHUN AJARAN</label><input name="tahun_ajaran" value="{{ old('tahun_ajaran',$setting->tahun_ajaran) }}" class="input mt-1" placeholder="2025/2026"></div></div>
<button class="btn inline-flex items-center gap-2 bg-emerald-700 text-white hover:bg-emerald-600 !px-6 !py-2.5"><x-icon name="save" class="h-4 w-4" />Simpan Pengaturan</button>
</form>
@endsection
