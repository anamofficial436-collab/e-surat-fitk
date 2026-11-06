<?php

use App\Models\JenisSurat;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Integrasikan Lembar Persetujuan ke dalam content_template SK Cuti, SK Aktif, dan Mutasi.
     */
    public function up(): void
    {
        // 1. SK Cuti Kuliah
        $skCuti = JenisSurat::where('kode_jenis', 'SKCUTIKULI')->first();
        if ($skCuti && !str_contains($skCuti->content_template, 'LEMBAR PERSETUJUAN CUTI KULIAH')) {
            $lembarCuti = '
<div style="page-break-before:always; margin-top:35px; padding-top:25px; border-top:2px dashed #94A3B8;">
  <div style="text-align:center; margin-bottom:12px;">
    <h3 style="margin:0; font-size:12pt; text-transform:uppercase; text-decoration:underline; font-weight:bold;">LEMBAR PERSETUJUAN CUTI KULIAH</h3>
    <p style="margin:3px 0 0; font-size:9.5pt; color:#475569;">Draf &amp; Berkas Persyaratan Administrasi Penerbitan Surat Keputusan (SK) Dekan</p>
  </div>
  <p style="font-size:10.5pt; margin:6px 0;">Yang bertanda tangan di bawah ini menerangkan permohonan cuti kuliah mahasiswa:</p>
  <table style="width:100%; border-collapse:collapse; margin-bottom:12px; font-size:10.5pt;">
    <tr><td style="width:25%; padding:3px 0;">Nama Mahasiswa</td><td style="width:2%;">:</td><td style="padding:3px 0;"><strong>{nama}</strong></td></tr>
    <tr><td style="padding:3px 0;">NIM</td><td>:</td><td style="padding:3px 0;">{nim}</td></tr>
    <tr><td style="padding:3px 0;">Jurusan / Program Studi</td><td>:</td><td style="padding:3px 0;">{program_studi}</td></tr>
    <tr><td style="padding:3px 0;">Fakultas</td><td>:</td><td style="padding:3px 0;">Ilmu Tarbiyah dan Keguruan</td></tr>
    <tr><td style="padding:3px 0;">Semester / Tahun Akad.</td><td>:</td><td style="padding:3px 0;">{semester_romawi} / {tahun_akademik}</td></tr>
    <tr><td style="padding:3px 0;">Alasan Mengajukan Cuti</td><td>:</td><td style="padding:3px 0;"><strong>{alasan}</strong></td></tr>
  </table>
  <p style="font-size:10.5pt; margin:6px 0;">Telah disetujui untuk permohonan cuti kuliah oleh pihak-pihak berwenang:</p>
  <table style="width:100%; border-collapse:collapse; margin-top:14px; font-size:10.5pt;">
    <tr>
      <td style="width:50%; vertical-align:top; text-align:left; padding:4px 8px;">
        Menyetujui,<br><strong>Dosen Pembimbing Akademik</strong>
        <div style="height:55px;"></div>
        ( <strong>{dosen_pa_nama}</strong> )<br>NIP. {dosen_pa_nip}
      </td>
      <td style="width:50%; vertical-align:top; text-align:right; padding:4px 8px;">
        Cirebon, {tanggal_surat}<br>
        Menyetujui,<br><strong>Ketua Jurusan / Program Studi</strong>
        <div style="height:55px;"></div>
        ( <strong>{kajur_nama}</strong> )<br>NIP. {kajur_nip}
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; vertical-align:top; padding-top:18px;">
        Mengetahui,<br><strong>Dekan Fakultas Ilmu Tarbiyah dan Keguruan</strong>
        <div style="height:55px;"></div>
        ( <strong>{nama_pejabat}</strong> )<br>NIP. {nip_pejabat}
      </td>
    </tr>
  </table>
</div>';
            $skCuti->content_template .= $lembarCuti;
            $skCuti->save();
        }

        // 2. SK Aktif Setelah Cuti
        $skAktif = JenisSurat::where('kode_jenis', 'SKAKTIFSET')->first();
        if ($skAktif && !str_contains($skAktif->content_template, 'LEMBAR PERSETUJUAN AKTIF KULIAH SETELAH CUTI')) {
            $lembarAktif = '
<div style="page-break-before:always; margin-top:35px; padding-top:25px; border-top:2px dashed #94A3B8;">
  <div style="text-align:center; margin-bottom:12px;">
    <h3 style="margin:0; font-size:12pt; text-transform:uppercase; text-decoration:underline; font-weight:bold;">LEMBAR PERSETUJUAN AKTIF KULIAH SETELAH CUTI</h3>
    <p style="margin:3px 0 0; font-size:9.5pt; color:#475569;">Draf &amp; Berkas Persyaratan Administrasi Penerbitan Surat Keputusan (SK) Dekan</p>
  </div>
  <p style="font-size:10.5pt; margin:6px 0;">Yang bertanda tangan di bawah ini menerangkan permohonan aktif kembali kuliah mahasiswa:</p>
  <table style="width:100%; border-collapse:collapse; margin-bottom:12px; font-size:10.5pt;">
    <tr><td style="width:25%; padding:3px 0;">Nama Mahasiswa</td><td style="width:2%;">:</td><td style="padding:3px 0;"><strong>{nama}</strong></td></tr>
    <tr><td style="padding:3px 0;">NIM</td><td>:</td><td style="padding:3px 0;">{nim}</td></tr>
    <tr><td style="padding:3px 0;">Jurusan / Program Studi</td><td>:</td><td style="padding:3px 0;">{program_studi}</td></tr>
    <tr><td style="padding:3px 0;">Fakultas</td><td>:</td><td style="padding:3px 0;">Ilmu Tarbiyah dan Keguruan</td></tr>
    <tr><td style="padding:3px 0;">Semester Aktif Kembali</td><td>:</td><td style="padding:3px 0;">{semester_romawi} / {tahun_akademik}</td></tr>
  </table>
  <p style="font-size:10.5pt; margin:6px 0;">Telah disetujui untuk permohonan aktif kuliah kembali oleh pihak-pihak berwenang:</p>
  <table style="width:100%; border-collapse:collapse; margin-top:14px; font-size:10.5pt;">
    <tr>
      <td style="width:50%; vertical-align:top; text-align:left; padding:4px 8px;">
        Menyetujui,<br><strong>Dosen Pembimbing Akademik</strong>
        <div style="height:55px;"></div>
        ( <strong>{dosen_pa_nama}</strong> )<br>NIP. {dosen_pa_nip}
      </td>
      <td style="width:50%; vertical-align:top; text-align:right; padding:4px 8px;">
        Cirebon, {tanggal_surat}<br>
        Menyetujui,<br><strong>Ketua Jurusan / Program Studi</strong>
        <div style="height:55px;"></div>
        ( <strong>{kajur_nama}</strong> )<br>NIP. {kajur_nip}
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; vertical-align:top; padding-top:18px;">
        Mengetahui,<br><strong>Dekan Fakultas Ilmu Tarbiyah dan Keguruan</strong>
        <div style="height:55px;"></div>
        ( <strong>{nama_pejabat}</strong> )<br>NIP. {nip_pejabat}
      </td>
    </tr>
  </table>
</div>';
            $skAktif->content_template .= $lembarAktif;
            $skAktif->save();
        }

        // 3. Surat Pengantar Mutasi
        $skMutasi = JenisSurat::where('kode_jenis', 'SURATPENGA')->first();
        if ($skMutasi && !str_contains($skMutasi->content_template, 'LEMBAR PERSETUJUAN MUTASI MAHASISWA')) {
            $lembarMutasi = '
<div style="page-break-before:always; margin-top:35px; padding-top:25px; border-top:2px dashed #94A3B8;">
  <div style="text-align:center; margin-bottom:12px;">
    <h3 style="margin:0; font-size:12pt; text-transform:uppercase; text-decoration:underline; font-weight:bold;">LEMBAR PERSETUJUAN MUTASI MAHASISWA (KELUAR)</h3>
    <p style="margin:3px 0 0; font-size:9.5pt; color:#475569;">Draf &amp; Berkas Persyaratan Administrasi Penerbitan Surat Pengantar Mutasi</p>
  </div>
  <p style="font-size:10.5pt; margin:6px 0;">Yang bertanda tangan di bawah ini menerangkan permohonan mutasi kuliah mahasiswa:</p>
  <table style="width:100%; border-collapse:collapse; margin-bottom:12px; font-size:10.5pt;">
    <tr><td style="width:25%; padding:3px 0;">Nama Mahasiswa</td><td style="width:2%;">:</td><td style="padding:3px 0;"><strong>{nama}</strong></td></tr>
    <tr><td style="padding:3px 0;">NIM</td><td>:</td><td style="padding:3px 0;">{nim}</td></tr>
    <tr><td style="padding:3px 0;">Jurusan / Program Studi</td><td>:</td><td style="padding:3px 0;">{program_studi}</td></tr>
    <tr><td style="padding:3px 0;">Perguruan Tinggi Tujuan</td><td>:</td><td style="padding:3px 0;"><strong>{tujuan_surat}</strong></td></tr>
    <tr><td style="padding:3px 0;">Alasan Mutasi</td><td>:</td><td style="padding:3px 0;">{alasan}</td></tr>
  </table>
  <p style="font-size:10.5pt; margin:6px 0;">Telah disetujui permohonan mutasi oleh pihak-pihak berwenang:</p>
  <table style="width:100%; border-collapse:collapse; margin-top:14px; font-size:10.5pt;">
    <tr>
      <td style="width:50%; vertical-align:top; text-align:left; padding:4px 8px;">
        Menyetujui,<br><strong>Dosen Pembimbing Akademik</strong>
        <div style="height:55px;"></div>
        ( <strong>{dosen_pa_nama}</strong> )<br>NIP. {dosen_pa_nip}
      </td>
      <td style="width:50%; vertical-align:top; text-align:right; padding:4px 8px;">
        Cirebon, {tanggal_surat}<br>
        Menyetujui,<br><strong>Ketua Jurusan / Program Studi</strong>
        <div style="height:55px;"></div>
        ( <strong>{kajur_nama}</strong> )<br>NIP. {kajur_nip}
      </td>
    </tr>
    <tr>
      <td colspan="2" style="text-align:center; vertical-align:top; padding-top:18px;">
        Mengetahui,<br><strong>Dekan Fakultas Ilmu Tarbiyah dan Keguruan</strong>
        <div style="height:55px;"></div>
        ( <strong>{nama_pejabat}</strong> )<br>NIP. {nip_pejabat}
      </td>
    </tr>
  </table>
</div>';
            $skMutasi->content_template .= $lembarMutasi;
            $skMutasi->save();
        }
    }

    public function down(): void
    {
        // Safe reversible migration
    }
};

