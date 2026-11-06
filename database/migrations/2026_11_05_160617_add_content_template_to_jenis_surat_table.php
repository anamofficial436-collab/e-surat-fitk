<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jenis_surat', function (Blueprint $table) {
            if (!Schema::hasColumn('jenis_surat', 'content_template')) {
                $table->longText('content_template')->nullable()->after('template_isi');
            }
        });

        $kopStandar = "[KOP]\nKEMENTERIAN AGAMA REPUBLIK INDONESIA\nUNIVERSITAS ISLAM NEGERI\nSIBER SYEKH NURJATI CIREBON\nFAKULTAS ILMU TARBIYAH DAN KEGURUAN\nAlamat: Jl. Perjuangan By Pass Sunyaragi Telp. (0231) 481264 Faks. (0231) 489926 Cirebon 45132\nWebsite: web.syekhnurjati.ac.id/fitk   E-mail: fitk@syekhnurjati.ac.id\n[/KOP]";

        // 1. Template SK Cuti Kuliah
        $skCuti = $kopStandar . "\n\n" . <<<EOT
KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN
UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON
NOMOR {nomor_surat} TAHUN {tahun}

TENTANG
CUTI KULIAH MAHASISWA PROGRAM S1
FAKULTAS ILMU TARBIYAH DAN KEGURUAN
UIN SIBER SYEKH NURJATI CIREBON

Menimbang :
a. surat Permohonan dari Saudara {nama} tanggal {tanggal_permohonan} tentang Permohonan Cuti Kuliah.;
b. bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Cuti Kuliah Mahasiswa Program S1 atas nama {nama} terhitung mulai {tanggal_surat};

Mengingat :
1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;
2. Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;
3. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;
4. Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
5. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;
6. Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
7. Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;

MEMUTUSKAN :

Menetapkan :
KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG CUTI KULIAH MAHASISWA PROGRAM S1 FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.

KESATU :
Memberi Rekomendasi kepada Saudara {nama} mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi {program_studi}, Semester {semester_romawi}, NIM. {nim} terhitung mulai {tanggal_surat} dinyatakan cuti kuliah di semester {semester_jenis} tahun akademik {tahun_akademik} pada Jurusan/Prodi tersebut.

KEDUA :
Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.

KETIGA :
Surat Keputusan ini berlaku terhitung mulai {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.

[PENETAPAN]
Ditetapkan di Cirebon
pada tanggal {tanggal_surat}

DEKAN,

{qr_code}

SAIFUDDIN
[/PENETAPAN]

[TEMBUSAN]
Tembusan:
1. Rektor UIN Siber Syekh Nurjati Cirebon;
2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;
3. Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;
4. Wakil Dekan Bidang Akademik Fakultas llmu Tarbiyah dan Keguruan:
5. Ketua Jurusan {program_studi} Fakultas llmu Tarbiyah dan Keguruan.
6. Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
[/TEMBUSAN]
EOT;

        // 2. Template SK Aktif Kuliah Setelah Cuti
        $skAktif = $kopStandar . "\n\n" . <<<EOT
KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN
UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON
NOMOR {nomor_surat} TAHUN {tahun}

TENTANG
AKTIF KULIAH MAHASISWA PROGRAM S1
FAKULTAS ILMU TARBIYAH DAN KEGURUAN
UIN SIBER SYEKH NURJATI CIREBON

Menimbang :
a. surat Permohonan dari Saudara {nama} tanggal {tanggal_permohonan} tentang Permohonan Aktif Kuliah setelah Izin Cuti Akademik.;
b. bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Aktif Kuliah Mahasiswa Program S1 setelah Izin Cuti Akademik atas nama {nama} terhitung mulai {tanggal_surat};

Mengingat :
1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;
2. Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;
3. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;
4. Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
5. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;
6. Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
7. Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;

MEMUTUSKAN :

Menetapkan :
KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG AKTIF KULIAH MAHASISWA PROGRAM S1 FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.

KESATU :
Memberi Rekomendasi kepada Saudara {nama} mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi {program_studi}, Semester {semester_romawi}, NIM. {nim} terhitung mulai {tanggal_surat} dinyatakan aktif kembali sebagai mahasiswa aktif di semester {semester_jenis} {tahun_akademik} pada Jurusan/Prodi tersebut.

KEDUA :
Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.

KETIGA :
Surat Keputusan ini berlaku terhitung mulai bulan {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.

[PENETAPAN]
Ditetapkan di Cirebon
pada tanggal {tanggal_surat}

DEKAN,

{qr_code}

SAIFUDDIN
[/PENETAPAN]

[TEMBUSAN]
Tembusan:
1. Rektor UIN Siber Syekh Nurjati Cirebon;
2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;
3. Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;
4. Wakil Dekan Bidang Akademik Fakultas llmu Tarbiyah dan Keguruan:
5. Ketua Jurusan {program_studi} Fakultas llmu Tarbiyah dan Keguruan.
6. Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
[/TEMBUSAN]
EOT;

        // 3. Template Surat Pengantar Mutasi
        $skMutasi = $kopStandar . "\n\n" . <<<EOT
Nomor: {nomor_surat}                         Cirebon, {tanggal_surat}
Lampiran: 1 (satu berkas)
Hal: Surat Pengantar Pembuatan SK Mutasi Kuliah (Pengunduran Diri)

Kepada:
Yth. Rektor
UIN Siber Syekh Nurjati Cirebon
di
Cirebon

Assalamu’alaikum Wr. Wb.

Berdasarkan surat permohonan saudara/i {nama} Nomor Induk Mahasiswa {nim} jurusan {program_studi} pada tanggal {tanggal_permohonan}, sebagaimana pada pokok surat diatas, maka pada prinsipnya kami tidak keberatan yang bersangkutan Mutasi kuliah di Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon dan diberikan SK Mutasi Kuliah (Keluar).
Demikian Surat Pengantar ini kami sampaikan, atas perhatian dan kerja samanya kami ucapkan terimakasih.

Wassalamu’alaikum Wr. Wb.

[PENETAPAN]
Dekan,

{qr_code}

Dr. H. Saifuddin, M.Ag.
[/PENETAPAN]

[TEMBUSAN]
Tembusan:
1. Wakil Rektor I Bid. Akademik UIN Siber Syekh Nurjati Cirebon;
2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;
[/TEMBUSAN]
EOT;

        // 4. Template Surat Izin Observasi
        $skObservasi = $kopStandar . "\n\n" . <<<EOT
Nomor: {nomor_surat}                         Cirebon, {tanggal_surat}
Hal: Permohonan Izin Observasi

Yth. {tujuan_surat}
di
{alamat_kegiatan}

Assalamu'alaikum Warahmatullahi Wabarakatuh

Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon, dengan ini memohon perkenan Bapak/Ibu untuk menerima mahasiswa/i Jurusan {program_studi} melakukan observasi Mata Kuliah {mata_kuliah} di {lokasi_kegiatan}. Adapun nama mahasiswa/i yang dimaksud antara lain:

{tabel_mahasiswa}

Demikian permohonan ini disampaikan, atas perhatian dan kerjasamanya diucapkan terima kasih.

Wassalamu'alaikum Warahmatullahi Wabarakatuh

[PENETAPAN]
a.n. Dekan,
{jabatan_pejabat}

{qr_code}

{nama_pejabat}
[/PENETAPAN]
EOT;

        // 5. Template SK Pembimbing Skripsi
        $skPembimbing = $kopStandar . "\n\n" . <<<EOT
KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN
UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON
Nomor: {nomor_surat}

tentang
PENETAPAN DOSEN PEMBIMBING SKRIPSI
DENGAN RAHMAT TUHAN YANG MAHA ESA
DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON

Menimbang :
a. Bahwa untuk kelancaran penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan perlu ditetapkan Dosen Pembimbing Skripsi;
b. Mereka yang namanya disebut dalam surat keputusan ini dipandang mampu dan memenuhi syarat untuk melakukan bimbingan penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan;

Mengingat :
1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;
2. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi;
3. Peraturan Menteri Agama Republik Indonesia tentang Organisasi dan Tata Kerja UIN Siber Syekh Nurjati Cirebon.

MEMUTUSKAN :

Menetapkan :
KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON TENTANG PENETAPAN DOSEN PEMBIMBING SKRIPSI.

KESATU : Mengangkat Saudara:
1. Pembimbing I  : {pembimbing_1}
2. Pembimbing II : {pembimbing_2}
Untuk membimbing penulisan skripsi mahasiswa:
Nama    : {nama}
NIM     : {nim}
Jurusan : {program_studi}
Judul   : {judul_kegiatan}

KEDUA : Surat Keputusan ini berlaku sejak tanggal ditetapkan dengan ketentuan apabila terdapat kekeliruan akan diadakan perbaikan sebagaimana mestinya.

[PENETAPAN]
Ditetapkan di Cirebon
pada tanggal {tanggal_surat}

a.n. Dekan,
Wakil Dekan I Bidang Akademik,

{qr_code}

{nama_pejabat}
NIP. {nip_pejabat}
[/PENETAPAN]

[TEMBUSAN]
Tembusan:
1. Dekan FITK UIN Siber Syekh Nurjati Cirebon;
2. Dosen Pembimbing Skripsi yang bersangkutan;
3. Mahasiswa yang bersangkutan.
[/TEMBUSAN]
EOT;

        // 6. Template Surat Keterangan Lulus
        $skLulus = $kopStandar . "\n\n" . <<<EOT
SURAT KETERANGAN LULUS
Nomor : {nomor_surat}

Yang bertanda tangan di bawah ini menerangkan bahwa:
Nama        : {nama}
NIM         : {nim}
Tempat, Tgl : {ttl}
Program St. : {program_studi}
Fakultas    : {fakultas}

Telah menyelesaikan seluruh beban studi dan dinyatakan LULUS dalam sidang yudisium pada tanggal {tanggal_yudisium}, kepada yang bersangkutan diberikan gelar {gelar}.

Demikian surat keterangan ini diberikan untuk dipergunakan sebagaimana mestinya.

[PENETAPAN]
Cirebon, {tanggal_surat}
Dekan,

{qr_code}

{nama_pejabat}
NIP. {nip_pejabat}
[/PENETAPAN]
EOT;

        // 7. Template Rekomendasi Beasiswa
        $skBeasiswa = $kopStandar . "\n\n" . <<<EOT
SURAT REKOMENDASI BEASISWA
Nomor : {nomor_surat}

Yang bertanda tangan di bawah ini:
Nama        : {nama_pejabat}
Jabatan     : {jabatan_pejabat}

Dengan ini memberikan rekomendasi kepada:
Nama        : {nama}
NIM         : {nim}
Tempat, Tgl : {ttl}
Program St. : {program_studi}
Fakultas    : {fakultas}

Bahwa nama tersebut di atas adalah benar mahasiswa aktif Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon dan memiliki kelakuan baik serta prestasi akademik yang memadai untuk diusulkan menerima {nama_beasiswa}.

Demikian surat rekomendasi ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.

[PENETAPAN]
Cirebon, {tanggal_surat}
{jabatan_pejabat},

{qr_code}

{nama_pejabat}
NIP. {nip_pejabat}
[/PENETAPAN]
EOT;

        // Seed ke masing-masing record jenis_surat
        DB::table('jenis_surat')->where('kode_jenis', 'SKCUTIKULI')->orWhere('nama', 'like', '%Cuti Kuliah%')->update(['content_template' => $skCuti]);
        DB::table('jenis_surat')->where('kode_jenis', 'SKAKTIFSET')->orWhere('nama', 'like', '%Aktif Setelah Cuti%')->update(['content_template' => $skAktif]);
        DB::table('jenis_surat')->where('kode_jenis', 'SURATPENGA')->orWhere('nama', 'like', '%Mutasi%')->update(['content_template' => $skMutasi]);
        DB::table('jenis_surat')->where('kode_jenis', 'SURATIZINO')->orWhere('nama', 'like', '%Observasi%')->update(['content_template' => $skObservasi]);
        DB::table('jenis_surat')->where('kode_jenis', 'SURATSKPEM')->orWhere('nama', 'like', '%Pembimbing%')->update(['content_template' => $skPembimbing]);
        DB::table('jenis_surat')->where('kode_jenis', 'SURATKETER')->orWhere('nama', 'like', '%Lulus%')->update(['content_template' => $skLulus]);
        DB::table('jenis_surat')->where('kode_jenis', 'SURATREKOM')->orWhere('nama', 'like', '%Beasiswa%')->update(['content_template' => $skBeasiswa]);

        // Default fallback untuk jenis surat lain
        DB::table('jenis_surat')->whereNull('content_template')->orWhere('content_template', '')->update([
            'content_template' => $skCuti
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_surat', function (Blueprint $table) {
            $table->dropColumn('content_template');
        });
    }
};
