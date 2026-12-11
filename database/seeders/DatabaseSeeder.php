<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Santri;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Setting::firstOrCreate(['id' => 1], [
            'nama_pesantren' => 'Pondok Pesantren',
            'alamat' => 'Jl. Pesantren No. 1',
            'tahun_ajaran' => '2025/2026',
        ]);

        Admin::firstOrCreate(['nama' => 'admin'], [
            'pin' => Hash::make('123456'),
            'role' => 'super_admin',
            'is_active' => true,
            'can_manage_records' => true,
        ]);
        Admin::where('nama', 'admin')->update([
            'role' => 'super_admin',
            'can_manage_records' => true,
        ]);

        $contoh = [
            ['nis' => '2024001', 'nama' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'kelas' => '7A', 'kamar' => 'Umar 1', 'total_juz' => 5, 'tanggal_lahir' => '2012-05-10'],
            ['nis' => '2024002', 'nama' => 'Siti Aisyah', 'jenis_kelamin' => 'P', 'kelas' => '8B', 'kamar' => 'Khadijah 2', 'total_juz' => 3, 'tanggal_lahir' => '2013-08-17'],
            ['nis' => '2024003', 'nama' => 'Muhammad Rizki', 'jenis_kelamin' => 'L', 'kelas' => '9A', 'kamar' => 'Ali 1', 'total_juz' => 8, 'tanggal_lahir' => '2011-01-25'],
        ];

        foreach ($contoh as $c) {
            $santri = Santri::firstOrCreate(['nis' => $c['nis']], array_merge($c, [
                'status' => 'aktif',
                'nama_orangtua' => 'Orang tua '.$c['nama'],
                'angkatan' => '2024',
            ]));

            // Setoran contoh
            if ($santri->setorans()->count() === 0) {
                $santri->setorans()->create([
                    'tanggal' => now()->subDays(2),
                    'juz' => $c['total_juz'],
                    'surat' => 'Al-Baqarah',
                    'ayat_mulai' => '1',
                    'ayat_selesai' => '20',
                    'jenis' => 'ziyadah',
                    'status' => 'lancar',
                    'penyimak' => 'admin',
                ]);
                $santri->prestasis()->create([
                    'tanggal' => now()->subDays(10),
                    'kategori' => 'tahfidz',
                    'judul' => 'Tasmi\' '.$c['total_juz'].' Juz sekali duduk',
                    'tingkat' => 'internal',
                ]);
                $santri->kesehatans()->create([
                    'tanggal_lapor' => now()->subDays(5),
                    'keluhan' => 'Sehat, cek rutin',
                    'status' => 'sembuh',
                    'penanggung_jawab' => 'admin',
                ]);
            }
        }

        $this->call(SuratIzinSeeder::class);
    }
}
