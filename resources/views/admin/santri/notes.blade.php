@extends('layouts.admin')
@section('title', 'Tambah/Edit Catatan Santri')
@section('content')
<div x-data="{ jenis: 'setoran' }" class="space-y-4">
    <a href="{{ route('admin.santri.show', $santri) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-slate-500 hover:text-emerald-700"><x-icon name="arrow-left" class="h-4 w-4" />Kembali ke Detail Santri</a>

    <section class="card overflow-hidden">
        <div class="bg-gradient-to-br from-emerald-800 to-teal-700 p-5 text-white md:p-6">
            <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-200">Pencatatan Santri</p>
            <h2 class="mt-1 text-xl font-extrabold md:text-2xl">Tambah/Edit Catatan</h2>
            <p class="mt-1 text-sm text-emerald-100">{{ $santri->nama }} <span class="text-emerald-300">•</span> NIS {{ $santri->nis }}</p>
        </div>

        <div class="p-4 md:p-6">
            <div class="flex flex-wrap gap-2 rounded-2xl bg-slate-100 p-2" role="tablist" aria-label="Jenis catatan">
                <button type="button" @click="jenis='setoran'" :aria-selected="jenis==='setoran'" :class="jenis==='setoran' ? 'bg-emerald-700 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-emerald-50'" class="btn inline-flex items-center gap-2 whitespace-nowrap" role="tab"><x-icon name="book-open" class="h-4 w-4" />Setoran</button>
                <button type="button" @click="jenis='hifzil_kutub'" :aria-selected="jenis==='hifzil_kutub'" :class="jenis==='hifzil_kutub' ? 'bg-teal-700 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-teal-50'" class="btn inline-flex items-center gap-2 whitespace-nowrap" role="tab"><x-icon name="library" class="h-4 w-4" />Hifzil Kutub</button>
                <button type="button" @click="jenis='tahfidz_quran'" :aria-selected="jenis==='tahfidz_quran'" :class="jenis==='tahfidz_quran' ? 'bg-indigo-700 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-indigo-50'" class="btn inline-flex items-center gap-2 whitespace-nowrap" role="tab"><x-icon name="book-marked" class="h-4 w-4" />Tahfidz Quran</button>
                <button type="button" @click="jenis='prestasi'" :aria-selected="jenis==='prestasi'" :class="jenis==='prestasi' ? 'bg-amber-500 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-amber-50'" class="btn inline-flex items-center gap-2 whitespace-nowrap" role="tab"><x-icon name="trophy" class="h-4 w-4" />Prestasi</button>
                <button type="button" @click="jenis='pelanggaran'" :aria-selected="jenis==='pelanggaran'" :class="jenis==='pelanggaran' ? 'bg-rose-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-rose-50'" class="btn inline-flex items-center gap-2 whitespace-nowrap" role="tab"><x-icon name="circle-alert" class="h-4 w-4" />Pelanggaran</button>
                <button type="button" @click="jenis='kesehatan'" :aria-selected="jenis==='kesehatan'" :class="jenis==='kesehatan' ? 'bg-sky-600 text-white shadow-sm' : 'bg-white text-slate-600 hover:bg-sky-50'" class="btn inline-flex items-center gap-2 whitespace-nowrap" role="tab"><x-icon name="heart-pulse" class="h-4 w-4" />Kesehatan</button>
            </div>

            <div class="mt-5">
                <section x-show="jenis==='setoran'" x-cloak role="tabpanel">
                    <div class="mb-3">
                        <h3 class="font-extrabold text-emerald-950">Catat Setoran Hafalan</h3>
                        <p class="text-sm text-slate-500">Masukkan informasi hafalan yang disetorkan santri.</p>
                    </div>
                    <form action="{{ route('admin.setoran.store', $santri) }}" method="POST" class="grid gap-3 rounded-2xl border border-emerald-100 bg-emerald-50/60 p-4 sm:grid-cols-2 lg:grid-cols-4">@csrf
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Juz<input type="number" name="juz" min="1" max="30" value="{{ old('juz') }}" required placeholder="1–30" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Surat<input name="surat" value="{{ old('surat') }}" required placeholder="Nama surat" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Penyimak<input name="penyimak" value="{{ old('penyimak', session('admin_nama')) }}" placeholder="Nama penyimak" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Ayat mulai<input name="ayat_mulai" value="{{ old('ayat_mulai') }}" placeholder="Opsional" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Ayat selesai<input name="ayat_selesai" value="{{ old('ayat_selesai') }}" placeholder="Opsional" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Jenis<select name="jenis" class="input mt-1"><option value="ziyadah" @selected(old('jenis') === 'ziyadah')>Ziyadah</option><option value="murojaah" @selected(old('jenis') === 'murojaah')>Murojaah</option><option value="tasmi" @selected(old('jenis') === 'tasmi')>Tasmi'</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Status<select name="status" class="input mt-1"><option value="lancar" @selected(old('status') === 'lancar')>Lancar</option><option value="mengulang" @selected(old('status') === 'mengulang')>Mengulang</option><option value="tidak_lancar" @selected(old('status') === 'tidak_lancar')>Tidak lancar</option></select></label>
                        <label class="text-xs font-bold text-slate-600 sm:col-span-2 lg:col-span-3">Catatan<input name="catatan" value="{{ old('catatan') }}" placeholder="Catatan tambahan (opsional)" class="input mt-1"></label>
                        <button class="btn justify-center bg-emerald-700 text-white hover:bg-emerald-600">Simpan Setoran</button>
                    </form>
                </section>

                <section x-show="jenis==='hifzil_kutub'" x-cloak role="tabpanel">
                    <div class="mb-3">
                        <h3 class="font-extrabold text-emerald-950">Hifzil Kutub</h3>
                        <p class="text-sm text-slate-500">Catat hafalan kitab — per bab / per baris.</p>
                    </div>
                    <form action="{{ route('admin.hafalan.store', $santri) }}" method="POST" class="grid gap-3 rounded-2xl border border-teal-200 bg-teal-50/60 p-4 sm:grid-cols-2 lg:grid-cols-3">@csrf
                        <input type="hidden" name="kategori" value="hifzil_kutub">
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Nama kitab<input name="nama_kitab" value="{{ old('nama_kitab') }}" required placeholder="Nama kitab (isi manual)" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Jumlah hafalan baru<input type="number" name="jumlah_hafalan_baru" min="1" value="{{ old('jumlah_hafalan_baru') }}" required placeholder="Jumlah" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Satuan<select name="satuan" required class="input mt-1"><option value="per_baris" @selected(old('satuan') === 'per_baris')>Per Baris</option><option value="per_bab" @selected(old('satuan') === 'per_bab')>Per Bab</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Penerima setoran<input name="penerima_setoran" value="{{ old('penerima_setoran', session('admin_nama')) }}" required placeholder="Nama penerima" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600 sm:col-span-2 lg:col-span-3">Keterangan hafalan baru<textarea name="keterangan_hafalan_baru" placeholder="Keterangan (opsional)" class="input mt-1">{{ old('keterangan_hafalan_baru') }}</textarea></label>
                        <button class="btn justify-center bg-teal-700 text-white hover:bg-teal-600 sm:col-span-2 lg:col-span-3">Simpan Hifzil Kutub</button>
                    </form>
                </section>

                <section x-show="jenis==='tahfidz_quran'" x-cloak role="tabpanel">
                    <div class="mb-3">
                        <h3 class="font-extrabold text-emerald-950">Tahfidz Al Quran</h3>
                        <p class="text-sm text-slate-500">Catat hafalan Al-Quran — per bab / per baris (juz/surat).</p>
                    </div>
                    <form action="{{ route('admin.hafalan.store', $santri) }}" method="POST" class="grid gap-3 rounded-2xl border border-indigo-200 bg-indigo-50/60 p-4 sm:grid-cols-2 lg:grid-cols-3">@csrf
                        <input type="hidden" name="kategori" value="tahfidz_quran">
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Nama kitab / Surat<input name="nama_kitab" value="{{ old('nama_kitab') }}" required placeholder="Nama kitab / surat" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Jumlah hafalan baru<input type="number" name="jumlah_hafalan_baru" min="1" value="{{ old('jumlah_hafalan_baru') }}" required placeholder="Jumlah" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Satuan<select name="satuan" required class="input mt-1"><option value="per_baris" @selected(old('satuan') === 'per_baris')>Per Baris</option><option value="per_bab" @selected(old('satuan') === 'per_bab')>Per Bab</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Penerima setoran<input name="penerima_setoran" value="{{ old('penerima_setoran', session('admin_nama')) }}" required placeholder="Nama penerima" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600 sm:col-span-2 lg:col-span-3">Keterangan hafalan baru<textarea name="keterangan_hafalan_baru" placeholder="Keterangan (opsional)" class="input mt-1">{{ old('keterangan_hafalan_baru') }}</textarea></label>
                        <button class="btn justify-center bg-indigo-700 text-white hover:bg-indigo-600 sm:col-span-2 lg:col-span-3">Simpan Tahfidz Quran</button>
                    </form>
                </section>

                <section x-show="jenis==='prestasi'" x-cloak role="tabpanel">
                    <div class="mb-3">
                        <h3 class="font-extrabold text-emerald-950">Catat Prestasi</h3>
                        <p class="text-sm text-slate-500">Simpan pencapaian atau penghargaan yang diraih santri.</p>
                    </div>
                    <form action="{{ route('admin.prestasi.store', $santri) }}" method="POST" class="grid gap-3 rounded-2xl border border-amber-200 bg-amber-50/60 p-4 sm:grid-cols-2 lg:grid-cols-3">@csrf
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Kategori<select name="kategori" class="input mt-1"><option value="tahfidz" @selected(old('kategori') === 'tahfidz')>Tahfidz</option><option value="akademik" @selected(old('kategori') === 'akademik')>Akademik</option><option value="ekstrakurikuler" @selected(old('kategori') === 'ekstrakurikuler')>Ekstrakurikuler</option><option value="lomba" @selected(old('kategori') === 'lomba')>Lomba</option><option value="hadist" @selected(old('kategori') === 'hadist')>Hadist</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Tingkat<select name="tingkat" required class="input mt-1"><option value="">Pilih tingkat prestasi</option>@foreach(\App\Models\Prestasi::TINGKAT_OPTIONS as $value => $label)<option value="{{ $value }}" @selected(old('tingkat') === $value)>{{ $label }}</option>@endforeach</select></label>
                        <label class="text-xs font-bold text-slate-600">Poin prestasi<input type="number" name="poin" min="0" step="1" value="{{ old('poin', 0) }}" required placeholder="Masukkan poin" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600 sm:col-span-2">Judul<input name="judul" value="{{ old('judul') }}" required placeholder="Judul pencapaian" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Deskripsi<input name="deskripsi" value="{{ old('deskripsi') }}" placeholder="Deskripsi (opsional)" class="input mt-1"></label>
                        <button class="btn justify-center bg-amber-500 text-white hover:bg-amber-400 sm:col-span-2 lg:col-span-3">Simpan Prestasi</button>
                    </form>
                </section>

                <section x-show="jenis==='pelanggaran'" x-cloak role="tabpanel">
                    <div class="mb-3">
                        <h3 class="font-extrabold text-emerald-950">Catat Pelanggaran</h3>
                        <p class="text-sm text-slate-500">Catat kejadian beserta tingkat dan tindak lanjutnya.</p>
                    </div>
                    <form action="{{ route('admin.pelanggaran.store', $santri) }}" method="POST" class="grid gap-3 rounded-2xl border border-rose-200 bg-rose-50/60 p-4 sm:grid-cols-2">@csrf
                        <label class="text-xs font-bold text-slate-600">Tanggal<input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Jenis pelanggaran<input name="jenis_pelanggaran" value="{{ old('jenis_pelanggaran') }}" required placeholder="Jenis pelanggaran" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Tingkat<select name="tingkat" required class="input mt-1"><option value="">Pilih tingkat pelanggaran</option><option value="ringan" @selected(old('tingkat') === 'ringan')>Ringan</option><option value="sedang" @selected(old('tingkat') === 'sedang')>Sedang</option><option value="berat" @selected(old('tingkat') === 'berat')>Berat</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Poin pengurangan<input type="number" name="poin" min="0" step="1" value="{{ old('poin', 0) }}" required placeholder="Masukkan poin" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Dilaporkan oleh<input name="dilaporkan_oleh" value="{{ old('dilaporkan_oleh', session('admin_nama')) }}" placeholder="Nama pelapor" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Keterangan<input name="keterangan" value="{{ old('keterangan') }}" placeholder="Keterangan tambahan" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Tindak lanjut<input name="tindak_lanjut" value="{{ old('tindak_lanjut') }}" placeholder="Tindak lanjut" class="input mt-1"></label>
                        <button class="btn justify-center bg-rose-600 text-white hover:bg-rose-500 sm:col-span-2">Simpan Pelanggaran</button>
                    </form>
                </section>

                <section x-show="jenis==='kesehatan'" x-cloak role="tabpanel">
                    <div class="mb-3">
                        <h3 class="font-extrabold text-emerald-950">Catat Kesehatan</h3>
                        <p class="text-sm text-slate-500">Simpan keluhan dan penanganan kesehatan santri. Tandai catatan ini sudah sembuh dari halaman detail setelah santri pulih.</p>
                    </div>
                    <form action="{{ route('admin.kesehatan.store', $santri) }}" method="POST" class="grid gap-3 rounded-2xl border border-sky-200 bg-sky-50/60 p-4 sm:grid-cols-2 lg:grid-cols-3">@csrf
                        <label class="text-xs font-bold text-slate-600">Tanggal laporan<input type="date" name="tanggal_lapor" value="{{ old('tanggal_lapor', now()->toDateString()) }}" required class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Keluhan<input name="keluhan" value="{{ old('keluhan') }}" required placeholder="Keluhan" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Diagnosa<input name="diagnosa" value="{{ old('diagnosa') }}" placeholder="Diagnosa" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600">Lokasi<select name="lokasi" value="{{ old('lokasi') }}" placeholder="UKS / klinik / RS" class="input mt-1">
                    <option value="uks" @selected(old('lokasi') === 'uks')>UKS</option><option value="klinik" @selected(old('lokasi') === 'klinik')>Klinik</option><option value="rs" @selected(old('lokasi') === 'rs')>RS</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Status<select name="status" class="input mt-1"><option value="sakit" @selected(old('status') === 'sakit')>Sakit</option><option value="rawat_jalan" @selected(old('status') === 'rawat_jalan')>Rawat jalan</option><option value="dirawat" @selected(old('status') === 'dirawat')>Dirawat</option></select></label>
                        <label class="text-xs font-bold text-slate-600">Penanggung jawab<input name="penanggung_jawab" value="{{ old('penanggung_jawab') }}" placeholder="Nama penanggung jawab" class="input mt-1"></label>
                        <label class="text-xs font-bold text-slate-600 sm:col-span-2">Tindakan / obat<input name="tindakan" value="{{ old('tindakan') }}" placeholder="Tindakan atau obat" class="input mt-1"></label>
                        <button class="btn justify-center bg-sky-600 text-white hover:bg-sky-500">Simpan Catatan Kesehatan</button>
                    </form>
                </section>
            </div>
        </div>
    </section>
</div>
@endsection
