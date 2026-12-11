<?php

namespace Tests\Feature;

use App\Models\Santri;
use App\Models\SuratIzin;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SuratIzinTest extends TestCase
{
    use RefreshDatabase;

    public function test_parent_can_submit_a_leave_request_for_the_logged_in_student(): void
    {
        $this->freezeNow();
        $santri = Santri::factory()->create();
        $anotherSantri = Santri::factory()->create();

        $response = $this->withWaliSession($santri)->post(route('wali.surat-izin.store'), $this->validPayload([
            'santri_id' => $anotherSantri->id,
            'status' => 'disetujui',
            'reviewed_by' => 999,
            'catatan_admin' => 'Permintaan status palsu',
        ]));

        $response->assertRedirect(route('wali.surat-izin.index'))
            ->assertSessionHas('success', 'Pengajuan surat izin berhasil dikirim dan menunggu persetujuan pondok.');
        $this->assertDatabaseHas('surat_izins', [
            'santri_id' => $santri->id,
            'nama_pemohon' => 'Budi Santoso',
            'status' => 'menunggu',
            'reviewed_by' => null,
            'catatan_admin' => null,
        ]);
        $this->assertDatabaseMissing('surat_izins', ['santri_id' => $anotherSantri->id]);
    }

    public function test_parent_can_view_their_history_and_print_an_approved_letter(): void
    {
        $santri = Santri::factory()->create();
        $admin = $this->createAdminAccount();
        $suratIzin = SuratIzin::factory()->for($santri)->create([
            'status' => 'disetujui',
            'reviewed_by' => $admin->id,
            'ditinjau_pada' => now(),
            'tujuan' => 'Kunjungan keluarga',
        ]);

        $this->withWaliSession($santri)->get(route('wali.surat-izin.index'))
            ->assertOk()
            ->assertSee('Kunjungan keluarga')
            ->assertSee('Disetujui')
            ->assertSee(route('wali.surat-izin.print', $suratIzin));

        $this->withWaliSession($santri)->get(route('wali.surat-izin.print', $suratIzin))
            ->assertOk()
            ->assertSee('Surat Izin Keluar Pesantren')
            ->assertSee($santri->nama)
            ->assertSee('Kunjungan keluarga');
    }

    public function test_parent_cannot_view_or_print_another_students_request(): void
    {
        $parentSantri = Santri::factory()->create();
        $otherSantri = Santri::factory()->create();
        $otherRequest = SuratIzin::factory()->for($otherSantri)->create(['status' => 'disetujui']);

        $this->withWaliSession($parentSantri)->get(route('wali.surat-izin.index'))
            ->assertOk()
            ->assertDontSee($otherRequest->tujuan);

        $this->withWaliSession($parentSantri)->get(route('wali.surat-izin.print', $otherRequest))
            ->assertNotFound();
    }

    public function test_parent_must_be_logged_in_to_access_the_leave_request_form(): void
    {
        $this->get(route('wali.surat-izin.create'))
            ->assertRedirect(route('wali.login'));
    }

    public function test_parent_form_is_prefilled_with_the_registered_parent_contact(): void
    {
        $santri = Santri::factory()->create([
            'nama_orangtua' => 'Budi Santoso',
            'no_hp_orangtua' => '081234567890',
        ]);

        $this->withWaliSession($santri)->get(route('wali.surat-izin.create'))
            ->assertOk()
            ->assertSee('value="Budi Santoso"', false)
            ->assertSee('value="081234567890"', false)
            ->assertSee('Kirim Pengajuan');
    }

    public function test_leave_request_requires_a_future_departure_and_a_later_return(): void
    {
        $this->travelTo(Carbon::parse('2030-01-01 08:00:00'));
        $santri = Santri::factory()->create();

        $response = $this->withWaliSession($santri)->post(route('wali.surat-izin.store'), $this->validPayload([
            'waktu_keluar' => '2029-12-31T10:00',
            'waktu_kembali' => '2029-12-31T10:00',
        ]));

        $response->assertSessionHasErrors([
            'waktu_keluar' => 'Waktu keluar harus hari ini atau setelahnya.',
            'waktu_kembali' => 'Perkiraan kembali harus setelah waktu keluar.',
        ]);
        $this->assertDatabaseCount('surat_izins', 0);
    }

    #[DataProvider('reviewerRoles')]
    public function test_admin_and_super_admin_can_approve_leave_requests(string $role): void
    {
        $admin = $this->createAdminAccount([
            'nama' => 'reviewer-'.$role,
            'role' => $role,
            'can_manage_records' => true,
        ]);
        $suratIzin = SuratIzin::factory()->create();

        $response = $this->withAdminSession($admin)->post(route('admin.surat-izin.approve', $suratIzin), [
            'catatan_admin' => 'Silakan menunjukkan surat saat keluar.',
        ]);

        $response->assertRedirect(route('admin.surat-izin.show', $suratIzin));
        $this->assertDatabaseHas('surat_izins', [
            'id' => $suratIzin->id,
            'status' => 'disetujui',
            'reviewed_by' => $admin->id,
            'catatan_admin' => 'Silakan menunjukkan surat saat keluar.',
        ]);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function reviewerRoles(): array
    {
        return [
            'regular admin' => ['admin'],
            'super admin' => ['super_admin'],
        ];
    }

    public function test_admin_must_provide_a_reason_to_reject_a_request(): void
    {
        $admin = $this->createAdminAccount(['nama' => 'admin-operasional', 'role' => 'admin']);
        $suratIzin = SuratIzin::factory()->create();

        $this->withAdminSession($admin)->post(route('admin.surat-izin.reject', $suratIzin), [])
            ->assertSessionHasErrors([
                'catatan_admin' => 'Alasan penolakan wajib diisi agar orang tua mengetahui alasannya.',
            ]);
        $this->assertDatabaseHas('surat_izins', ['id' => $suratIzin->id, 'status' => 'menunggu']);

        $response = $this->withAdminSession($admin)->post(route('admin.surat-izin.reject', $suratIzin), [
            'catatan_admin' => 'Jadwal perlu disesuaikan dengan kegiatan pondok.',
        ]);

        $response->assertRedirect(route('admin.surat-izin.show', $suratIzin));
        $this->assertDatabaseHas('surat_izins', [
            'id' => $suratIzin->id,
            'status' => 'ditolak',
            'reviewed_by' => $admin->id,
            'catatan_admin' => 'Jadwal perlu disesuaikan dengan kegiatan pondok.',
        ]);
    }

    public function test_ustadz_cannot_access_or_review_leave_requests(): void
    {
        $ustadz = $this->createAdminAccount([
            'nama' => 'ustadz-lihat',
            'role' => 'ustadz',
            'can_manage_records' => true,
        ]);
        $suratIzin = SuratIzin::factory()->create();

        $this->withAdminSession($ustadz)->get(route('admin.surat-izin.index'))->assertForbidden();
        $this->withAdminSession($ustadz)->post(route('admin.surat-izin.approve', $suratIzin))->assertForbidden();
        $this->withAdminSession($ustadz)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.kesehatan.index'))
            ->assertDontSee(route('admin.surat-izin.index'));
        $this->withAdminSession($ustadz)->get(route('admin.santri.show', $suratIzin->santri))
            ->assertOk()
            ->assertDontSee('Surat Izin');

        $this->assertDatabaseHas('surat_izins', ['id' => $suratIzin->id, 'status' => 'menunggu']);
    }

    public function test_admin_cannot_change_a_request_after_it_has_been_reviewed(): void
    {
        $admin = $this->createAdminAccount(['nama' => 'admin-operasional', 'role' => 'admin']);
        $suratIzin = SuratIzin::factory()->create(['status' => 'disetujui']);

        $this->withAdminSession($admin)->post(route('admin.surat-izin.reject', $suratIzin), [
            'catatan_admin' => 'Perubahan status tidak diperbolehkan.',
        ])->assertRedirect(route('admin.surat-izin.show', $suratIzin))
            ->assertSessionHas('error', 'Pengajuan ini sudah diproses atau statusnya tidak dapat diubah lagi.');

        $this->assertDatabaseHas('surat_izins', ['id' => $suratIzin->id, 'status' => 'disetujui']);
    }

    public function test_admin_can_mark_an_approved_request_as_returned(): void
    {
        $admin = $this->createAdminAccount(['nama' => 'admin-operasional', 'role' => 'admin']);
        $suratIzin = SuratIzin::factory()->create(['status' => 'disetujui']);

        $response = $this->withAdminSession($admin)->post(route('admin.surat-izin.returned', $suratIzin));

        $response->assertRedirect(route('admin.surat-izin.show', $suratIzin));
        $this->assertDatabaseHas('surat_izins', ['id' => $suratIzin->id, 'status' => 'selesai']);
        $this->assertNotNull($suratIzin->fresh()->selesai_pada);
    }

    public function test_admin_dashboard_and_student_detail_link_to_leave_requests(): void
    {
        $admin = $this->createAdminAccount();
        $santri = Santri::factory()->create();
        $suratIzin = SuratIzin::factory()->for($santri)->create();

        $this->withAdminSession($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(route('admin.surat-izin.index', ['status' => 'menunggu']));

        $this->withAdminSession($admin)->get(route('admin.santri.show', $santri))
            ->assertOk()
            ->assertSee('Surat Izin')
            ->assertSee(route('admin.surat-izin.show', $suratIzin));
    }

    public function test_admin_navigation_groups_health_and_leave_requests_as_mobile_shortcuts(): void
    {
        $admin = $this->createAdminAccount();

        $this->withAdminSession($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSeeInOrder([
                'Layanan Santri',
                route('admin.kesehatan.index'),
                route('admin.surat-izin.index'),
            ])
            ->assertSee('aria-label="Kesehatan santri"', false)
            ->assertSee('aria-label="Cari santri"', false);
    }

    public function test_admin_can_filter_the_leave_request_queue_by_status(): void
    {
        $admin = $this->createAdminAccount(['nama' => 'admin-operasional', 'role' => 'admin']);
        $waitingSantri = Santri::factory()->create(['nama' => 'Santri Menunggu']);
        $approvedSantri = Santri::factory()->create(['nama' => 'Santri Disetujui']);
        SuratIzin::factory()->for($waitingSantri)->create(['tujuan' => 'Keperluan keluarga']);
        SuratIzin::factory()->for($approvedSantri)->create([
            'tujuan' => 'Acara keluarga',
            'status' => 'disetujui',
        ]);

        $this->withAdminSession($admin)->get(route('admin.surat-izin.index', ['status' => 'menunggu']))
            ->assertOk()
            ->assertSee('Santri Menunggu')
            ->assertSee('Keperluan keluarga')
            ->assertDontSee('Santri Disetujui')
            ->assertSee('Baru • belum dibuka')
            ->assertSee('Tinjau');
    }

    public function test_admin_menu_badge_counts_only_unread_requests_waiting_for_review(): void
    {
        $admin = $this->createAdminAccount();
        SuratIzin::factory()->create(['status' => 'menunggu']);
        SuratIzin::factory()->create(['status' => 'menunggu', 'dilihat_pada' => now()]);
        SuratIzin::factory()->create(['status' => 'disetujui']);

        $this->withAdminSession($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('aria-label="Surat Izin, 1 surat belum dilihat dan ditinjau"', false);
    }

    public function test_opening_a_request_marks_it_as_seen_and_updates_the_menu_badge(): void
    {
        $admin = $this->createAdminAccount();
        $suratIzin = SuratIzin::factory()->create(['status' => 'menunggu', 'dilihat_pada' => null]);

        $this->withAdminSession($admin)->get(route('admin.surat-izin.show', $suratIzin))
            ->assertOk()
            ->assertDontSee('1 surat belum dilihat dan ditinjau');

        $this->assertDatabaseHas('surat_izins', [
            'id' => $suratIzin->id,
            'status' => 'menunggu',
        ]);
        $this->assertNotNull($suratIzin->fresh()->dilihat_pada);
    }

    public function test_admin_view_escapes_untrusted_request_text(): void
    {
        $admin = $this->createAdminAccount();
        $suratIzin = SuratIzin::factory()->create([
            'status' => 'ditolak',
            'nama_pemohon' => '<script>alert("pemohon")</script>',
            'tujuan' => '<script>alert("tujuan")</script>',
            'alasan' => '<script>alert("alasan")</script>',
            'catatan_admin' => '<script>alert("catatan")</script>',
        ]);

        $response = $this->withAdminSession($admin)->get(route('admin.surat-izin.show', $suratIzin));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;pemohon&quot;)&lt;/script&gt;', false)
            ->assertSee('&lt;script&gt;alert(&quot;tujuan&quot;)&lt;/script&gt;', false)
            ->assertSee('&lt;script&gt;alert(&quot;alasan&quot;)&lt;/script&gt;', false)
            ->assertSee('&lt;script&gt;alert(&quot;catatan&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("pemohon")</script>', false)
            ->assertDontSee('<script>alert("tujuan")</script>', false)
            ->assertDontSee('<script>alert("alasan")</script>', false)
            ->assertDontSee('<script>alert("catatan")</script>', false);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nama_pemohon' => 'Budi Santoso',
            'no_hp_pemohon' => '081234567890',
            'waktu_keluar' => '2030-01-02T10:00',
            'waktu_kembali' => '2030-01-02T17:00',
            'tujuan' => 'Kunjungan keluarga',
            'alasan' => 'Menghadiri acara keluarga.',
            'nama_penjemput' => 'Budi Santoso',
            'no_hp_penjemput' => '081234567890',
        ], $overrides);
    }

    private function freezeNow(): void
    {
        $this->travelTo(Carbon::parse('2030-01-01 08:00:00'));
    }

    private function withWaliSession(Santri $santri): static
    {
        return $this->withSession([
            'wali_santri_id' => $santri->id,
            'wali_nama' => $santri->nama,
        ]);
    }
}
