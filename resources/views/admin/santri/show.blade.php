@extends('layouts.admin')
@section('title', 'Detail Santri')
@section('content')
<div x-data="{ tab: @js(in_array(request()->query('tab'), ['setoran', 'hifzil_kutub', 'tahfidz_quran', 'prestasi', 'pelanggaran', 'kesehatan', 'surat_izin'], true) ? request()->query('tab') : 'setoran') }">
<a href="{{ route('admin.santri.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Cari Santri</a>
<div class="card overflow-hidden mt-2">
<div class="bg-gradient-to-br from-emerald-800 to-teal-700 text-white p-5 md:p-6 flex items-start gap-4 flex-wrap">
<span class="grid h-16 w-16 place-items-center rounded-3xl border border-white/20 bg-white/15"><x-icon name="user-round" class="h-8 w-8" /></span>
<div class="flex-1 min-w-52">
<h2 class="text-xl md:text-2xl font-extrabold leading-tight">{{ $santri->nama }}</h2>
<p class="text-xs text-emerald-200">NIS {{ $santri->nis }} • {{ $santri->kelas ?? '—' }} • {{ $santri->kamar ?? '—' }} • {{ $santri->status }}</p>
<div class="flex gap-2 mt-2 flex-wrap text-xs font-bold">
<span class="inline-flex items-center gap-1.5 rounded-full bg-amber-400 px-3 py-1 text-emerald-950"><x-icon name="book-open" class="h-4 w-4" />{{ $santri->total_juz }} Juz</span>
<span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/15 px-3 py-1"><x-icon name="trophy" class="h-4 w-4" />{{ $santri->prestasis->count() }}</span>
<span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/15 px-3 py-1"><x-icon name="circle-alert" class="h-4 w-4" />{{ $santri->pelanggarans->count() }}</span>
<span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/15 px-3 py-1"><x-icon name="calculator" class="h-4 w-4" />{{ $santri->pelanggarans->sum('poin') }} Poin</span>
<span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/15 px-3 py-1"><x-icon name="heart-pulse" class="h-4 w-4" />{{ $santri->kesehatans->count() }}</span>
@if(in_array(session('admin_role'), ['admin', 'super_admin'], true))<span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/15 px-3 py-1"><x-icon name="file-text" class="h-4 w-4" />{{ $santri->suratIzins->count() }}</span>@endif
</div>
</div>
<div class="flex w-full flex-wrap gap-2 sm:w-auto">
<a href="{{ route('admin.santri.print', $santri) }}" target="_blank" rel="noopener" class="btn inline-flex items-center gap-2 border border-white/30 bg-white text-emerald-900 shadow-sm hover:bg-emerald-50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"><x-icon name="printer" class="h-4 w-4" /><span>Cetak / Simpan PDF</span></a>
</div>
</div>
<div class="grid md:grid-cols-2 gap-4 p-4 md:p-5 border-t border-slate-100">
<section class="rounded-2xl border border-slate-100 bg-slate-50/70 p-4">
<h3 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="user-round" class="h-4 w-4 text-emerald-700" />Identitas Santri</h3>
<dl class="grid grid-cols-2 gap-x-4 gap-y-3 mt-3 text-sm">
<div><dt class="text-xs text-slate-400">Jenis Kelamin</dt><dd class="font-semibold">{{ $santri->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd></div>
<div><dt class="text-xs text-slate-400">Tanggal Lahir</dt><dd class="font-semibold">{{ optional($santri->tanggal_lahir)->format('d/m/Y') ?? '—' }}</dd></div>
<div><dt class="text-xs text-slate-400">Angkatan</dt><dd class="font-semibold">{{ $santri->angkatan ?? '—' }}</dd></div>
<div><dt class="text-xs text-slate-400">Total Hafalan</dt><dd class="font-semibold">{{ $santri->total_juz }} Juz</dd></div>
<div class="col-span-2"><dt class="text-xs text-slate-400">Alamat</dt><dd class="font-semibold whitespace-pre-line">{{ $santri->alamat ?: '—' }}</dd></div>
</dl>
@if($santri->foto)
<img src="{{ \Illuminate\Support\Facades\Storage::url($santri->foto) }}" alt="Foto {{ $santri->nama }}" class="mt-4 h-40 w-40 rounded-2xl object-cover">
@endif
</section>
<section class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
<h3 class="flex items-center gap-2 font-extrabold text-emerald-950"><x-icon name="users" class="h-4 w-4 text-emerald-700" />Data Orang Tua / Wali</h3>
<div class="mt-3 space-y-3 text-sm">
<div class="rounded-xl bg-white p-3"><p class="text-xs font-bold uppercase tracking-wide text-emerald-700">Utama</p><p class="mt-1 font-semibold">{{ $santri->nama_orangtua }}</p><p class="text-slate-500">{{ $santri->no_hp_orangtua }}</p><p class="text-slate-500">Pekerjaan: {{ $santri->pekerjaan_orangtua ?: '—' }}</p></div>
<div class="rounded-xl bg-white p-3"><p class="text-xs font-bold uppercase tracking-wide text-emerald-700">Kedua (opsional)</p><p class="mt-1 font-semibold">{{ $santri->nama_orangtua_kedua ?: '—' }}</p><p class="text-slate-500">{{ $santri->no_hp_orangtua_kedua ?: '—' }}</p><p class="text-slate-500">Pekerjaan: {{ $santri->pekerjaan_orangtua_kedua ?: '—' }}</p></div>
</div>
</section>
</div>
<div class="flex gap-1.5 p-3 bg-slate-50 border-b overflow-x-auto">
<button @click="tab='setoran'" :class="tab==='setoran'?'bg-emerald-700 text-white':'bg-white text-slate-600 hover:bg-slate-100'" class="btn inline-flex items-center gap-2 whitespace-nowrap"><x-icon name="book-open" class="h-4 w-4" />Setoran</button>
<button @click="tab='hifzil_kutub'" :class="tab==='hifzil_kutub'?'bg-emerald-700 text-white':'bg-white text-slate-600 hover:bg-slate-100'" class="btn inline-flex items-center gap-2 whitespace-nowrap"><x-icon name="library" class="h-4 w-4" />Hifzil Kutub</button>
<button @click="tab='tahfidz_quran'" :class="tab==='tahfidz_quran'?'bg-emerald-700 text-white':'bg-white text-slate-600 hover:bg-slate-100'" class="btn inline-flex items-center gap-2 whitespace-nowrap"><x-icon name="book-marked" class="h-4 w-4" />Tahfidz Quran</button>
<button @click="tab='prestasi'" :class="tab==='prestasi'?'bg-emerald-700 text-white':'bg-white text-slate-600 hover:bg-slate-100'" class="btn inline-flex items-center gap-2 whitespace-nowrap"><x-icon name="trophy" class="h-4 w-4" />Prestasi</button>
<button @click="tab='pelanggaran'" :class="tab==='pelanggaran'?'bg-emerald-700 text-white':'bg-white text-slate-600 hover:bg-slate-100'" class="btn inline-flex items-center gap-2 whitespace-nowrap"><x-icon name="circle-alert" class="h-4 w-4" />Pelanggaran</button>
<button @click="tab='kesehatan'" :class="tab==='kesehatan'?'bg-emerald-700 text-white':'bg-white text-slate-600 hover:bg-slate-100'" class="btn inline-flex items-center gap-2 whitespace-nowrap"><x-icon name="heart-pulse" class="h-4 w-4" />Kesehatan</button>
@if(in_array(session('admin_role'), ['admin', 'super_admin'], true))<button @click="tab='surat_izin'" :class="tab==='surat_izin'?'bg-emerald-700 text-white':'bg-white text-slate-600 hover:bg-slate-100'" class="btn inline-flex items-center gap-2 whitespace-nowrap"><x-icon name="file-text" class="h-4 w-4" />Surat Izin</button>@endif
</div>
<div class="p-4 md:p-5">
{{-- SETORAN --}}
<section x-show="tab==='setoran'" x-cloak class="space-y-3">
<div><h3 class="font-extrabold text-emerald-950">Riwayat Setoran</h3><p class="text-sm text-slate-500">Rincian hafalan yang telah disetorkan.</p></div>
@forelse($santri->setorans as $setoran)
<article class="rounded-2xl border border-emerald-100 bg-emerald-50/50 p-4">
<div class="flex flex-wrap items-start justify-between gap-2">
<div><h4 class="font-extrabold text-emerald-950">{{ $setoran->surat }} <span class="text-emerald-700">• Juz {{ $setoran->juz }}</span></h4><p class="mt-1 text-xs text-slate-500">{{ $setoran->tanggal->format('d/m/Y') }}</p></div>
<div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-emerald-800">{{ ucfirst($setoran->status) }}</span>@if(session('admin_can_manage_records'))<a href="{{ route('admin.setoran.edit', $setoran) }}" class="btn !px-3 !py-1.5 border border-emerald-200 bg-white text-emerald-800">Edit</a>@endif</div>
</div>
<dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
<div><dt class="text-xs text-slate-400">Jenis setoran</dt><dd class="font-semibold">{{ ucfirst($setoran->jenis) }}</dd></div>
<div><dt class="text-xs text-slate-400">Rentang ayat</dt><dd class="font-semibold">{{ $setoran->ayat_mulai ?: '—' }} – {{ $setoran->ayat_selesai ?: '—' }}</dd></div>
<div><dt class="text-xs text-slate-400">Penyimak</dt><dd class="font-semibold">{{ $setoran->penyimak ?: '—' }}</dd></div>
<div class="sm:col-span-2 lg:col-span-3"><dt class="text-xs text-slate-400">Catatan</dt><dd class="font-semibold whitespace-pre-line">{{ $setoran->catatan ?: '—' }}</dd></div>
</dl>
</article>
@empty<p class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-400">Belum ada data setoran.</p>@endforelse
</section>

{{-- HIFZIL KUTUB --}}
<section x-show="tab==='hifzil_kutub'" x-cloak class="space-y-3">
<div class="flex flex-wrap items-start justify-between gap-2"><div><h3 class="font-extrabold text-emerald-950">Hifzil Kutub</h3><p class="text-sm text-slate-500">Hafalan kitab — per bab / per baris.</p></div>@if(session('admin_can_manage_records'))<a href="{{ route('admin.santri.notes', $santri) }}" class="btn border border-teal-200 bg-teal-50 text-teal-800 hover:bg-teal-100">Tambah Hifzil Kutub</a>@endif</div>
@php $hifzilKutubs = $santri->hafalans->where('kategori', 'hifzil_kutub'); @endphp
@forelse($hifzilKutubs as $hafalan)
<article class="rounded-2xl border border-teal-200 bg-teal-50/60 p-4">
<div class="flex flex-wrap items-start justify-between gap-2"><div><h4 class="font-extrabold text-emerald-950">{{ $hafalan->nama_kitab }}</h4><p class="mt-1 text-xs text-slate-500">{{ $hafalan->tanggal->format('d/m/Y') }} • {{ $hafalan->jumlah_hafalan_baru }} {{ $hafalan->satuan === 'per_bab' ? 'bab' : 'baris' }} • Penerima: {{ $hafalan->penerima_setoran }}</p></div><div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-teal-800">{{ $hafalan->satuan === 'per_bab' ? 'Per Bab' : 'Per Baris' }}</span>@if(session('admin_can_manage_records'))<a href="{{ route('admin.hafalan.edit', $hafalan) }}" class="btn !px-3 !py-1.5 border border-teal-200 bg-white text-teal-800">Edit</a><form action="{{ route('admin.hafalan.destroy', $hafalan) }}" method="POST" onsubmit="return confirm('Hapus hafalan ini?')">@csrf @method('DELETE')<button class="btn !px-3 !py-1.5 bg-rose-600 text-white">Hapus</button></form>@endif</div></div>
@if($hafalan->keterangan_hafalan_baru)<p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $hafalan->keterangan_hafalan_baru }}</p>@endif
</article>
@empty<p class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-400">Belum ada data Hifzil Kutub.</p>@endforelse
</section>

{{-- TAHFIDZ QURAN --}}
<section x-show="tab==='tahfidz_quran'" x-cloak class="space-y-3">
<div class="flex flex-wrap items-start justify-between gap-2"><div><h3 class="font-extrabold text-emerald-950">Tahfidz Al Quran</h3><p class="text-sm text-slate-500">Hafalan Al-Quran — per bab / per baris.</p></div>@if(session('admin_can_manage_records'))<a href="{{ route('admin.santri.notes', $santri) }}" class="btn border border-indigo-200 bg-indigo-50 text-indigo-800 hover:bg-indigo-100">Tambah Tahfidz</a>@endif</div>
@php $tahfidzQurans = $santri->hafalans->where('kategori', 'tahfidz_quran'); @endphp
@forelse($tahfidzQurans as $hafalan)
<article class="rounded-2xl border border-indigo-200 bg-indigo-50/60 p-4">
<div class="flex flex-wrap items-start justify-between gap-2"><div><h4 class="font-extrabold text-emerald-950">{{ $hafalan->nama_kitab }}</h4><p class="mt-1 text-xs text-slate-500">{{ $hafalan->tanggal->format('d/m/Y') }} • {{ $hafalan->jumlah_hafalan_baru }} {{ $hafalan->satuan === 'per_bab' ? 'bab' : 'baris' }} • Penerima: {{ $hafalan->penerima_setoran }}</p></div><div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-indigo-800">{{ $hafalan->satuan === 'per_bab' ? 'Per Bab' : 'Per Baris' }}</span>@if(session('admin_can_manage_records'))<a href="{{ route('admin.hafalan.edit', $hafalan) }}" class="btn !px-3 !py-1.5 border border-indigo-200 bg-white text-indigo-800">Edit</a><form action="{{ route('admin.hafalan.destroy', $hafalan) }}" method="POST" onsubmit="return confirm('Hapus hafalan ini?')">@csrf @method('DELETE')<button class="btn !px-3 !py-1.5 bg-rose-600 text-white">Hapus</button></form>@endif</div></div>
@if($hafalan->keterangan_hafalan_baru)<p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $hafalan->keterangan_hafalan_baru }}</p>@endif
</article>
@empty<p class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-400">Belum ada data Tahfidz Al Quran.</p>@endforelse
</section>

{{-- PRESTASI --}}
<section x-show="tab==='prestasi'" x-cloak class="space-y-3">
<div><h3 class="font-extrabold text-emerald-950">Riwayat Prestasi</h3><p class="text-sm text-slate-500">Pencapaian dan penghargaan santri.</p></div>
@forelse($santri->prestasis as $prestasi)
<article class="rounded-2xl border border-amber-200 bg-amber-50/60 p-4">
<div class="flex flex-wrap items-start justify-between gap-2"><div><h4 class="font-extrabold text-emerald-950">{{ $prestasi->judul }}</h4><p class="mt-1 text-xs text-slate-500">{{ $prestasi->tanggal->format('d/m/Y') }} • {{ ucfirst(str_replace('_', ' ', $prestasi->kategori)) }}</p></div><div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-white px-3 py-1 text-xs font-bold text-amber-800">{{ $prestasi->tingkat ? ucfirst(str_replace('_', ' ', $prestasi->tingkat)) : 'Tingkat tidak dicantumkan' }} • +{{ $prestasi->poin }} poin</span>@if(session('admin_can_manage_records'))<a href="{{ route('admin.prestasi.edit', $prestasi) }}" class="btn !px-3 !py-1.5 border border-amber-200 bg-white text-amber-800">Edit</a>@endif</div></div>
<p class="mt-3 whitespace-pre-line text-sm text-slate-600">{{ $prestasi->deskripsi ?: 'Tidak ada deskripsi.' }}</p>
</article>
@empty<p class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-400">Belum ada data prestasi.</p>@endforelse
</section>

{{-- PELANGGARAN --}}
<section x-show="tab==='pelanggaran'" x-cloak class="space-y-3">
<div><h3 class="font-extrabold text-emerald-950">Riwayat Pelanggaran</h3><p class="text-sm text-slate-500">Total poin: <b>{{ $santri->pelanggarans->sum('poin') }}</b>. Catatan lama yang belum diklasifikasikan tidak masuk hitungan.</p></div>
@forelse($santri->pelanggarans as $pelanggaran)
<article class="rounded-2xl border border-rose-200 bg-rose-50/60 p-4">
<div class="flex flex-wrap items-start justify-between gap-2"><div><h4 class="font-extrabold text-emerald-950">{{ $pelanggaran->jenis_pelanggaran }}</h4><p class="mt-1 text-xs text-slate-500">{{ $pelanggaran->tanggal->format('d/m/Y') }}</p></div><div class="flex flex-wrap items-center gap-2"><span class="rounded-full px-3 py-1 text-xs font-bold {{ $pelanggaran->tingkat === 'berat' ? 'bg-rose-100 text-rose-800' : ($pelanggaran->tingkat === 'sedang' ? 'bg-amber-100 text-amber-800' : ($pelanggaran->tingkat === 'ringan' ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600')) }}">{{ $pelanggaran->tingkat ? ucfirst($pelanggaran->tingkat).' • -'.$pelanggaran->poin.' poin' : 'Belum diklasifikasikan • -'.$pelanggaran->poin.' poin' }}</span>@if(session('admin_can_manage_records'))<a href="{{ route('admin.pelanggaran.edit', $pelanggaran) }}" class="btn !px-3 !py-1.5 border border-rose-200 bg-white text-rose-800">Edit</a>@endif</div></div>
<dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
<div><dt class="text-xs text-slate-400">Keterangan</dt><dd class="font-semibold whitespace-pre-line">{{ $pelanggaran->keterangan ?: '—' }}</dd></div>
<div><dt class="text-xs text-slate-400">Tindak lanjut</dt><dd class="font-semibold">{{ $pelanggaran->tindak_lanjut ?: '—' }}</dd></div>
<div><dt class="text-xs text-slate-400">Dilaporkan oleh</dt><dd class="font-semibold">{{ $pelanggaran->dilaporkan_oleh ?: '—' }}</dd></div>
</dl>
</article>
@empty<p class="rounded-2xl border border-dashed border-emerald-200 bg-emerald-50 p-6 text-center text-sm text-emerald-700">Alhamdulillah, tidak ada data pelanggaran.</p>@endforelse
</section>

{{-- KESEHATAN --}}
<section x-show="tab==='kesehatan'" x-cloak class="space-y-3">
<div><h3 class="font-extrabold text-emerald-950">Riwayat Kesehatan</h3><p class="text-sm text-slate-500">Catatan keluhan dan penanganan kesehatan santri.</p></div>
@forelse($santri->kesehatans as $kesehatan)
<article class="rounded-2xl border border-sky-200 bg-sky-50/60 p-4">
<div class="flex flex-wrap items-start justify-between gap-2"><div><h4 class="font-extrabold text-emerald-950">{{ $kesehatan->keluhan }}</h4><p class="mt-1 text-xs text-slate-500">{{ $kesehatan->tanggal_lapor->format('d/m/Y') }}</p></div><div class="flex flex-wrap items-center gap-2"><span class="rounded-full bg-white px-3 py-1 text-xs font-bold {{ $kesehatan->status === 'sembuh' ? 'text-emerald-800' : 'text-sky-800' }}">{{ $kesehatan->status === 'sembuh' ? 'Sudah sembuh' : ucfirst(str_replace('_', ' ', $kesehatan->status)) }}</span>@if(session('admin_can_manage_records') && $santri->kesehatanTerakhir?->is($kesehatan) && $kesehatan->status !== 'sembuh')<form action="{{ route('admin.kesehatan.recover', $kesehatan) }}" method="POST">@csrf @method('PATCH')<button class="btn inline-flex items-center gap-1.5 !px-3 !py-1.5 border border-emerald-200 bg-white text-emerald-800"><x-icon name="circle-check" class="h-4 w-4" />Sudah sembuh</button></form>@endif</div></div>
<dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-3">
<div><dt class="text-xs text-slate-400">Diagnosa</dt><dd class="font-semibold">{{ $kesehatan->diagnosa ?: '—' }}</dd></div>
<div><dt class="text-xs text-slate-400">Lokasi</dt><dd class="font-semibold">{{ $kesehatan->lokasi ?: '—' }}</dd></div>
<div><dt class="text-xs text-slate-400">Penanggung jawab</dt><dd class="font-semibold">{{ $kesehatan->penanggung_jawab ?: '—' }}</dd></div>
<div class="sm:col-span-2 lg:col-span-3"><dt class="text-xs text-slate-400">Tindakan / obat</dt><dd class="font-semibold whitespace-pre-line">{{ $kesehatan->tindakan ?: '—' }}</dd></div>
</dl>
</article>
@empty<p class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-400">Belum ada riwayat kesehatan.</p>@endforelse
</section>
@if(in_array(session('admin_role'), ['admin', 'super_admin'], true))
{{-- SURAT IZIN --}}
<section x-show="tab==='surat_izin'" x-cloak class="space-y-3">
<div><h3 class="font-extrabold text-emerald-950">Riwayat Surat Izin</h3><p class="text-sm text-slate-500">Pengajuan izin keluar pesantren dari orang tua / wali santri.</p></div>
@forelse($santri->suratIzins as $suratIzin)
<article class="rounded-2xl border border-amber-200 bg-amber-50/50 p-4">
<div class="flex flex-wrap items-start justify-between gap-2">
<div><h4 class="font-extrabold text-emerald-950">{{ $suratIzin->tujuan }}</h4><p class="mt-1 text-xs text-slate-500">Diajukan {{ $suratIzin->created_at->translatedFormat('d/m/Y H:i') }}</p></div>
<a href="{{ route('admin.surat-izin.show', $suratIzin) }}" class="btn !px-3 !py-1.5 border border-amber-200 bg-white text-amber-900">Lihat Pengajuan</a>
</div>
<dl class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
<div><dt class="text-xs text-slate-400">Pemohon</dt><dd class="font-semibold">{{ $suratIzin->nama_pemohon }} • {{ $suratIzin->no_hp_pemohon }}</dd></div>
<div><dt class="text-xs text-slate-400">Status</dt><dd class="font-semibold">{{ match ($suratIzin->status) { 'menunggu' => 'Menunggu persetujuan', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak', 'selesai' => 'Sudah kembali', default => ucfirst($suratIzin->status) } }}</dd></div>
<div><dt class="text-xs text-slate-400">Waktu keluar</dt><dd class="font-semibold">{{ $suratIzin->waktu_keluar->translatedFormat('d/m/Y H:i') }}</dd></div>
<div><dt class="text-xs text-slate-400">Perkiraan kembali</dt><dd class="font-semibold">{{ $suratIzin->waktu_kembali->translatedFormat('d/m/Y H:i') }}</dd></div>
<div class="sm:col-span-2"><dt class="text-xs text-slate-400">Alasan</dt><dd class="whitespace-pre-line font-semibold">{{ $suratIzin->alasan }}</dd></div>
</dl>
</article>
@empty<p class="rounded-2xl border border-dashed border-slate-200 p-6 text-center text-sm text-slate-400">Belum ada pengajuan surat izin.</p>@endforelse
</section>
@endif
</div>
</div>
</div>
@endsection
