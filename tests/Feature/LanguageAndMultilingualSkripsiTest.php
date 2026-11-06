<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LanguageAndMultilingualSkripsiTest extends TestCase
{
    use DatabaseTransactions;

    protected User $adminUser;
    protected User $mhsUser;
    protected Mahasiswa $mahasiswa;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adminUser = User::where('email', 'admin@uinssc.ac.id')->firstOrFail();
        $this->mhsUser = User::where('email', 'mahasiswa@uinssc.ac.id')->firstOrFail();
        $this->mahasiswa = Mahasiswa::where('user_id', $this->mhsUser->id)->firstOrFail();
    }

    public function test_language_switcher_route_works_for_id_en_ar()
    {
        // Test switch to English
        $response = $this->get(route('lang.switch', 'en'));
        $response->assertSessionHas('locale', 'en');

        // Test switch to Arabic
        $response = $this->get(route('lang.switch', 'ar'));
        $response->assertSessionHas('locale', 'ar');

        // Test switch to Indonesian
        $response = $this->get(route('lang.switch', 'id'));
        $response->assertSessionHas('locale', 'id');

        // Test invalid locale should not break
        $response = $this->get(route('lang.switch', 'invalid_lang'));
        $this->assertNotEquals('invalid_lang', session('locale'));
    }

    public function test_multilingual_translations_loaded()
    {
        // Test English
        app()->setLocale('en');
        $this->assertEquals('Student Dashboard', __('Dashboard Mahasiswa'));
        $this->assertEquals('Letter Types', __('Jenis Surat'));

        // Test Arabic
        app()->setLocale('ar');
        $this->assertEquals('لوحة تحكم الطالب', __('Dashboard Mahasiswa'));
        $this->assertEquals('أنواع الخطابات', __('Jenis Surat'));

        // Test Indonesian
        app()->setLocale('id');
        $this->assertEquals('Dashboard Mahasiswa', __('Dashboard Mahasiswa'));
    }

    public function test_judul_skripsi_multilingual_storage_and_rendering()
    {
        $jenis = JenisSurat::where('layout_surat', 'SK_PEMBIMBING')->firstOrFail();

        // Judul dalam 3 bahasa (Indonesia, English, dan aksara Arab)
        $judulMultilingual = "Pengaruh Metode Sorogan (The Influence of Sorogan Method / أثر طريقة السوروجان في تعليم اللغة العربية)";

        $pengajuan = Pengajuan::create([
            'nomor_pengajuan' => 'PGJ-' . date('Y') . '-' . substr(uniqid(), -6),
            'mahasiswa_id'    => $this->mahasiswa->id,
            'jenis_surat_id'  => $jenis->id,
            'status'          => 'DISETUJUI',
            'semester'        => 7,
            'semester_jenis'  => 'Ganjil',
            'judul_kegiatan'  => $judulMultilingual,
            'judul_skripsi'   => $judulMultilingual,
            'pembimbing_1'    => 'Prof. Dr. Ahmad, M.Pd.',
            'pembimbing_2'    => 'Dr. Siti Rahayu, M.Kom.',
        ]);

        // Verifikasi tersimpan di database tanpa mojibake
        $this->assertDatabaseHas('pengajuan_surat', [
            'id' => $pengajuan->id,
            'judul_skripsi' => $judulMultilingual,
        ]);

        // Terbitkan surat
        $nomorSurat = 'B-SKPEM-' . rand(100, 999) . '/2026';
        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '2026-11-06',
        ]);

        // Cetak surat dan pastikan teks Arab, Inggris, Indonesia tampil utuh
        $response = $this->actingAs($this->adminUser)->get(route('surat.cetak', $pengajuan->id));
        $response->assertStatus(200);
        $response->assertSee('أثر طريقة السوروجان في تعليم اللغة العربية', false);
        $response->assertSee('The Influence of Sorogan Method', false);
        $response->assertSee('Pengaruh Metode Sorogan', false);

        // Verifikasi bahwa untuk SK Pembimbing TIDAK ADA KOP Kemenag dan TIDAK ADA double border
        $response->assertDontSee('<hr', false);
    }

    public function test_sk_cuti_has_no_double_border_kop()
    {
        $jenis = JenisSurat::where('layout_surat', 'SK_CUTI')->firstOrFail();

        $pengajuan = Pengajuan::create([
            'nomor_pengajuan' => 'PGJ-' . date('Y') . '-' . substr(uniqid(), -6),
            'mahasiswa_id'    => $this->mahasiswa->id,
            'jenis_surat_id'  => $jenis->id,
            'status'          => 'DISETUJUI',
            'semester'        => 5,
            'semester_jenis'  => 'Ganjil',
        ]);

        $nomorSurat = '5814';
        $this->actingAs($this->adminUser)->post(route('admin.surat.terbitkan', $pengajuan->id), [
            'nomor_surat' => $nomorSurat,
            'tanggal_surat' => '2026-07-20',
        ]);

        $response = $this->actingAs($this->adminUser)->get(route('surat.cetak', $pengajuan->id));
        $response->assertStatus(200);
        $response->assertSee('CUTI KULIAH MAHASISWA PROGRAM S1');
        // Tidak ada <hr> atau border ganda Kemenag di kop
        $response->assertDontSee('<hr', false);
    }
}

