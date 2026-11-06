<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\BerkasPengajuan;
use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\PengajuanAnggota;
use App\Models\ProgramStudi;
use App\Models\Surat;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class Fase5PenerbitanSuratTest extends TestCase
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
        $this->admin = Admin::where('user_id', $this->adminUser->id)->firstOrFail();

        $this->mhsUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();
        $this->mahasiswa = Mahasiswa::where('user_id', $this->mhsUser->id)->firstOrFail();
    }

    private function buatPengajuanDisetujui(string $layout = 'BEASISWA', array $extra = []): Pengajuan
    {
        $jenis = JenisSurat::where('layout_surat', $layout)->first();

        $defaults = [
            'nomor_pengajuan' => 'PGJ-' . date('Y') . '-' . substr(uniqid(), -6),
            'mahasiswa_id' => $this->mahasiswa->id,
            'jenis_surat_id' => $jenis->id,
            'status' => 'DISETUJUI',
            'semester' => 6,
            'semester_jenis' => 'Genap',
            'nama_beasiswa' => 'Djarum Beasiswa Plus',
            'tujuan_surat' => 'Pimpinan Lembaga',
            'lokasi_kegiatan' => 'Cirebon',
            'mata_kuliah' => 'Metodologi Penelitian',
            'judul_kegiatan' => 'Implementasi Machine Learning pada E-Surat',
            'tanggal_munaqosah' => '2026-08-10',
            'tanggal_yudisium' => '2026-08-20',
            'pembimbing_1' => 'Prof. Dr. Ahmad, M.Pd.',
            'pembimbing_2' => 'Dr. Siti Rahayu, M.Kom.',
        ];

        return Pengajuan::create(array_merge($defaults, $extra));
    }

    public function test_admin_can_issue_letter_with_koreksi_2_custom_date()
    {
        $pengajuan = $this->buatPengajuanDisetujui('BEASISWA');

        $nomorSurat = 'B-' . rand(100, 999) . '/Un.15/F.ITK/PP.00.9/10/2026';
        $tanggalSurat = '2026-10-15'; // KOREKSI 2: Tanggal bebas ditentukan admin

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.surat.terbitkan', $pengajuan->id), [
                'nomor_surat' => $nomorSurat,
                'tanggal_surat' => $tanggalSurat,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success', 'Surat berhasil diterbitkan.');

        // Status pengajuan harus menjadi SELESAI
        $this->assertEquals('SELESAI', $pengajuan->fresh()->status);

        // Data surat harus tersimpan dengan tanggal_surat yang diinputkan
        $this->assertDatabaseHas('surat_diterbitkan', [
            'pengajuan_id' => $pengajuan->id,
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => $tanggalSurat,
            'pejabat_id' => $this->admin->id,
        ]);

        $surat = Surat::where('pengajuan_id', $pengajuan->id)->first();
        $this->assertNotNull($surat->qr_kode);
        $this->assertEquals(16, strlen($surat->qr_kode));

        // Cek log status
        $this->assertDatabaseHas('status_log', [
            'pengajuan_id' => $pengajuan->id,
            'status' => 'SELESAI',
        ]);

        // Cek notifikasi terkirim ke mahasiswa
        $this->assertDatabaseHas('notifikasi', [
            'user_id' => $this->mhsUser->id,
            'judul' => 'Surat Anda telah terbit',
        ]);
    }

    public function test_issuing_letter_fails_if_pengajuan_not_approved()
    {
        $pengajuan = $this->buatPengajuanDisetujui('BEASISWA', ['status' => 'DIAJUKAN']);

        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.surat.terbitkan', $pengajuan->id), [
                'nomor_surat' => 'B-001/TEST/2026',
                'tanggal_surat' => '2026-10-20',
            ]);

        $response->assertSessionHas('error');
        $this->assertNull(Surat::where('pengajuan_id', $pengajuan->id)->first());
    }

    public function test_issuing_letter_fails_if_nomor_surat_already_exists()
    {
        $p1 = $this->buatPengajuanDisetujui('BEASISWA');
        $p2 = $this->buatPengajuanDisetujui('BEASISWA');

        $nomorSurat = 'B-DUPLIKAT/TEST/2026';

        // Terbitkan p1
        $this->actingAs($this->adminUser)
            ->post(route('admin.surat.terbitkan', $p1->id), [
                'nomor_surat' => $nomorSurat,
                'tanggal_surat' => '2026-10-20',
            ]);

        // Terbitkan p2 dengan nomor sama
        $response = $this->actingAs($this->adminUser)
            ->post(route('admin.surat.terbitkan', $p2->id), [
                'nomor_surat' => $nomorSurat,
                'tanggal_surat' => '2026-10-20',
            ]);

        $response->assertSessionHas('error');
        $this->assertNull(Surat::where('pengajuan_id', $p2->id)->first());
    }

    public function test_admin_can_view_surat_list_and_filter()
    {
        $pengajuan = $this->buatPengajuanDisetujui('BEASISWA');
        $nomorSurat = 'B-SEARCH-' . rand(100, 999) . '/2026';

        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => now()->toDateString(),
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('admin.surat.index'));
        $response->assertStatus(200);
        $response->assertSee('Surat Diterbitkan');
        $response->assertSee($nomorSurat);

        // Filter by keyword
        $resFilter = $this->actingAs($this->adminUser)->get(route('admin.surat.index', ['q' => $nomorSurat]));
        $resFilter->assertStatus(200);
        $resFilter->assertSee($nomorSurat);
    }

    public function test_cetak_surat_layout_beasiswa()
    {
        $pengajuan = $this->buatPengajuanDisetujui('BEASISWA');
        $nomorSurat = 'B-BEA-' . rand(100, 999) . '/2026';

        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '2026-10-20',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('surat.cetak', $pengajuan->id));
        $response->assertStatus(200);
        $response->assertSee('SURAT REKOMENDASI BEASISWA');
        $response->assertSee($nomorSurat);
        $response->assertSee('Djarum Beasiswa Plus');
        $response->assertSee('<svg', false); // Memastikan QR code SVG dirender
    }

    public function test_cetak_surat_layout_keterangan_lulus()
    {
        $pengajuan = $this->buatPengajuanDisetujui('KETERANGAN_LULUS');
        $nomorSurat = 'B-LULUS-' . rand(100, 999) . '/2026';

        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '2026-10-20',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('surat.cetak', $pengajuan->id));
        $response->assertStatus(200);
        $response->assertSee('SURAT KETERANGAN LULUS');
        $response->assertSee('munaqosah');
        $response->assertSee('Implementasi Machine Learning pada E-Surat');
        $response->assertSee('<svg', false);
    }

    public function test_cetak_surat_layout_izin_observasi_with_lampiran()
    {
        $pengajuan = $this->buatPengajuanDisetujui('IZIN_OBSERVASI');
        // Tambahkan 9 anggota kelompok agar melebihi aturan lampiran (> 8 orang)
        for ($i = 1; $i <= 9; $i++) {
            PengajuanAnggota::create([
                'pengajuan_id' => $pengajuan->id,
                'nama' => "Anggota {$i}",
                'nim' => "23880100{$i}",
                'urutan' => $i + 1,
            ]);
        }

        $nomorSurat = 'B-OBS-' . rand(100, 999) . '/2026';
        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '2026-10-20',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('surat.cetak', $pengajuan->id));
        $response->assertStatus(200);
        $response->assertSee('Permohonan Izin Observasi');
        $response->assertSee('LAMPIRAN');
        $response->assertSee('Daftar Mahasiswa (10 orang)');
        $response->assertSee('Anggota 9');
    }

    public function test_cetak_surat_layout_sk_pembimbing()
    {
        $pengajuan = $this->buatPengajuanDisetujui('SK_PEMBIMBING');
        $nomorSurat = 'B-SK-' . rand(100, 999) . '/2026';

        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '2026-10-20',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('surat.cetak', $pengajuan->id));
        $response->assertStatus(200);
        $response->assertSee('PENETAPAN DOSEN PEMBIMBING SKRIPSI');
        $response->assertSee('Prof. Dr. Ahmad, M.Pd.');
        $response->assertSee('Dr. Siti Rahayu, M.Kom.');
        $response->assertSee('<svg', false);
    }

    public function test_mahasiswa_can_print_own_letter_but_not_others()
    {
        // 1. Surat milik mahasiswa yang sedang login
        $p1 = $this->buatPengajuanDisetujui('BEASISWA');
        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $p1->id), [
            'nomor_surat' => 'B-MHS1/' . rand(100, 999),
            'tanggal_surat' => '2026-10-20',
        ]);

        // Mahasiswa dapat mencetak suratnya sendiri
        $resOwn = $this->actingAs($this->mhsUser)->get(route('surat.cetak', $p1->id));
        $resOwn->assertStatus(200);

        // 2. Surat milik mahasiswa lain
        $otherUser = User::create([
            'name' => 'Budi Santoso',
            'email' => 'other@mhs.kampus.ac.id',
            'password' => bcrypt('password123'),
            'role' => 'MAHASISWA',
        ]);
        $otherMhs = Mahasiswa::create([
            'user_id' => $otherUser->id,
            'nama_lengkap' => 'Budi Santoso',
            'nim' => '2388010999',
            'prodi_id' => 1,
            'semester' => 4,
            'tahun_masuk' => 2023,
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '2003-01-01',
        ]);
        $p2 = $this->buatPengajuanDisetujui('BEASISWA', ['mahasiswa_id' => $otherMhs->id]);
        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $p2->id), [
            'nomor_surat' => 'B-MHS2/' . rand(100, 999),
            'tanggal_surat' => '2026-10-20',
        ]);

        // Mahasiswa pertama ditolak (403) saat mengakses surat milik orang lain
        $resOther = $this->actingAs($this->mhsUser)->get(route('surat.cetak', $p2->id));
        $resOther->assertStatus(403);
    }

    public function test_public_verification_page()
    {
        $pengajuan = $this->buatPengajuanDisetujui('BEASISWA');
        $nomorSurat = 'B-VERIF-' . rand(100, 999) . '/2026';

        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '2026-10-20',
        ]);

        $surat = Surat::where('pengajuan_id', $pengajuan->id)->first();

        // 1. Verifikasi kode valid
        $resValid = $this->get(route('verifikasi', $surat->qr_kode));
        $resValid->assertStatus(200);
        $resValid->assertSee('SURAT TERVERIFIKASI');
        $resValid->assertSee($nomorSurat);
        $resValid->assertSee($this->mahasiswa->nama);

        // 2. Verifikasi kode tidak valid
        $resInvalid = $this->get(route('verifikasi', 'KODE-PALSU-12345'));
        $resInvalid->assertStatus(200);
        $resInvalid->assertSee('Kode Tidak Ditemukan');
        $resInvalid->assertDontSee('SURAT TERVERIFIKASI');
    }
}
