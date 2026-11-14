@extends('layouts.admin')
@section('title', 'Kelola Akun')
@section('content')
<div class="flex items-end justify-between flex-wrap gap-3">
<div><h2 class="text-2xl font-extrabold text-emerald-950">🧑‍🏫 Kelola Akun Admin / Ustadz</h2><p class="text-sm text-slate-500">Super Admin mengelola akun dan izin akses pondok.</p></div>
<a href="{{ route('admin.ustadz.create') }}" class="btn bg-emerald-700 hover:bg-emerald-600 text-white shadow-soft">➕ Tambah Akun</a>
</div>
<div class="card mt-4 overflow-hidden"><div class="overflow-x-auto"><table class="w-full text-sm min-w-[560px]">
<thead><tr class="text-left text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100"><th class="px-4 py-3">Nama</th><th class="px-4 py-3 text-center">Role</th><th class="px-4 py-3 text-center">Akses Data</th><th class="px-4 py-3 text-center">Aktif</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
<tbody class="divide-y divide-slate-50">@foreach($ustadz as $u)<tr class="hover:bg-emerald-50/50"><td class="px-4 py-3"><div class="flex items-center gap-3"><span class="w-10 h-10 rounded-2xl bg-amber-100 text-amber-800 grid place-items-center font-extrabold">{{ strtoupper(substr($u->nama,0,1)) }}</span><b>{{ $u->nama }}</b></div></td><td class="px-4 py-3 text-center"><span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $u->isSuperAdmin() ? 'bg-amber-500 text-emerald-950' : ($u->role=='admin'?'bg-emerald-700 text-white':'bg-slate-100 text-slate-600') }}">{{ $u->isSuperAdmin() ? 'Super Admin' : ucfirst($u->role) }}</span></td><td class="px-4 py-3 text-center"><span class="text-xs font-bold {{ $u->canManageRecords() ? 'text-emerald-700' : 'text-slate-400' }}">{{ $u->canManageRecords() ? 'Kelola' : 'Lihat saja' }}</span></td><td class="px-4 py-3 text-center">{{ $u->is_active ? '✅' : '⛔' }}</td><td class="px-4 py-3 text-right">@if($u->isSuperAdmin())<span class="text-xs text-slate-400">Akun utama terlindungi</span>@else<a href="{{ route('admin.ustadz.edit',$u) }}" class="btn bg-slate-900 text-white hover:bg-slate-700">Edit / Reset PIN</a>@endif</td></tr>@endforeach</tbody>
</table></div></div>
<div class="mt-4">{{ $ustadz->links() }}</div>
@endsection
