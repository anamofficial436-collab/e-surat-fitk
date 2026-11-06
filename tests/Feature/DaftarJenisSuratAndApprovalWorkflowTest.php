<?php

namespace Tests\Feature;

use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\Prodi;
use App\Models\User;
use App\Services\ApprovalWorkflowService;
use App\Services\SuratService;
use Tests\TestCase;

class DaftarJenisSuratAndApprovalWorkflowTest extends TestCase
{
    protected User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::firstOrCreate(
            ['email' => 'admin_test@fitk.uinssc.ac.id'],
            [
                'name'     => 'Admin Persuratan FITK',
                'password' => bcrypt('password'),
                'role'     => 'admin',
            ]
        );
    }

    /**
     * Test Daftar Jenis Surat menampilkan kolom Lembar Persetujuan dan status terintegrasi.
     */
    public function test_admin_can_view_jenis_surat_index_with_approval_column(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.jenis-surat.index'));

        $response->assertStatus(200);
        $response->assertSee('Lembar Persetujuan (Approval)');
        $response->assertSee('Terintegrasi');
        $response->assertSee('Stub API');
        $response->assertSee('Word Editor');
    }

    /**
     * Test halaman Word Editor naskah surat TIDAK BOLEH KOSONG saat dibuka admin.
     */
    public function test_editor_content_is_never_empty_and_loads_full_document(): void
    {
        $skCuti = JenisSurat::where('kode_jenis', 'SKCUTIKULI')->first();
        $this->assertNotNull($skCuti);

        $response = $this->actingAs($this->adminUser)->get(route('admin.jenis-surat.edit', $skCuti->id));

        $response->assertStatus(200);
        $response->assertSee('WORD EDITOR');
        $response->assertSee('KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN');
        $response->assertSee('LEMBAR PERSETUJUAN CUTI KULIAH');
        $response->assertSee('Dosen Pembimbing Akademik');
        $response->assertSee('Ketua Jurusan / Kaprodi (Kajur)');
    }

    /**
     * Test admin dapat memperbarui pengaturan Lembar Persetujuan dan naskah surat.
     */
    public function test_admin_can_update_approval_workflow_and_naskah_surat(): void
    {
        $skCuti = JenisSurat::where('kode_jenis', 'SKCUTIKULI')->first();

        $response = $this->actingAs($this->adminUser)->put(route('admin.jenis-surat.update', $skCuti->id), [
            'nama'                   => 'SK Cuti Kuliah S1 FITK Updated',
            'layout_surat'           => 'SK_CUTI',
            'penandatangan'          => 'DEKAN',
            'kategori'               => 'PERORANGAN',
            'butuh_persetujuan'      => '1',
            'approval_dosen_pa'      => '1',
            'approval_kajur'         => '1',
            'approval_dekan'         => '1',
            'keterangan_persetujuan' => 'Wajib diverifikasi Dosen PA, Kajur (Stub API), dan Dekan.',
            'content_template'       => $skCuti->content_template,
        ]);

        $response->assertRedirect(route('admin.jenis-surat.index'));
        $response->assertSessionHas('success');

        $skCuti->refresh();
        $this->assertEquals('SK Cuti Kuliah S1 FITK Updated', $skCuti->nama);
        $this->assertTrue((bool)$skCuti->butuh_persetujuan);
        $this->assertTrue((bool)$skCuti->approval_dosen_pa);
        $this->assertTrue((bool)$skCuti->approval_kajur);
        $this->assertTrue((bool)$skCuti->approval_dekan);
    }

    /**
     * Test ApprovalWorkflowService menyediakan alur Dosen PA, Dekan, dan Kajur (Stub API aman).
     */
    public function test_approval_workflow_service_provides_safe_kajur_stub_and_portal_integration(): void
    {
        $prodi = Prodi::firstOrCreate(
            ['kode_prodi' => 'PAI_TEST'],
            [
                'nama_prodi'   => 'Pendidikan Agama Islam',
                'jurusan'      => 'Tarbiyah',
                'nama_kaprodi' => 'Dr. H. Ahmad Kaprodi, M.Pd',
                'nip_kaprodi'  => '198001012005011001',
            ]
        );

        $mhsUser = User::firstOrCreate(
            ['email' => 'mhs_approval_test@fitk.uinssc.ac.id'],
            [
                'name'     => 'Ahmad Mahasiswa Approval',
                'password' => bcrypt('password'),
                'role'     => 'mahasiswa',
            ]
        );

        $mhs = Mahasiswa::firstOrCreate(
            ['nim' => '2026110099'],
            [
                'user_id'       => $mhsUser->id,
                'prodi_id'      => $prodi->id,
                'nama_lengkap'  => 'Ahmad Mahasiswa Approval',
                'program_studi' => 'Pendidikan Agama Islam',
                'semester'      => 5,
                'tahun_masuk'   => 2022,
                'alamat'        => 'Jl. Perjuangan Cirebon',
                'no_whatsapp'   => '08123456789',
                'nama_dosen_pa' => 'Dr. H. Budi PA, M.Ag',
                'nip_dosen_pa'  => '197505052000031002',
            ]
        );

        $skCuti = JenisSurat::where('kode_jenis', 'SKCUTIKULI')->first();

        $pengajuan = Pengajuan::create([
            'nomor_pengajuan' => SuratService::generateNomorPengajuan(),
            'mahasiswa_id'    => $mhs->id,
            'jenis_surat_id'  => $skCuti->id,
            'status'          => 'DIAJUKAN',
            'keperluan'       => 'Cuti 1 semester karena urusan keluarga',
            'data_tambahan'   => [],
        ]);

        $steps = ApprovalWorkflowService::getFlowSteps($pengajuan);

        // 1. Verifikasi Dosen PA
        $this->assertArrayHasKey('dosen_pa', $steps);
        $this->assertEquals('Dr. H. Budi PA, M.Ag', $steps['dosen_pa']['nama']);
        $this->assertEquals('197505052000031002', $steps['dosen_pa']['nip']);

        // 2. Verifikasi Kajur Stub
        $this->assertArrayHasKey('kajur', $steps);
        $this->assertTrue($steps['kajur']['is_stub']);
        $this->assertEquals('Dr. H. Ahmad Kaprodi, M.Pd', $steps['kajur']['nama']);
        $this->assertEquals('DISETUJUI_STUB', $steps['kajur']['status']);

        // 3. Verifikasi Dekan
        $this->assertArrayHasKey('dekan', $steps);
        $this->assertNotEmpty($steps['dekan']['nama']);

        // Test Call Kajur Stub API (Aman tanpa exception)
        $stubRes = ApprovalWorkflowService::callKajurApiStub('2026110099', 'PAI_TEST');
        $this->assertTrue($stubRes['success']);
        $this->assertEquals('STUB_SAFE_MODE', $stubRes['status']);

        // Test Process step
        $processed = ApprovalWorkflowService::processStep($pengajuan, 'dosen_pa', 'setujui', 'Disetujui oleh Dosen PA');
        $this->assertTrue($processed);

        $stepsAfter = ApprovalWorkflowService::getFlowSteps($pengajuan);
        $this->assertEquals('DISETUJUI', $stepsAfter['dosen_pa']['status']);
    }

    /**
     * Test kondisional form Lembar Persetujuan: hanya tampil pada SK Cuti, SK Aktif, dan Mutasi,
     * dan disembunyikan pada surat lainnya (seperti SKL atau Observasi).
     */
    public function test_approval_settings_card_is_conditionally_displayed_only_for_cuti_aktif_and_mutasi(): void
    {
        // 1. Cuti: HARUS TAMPIL
        $skCuti = JenisSurat::where('kode_jenis', 'SKCUTIKULI')->first();
        $responseCuti = $this->actingAs($this->adminUser)->get(route('admin.jenis-surat.edit', $skCuti->id));
        $responseCuti->assertStatus(200);
        $responseCuti->assertSee('Pengaturan Lembar Persetujuan & Alur Portal TTD');
        $responseCuti->assertSee('Lembar Persetujuan');

        // 2. Mutasi: HARUS TAMPIL
        $suratMutasi = JenisSurat::where('kode_jenis', 'SURATPENGA')->first();
        if ($suratMutasi) {
            $responseMutasi = $this->actingAs($this->adminUser)->get(route('admin.jenis-surat.edit', $suratMutasi->id));
            $responseMutasi->assertStatus(200);
            $responseMutasi->assertSee('Pengaturan Lembar Persetujuan & Alur Portal TTD');
        }

        // 3. SKL / Surat Keterangan Lulus: TIDAK BOLEH TAMPIL
        $skl = JenisSurat::where('kode_jenis', 'SURATKETER')->first();
        if ($skl) {
            $responseSkl = $this->actingAs($this->adminUser)->get(route('admin.jenis-surat.edit', $skl->id));
            $responseSkl->assertStatus(200);
            $responseSkl->assertDontSee('Pengaturan Lembar Persetujuan & Alur Portal TTD');
            $responseSkl->assertDontSee('+ Lembar Persetujuan');
        }

        // 4. Observasi: TIDAK BOLEH TAMPIL
        $observasi = JenisSurat::where('kode_jenis', 'SURATIZINO')->first();
        if ($observasi) {
            $responseObs = $this->actingAs($this->adminUser)->get(route('admin.jenis-surat.edit', $observasi->id));
            $responseObs->assertStatus(200);
            $responseObs->assertDontSee('Pengaturan Lembar Persetujuan & Alur Portal TTD');
            $responseObs->assertDontSee('+ Lembar Persetujuan');
        }
    }
}
