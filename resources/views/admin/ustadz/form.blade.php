@extends('layouts.admin')
@section('title', ($admin->exists ? 'Edit' : 'Tambah').' Akun')
@section('content')
<a href="{{ route('admin.ustadz.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali</a>
<h2 class="mt-1 flex items-center gap-2 text-2xl font-extrabold text-emerald-950"><x-icon :name="$admin->exists ? 'pencil' : 'plus'" class="h-5 w-5" />{{ $admin->exists ? 'Edit' : 'Tambah' }} Akun Admin / Ustadz</h2>
<form action="{{ $admin->exists ? route('admin.ustadz.update',$admin) : route('admin.ustadz.store') }}" method="POST" class="card p-5 md:p-7 mt-4 space-y-4 max-w-lg" x-data="{ role: @js(old('role', $admin->role ?? 'ustadz')) }">@csrf @if($admin->exists)@method('PUT')@endif
<div><label class="text-xs font-bold text-slate-500">NAMA *</label><input name="nama" value="{{ old('nama',$admin->nama) }}" required class="input mt-1"></div>
<div><label class="text-xs font-bold text-slate-500">ROLE</label><select name="role" x-model="role" class="input mt-1"><option value="ustadz" @selected(old('role',$admin->role)=='ustadz')>Ustadz</option><option value="admin" @selected(old('role',$admin->role)=='admin')>Admin</option></select></div>
<div x-show="role === 'ustadz'" x-cloak class="rounded-2xl bg-amber-50 border border-amber-200 p-4">
<label class="text-sm font-semibold flex items-start gap-2"><input type="checkbox" name="can_manage_records" value="1" @checked(old('can_manage_records', $admin->can_manage_records ?? false)) class="mt-1 w-4 h-4 accent-emerald-700"><span>Izinkan ustadz menambah, mengedit, dan menghapus data santri serta catatan</span></label>
<p class="mt-2 ml-6 text-xs text-slate-500">Jika tidak dicentang, akun hanya bisa melihat data. Admin selalu memiliki akses kelola data, tetapi tidak dapat mengelola akun lain.</p>
</div>
<div x-show="role === 'admin'" x-cloak class="rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-xs text-slate-600">Admin dapat mengelola data santri dan catatan. Pengelolaan akun Admin/Ustadz hanya dapat dilakukan Super Admin.</div>
<div class="rounded-2xl bg-slate-50 border border-slate-200 p-4"><label class="text-xs font-bold text-slate-500">PIN 6 DIGIT {{ $admin->exists ? '(kosongkan jika tidak ganti)' : '*' }}</label><input name="pin" type="password" inputmode="numeric" minlength="6" maxlength="6" {{ $admin->exists ? '' : 'required' }} class="input mt-1 tracking-[.4em] text-center font-extrabold" placeholder="••••••">
<input name="pin_confirmation" type="password" inputmode="numeric" class="input mt-2 tracking-[.4em] text-center" placeholder="Ulangi PIN"></div>
<label class="text-sm font-semibold flex items-center gap-2 bg-emerald-50 border border-emerald-200 rounded-xl px-3 py-2.5"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $admin->is_active ?? true)) class="w-4 h-4 accent-emerald-700"> Akun aktif (bisa login)</label>
<div class="flex gap-2"><button class="btn inline-flex items-center gap-2 bg-emerald-700 text-white hover:bg-emerald-600 !px-6"><x-icon name="save" class="h-4 w-4" />Simpan</button><a href="{{ route('admin.ustadz.index') }}" class="btn bg-slate-100 hover:bg-slate-200 !px-6">Batal</a></div>
</form>
@if($admin->exists)
<form action="{{ route('admin.ustadz.destroy',$admin) }}" method="POST" class="mt-3 max-w-lg" onsubmit="return confirm('Hapus akun ini?')">@csrf @method('DELETE')<button class="text-red-600 text-sm font-semibold hover:underline">Hapus akun ini</button></form>
@endif
@endsection
