@extends('layouts.admin')
@section('title', ($santri->exists ? 'Edit' : 'Tambah').' Santri')
@section('content')
<a href="{{ route('admin.santri.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Cari Santri</a>
<h2 class="mt-1 flex items-center gap-2 text-2xl font-extrabold text-emerald-950"><x-icon :name="$santri->exists ? 'pencil' : 'plus'" class="h-5 w-5" />{{ $santri->exists ? 'Edit' : 'Tambah' }} Santri</h2>
<form action="{{ $santri->exists ? route('admin.santri.update',$santri) : route('admin.santri.store') }}" method="POST" enctype="multipart/form-data" class="card p-5 md:p-7 mt-4">@csrf @if($santri->exists)@method('PUT')@endif
<h3 class="font-extrabold text-sm uppercase tracking-wider text-emerald-700">Identitas</h3>
<div class="grid md:grid-cols-2 gap-3 mt-3">
<div><label class="text-xs font-bold text-slate-500">NIS (angka saja) *</label><input name="nis" value="{{ old('nis',$santri->nis) }}" required pattern="[0-9]+" class="input mt-1" placeholder="cth: 2024001"></div>
<div><label class="text-xs font-bold text-slate-500">Nama Lengkap *</label><input name="nama" value="{{ old('nama',$santri->nama) }}" required class="input mt-1" placeholder="cth: Ahmad Fauzi"></div>
<div><label class="text-xs font-bold text-slate-500">Jenis Kelamin</label><select name="jenis_kelamin" class="input mt-1"><option value="L" @selected(old('jenis_kelamin',$santri->jenis_kelamin)=='L')>Laki-laki</option><option value="P" @selected(old('jenis_kelamin',$santri->jenis_kelamin)=='P')>Perempuan</option></select></div>
<div><label class="text-xs font-bold text-slate-500">Tanggal Lahir * <span class="font-normal text-slate-400">(verifikasi login ortu)</span></label><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($santri->tanggal_lahir)->format('Y-m-d')) }}" required class="input mt-1"></div>
</div>
<h3 class="font-extrabold text-sm uppercase tracking-wider text-emerald-700 mt-6">Kelas & Asrama</h3>
<div class="grid md:grid-cols-3 gap-3 mt-3">
<div><label class="text-xs font-bold text-slate-500">Kelas</label><input name="kelas" value="{{ old('kelas',$santri->kelas) }}" class="input mt-1" placeholder="cth: 7A"></div>
<div><label class="text-xs font-bold text-slate-500">Kamar / Asrama</label><input name="kamar" value="{{ old('kamar',$santri->kamar) }}" class="input mt-1" placeholder="cth: Umar Lt 2"></div>
<div><label class="text-xs font-bold text-slate-500">Angkatan</label><input name="angkatan" value="{{ old('angkatan',$santri->angkatan) }}" class="input mt-1" placeholder="cth: 2024"></div>
</div>
<h3 class="font-extrabold text-sm uppercase tracking-wider text-emerald-700 mt-6">Orang Tua / Wali Utama <span class="text-red-500">(wajib)</span></h3>
<div class="grid md:grid-cols-2 gap-3 mt-3">
<div><label class="text-xs font-bold text-slate-500">Nama Orang Tua / Wali *</label><input name="nama_orangtua" value="{{ old('nama_orangtua',$santri->nama_orangtua) }}" required class="input mt-1"></div>
<div><label class="text-xs font-bold text-slate-500">No HP Orang Tua / Wali *</label><input name="no_hp_orangtua" value="{{ old('no_hp_orangtua',$santri->no_hp_orangtua) }}" required class="input mt-1"></div>
<div><label class="text-xs font-bold text-slate-500">Pekerjaan Orang Tua / Wali *</label><input name="pekerjaan_orangtua" value="{{ old('pekerjaan_orangtua',$santri->pekerjaan_orangtua) }}" required class="input mt-1" placeholder="cth: Wiraswasta"></div>
</div>
<h3 class="font-extrabold text-sm uppercase tracking-wider text-emerald-700 mt-6">Orang Tua / Wali Kedua <span class="font-normal normal-case tracking-normal text-slate-400">(opsional)</span></h3>
<div class="grid md:grid-cols-2 gap-3 mt-3">
<div><label class="text-xs font-bold text-slate-500">Nama Orang Tua / Wali Kedua</label><input name="nama_orangtua_kedua" value="{{ old('nama_orangtua_kedua',$santri->nama_orangtua_kedua) }}" class="input mt-1"></div>
<div><label class="text-xs font-bold text-slate-500">No HP Orang Tua / Wali Kedua</label><input name="no_hp_orangtua_kedua" value="{{ old('no_hp_orangtua_kedua',$santri->no_hp_orangtua_kedua) }}" class="input mt-1"></div>
<div><label class="text-xs font-bold text-slate-500">Pekerjaan Orang Tua / Wali Kedua <span class="font-normal text-slate-400">(wajib jika data wali kedua diisi)</span></label><input name="pekerjaan_orangtua_kedua" value="{{ old('pekerjaan_orangtua_kedua',$santri->pekerjaan_orangtua_kedua) }}" class="input mt-1" placeholder="cth: Guru"></div>
</div>
<h3 class="font-extrabold text-sm uppercase tracking-wider text-emerald-700 mt-6">Informasi Lainnya</h3>
<div class="grid md:grid-cols-2 gap-3 mt-3">
<div class="md:col-span-2"><label class="text-xs font-bold text-slate-500">Alamat</label><textarea name="alamat" rows="2" class="input mt-1">{{ old('alamat',$santri->alamat) }}</textarea></div>
<div><label class="text-xs font-bold text-slate-500">Status</label><select name="status" class="input mt-1"><option value="aktif" @selected(old('status',$santri->status)=='aktif')>Aktif</option><option value="alumni" @selected(old('status',$santri->status)=='alumni')>Alumni</option><option value="keluar" @selected(old('status',$santri->status)=='keluar')>Keluar</option></select></div>
<div><label class="text-xs font-bold text-slate-500">Total Juz</label><input type="number" name="total_juz" min="0" max="30" value="{{ old('total_juz',$santri->total_juz ?? 0) }}" class="input mt-1"></div>
<div class="md:col-span-2"><label class="text-xs font-bold text-slate-500">Foto (opsional, max 2MB)</label><input type="file" name="foto" accept="image/*" class="input mt-1"></div>
</div>
<div class="flex gap-2 mt-6"><button class="btn inline-flex items-center gap-2 bg-emerald-700 text-white hover:bg-emerald-600 !px-6 !py-2.5"><x-icon name="save" class="h-4 w-4" />Simpan</button><a href="{{ route('admin.santri.index') }}" class="btn bg-slate-100 hover:bg-slate-200 !px-6 !py-2.5">Batal</a></div>
</form>
@endsection
