<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BerkasPengajuan;
use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\Revisi;
use App\Models\StatusLog;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Fase4AdminPengajuanTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;
    protected Admin $admin;
    protected User $mhsUser;
    protected Mahasiswa $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::where('email', 'admin@uinssc.ac.id')->firstOrFail();
        $this->admin = Admin::firstOrCreate(
            ['user_id' => $this->adminUser->id],
            [
                'nama' => 'Admin TU FITK',
                'jabatan' => 'Staf Tata Usaha FITK',
                'is_super_admin' => true,
            ]
        );

        $this->mhsUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();
        $this->mahasiswa = Mahasiswa::where('user_id', $this->mhsUser->id)->firstOrFail();
    }

    private function buatPengajuan(string $status = 'DIAJUKAN', int $jumlahBerkas = 2): Pengajuan
    {
        $jenis = JenisSurat::where('layout_surat', 'BEASISWA')->first() ?? JenisSurat::first();

        $pengajuan = Pengajuan::create([
            'nomor_pengajuan' => 'PGJ-' . date('Y') . '-' . substr(uniqid(), -6),
            'mahasiswa_id' => $this->mahasiswa->id,
            'jenis_surat_id' => $jenis->id,
            'status' => $status,
            'semester' => 4,
            'semester_jenis' => 'Genap',
            'nama_beasiswa' => 'Djarum Beasiswa Plus',
        ]);

        for ($i = 1; $i <= $jumlahBerkas; $i++) {
            BerkasPengajuan::create([
                'pengajuan_id' => $pengajuan->id,
                'nama_file' => "berkas_{$i}.pdf",
                'path' => "berkas/test_{$i}.pdf",
                'label' => "Syarat {$i}",
                'tipe_file' => 'application/pdf',
                'ukuran_bytes' => 102400,
                'status' => 'MENUNGGU',
                'uploaded_at' => now(),
            ]);
        }

        return $pengajuan;
    }

    public function test_admin_can_access_pengajuan_masuk_list()
    {
        $p = $this->buatPengajuan();

        $response = $this->actingAs($this->adminUser)->get(route('admin.pengajuan.index'));

        $response->assertStatus(200);
        $response->assertSee('Pengajuan Masuk');
        $response->assertSee($p->nomor_pengajuan);
        $response->assertSee($this->mahasiswa->nama);
    }

    public function test_admin_can_filter_and_search_pengajuan()
    {
        $p1 = $this->buatPengajuan('DIAJUKAN');
        $p2 = Pengajuan::create([
            'nomor_pengajuan' => 'PGJ-' . date('Y') . '-' . substr(uniqid(), -6),
            'mahasiswa_id' => $this->mahasiswa->id,
            'jenis_surat_id' => JenisSurat::first()->id,
            'status' => 'SELESAI',
        ]);

        // Search by nomor
        $resNomor = $this->actingAs($this->adminUser)->get(route('admin.pengajuan.index', ['q' => $p2->nomor_pengajuan]));
        $resNomor->assertSee($p2->nomor_pengajuan);
        $resNomor->assertDontSee($p1->nomor_pengajuan);

        // Filter by status
        $resStatus = $this->actingAs($this->adminUser)->get(route('admin.pengajuan.index', ['status' => 'DIAJUKAN']));
        $resStatus->assertSee($p1->nomor_pengajuan);
        $resStatus->assertDontSee($p2->nomor_pengajuan);
    }

    public function test_admin_can_view_pengajuan_detail_without_ocr_elements()
    {
        $pengajuan = $this->buatPengajuan();

        $response = $this->actingAs($this->adminUser)->get(route('admin.pengajuan.show', $pengajuan->id));

        $response->assertStatus(200);
        $response->assertSee($pengajuan->nomor_pengajuan);
        $response->assertSee($this->mahasiswa->nama);
        $response->assertSee('Berkas Persyaratan');
        $response->assertSee('Lihat Berkas');

        // Pastikan OCR badges & OCR sections TIDAK ADA
        $response->assertDontSee('OCR: Nama/NIM Terdeteksi');
        $response->assertDontSee('OCR: Perlu Dicek Manual');
        $response->assertDontSee('Lihat teks hasil OCR');
    }

    public function test_admin_can_mark_berkas_valid_and_tidak_valid()
    {
        $pengajuan = $this->buatPengajuan();
        $berkas = $pengajuan->berkas->first();

        // Tandai Valid
        $resValid = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.tandai-berkas', $pengajuan->id), [
                'berkas_id' => $berkas->id,
                'status' => 'VALID',
            ]);
        $resValid->assertRedirect();
        $resValid->assertSessionHas('success', 'Berkas ditandai valid.');
        $this->assertEquals('VALID', $berkas->fresh()->status);

        // Tandai Tidak Valid
        $resInvalid = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.tandai-berkas', $pengajuan->id), [
                'berkas_id' => $berkas->id,
                'status' => 'TIDAK_VALID',
            ]);
        $resInvalid->assertRedirect();
        $resInvalid->assertSessionHas('success', 'Berkas ditandai tidak valid.');
        $this->assertEquals('TIDAK_VALID', $berkas->fresh()->status);
    }

    public function test_aturan_bisnis_1_cannot_approve_if_any_berkas_not_valid()
    {
        $pengajuan = $this->buatPengajuan('DIAJUKAN', 2);
        // Satu valid, satu masih menunggu
        $pengajuan->berkas[0]->update(['status' => 'VALID']);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.setujui', $pengajuan->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Tidak bisa disetujui', session('error'));
        $this->assertEquals('DIAJUKAN', $pengajuan->fresh()->status);
    }

    public function test_aturan_bisnis_1_can_approve_when_all_berkas_are_valid()
    {
        $pengajuan = $this->buatPengajuan('DIAJUKAN', 2);
        foreach ($pengajuan->berkas as $b) {
            $b->update(['status' => 'VALID']);
        }

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.setujui', $pengajuan->id));

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Pengajuan berhasil disetujui.');

        $this->assertEquals('DISETUJUI', $pengajuan->fresh()->status);
        $this->assertDatabaseHas('status_log', [
            'pengajuan_id' => $pengajuan->id,
            'status' => 'DISETUJUI',
        ]);
    }

    public function test_aturan_bisnis_2_cannot_request_revisi_if_all_berkas_already_valid()
    {
        $pengajuan = $this->buatPengajuan('DIAJUKAN', 2);
        foreach ($pengajuan->berkas as $b) {
            $b->update(['status' => 'VALID']);
        }

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.revisi', $pengajuan->id), [
                'catatan' => 'Mohon unggah ulang berkas yang benar.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');
        $this->assertStringContainsString('Semua berkas sudah ditandai Valid', session('error'));
        $this->assertEquals('DIAJUKAN', $pengajuan->fresh()->status);
    }

    public function test_aturan_bisnis_2_catatan_revisi_must_be_at_least_5_characters()
    {
        $pengajuan = $this->buatPengajuan('DIAJUKAN', 2);
        $pengajuan->berkas[0]->update(['status' => 'TIDAK_VALID']);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.revisi', $pengajuan->id), [
                'catatan' => 'test', // < 5 karakter
            ]);

        $response->assertSessionHasErrors('catatan');
        $this->assertEquals('DIAJUKAN', $pengajuan->fresh()->status);
    }

    public function test_aturan_bisnis_2_can_request_revisi_when_berkas_invalid()
    {
        $pengajuan = $this->buatPengajuan('DIAJUKAN', 2);
        $pengajuan->berkas[0]->update(['status' => 'TIDAK_VALID']);

        $catatan = 'Berkas transkrip nilai belum dilegalisir stempel basah.';
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.revisi', $pengajuan->id), [
                'catatan' => $catatan,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Catatan revisi berhasil dikirim ke mahasiswa.');

        $this->assertEquals('PERLU_REVISI', $pengajuan->fresh()->status);

        $this->assertDatabaseHas('revisi', [
            'pengajuan_id' => $pengajuan->id,
            'admin_id' => $this->admin->id,
            'catatan' => $catatan,
        ]);

        $this->assertDatabaseHas('status_log', [
            'pengajuan_id' => $pengajuan->id,
            'status' => 'PERLU_REVISI',
            'catatan' => $catatan,
        ]);
    }

    public function test_koreksi_1_berkas_status_locked_after_approval()
    {
        $pengajuan = $this->buatPengajuan('DISETUJUI', 2);
        foreach ($pengajuan->berkas as $b) {
            $b->update(['status' => 'VALID']);
        }
        $berkas = $pengajuan->berkas->first();

        // 1. Cek di halaman show tombol disabled dengan judul / gembok
        $resShow = $this->actingAs($this->adminUser)->get(route('admin.pengajuan.show', $pengajuan->id));
        $resShow->assertStatus(200);
        $resShow->assertSee('Pengajuan sudah disetujui, status berkas dikunci');

        // 2. Cek di server: POST tandai-berkas ditolak
        $resPost = $this->actingAs($this->adminUser)
            ->post(route('admin.pengajuan.tandai-berkas', $pengajuan->id), [
                'berkas_id' => $berkas->id,
                'status' => 'TIDAK_VALID',
            ]);

        $resPost->assertRedirect();
        $resPost->assertSessionHas('error', 'Pengajuan sudah disetujui, status berkas tidak dapat diubah.');

        // Status berkas tidak boleh berubah di DB
        $this->assertEquals('VALID', $berkas->fresh()->status);
    }
}
