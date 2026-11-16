@php
  $mhs = $pengajuan->mahasiswa ?? $mahasiswa ?? null;
  $suratModel = $surat ?? ($pengajuan->surat ?? null);
  $nomorSurat = $suratModel->nomor_surat ?? ($pengajuan->nomor_surat ?? 'B-...../Un.30/F.I.1/PP.00.9/' . date('m/Y'));
  $kodeVerifikasi = $suratModel->qr_kode ?? ($pengajuan->qr_kode ?? 'sample-verify');
  $verifikasiUrl = $verifikasiUrl ?? route('verifikasi', ['kode' => $kodeVerifikasi]);

  if (!isset($qrSvg)) {
      $rawSvg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(74)->generate($verifikasiUrl);
      $qrSvg = preg_replace('/^\s*<\?xml[^>]*\?>\s*/i', '', $rawSvg);
  }

  $jenisSurat = $pengajuan->jenisSurat ?? null;
  $kop = \App\Services\SuratService::getKop($jenisSurat);
  $kopNama = !empty($kopNama) ? $kopNama : array_filter(array_map('trim', explode("\n", $kop['nama'])));
  $kopAlamat = !empty($kopAlamat) ? $kopAlamat : array_filter(array_map('trim', explode("\n", $kop['alamat'])));
  $logo = $logo ?? \App\Services\SuratService::logoUrl();

  $pejabatDekan = $pejabat_dekan ?? ($pejabat ?? \App\Services\SuratService::getPejabat('DEKAN'));
  $namaPejabat = is_array($pejabatDekan) ? ($pejabatDekan['nama'] ?? 'SAIFUDDIN') : ($pejabatDekan->nama ?? 'SAIFUDDIN');
  $nipPejabat = is_array($pejabatDekan) ? ($pejabatDekan['nip'] ?? '197201072003121001') : ($pejabatDekan->nip ?? '197201072003121001');

  $tglResmi = $tglSurat ?? ($suratModel && $suratModel->tanggal_surat ? $suratModel->tanggal_surat->translatedFormat('j F Y') : \Carbon\Carbon::now()->translatedFormat('j F Y'));
  $tglPermohonan = $pengajuan && $pengajuan->created_at ? \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('j F Y') : $tglResmi;

  $rawSem = $pengajuan->semester ?? ($pengajuan->data_khusus['semester'] ?? 1);
  $romanToInt = ['I'=>1, 'II'=>2, 'III'=>3, 'IV'=>4, 'V'=>5, 'VI'=>6, 'VII'=>7, 'VIII'=>8, 'IX'=>9, 'X'=>10, 'XI'=>11, 'XII'=>12, 'XIII'=>13, 'XIV'=>14];
  if (is_string($rawSem) && isset($romanToInt[strtoupper(trim($rawSem))])) {
      $semesterNum = $romanToInt[strtoupper(trim($rawSem))];
      $semesterRomawi = strtoupper(trim($rawSem));
  } else {
      $semesterNum = (int) $rawSem ?: 1;
      $semesterRomawi = \App\Services\SuratService::angkaKeRomawi($semesterNum);
  }
  $semesterJenis = ($semesterNum % 2 === 0) ? 'genap' : 'ganjil';

  $tahunSekarang = $suratModel && $suratModel->tanggal_surat ? (int)$suratModel->tanggal_surat->format('Y') : (int)date('Y');
  $tahunAkademik = $pengajuan->data_khusus['tahun_akademik'] ?? ($tahunSekarang . '/' . ($tahunSekarang + 1));
  $prodiResmi = \App\Services\SuratService::prodiResmi($mhs->program_studi ?? $mhs->prodi ?? '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SK Aktif Kuliah - {{ $nomorSurat }}</title>
  <style>
    @page { size: A4; margin: 12mm 20mm 14mm 20mm; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      background: #e8ece9;
      color: #000;
      font-family: 'Times New Roman', Times, serif;
      font-size: 10.5pt;
      line-height: 1.32;
    }
    .sheet {
      width: 210mm;
      min-height: 297mm;
      margin: 18px auto;
      padding: 12mm 20mm 15mm 20mm;
      background: #fff;
      box-shadow: 0 2px 14px rgba(0,0,0,.15);
    }
    .kop {
      display: flex;
      align-items: center;
      gap: 14px;
      border-bottom: 3px double #000;
      padding-bottom: 6px;
      margin-bottom: 12px;
    }
    .kop-logo { width: 84px; height: auto; flex-shrink: 0; }
    .kop-teks { flex: 1; text-align: center; }
    .kop-nama { font-weight: bold; font-size: 11pt; line-height: 1.25; }
    .kop-nama-1 { font-size: 12.5pt; }
    .kop-alamat { font-size: 8pt; line-height: 1.25; }
    .kop-nama + .kop-alamat { margin-top: 3px; }

    .title-box { text-align: center; margin: 10px 0 12px; }
    .title-box h4 { margin: 0; font-size: 11pt; font-weight: bold; line-height: 1.3; }
    .title-box p { margin: 2px 0; font-size: 10pt; font-weight: bold; }

    .content-table { width: 100%; border-collapse: collapse; margin-bottom: 6px; font-size: 10.5pt; }
    .content-table td { vertical-align: top; padding: 2px 0; text-align: justify; }

    .ttd-wrap { display: flex; justify-content: flex-end; margin-top: 14px; page-break-inside: avoid; }
    .ttd { width: 260px; text-align: left; }
    .ttd .qr-box { display: block; margin: 6px 0; }
    .ttd .qr-box svg { width: 68px; height: 68px; display: block; }

    .tembusan-box { margin-top: 14px; font-size: 9pt; }
    .tembusan-box ol { margin: 2px 0 0 16px; padding: 0; line-height: 1.35; }

    .no-print {
      text-align: center;
      padding: 10px;
      background: #fff;
      border-bottom: 1px solid #ccc;
      font-family: Arial, sans-serif;
    }
    .no-print button {
      height: 38px;
      padding: 0 20px;
      border-radius: 8px;
      border: none;
      background: #1d4f3d;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      font-size: 13.5px;
    }
    /* Quill HTML output support (dari Rich Text Editor) */
    .ql-align-justify, [style*="text-align:justify"] { text-align: justify !important; }
    .ql-align-center,  [style*="text-align:center"]  { text-align: center !important; }
    .ql-align-right,   [style*="text-align:right"]   { text-align: right !important; }
    .ql-editor p, p { margin: 0 0 6px; }
    ol, ul { margin: 4px 0 4px 20px; padding: 0; }
    @media print {
      body { background: #fff; }
      .no-print { display: none !important; }
      .sheet { margin: 0; padding: 0; width: auto; min-height: 0; box-shadow: none; }
    }
  </style>
</head>
<body>

<div class="no-print">
  <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
</div>

<div class="sheet">
  @if (!empty($renderedNaskahHtml))
    {!! $renderedNaskahHtml !!}
  @else
    <div class="title-box" style="margin-top:0; margin-bottom:14px; text-align:center;">
        <div style="margin-bottom:6px;"><img src="{{ $logo }}" alt="Logo UINSSC" style="width:68px; height:auto;"></div>
        <h4 style="font-size:11.5pt; margin:0;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</h4>
        <p style="text-transform: uppercase; margin-top:4px;">NOMOR {{ $nomorSurat }} TAHUN {{ $tahunSekarang }}</p>
        <p style="margin-top: 6px;">TENTANG<br>AKTIF KULIAH MAHASISWA PROGRAM S1<br>FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UIN SIBER SYEKH NURJATI CIREBON</p>
    </div>

    <table class="content-table">
        <tr>
            <td width="16%"><strong>Menimbang</strong></td>
            <td width="2%">:</td>
            <td width="82%">
              @if (!empty($jenisSurat->konsiderans_menimbang))
                {!! nl2br(e(strtr($jenisSurat->konsiderans_menimbang, [
                  '{nama}' => $mhs->nama ?? 'Mahasiswa',
                  '{nim}' => $mhs->nim ?? '-',
                  '{tanggal_permohonan}' => $tglPermohonan,
                  '{tanggal_surat}' => $tglResmi,
                ]))) !!}
              @else
                <div style="margin-bottom: 4px;">
                  <strong>a.</strong> surat Permohonan dari Saudara <strong>{{ $mhs->nama ?? 'Mahasiswa' }}</strong> tanggal {{ $tglPermohonan }} tentang Permohonan Aktif Kuliah setelah Izin Cuti Akademik.;
                </div>
                <div>
                  <strong>b.</strong> bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Aktif Kuliah Mahasiswa Program S1 setelah Izin Cuti Akademik atas nama <strong>{{ $mhs->nama ?? 'Mahasiswa' }}</strong> terhitung mulai {{ $tglResmi }};
                </div>
              @endif
            </td>
        </tr>
        <tr><td colspan="3" style="height: 4px;"></td></tr>
        <tr>
            <td><strong>Mengingat</strong></td>
            <td>:</td>
            <td>
              @if (!empty($jenisSurat->konsiderans_mengingat))
                {!! nl2br(e($jenisSurat->konsiderans_mengingat)) !!}
              @else
                1. Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
                2. Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;<br>
                3. Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;<br>
                4. Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
                5. Peraturan Menteri Pendidikan, Kebudayaan, Riset, dan Teknologi Republik Indonesia Nomor 53 Tahun 2023 Tentang Penjaminan Mutu Pendidikan Tinggi;<br>
                6. Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja Universitas Islam Negeri Siber Syekh Nurjati Cirebon;<br>
                7. Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta Universitas Islam Negeri Siber Syekh Nurjati Cirebon;
              @endif
            </td>
        </tr>
    </table>

    <div style="text-align: center; font-weight: bold; margin: 8px 0 6px;">MEMUTUSKAN :</div>

    <table class="content-table">
        <tr>
            <td width="16%"><strong>Menetapkan</strong></td>
            <td width="2%">:</td>
            <td width="82%"><strong>KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG AKTIF KULIAH MAHASISWA PROGRAM S1 FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.</strong></td>
        </tr>
        <tr>
            <td><strong>KESATU</strong></td>
            <td>:</td>
            <td>Memberi Rekomendasi kepada Saudara <strong>{{ $mhs->nama ?? '-' }}</strong> mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi {{ $prodiResmi }}, Semester {{ $semesterRomawi }}, NIM. {{ $mhs->nim ?? '-' }} terhitung mulai {{ $tglResmi }} dinyatakan aktif kembali sebagai mahasiswa aktif di semester {{ $semesterJenis }} {{ $tahunAkademik }} pada Jurusan/Prodi tersebut.</td>
        </tr>
        <tr>
            <td><strong>KEDUA</strong></td>
            <td>:</td>
            <td>Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.</td>
        </tr>
        <tr>
            <td><strong>KETIGA</strong></td>
            <td>:</td>
            <td>Surat Keputusan ini berlaku terhitung mulai bulan {{ $tglResmi }}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.</td>
        </tr>
    </table>

    <div class="ttd-wrap">
      <div class="ttd">
        Ditetapkan di Cirebon<br>
        pada tanggal {{ $tglResmi }}<br><br>
        <strong>DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN,</strong>
        <div class="qr-box">{!! $qrSvg !!}</div>
        <div style="font-size:7.5pt; font-family:'Courier New',Courier,monospace; color:#222; margin:2px 0 4px;">
          Token : {{ $suratModel->token ?? $suratModel->qr_kode ?? ($surat->token ?? $kodeVerifikasi) }}
        </div>
        <b><u>{{ $namaPejabat }}</u></b>
      </div>
    </div>

    <div class="tembusan-box">
        <strong>Tembusan:</strong>
        @if (!empty($jenisSurat->tembusan))
          <div style="margin-left: 4px; line-height: 1.35;">
            {!! nl2br(e(strtr($jenisSurat->tembusan, ['{program_studi}' => $prodiResmi]))) !!}
          </div>
        @else
          <ol>
              <li>Rektor UIN Siber Syekh Nurjati Cirebon;</li>
              <li>Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;</li>
              <li>Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;</li>
              <li>Wakil Dekan Bidang Akademik Fakultas llmu Tarbiyah dan Keguruan:</li>
              <li>Ketua Jurusan {{ $prodiResmi }} Fakultas llmu Tarbiyah dan Keguruan.</li>
              <li>Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;</li>
          </ol>
        @endif
    </div>
  @endif

  <div class="catatan-token-bawah" style="margin-top: 14px; padding-top: 6px; border-top: 0.5px solid #bbb; font-size: 7.5pt; font-style: italic; color: #444; font-family: 'Times New Roman', Times, serif; line-height: 1.35;">
    Surat ini diproses melalui Aplikasi Layanan Akademik dan Kemahasiswaan Mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan. Untuk penelusuran gunakan Token : <span style="font-family: 'Courier New', Courier, monospace; font-weight: bold; font-style: normal;">{{ $suratModel->token ?? ($surat->token ?? ($suratModel->qr_kode ?? ($surat->qr_kode ?? '-'))) }}</span>
  </div>
</div>

</body>
</html>
