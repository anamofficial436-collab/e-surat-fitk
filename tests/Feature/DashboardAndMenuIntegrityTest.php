<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pengaturan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardAndMenuIntegrityTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;
    protected User $mahasiswaUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::where('email', 'superadmin@uinssc.ac.id')->firstOrFail();
        $this->mahasiswaUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();

        // Pastikan semua periode terbuka agar link tidak disembunyikan
        Pengaturan::set('periode_cuti_aktif', '1');
        Pengaturan::set('periode_aktif_kembali', '1');
        Pengaturan::set('periode_mutasi', '1');
    }

    protected function tearDown(): void
    {
        Pengaturan::set('periode_cuti_aktif', '1');
        Pengaturan::set('periode_aktif_kembali', '1');
        Pengaturan::set('periode_mutasi', '1');
        parent::tearDown();
    }

    /**
     * 1. Mahasiswa dapat mengakses seluruh menu dashboard dan sidebar tanpa tombol mati / error 404.
     */
    public function test_mahasiswa_can_access_all_dashboard_and_sidebar_menus(): void
    {
        $this->actingAs($this->mahasiswaUser);

        // Dashboard (card draf lembar persetujuan sudah dihapus dari dashboard)
        $resDash = $this->get(route('mahasiswa.dashboard'));
        $resDash->assertStatus(200);
        $resDash->assertSee('Dashboard Mahasiswa');
        $resDash->assertSee(route('mahasiswa.pengajuan.create'));
        $resDash->assertDontSee(route('letter-request.draft', 'cuti'));

        // Form Buat Pengajuan (tombol Unduh Draf kini HANYA ada di form ini)
        $resCreate = $this->get(route('mahasiswa.pengajuan.create'));
        $resCreate->assertStatus(200);
        $resCreate->assertSee(route('letter-request.draft', 'cuti'));
        $resCreate->assertSee(route('letter-request.draft', 'mutasi'));
        $resCreate->assertSee(route('letter-request.draft', 'aktif'));

        // Daftar Pengajuan Saya
        $resIndex = $this->get(route('mahasiswa.pengajuan.index'));
        $resIndex->assertStatus(200);

        // Profil Saya
        $resProfil = $this->get(route('mahasiswa.profil'));
        $resProfil->assertStatus(200);
        $resProfil->assertSee('Profil Saya');

        // Pedoman Surat (di dalam dashboard mahasiswa)
        $resPanduan = $this->get(route('mahasiswa.panduan'));
        $resPanduan->assertStatus(200);
        $resPanduan->assertSee('Pedoman');
    }

    /**
     * 2. Admin TU dapat mengakses seluruh menu kelola surat, data master, dan pengaturan di dashboard.
     */
    public function test_admin_can_access_all_dashboard_and_sidebar_menus(): void
    {
        $this->actingAs($this->adminUser);

        // Dashboard Admin
        $resDash = $this->get(route('admin.dashboard'));
        $resDash->assertStatus(200);
        $resDash->assertSee('Dashboard Admin');
        $resDash->assertSee(route('admin.pengajuan.index'));

        // Pengajuan Masuk
        $resPengajuan = $this->get(route('admin.pengajuan.index'));
        $resPengajuan->assertStatus(200);

        // Surat Diterbitkan
        $resSurat = $this->get(route('admin.surat.index'));
        $resSurat->assertStatus(200);

        // Jenis Surat
        $resJenis = $this->get(route('admin.jenis-surat.index'));
        $resJenis->assertStatus(200);

        // Program Studi
        $resProdi = $this->get(route('admin.program-studi.index'));
        $resProdi->assertStatus(200);

        // Pengaturan Sistem
        $resPengaturan = $this->get(route('admin.pengaturan.index'));
        $resPengaturan->assertStatus(200);
        $resPengaturan->assertSee('Kontrol Periode Layanan Akademik');

        // Profil Admin
        $resProfil = $this->get(route('admin.profil'));
        $resProfil->assertStatus(200);

        // Kelola Akun Admin (Super Admin)
        $resAkun = $this->get(route('admin.akun.index'));
        $resAkun->assertStatus(200);
    }

    /**
     * 3. Pengaturan Admin: Tombol buka/tutup periode akademik (Cuti/Aktif/Mutasi) berfungsi normal.
     */
    public function test_admin_can_toggle_periode_akademik_setting(): void
    {
        $this->actingAs($this->adminUser);

        // Awalnya periode 1 (buka), toggle menjadi 0 (tutup)
        Pengaturan::set('periode_cuti_aktif', '1');

        $resToggle = $this->post(route('admin.pengaturan.update'), [
            'toggle_periode_akademik' => '1',
        ]);
        $resToggle->assertRedirect();
        $this->assertEquals('0', Pengaturan::get('periode_cuti_aktif'));

        // Toggle kembali menjadi 1 (buka)
        $resToggle2 = $this->post(route('admin.pengaturan.update'), [
            'toggle_periode_akademik' => '1',
        ]);
        $resToggle2->assertRedirect();
        $this->assertEquals('1', Pengaturan::get('periode_cuti_aktif'));
    }

    /**
     * 4. Validasi Middleware Role: Mahasiswa tidak bisa akses rute Admin dan sebaliknya.
     */
    public function test_role_middleware_isolation(): void
    {
        // Mahasiswa mencoba akses panel admin -> 403 Forbidden
        $this->actingAs($this->mahasiswaUser);
        $resForbidden1 = $this->get(route('admin.dashboard'));
        $resForbidden1->assertStatus(403);

        $resForbidden2 = $this->get(route('admin.pengaturan.index'));
        $resForbidden2->assertStatus(403);

        // Admin mencoba akses panel mahasiswa -> 403 Forbidden
        $this->actingAs($this->adminUser);
        $resForbidden3 = $this->get(route('mahasiswa.dashboard'));
        $resForbidden3->assertStatus(403);
    }

    /**
     * 5. Arsip / Daftar Lembar Persetujuan dapat diakses oleh Mahasiswa dan Admin.
     */
    public function test_mahasiswa_and_admin_can_access_lembar_persetujuan_archive(): void
    {
        // Mahasiswa dapat mengakses tab Lembar Persetujuan di Pengajuan Saya
        $this->actingAs($this->mahasiswaUser);
        $resMhsPersetujuan = $this->get(route('mahasiswa.pengajuan.index', ['tab' => 'persetujuan']));
        $resMhsPersetujuan->assertStatus(200);
        $resMhsPersetujuan->assertSee('Lembar Persetujuan');

        // Form buat pengajuan memuat tombol navigasi wizard dan fungsi goStep
        $resCreate = $this->get(route('mahasiswa.pengajuan.create'));
        $resCreate->assertStatus(200);
        $resCreate->assertSee('Lanjut ke Data Surat');
        $resCreate->assertSee('goStep(2)');

        // Admin dapat mengakses filter Lembar Persetujuan di Pengajuan Masuk
        $this->actingAs($this->adminUser);
        $resAdminPersetujuan = $this->get(route('admin.pengajuan.index', ['kategori' => 'persetujuan']));
        $resAdminPersetujuan->assertStatus(200);
        $resAdminPersetujuan->assertSee('Lembar Persetujuan (Syarat SK)');
    }
}

