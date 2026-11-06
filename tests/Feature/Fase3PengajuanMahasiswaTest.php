<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BerkasPengajuan;
use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\PersyaratanBerkas;
use App\Models\Revisi;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class Fase3PengajuanMahasiswaTest extends TestCase
{
    use DatabaseTransactions;

    protected $mahasiswaUser;
    protected $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->mahasiswaUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();
        $this->mahasiswa = $this->mahasiswaUser->mahasiswa;
    }

    /**
     * Mahasiswa dapat membuka form pengajuan surat.
     */
    public function test_mahasiswa_can_view_create_pengajuan_form()
    {
        $response = $this->actingAs($this->mahasiswaUser)->get('/mahasiswa/pengajuan/buat');
        $response->assertStatus(200);
        $response->assertSee('Ajukan Surat');
        $response->assertSee('Data Mahasiswa');
        $response->assertSee('Data Surat');
        $response->assertSee('Upload Berkas');
        $response->assertSee('Konfirmasi');
    }

    /**
     * Pengajuan Surat Izin Observasi Mata Kuliah (Kategori KELOMPOK).
     * Observasi tidak memiliki persyaratan berkas — langsung submit tanpa berkas.
     */
    public function test_submitting_izin_observasi_kelompok_success()
    {
        $jenis = JenisSurat::where('nama', 'Surat Izin Observasi Mata Kuliah')->first();

        $response = $this->actingAs($this->mahasiswaUser)->post('/mahasiswa/pengajuan', [
            'jenis_surat_id' => $jenis->id,
            'tujuan_surat' => 'Kepala SDN 1 Cirebon',
            'mata_kuliah' => 'Pembelajaran Tematik Terpadu',
            'lokasi_kegiatan' => 'SDN 1 Cirebon',
            'alamat_kegiatan' => 'Jl. Kartini No. 5, Kota Cirebon',
            'anggota_nama' => ['Ahmad Fauzi', 'Budi Santoso'],
            'anggota_nim' => ['2388010022', '2388010023'],
        ]);

        $pengajuan = Pengajuan::where('mahasiswa_id', $this->mahasiswa->id)
            ->where('jenis_surat_id', $jenis->id)
            ->latest()
            ->first();

        $this->assertNotNull($pengajuan);
        $response->assertRedirect('/mahasiswa/pengajuan/' . $pengajuan->id);
        $response->assertSessionHas('success', 'Pengajuan surat berhasil dikirim.');

        $this->assertEquals('DIAJUKAN', $pengajuan->status);
        $this->assertStringStartsWith('PGJ-', $pengajuan->nomor_pengajuan);
        $this->assertCount(2, $pengajuan->anggota);
        // Observasi tidak memiliki persyaratan berkas
        $this->assertCount(0, $pengajuan->berkas);
    }

    /**
     * Pengajuan Surat Rekomendasi Beasiswa (PERORANGAN).
     */
    public function test_submitting_beasiswa_success()
    {
        $jenis = JenisSurat::where('nama', 'Surat Rekomendasi Beasiswa')->first();
        $syarat = PersyaratanBerkas::where('jenis_surat_id', $jenis->id)->get()->keyBy('nama');

        $fileKtm = UploadedFile::fake()->create('scan_ktm.jpg', 200, 'image/jpeg');
        $fileUkt = UploadedFile::fake()->create('bukti_ukt.pdf', 400, 'application/pdf');

        $response = $this->actingAs($this->mahasiswaUser)->post('/mahasiswa/pengajuan', [
            'jenis_surat_id' => $jenis->id,
            'semester' => '4',
            'semester_jenis' => 'Genap',
            'nama_beasiswa' => 'Beasiswa Prestasi Akademik',
            'berkas' => [
                $syarat['Scan KTM']->id => $fileKtm,
                $syarat['Scan Bukti Pembayaran UKT']->id => $fileUkt,
            ],
        ]);

        $pengajuan = Pengajuan::where('mahasiswa_id', $this->mahasiswa->id)
            ->where('jenis_surat_id', $jenis->id)
            ->latest()
            ->first();

        $this->assertNotNull($pengajuan);
        $response->assertRedirect('/mahasiswa/pengajuan/' . $pengajuan->id);
        $this->assertEquals('4', $pengajuan->semester);
        $this->assertEquals('Genap', $pengajuan->semester_jenis);
        $this->assertEquals('Beasiswa Prestasi Akademik', $pengajuan->nama_beasiswa);
        $this->assertCount(2, $pengajuan->berkas);
    }

    /**
     * Pengajuan Surat Keterangan Lulus (PERORANGAN).
     */
    public function test_submitting_keterangan_lulus_success()
    {
        $jenis = JenisSurat::where('nama', 'Surat Keterangan Lulus')->first();
        $syarat = PersyaratanBerkas::where('jenis_surat_id', $jenis->id)->get()->keyBy('nama');

        $fileCover = UploadedFile::fake()->create('cover_skripsi.pdf', 300, 'application/pdf');
        $filePengesahan = UploadedFile::fake()->create('lembar_pengesahan.pdf', 300, 'application/pdf');

        $response = $this->actingAs($this->mahasiswaUser)->post('/mahasiswa/pengajuan', [
            'jenis_surat_id' => $jenis->id,
            'tanggal_munaqosah' => '2026-09-10',
            'tanggal_yudisium' => '2026-10-05',
            'judul_kegiatan' => 'PENGEMBANGAN SISTEM E-SURAT BERBASIS FRAMEWORK LARAVEL',
            'berkas' => [
                $syarat['Cover Skripsi']->id => $fileCover,
                $syarat['Lembar Pengesahan Skripsi']->id => $filePengesahan,
            ],
        ]);

        $pengajuan = Pengajuan::where('mahasiswa_id', $this->mahasiswa->id)
            ->where('jenis_surat_id', $jenis->id)
            ->latest()
            ->first();

        $this->assertNotNull($pengajuan);
        $response->assertRedirect('/mahasiswa/pengajuan/' . $pengajuan->id);
        $this->assertEquals('2026-09-10', $pengajuan->tanggal_munaqosah->format('Y-m-d'));
        $this->assertEquals('2026-10-05', $pengajuan->tanggal_yudisium->format('Y-m-d'));
    }

    /**
     * Pengajuan Surat SK Pembimbing Skripsi (Varian Membuat SK Baru & Judul otomatis Kapital).
     */
    public function test_submitting_sk_pembimbing_baru_success()
    {
        $jenis = JenisSurat::where('nama', 'Surat SK Pembimbing Skripsi')->first();
        $syarat = PersyaratanBerkas::where('jenis_surat_id', $jenis->id)
            ->where('varian', 'Membuat SK Baru')
            ->get()
            ->keyBy('nama');

        $fileUkt = UploadedFile::fake()->create('ukt.pdf', 250, 'application/pdf');
        $filePerbaikan = UploadedFile::fake()->create('perbaikan.pdf', 250, 'application/pdf');
        $filePengesahan = UploadedFile::fake()->create('pengesahan.pdf', 250, 'application/pdf');

        $response = $this->actingAs($this->mahasiswaUser)->post('/mahasiswa/pengajuan', [
            'jenis_surat_id' => $jenis->id,
            'keperluan' => 'Membuat SK Baru',
            'judul_kegiatan' => 'penerapan kecerdasan buatan pada sistem e-surat',
            'pembimbing_1' => 'Dr. H. Ahmad Khomaini Syafeie, S.Pd., M.Ag',
            'pembimbing_2' => 'Drs. H. Mahfud, M.Ag',
            'berkas' => [
                $syarat['Bukti Pembayaran UKT / Rekap Pembayaran UKT']->id => $fileUkt,
                $syarat['Lembar Perbaikan Proposal Skripsi']->id => $filePerbaikan,
                $syarat['Lembar Pengesahan Proposal Skripsi (sudah ditandatangani Dekan / Wakil Dekan I)']->id => $filePengesahan,
            ],
        ]);

        $pengajuan = Pengajuan::where('mahasiswa_id', $this->mahasiswa->id)
            ->where('jenis_surat_id', $jenis->id)
            ->latest()
            ->first();

        $this->assertNotNull($pengajuan);
        $response->assertRedirect('/mahasiswa/pengajuan/' . $pengajuan->id);
        // Server otomatis mengubah ke HURUF KAPITAL
        $this->assertEquals('PENERAPAN KECERDASAN BUATAN PADA SISTEM E-SURAT', $pengajuan->judul_kegiatan);
        $this->assertEquals('Membuat SK Baru', $pengajuan->keperluan);
    }

    /**
     * Aturan Bisnis 5: Biodata belum lengkap ditolak untuk layout BEASISWA.
     */
    public function test_beasiswa_rejected_when_mahasiswa_biodata_incomplete()
    {
        // Kosongkan alamat mahasiswa
        $this->mahasiswa->update(['alamat' => null]);

        $jenis = JenisSurat::where('nama', 'Surat Rekomendasi Beasiswa')->first();

        $response = $this->actingAs($this->mahasiswaUser)->post('/mahasiswa/pengajuan', [
            'jenis_surat_id' => $jenis->id,
            'semester' => '4',
            'semester_jenis' => 'Genap',
            'nama_beasiswa' => 'Beasiswa Prestasi',
        ]);

        $response->assertSessionHasErrors('biodata');
        $this->assertDatabaseMissing('pengajuan_surat', [
            'nama_beasiswa' => 'Beasiswa Prestasi',
        ]);
    }

    /**
     * File melebihi batas 5MB ditolak.
     */
    public function test_file_exceeding_5mb_rejected()
    {
        $jenis = JenisSurat::where('nama', 'Surat Rekomendasi Beasiswa')->first();
        $syaratKtm = PersyaratanBerkas::where('jenis_surat_id', $jenis->id)->where('nama', 'Scan KTM')->first();

        // 6MB file
        $bigFile = UploadedFile::fake()->create('big_ktm.pdf', 6000, 'application/pdf');

        $response = $this->actingAs($this->mahasiswaUser)->post('/mahasiswa/pengajuan', [
            'jenis_surat_id' => $jenis->id,
            'semester' => 4,
            'semester_jenis' => 'Genap',
            'nama_beasiswa' => 'Beasiswa Prestasi',
            'berkas' => [
                $syaratKtm->id => $bigFile,
            ],
        ]);

        $response->assertSessionHasErrors('berkas');
    }

    /**
     * Akses berkas privat: pemilik boleh, mahasiswa lain diblokir (403).
     */
    public function test_berkas_private_access_control()
    {
        $jenis = JenisSurat::first();
        $pengajuan = Pengajuan::create([
            'nomor_pengajuan' => 'PGJ-TEST-001',
            'mahasiswa_id' => $this->mahasiswa->id,
            'jenis_surat_id' => $jenis->id,
            'status' => 'DIAJUKAN',
        ]);

        // Buat dummy file fisik di storage private
        $testDir = storage_path('app/private/berkas');
        if (!File::isDirectory($testDir)) {
            File::makeDirectory($testDir, 0775, true);
        }
        $testFile = $testDir . '/test_access.pdf';
        file_put_contents($testFile, '%PDF-1.4 test content');

        $berkas = BerkasPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_file' => 'test_access.pdf',
            'path' => 'private/berkas/test_access.pdf',
            'label' => 'Scan KTM',
            'tipe_file' => 'application/pdf',
            'ukuran_bytes' => 20,
            'status' => 'VALID',
        ]);

        // Pemilik mengakses -> 200
        $responseOwner = $this->actingAs($this->mahasiswaUser)->get('/berkas/' . $berkas->id);
        $responseOwner->assertStatus(200);

        // Mahasiswa lain mengakses -> 403
        $otherUser = User::create([
            'name' => 'Other Mhs',
            'email' => 'other_mhs@kampus.ac.id',
            'password' => bcrypt('password123'),
            'role' => 'MAHASISWA',
        ]);
        Mahasiswa::create([
            'user_id' => $otherUser->id,
            'nama_lengkap' => 'Other Mhs',
            'nim' => '2388019999',
            'prodi_id' => $this->mahasiswa->prodi_id ?? 1,
            'semester' => 4,
            'tahun_masuk' => 2023,
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '2003-01-01',
        ]);

        $responseOther = $this->actingAs($otherUser)->get('/berkas/' . $berkas->id);
        $responseOther->assertStatus(403);
    }

    /**
     * Aturan Bisnis 3: Alur revisi menggantikan berkas lama per label dan mengubah status ke SEDANG_DIVERIFIKASI.
     * Menggunakan Surat Rekomendasi Beasiswa (memiliki persyaratan berkas Scan KTM).
     */
    public function test_revisi_flow_and_resubmit_success()
    {
        // Gunakan Beasiswa (memiliki persyaratan berkas Scan KTM)
        $jenis = JenisSurat::where('nama', 'Surat Rekomendasi Beasiswa')->first();
        $syaratKtm = PersyaratanBerkas::where('jenis_surat_id', $jenis->id)->where('nama', 'Scan KTM')->first();

        $pengajuan = Pengajuan::create([
            'nomor_pengajuan' => 'PGJ-REV-001',
            'mahasiswa_id' => $this->mahasiswa->id,
            'jenis_surat_id' => $jenis->id,
            'status' => 'PERLU_REVISI',
        ]);

        $admin = Admin::first();

        $revisi = Revisi::create([
            'pengajuan_id' => $pengajuan->id,
            'admin_id' => $admin ? $admin->id : 1,
            'catatan' => 'Scan KTM buram, tolong unggah ulang yang jelas.',
        ]);

        $berkasLama = BerkasPengajuan::create([
            'pengajuan_id' => $pengajuan->id,
            'nama_file' => 'ktm_buram.jpg',
            'path' => 'private/berkas/dummy_lama.jpg',
            'label' => 'Scan KTM',
            'tipe_file' => 'image/jpeg',
            'ukuran_bytes' => 100,
            'status' => 'TIDAK_VALID',
        ]);

        $fileKtmBaru = UploadedFile::fake()->create('ktm_jelas.pdf', 300, 'application/pdf');

        $response = $this->actingAs($this->mahasiswaUser)->post('/mahasiswa/pengajuan/' . $pengajuan->id . '/revisi', [
            'pengajuan_id' => $pengajuan->id,
            'berkas' => [
                $syaratKtm->id => $fileKtmBaru,
            ],
        ]);

        $response->assertRedirect('/mahasiswa/pengajuan/' . $pengajuan->id);
        $response->assertSessionHas('success', 'Perbaikan pengajuan berhasil dikirim.');

        $pengajuanRefresh = $pengajuan->fresh();
        $this->assertEquals('SEDANG_DIVERIFIKASI', $pengajuanRefresh->status);

        $revisiRefresh = $revisi->fresh();
        $this->assertNotNull($revisiRefresh->resolved_at);

        // Berkas lama dihapus dan digantikan berkas baru
        $this->assertDatabaseMissing('berkas_pengajuan', ['id' => $berkasLama->id]);
        $berkasBaru = BerkasPengajuan::where('pengajuan_id', $pengajuan->id)->first();
        $this->assertNotNull($berkasBaru);
        $this->assertEquals('ktm_jelas.pdf', $berkasBaru->nama_file);
        $this->assertEquals('MENUNGGU', $berkasBaru->status);
    }
}
