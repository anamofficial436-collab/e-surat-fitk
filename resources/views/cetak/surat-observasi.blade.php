@php
  $mhs = $pengajuan->mahasiswa ?? $mahasiswa ?? null;
  $suratModel = $surat ?? ($pengajuan->surat ?? null);
  $nomorSurat = $suratModel->nomor_surat ?? ($pengajuan->nomor_surat ?? 'B-...../Un.30/F.I.1/TL.00/' . date('m/Y'));
  $kodeVerifikasi = $suratModel->qr_kode ?? ($pengajuan->qr_kode ?? 'sample-verify');
  $tokenCode = $suratModel->token ?? $suratModel->qr_kode ?? ($pengajuan->token ?? $kodeVerifikasi);
  $verifikasiUrl = $verifikasiUrl ?? route('verifikasi', ['kode' => $kodeVerifikasi]);

  if (!isset($qrSvg)) {
      try {
          $rawSvg = (string) \SimpleSoftwareIO\QrCode\Facades\QrCode::size(74)->generate($verifikasiUrl);
          $qrSvg = preg_replace('/^\s*<\?xml[^>]*\?>\s*/i', '', $rawSvg);
      } catch (\Throwable $e) {
          $qrSvg = '<svg width="74" height="74" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#eee"/><text x="50%" y="50%" text-anchor="middle" font-size="9" dy=".3em">QR Code</text></svg>';
      }
  }

  $jenisSurat = $pengajuan->jenisSurat ?? null;
  $kop = \App\Services\SuratService::getKop($jenisSurat);
  $kopNama = !empty($kopNama) ? $kopNama : array_filter(array_map('trim', explode("\n", $kop['nama'])));
  $kopAlamat = !empty($kopAlamat) ? $kopAlamat : array_filter(array_map('trim', explode("\n", $kop['alamat'])));
  $logo = $logo ?? \App\Services\SuratService::logoUrl();

  $pejabatPenandatangan = $pejabat ?? \App\Services\SuratService::getPejabat($jenisSurat->penandatangan ?? 'WADEK1');
  $namaPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['nama'] ?? 'SAIFUDDIN') : ($pejabatPenandatangan->nama ?? 'SAIFUDDIN');
  $nipPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['nip'] ?? '197201072003121001') : ($pejabatPenandatangan->nip ?? '197201072003121001');
  $jabatanPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['jabatan'] ?? 'Wakil Dekan Bidang Akademik') : ($pejabatPenandatangan->jabatan ?? 'Wakil Dekan Bidang Akademik');

  $tglResmi = $tglSurat ?? ($suratModel && $suratModel->tanggal_surat ? $suratModel->tanggal_surat->translatedFormat('j F Y') : \Carbon\Carbon::now()->translatedFormat('j F Y'));
  $prodiResmi = $prodi ?? \App\Services\SuratService::prodiResmi($mhs->program_studi ?? $mhs->prodi ?? '');

  // Mahasiswa pemohon & anggota
  if (!isset($daftarMhs) || empty($daftarMhs)) {
      $daftarMhs = [
          [
              'nama' => $mhs->nama ?? $mhs->nama_lengkap ?? 'Nama Mahasiswa',
              'nim'  => $mhs->nim ?? '-',
          ]
      ];
      if ($pengajuan && $pengajuan->anggota && count($pengajuan->anggota) > 0) {
          foreach ($pengajuan->anggota as $ag) {
              $daftarMhs[] = [
                  'nama' => $ag->nama,
                  'nim'  => $ag->nim,
              ];
          }
      }
  }

  $perluLampiran = isset($perluLampiran) ? $perluLampiran : (count($daftarMhs) > 8);
  $tujuanSurat = $pengajuan->tujuan_surat ?? 'Pimpinan Lembaga / Instansi';
  $lokasiKegiatan = $pengajuan->lokasi_kegiatan ?? '';
  $alamatKegiatan = $pengajuan->alamat_kegiatan ?? 'Tempat';
  $mataKuliah = $pengajuan->mata_kuliah ?? ($pengajuan->keperluan ?? 'Observasi / Penelitian');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Izin Observasi - {{ $nomorSurat }}</title>
  <style>
    @page { size: A4; margin: 12mm 20mm 14mm 20mm; }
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
      padding: 12mm 20mm 15mm 20mm;
      background: #fff;
      box-shadow: 0 2px 14px rgba(0,0,0,.15);
      position: relative;
    }
    .kop {
      display: flex;
      align-items: center;
      gap: 14px;
      border-bottom: 3px double #000;
      padding-bottom: 6px;
      margin-bottom: 14px;
    }
    .kop-logo { width: 82px; height: auto; flex-shrink: 0; }
    .kop-teks { flex: 1; text-align: center; }
    .kop-nama { font-weight: bold; font-size: 11pt; line-height: 1.25; }
    .kop-nama-1 { font-size: 12.5pt; }
    .kop-alamat { font-size: 8pt; line-height: 1.25; }
    .kop-nama + .kop-alamat { margin-top: 3px; }

    .header-surat {
      display: flex;
      justify-content: space-between;
      gap: 20px;
      margin-bottom: 16px;
      font-size: 11pt;
      line-height: 1.4;
    }
    .header-surat-kiri { flex: 1; }
    .header-surat-kanan { text-align: right; white-space: nowrap; }

    .tujuan-box {
      margin-bottom: 16px;
      line-height: 1.4;
    }

    .isi {
      text-align: justify;
      text-indent: 36px;
      margin: 8px 0;
      line-height: 1.45;
    }

    .tabel-mhs {
      width: 100%;
      border-collapse: collapse;
      margin: 12px 0 14px;
      font-size: 10.5pt;
    }
    .tabel-mhs th, .tabel-mhs td {
      border: 1px solid #333;
      padding: 5px 8px;
    }
    .tabel-mhs th {
      background: #f4f4f4;
      font-weight: bold;
      text-align: center;
    }

    .ttd-wrap {
      display: flex;
      justify-content: flex-end;
      margin-top: 18px;
      page-break-inside: avoid;
    }
    .ttd {
      width: 270px;
      text-align: left;
      font-size: 11pt;
      line-height: 1.35;
    }
    .qr-box {
      margin: 6px 0 3px;
      display: inline-block;
    }
    .qr-box svg {
      width: 74px;
      height: 74px;
      display: block;
    }
    .token-text {
      font-size: 7.5pt;
      font-family: 'Courier New', Courier, monospace;
      color: #222;
      margin: 2px 0 4px;
    }

    .tembusan-box {
      margin-top: 16px;
      font-size: 9pt;
      line-height: 1.35;
      page-break-inside: avoid;
    }
    .tembusan-box ol {
      margin: 2px 0 0;
      padding-left: 20px;
    }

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
      .halaman-lampiran { page-break-before: always; }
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
  {{-- Kop Surat Resmi --}}
  <div class="kop">
    <img class="kop-logo" src="{{ $logo }}" alt="Logo">
    <div class="kop-teks">
      @foreach ($kopNama as $i => $baris)
        <div class="kop-nama{{ $i === 0 ? ' kop-nama-1' : '' }}">{{ $baris }}</div>
      @endforeach
      @foreach ($kopAlamat as $baris)
        <div class="kop-alamat">{{ $baris }}</div>
      @endforeach
    </div>
  </div>

  {{-- Header Nomor & Tanggal --}}
  <div class="header-surat">
    <div class="header-surat-kiri">
      <table>
        <tr>
          <td style="width: 75px; vertical-align: top;">Nomor</td>
          <td style="width: 12px; vertical-align: top;">:</td>
          <td style="vertical-align: top;"><strong>{{ $nomorSurat }}</strong></td>
        </tr>
        <tr>
          <td style="vertical-align: top;">Lampiran</td>
          <td style="vertical-align: top;">:</td>
          <td style="vertical-align: top;">{{ $perluLampiran ? '1 (Satu) Berkas' : '-' }}</td>
        </tr>
        <tr>
          <td style="vertical-align: top;">Hal</td>
          <td style="vertical-align: top;">:</td>
          <td style="vertical-align: top;"><strong>Permohonan Izin Observasi / Penelitian</strong></td>
        </tr>
      </table>
    </div>
    <div class="header-surat-kanan">
      Cirebon, {{ $tglResmi }}
    </div>
  </div>

  {{-- Tujuan Surat & Salam Pembuka (Indentasi Proporsional di Bawah Baris Hal) --}}
  <div style="margin-left: 38px; margin-top: 14px; margin-bottom: 14px; line-height: 1.45;">
    Kepada Yth.<br>
    <strong>{{ $tujuanSurat }}</strong><br>
    @if (!empty($lokasiKegiatan))
      {{ $lokasiKegiatan }}<br>
    @endif
    di<br>
    &nbsp;&nbsp;&nbsp;&nbsp;{{ $alamatKegiatan }}
  </div>

  {{-- Isi Surat Sejajar dengan Tujuan (Kepada Yth.), Tidak Sejajar dengan No/Hal --}}
  <div style="margin-left: 38px;">
    <p style="margin-top: 12px; margin-bottom: 8px;"><i>Assalamu'alaikum Warahmatullahi Wabarakatuh</i></p>

    <p class="isi">
      Dekan Fakultas Ilmu Tarbiyah dan Keguruan Universitas Islam Negeri Siber Syekh Nurjati Cirebon, dengan ini memohon perkenan Bapak/Ibu untuk menerima mahasiswa/i Program Studi <strong>{{ $prodiResmi }}</strong> melaksanakan kegiatan observasi/penelitian dalam rangka penyelesaian tugas Mata Kuliah <strong>{{ $mataKuliah }}</strong>{{ !empty($lokasiKegiatan) ? ' di ' . $lokasiKegiatan : '' }}.
    </p>

    <p style="margin: 8px 0 4px;">
      Adapun nama mahasiswa/i yang dimaksud {{ $perluLampiran ? 'sebagaimana terlampir pada lembar berikutnya.' : 'adalah sebagai berikut:' }}
    </p>

    @if (!$perluLampiran)
      <table class="tabel-mhs">
        <thead>
          <tr>
            <th style="width: 45px; text-align: center;">No</th>
            <th>Nama Mahasiswa</th>
            <th style="width: 200px; text-align: center;">NIM</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($daftarMhs as $idx => $m)
            <tr>
              <td style="text-align: center;">{{ $idx + 1 }}</td>
              <td><strong>{{ $m['nama'] ?? '-' }}</strong></td>
              <td style="text-align: center;">{{ $m['nim'] ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif

    <p class="isi">
      Demikian surat permohonan ini kami sampaikan, atas perhatian, bantuan, dan kerja sama Bapak/Ibu kami ucapkan terima kasih.
    </p>

    <p style="margin: 10px 0 16px;"><i>Wassalamu'alaikum Warahmatullahi Wabarakatuh</i></p>
  </div>

  {{-- Tanda Tangan & QR Code --}}
  <div class="ttd-wrap">
    <div class="ttd">
      a.n. Dekan,<br>
      {{ $jabatanPejabat }},
      <div class="qr-box">{!! $qrSvg !!}</div>
      <div class="token-text">
        Token : {{ $tokenCode }}
      </div>
      <b><u>{{ $namaPejabat }}</u></b><br>
      NIP. {{ $nipPejabat }}
    </div>
  </div>
  @endif

  <div class="catatan-token-bawah" style="margin-top: 14px; padding-top: 6px; border-top: 0.5px solid #bbb; font-size: 7.5pt; font-style: italic; color: #444; font-family: 'Times New Roman', Times, serif; line-height: 1.35;">
    Surat ini diproses melalui Aplikasi Layanan Akademik dan Kemahasiswaan Mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan. Untuk penelusuran gunakan Token : <span style="font-family: 'Courier New', Courier, monospace; font-weight: bold; font-style: normal;">{{ $tokenCode ?? ($surat->token ?? '-') }}</span>
  </div>
</div>

@if ($perluLampiran)
<div class="sheet halaman-lampiran">
  <div class="kop">
    <img class="kop-logo" src="{{ $logo }}" alt="Logo">
    <div class="kop-teks">
      @foreach ($kopNama as $i => $baris)
        <div class="kop-nama{{ $i === 0 ? ' kop-nama-1' : '' }}">{{ $baris }}</div>
      @endforeach
      @foreach ($kopAlamat as $baris)
        <div class="kop-alamat">{{ $baris }}</div>
      @endforeach
    </div>
  </div>

  <div style="text-align: center; margin: 12px 0 16px;">
    <h4 style="margin: 0; font-size: 11pt; font-weight: bold; text-decoration: underline;">
      LAMPIRAN DAFTAR MAHASISWA OBSERVASI / PENELITIAN
    </h4>
    <p style="margin: 4px 0 0; font-size: 10pt;">
      Nomor Surat: {{ $nomorSurat }}
    </p>
  </div>

  <table class="tabel-mhs">
    <thead>
      <tr>
        <th style="width: 45px; text-align: center;">No</th>
        <th>Nama Mahasiswa</th>
        <th style="width: 200px; text-align: center;">NIM</th>
      </tr>
    </thead>
    <tbody>
      @foreach ($daftarMhs as $idx => $m)
        <tr>
          <td style="text-align: center;">{{ $idx + 1 }}</td>
          <td><strong>{{ $m['nama'] ?? '-' }}</strong></td>
          <td style="text-align: center;">{{ $m['nim'] ?? '-' }}</td>
        </tr>
      @endforeach
    </tbody>
  </table>

  <div class="ttd-wrap">
    <div class="ttd">
      Cirebon, {{ $tglResmi }}<br>
      a.n. Dekan,<br>
      {{ $jabatanPejabat }},
      <div class="qr-box">{!! $qrSvg !!}</div>
      <div class="token-text">
        Token : {{ $tokenCode }}
      </div>
      <b><u>{{ $namaPejabat }}</u></b><br>
      NIP. {{ $nipPejabat }}
    </div>
  </div>
</div>
@endif

</body>
</html>

