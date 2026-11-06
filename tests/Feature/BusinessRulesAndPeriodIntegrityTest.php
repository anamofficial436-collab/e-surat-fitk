<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pejabat;
use App\Models\Pengajuan;
use App\Models\Pengaturan;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessRulesAndPeriodIntegrityTest extends TestCase
{
    use DatabaseTransactions;

    protected User $superAdmin;
    protected User $regularAdmin;
    protected User $mahasiswaUser;
    protected Mahasiswa $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->superAdmin = User::where('email', 'superadmin@uinssc.ac.id')->firstOrFail();
        $this->regularAdmin = User::where('email', 'admin@uinssc.ac.id')->firstOrFail();
        $this->mahasiswaUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();
        $this->mahasiswa = $this->mahasiswaUser->mahasiswa;
    }

    protected function tearDown(): void
    {
        Pengaturan::set('periode_cuti_aktif', '1');
        Pengaturan::set('periode_aktif_kembali', '1');
        Pengaturan::set('periode_mutasi', '1');

        parent::tearDown();
    }

    /**
     * 1. Validasi Program Studi: 13 jurusan lengkap FITK tersedia di basis data.
     */
    public function test_all_13_prodi_exist_in_database(): void
    {
        $this->assertGreaterThanOrEqual(13, ProgramStudi::count());
        $this->assertTrue(ProgramStudi::where('nama', 'like', '%Informatika%')->exists());
        $this->assertTrue(ProgramStudi::where('nama', 'like', '%Pendidikan Agama Islam%')->exists());
    }

    /**
     * 2. Hak Akses Kelola Akun: Super Admin diizinkan, Admin biasa ditolak 403.
     */
    public function test_super_admin_vs_regular_admin_access_on_akun_management(): void
    {
        // Super Admin boleh akses
        $this->actingAs($this->superAdmin);
        $resSuper = $this->get(route('admin.akun.index'));
        $resSuper->assertStatus(200);

        // Admin biasa ditolak 403
        $this->actingAs($this->regularAdmin);
        $resRegular = $this->get(route('admin.akun.index'));
        $resRegular->assertStatus(403);

        // Di layout sidebar admin biasa, menu kelola akun tidak muncul
        $resDash = $this->get(route('admin.dashboard'));
        $resDash->assertStatus(200);
        $resDash->assertDontSee(route('admin.akun.index'));
    }

    /**
     * 3. Kontrol Periode 3 Surat Mandiri: Membuka/menutup periode cuti, aktif, dan mutasi secara independen.
     */
    public function test_independent_period_controls(): void
    {
        $this->actingAs($this->superAdmin);

        // Awalnya semua buka ('1')
        Pengaturan::set('periode_cuti_aktif', '1');
        Pengaturan::set('periode_aktif_kembali', '1');
        Pengaturan::set('periode_mutasi', '1');

        // Toggle Cuti -> Tutup ('0')
        $this->post(route('admin.pengaturan.update'), ['toggle_periode_cuti' => '1'])->assertRedirect();
        $this->assertEquals('0', Pengaturan::get('periode_cuti_aktif'));
        $this->assertEquals('1', Pengaturan::get('periode_aktif_kembali'));
        $this->assertEquals('1', Pengaturan::get('periode_mutasi'));

        // Toggle Aktif -> Tutup ('0')
        $this->post(route('admin.pengaturan.update'), ['toggle_periode_aktif' => '1'])->assertRedirect();
        $this->assertEquals('0', Pengaturan::get('periode_aktif_kembali'));
        $this->assertEquals('1', Pengaturan::get('periode_mutasi'));

        // Toggle Mutasi -> Tutup ('0')
        $this->post(route('admin.pengaturan.update'), ['toggle_periode_mutasi' => '1'])->assertRedirect();
        $this->assertEquals('0', Pengaturan::get('periode_mutasi'));
    }

    /**
     * 4. Unduh Lembar Persetujuan: Ditolak jika periode surat terkait ditutup.
     */
    public function test_download_draft_persetujuan_blocked_when_period_closed(): void
    {
        $this->actingAs($this->mahasiswaUser);

        // Tutup periode cuti, buka periode aktif
        Pengaturan::set('periode_cuti_aktif', '0');
        Pengaturan::set('periode_aktif_kembali', '1');

        // Cuti ditolak
        $resCuti = $this->get(route('letter-request.draft', 'cuti'));
        $resCuti->assertRedirect();
        $resCuti->assertSessionHas('error');

        // Aktif diizinkan (200)
        $resAktif = $this->get(route('letter-request.draft', 'aktif'));
        $resAktif->assertStatus(200);
    }

    /**
     * 5. Validasi Anti-Spam Pengajuan: Mahasiswa tidak dapat mengajukan surat jika pengajuan sejenis masih diproses.
     */
    public function test_anti_spam_validation_rejects_duplicate_in_progress_submission(): void
    {
        $this->actingAs($this->mahasiswaUser);

        $jenisCuti = JenisSurat::where('nama', 'like', '%Cuti%')->firstOrFail();
        Pengaturan::set('periode_cuti_aktif', '1');

        // Simulasikan ada pengajuan cuti yang masih berstatus DIAJUKAN
        $existingPengajuan = Pengajuan::create([
            'nomor_pengajuan' => 'SR-TEST-PENDING-001',
            'mahasiswa_id'    => $this->mahasiswa->id,
            'jenis_surat_id'  => $jenisCuti->id,
            'status'          => 'DIAJUKAN',
            'keperluan'       => 'Cuti semester genap',
        ]);

        // Coba ajukan surat cuti lagi -> wajib ditolak dengan alert
        $response = $this->from(route('mahasiswa.pengajuan.create'))->post(route('mahasiswa.pengajuan.store'), [
            'jenis_surat_id' => $jenisCuti->id,
            'keperluan'      => 'Pengajuan cuti ganda coba-coba',
            'semester'       => '5',
        ]);

        $response->assertRedirect(route('mahasiswa.pengajuan.create'));
        $response->assertSessionHasErrors('anti_spam');
        $errorMsg = session('errors')->first('anti_spam');
        $this->assertStringContainsString('masih memiliki pengajuan', $errorMsg);
    }

    /**
     * 6. Pejabat CRUD: Tambah, update, toggle aktif, dan hapus pejabat penandatangan.
     */
    public function test_pejabat_crud_operations(): void
    {
        $this->actingAs($this->superAdmin);

        // Create
        $resCreate = $this->post(route('admin.pejabat.store'), [
            'nama'    => 'Dr. H. Contoh Pejabat, M.Pd',
            'jabatan' => 'Wakil Dekan III',
            'nip'     => '198501012015011001',
            'pangkat' => 'Penata (III/c)',
            'kode'    => 'WADEK3',
        ]);
        $resCreate->assertRedirect();
        $pejabat = Pejabat::where('kode', 'WADEK3')->firstOrFail();
        $this->assertEquals('Dr. H. Contoh Pejabat, M.Pd', $pejabat->nama);

        // Update
        $this->put(route('admin.pejabat.update', $pejabat->id), [
            'nama'    => 'Prof. Dr. H. Contoh Pejabat, M.Pd',
            'jabatan' => 'Wakil Dekan III Bidang Kemahasiswaan',
            'nip'     => '198501012015011001',
            'pangkat' => 'Pembina (IV/a)',
            'kode'    => 'WADEK3',
        ])->assertRedirect();
        $pejabat->refresh();
        $this->assertEquals('Prof. Dr. H. Contoh Pejabat, M.Pd', $pejabat->nama);

        // Toggle Aktif
        $this->post(route('admin.pejabat.toggle', $pejabat->id))->assertRedirect();
        $pejabat->refresh();
        $this->assertFalse($pejabat->aktif);

        // Destroy
        $this->delete(route('admin.pejabat.destroy', $pejabat->id))->assertRedirect();
        $this->assertNull(Pejabat::where('kode', 'WADEK3')->first());
    }

    /**
     * 7. Sinkronisasi Periode: Kontrol status buka/tutup periode cuti/mutasi/aktif secara real-time.
     */
    public function test_landing_and_dashboard_synchronize_periods_realtime(): void
    {
        // 1. Saat semua periode dibuka ('1')
        Pengaturan::set('periode_cuti_aktif', '1');
        Pengaturan::set('periode_aktif_kembali', '1');
        Pengaturan::set('periode_mutasi', '1');

        $resDraftOpen = $this->get(route('draft.show', 'cuti'));
        $resDraftOpen->assertStatus(200);
        $resDraftOpen->assertSee('LEMBAR PERSETUJUAN CUTI KULIAH');

        // Form Buat Pengajuan dapat diakses mahasiswa
        $this->actingAs($this->mahasiswaUser);
        $resCreate = $this->get(route('mahasiswa.pengajuan.create'));
        $resCreate->assertStatus(200);

        // 2. Tutup Periode Cuti ('0'), biarkan Aktif dan Mutasi terbuka ('1')
        Pengaturan::set('periode_cuti_aktif', '0');
        Pengaturan::set('periode_aktif_kembali', '1');
        Pengaturan::set('periode_mutasi', '1');

        // Draft publik /draf/cuti diblokir saat periode cuti ditutup
        $resDraftCuti = $this->get(route('draft.show', 'cuti'));
        $resDraftCuti->assertRedirect();
        $resDraftCuti->assertSessionHas('error');

        // Draf aktif tetap 200 karena periode aktif masih '1'
        $resDraftAktif = $this->get(route('draft.show', 'aktif'));
        $resDraftAktif->assertStatus(200);
        $resDraftAktif->assertSee('LEMBAR PERSETUJUAN AKTIF KEMBALI KULIAH');

        // Draf mutasi tetap 200 karena periode mutasi masih '1'
        $resDraftMutasi = $this->get(route('draft.show', 'mutasi'));
        $resDraftMutasi->assertStatus(200);
        $resDraftMutasi->assertSee('LEMBAR PERSETUJUAN MUTASI / KELUAR');
    }
}
