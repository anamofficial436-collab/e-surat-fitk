@php
  $mhs = $pengajuan->mahasiswa ?? $mahasiswa ?? null;
  $suratModel = $surat ?? ($pengajuan->surat ?? null);
  $nomorSurat = $suratModel->nomor_surat ?? ($pengajuan->nomor_surat ?? '...../Un.30/F.I.1/PP.00.9/' . date('m/Y'));
  $kodeVerifikasi = $suratModel->qr_kode ?? ($pengajuan->qr_kode ?? 'sample-verify');
  $tokenCode = $suratModel->token ?? $suratModel->qr_kode ?? ($pengajuan->token ?? $kodeVerifikasi);
  $verifikasiUrl = $verifikasiUrl ?? route('verifikasi', ['kode' => $kodeVerifikasi]);

  if (!isset($qrSvg)) {
      try {
          $rawSvg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(64)->generate($verifikasiUrl);
          $qrSvg = preg_replace('/^\s*<\?xml[^>]*\?>\s*/i', '', $rawSvg);
      } catch (\Throwable $e) {
          $qrSvg = '<svg width="64" height="64" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#eee"/><text x="50%" y="50%" text-anchor="middle" font-size="9" dy=".3em">QR Code</text></svg>';
      }
  }

  $jenisSurat = $pengajuan->jenisSurat ?? null;
  $logo = $logo ?? \App\Services\SuratService::logoUrl();
  $prodiResmi = $prodi ?? \App\Services\SuratService::prodiResmi($mhs->program_studi ?? $mhs->prodi ?? '');
  $namaBesar = mb_strtoupper($mhs->nama ?? $mhs->nama_lengkap ?? '', 'UTF-8');
  $tglResmi = $tglSurat ?? ($suratModel && $suratModel->tanggal_surat ? $suratModel->tanggal_surat->translatedFormat('j F Y') : \Carbon\Carbon::now()->translatedFormat('j F Y'));

  $pejabatPenandatangan = $pejabat ?? \App\Services\SuratService::getPejabat($jenisSurat->penandatangan ?? 'WADEK1');
  $namaPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['nama'] ?? 'SAIFUDDIN') : ($pejabatPenandatangan->nama ?? 'SAIFUDDIN');
  $nipPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['nip'] ?? '197201072003121001') : ($pejabatPenandatangan->nip ?? '197201072003121001');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>SK Pembimbing Skripsi - {{ $nomorSurat }}</title>
  <style>
    @page { size: A4; margin: 10mm 18mm 12mm 18mm; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      background: #e8ece9;
      color: #000;
      font-family: 'Times New Roman', Times, serif;
      font-size: 10pt;
      line-height: 1.3;
    }
    .sheet {
      width: 210mm;
      min-height: 297mm;
      margin: 18px auto;
      padding: 10mm 18mm 12mm 18mm;
      background: #fff;
      box-shadow: 0 2px 14px rgba(0,0,0,.15);
      position: relative;
    }
    .sk-logo-wrap { text-align: center; margin-bottom: 4px; }
    .sk-logo { width: 62px; height: auto; }
    .sk-judul {
      text-align: center;
      font-weight: bold;
      margin: 1px 0;
      line-height: 1.25;
      font-size: 10.5pt;
    }
    .sk-judul-main { font-size: 12.5pt; }
    .sk-nomor { text-align: center; margin: 2px 0; font-size: 10pt; }
    .sk-tentang { text-align: center; margin: 2px 0; font-size: 10pt; }
    .sk-nama-sk {
      text-align: center;
      font-weight: bold;
      text-decoration: underline;
      margin: 2px 0;
      font-size: 11pt;
    }
    .sk-rahmat { text-align: center; font-weight: bold; margin: 6px 0 2px; font-size: 10pt; }
    .sk-pejabat { text-align: center; font-weight: bold; margin-bottom: 8px; font-size: 10pt; }

    table.sk {
      width: 100%;
      border-collapse: collapse;
      font-size: 10pt;
      line-height: 1.32;
    }
    table.sk td { vertical-align: top; padding: 2px 0; }
    td.k1 { width: 14%; font-weight: bold; }
    td.k2 { width: 2%; font-weight: bold; text-align: center; }

    ol.sk-list {
      margin: 0;
      padding-left: 18px;
      text-align: justify;
    }
    ol.sk-list.huruf { list-style-type: lower-alpha; }
    ol.sk-list li { margin-bottom: 2px; }

    .ttd-wrap {
      display: flex;
      justify-content: flex-end;
      margin-top: 14px;
      page-break-inside: avoid;
    }
    .ttd {
      width: 270px;
      text-align: left;
      font-size: 10pt;
      line-height: 1.3;
    }
    .qr-box { margin: 4px 0 2px; }
    .qr-box svg { width: 64px; height: 64px; display: block; }
    .token-text {
      font-size: 7.5pt;
      font-family: 'Courier New', Courier, monospace;
      color: #222;
      margin: 2px 0 3px;
    }

    .tembusan-box {
      margin-top: 10px;
      font-size: 8.5pt;
      line-height: 1.3;
      page-break-inside: avoid;
    }
    .tembusan-box ol { margin: 2px 0; padding-left: 18px; }

    .no-print {
      position: sticky;
      top: 12px;
      z-index: 50;
      display: flex;
      justify-content: center;
      gap: 10px;
      margin-bottom: 12px;
    }
    .btn-print {
      background: #059669;
      color: #fff;
      border: none;
      padding: 8px 20px;
      border-radius: 8px;
      font-weight: bold;
      font-size: 13px;
      cursor: pointer;
      box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .btn-print:hover { background: #047857; }
    .btn-close {
      background: #475569;
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-radius: 8px;
      font-weight: bold;
      font-size: 13px;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
    }

    @media print {
      body { background: #fff !important; }
      .sheet {
        margin: 0 !important;
        box-shadow: none !important;
        width: 100% !important;
        min-height: auto !important;
        padding: 0 !important;
      }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body>

<div class="no-print">
  <button type="button" class="btn-print" onclick="window.print()">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
    Cetak / Unduh PDF
  </button>
  <a href="javascript:window.close()" class="btn-close">Tutup</a>
</div>

<div class="sheet">
  @if (!empty($renderedNaskahHtml))
    {!! $renderedNaskahHtml !!}
  @else
  <div class="sk-logo-wrap">
    <img src="{{ $logo }}" alt="Logo" class="sk-logo">
  </div>
  <p class="sk-judul sk-judul-main">KEPUTUSAN DEKAN</p>
  <p class="sk-judul">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</p>
  <p class="sk-judul">UNIVERSITAS ISLAM NEGERI (UIN) SIBER SYEKH NURJATI CIREBON</p>
  <p class="sk-nomor">Nomor: {{ $nomorSurat }}</p>
  <p class="sk-tentang">tentang</p>
  <p class="sk-nama-sk">PENETAPAN DOSEN PEMBIMBING SKRIPSI</p>
  <p class="sk-rahmat">DENGAN RAHMAT TUHAN YANG MAHA ESA</p>
  <p class="sk-pejabat">DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON</p>

  <table class="sk">
    <tr>
      <td class="k1">Menimbang</td><td class="k2">:</td>
      <td>
        <ol class="sk-list huruf">
          <li>Bahwa untuk kelancaran penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan perlu ditetapkan Dosen Pembimbing Skripsi;</li>
          <li>Mereka yang namanya disebut dalam surat keputusan ini dipandang mampu dan memenuhi syarat untuk melakukan bimbingan penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan;</li>
        </ol>
      </td>
    </tr>
    <tr>
      <td class="k1">Mengingat</td><td class="k2">:</td>
      <td>
        <ol class="sk-list">
          <li>Undang-undang Nomor 20 Tahun 2003, tentang Sistem Pendidikan Nasional;</li>
          <li>Peraturan Pemerintah Nomor 4 Tahun 2014, tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;</li>
          <li>Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;</li>
          <li>Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja UIN Siber Syekh Nurjati Cirebon;</li>
          <li>Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta UIN Siber Syekh Nurjati Cirebon.</li>
        </ol>
      </td>
    </tr>
  </table>

  <p class="sk-judul" style="margin: 8px 0 4px;">MEMUTUSKAN</p>
  <table class="sk">
    <tr>
      <td class="k1">Menetapkan</td><td class="k2">:</td>
      <td><b>Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Penetapan Dosen Pembimbing Skripsi</b></td>
    </tr>
    <tr>
      <td class="k1">Pertama</td><td class="k2">:</td>
      <td>
        Menugaskan Saudara:
        <table style="border-collapse: collapse; margin: 2px 0 4px; font-size: 10pt;">
          <tr>
            <td style="padding-right: 8px;">1.</td>
            <td style="padding-right: 20px;"><strong>{{ $pengajuan->pembimbing_1 ?? '-' }}</strong></td>
            <td>Sebagai Dosen Pembimbing I</td>
          </tr>
          <tr>
            <td>2.</td>
            <td style="padding-right: 20px;"><strong>{{ $pengajuan->pembimbing_2 ?? '-' }}</strong></td>
            <td>Sebagai Dosen Pembimbing II</td>
          </tr>
        </table>
        Dalam penulisan skripsi saudara : <b>{{ $namaBesar }}</b> &nbsp; NIM : <b>{{ $mhs->nim ?? '-' }}</b> &nbsp; Jurusan : {{ $prodiResmi }} dengan judul : <b><i>&ldquo;{{ $pengajuan->judul_kegiatan ?? $pengajuan->judul_skripsi ?? '-' }}&rdquo;</i></b>
        <p style="margin-top: 6px; margin-bottom: 2px; text-align: justify;">
          Bimbingan dilaksanakan mulai tanggal {{ $tglResmi }} sampai dengan mahasiswa tersebut menyelesaikan ujian munaqosah.{{ ($pengajuan->keperluan ?? '') === 'Perpanjang SK Lama' ? ' Penetapan ini merupakan perpanjangan masa bimbingan skripsi.' : '' }}
        </p>
      </td>
    </tr>
    <tr>
      <td class="k1">Kedua</td><td class="k2">:</td>
      <td style="text-align: justify;">
        Keputusan ini berlaku sejak tanggal ditetapkan dan akan ditinjau serta diperbaiki kembali sebagaimana mestinya, apabila terdapat kekeliruan dalam penetapan ini.
      </td>
    </tr>
  </table>

  {{-- Tanda Tangan & QR Code (HANYA 1 BARIS KETERANGAN TOKEN) --}}
  <div class="ttd-wrap">
    <div class="ttd">
      <table style="border-collapse: collapse; font-size: 10pt;">
        <tr><td style="padding-right: 6px;">Ditetapkan di</td><td>: Cirebon</td></tr>
        <tr><td>Pada Tanggal</td><td>: {{ $tglResmi }}</td></tr>
      </table>
      a.n. Dekan<br>
      Wakil Dekan I,
      <div class="qr-box">{!! $qrSvg !!}</div>
      <div class="token-text">
        Token : {{ $tokenCode }}
      </div>
      <b><u>{{ $namaPejabat }}</u></b><br>
      NIP. {{ $nipPejabat }}
    </div>
  </div>

  {{-- Tembusan --}}
  <div class="tembusan-box">
    <strong>Tembusan :</strong>
    <ol>
      <li>Ketua Jurusan / Prodi {{ $prodiResmi }};</li>
      <li>Pengelola Akademik Fakultas Ilmu Tarbiyah dan Keguruan.</li>
    </ol>
  </div>
  @endif

  <div class="catatan-token-bawah" style="margin-top: 14px; padding-top: 6px; border-top: 0.5px solid #bbb; font-size: 7.5pt; font-style: italic; color: #444; font-family: 'Times New Roman', Times, serif; line-height: 1.35;">
    Surat ini diproses melalui Aplikasi Layanan Akademik dan Kemahasiswaan Mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan. Untuk penelusuran gunakan Token : <span style="font-family: 'Courier New', Courier, monospace; font-weight: bold; font-style: normal;">{{ $tokenCode ?? ($surat->token ?? '-') }}</span>
  </div>
</div>

</body>
</html>

