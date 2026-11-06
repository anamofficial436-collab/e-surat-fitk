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
        // 1. SK CUTI KULIAH — DENGAN LOGO DI TENGAH ATAS & MENGINGAT BERNOMOR 1-7
        // =========================================================================
        $skCuti = <<<'EOT'
<div style="text-align:center; margin-bottom:12px;">
  <div style="margin-bottom:6px;"><img src="{logo_url}" alt="Logo UINSSC" style="width:68px; height:auto;"></div>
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
        // 2. SK AKTIF KULIAH — DENGAN LOGO DI TENGAH ATAS & MENGINGAT BERNOMOR 1-7
        // =========================================================================
        $skAktif = <<<'EOT'
<div style="text-align:center; margin-bottom:12px;">
  <div style="margin-bottom:6px;"><img src="{logo_url}" alt="Logo UINSSC" style="width:68px; height:auto;"></div>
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
  4. &nbsp;Wakil Dekan Bidang Akademik Fakultas llmu Tarbiyah dan Keguruan:<br>
  5. &nbsp;Ketua Jurusan {program_studi} Fakultas llmu Tarbiyah dan Keguruan.<br>
  6. &nbsp;Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        DB::table('jenis_surat')->where('kode_jenis', 'SKCUTIKULI')
            ->orWhere('nama', 'like', '%Cuti Kuliah%')
            ->update(['content_template' => $skCuti]);

        DB::table('jenis_surat')->where('kode_jenis', 'SKAKTIFSET')
            ->orWhere('nama', 'like', '%Aktif Setelah Cuti%')
            ->update(['content_template' => $skAktif]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    }
};

