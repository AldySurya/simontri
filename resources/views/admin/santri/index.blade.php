@extends('layouts.admin')
@section('title', 'Cari Santri')
@section('content')
<div class="flex items-end justify-between flex-wrap gap-3">
<div><h2 class="flex items-center gap-2 text-2xl font-extrabold text-emerald-950"><x-icon name="search" class="h-6 w-6 text-emerald-700" />Cari Santri</h2><p class="text-sm text-slate-500">Cari by nama / NIS, klik detail untuk {{ session('admin_can_manage_records') ? 'kelola laporan' : 'melihat laporan' }}.</p></div>
@if(session('admin_can_manage_records'))<a href="{{ route('admin.santri.create') }}" class="btn inline-flex items-center gap-2 bg-emerald-700 text-white shadow-soft hover:bg-emerald-600"><x-icon name="plus" class="h-4 w-4" />Tambah Santri</a>@endif
</div>
<div class="card p-4 mt-4">
<form method="GET" class="flex gap-2 flex-wrap items-end">
<div class="flex-1 min-w-52"><label class="text-xs font-bold uppercase tracking-wide text-slate-400">Kata kunci</label><input name="q" value="{{ $q }}" placeholder="cth: Ahmad / 2024001…" class="input mt-1"></div>
<div class="w-44"><label class="text-xs font-bold uppercase tracking-wide text-slate-400">Kelas</label><select name="kelas" class="input mt-1"><option value="">Semua Kelas</option>@foreach($daftarKelas as $k)<option value="{{ $k }}" @selected($kelas==$k)>{{ $k }}</option>@endforeach</select></div>
<button class="btn bg-slate-900 hover:bg-slate-700 text-white !py-2.5">Cari</button>
@if($q || $kelas)<a href="{{ route('admin.santri.index') }}" class="btn bg-slate-100 hover:bg-slate-200 !py-2.5">Reset</a>@endif
</form>
</div>
<div class="card mt-3 overflow-hidden">
<div class="overflow-x-auto"><table class="w-full text-sm min-w-[760px]">
<thead><tr class="text-left text-[11px] uppercase tracking-wider text-slate-400 border-b border-slate-100"><th class="px-4 py-3">Santri</th><th class="px-4 py-3">Kelas / Kamar</th><th class="px-4 py-3 text-center">Juz</th><th class="px-4 py-3 text-center">Status</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
<tbody class="divide-y divide-slate-50">
@forelse($santris as $s)
<tr class="hover:bg-emerald-50/50 transition">
<td class="px-4 py-3"><div class="flex items-center gap-3"><span class="w-10 h-10 rounded-2xl bg-emerald-100 text-emerald-800 grid place-items-center font-extrabold">{{ strtoupper(substr($s->nama,0,1)) }}</span><span><b class="block leading-tight">{{ $s->nama }}</b><span class="text-xs text-slate-400">NIS {{ $s->nis }} • {{ $s->jenis_kelamin=='L'?'Laki-laki':'Perempuan' }}</span></span></div></td>
<td class="px-4 py-3 text-sm">{{ $s->kelas ?? '—' }}<span class="block text-xs text-slate-400">{{ $s->kamar ?? '—' }}</span></td>
<td class="px-4 py-3 text-center"><span class="inline-block font-extrabold text-emerald-700 bg-emerald-100 rounded-full px-3 py-1 text-xs">{{ $s->total_juz }} Juz</span></td>
<td class="px-4 py-3 text-center"><span class="text-xs font-bold px-2.5 py-1 rounded-full {{ $s->status=='aktif'?'bg-emerald-100 text-emerald-800':'bg-slate-200 text-slate-600' }}">{{ ucfirst($s->status) }}</span></td>
<td class="px-4 py-3 min-w-72"><div class="flex flex-wrap justify-end gap-2">
<a href="{{ route('admin.santri.show',$s) }}" class="btn !px-3 !py-2 border border-emerald-200 bg-emerald-50 text-emerald-800 shadow-sm hover:-translate-y-0.5 hover:bg-emerald-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500"><x-icon name="eye" class="h-4 w-4" /><span>Detail</span></a>
@if(session('admin_can_manage_records'))
<a href="{{ route('admin.santri.notes', $s) }}" class="btn !px-3 !py-2 border border-amber-200 bg-amber-50 text-amber-800 shadow-sm hover:-translate-y-0.5 hover:bg-amber-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber-500"><x-icon name="plus" class="h-4 w-4" /><span>Tambah/Edit Catatan</span></a>
<a href="{{ route('admin.santri.edit',$s) }}" class="btn !px-3 !py-2 border border-slate-200 bg-white text-slate-700 shadow-sm hover:-translate-y-0.5 hover:bg-slate-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-slate-400"><x-icon name="pencil" class="h-4 w-4" /><span>Edit</span></a>
<form action="{{ route('admin.santri.destroy',$s) }}" method="POST" onsubmit="return confirm('Yakin untuk menghapus data santri ini?? Data {{ $s->nama }} (NIS {{ $s->nis }}) beserta semua laporannya akan ikut terhapus.')" class="inline">@csrf @method('DELETE')<button class="btn !px-3 !py-2 border border-rose-200 bg-rose-50 text-rose-700 shadow-sm hover:-translate-y-0.5 hover:bg-rose-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-rose-500"><x-icon name="trash" class="h-4 w-4" /><span>Hapus</span></button></form>
@endif
</div></td>
</tr>
@empty
<tr><td colspan="5" class="px-4 py-10 text-center"><x-icon name="inbox" class="mx-auto h-8 w-8 text-slate-300" /><p class="mt-2 text-sm text-slate-400">Belum ada data. Klik Tambah Santri.</p></td></tr>
@endforelse
</tbody></table></div>
</div>
<div class="mt-4">{{ $santris->links() }}</div>
@endsection
