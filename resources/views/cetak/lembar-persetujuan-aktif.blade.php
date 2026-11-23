@php
  $mhs       = $mahasiswa ?? null;
  $namaMhs   = $mhs->nama_lengkap ?? '..................................................';
  $nimMhs    = $mhs->nim ?? '....................';
  $prodiMhs  = $mhs->prodi->nama_prodi ?? '....................';
  $semMhs    = $mhs ? \App\Services\SuratService::formatSemesterRomawi($mhs->semester) : '-';
  $namaDkn   = (is_array($dekan ?? null) ? ($dekan['nama'] ?? null) : ($dekan->nama ?? null)) ?: 'Dr. H. Saifuddin, M.Ag';
  $nipDkn    = (is_array($dekan ?? null) ? ($dekan['nip'] ?? null) : ($dekan->nip ?? null)) ?: '197201072003121001';
  // Dosen Pembimbing Akademik — prioritas dari $dosenPa, fallback dari data mahasiswa
  $rawNamaDosenPa = ($dosenPa->nama ?? null) ?: ($mhs->nama_dosen_pa ?? null);
  $nipDosenPa     = ($dosenPa->nip  ?? null) ?: ($mhs->nip_dosen_pa  ?? null);
  $namaDosenPa    = !empty($rawNamaDosenPa) ? \App\Services\DosenService::formatNamaGelar($rawNamaDosenPa, $nipDosenPa) : null;
  // Ketua Jurusan / Ketua Program Studi — jika tidak tersedia di API, biarkan kosong (null)
  $rawNamaKaprodi = $kaprodi->nama ?? null;
  $nipKaprodi     = $kaprodi->nip ?? null;
  $namaKaprodi    = (!empty($rawNamaKaprodi) || !empty($nipKaprodi))
      ? \App\Services\DosenService::formatNamaGelar($rawNamaKaprodi, $nipKaprodi)
      : null;
  $kopNama   ??= ['UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON', 'FAKULTAS ILMU TARBIYAH DAN KEGURUAN'];
  $kopAlamat ??= ['Jl. Perjuangan By Pass Sunyaragi Cirebon, Telp. (0231) 481264', 'Website: fitk.uinsyekhnurjati.ac.id'];
  $logoSrc   = $logo ?? \App\Services\SuratService::logoUrl();
  $alasanVal = $alasan ?? request()->query('alasan', '');
  // Keterangan cuti — dari variabel controller atau dari query string
  $semesterCuti      = $semesterCuti ?? request()->query('semester_cuti', '');
  $tahunAkademikCuti = $tahunAkademikCuti ?? request()->query('tahun_akademik_cuti', '');
  $keteranganCutiStr = '';
  if (!empty($semesterCuti) || !empty($tahunAkademikCuti)) {
      $thn = !empty($tahunAkademikCuti) ? $tahunAkademikCuti : (date('Y') . '/' . (date('Y')+1));
      $keteranganCutiStr = 'Semester ' . ($semesterCuti ?: '......') . ' Tahun Akademik ' . $thn;
  }
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Lembar Persetujuan Aktif Kembali Kuliah{{ $mhs ? ' - '.$mhs->nama_lengkap : '' }}</title>
  <style>
    @page { size: A4; margin: 15mm 20mm; }
    * { box-sizing: border-box; }
    body { margin:0; background:#E8ECE9; color:#000; font-family:'Times New Roman',Times,serif; font-size:11pt; line-height:1.35; }
    .sheet { width:210mm; min-height:297mm; margin:18px auto; padding:15mm 20mm; background:#fff; box-shadow:0 2px 14px rgba(0,0,0,.15); }
    .kop { display:flex; align-items:center; gap:14px; border-bottom:3px double #000; padding-bottom:8px; margin-bottom:16px; }
    .kop-logo { width:88px; height:auto; flex-shrink:0; }
    .kop-teks { flex:1; text-align:center; }
    .kop-nama { font-weight:bold; font-size:11.5pt; line-height:1.25; }
    .kop-nama-1 { font-size:13pt; }
    .kop-alamat { font-size:8pt; line-height:1.3; margin-top:3px; }
    .title-box { text-align:center; margin:12px 0 16px; }
    .title-box h4 { margin:0; font-size:12pt; text-transform:uppercase; text-decoration:underline; font-weight:bold; }
    .identity-table { width:100%; margin:10px 0 15px; border-collapse:collapse; }
    .identity-table td { padding:4px 0; vertical-align:top; }
    .ttd-table { width:100%; border-collapse:collapse; margin-top:15px; }
    .ttd-table td { width:50%; vertical-align:top; padding:5px 10px; }
    .ttd-space { height:60px; }
    .mengetahui-box { width:100%; text-align:center; margin-top:18px; }
    .petunjuk-box { margin-top:25px; padding:10px 14px; border:1px dashed #64748B; background:#F8FAFC; font-family:sans-serif; font-size:8.5pt; color:#334155; border-radius:6px; }
    .petunjuk-box ol { margin:5px 0 0 18px; padding:0; line-height:1.45; }
    .no-print { text-align:center; padding:12px; background:#fff; border-bottom:1px solid #ccc; font-family:Arial,sans-serif; }
    .no-print button { height:38px; padding:0 20px; border-radius:8px; border:none; background:#065F46; color:#fff; font-weight:600; cursor:pointer; font-size:13.5px; }
    @media print {
      body { background:#fff; }
      .no-print { display:none !important; }
      .sheet { margin:0; padding:0; width:auto; min-height:0; box-shadow:none; }
    }
  </style>
</head>
<body>
<div class="no-print">
  <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
</div>
<div class="sheet">
  <div class="kop">
    <img class="kop-logo" src="{{ $logoSrc }}" alt="Logo">
    <div class="kop-teks">
      @foreach ($kopNama as $i => $baris)
        <div class="kop-nama{{ $i === 0 ? ' kop-nama-1' : '' }}">{{ $baris }}</div>
      @endforeach
      @foreach ($kopAlamat as $baris)
        <div class="kop-alamat">{{ $baris }}</div>
      @endforeach
    </div>
  </div>
  <div class="title-box">
    <h4>LEMBAR PERSETUJUAN AKTIF KEMBALI KULIAH</h4>
  </div>
  <p>Yang bertanda tangan di bawah ini menerangkan permohonan aktif kembali kuliah mahasiswa:</p>
  <table class="identity-table">
    <tr><td width="25%">Nama Mahasiswa</td><td width="2%">:</td><td><strong>{{ $namaMhs }}</strong></td></tr>
    <tr><td>NIM</td><td>:</td><td>{{ $nimMhs }}</td></tr>
    <tr><td>Jurusan / Program Studi</td><td>:</td><td>{{ $prodiMhs }}</td></tr>
    <tr><td>Fakultas</td><td>:</td><td>Ilmu Tarbiyah dan Keguruan</td></tr>
    <tr><td>Semester / Tahun Akad.</td><td>:</td><td>{{ $semMhs }} / {{ date('Y') . '/' . (date('Y')+1) }}</td></tr>
    <tr><td>Keterangan Cuti</td><td>:</td><td>{{ !empty($keteranganCutiStr) ? $keteranganCutiStr : 'Semester ...... Tahun Akademik .........' }}</td></tr>
    <tr><td>Alasan Permohonan Aktif</td><td>:</td><td><strong>{{ !empty($alasanVal) ? $alasanVal : 'Telah menyelesaikan masa cuti/magang akademik' }}</strong></td></tr>
  </table>
  <p>Telah disetujui untuk mengajukan permohonan Aktif Kembali Kuliah oleh pihak-pihak di bawah ini:</p>
  <table class="ttd-table">
    <tr>
      <td style="text-align:left;">
        Menyetujui,<br><strong>Dosen Pembimbing Akademik</strong>
        <div class="ttd-space"></div>
        @if($namaDosenPa)
          ( <strong>{{ $namaDosenPa }}</strong> )<br>NIP. {{ $nipDosenPa ?: '.......................................' }}
        @else
          ( .................................................... )<br>NIP. ...............................................
        @endif
      </td>
      <td style="text-align:right;">
        Cirebon, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}<br>
        Menyetujui,<br><strong>Ketua Jurusan / Program Studi</strong>
        <div class="ttd-space"></div>
        @if($namaKaprodi)
          ( <strong>{{ $namaKaprodi }}</strong> )<br>NIP. {{ $nipKaprodi ?: '.......................................' }}
        @else
          ( .................................................... )<br>NIP. ...............................................
        @endif
      </td>
    </tr>
  </table>
  <div class="mengetahui-box">
    <p>Mengetahui,<br><strong>Dekan Fakultas Ilmu Tarbiyah dan Keguruan</strong></p>
    <div class="ttd-space"></div>
    <p><strong>{{ $namaDkn }}</strong><br>NIP. {{ $nipDkn }}</p>
  </div>
  <div class="petunjuk-box no-print">
    <strong>Petunjuk Alur TTD Digital DocuSign UIN SSC:</strong>
    <ol>
      <li>Unduh lembar persetujuan ini dalam format PDF.</li>
      <li>Buka portal DocuSign UIN SSC (<a href="https://docusign.uinssc.ac.id/" target="_blank">https://docusign.uinssc.ac.id/</a>).</li>
      <li>Minta Tanda Tangan Digital secara berurutan: Pembimbing Akademik, Ketua Jurusan, dan Dekan.</li>
      <li>Unggah kembali file PDF yang sudah lengkap ber-TTD DocuSign ke portal E-Surat pada menu Pengajuan Aktif Kuliah.</li>
    </ol>
  </div>
</div>
</body>
</html>
