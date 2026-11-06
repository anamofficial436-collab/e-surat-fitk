<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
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
<hr style="border:none; border-top:3px double #000; margin:0 0 12px;">
KOP;

        // =========================================================
        // 1. SK CUTI KULIAH — HTML template
        // =========================================================
        $skCuti = $kopStandar . <<<'EOT'
<div class="title-box" style="text-align:center; margin:12px 0;">
  <h4 style="margin:0; font-size:11pt; font-weight:bold; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</h4>
  <p style="margin:4px 0; font-size:10.5pt; font-weight:bold;">NOMOR {nomor_surat} TAHUN {tahun}</p>
  <p style="margin:6px 0; font-size:10.5pt; font-weight:bold;">TENTANG<br>CUTI KULIAH MAHASISWA PROGRAM S1<br>FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UIN SIBER SYEKH NURJATI CIREBON</p>
</div>

<table class="content-table" style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td width="16%" style="vertical-align:top; padding:2px 0;"><strong>Menimbang</strong></td>
    <td width="2%" style="vertical-align:top; padding:2px 0;">:</td>
    <td width="82%" style="vertical-align:top; padding:2px 0; text-align:justify;">
      a. surat Permohonan dari Saudara <strong>{nama}</strong> tanggal {tanggal_permohonan} tentang Permohonan Cuti Kuliah.;<br>
      b. bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Cuti Kuliah Mahasiswa Program S1 atas nama <strong>{nama}</strong> terhitung mulai {tanggal_surat};
    </td>
  </tr>
  <tr><td colspan="3" style="height:4px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>Mengingat</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">
      1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
      2. Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;<br>
      3. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;<br>
      4. Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      5. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;<br>
      6. Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      7. Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; margin:8px 0 6px;">MEMUTUSKAN :</div>

<table class="content-table" style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td width="16%" style="vertical-align:top; padding:2px 0;"><strong>Menetapkan</strong></td>
    <td width="2%" style="vertical-align:top; padding:2px 0;">:</td>
    <td width="82%" style="vertical-align:top; padding:2px 0;"><strong>KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG CUTI KULIAH MAHASISWA PROGRAM S1 FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.</strong></td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KESATU</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">Memberi Rekomendasi kepada Saudara <strong>{nama}</strong> mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi {program_studi}, Semester {semester_romawi}, NIM. {nim} terhitung mulai {tanggal_surat} dinyatakan cuti kuliah di semester {semester_jenis} tahun akademik {tahun_akademik} pada Jurusan/Prodi tersebut.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KEDUA</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KETIGA</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">Surat Keputusan ini berlaku terhitung mulai {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.</td>
  </tr>
</table>

<div class="ttd-wrap" style="display:flex; justify-content:flex-end; margin-top:16px; page-break-inside:avoid;">
  <div class="ttd" style="width:260px; text-align:left;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>DEKAN,</strong>
    <div class="qr-box">{qr_code}</div>
    <b><u>{nama_pejabat}</u></b><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div class="tembusan-box" style="margin-top:14px; font-size:9pt; line-height:1.35;">
  <strong>Tembusan:</strong><br>
  1. Rektor UIN Siber Syekh Nurjati Cirebon;<br>
  2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;<br>
  3. Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;<br>
  4. Wakil Dekan Bidang Akademik Fakultas Ilmu Tarbiyah dan Keguruan;<br>
  5. Ketua Jurusan {program_studi} Fakultas Ilmu Tarbiyah dan Keguruan;<br>
  6. Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        // =========================================================
        // 2. SK AKTIF KULIAH SETELAH CUTI — HTML template
        // =========================================================
        $skAktif = $kopStandar . <<<'EOT'
<div class="title-box" style="text-align:center; margin:12px 0;">
  <h4 style="margin:0; font-size:11pt; font-weight:bold; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</h4>
  <p style="margin:4px 0; font-size:10.5pt; font-weight:bold;">NOMOR {nomor_surat} TAHUN {tahun}</p>
  <p style="margin:6px 0; font-size:10.5pt; font-weight:bold;">TENTANG<br>AKTIF KULIAH MAHASISWA PROGRAM S1<br>FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UIN SIBER SYEKH NURJATI CIREBON</p>
</div>

<table class="content-table" style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td width="16%" style="vertical-align:top; padding:2px 0;"><strong>Menimbang</strong></td>
    <td width="2%" style="vertical-align:top; padding:2px 0;">:</td>
    <td width="82%" style="vertical-align:top; padding:2px 0; text-align:justify;">
      a. surat Permohonan dari Saudara <strong>{nama}</strong> tanggal {tanggal_permohonan} tentang Permohonan Aktif Kuliah setelah Izin Cuti Akademik.;<br>
      b. bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Aktif Kuliah Mahasiswa Program S1 setelah Izin Cuti Akademik atas nama <strong>{nama}</strong> terhitung mulai {tanggal_surat};
    </td>
  </tr>
  <tr><td colspan="3" style="height:4px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>Mengingat</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">
      1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
      2. Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;<br>
      3. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;<br>
      4. Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      5. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;<br>
      6. Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
      7. Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; margin:8px 0 6px;">MEMUTUSKAN :</div>

<table class="content-table" style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td width="16%" style="vertical-align:top; padding:2px 0;"><strong>Menetapkan</strong></td>
    <td width="2%" style="vertical-align:top; padding:2px 0;">:</td>
    <td width="82%" style="vertical-align:top; padding:2px 0;"><strong>KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG AKTIF KULIAH MAHASISWA PROGRAM S1 FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.</strong></td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KESATU</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">Memberi Rekomendasi kepada Saudara <strong>{nama}</strong> mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi {program_studi}, Semester {semester_romawi}, NIM. {nim} terhitung mulai {tanggal_surat} dinyatakan aktif kembali sebagai mahasiswa aktif di semester {semester_jenis} {tahun_akademik} pada Jurusan/Prodi tersebut.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KEDUA</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KETIGA</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">Surat Keputusan ini berlaku terhitung mulai {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.</td>
  </tr>
</table>

<div class="ttd-wrap" style="display:flex; justify-content:flex-end; margin-top:16px; page-break-inside:avoid;">
  <div class="ttd" style="width:260px; text-align:left;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>DEKAN,</strong>
    <div class="qr-box">{qr_code}</div>
    <b><u>{nama_pejabat}</u></b><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div class="tembusan-box" style="margin-top:14px; font-size:9pt; line-height:1.35;">
  <strong>Tembusan:</strong><br>
  1. Rektor UIN Siber Syekh Nurjati Cirebon;<br>
  2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;<br>
  3. Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;<br>
  4. Wakil Dekan Bidang Akademik Fakultas Ilmu Tarbiyah dan Keguruan;<br>
  5. Ketua Jurusan {program_studi} Fakultas Ilmu Tarbiyah dan Keguruan;<br>
  6. Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;
</div>
EOT;

        // =========================================================
        // 3. SURAT PENGANTAR MUTASI — HTML template
        // =========================================================
        $skMutasi = $kopStandar . <<<'EOT'
<div style="margin-bottom:14px; font-size:10.5pt; line-height:1.6;">
  <div>Nomor &nbsp;&nbsp;: {nomor_surat}</div>
  <div>Lampiran : -</div>
  <div>Hal &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: Pengantar Pindah Kuliah (Mutasi Keluar)</div>
</div>

<div style="margin-bottom:14px; font-size:10.5pt;">
  Kepada Yth.<br>
  <strong>Rektor/Pimpinan {tujuan_surat}</strong><br>
  di Tempat
</div>

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:10px;">
  Assalamu'alaikum Wr. Wb.<br><br>
  Dengan hormat, menindaklanjuti permohonan mahasiswa berikut ini yang bermaksud pindah kuliah (mutasi keluar) dari Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon ke perguruan tinggi yang Bapak/Ibu pimpin:
</p>

<table style="margin:8px 0 14px 20px; border-collapse:collapse; font-size:10.5pt;">
  <tr><td style="width:140px; padding:2px 0;">Nama</td><td style="width:12px;">:</td><td><strong>{nama}</strong></td></tr>
  <tr><td style="padding:2px 0;">NIM</td><td>:</td><td><strong>{nim}</strong></td></tr>
  <tr><td style="padding:2px 0;">Program Studi</td><td>:</td><td>{program_studi}</td></tr>
  <tr><td style="padding:2px 0;">Semester</td><td>:</td><td>{semester_romawi} ({semester_jenis})</td></tr>
  <tr><td style="padding:2px 0;">Tujuan Pindah</td><td>:</td><td>{tujuan_surat}</td></tr>
</table>

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:10px;">
  Sehubungan dengan hal tersebut di atas, kami menyampaikan surat pengantar ini sebagai bukti bahwa yang bersangkutan adalah mahasiswa aktif kami yang sah dan bermaksud melanjutkan studi di institusi Bapak/Ibu. Kami mohon kiranya berkenan menerima mahasiswa tersebut sesuai dengan peraturan dan ketentuan yang berlaku.
</p>

<p style="text-align:justify; font-size:10.5pt; line-height:1.6; margin-bottom:14px;">
  Demikian surat pengantar ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.<br><br>
  Wassalamu'alaikum Wr. Wb.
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

<div class="tembusan-box" style="margin-top:14px; font-size:9pt; line-height:1.35;">
  <strong>Tembusan:</strong><br>
  1. Rektor UIN Siber Syekh Nurjati Cirebon;<br>
  2. Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;<br>
  3. Wakil Dekan Bidang Akademik FITK;<br>
  4. Ketua Jurusan {program_studi} FITK;
</div>
EOT;

        // =========================================================
        // 4. SURAT IZIN OBSERVASI — HTML template
        // =========================================================
        $skObservasi = $kopStandar . <<<'EOT'
<div style="margin-bottom:14px; font-size:10.5pt; line-height:1.6;">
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

        // =========================================================
        // 5. SK PEMBIMBING SKRIPSI — HTML template
        // =========================================================
        $skPembimbing = $kopStandar . <<<'EOT'
<div class="title-box" style="text-align:center; margin:12px 0;">
  <h4 style="margin:0; font-size:11pt; font-weight:bold; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</h4>
  <p style="margin:4px 0; font-size:10.5pt; font-weight:bold;">Nomor: {nomor_surat}</p>
  <p style="margin:6px 0; font-size:10.5pt; font-weight:bold;">tentang<br>PENETAPAN DOSEN PEMBIMBING SKRIPSI<br>DENGAN RAHMAT TUHAN YANG MAHA ESA<br>DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON</p>
</div>

<table class="content-table" style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td width="16%" style="vertical-align:top; padding:2px 0;"><strong>Menimbang</strong></td>
    <td width="2%" style="vertical-align:top; padding:2px 0;">:</td>
    <td width="82%" style="vertical-align:top; padding:2px 0; text-align:justify;">
      a. Bahwa untuk kelancaran penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan perlu ditetapkan Dosen Pembimbing Skripsi;<br>
      b. Mereka yang namanya disebut dalam surat keputusan ini dipandang mampu dan memenuhi syarat untuk melakukan bimbingan penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan;
    </td>
  </tr>
  <tr><td colspan="3" style="height:4px;"></td></tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>Mengingat</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0; text-align:justify;">
      1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
      2. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi;<br>
      3. Peraturan Menteri Agama Republik Indonesia tentang Organisasi dan Tata Kerja UIN Siber Syekh Nurjati Cirebon;
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; margin:8px 0 6px;">MEMUTUSKAN :</div>

<table class="content-table" style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td width="16%" style="vertical-align:top; padding:2px 0;"><strong>Menetapkan</strong></td>
    <td width="2%" style="vertical-align:top; padding:2px 0;">:</td>
    <td width="82%" style="vertical-align:top; padding:2px 0;"><strong>KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON TENTANG PENETAPAN DOSEN PEMBIMBING SKRIPSI.</strong></td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KESATU</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0;">
      Mengangkat Saudara:<br>
      1. Pembimbing I &nbsp;: <strong>{pembimbing_1}</strong><br>
      2. Pembimbing II : <strong>{pembimbing_2}</strong><br>
      Untuk membimbing penulisan skripsi mahasiswa:<br>
      Nama &nbsp;&nbsp;&nbsp; : <strong>{nama}</strong><br>
      NIM &nbsp;&nbsp;&nbsp;&nbsp; : <strong>{nim}</strong><br>
      Jurusan : {program_studi}<br>
      Judul &nbsp;&nbsp; : {judul_kegiatan}
    </td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;"><strong>KEDUA</strong></td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td style="vertical-align:top; padding:2px 0;">Surat Keputusan ini berlaku sejak tanggal ditetapkan dengan ketentuan apabila terdapat kekeliruan akan diadakan perbaikan sebagaimana mestinya.</td>
  </tr>
</table>

<div class="ttd-wrap" style="display:flex; justify-content:flex-end; margin-top:16px; page-break-inside:avoid;">
  <div class="ttd" style="width:260px; text-align:left;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>a.n. Dekan,<br>Wakil Dekan I Bidang Akademik,</strong>
    <div class="qr-box">{qr_code}</div>
    <b><u>{nama_pejabat}</u></b><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div class="tembusan-box" style="margin-top:14px; font-size:9pt; line-height:1.35;">
  <strong>Tembusan:</strong><br>
  1. Dekan FITK UIN Siber Syekh Nurjati Cirebon;<br>
  2. Dosen Pembimbing Skripsi yang bersangkutan;<br>
  3. Mahasiswa yang bersangkutan.
</div>
EOT;

        // =========================================================
        // 6. SURAT KETERANGAN LULUS — HTML template (WAJIB ada "munaqosah")
        // =========================================================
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

        // =========================================================
        // 7. SURAT REKOMENDASI BEASISWA — HTML template
        // =========================================================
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

        // Update all jenis_surat records with HTML templates
        DB::table('jenis_surat')->where('kode_jenis', 'SKCUTIKULI')
            ->orWhere('nama', 'like', '%Cuti Kuliah%')
            ->update(['content_template' => $skCuti]);

        DB::table('jenis_surat')->where('kode_jenis', 'SKAKTIFSET')
            ->orWhere('nama', 'like', '%Aktif Setelah Cuti%')
            ->update(['content_template' => $skAktif]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATPENGA')
            ->orWhere('nama', 'like', '%Mutasi%')
            ->update(['content_template' => $skMutasi]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATIZINO')
            ->orWhere('nama', 'like', '%Observasi%')
            ->update(['content_template' => $skObservasi]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATSKPEM')
            ->orWhere('nama', 'like', '%Pembimbing%')
            ->update(['content_template' => $skPembimbing]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATKETER')
            ->orWhere('nama', 'like', '%Lulus%')
            ->update(['content_template' => $skLulus]);

        DB::table('jenis_surat')->where('kode_jenis', 'SURATREKOM')
            ->orWhere('nama', 'like', '%Beasiswa%')
            ->update(['content_template' => $skBeasiswa]);
    }

    public function down(): void
    {
        // Tidak perlu rollback — template sebelumnya sudah ada di migration sebelumnya
    }
};

