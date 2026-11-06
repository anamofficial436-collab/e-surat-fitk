<?php

namespace App\Http\Controllers;

use App\Models\KalenderAkademik;
use App\Models\Pengaturan;
use App\Services\SuratService;
use Illuminate\Http\Request;

/**
 * Landing page publik E-Surat FITK & Halaman Panduan Resmi.
 * Standar arsitektur Laravel 13 & PHP 8.3+.
 */
class LandingController extends Controller
{
    /**
     * Menampilkan Landing Page publik E-Surat FITK.
     */
    public function index()
    {
        // 4 Layanan Utama Non-siCagur
        $layananUtama = [
            [
                'nama'      => 'Surat Izin Observasi Mata Kuliah',
                'deskripsi' => 'Pengajuan izin observasi mata kuliah ke instansi/lembaga untuk mahasiswa perorangan maupun kelompok.',
                'badge'     => 'Kelompok / Perorangan',
                'icon'      => 'document-search',
                'jenis_id'  => 'Surat Izin Observasi Mata Kuliah',
            ],
            [
                'nama'      => 'Surat SK Pembimbing Skripsi',
                'deskripsi' => 'Penerbitan SK Pembimbing Skripsi baru atau perpanjangan SK lama oleh Dekan FITK.',
                'badge'     => 'Tugas Akhir',
                'icon'      => 'academic-cap',
                'jenis_id'  => 'Surat SK Pembimbing Skripsi',
            ],
            [
                'nama'      => 'Surat Keterangan Lulus (SKL)',
                'deskripsi' => 'Surat keterangan resmi kelulusan yudisium sebelum ijazah asli diterbitkan universitas.',
                'badge'     => 'Yudisium',
                'icon'      => 'check-circle',
                'jenis_id'  => 'Surat Keterangan Lulus',
            ],
            [
                'nama'      => 'Surat Rekomendasi Beasiswa',
                'deskripsi' => 'Surat rekomendasi resmi dari pimpinan fakultas untuk berbagai program beasiswa mahasiswa.',
                'badge'     => 'Beasiswa',
                'icon'      => 'star',
                'jenis_id'  => 'Surat Rekomendasi Beasiswa',
            ],
        ];

        // Status kontrol periode masing-masing dari database (1 = buka, 0 = tutup)
        $statusCuti = Pengaturan::get('periode_cuti_aktif', '1') !== '0';
        $statusMutasi = Pengaturan::get('periode_mutasi', '1') !== '0';
        $statusAktif = Pengaturan::get('periode_aktif_kembali', '1') !== '0';

        // 3 Jenis Lembar Persetujuan (DocuSign UIN SSC) dipisahkan spesifik
        $lembarPersetujuan = [
            [
                'id'        => 'cuti',
                'nama'      => 'Lembar Persetujuan / Draf SK Cuti Akademik',
                'judul_sk'  => 'SK Cuti Kuliah',
                'deskripsi' => 'Draf persetujuan izin cuti kuliah untuk Dosen PA & Pimpinan Jurusan.',
                'badge'     => 'DocuSign UIN SSC',
                'icon'      => 'pause-circle',
                'jenis'     => 'cuti',
                'jenis_surat_nama' => 'SK Cuti Kuliah',
                'aktif'     => $statusCuti,
                'pesan_tutup' => 'Layanan Lembar Persetujuan Cuti Kuliah sedang DITUTUP / bukan periode cuti sesuai Kalender Akademik Universitas.',
            ],
            [
                'id'        => 'mutasi',
                'nama'      => 'Lembar Persetujuan / Draf SK Mutasi Mahasiswa',
                'judul_sk'  => 'Surat Pengantar Mutasi / Keluar',
                'deskripsi' => 'Draf permohonan mutasi / pengunduran diri mahasiswa ke perguruan tinggi lain.',
                'badge'     => 'DocuSign UIN SSC',
                'icon'      => 'switch-horizontal',
                'jenis'     => 'mutasi',
                'jenis_surat_nama' => 'Surat Pengantar Mutasi / Keluar',
                'aktif'     => $statusMutasi,
                'pesan_tutup' => 'Layanan Lembar Persetujuan Mutasi Mahasiswa sedang DITUTUP / bukan periode mutasi sesuai Kalender Akademik Universitas.',
            ],
            [
                'id'        => 'aktif',
                'nama'      => 'Lembar Persetujuan / Draf Surat Keterangan Aktif Kuliah',
                'judul_sk'  => 'SK Aktif Setelah Cuti',
                'deskripsi' => 'Draf permohonan aktif kembali setelah menjalani masa cuti akademik.',
                'badge'     => 'DocuSign UIN SSC',
                'icon'      => 'refresh',
                'jenis'     => 'aktif',
                'jenis_surat_nama' => 'SK Aktif Setelah Cuti',
                'aktif'     => $statusAktif,
                'pesan_tutup' => 'Layanan Lembar Persetujuan Aktif Kuliah sedang DITUTUP / bukan periode aktif kuliah sesuai Kalender Akademik Universitas.',
            ],
        ];

        // Legacy compatibility
        $periodeAktif = $statusCuti;

        $logoUrl = asset('img/logo-default.png');
        if (file_exists(public_path('img/logo-uinssc.png'))) {
            $logoUrl = asset('img/logo-uinssc.png');
        }

        return view('landing', compact('layananUtama', 'lembarPersetujuan', 'periodeAktif', 'statusCuti', 'statusMutasi', 'statusAktif', 'logoUrl'));
    }

    /**
     * Menampilkan Halaman Panduan & Tutorial Pengajuan Surat (Publik).
     */
    public function guide()
    {
        $logoUrl = asset('img/logo-default.png');
        if (file_exists(public_path('img/logo-uinssc.png'))) {
            $logoUrl = asset('img/logo-uinssc.png');
        }

        return view('guide', compact('logoUrl'));
    }

    /**
     * Menampilkan Halaman Panduan di dalam Dashboard Mahasiswa.
     */
    public function mahasiswaGuide()
    {
        return view('mahasiswa.panduan');
    }
}
