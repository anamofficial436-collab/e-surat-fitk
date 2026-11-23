<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\JenisSurat;
use App\Models\Mahasiswa;
use App\Models\Pejabat;
use App\Models\Penandatangan;
use App\Models\Pengaturan;
use App\Models\PersyaratanBerkas;
use App\Models\Prodi;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Program Studi (13 Prodi Lengkap FITK) ──
        $prodiList = [
            ['nama' => 'Pendidikan Agama Islam (PAI)', 'kode' => 'PAI', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Tarbiyah', 'kaprodi' => 'Dr. H. Ahmad Asmuni, M.A.', 'nip' => '196807101994031003'],
            ['nama' => 'Pendidikan Bahasa Arab (PBA)', 'kode' => 'PBA', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Tarbiyah', 'kaprodi' => 'Dr. H. Masri’an, M.Pd.I.', 'nip' => '197005121998031002'],
            ['nama' => 'Tadris Bahasa Inggris', 'kode' => 'TBI', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Tarbiyah', 'kaprodi' => 'Dr. Hj. Huriyah, M.Pd.', 'nip' => '197204152000032001'],
            ['nama' => 'Tadris IPS', 'kode' => 'TIPS', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Ilmu Pengetahuan Sosial', 'kaprodi' => 'Drs. H. Toto Syatori Nasehudin, M.Pd.', 'nip' => '196503181992031003'],
            ['nama' => 'Tadris Matematika', 'kode' => 'TMAT', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'MIPA', 'kaprodi' => 'Dr. Budi Manfaat, M.Si.', 'nip' => '197308252000031001'],
            ['nama' => 'Tadris Biologi', 'kode' => 'TBIO', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'MIPA', 'kaprodi' => 'Dr. Kartimi, M.Pd.', 'nip' => '197109201999032001'],
            ['nama' => 'Tadris Bahasa Indonesia', 'kode' => 'TBIN', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Bahasa', 'kaprodi' => 'Dr. H. Suklani, M.Pd.', 'nip' => '196901141995031002'],
            ['nama' => 'Tadris Kimia', 'kode' => 'TKIM', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'MIPA', 'kaprodi' => 'Dr. Hj. Rini Sispiyati, M.Pd.', 'nip' => '197410022001122001'],
            ['nama' => 'Pendidikan Guru Madrasah Ibtidaiyah (PGMI)', 'kode' => 'PGMI', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Tarbiyah', 'kaprodi' => 'Dr. H. Saifuddin, M.Ag.', 'nip' => '197201072003121001'],
            ['nama' => 'Pendidikan Islam Anak Usia Dini (PIAUD)', 'kode' => 'PIAUD', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Tarbiyah', 'kaprodi' => 'Dr. Hj. Erhamwilda, M.Pd.', 'nip' => '196605051993032001'],
            ['nama' => 'Manajemen Pendidikan Islam (MPI)', 'kode' => 'MPI', 'gelar' => 'Sarjana Pendidikan (S.Pd)', 'jurusan' => 'Tarbiyah', 'kaprodi' => 'Dr. Hj. Septi Gumiandari, M.Ag.', 'nip' => '197209032003122002'],
            ['nama' => 'Informatika', 'kode' => 'IF', 'gelar' => 'Sarjana Komputer (S.Kom)', 'jurusan' => 'Teknologi Informasi', 'kaprodi' => 'Dr. M. Ali, M.Kom.', 'nip' => '197802142006041002'],
            ['nama' => 'Matematika', 'kode' => 'MAT', 'gelar' => 'Sarjana Sains (S.Si)', 'jurusan' => 'Sains', 'kaprodi' => 'Dr. Hendri Raharjo, M.Si.', 'nip' => '197906102008011015'],
        ];

        $firstProdi = null;
        foreach ($prodiList as $p) {
            $createdPs = ProgramStudi::updateOrCreate(
                ['nama' => $p['nama']],
                [
                    'gelar' => $p['gelar'],
                    'aktif' => true,
                ]
            );

            $createdProdi = Prodi::updateOrCreate(
                ['kode_prodi' => $p['kode']],
                [
                    'nama_prodi'   => $p['nama'],
                    'jurusan'      => $p['jurusan'],
                    'nama_kaprodi' => $p['kaprodi'],
                    'nip_kaprodi'  => $p['nip'],
                ]
            );

            if (!$firstProdi) {
                $firstProdi = $createdProdi;
            }
        }

        // ── 2. Pembersihan Akun Demo Lama & Inisialisasi 3 Akun Demo Baru ──
        // Hapus akun-akun lama yang sudah tidak terpakai
        $oldEmails = [
            'admin@fitk.ac.id',
            'admin@kampus.ac.id',
            'staf@fitk.ac.id',
            'khaerul@mhs.kampus.ac.id',
            'ahmad.fauzi@mhs.fitk.ac.id',
        ];
        foreach ($oldEmails as $oldEmail) {
            $oldUser = User::where('email', $oldEmail)->first();
            if ($oldUser) {
                if ($oldUser->admin) {
                    $oldUser->admin->delete();
                }
                if ($oldUser->mahasiswa && $oldUser->mahasiswa->pengajuan()->count() === 0) {
                    $oldUser->mahasiswa->delete();
                }
                $oldUser->delete();
            }
        }

        // 1. Super Admin: superadmin@uinssc.ac.id | Password: password123 | Role: superadmin
        $superAdmin = User::updateOrCreate(
            ['email' => 'superadmin@uinssc.ac.id'],
            [
                'name'     => 'Super Administrator FITK',
                'password' => Hash::make('password123'),
                'role'     => 'superadmin',
            ]
        );

        if ($superAdmin->mahasiswa && $superAdmin->mahasiswa->pengajuan()->count() === 0) {
            $superAdmin->mahasiswa->delete();
        }

        Admin::updateOrCreate(
            ['user_id' => $superAdmin->id],
            [
                'nama'           => 'Super Administrator FITK',
                'jabatan'        => 'Super Administrator Sistem E-Surat',
                'is_super_admin' => true,
            ]
        );

        // 2. Admin Biasa (TU): admin@uinssc.ac.id | Password: password123 | Role: tu
        $adminTu = User::updateOrCreate(
            ['email' => 'admin@uinssc.ac.id'],
            [
                'name'     => 'Staf Tata Usaha FITK',
                'password' => Hash::make('password123'),
                'role'     => 'tu',
            ]
        );

        if ($adminTu->mahasiswa && $adminTu->mahasiswa->pengajuan()->count() === 0) {
            $adminTu->mahasiswa->delete();
        }

        Admin::updateOrCreate(
            ['user_id' => $adminTu->id],
            [
                'nama'           => 'Staf Tata Usaha FITK',
                'jabatan'        => 'Staf Pelayanan Tata Usaha Akademik',
                'is_super_admin' => false,
            ]
        );

        // 3. Mahasiswa: NIM 2388010001 | Password: password123 | Role: mahasiswa
        // Update user mahasiswa yang sudah ada atau buat baru
        $mhsUser = User::where('email', 'mahasiswa@uinssc.ac.id')
            ->orWhere('email', 'mahasiswa@fitk.ac.id')
            ->first();

        if (!$mhsUser) {
            $mhsUser = User::create([
                'name'     => 'Mahasiswa Contoh FITK',
                'email'    => 'mahasiswa@uinssc.ac.id',
                'password' => Hash::make('password123'),
                'role'     => 'mahasiswa',
            ]);
        } else {
            $mhsUser->update([
                'name'     => 'Mahasiswa Contoh FITK',
                'email'    => 'mahasiswa@uinssc.ac.id',
                'password' => Hash::make('password123'),
                'role'     => 'mahasiswa',
            ]);
        }

        if ($mhsUser->admin) {
            $mhsUser->admin->delete();
        }

        Mahasiswa::updateOrCreate(
            ['nim' => '2388010001'],
            [
                'user_id'      => $mhsUser->id,
                'prodi_id'     => $firstProdi->id,
                'nama_lengkap' => 'Mahasiswa Contoh FITK',
                'semester'     => '5',
                'tahun_masuk'  => '2022',
                'nomor_hp'     => '081234567890',
                'alamat'       => 'Jl. Perjuangan By Pass Sunyaragi Cirebon',
                'tempat_lahir' => 'Cirebon',
                'tanggal_lahir'=> '2003-08-17',
            ]
        );

        // ── 4. Pejabat Penandatangan ──
        $dekanData = [
            'nama'    => 'Dr. H. Saifuddin, M.Ag',
            'nip'     => '197201072003121001',
            'jabatan' => 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan',
            'pangkat' => 'Lektor Kepala (IV/b)',
            'alamat'  => 'Jl. Perjuangan By Pass Sunyaragi Kota Cirebon',
            'email'   => 'fitk@syekhnurjati.ac.id',
            'kode'    => 'DEKAN',
            'aktif'   => true,
        ];

        $wadek1Data = [
            'nama'    => 'Dr. Hj. Atikah Syamsi, M.Pd.I',
            'nip'     => '198404132011012010',
            'jabatan' => 'Wakil Dekan I Bidang Akademik',
            'pangkat' => 'Pembina (IV/a)',
            'alamat'  => 'Jl. Perjuangan By Pass Sunyaragi Kota Cirebon',
            'email'   => 'fitk@syekhnurjati.ac.id',
            'kode'    => 'WADEK1',
            'aktif'   => true,
        ];

        Pejabat::updateOrCreate(['kode' => 'DEKAN'], $dekanData);
        Pejabat::updateOrCreate(['kode' => 'WADEK1'], $wadek1Data);

        Penandatangan::updateOrCreate(
            ['nip' => $dekanData['nip']],
            [
                'nama'             => $dekanData['nama'],
                'jabatan'          => $dekanData['jabatan'],
                'pangkat_golongan' => $dekanData['pangkat'],
                'is_active'        => true,
            ]
        );

        Penandatangan::updateOrCreate(
            ['nip' => $wadek1Data['nip']],
            [
                'nama'             => $wadek1Data['nama'],
                'jabatan'          => $wadek1Data['jabatan'],
                'pangkat_golongan' => $wadek1Data['pangkat'],
                'is_active'        => true,
            ]
        );

        // ── 5. Jenis Surat (7 Jenis Surat sesuai referensi) ──
        $suratList = [
            [
                'urutan' => 1,
                'nama' => 'Surat Izin Observasi Mata Kuliah',
                'kategori' => 'KELOMPOK',
                'field_relevan' => 'mata_kuliah,lokasi_kegiatan,alamat_kegiatan',
                'tampilkan_tujuan_surat' => true,
                'label_tujuan' => 'Surat Ditujukan Kepada Siapa',
                'tampilkan_keperluan' => false,
                'opsi_keperluan' => null,
                'layout_surat' => 'IZIN_OBSERVASI',
                'penandatangan' => 'WADEK1',
                'format_nomor' => 'B-{nomor}/Un.30/F.I.1/TL.00/{bulan}/{tahun}',
                'instruksi_berkas' => null,
                'aktif' => true,
            ],
            [
                'urutan' => 2,
                'nama' => 'Surat SK Pembimbing Skripsi',
                'kategori' => 'PERORANGAN',
                'field_relevan' => 'judul_kegiatan,pembimbing_1,pembimbing_2',
                'tampilkan_tujuan_surat' => false,
                'label_tujuan' => null,
                'tampilkan_keperluan' => true,
                'opsi_keperluan' => "Membuat SK Baru\nPerpanjang SK Lama",
                'layout_surat' => 'SK_PEMBIMBING',
                'penandatangan' => 'WADEK1',
                'format_nomor' => '{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}',
                'instruksi_berkas' => null,
                'aktif' => true,
            ],
            [
                'urutan' => 3,
                'nama' => 'Surat Keterangan Lulus',
                'kategori' => 'PERORANGAN',
                'field_relevan' => 'tanggal_munaqosah,tanggal_yudisium,judul_kegiatan',
                'tampilkan_tujuan_surat' => false,
                'label_tujuan' => null,
                'tampilkan_keperluan' => false,
                'opsi_keperluan' => null,
                'layout_surat' => 'KETERANGAN_LULUS',
                'penandatangan' => 'DEKAN',
                'format_nomor' => 'B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}',
                'instruksi_berkas' => null,
                'aktif' => true,
            ],
            [
                'urutan' => 4,
                'nama' => 'Surat Rekomendasi Beasiswa',
                'kategori' => 'PERORANGAN',
                'field_relevan' => 'semester,semester_jenis,nama_beasiswa',
                'tampilkan_tujuan_surat' => false,
                'label_tujuan' => null,
                'tampilkan_keperluan' => false,
                'opsi_keperluan' => null,
                'layout_surat' => 'BEASISWA',
                'penandatangan' => 'DEKAN',
                'format_nomor' => 'B-{nomor}/Un.30/F.I.1/KM.01.3/{bulan}/{tahun}',
                'instruksi_berkas' => null,
                'aktif' => true,
            ],
            [
                'urutan' => 5,
                'nama' => 'SK Cuti Kuliah',
                'kategori' => 'PERORANGAN',
                'field_relevan' => 'semester,semester_jenis',
                'tampilkan_tujuan_surat' => false,
                'label_tujuan' => null,
                'tampilkan_keperluan' => true,
                'opsi_keperluan' => null,
                'layout_surat' => 'UMUM',
                'penandatangan' => 'DEKAN',
                'format_nomor' => 'B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}',
                'instruksi_berkas' => 'Unggah Lembar Persetujuan ber-TTD DocuSign, Surat Permohonan, KHS, dan Bukti UKT.',
                'aktif' => true,
            ],
            [
                'urutan' => 6,
                'nama' => 'SK Aktif Setelah Cuti',
                'kategori' => 'PERORANGAN',
                'field_relevan' => 'semester,semester_jenis',
                'tampilkan_tujuan_surat' => false,
                'label_tujuan' => null,
                'tampilkan_keperluan' => false,
                'opsi_keperluan' => null,
                'layout_surat' => 'UMUM',
                'penandatangan' => 'DEKAN',
                'format_nomor' => 'B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}',
                'instruksi_berkas' => 'Unggah Scan SK Cuti Lama, Lembar Persetujuan ber-TTD DocuSign, Surat Permohonan, dan Bukti UKT.',
                'aktif' => true,
            ],
            [
                'urutan' => 7,
                'nama' => 'Surat Pengantar Mutasi / Keluar',
                'kategori' => 'PERORANGAN',
                'field_relevan' => '',
                'tampilkan_tujuan_surat' => true,
                'label_tujuan' => 'Nama Perguruan Tinggi Tujuan',
                'tampilkan_keperluan' => true,
                'opsi_keperluan' => null,
                'layout_surat' => 'UMUM',
                'penandatangan' => 'DEKAN',
                'format_nomor' => 'B-{nomor}/Un.30/F.I.1/PP.00.9/{bulan}/{tahun}',
                'instruksi_berkas' => 'Unggah Surat Permohonan Keluar dan Bukti Pembayaran UKT.',
                'aktif' => true,
            ],
        ];

        $jenisSuratModels = [];
        foreach ($suratList as $s) {
            $jenisSuratModels[$s['nama']] = JenisSurat::updateOrCreate(['nama' => $s['nama']], $s);
        }

        // ── 6. Persyaratan Berkas ──
        $persyaratanList = [
            // Beasiswa
            ['jenis' => 'Surat Rekomendasi Beasiswa', 'varian' => null, 'nama' => 'Scan KTM', 'wajib' => true, 'urutan' => 1],
            ['jenis' => 'Surat Rekomendasi Beasiswa', 'varian' => null, 'nama' => 'Scan Bukti Pembayaran UKT', 'wajib' => true, 'urutan' => 2],
            // Keterangan Lulus
            ['jenis' => 'Surat Keterangan Lulus', 'varian' => null, 'nama' => 'Cover Skripsi', 'wajib' => true, 'urutan' => 1],
            ['jenis' => 'Surat Keterangan Lulus', 'varian' => null, 'nama' => 'Lembar Pengesahan Skripsi', 'wajib' => true, 'urutan' => 2],
            // SK Pembimbing - Membuat SK Baru
            ['jenis' => 'Surat SK Pembimbing Skripsi', 'varian' => 'Membuat SK Baru', 'nama' => 'Bukti Pembayaran UKT / Rekap Pembayaran UKT', 'wajib' => true, 'urutan' => 1],
            ['jenis' => 'Surat SK Pembimbing Skripsi', 'varian' => 'Membuat SK Baru', 'nama' => 'Scan Balasan dari Sekolah (khusus penelitian lapangan)', 'wajib' => false, 'urutan' => 2],
            ['jenis' => 'Surat SK Pembimbing Skripsi', 'varian' => 'Membuat SK Baru', 'nama' => 'Lembar Perbaikan Proposal Skripsi', 'wajib' => true, 'urutan' => 3],
            ['jenis' => 'Surat SK Pembimbing Skripsi', 'varian' => 'Membuat SK Baru', 'nama' => 'Lembar Pengesahan Proposal Skripsi (sudah ditandatangani Dekan / Wakil Dekan I)', 'wajib' => true, 'urutan' => 4],
            // SK Pembimbing - Perpanjang SK Lama
            ['jenis' => 'Surat SK Pembimbing Skripsi', 'varian' => 'Perpanjang SK Lama', 'nama' => 'Scan SK Lama', 'wajib' => true, 'urutan' => 1],
            ['jenis' => 'Surat SK Pembimbing Skripsi', 'varian' => 'Perpanjang SK Lama', 'nama' => 'Rekap Pembayaran UKT', 'wajib' => true, 'urutan' => 2],
            // SK Cuti Kuliah
            ['jenis' => 'SK Cuti Kuliah', 'varian' => null, 'nama' => 'Scan Lembar Persetujuan Cuti Kuliah (ber-TTD DocuSign)', 'wajib' => true, 'urutan' => 1],
            ['jenis' => 'SK Cuti Kuliah', 'varian' => null, 'nama' => 'Surat Permohonan Pengajuan Cuti', 'wajib' => true, 'urutan' => 2],
            ['jenis' => 'SK Cuti Kuliah', 'varian' => null, 'nama' => 'KHS', 'wajib' => true, 'urutan' => 3],
            ['jenis' => 'SK Cuti Kuliah', 'varian' => null, 'nama' => 'Bukti Pembayaran UKT', 'wajib' => true, 'urutan' => 4],
            // SK Aktif Setelah Cuti
            ['jenis' => 'SK Aktif Setelah Cuti', 'varian' => null, 'nama' => 'Scan SK Cuti Lama', 'wajib' => true, 'urutan' => 1],
            ['jenis' => 'SK Aktif Setelah Cuti', 'varian' => null, 'nama' => 'Scan Lembar Persetujuan Aktif Kuliah (ber-TTD DocuSign)', 'wajib' => true, 'urutan' => 2],
            ['jenis' => 'SK Aktif Setelah Cuti', 'varian' => null, 'nama' => 'Surat Permohonan Aktif Kembali Kuliah', 'wajib' => true, 'urutan' => 3],
            ['jenis' => 'SK Aktif Setelah Cuti', 'varian' => null, 'nama' => 'Bukti Pembayaran UKT', 'wajib' => true, 'urutan' => 4],
            // Surat Pengantar Mutasi / Keluar
            ['jenis' => 'Surat Pengantar Mutasi / Keluar', 'varian' => null, 'nama' => 'Surat Permohonan Keluar', 'wajib' => true, 'urutan' => 1],
            ['jenis' => 'Surat Pengantar Mutasi / Keluar', 'varian' => null, 'nama' => 'Bukti Pembayaran UKT', 'wajib' => true, 'urutan' => 2],
        ];

        foreach ($persyaratanList as $p) {
            $js = $jenisSuratModels[$p['jenis']] ?? null;
            if ($js) {
                PersyaratanBerkas::updateOrCreate(
                    [
                        'jenis_surat_id' => $js->id,
                        'varian' => $p['varian'],
                        'nama' => $p['nama'],
                    ],
                    [
                        'wajib' => $p['wajib'],
                        'urutan' => $p['urutan'],
                    ]
                );
            }
        }

        // ── 7. Pengaturan Periode Layanan Akademik (3 Surat Mandiri) ──
        Pengaturan::set('periode_cuti_aktif', '1');
        Pengaturan::set('periode_aktif_kembali', '1');
        Pengaturan::set('periode_mutasi', '1');
    }
}
