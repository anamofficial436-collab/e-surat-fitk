@php
  $mhs = $pengajuan->mahasiswa ?? $mahasiswa ?? null;
  $suratModel = $surat ?? ($pengajuan->surat ?? null);
  $nomorSurat = $suratModel->nomor_surat ?? ($pengajuan->nomor_surat ?? '4374/Un.30/F.I/PP.00.9/' . date('m/Y'));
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
  $namaPejabat = is_array($pejabatDekan) ? ($pejabatDekan['nama'] ?? 'Dr. H. Saifuddin, M.Ag.') : ($pejabatDekan->nama ?? 'Dr. H. Saifuddin, M.Ag.');
  $nipPejabat = is_array($pejabatDekan) ? ($pejabatDekan['nip'] ?? '197201072003121001') : ($pejabatDekan->nip ?? '197201072003121001');

  $tglResmi = $tglSurat ?? ($suratModel && $suratModel->tanggal_surat ? $suratModel->tanggal_surat->translatedFormat('j F Y') : \Carbon\Carbon::now()->translatedFormat('j F Y'));
  $tglPermohonan = $pengajuan && $pengajuan->created_at ? \Carbon\Carbon::parse($pengajuan->created_at)->translatedFormat('j F Y') : $tglResmi;
  $prodiResmi = \App\Services\SuratService::prodiResmi($mhs->program_studi ?? $mhs->prodi ?? '');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Pengantar Mutasi - {{ $nomorSurat }}</title>
  <style>
    @page { size: A4; margin: 15mm 20mm; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      background: #e8ece9;
      color: #000;
      font-family: 'Times New Roman', Times, serif;
      font-size: 11pt;
      line-height: 1.45;
    }
    .sheet {
      width: 210mm;
      min-height: 297mm;
      margin: 18px auto;
      padding: 15mm 20mm;
      background: #fff;
      box-shadow: 0 2px 14px rgba(0,0,0,.15);
    }
    .kop {
      display: flex;
      align-items: center;
      gap: 14px;
      border-bottom: 3px double #000;
      padding-bottom: 8px;
      margin-bottom: 16px;
    }
    .kop-logo { width: 88px; height: auto; flex-shrink: 0; }
    .kop-teks { flex: 1; text-align: center; }
    .kop-nama { font-weight: bold; font-size: 11.5pt; line-height: 1.25; }
    .kop-nama-1 { font-size: 13pt; }
    .kop-alamat { font-size: 8pt; line-height: 1.3; }
    .kop-nama + .kop-alamat { margin-top: 3px; }

    .meta-table { width: 100%; margin-bottom: 15px; border-collapse: collapse; }
    .meta-table td { vertical-align: top; padding: 2px 0; }

    .body-text { text-align: justify; text-indent: 32px; margin-bottom: 14px; }

    .ttd-wrap { display: flex; justify-content: flex-end; margin-top: 25px; page-break-inside: avoid; }
    .ttd { width: 270px; text-align: left; }
    .ttd .qr-box { display: block; margin: 8px 0; }
    .ttd .qr-box svg { width: 72px; height: 72px; display: block; }

    .tembusan-box { margin-top: 30px; font-size: 9.5pt; }
    .tembusan-box ol { margin: 3px 0 0 18px; padding: 0; line-height: 1.4; }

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
    /* Quill HTML output support */
    .ql-align-justify { text-align: justify !important; }
    .ql-align-center  { text-align: center !important; }
    .ql-align-right   { text-align: right !important; }
    .ql-editor p, p { margin: 0 0 8px; }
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
    <div class="kop">
      <img src="{{ $logo }}" class="kop-logo" alt="Logo">
      <div class="kop-teks">
        @foreach ($kopNama as $idx => $baris)
          <div class="kop-nama {{ $idx === 0 ? 'kop-nama-1' : '' }}">{{ $baris }}</div>
        @endforeach
        @foreach ($kopAlamat as $baris)
          <div class="kop-alamat">{{ $baris }}</div>
        @endforeach
      </div>
    </div>

  <table class="meta-table">
    <tr>
      <td width="14%">Nomor</td>
      <td width="2%">:</td>
      <td width="46%">{{ $nomorSurat }}</td>
      <td width="38%" style="text-align: right;">Cirebon, {{ $tglResmi }}</td>
    </tr>
    <tr>
      <td>Lampiran</td>
      <td>:</td>
      <td colspan="2">1 (satu berkas)</td>
    </tr>
    <tr>
      <td>Hal</td>
      <td>:</td>
      <td colspan="2"><strong>Surat Pengantar Pembuatan SK Mutasi Kuliah<br>(Pengunduran Diri)</strong></td>
    </tr>
  </table>

  {{-- Tujuan Surat & Salam Pembuka (Indentasi Proporsional di Bawah Baris Hal) --}}
  <div style="margin-left: 38px; margin-top: 15px; margin-bottom: 14px; line-height: 1.4;">
    Kepada:<br>
    Yth. <strong>Rektor UIN Siber Syekh Nurjati Cirebon</strong><br>
    di<br>
    &nbsp;&nbsp;&nbsp;&nbsp;Cirebon
  </div>

  {{-- Isi Surat Sejajar dengan Tujuan (Kepada: Yth. Rektor), Tidak Sejajar dengan No/Hal --}}
  <div style="margin-left: 38px;">
    <p style="margin-top: 14px; margin-bottom: 10px;"><i>Assalamu’alaikum Wr. Wb.</i></p>

    @if (!empty($jenisSurat->template_isi))
      <div class="body-text">
        {!! nl2br(e(strtr($jenisSurat->template_isi, [
          '{nama}' => $mhs->nama ?? 'Mahasiswa',
          '{nim}' => $mhs->nim ?? '-',
          '{program_studi}' => $prodiResmi,
          '{tanggal_permohonan}' => $tglPermohonan,
          '{tanggal_surat}' => $tglResmi,
        ]))) !!}
      </div>
    @else
      <p class="body-text">
        Berdasarkan surat permohonan saudara/i <strong>{{ $mhs->nama ?? 'Mahasiswa' }}</strong> Nomor Induk Mahasiswa <strong>{{ $mhs->nim ?? '-' }}</strong> jurusan <strong>{{ $prodiResmi }}</strong> pada tanggal {{ $tglPermohonan }}, sebagaimana pada pokok surat diatas, maka pada prinsipnya kami tidak keberatan yang bersangkutan Mutasi kuliah di Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon dan diberikan SK Mutasi Kuliah (Keluar).
      </p>

      <p class="body-text">
        Demikian Surat Pengantar ini kami sampaikan, atas perhatian dan kerja samanya kami ucapkan terimakasih.
      </p>
    @endif

    <p style="margin-top: 15px; margin-bottom: 25px;"><i>Wassalamu’alaikum Wr. Wb.</i></p>
  </div>

  <div class="ttd-wrap">
    <div class="ttd">
      Dekan Fakultas Ilmu Tarbiyah dan Keguruan,<br>
      <div class="qr-box">{!! $qrSvg !!}</div>
      <div style="font-size: 8pt; font-family: 'Courier New', Courier, monospace; color: #222; margin: 2px 0 4px;">
        Token : {{ $suratModel->token ?? $suratModel->qr_kode ?? ($surat->token ?? $kodeVerifikasi) }}
      </div>
      <b><u>{{ $namaPejabat }}</u></b><br>
      NIP. {{ $nipPejabat ?? '197201072003121001' }}
    </div>
  </div>

  <div class="tembusan-box">
    <strong>Tembusan:</strong>
    @if (!empty($jenisSurat->tembusan))
      <div style="margin-left: 4px; line-height: 1.4;">
        {!! nl2br(e($jenisSurat->tembusan)) !!}
      </div>
    @else
      <ol>
        <li>Wakil Rektor I Bid. Akademik UIN Siber Syekh Nurjati Cirebon;</li>
        <li>Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;</li>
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
