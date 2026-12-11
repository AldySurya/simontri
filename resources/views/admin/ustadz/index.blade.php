@extends('layouts.admin')
@section('title', 'Kelola Akun')
@section('content')
<div class="flex items-end justify-between flex-wrap gap-3">
<div><h2 class="flex items-center gap-2 text-2xl font-extrabold text-emerald-950"><x-icon name="graduation-cap" class="h-6 w-6 text-emerald-700" />Kelola Akun Admin / Ustadz</h2><p class="text-sm text-slate-500">Super Admin mengelola akun dan izin akses pondok.</p></div>
<a href="{{ route('admin.ustadz.create') }}" class="btn inline-flex items-center gap-2 bg-emerald-700 text-white shadow-soft hover:bg-emerald-600"><x-icon name="plus" class="h-4 w-4" />Tambah Akun</a>
</div>
<div class="card mt-4 overflow-hidden"><div class="overflow-x-auto"><table class="w-full text-sm min-w-[560px]">
<thead><tr class="text-left text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100"><th class="px-4 py-3">Nama</th><th class="px-4 py-3 text-center">Role</th><th class="px-4 py-3 text-center">Akses Data</th><th class="px-4 py-3 text-center">Aktif</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
<tbody class="divide-y divide-slate-50">@foreach($ustadz as $u)<tr class="hover:bg-emerald-50/50"><td class="px-4 py-3"><div class="flex items-center gap-3"><span class="grid h-10 w-10 place-items-center rounded-2xl bg-amber-100 text-amber-800"><x-icon name="user-round" class="h-5 w-5" /></span><b>{{ $u->nama }}</b></div></td><td class="px-4 py-3 text-center"><span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $u->isSuperAdmin() ? 'bg-amber-500 text-emerald-950' : ($u->role=='admin'?'bg-emerald-700 text-white':'bg-slate-100 text-slate-600') }}">{{ $u->isSuperAdmin() ? 'Super Admin' : ucfirst($u->role) }}</span></td><td class="px-4 py-3 text-center"><span class="text-xs font-bold {{ $u->canManageRecords() ? 'text-emerald-700' : 'text-slate-400' }}">{{ $u->canManageRecords() ? 'Kelola' : 'Lihat saja' }}</span></td><td class="px-4 py-3 text-center"><x-icon :name="$u->is_active ? 'circle-check' : 'circle-x'" class="mx-auto h-4 w-4 {{ $u->is_active ? 'text-emerald-600' : 'text-slate-400' }}" /></td><td class="px-4 py-3 text-right">@if($u->isSuperAdmin())<span class="text-xs text-slate-400">Akun utama terlindungi</span>@else<a href="{{ route('admin.ustadz.edit',$u) }}" class="btn bg-slate-900 text-white hover:bg-slate-700">Edit / Reset PIN</a>@endif</td></tr>@endforeach</tbody>
</table></div></div>
<div class="mt-4">{{ $ustadz->links() }}</div>
@endsection
