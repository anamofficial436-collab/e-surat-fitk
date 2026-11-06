<?php

namespace Tests\Feature;

use App\Contracts\Auth\CredentialCheckerContract;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LandingRedesignAndBridgeAuthTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        // Pastikan semua periode terbuka agar link dan badge tampil konsisten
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
     * 1. Test landing page memuat hero dengan alur bisnis 3 tahap, pedoman, dan 3 lembar persetujuan terpisah.
     */
    public function test_landing_page_renders_with_redesign_features(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Branding & Hero
        $response->assertSee('Portal Layanan Persuratan Digital');
        $response->assertSee('FITK');
        $response->assertSee('UIN Siber Cirebon');
        $response->assertSee('gedung-kampus.jpeg');

        // Alur Bisnis dihapus agar tampilan beranda lapang & tidak sesak
        $response->assertDontSee('Alur Bisnis Pengajuan Surat');

        // Banner siCagur di posisi tengah strategis
        $response->assertSee('Pemberitahuan Layanan siCagur');
        $response->assertSee('https://sicagur.syekhnurjati.ac.id/auth');

        // Logika Validasi Keamanan QR Code Server & Penjelasan Lembar Persetujuan
        $response->assertSee('Keamanan & Keaslian QR Code');
        $response->assertSee('Dokumen yang dipalsukan akan otomatis terdeteksi tidak valid saat di-scan');
        $response->assertSee('draf/syarat awal untuk mengajukan penerbitan Surat Keputusan (SK)');

        // Card Lembar Persetujuan telah dihapus dari Beranda (dipindahkan ke form Buat Pengajuan)
        $response->assertDontSee('Lembar Persetujuan / Draf SK Cuti Akademik');
        $response->assertDontSee('Lembar Persetujuan / Draf SK Mutasi Mahasiswa');
        $response->assertDontSee('Lembar Persetujuan / Draf Surat Keterangan Aktif Kuliah');

        // Menu Pedoman / Panduan
        $response->assertSee(route('panduan'));
    }

    /**
     * 2. Test halaman panduan /panduan dapat diakses publik.
     */
    public function test_panduan_page_accessible_publicly(): void
    {
        $response = $this->get(route('panduan'));
        $response->assertStatus(200);
        $response->assertSee('Panduan Tata Cara Pengajuan Surat Akademik FITK');
        $response->assertSee('Login Akun &amp; Lengkapi Profil Mahasiswa', false);
        $response->assertSee('DocuSign UIN SSC');
    }

    /**
     * 3. Test akun default Admin dan Mahasiswa dapat diautentikasi dengan password 'password123'.
     */
    public function test_default_accounts_authentication_via_credential_checker(): void
    {
        $checker = app(CredentialCheckerContract::class);

        // Akun Admin TU
        $admin = $checker->check('admin@uinssc.ac.id', 'password123');
        $this->assertNotNull($admin, 'Admin default harus berhasil login dengan password');
        $this->assertTrue($admin->isAdmin());

        // Akun Super Admin
        $super = $checker->check('superadmin@uinssc.ac.id', 'password123');
        $this->assertNotNull($super, 'Super Admin harus berhasil login dengan password');
        $this->assertTrue($super->isSuperAdmin());

        // Akun Mahasiswa via Email
        $mhs = $checker->check('mahasiswa@uinssc.ac.id', 'password123');
        $this->assertNotNull($mhs, 'Mahasiswa default harus berhasil login dengan email & password');
        $this->assertEquals('mahasiswa', $mhs->role);

        // Akun Mahasiswa via NIM
        $mhsNim = $checker->check('2388010001', 'password123');
        $this->assertNotNull($mhsNim, 'Mahasiswa default harus berhasil login dengan NIM & password');
        $this->assertEquals('mahasiswa', $mhsNim->role);
    }

    /**
     * 4. Test login via Web Form POST /login untuk akun Admin dan Mahasiswa.
     */
    public function test_web_login_admin_and_mahasiswa_redirects_to_respective_dashboards(): void
    {
        // Login Admin Biasa (TU)
        $resAdmin = $this->post('/login', [
            'login'    => 'admin@uinssc.ac.id',
            'password' => 'password123',
        ]);
        $resAdmin->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());
        $this->assertNull(auth()->user()->mahasiswa, 'Admin tidak boleh memiliki relasi mahasiswa');

        // Pastikan akses panel admin sukses 200 (tidak 403) dan merender menu admin
        $resPanel = $this->get(route('admin.dashboard'));
        $resPanel->assertStatus(200);
        $resPanel->assertSee('ADMIN / TU');
        $resPanel->assertSee(route('admin.pengajuan.index'));
        $resPanel->assertDontSee(route('mahasiswa.dashboard'));

        $this->post('/logout');

        // Login Super Admin (mendukung username pendek 'superadmin' atau email)
        $resSuper = $this->post('/login', [
            'login'    => 'superadmin',
            'password' => 'password123',
        ]);
        $resSuper->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isSuperAdmin());
        $this->assertNull(auth()->user()->mahasiswa, 'Super Admin tidak boleh memiliki relasi mahasiswa');

        $resPanelSuper = $this->get(route('admin.dashboard'));
        $resPanelSuper->assertStatus(200);
        $resPanelSuper->assertSee('SUPER ADMIN');
        $resPanelSuper->assertSee(route('admin.pengajuan.index'));
        $resPanelSuper->assertSee(route('admin.akun.index'));
        $resPanelSuper->assertDontSee(route('mahasiswa.dashboard'));

        $this->post('/logout');

        // Login Mahasiswa
        $resMhs = $this->post('/login', [
            'login'    => '2388010001',
            'password' => 'password123',
        ]);
        $resMhs->assertRedirect(route('mahasiswa.dashboard'));
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isMahasiswa());
        $this->assertNotNull(auth()->user()->mahasiswa, 'Mahasiswa harus memiliki relasi data mahasiswa');
    }

    /**
     * 5. Test Bridge API v2 endpoints (login, profil, logout).
     */
    public function test_bridge_api_v2_endpoints(): void
    {
        // 1. POST /api/v2/portal/login
        $loginRes = $this->postJson('/api/v2/portal/login', [
            'username' => '2388010001',
            'password' => 'password123',
        ]);
        $loginRes->assertStatus(200);
        $loginRes->assertJsonPath('status', 'success');
        $loginRes->assertJsonStructure([
            'status',
            'token',
            'data' => [
                'token',
                'user' => ['id', 'name', 'email', 'role', 'profile'],
            ],
        ]);

        // 2. GET /api/v2/profil
        $profilRes = $this->getJson('/api/v2/profil');
        $profilRes->assertStatus(200);
        $profilRes->assertJsonPath('status', 'success');
        $profilRes->assertJsonStructure([
            'status',
            'data' => [
                'system',
                'mahasiswa',
                'admin',
                'all_profiles',
            ],
        ]);

        // 3. POST /api/v2/logout
        $logoutRes = $this->postJson('/api/v2/logout');
        $logoutRes->assertStatus(200);
        $logoutRes->assertJsonPath('status', 'success');
    }

    /**
     * 6. Test rute letter-request.draft untuk mahasiswa.
     */
    public function test_letter_request_draft_routes_return_documents(): void
    {
        \App\Models\Pengaturan::set('periode_cuti_aktif', '1');
        \App\Models\Pengaturan::set('periode_aktif_kembali', '1');
        \App\Models\Pengaturan::set('periode_mutasi', '1');

        $mhsUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();
        $this->actingAs($mhsUser);

        foreach (['cuti', 'mutasi', 'aktif'] as $jenis) {
            $response = $this->get(route('letter-request.draft', $jenis));
            $response->assertStatus(200);
        }
    }

    /**
     * 7. Test alur Live Bridge API v2 (login -> token -> profil Bearer) saat aktif.
     */
    public function test_live_bridge_api_flow_with_login_and_profil_endpoints(): void
    {
        config(['services.bridge_api.enabled' => true]);
        config(['services.bridge_api.url' => 'https://bridge.ecampuz.test']);

        \Illuminate\Support\Facades\Http::fake([
            'https://bridge.ecampuz.test/api/v2/portal/login' => \Illuminate\Support\Facades\Http::response([
                'status' => 'success',
                'data' => [
                    'token' => 'mock-bearer-token-12345',
                    'user'  => [
                        'username' => '210101001',
                        'email'    => '210101001@uinssc.ac.id',
                        'role'     => 'mahasiswa',
                    ],
                ],
            ], 200),
            'https://bridge.ecampuz.test/api/v2/profil' => \Illuminate\Support\Facades\Http::response([
                'status' => 'success',
                'data' => [
                    'mahasiswa' => [
                        'nim'          => '210101001',
                        'nama'         => 'Mahasiswa Live API',
                        'prodi'        => 'Pendidikan Agama Islam',
                        'prodi_kode'   => 'PAI',
                        'semester'     => '6',
                        'tahun_masuk'  => '2021',
                        'nomor_hp'     => '081299998888',
                    ],
                ],
            ], 200),
        ]);

        $service = app(\App\Services\Auth\BridgeAuthService::class);
        $user = $service->authenticate('210101001', 'password123');

        $this->assertNotNull($user);
        $this->assertEquals('mahasiswa', $user->role);
        $this->assertNotNull($user->mahasiswa);
        $this->assertEquals('210101001', $user->mahasiswa->nim);
        $this->assertEquals('Mahasiswa Live API', $user->mahasiswa->nama_lengkap);

        \Illuminate\Support\Facades\Http::assertSent(function ($request) {
            return str_contains($request->url(), '/api/v2/portal/login') &&
                   $request['username'] === '210101001' &&
                   $request['password'] === 'password123';
        });

        \Illuminate\Support\Facades\Http::assertSent(function ($request) {
            return str_contains($request->url(), '/api/v2/profil') &&
                   $request->hasHeader('Authorization', 'Bearer mock-bearer-token-12345');
        });
    }

    /**
     * 8. Test saat server portal offline/gagal, login beralih ke fallback tanpa error 500.
     */
    public function test_bridge_api_server_offline_falls_back_gracefully_without_500(): void
    {
        config(['services.bridge_api.enabled' => true]);
        config(['services.bridge_api.url' => 'https://offline-server.test']);

        \Illuminate\Support\Facades\Http::fake([
            'https://offline-server.test/*' => \Illuminate\Support\Facades\Http::response(null, 503),
        ]);

        // Login via form harus fallback ke database lokal tanpa error 500
        $response = $this->post('/login', [
            'login'    => 'admin@uinssc.ac.id',
            'password' => 'password123',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated();
        $this->assertTrue(auth()->user()->isAdmin());
    }

    /**
     * 9. Test middleware mengizinkan role 'admin', 'tu', dan 'superadmin' mengakses path /admin/* tanpa 403.
     */
    public function test_all_admin_roles_allowed_to_access_admin_paths_without_403(): void
    {
        // 1. Role 'tu' (admin TU)
        $tuUser = User::where('email', 'admin@uinssc.ac.id')->firstOrFail();
        $this->actingAs($tuUser);
        $resTu = $this->get('/admin/dashboard');
        $resTu->assertStatus(200);

        $resTuPengajuan = $this->get('/admin/pengajuan');
        $resTuPengajuan->assertStatus(200);

        $resTuDashboard = $this->get('/dashboard');
        $resTuDashboard->assertRedirect(route('admin.dashboard'));

        // 2. Role 'superadmin'
        $superUser = User::where('email', 'superadmin@uinssc.ac.id')->firstOrFail();
        $this->actingAs($superUser);
        $resSuper = $this->get('/admin/dashboard');
        $resSuper->assertStatus(200);

        $resSuperAkun = $this->get('/admin/akun');
        $resSuperAkun->assertStatus(200);

        $resSuperDashboard = $this->get('/dashboard');
        $resSuperDashboard->assertRedirect(route('admin.dashboard'));
    }
}

