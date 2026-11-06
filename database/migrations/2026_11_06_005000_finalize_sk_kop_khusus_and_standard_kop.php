<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // =========================================================================
        // KOP STANDAR (Untuk surat selain SK: Observasi, Mutasi, Lulus, Beasiswa)
        // HANYA menggunakan class="kop", TANPA inline border-bottom dan TANPA <hr>
        // Garis ganda diatur murni oleh CSS .kop { border-bottom: 3px double #000; }
        // =========================================================================
        $kopStandar = <<<'KOP'
<div class="kop">
  <img class="kop-logo" src="{logo_url}" alt="Logo UIN Siber">
  <div class="kop-teks">
    <div class="kop-nama">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
    <div class="kop-nama">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
    <div class="kop-nama kop-nama-1">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
    <div class="kop-alamat">Alamat: Jl. Perjuangan By Pass Sunyaragi Telp. (0231) 481264 Faks. (0231) 489926 Cirebon 45132</div>
    <div class="kop-alamat">Website: web.syekhnurjati.ac.id/fitk &nbsp;|&nbsp; E-mail: fitk@syekhnurjati.ac.id</div>
  </div>
</div>
KOP;

        // =========================================================================
        // 1. SK CUTI KULIAH (100% PERSIS DARI CONTOH DOCX — KOP KHUSUS TANPA GARIS)
        // =========================================================================
        $skCuti = <<<'EOT'
<div style="text-align:center; margin-bottom:12px;">
  <div style="font-weight:bold; font-size:11.5pt; line-height:1.35;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11.5pt; line-height:1.35;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
  <div style="font-weight:bold; font-size:11pt; margin-top:5px;">NOMOR {nomor_surat} TAHUN {tahun}</div>
  <div style="font-weight:bold; font-size:11pt; margin-top:8px;">TENTANG</div>
  <div style="font-weight:bold; font-size:11pt;">CUTI KULIAH MAHASISWA PROGRAM S1</div>
  <div style="font-weight:bold; font-size:11pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11pt;">UIN SIBER SYEKH NURJATI CIREBON</div>
</div>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Menimbang</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">
      a. &nbsp;surat Permohonan dari Saudara <strong>{nama}</strong> tanggal {tanggal_permohonan} tentang Permohonan Cuti Kuliah.;<br><br>
      b. &nbsp;bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang &nbsp;Cuti Kuliah Mahasiswa Program S1 atas nama <strong>{nama}</strong> terhitung mulai {tanggal_surat};
    </td>
  </tr>
</table>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Mengingat</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">
      1. &nbsp;Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
      2. &nbsp;Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;<br>
      3. &nbsp;Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;<br>
      4. &nbsp;Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      5. &nbsp;Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;<br>
      6. &nbsp;Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      7. &nbsp;Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; font-size:10.5pt; margin:10px 0 6px;">MEMUTUSKAN :</div>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Menetapkan</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;"><strong>KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG CUTI KULIAH MAHASISWA PROGRAM S1 FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.</strong></td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KESATU</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Memberi Rekomendasi kepada Saudara <strong>{nama}</strong> mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi <strong>{program_studi}</strong>, Semester <strong>{semester_romawi}</strong>, NIM. <strong>{nim}</strong> terhitung mulai {tanggal_surat} dinyatakan cuti kuliah di semester <strong>{semester_jenis}</strong> tahun akademik <strong>{tahun_akademik}</strong> pada Jurusan/Prodi tersebut.</td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KEDUA</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.</td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KETIGA</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Surat Keputusan ini berlaku terhitung mulai {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.</td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:18px; page-break-inside:avoid;">
  <div style="width:260px; text-align:left; font-size:10.5pt;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>DEKAN,</strong>
    <div style="margin:10px 0 4px;">{qr_code}</div>
    <strong><u>SAIFUDDIN</u></strong>
  </div>
</div>

<div style="margin-top:20px; font-size:9.5pt; line-height:1.45;">
  <strong>Tembusan:</strong><br>
  1. &nbsp;Rektor UIN Siber Syekh Nurjati Cirebon;<br>
  2. &nbsp;Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;<br>
  3. &nbsp;Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;<br>
  4. &nbsp;Wakil Dekan Bidang Akademik Fakultas Ilmu Tarbiyah dan Keguruan:<br>
  5. &nbsp;Ketua Jurusan {program_studi} Fakultas Ilmu Tarbiyah dan Keguruan.<br>
  6. &nbsp;Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        // =========================================================================
        // 2. SK AKTIF KULIAH (100% PERSIS DARI CONTOH DOCX — KOP KHUSUS TANPA GARIS)
        // =========================================================================
        $skAktif = <<<'EOT'
<div style="text-align:center; margin-bottom:12px;">
  <div style="font-weight:bold; font-size:11.5pt; line-height:1.35;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11.5pt; line-height:1.35;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
  <div style="font-weight:bold; font-size:11pt; margin-top:5px;">NOMOR {nomor_surat} TAHUN {tahun}</div>
  <div style="font-weight:bold; font-size:11pt; margin-top:8px;">TENTANG</div>
  <div style="font-weight:bold; font-size:11pt;">AKTIF KULIAH MAHASISWA PROGRAM S1</div>
  <div style="font-weight:bold; font-size:11pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11pt;">UIN SIBER SYEKH NURJATI CIREBON</div>
</div>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Menimbang</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">
      a. &nbsp;surat Permohonan dari Saudara <strong>{nama}</strong> tanggal {tanggal_permohonan} tentang Permohonan Aktif Kuliah setelah Izin Cuti Akademik.;<br><br>
      b. &nbsp;bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang &nbsp;Aktif Kuliah Mahasiswa Program S1 setelah Izin Cuti Akademik atas nama <strong>{nama}</strong> terhitung mulai {tanggal_surat};
    </td>
  </tr>
</table>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Mengingat</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">
      Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
      Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;<br>
      Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;<br>
      Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;<br>
      Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; font-size:10.5pt; margin:10px 0 6px;">MEMUTUSKAN:</div>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Menetapkan</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;"><strong>KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG AKTIF KULIAH MAHASISWA PROGRAM S1 &nbsp;FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.</strong></td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KESATU</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Memberi Rekomendasi kepada Saudara <strong>{nama}</strong> mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi <strong>{program_studi}</strong>, Semester <strong>{semester_romawi}</strong>, NIM. <strong>{nim}</strong> terhitung mulai {tanggal_surat} dinyatakan aktif kembali sebagai mahasiswa aktif di semester <strong>{semester_jenis} {tahun_akademik}</strong> pada Jurusan/Prodi tersebut.</td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KEDUA</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.</td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KETIGA</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Surat Keputusan ini berlaku terhitung mulai bulan {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.</td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:18px; page-break-inside:avoid;">
  <div style="width:260px; text-align:left; font-size:10.5pt;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>DEKAN,</strong>
    <div style="margin:10px 0 4px;">{qr_code}</div>
    <strong><u>SAIFUDDIN</u></strong>
  </div>
</div>

<div style="margin-top:20px; font-size:9.5pt; line-height:1.45;">
  <strong>Tembusan:</strong><br>
  Rektor UIN Siber Syekh Nurjati Cirebon;<br>
  Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;<br>
  Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;<br>
  Wakil Dekan Bidang Akademik Fakultas llmu Tarbiyah dan Keguruan:<br>
  Ketua Jurusan {program_studi} Fakultas llmu Tarbiyah dan Keguruan.<br>
  Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        // =========================================================================
        // 3. SK PEMBIMBING SKRIPSI (100% PERSIS DARI CONTOH PDF — KOP KHUSUS TANPA GARIS)
        // =========================================================================
        $skPembimbing = <<<'EOT'
<div style="text-align:center; margin-bottom:12px;">
  <div style="margin-bottom:6px;"><img src="{logo_url}" alt="Logo UINSSC" style="width:68px; height:auto;"></div>
  <div style="font-weight:bold; font-size:13pt; line-height:1.3;">KEPUTUSAN DEKAN</div>
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">UNIVERSITAS ISLAM NEGERI (UIN) SIBER SYEKH NURJATI CIREBON</div>
  <div style="font-size:10.5pt; margin-top:4px;">Nomor: {nomor_surat}</div>
  <div style="font-size:10.5pt; margin-top:2px;">tentang</div>
  <div style="font-weight:bold; font-size:11pt; text-decoration:underline; margin-top:2px;">PENETAPAN DOSEN PEMBIMBING SKRIPSI</div>
  <div style="font-weight:bold; font-size:10.5pt; margin-top:8px;">DENGAN RAHMAT TUHAN YANG MAHA ESA</div>
  <div style="font-weight:bold; font-size:10.5pt;">DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON</div>
</div>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Menimbang</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">
      a. &nbsp;Bahwa untuk kelancaran penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan perlu ditetapkan Dosen Pembimbing Skripsi;<br><br>
      b. &nbsp;Mereka yang namanya disebut dalam surat keputusan ini dipandang mampu dan memenuhi syarat untuk melakukan bimbingan penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan;
    </td>
  </tr>
</table>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Mengingat</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">
      1. &nbsp;Undang-undang Nomor 20 Tahun 2003, tentang Sistem Pendidikan Nasional;<br>
      2. &nbsp;Peraturan Pemerintah Nomor 60 Tahun 1999, tentang Pendidikan Tinggi;<br>
      3. &nbsp;Keputusan Menteri Agama RI Nomor 36 Tahun 2014, tentang Statuta IAIN Syekh Nurjati Cirebon;<br>
      4. &nbsp;Peraturan Menteri Agama RI Nomor 25 Tahun 2022, tentang Organisasi dan Tata Kerja IAIN Syekh Nurjati Cirebon;<br>
      5. &nbsp;Peraturan Akademik IAIN Syekh Nurjati Cirebon Tahun 2021.<br>
      6. &nbsp;Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja UIN Siber Syekh Nurjati Cirebon.
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; font-size:10.5pt; margin:10px 0 6px;">MEMUTUSKAN</div>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Menetapkan</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;"><strong>Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Penetapan Dosen Pembimbing Skripsi</strong></td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">Pertama</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0;">
      Menugaskan Saudara:<br>
      <table style="border-collapse:collapse; margin:2px 0 6px; font-size:10.5pt;">
        <tr><td style="padding-right:10px; vertical-align:top;">1.</td><td style="padding-right:24px; vertical-align:top;"><strong>{pembimbing_1}</strong></td><td style="vertical-align:top;">Sebagai Dosen Pembimbing I</td></tr>
        <tr><td style="padding-right:10px; vertical-align:top;">2.</td><td style="padding-right:24px; vertical-align:top;"><strong>{pembimbing_2}</strong></td><td style="vertical-align:top;">Sebagai Dosen Pembimbing II</td></tr>
      </table>
      Dalam penulisan skripsi saudara : <strong>{nama}</strong> NIM : <strong>{nim}</strong> Jurusan : {program_studi} dengan judul : <strong>&ldquo;{judul_kegiatan}&rdquo;</strong><br><br>
      Bimbingan dilaksanakan mulai tanggal {tanggal_surat} sampai dengan mahasiswa tersebut menyelesaikan ujian munaqosah.
    </td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">Kedua</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Keputusan ini berlaku sejak tanggal ditetapkan dan akan ditinjau serta diperbaiki kembali sebagaimana mestinya, apabila terdapat kekeliruan dalam penetapan ini.</td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:16px; page-break-inside:avoid;">
  <div style="width:260px; text-align:left; font-size:10.5pt;">
    Ditetapkan di : Cirebon<br>
    Pada Tanggal : {tanggal_surat}<br><br>
    <strong>a.n. Dekan<br>Wakil Dekan I,</strong>
    <div style="margin:8px 0 4px;">{qr_code}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div style="margin-top:16px; font-size:9.5pt; line-height:1.4;">
  <strong>Tembusan :</strong><br>
  1. &nbsp;Ketua Jurusan {program_studi};<br>
  2. &nbsp;Pengelola Akademik Fakultas Ilmu Tarbiyah dan Keguruan.<br><br>
  <em>Surat ini diproses melalui Aplikasi Layanan Akademik dan Kemahasiswaan Mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan. Untuk penelusuran gunakan Token : {token}</em>
</div>
EOT;

        // =========================================================================
        // 4. SURAT PENGANTAR MUTASI (100% PERSIS CONTOH — KOP STANDAR 1 GARIS GANDA)
        // =========================================================================
        $skMutasi = $kopStandar . <<<'EOT'
<div style="font-size:10.5pt; line-height:1.6; margin-bottom:14px; margin-top:10px;">
  <table style="width:100%; border-collapse:collapse; font-size:10.5pt;">
    <tr>
      <td style="width:90px; vertical-align:top; padding:1px 0;">Nomor</td>
      <td style="width:12px; vertical-align:top; padding:1px 0;">:</td>
      <td style="vertical-align:top; padding:1px 0;">{nomor_surat}</td>
      <td style="text-align:right; vertical-align:top; padding:1px 0;">Cirebon, {tanggal_surat}</td>
    </tr>
    <tr>
      <td style="vertical-align:top; padding:1px 0;">Lampiran</td>
      <td style="vertical-align:top; padding:1px 0;">:</td>
      <td colspan="2" style="vertical-align:top; padding:1px 0;">1 (satu berkas)</td>
    </tr>
    <tr>
      <td style="vertical-align:top; padding:1px 0;">Hal</td>
      <td style="vertical-align:top; padding:1px 0;">:</td>
      <td colspan="2" style="vertical-align:top; padding:1px 0;">Surat Pengantar Pembuatan SK Mutasi Kuliah<br>(Pengunduran Diri)</td>
    </tr>
  </table>
</div>

<div style="font-size:10.5pt; margin-bottom:14px; line-height:1.6;">
  Kepada:<br>
  Yth. Rektor<br>
  UIN Siber Syekh Nurjati Cirebon<br>
  di<br>
  Cirebon
</div>

<p style="font-size:10.5pt; line-height:1.6; margin-bottom:10px;">Assalamu'alaikum Wr. Wb.</p>

<p style="font-size:10.5pt; text-align:justify; line-height:1.6; margin-bottom:10px;">
  Berdasarkan surat permohonan saudari <strong>{nama}</strong> Nomor Induk Mahasiswa <strong>{nim}</strong> jurusan {program_studi} pada tanggal {tanggal_permohonan}, sebagaimana pada pokok surat diatas, maka pada prinsipnya kami tidak keberatan yang bersangkutan Mutasi kuliah di Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon dan diberikan SK Mutasi Kuliah (Keluar) ke <strong>{tujuan_surat}</strong>.
</p>

<p style="font-size:10.5pt; text-align:justify; line-height:1.6; margin-bottom:10px;">
  Demikian Surat Pengantar ini kami sampaikan, atas perhatian dan kerja samanya kami ucapkan terimakasih.
</p>

<p style="font-size:10.5pt; line-height:1.6; margin-bottom:16px;">Wassalamu'alaikum Wr. Wb.</p>

<div style="display:flex; justify-content:flex-end; margin-top:10px; page-break-inside:avoid;">
  <div style="width:260px; text-align:left; font-size:10.5pt;">
    <strong>Dekan,</strong>
    <div style="margin:8px 0 4px;">{qr_code}</div>
    <strong><u>Dr. H. Saifuddin, M.Ag.</u></strong>
  </div>
</div>

<div style="margin-top:16px; font-size:9.5pt; line-height:1.45;">
  <strong>Tembusan:</strong><br>
  1. &nbsp;Wakil Rektor I Bid. Akademik UIN Siber Syekh Nurjati Cirebon;<br>
  2. &nbsp;Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        // =========================================================================
        // 5. SURAT IZIN OBSERVASI (KOP STANDAR 1 GARIS GANDA)
        // =========================================================================
        $skObservasi = $kopStandar . <<<'EOT'
<div style="margin-bottom:14px; font-size:10.5pt; line-height:1.6; margin-top:10px;">
  <div>Nomor &nbsp;&nbsp;: {nomor_surat}</div>
  <div>Lampiran : -</div>
  <div>Hal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: Permohonan Izin Observasi / Penelitian</div>
</div>

<div style="margin-bottom:14px; font-size:10.5pt;">
  Kepada Yth.<br>
  <strong>Pimpinan {tujuan_surat}</strong><br>
  di Tempat
</div>

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:10px;">
  Assalamu'alaikum Wr. Wb.<br><br>
  Dengan hormat, dalam rangka menyelesaikan tugas mata kuliah <strong>{mata_kuliah}</strong>, mahasiswa di bawah ini bermaksud melakukan observasi/penelitian di lembaga yang Bapak/Ibu pimpin:
</p>

{tabel_mahasiswa}

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:14px;">
  Besar harapan kami agar kiranya Bapak/Ibu berkenan memberikan izin kepada mahasiswa tersebut untuk melaksanakan kegiatan observasi/penelitian di lembaga yang Bapak/Ibu pimpin.<br><br>
  Demikian surat permohonan ini kami sampaikan. Atas izin dan bantuan Bapak/Ibu, kami ucapkan terima kasih.<br><br>
  Wassalamu'alaikum Wr. Wb.
</p>

<div class="ttd-wrap" style="display:flex; justify-content:flex-end; margin-top:10px; page-break-inside:avoid;">
  <div class="ttd" style="width:260px; text-align:left;">
    Cirebon, {tanggal_surat}<br><br>
    <strong>a.n. Dekan,<br>Wakil Dekan I,</strong>
    <div class="qr-box">{qr_code}</div>
    <b><u>{nama_pejabat}</u></b><br>
    NIP. {nip_pejabat}
  </div>
</div>
EOT;

        // =========================================================================
        // 6. SURAT KETERANGAN LULUS (KOP STANDAR 1 GARIS GANDA, TERSEDIA MUNAQOSAH)
        // =========================================================================
        $skLulus = $kopStandar . <<<'EOT'
<div class="title-box" style="text-align:center; margin:12px 0 20px;">
  <h4 style="margin:0; font-size:13pt; font-weight:bold; text-decoration:underline;">SURAT KETERANGAN LULUS</h4>
  <p style="margin:4px 0; font-size:10.5pt;">Nomor : {nomor_surat}</p>
</div>

<p style="font-size:10.5pt; margin-bottom:10px;">Yang bertanda tangan di bawah ini menerangkan bahwa:</p>

<table style="margin:4px 0 14px 20px; border-collapse:collapse; font-size:10.5pt;">
  <tr><td style="width:140px; padding:2px 0;">Nama</td><td style="width:12px;">:</td><td><strong>{nama}</strong></td></tr>
  <tr><td style="padding:2px 0;">NIM</td><td>:</td><td><strong>{nim}</strong></td></tr>
  <tr><td style="padding:2px 0;">Tempat, Tgl Lahir</td><td>:</td><td>{ttl}</td></tr>
  <tr><td style="padding:2px 0;">Program Studi</td><td>:</td><td>{program_studi}</td></tr>
  <tr><td style="padding:2px 0;">Fakultas</td><td>:</td><td>{fakultas}</td></tr>
  <tr><td style="padding:2px 0;">Judul Skripsi</td><td>:</td><td>{judul_kegiatan}</td></tr>
</table>

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:10px;">
  Telah menyelesaikan seluruh beban studi dan dinyatakan <strong>LULUS</strong> dalam sidang munaqosah/yudisium pada tanggal <strong>{tanggal_munaqosah}</strong>, dan telah mengikuti yudisium pada tanggal <strong>{tanggal_yudisium}</strong>, kepada yang bersangkutan diberikan gelar <strong>{gelar}</strong>.
</p>

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:14px;">
  Surat keterangan ini berlaku selama 6 (enam) bulan sejak diterbitkan dan diberikan untuk keperluan pengurusan ijazah/pekerjaan sebelum ijazah resmi terbit.<br><br>
  Demikian surat keterangan ini diberikan untuk dipergunakan sebagaimana mestinya.
</p>

<div class="ttd-wrap" style="display:flex; justify-content:flex-end; margin-top:10px; page-break-inside:avoid;">
  <div class="ttd" style="width:260px; text-align:left;">
    Cirebon, {tanggal_surat}<br><br>
    <strong>Dekan,</strong>
    <div class="qr-box">{qr_code}</div>
    <b><u>{nama_pejabat}</u></b><br>
    NIP. {nip_pejabat}
  </div>
</div>
EOT;

        // =========================================================================
        // 7. SURAT REKOMENDASI BEASISWA (KOP STANDAR 1 GARIS GANDA)
        // =========================================================================
        $skBeasiswa = $kopStandar . <<<'EOT'
<div class="title-box" style="text-align:center; margin:12px 0 20px;">
  <h4 style="margin:0; font-size:13pt; font-weight:bold; text-decoration:underline;">SURAT REKOMENDASI BEASISWA</h4>
  <p style="margin:4px 0; font-size:10.5pt;">Nomor : {nomor_surat}</p>
</div>

<p style="font-size:10.5pt; margin-bottom:4px;">Yang bertanda tangan di bawah ini:</p>
<table style="margin:4px 0 14px 20px; border-collapse:collapse; font-size:10.5pt;">
  <tr><td style="width:140px; padding:2px 0;">Nama</td><td style="width:12px;">:</td><td><strong>{nama_pejabat}</strong></td></tr>
  <tr><td style="padding:2px 0;">Jabatan</td><td>:</td><td>{jabatan_pejabat}</td></tr>
</table>

<p style="font-size:10.5pt; margin-bottom:4px;">Dengan ini memberikan rekomendasi kepada:</p>
<table style="margin:4px 0 14px 20px; border-collapse:collapse; font-size:10.5pt;">
  <tr><td style="width:140px; padding:2px 0;">Nama</td><td style="width:12px;">:</td><td><strong>{nama}</strong></td></tr>
  <tr><td style="padding:2px 0;">NIM</td><td>:</td><td><strong>{nim}</strong></td></tr>
  <tr><td style="padding:2px 0;">Tempat, Tgl Lahir</td><td>:</td><td>{ttl}</td></tr>
  <tr><td style="padding:2px 0;">Program Studi</td><td>:</td><td>{program_studi}</td></tr>
  <tr><td style="padding:2px 0;">Fakultas</td><td>:</td><td>{fakultas}</td></tr>
</table>

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:14px;">
  Bahwa nama tersebut di atas adalah benar mahasiswa aktif Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon dan memiliki kelakuan baik serta prestasi akademik yang memadai untuk diusulkan menerima <strong>{nama_beasiswa}</strong>.<br><br>
  Demikian surat rekomendasi ini dibuat dengan sebenarnya untuk dipergunakan sebagaimana mestinya.
</p>

<div class="ttd-wrap" style="display:flex; justify-content:flex-end; margin-top:10px; page-break-inside:avoid;">
  <div class="ttd" style="width:260px; text-align:left;">
    Cirebon, {tanggal_surat}<br><br>
    <strong>{jabatan_pejabat},</strong>
    <div class="qr-box">{qr_code}</div>
    <b><u>{nama_pejabat}</u></b><br>
    NIP. {nip_pejabat}
  </div>
</div>
EOT;

        // Update database untuk seluruh 7 jenis surat
        DB::table('jenis_surat')->where('kode_jenis', 'SKCUTIKULI')
            ->orWhere('nama', 'like', '%Cuti Kuliah%')
            ->update(['content_template' => $skCuti]);

        DB::table('jenis_surat')->where('kode_jenis', 'SKAKTIFSET')
            ->orWhere('nama', 'like', '%Aktif Setelah Cuti%')
            ->update(['content_template' => $skAktif]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATSKPEM')
            ->orWhere('nama', 'like', '%Pembimbing%')
            ->update(['content_template' => $skPembimbing]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATPENGA')
            ->orWhere('nama', 'like', '%Mutasi%')
            ->update(['content_template' => $skMutasi]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATIZINO')
            ->orWhere('nama', 'like', '%Observasi%')
            ->update(['content_template' => $skObservasi]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATKETER')
            ->orWhere('nama', 'like', '%Lulus%')
            ->update(['content_template' => $skLulus]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATREKOM')
            ->orWhere('nama', 'like', '%Beasiswa%')
            ->update(['content_template' => $skBeasiswa]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse needed
    }
};

