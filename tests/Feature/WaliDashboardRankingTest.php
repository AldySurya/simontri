<?php

namespace Tests\Feature;

use App\Models\Santri;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WaliDashboardRankingTest extends TestCase
{
    use RefreshDatabase;

    public function test_wali_sees_active_santri_rankings_for_the_last_six_months(): void
    {
        $this->travelTo(Carbon::parse('2026-11-21 12:00:00'));

        $ananda = $this->createSantri('Ahmad Ananda');
        $peringkatPertama = $this->createSantri('Aisyah Peringkat Pertama');
        $peringkatKedua = $this->createSantri('Bilal Peringkat Kedua');
        $peringkatKetigaA = $this->createSantri('Citra Peringkat Ketiga');
        $peringkatKetigaB = $this->createSantri('Dina Peringkat Ketiga');
        $peringkatKeenam = $this->createSantri('Eka Peringkat Keenam');
        $alumni = $this->createSantri('Alumni Tidak Ikut', 'alumni');

        $this->catatPrestasi($peringkatPertama, '2026-06-01', 20);
        $this->catatPrestasi($peringkatKedua, '2026-07-01', 15);
        $this->catatPrestasi($peringkatKetigaA, '2026-08-01', 12);
        $this->catatPrestasi($peringkatKetigaB, '2026-08-02', 12);
        $this->catatPrestasi($ananda, '2026-05-21', 10);
        $this->catatPelanggaran($ananda, '2026-05-21', 2);
        $this->catatPrestasi($ananda, '2026-05-20', 100);
        $this->catatPrestasi($ananda, '2026-11-22', 900);
        $this->catatPrestasi($peringkatKeenam, '2026-09-01', 3);
        $this->catatPrestasi($alumni, '2026-09-01', 1000);

        $response = $this->withSession(['wali_santri_id' => $ananda->id])->get(route('wali.dashboard'));

        $response->assertOk()
            ->assertSee('Peringkat Santri')
            ->assertSee('Skor bersih 6 bulan terakhir')
            ->assertSee($peringkatPertama->nama)
            ->assertSee($peringkatKedua->nama)
            ->assertSee($peringkatKetigaA->nama)
            ->assertSee('dari 6 santri aktif')
            ->assertSee('#5')
            ->assertSee('+8')
            ->assertDontSee($peringkatKetigaB->nama)
            ->assertDontSee($peringkatKeenam->nama)
            ->assertDontSee($alumni->nama);
    }

    public function test_wali_sees_equal_scores_ranked_by_when_the_net_score_was_first_reached(): void
    {
        $this->travelTo(Carbon::parse('2026-11-21 08:00:00'));

        $ananda = $this->createSantri('Ahmad Ananda');
        $santriYangMencapaiSembilanDulu = $this->createSantri('Zahra Lebih Dulu');
        $santriYangMencapaiSembilanKemudian = $this->createSantri('Aisyah Lebih Kemudian');

        $this->travelTo(Carbon::parse('2026-11-21 09:00:00'));
        $this->catatPrestasi($santriYangMencapaiSembilanDulu, '2026-11-21', 9);

        $this->travelTo(Carbon::parse('2026-11-21 10:00:00'));
        $this->catatPrestasi($santriYangMencapaiSembilanKemudian, '2026-11-21', 10);

        $this->travelTo(Carbon::parse('2026-11-21 11:00:00'));
        $this->catatPelanggaran($santriYangMencapaiSembilanKemudian, '2026-11-21', 1);

        $this->travelTo(Carbon::parse('2026-11-21 12:00:00'));

        $response = $this->withSession(['wali_santri_id' => $ananda->id])->get(route('wali.dashboard'));

        $response->assertOk()
            ->assertSeeTextInOrder([
                '#1',
                $santriYangMencapaiSembilanDulu->nama,
                '+9 poin',
                '#2',
                $santriYangMencapaiSembilanKemudian->nama,
                '+9 poin',
            ]);
    }

    private function createSantri(string $nama, string $status = 'aktif'): Santri
    {
        static $nomor = 1;

        return Santri::create([
            'nis' => '2026'.str_pad((string) $nomor++, 3, '0', STR_PAD_LEFT),
            'nama' => $nama,
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2012-05-10',
            'nama_orangtua' => 'Wali '.$nama,
            'no_hp_orangtua' => '081234567890',
            'status' => $status,
        ]);
    }

    private function catatPrestasi(Santri $santri, string $tanggal, int $poin): void
    {
        $santri->prestasis()->create([
            'tanggal' => $tanggal,
            'kategori' => 'akademik',
            'judul' => 'Prestasi '.$santri->nama,
            'tingkat' => 'kota',
            'poin' => $poin,
        ]);
    }

    private function catatPelanggaran(Santri $santri, string $tanggal, int $poin): void
    {
        $santri->pelanggarans()->create([
            'tanggal' => $tanggal,
            'jenis_pelanggaran' => 'Pelanggaran '.$santri->nama,
            'tingkat' => 'ringan',
            'poin' => $poin,
        ]);
    }
}
