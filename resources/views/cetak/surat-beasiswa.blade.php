@php
  $mhs = $pengajuan->mahasiswa ?? $mahasiswa ?? null;
  $suratModel = $surat ?? ($pengajuan->surat ?? null);
  $nomorSurat = $suratModel->nomor_surat ?? ($pengajuan->nomor_surat ?? 'B-...../Un.30/F.I.1/KM.01.3/' . date('m/Y'));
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

  $pejabatPenandatangan = $pejabat ?? \App\Services\SuratService::getPejabat($jenisSurat->penandatangan ?? 'DEKAN');
  $namaPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['nama'] ?? 'Dr. H. Saifuddin, M.Ag') : ($pejabatPenandatangan->nama ?? 'Dr. H. Saifuddin, M.Ag');
  $nipPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['nip'] ?? '197201072003121001') : ($pejabatPenandatangan->nip ?? '197201072003121001');
  $jabatanPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['jabatan'] ?? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan') : ($pejabatPenandatangan->jabatan ?? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan');
  $pangkatPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['pangkat'] ?? 'Pembina Tingkat I (IV/b)') : ($pejabatPenandatangan->pangkat ?? 'Pembina Tingkat I (IV/b)');
  $alamatPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['alamat'] ?? 'Jl. Perjuangan By Pass Sunyaragi Cirebon 45132') : ($pejabatPenandatangan->alamat ?? 'Jl. Perjuangan By Pass Sunyaragi Cirebon 45132');
  $emailPejabat = is_array($pejabatPenandatangan) ? ($pejabatPenandatangan['email'] ?? 'fitk@syekhnurjati.ac.id') : ($pejabatPenandatangan->email ?? 'fitk@syekhnurjati.ac.id');

  $prodiResmi = $prodi ?? \App\Services\SuratService::prodiResmi($mhs->program_studi ?? $mhs->prodi ?? '');
  $namaBesar = mb_strtoupper($mhs->nama ?? $mhs->nama_lengkap ?? '', 'UTF-8');
  $tglResmi = $tglSurat ?? ($suratModel && $suratModel->tanggal_surat ? $suratModel->tanggal_surat->translatedFormat('j F Y') : \Carbon\Carbon::now()->translatedFormat('j F Y'));
  $tahunResmi = $tahunSurat ?? ($suratModel && $suratModel->tanggal_surat ? $suratModel->tanggal_surat->format('Y') : date('Y'));

  $ttlVal = trim(
      ($mhs->tempat_lahir ?? '') .
      (!empty($mhs->tanggal_lahir) && $mhs->tanggal_lahir !== '-' ? ', ' . (function() use ($mhs) {
          try { return ($mhs->tanggal_lahir instanceof \Carbon\Carbon) ? $mhs->tanggal_lahir->translatedFormat('j F Y') : \Carbon\Carbon::parse($mhs->tanggal_lahir)->translatedFormat('j F Y'); } catch (\Throwable $e) { return (string)$mhs->tanggal_lahir; }
      })() : ''),
      ', '
  );
  $ttl = !empty($ttl) ? $ttl : $ttlVal;

  $semRomawi = \App\Services\SuratService::formatSemesterRomawi($pengajuan->semester ?? ($pengajuan->data_khusus['semester'] ?? ($mhs->semester ?? '-')));
  $semesterStr = $semRomawi . ' / ' . $prodiResmi;
  $semesterJenis = $pengajuan->semester_jenis ?? ($pengajuan->data_khusus['semester_jenis'] ?? 'Ganjil');
  $namaBeasiswa = $pengajuan->nama_beasiswa ?? ($pengajuan->keperluan ?? 'Beasiswa Berprestasi');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Surat Rekomendasi Beasiswa - {{ $nomorSurat }}</title>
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
    .kop-logo { width: 84px; height: auto; flex-shrink: 0; }
    .kop-teks { flex: 1; text-align: center; }
    .kop-nama { font-weight: bold; font-size: 11pt; line-height: 1.25; }
    .kop-nama-1 { font-size: 12.5pt; }
    .kop-alamat { font-size: 8pt; line-height: 1.25; }
    .kop-nama + .kop-alamat { margin-top: 3px; }

    .judul-box { text-align: center; margin: 14px 0 16px; }
    .judul-surat {
      font-size: 13pt;
      font-weight: bold;
      text-decoration: underline;
      margin: 0;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }
    .nomor-surat { font-size: 11pt; margin: 4px 0 0; }

    .isi {
      text-align: justify;
      line-height: 1.5;
      margin: 8px 0;
    }

    table.biodata {
      width: 100%;
      border-collapse: collapse;
      margin: 4px 0 10px 16px;
      font-size: 11pt;
    }
    table.biodata td { padding: 2px 0; vertical-align: top; }
    td.b-label { width: 160px; }
    td.b-titik { width: 14px; text-align: center; }

    .ttd-wrap {
      display: flex;
      justify-content: flex-end;
      margin-top: 24px;
      page-break-inside: avoid;
    }
    .ttd {
      width: 270px;
      text-align: left;
      font-size: 11pt;
      line-height: 1.35;
    }
    .qr-box { margin: 6px 0 3px; display: inline-block; }
    .qr-box svg { width: 74px; height: 74px; display: block; }
    .token-text {
      font-size: 7.5pt;
      font-family: 'Courier New', Courier, monospace;
      color: #222;
      margin: 2px 0 4px;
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

  {{-- Judul & Nomor --}}
  <div class="judul-box">
    <p class="judul-surat">SURAT REKOMENDASI BEASISWA</p>
    <p class="nomor-surat">Nomor : {{ $nomorSurat }}</p>
  </div>

  <p>Yang bertanda tangan di bawah ini :</p>
  <table class="biodata">
    <tr>
      <td class="b-label">Nama</td>
      <td class="b-titik">:</td>
      <td><strong>{{ $namaPejabat }}</strong></td>
    </tr>
    <tr>
      <td class="b-label">NIP</td>
      <td class="b-titik">:</td>
      <td>{{ $nipPejabat }}</td>
    </tr>
    <tr>
      <td class="b-label">Pangkat/Gol</td>
      <td class="b-titik">:</td>
      <td>{{ $pangkatPejabat }}</td>
    </tr>
    <tr>
      <td class="b-label">Jabatan</td>
      <td class="b-titik">:</td>
      <td>{{ $jabatanPejabat }}</td>
    </tr>
    <tr>
      <td class="b-label">Alamat Lembaga</td>
      <td class="b-titik">:</td>
      <td>{{ $alamatPejabat }}</td>
    </tr>
    <tr>
      <td class="b-label">Email</td>
      <td class="b-titik">:</td>
      <td>{{ $emailPejabat }}</td>
    </tr>
  </table>

  <p style="margin-top: 14px;">memberi rekomendasi kepada mahasiswa berikut:</p>
  <table class="biodata">
    <tr>
      <td class="b-label">Nama</td>
      <td class="b-titik">:</td>
      <td><strong>{{ $namaBesar }}</strong></td>
    </tr>
    <tr>
      <td class="b-label">NIM</td>
      <td class="b-titik">:</td>
      <td><strong>{{ $mhs->nim ?? '-' }}</strong></td>
    </tr>
    @if ($ttl)
      <tr>
        <td class="b-label">Tempat, Tanggal Lahir</td>
        <td class="b-titik">:</td>
        <td>{{ $ttl }}</td>
      </tr>
    @endif
    <tr>
      <td class="b-label">Semester / Jurusan</td>
      <td class="b-titik">:</td>
      <td>{{ $semesterStr }}</td>
    </tr>
    <tr>
      <td class="b-label">Fakultas</td>
      <td class="b-titik">:</td>
      <td>{{ $mhs->fakultas ?? 'Fakultas Ilmu Tarbiyah dan Keguruan' }}</td>
    </tr>
    @if (!empty($mhs->no_whatsapp))
      <tr>
        <td class="b-label">Narahubung (WA)</td>
        <td class="b-titik">:</td>
        <td>{{ $mhs->no_whatsapp }}</td>
      </tr>
    @endif
    @if (!empty($mhs->alamat))
      <tr>
        <td class="b-label">Alamat</td>
        <td class="b-titik">:</td>
        <td>{{ $mhs->alamat }}</td>
      </tr>
    @endif
  </table>

  <p class="isi">
    untuk mendapatkan beasiswa <b>{{ $namaBeasiswa }}</b> sebagai persyaratan pendaftaran beasiswa tersebut pada Semester {{ $semesterJenis }} Tahun {{ $tahunResmi }}.
  </p>

  <p class="isi">
    Demikian surat rekomendasi ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
  </p>

  {{-- Tanda Tangan & QR Code --}}
  <div class="ttd-wrap">
    <div class="ttd">
      Cirebon, {{ $tglResmi }}<br>
      @if (($jenisSurat->penandatangan ?? 'DEKAN') === 'DEKAN')
        Dekan Fakultas Ilmu Tarbiyah dan Keguruan,
      @else
        a.n. Dekan,<br>{{ $jabatanPejabat }},
      @endif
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

</body>
</html>

