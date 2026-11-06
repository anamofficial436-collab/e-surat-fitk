<?php

namespace Tests\Feature;

use App\Contracts\Auth\CredentialCheckerContract;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Fase2AuthAndDashboardTest extends TestCase
{
    use DatabaseTransactions;

    protected User $mahasiswaUser;
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->mahasiswaUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();
        $this->adminUser     = User::where('email', 'admin@uinssc.ac.id')->firstOrFail();

        // Pastikan semua periode terbuka sebelum setiap test
        \App\Models\Pengaturan::set('periode_cuti_aktif', '1');
        \App\Models\Pengaturan::set('periode_aktif_kembali', '1');
        \App\Models\Pengaturan::set('periode_mutasi', '1');
    }

    protected function tearDown(): void
    {
        \App\Models\Pengaturan::set('periode_cuti_aktif', '1');
        \App\Models\Pengaturan::set('periode_aktif_kembali', '1');
        \App\Models\Pengaturan::set('periode_mutasi', '1');
        parent::tearDown();
    }

    /**
     * 1. CredentialChecker stub valid dan tidak valid.
     */
    public function test_credential_checker_stub_valid_and_invalid(): void
    {
        /** @var CredentialCheckerContract $checker */
        $checker = app(CredentialCheckerContract::class);

        // Stub valid (NIM terdaftar pada stub mock Pustikom)
        $validStub = $checker->check('2388010001', 'password123');
        $this->assertNotNull($validStub);
        $this->assertEquals('mahasiswa@uinssc.ac.id', $validStub->email);

        // Stub tidak valid (password salah)
        $invalidStubPass = $checker->check('2388010001', 'passwordsalah');
        $this->assertNull($invalidStubPass);

        // Stub tidak valid (identifier tidak terdaftar)
        $unknownStub = $checker->check('9999999999', 'password123');
        $this->assertNull($unknownStub);

        // Fallback Database lokal valid (email admin di DB lokal)
        $validLocal = $checker->check('admin@uinssc.ac.id', 'password123');
        $this->assertNotNull($validLocal);
        $this->assertEquals('admin@uinssc.ac.id', $validLocal->email);

        // Fallback Database lokal tidak valid
        $invalidLocal = $checker->check('admin@uinssc.ac.id', 'passwordsalah');
        $this->assertNull($invalidLocal);
    }

    /**
     * 2. Tamu dapat mengakses landing page publik GET '/' (status 200 tanpa login).
     */
    public function test_guest_can_access_landing_page_without_login(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Portal Layanan Persuratan Digital');
        $response->assertSee('Fakultas Ilmu Tarbiyah dan Keguruan');
        $response->assertSee('Masuk untuk Mengajukan');
    }

    /**
     * 3. Rute publik unduh draf template lembar persetujuan bebas diakses tanpa login.
     */
    public function test_unduh_draf_tanpa_login_mengembalikan_dokumen(): void
    {
        // 1. Template Draf Cuti
        $resCuti = $this->get(route('draft.show', 'cuti'));
        $resCuti->assertStatus(200);
        $resCuti->assertSee('LEMBAR PERSETUJUAN CUTI KULIAH');

        // 2. Template Draf Aktif
        $resAktif = $this->get(route('draft.show', 'aktif'));
        $resAktif->assertStatus(200);
        $resAktif->assertSee('LEMBAR PERSETUJUAN AKTIF KEMBALI KULIAH');

        // 3. Template Draf Mutasi
        $resMutasi = $this->get(route('draft.show', 'mutasi'));
        $resMutasi->assertStatus(200);
        $resMutasi->assertSee('LEMBAR PERSETUJUAN MUTASI / KELUAR');

        // 4. Jenis tidak valid -> 404
        $resInvalid = $this->get('/draf/tidak-valid');
        $resInvalid->assertStatus(404);
    }

    /**
     * 4. Halaman form login dapat dibuka tamu.
     */
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Surat Rekomendasi');
        $response->assertSee('NIM / Username');
        $response->assertSee('Password Portal');
        $response->assertSee('togglePasswordBtn');
    }

    /**
     * 5. Mahasiswa login dengan email berhasil dan dialihkan ke dashboard mahasiswa.
     */
    public function test_mahasiswa_can_login_with_email_and_redirects_to_dashboard(): void
    {
        $response = $this->post('/login', [
            'login'    => 'mahasiswa@uinssc.ac.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/mahasiswa/dashboard');
        $this->assertAuthenticated();
        $this->assertEquals('MAHASISWA', strtoupper(auth()->user()->role));
    }

    /**
     * 6. Mahasiswa login dengan NIM berhasil dan dialihkan ke dashboard mahasiswa.
     */
    public function test_mahasiswa_can_login_with_nim(): void
    {
        $response = $this->post('/login', [
            'login'    => '2388010001',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/mahasiswa/dashboard');
        $this->assertAuthenticated();
        $this->assertEquals('MAHASISWA', strtoupper(auth()->user()->role));
    }

    /**
     * 7. Admin login dengan email berhasil dan dialihkan ke dashboard admin.
     */
    public function test_admin_can_login_and_redirects_to_admin_dashboard(): void
    {
        $response = $this->post('/login', [
            'login'    => 'admin@uinssc.ac.id',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/admin/dashboard');
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());
    }

    /**
     * 8. Login gagal dengan kredensial salah, redirect back dengan pesan error, tetap guest.
     */
    public function test_login_fails_with_invalid_credentials(): void
    {
        $response = $this->post('/login', [
            'login'    => 'admin@uinssc.ac.id',
            'password' => 'passwordsalah',
        ]);

        $response->assertRedirect();
        $this->assertGuest();
    }

    /**
     * 9. Logout menghapus sesi dan mengarahkan kembali ke landing page (/).
     *    (Perilaku diubah: logout → landing page, bukan /login, untuk UX yang lebih baik.)
     */
    public function test_logout_invalidates_session_and_redirects(): void
    {
        // Test POST logout → harus redirect ke landing page
        $response = $this->actingAs($this->mahasiswaUser)->post('/logout');
        $response->assertRedirect('/');
        $this->assertGuest();

        // Test GET logout → harus redirect ke landing page
        $responseGet = $this->actingAs($this->adminUser)->get('/logout');
        $responseGet->assertRedirect('/');
        $this->assertGuest();
    }

    /**
     * 10. Redirect sesuai peran saat mengakses URL umum /dashboard.
     */
    public function test_redirect_sesuai_peran_di_dashboard_umum(): void
    {
        // Tamu -> /login
        $guest = $this->get('/dashboard');
        $guest->assertRedirect('/login');

        // Mahasiswa -> /mahasiswa/dashboard
        $mhs = $this->actingAs($this->mahasiswaUser)->get('/dashboard');
        $mhs->assertRedirect('/mahasiswa/dashboard');

        // Admin -> /admin/dashboard
        $adm = $this->actingAs($this->adminUser)->get('/dashboard');
        $adm->assertRedirect('/admin/dashboard');
    }

    /**
     * 11. Akses lintas peran ditolak (HTTP 403 Forbidden).
     */
    public function test_akses_lintas_peran_ditolak_403(): void
    {
        // Mahasiswa mencoba membuka dashboard admin -> 403
        $mhsToAdmin = $this->actingAs($this->mahasiswaUser)->get('/admin/dashboard');
        $mhsToAdmin->assertStatus(403);

        // Admin mencoba membuka dashboard mahasiswa -> 403
        $adminToMhs = $this->actingAs($this->adminUser)->get('/mahasiswa/dashboard');
        $adminToMhs->assertStatus(403);
    }

    /**
     * 12. Tombol Masuk mengalihkan ke login lalu ke tujuan semula (intended URL).
     */
    public function test_tombol_masuk_mengalihkan_ke_login_lalu_ke_tujuan(): void
    {
        // Tamu mencoba mengakses rute mahasiswa -> diarahkan ke login
        $redirectResponse = $this->get('/mahasiswa/dashboard');
        $redirectResponse->assertRedirect('/login');

        // Melakukan login -> diarahkan kembali ke URL tujuan (/mahasiswa/dashboard)
        $loginResponse = $this->post('/login', [
            'login'    => '2388010021',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/mahasiswa/dashboard');
    }

    /**
     * 13. Throttle unduh draf publik berjalan (5 permintaan per menit).
     */
    public function test_throttle_unduh_draf_berjalan(): void
    {
        // 5 permintaan pertama sukses (200)
        for ($i = 0; $i < 5; $i++) {
            $response = $this->get(route('draft.show', 'cuti'));
            $response->assertStatus(200);
        }

        // Permintaan ke-6 dalam menit yang sama terkena rate limiting (429)
        $throttled = $this->get(route('draft.show', 'cuti'));
        $throttled->assertStatus(429);
    }
}
