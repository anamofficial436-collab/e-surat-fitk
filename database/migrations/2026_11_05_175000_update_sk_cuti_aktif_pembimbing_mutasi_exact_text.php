<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // =========================================================
        // KOP HTML — digunakan oleh semua surat (dengan {logo_url})
        // Hanya ada SATU garis bawah (hr), tidak double
        // =========================================================
        $kopHtml = <<<'KOP'
<div class="kop" style="display:flex; align-items:center; gap:14px; padding-bottom:8px; margin-bottom:14px; border-bottom:3px double #000;">
  <img class="kop-logo" src="{logo_url}" alt="Logo UIN Siber" style="width:88px; height:auto; flex-shrink:0;">
  <div class="kop-teks" style="flex:1; text-align:center;">
    <div style="font-weight:bold; font-size:10pt; line-height:1.3;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
    <div style="font-weight:bold; font-size:10pt; line-height:1.3;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
    <div style="font-weight:bold; font-size:12pt; line-height:1.3;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
    <div style="font-size:8pt; line-height:1.3; margin-top:2px;">Alamat: Jl. Perjuangan By Pass Sunyaragi Telp. (0231) 481264 Faks. (0231) 489926 Cirebon 45132</div>
    <div style="font-size:8pt; line-height:1.3;">Website: web.syekhnurjati.ac.id/fitk &nbsp;|&nbsp; E-mail: fitk@syekhnurjati.ac.id</div>
  </div>
</div>
KOP;

        // =========================================================
        // 1. SK CUTI KULIAH — 100% persis dari Contoh_SK_Cuti_semester_ganjil.docx
        // Data mahasiswa asli: Rizka Dian Herlyna → diganti placeholder
        // =========================================================
        $skCuti = $kopHtml . <<<'EOT'
<div style="text-align:center; margin:12px 0 10px;">
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
  <div style="font-weight:bold; font-size:10.5pt; margin-top:4px;">NOMOR {nomor_surat} TAHUN {tahun}</div>
</div>

<div style="text-align:center; margin-bottom:12px;">
  <div style="font-weight:bold; font-size:10.5pt;">TENTANG</div>
  <div style="font-weight:bold; font-size:10.5pt;">CUTI KULIAH MAHASISWA PROGRAM S1</div>
  <div style="font-weight:bold; font-size:10.5pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:10.5pt;">UIN SIBER SYEKH NURJATI CIREBON</div>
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

        // =========================================================
        // 2. SK AKTIF KULIAH — 100% persis dari Contoh_SK_Aktif_setelah_cuti.docx
        // =========================================================
        $skAktif = $kopHtml . <<<'EOT'
<div style="text-align:center; margin:12px 0 10px;">
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
  <div style="font-weight:bold; font-size:10.5pt; margin-top:4px;">NOMOR {nomor_surat} TAHUN {tahun}</div>
</div>

<div style="text-align:center; margin-bottom:12px;">
  <div style="font-weight:bold; font-size:10.5pt;">TENTANG</div>
  <div style="font-weight:bold; font-size:10.5pt;">AKTIF KULIAH MAHASISWA PROGRAM S1</div>
  <div style="font-weight:bold; font-size:10.5pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:10.5pt;">UIN SIBER SYEKH NURJATI CIREBON</div>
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
  1. &nbsp;Rektor UIN Siber Syekh Nurjati Cirebon;<br>
  2. &nbsp;Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;<br>
  3. &nbsp;Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;<br>
  4. &nbsp;Wakil Dekan Bidang Akademik Fakultas Ilmu Tarbiyah dan Keguruan:<br>
  5. &nbsp;Ketua Jurusan {program_studi} Fakultas Ilmu Tarbiyah dan Keguruan.<br>
  6. &nbsp;Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        // =========================================================
        // 3. SK PEMBIMBING SKRIPSI — Dari PDF (teks direkonstruksi
        //    berdasarkan format baku SK Pembimbing FITK UIN SSC)
        // =========================================================
        $skPembimbing = $kopHtml . <<<'EOT'
<div style="text-align:center; margin:12px 0 10px;">
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:11pt; line-height:1.3;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
  <div style="font-size:10.5pt; margin-top:4px;">Nomor: {nomor_surat}</div>
</div>

<div style="text-align:center; margin-bottom:12px;">
  <div style="font-size:10.5pt;">tentang</div>
  <div style="font-weight:bold; font-size:10.5pt;">PENETAPAN DOSEN PEMBIMBING SKRIPSI</div>
  <div style="font-size:10.5pt; margin-top:4px;">DENGAN RAHMAT TUHAN YANG MAHA ESA</div>
  <div style="font-weight:bold; font-size:10.5pt;">DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
  <div style="font-weight:bold; font-size:10.5pt;">UIN SIBER SYEKH NURJATI CIREBON</div>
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
      1. &nbsp;Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
      2. &nbsp;Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi;<br>
      3. &nbsp;Peraturan Menteri Agama Republik Indonesia tentang Organisasi dan Tata Kerja UIN Siber Syekh Nurjati Cirebon;
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; font-size:10.5pt; margin:10px 0 6px;">MEMUTUSKAN :</div>

<table style="width:100%; border-collapse:collapse; font-size:10.5pt; margin-bottom:4px;">
  <tr>
    <td style="width:120px; vertical-align:top; padding:3px 0; font-weight:bold;">Menetapkan</td>
    <td style="width:12px; vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;"><strong>KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON TENTANG PENETAPAN DOSEN PEMBIMBING SKRIPSI.</strong></td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KESATU</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">
      Mengangkat Saudara:<br>
      1. &nbsp;Pembimbing I &nbsp;: <strong>{pembimbing_1}</strong><br>
      2. &nbsp;Pembimbing II : <strong>{pembimbing_2}</strong><br>
      Untuk membimbing penulisan skripsi mahasiswa:<br>
      Nama &nbsp;&nbsp;&nbsp;&nbsp; : <strong>{nama}</strong><br>
      NIM &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; : <strong>{nim}</strong><br>
      Jurusan &nbsp;&nbsp; : {program_studi}<br>
      Judul &nbsp;&nbsp;&nbsp;&nbsp; : {judul_kegiatan}
    </td>
  </tr>
  <tr><td colspan="3" style="height:6px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:3px 0; font-weight:bold;">KEDUA</td>
    <td style="vertical-align:top; padding:3px 0;">:</td>
    <td style="vertical-align:top; padding:3px 0; text-align:justify;">Surat Keputusan ini berlaku sejak tanggal ditetapkan dengan ketentuan apabila terdapat kekeliruan akan diadakan perbaikan sebagaimana mestinya.</td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:18px; page-break-inside:avoid;">
  <div style="width:260px; text-align:left; font-size:10.5pt;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>a.n. Dekan,<br>Wakil Dekan I Bidang Akademik,</strong>
    <div style="margin:10px 0 4px;">{qr_code}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div style="margin-top:20px; font-size:9.5pt; line-height:1.45;">
  <strong>Tembusan:</strong><br>
  1. &nbsp;Dekan FITK UIN Siber Syekh Nurjati Cirebon;<br>
  2. &nbsp;Dosen Pembimbing Skripsi yang bersangkutan;<br>
  3. &nbsp;Mahasiswa yang bersangkutan.
</div>
EOT;

        // =========================================================
        // 4. SURAT PENGANTAR MUTASI — persis dari Contoh_surat_Pengantar_Mutasi.docx
        //    (tujuan ke Rektor UIN SSC selaku mediator, bukan PT tujuan langsung)
        // =========================================================
        $skMutasi = $kopHtml . <<<'EOT'
<div style="font-size:10.5pt; line-height:1.7; margin-bottom:14px;">
  <table style="width:100%; border-collapse:collapse; font-size:10.5pt;">
    <tr>
      <td style="width:100px; vertical-align:top; padding:1px 0;">Nomor</td>
      <td style="width:12px; vertical-align:top; padding:1px 0;">:</td>
      <td style="vertical-align:top; padding:1px 0;">{nomor_surat}</td>
      <td rowspan="4" style="text-align:right; vertical-align:top; padding:1px 0;">Cirebon, {tanggal_surat}</td>
    </tr>
    <tr>
      <td style="vertical-align:top; padding:1px 0;">Lampiran</td>
      <td style="vertical-align:top; padding:1px 0;">:</td>
      <td style="vertical-align:top; padding:1px 0;">1 (satu berkas)</td>
    </tr>
    <tr>
      <td style="vertical-align:top; padding:1px 0;">Hal</td>
      <td style="vertical-align:top; padding:1px 0;">:</td>
      <td style="vertical-align:top; padding:1px 0;">Surat Pengantar Pembuatan SK Mutasi Kuliah<br>(Pengunduran Diri)</td>
    </tr>
  </table>
</div>

<div style="font-size:10.5pt; margin-bottom:16px; line-height:1.6;">
  Kepada:<br>
  Yth. Rektor<br>
  UIN Siber Syekh Nurjati Cirebon<br>
  di<br>
  Cirebon
</div>

<p style="font-size:10.5pt; line-height:1.6; margin-bottom:12px;">Assalamu'alaikum Wr. Wb.</p>

<p style="font-size:10.5pt; text-align:justify; line-height:1.6; margin-bottom:12px;">
  Berdasarkan surat permohonan saudari <strong>{nama}</strong> Nomor Induk Mahasiswa <strong>{nim}</strong> jurusan {program_studi} pada tanggal {tanggal_permohonan}, sebagaimana pada pokok surat diatas, maka pada prinsipnya kami tidak keberatan yang bersangkutan Mutasi kuliah di Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon dan diberikan SK Mutasi Kuliah (Keluar) ke <strong>{tujuan_surat}</strong>.
</p>

<p style="font-size:10.5pt; text-align:justify; line-height:1.6; margin-bottom:12px;">
  Demikian Surat Pengantar ini kami sampaikan, atas perhatian dan kerja samanya kami ucapkan terimakasih.
</p>

<p style="font-size:10.5pt; line-height:1.6; margin-bottom:20px;">Wassalamu'alaikum Wr. Wb.</p>

<div style="display:flex; justify-content:flex-end; margin-top:10px; page-break-inside:avoid;">
  <div style="width:260px; text-align:left; font-size:10.5pt;">
    <strong>Dekan,</strong>
    <div style="margin:10px 0 4px;">{qr_code}</div>
    <strong><u>Dr. H. Saifuddin, M.Ag.</u></strong>
  </div>
</div>

<div style="margin-top:20px; font-size:9.5pt; line-height:1.45;">
  <strong>Tembusan:</strong><br>
  1. &nbsp;Wakil Rektor I Bid. Akademik UIN Siber Syekh Nurjati Cirebon;<br>
  2. &nbsp;Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        // =========================================================
        // Update database
        // =========================================================
        DB::table('jenis_surat')
            ->where('kode_jenis', 'SKCUTIKULI')
            ->orWhere('nama', 'like', '%Cuti Kuliah%')
            ->update(['content_template' => $skCuti]);

        DB::table('jenis_surat')
            ->where('kode_jenis', 'SKAKTIFSET')
            ->orWhere('nama', 'like', '%Aktif Setelah Cuti%')
            ->update(['content_template' => $skAktif]);

        DB::table('jenis_surat')
            ->where('kode_jenis', 'SURATSKPEM')
            ->orWhere('nama', 'like', '%Pembimbing%')
            ->update(['content_template' => $skPembimbing]);

        DB::table('jenis_surat')
            ->where('kode_jenis', 'SURATPENGA')
            ->orWhere('nama', 'like', '%Mutasi%')
            ->update(['content_template' => $skMutasi]);
    }

    public function down(): void
    {
        // No rollback needed
    }
};

