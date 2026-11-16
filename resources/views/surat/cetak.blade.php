@php
  $fontSerif = ($layout === 'KETERANGAN_LULUS');
  $judulHalaman = 'Surat ' . $surat->nomor_surat;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>{{ $judulHalaman }}</title>
  <style>
    @page { size: A4; margin: 14mm 20mm 14mm 20mm; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      background: #e8ece9;
      color: #000;
      font-family: {{ $fontSerif ? "'Times New Roman', Times, serif" : "Arial, Helvetica, sans-serif" }};
      font-size: {{ $fontSerif ? '12pt' : '11pt' }};
      line-height: 1.45;
    }
    .no-print {
      text-align: center;
      padding: 14px;
      background: #fff;
      border-bottom: 1px solid #ccc;
      font-family: Arial, sans-serif;
    }
    .no-print button {
      height: 40px;
      padding: 0 22px;
      border-radius: 10px;
      border: none;
      background: #1d4f3d;
      color: #fff;
      font-weight: 600;
      cursor: pointer;
      font-size: 14px;
    }
    .sheet {
      width: 210mm;
      min-height: 297mm;
      margin: 18px auto;
      padding: 14mm 20mm;
      background: #fff;
      box-shadow: 0 2px 14px rgba(0,0,0,.15);
    }
    .halaman-lampiran { page-break-before: always; }
    .kop {
      display: flex;
      align-items: center;
      gap: 14px;
      border-bottom: 3px double #000;
      padding-bottom: 8px;
      margin-bottom: 20px;
    }
    .kop-logo { width: 88px; height: auto; flex-shrink: 0; }
    .kop-teks { flex: 1; text-align: center; }
    .kop-nama { font-weight: bold; font-size: 11.5pt; line-height: 1.25; }
    .kop-nama-1 { font-size: 13pt; }
    .kop-alamat { font-size: 8pt; line-height: 1.3; }
    .kop-nama + .kop-alamat { margin-top: 3px; }
    .judul { text-align: center; font-weight: bold; text-decoration: underline; margin: 0; font-size: 12pt; }
    .nomor { text-align: center; margin: 2px 0 16px; }
    p { margin: 0 0 10px; }
    p.isi { text-align: justify; }
    table.biodata { border-collapse: collapse; margin: 4px 0 10px 40px; width: calc(100% - 40px); }
    table.biodata td { padding: 1px 0; vertical-align: top; }
    td.b-label { width: 175px; }
    td.b-titik { width: 18px; }
    table.tabel-mhs { border-collapse: collapse; margin: 10px 0 14px 28px; width: calc(100% - 56px); }
    table.tabel-mhs th, table.tabel-mhs td { border: 1px solid #000; padding: 3px 8px; }
    .ttd-wrap { display: flex; justify-content: flex-end; margin-top: 18px; page-break-inside: avoid; }
    .ttd { width: 270px; }
    .ttd .qr-box { display: block; margin: 8px 0; }
    .ttd .qr-box svg { width: 74px; height: 74px; display: block; }
    .ttd .ruang { height: 40px; }
    .kecil { font-size: 8pt; }
    .sk-judul { text-align: center; font-weight: bold; margin: 0; }
    table.sk { border-collapse: collapse; width: 100%; margin-top: 6px; }
    table.sk td { vertical-align: top; padding: 2px 0; }
    table.sk td.k1 { width: 95px; font-weight: bold; }
    table.sk td.k2 { width: 16px; }
    ol.sk-list { margin: 0; padding-left: 22px; }
    ol.sk-list.huruf { list-style-type: lower-alpha; }
    .sheet-sk { font-size: 9.5pt; line-height: 1.3; }
    .sheet-sk p { margin-bottom: 6px; }
    .sheet-sk .ttd .qr-box svg { width: 60px; height: 60px; margin: 4px 0; }
    .sheet-sk .ttd-wrap { margin-top: 8px; }
    .sheet-sk .kecil { font-size: 7.5pt; }
    .sheet-sk table.sk td { padding: 1px 0; }
    /* Quill HTML output support (dari Rich Text Editor) */
    .ql-align-justify { text-align: justify !important; }
    .ql-align-center  { text-align: center !important; }
    .ql-align-right   { text-align: right !important; }
    .ql-editor p, p { margin: 0 0 6px; }
    ol, ul { margin: 4px 0 4px 20px; padding: 0; }
    @media print {
      body { background: #fff; }
      .no-print { display: none; }
      .sheet { margin: 0; padding: 0; width: auto; min-height: 0; box-shadow: none; }
    }
  </style>
</head>
<body>
  <div class="no-print">
    <button onclick="window.print()">Cetak / Simpan sebagai PDF</button>
  </div>

  <div class="sheet{{ $layout === 'SK_PEMBIMBING' ? ' sheet-sk' : '' }}">
@if (!empty($renderedNaskahHtml))
    {!! $renderedNaskahHtml !!}
@elseif ($layout === 'BEASISWA')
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

    <p class="judul">SURAT REKOMENDASI BEASISWA</p>
    <p class="nomor">Nomor : {{ $surat->nomor_surat }}</p>

    <p>Yang bertanda tangan di bawah ini :</p>
    <table class="biodata">
      <tr><td class="b-label">Nama</td><td class="b-titik">:</td><td>{{ $pejabat['nama'] }}</td></tr>
      <tr><td class="b-label">NIP</td><td class="b-titik">:</td><td>{{ $pejabat['nip'] }}</td></tr>
      <tr><td class="b-label">Pangkat/Gol</td><td class="b-titik">:</td><td>{{ $pejabat['pangkat'] }}</td></tr>
      <tr><td class="b-label">Jabatan</td><td class="b-titik">:</td><td>{{ $pejabat['jabatan'] }}</td></tr>
      <tr><td class="b-label">Alamat Lembaga</td><td class="b-titik">:</td><td>{{ $pejabat['alamat'] ?? '-' }}</td></tr>
      <tr><td class="b-label">Email</td><td class="b-titik">:</td><td>{{ $pejabat['email'] ?? '-' }}</td></tr>
    </table>

    <p>memberi rekomendasi kepada mahasiswa berikut:</p>
    <table class="biodata">
      <tr><td class="b-label">Nama</td><td class="b-titik">:</td><td><b>{{ $namaBesar }}</b></td></tr>
      <tr><td class="b-label">NIM</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->nim }}</td></tr>
      @if ($ttl)
        <tr><td class="b-label">Tempat, Tanggal Lahir</td><td class="b-titik">:</td><td>{{ $ttl }}</td></tr>
      @endif
      <tr><td class="b-label">Semester/Jurusan</td><td class="b-titik">:</td><td>{{ (\App\Services\SuratService::formatSemesterRomawi($pengajuan->semester) ?: '-') . ' / ' . $prodi }}</td></tr>
      <tr><td class="b-label">Fakultas</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->fakultas }}</td></tr>
      @if ($pengajuan->mahasiswa->no_whatsapp)
        <tr><td class="b-label">Narahubung</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->no_whatsapp }}</td></tr>
      @endif
      @if ($pengajuan->mahasiswa->alamat)
        <tr><td class="b-label">Alamat</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->alamat }}</td></tr>
      @endif
    </table>

    <p class="isi">untuk mendapatkan beasiswa <b>{{ $pengajuan->nama_beasiswa }}</b> sebagai persyaratan pendaftaran beasiswa tersebut pada Semester {{ $pengajuan->semester_jenis }} Tahun {{ $tahunSurat }}.</p>
    <p class="isi">Demikian surat rekomendasi ini dibuat dengan sebenar-benarnya untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="ttd-wrap">
      <div class="ttd">
        Cirebon, {{ $tglSurat }}<br>
        {{ ($pengajuan->jenisSurat->penandatangan === 'DEKAN') ? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan,' : 'a.n. Dekan,<br>' . $pejabat['jabatan'] . ',' }}
        <div class="qr-box">{!! $qrSvg !!}</div>
        <div style="font-size:7.5pt; font-family:'Courier New',Courier,monospace; color:#222; margin:2px 0 4px;">
          Token : {{ $surat->token ?? $surat->qr_kode ?? '-' }}
        </div>
        <b>{{ $pejabat['nama'] }}</b><br>
        NIP. {{ $pejabat['nip'] }}
      </div>
    </div>

@elseif ($layout === 'KETERANGAN_LULUS')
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

    <p class="judul">SURAT KETERANGAN LULUS</p>
    <p class="nomor">Nomor : {{ $surat->nomor_surat }}</p>

    <p class="isi">Dekan Fakultas Ilmu Tarbiyah dan Keguruan Universitas Islam Negeri Siber Syekh Nurjati Cirebon, menerangkan bahwa :</p>
    <table class="biodata">
      <tr><td class="b-label">Nama</td><td class="b-titik">:</td><td><b>{{ $namaBesar }}</b></td></tr>
      <tr><td class="b-label">NIM</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->nim }}</td></tr>
      @if ($ttl)
        <tr><td class="b-label">Tempat, Tanggal Lahir</td><td class="b-titik">:</td><td>{{ $ttl }}</td></tr>
      @endif
      <tr><td class="b-label">Jurusan</td><td class="b-titik">:</td><td>{{ $prodi }}</td></tr>
      <tr><td class="b-label">Fakultas</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->fakultas }}</td></tr>
      @if ($pengajuan->mahasiswa->no_whatsapp)
        <tr><td class="b-label">Nomor Ponsel</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->no_whatsapp }}</td></tr>
      @endif
      @if ($pengajuan->mahasiswa->alamat)
        <tr><td class="b-label">Alamat</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->alamat }}</td></tr>
      @endif
    </table>

    <p class="isi" style="margin-top:14px;">
      Telah melaksanakan sidang <i>munaqosah</i> pada tanggal {{ $pengajuan->tanggal_munaqosah ? $pengajuan->tanggal_munaqosah->translatedFormat('j F Y') : '-' }} dengan judul skripsi:
    </p>
    <p style="text-align:center; font-weight:bold; margin:6px 20px 10px;">
      &ldquo; {{ $pengajuan->judul_kegiatan }} &rdquo;
    </p>
    <p class="isi">
      dan dinyatakan <b>LULUS</b> dalam sidang yudisium tanggal {{ $pengajuan->tanggal_yudisium ? $pengajuan->tanggal_yudisium->translatedFormat('j F Y') : '-' }}, kepada yang bersangkutan diberikan gelar {{ $gelar }}.
    </p>
    <p class="isi">Demikian surat keterangan ini diberikan untuk dipergunakan sebagaimana mestinya.</p>

    <div class="ttd-wrap">
      <div class="ttd">
        Cirebon, {{ $tglSurat }}<br>
        {{ ($pengajuan->jenisSurat->penandatangan === 'DEKAN') ? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan,' : 'a.n. Dekan,<br>' . $pejabat['jabatan'] . ',' }}
        <div class="qr-box">{!! $qrSvg !!}</div>
        <div style="font-size:7.5pt; font-family:'Courier New',Courier,monospace; color:#222; margin:2px 0 4px;">
          Token : {{ $surat->token ?? $surat->qr_kode ?? '-' }}
        </div>
        <b>{{ $pejabat['nama'] }}</b><br>
        NIP. {{ $pejabat['nip'] }}
      </div>
    </div>

@elseif ($layout === 'IZIN_OBSERVASI')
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

    <div style="display:flex; justify-content:space-between; gap:20px; margin-bottom:16px;">
      <div>Nomor : {{ $surat->nomor_surat }}<br>Hal &nbsp;&nbsp;: Permohonan Izin Observasi</div>
      <div>{{ $tglSurat }}</div>
    </div>

    <p>Yth. <b>{{ $pengajuan->tujuan_surat }}</b><br>
      @if ($pengajuan->lokasi_kegiatan)
        {{ $pengajuan->lokasi_kegiatan }}<br>
      @endif
      di<br>
      {{ $pengajuan->alamat_kegiatan ?: 'Tempat' }}
    </p>

    <p><i>Assalamu'alaikum Warahmatullahi Wabarakatuh</i></p>

    <p class="isi">
      Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon, dengan ini memohon perkenan Bapak/Ibu untuk menerima mahasiswa/i Jurusan <b>{{ $prodi }}</b> melakukan observasi Mata Kuliah <b>{{ $pengajuan->mata_kuliah }}</b>{{ $pengajuan->lokasi_kegiatan ? ' di ' . $pengajuan->lokasi_kegiatan : '' }}. Adapun nama mahasiswa/i yang dimaksud {{ $perluLampiran ? 'sebagaimana terlampir.' : 'antara lain:' }}
    </p>

    @if (!$perluLampiran)
      <table class="tabel-mhs">
        <thead>
          <tr>
            <th style="width:40px;">No</th>
            <th>Nama</th>
            <th style="width:170px;">NIM</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($daftarMhs as $i => $m)
            <tr>
              <td style="text-align:center;">{{ $i + 1 }}</td>
              <td>{{ $m['nama'] }}</td>
              <td style="text-align:center;">{{ $m['nim'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @endif

    <p class="isi">Demikian permohonan ini disampaikan, atas perhatian dan kerjasamanya diucapkan terima kasih.</p>
    <p><i>Wassalamu'alaikum Warahmatullahi Wabarakatuh</i></p>

    <div class="ttd-wrap">
      <div class="ttd">
        a.n. Dekan,<br>
        {{ $pejabat['jabatan'] }}
        <div class="qr-box">{!! $qrSvg !!}</div>
        <div style="font-size:7.5pt; font-family:'Courier New',Courier,monospace; color:#222; margin:2px 0 4px;">
          Token : {{ $surat->token ?? $surat->qr_kode ?? '-' }}
        </div>
        <b>{{ $pejabat['nama'] }}</b>
      </div>
    </div>

@elseif ($layout === 'SK_PEMBIMBING')
    <div style="text-align:center;">
      <img src="{{ $logo }}" alt="Logo" style="width:62px; height:auto;">
    </div>
    <p class="sk-judul" style="font-size:13pt;">KEPUTUSAN DEKAN</p>
    <p class="sk-judul">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</p>
    <p class="sk-judul">UNIVERSITAS ISLAM NEGERI (UIN) SIBER SYEKH NURJATI CIREBON</p>
    <p style="text-align:center; margin:2px 0;">Nomor: {{ $surat->nomor_surat }}</p>
    <p style="text-align:center; margin:2px 0;">tentang</p>
    <p class="sk-judul" style="text-decoration:underline; margin:2px 0;">PENETAPAN DOSEN PEMBIMBING SKRIPSI</p>
    <p class="sk-judul" style="margin:8px 0 2px;">DENGAN RAHMAT TUHAN YANG MAHA ESA</p>
    <p class="sk-judul" style="margin-bottom:8px;">DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON</p>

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
            <li>Peraturan Pemerintah Nomor 60 Tahun 1999, tentang Pendidikan Tinggi;</li>
            <li>Keputusan Menteri Agama RI Nomor 36 Tahun 2014, tentang Statuta IAIN Syekh Nurjati Cirebon;</li>
            <li>Peraturan Menteri Agama RI Nomor 25 Tahun 2022, tentang Organisasi dan Tata Kerja IAIN Syekh Nurjati Cirebon;</li>
            <li>Peraturan Akademik IAIN Syekh Nurjati Cirebon Tahun 2021.</li>
            <li>Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja UIN Siber Syekh Nurjati Cirebon.</li>
          </ol>
        </td>
      </tr>
    </table>

    <p class="sk-judul" style="margin:10px 0 4px;">MEMUTUSKAN</p>
    <table class="sk">
      <tr>
        <td class="k1">Menetapkan</td><td class="k2">:</td>
        <td><b>Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Penetapan Dosen Pembimbing Skripsi</b></td>
      </tr>
      <tr>
        <td class="k1">Pertama</td><td class="k2">:</td>
        <td>
          Menugaskan Saudara:
          <table style="border-collapse:collapse; margin:2px 0 6px;">
            <tr><td style="padding-right:10px;">1.</td><td style="padding-right:24px;">{{ $pengajuan->pembimbing_1 }}</td><td>Sebagai Dosen Pembimbing I</td></tr>
            <tr><td>2.</td><td style="padding-right:24px;">{{ $pengajuan->pembimbing_2 }}</td><td>Sebagai Dosen Pembimbing II</td></tr>
          </table>
          Dalam penulisan skripsi saudara : <b>{{ $namaBesar }}</b> NIM : <b>{{ $pengajuan->mahasiswa->nim }}</b> Jurusan : {{ $prodi }} dengan judul : <b><i>&ldquo;{{ $pengajuan->judul_kegiatan }}&rdquo;</i></b>
          <p style="margin-top:8px;">Bimbingan dilaksanakan mulai tanggal {{ $tglSurat }} sampai dengan mahasiswa tersebut menyelesaikan ujian munaqosah.{{ $pengajuan->keperluan === 'Perpanjang SK Lama' ? ' Penetapan ini merupakan perpanjangan masa bimbingan skripsi.' : '' }}</p>
        </td>
      </tr>
      <tr>
        <td class="k1">Kedua</td><td class="k2">:</td>
        <td>Keputusan ini berlaku sejak tanggal ditetapkan dan akan ditinjau serta diperbaiki kembali sebagaimana mestinya, apabila terdapat kekeliruan dalam penetapan ini.</td>
      </tr>
    </table>

    <div class="ttd-wrap">
      <div class="ttd">
        <table style="border-collapse:collapse;">
          <tr><td style="padding-right:8px;">Ditetapkan di</td><td>: Cirebon</td></tr>
          <tr><td>Pada Tanggal</td><td>: {{ $tglSurat }}</td></tr>
        </table>
        a.n. Dekan<br>Wakil Dekan I,
        <div class="qr-box">{!! $qrSvg !!}</div>
        <div style="font-size:7.5pt; font-family:'Courier New',Courier,monospace; color:#222; margin:2px 0 4px;">
          Token : {{ $surat->token ?? $surat->qr_kode ?? '-' }}
        </div>
        <b>{{ $pejabat['nama'] }}</b><br>
        NIP. {{ $pejabat['nip'] }}
      </div>
    </div>

    <div style="margin-top:10px;" class="kecil">
      <b>Tembusan :</b>
      <ol style="margin:2px 0 8px; padding-left:20px;">
        <li>Ketua Jurusan {{ $prodi }};</li>
        <li>Pengelola Akademik Fakultas Ilmu Tarbiyah dan Keguruan.</li>
      </ol>
    </div>

@else {{-- UMUM --}}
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

    <p class="judul">{{ mb_strtoupper($pengajuan->jenisSurat->nama ?? '', 'UTF-8') }}</p>
    <p class="nomor">Nomor : {{ $surat->nomor_surat }}</p>
    <p class="isi">Yang bertanda tangan di bawah ini menerangkan bahwa:</p>
    <table class="biodata">
      <tr><td class="b-label">Nama</td><td class="b-titik">:</td><td><b>{{ $namaBesar }}</b></td></tr>
      <tr><td class="b-label">NIM</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->nim }}</td></tr>
      @if ($ttl)
        <tr><td class="b-label">Tempat, Tanggal Lahir</td><td class="b-titik">:</td><td>{{ $ttl }}</td></tr>
      @endif
      <tr><td class="b-label">Program Studi</td><td class="b-titik">:</td><td>{{ $prodi }}</td></tr>
      <tr><td class="b-label">Fakultas</td><td class="b-titik">:</td><td>{{ $pengajuan->mahasiswa->fakultas }}</td></tr>
    </table>

    {!! \App\Services\SuratService::renderTemplateSurat($pengajuan->jenisSurat->template_isi ?: "Yang bersangkutan adalah benar mahasiswa...", array_merge($pengajuan->toArray(), [
        'nama' => $pengajuan->mahasiswa->nama,
        'nim' => $pengajuan->mahasiswa->nim,
        'program_studi' => $pengajuan->mahasiswa->program_studi,
        'fakultas' => $pengajuan->mahasiswa->fakultas,
        'jenis_surat' => $pengajuan->jenisSurat->nama,
        'jumlah_anggota' => count($daftarMhs),
        'alamat' => $pengajuan->mahasiswa->alamat,
    ])) !!}

    <div class="ttd-wrap">
      <div class="ttd">
        Cirebon, {{ $tglSurat }}<br>
        {{ ($pengajuan->jenisSurat->penandatangan === 'DEKAN' || str_contains(strtolower($pejabat['jabatan'] ?? ''), 'dekan')) ? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan,' : ($pejabat['jabatan'] . ',') }}
        <div class="qr-box">{!! $qrSvg !!}</div>
        <div style="font-size:7.5pt; font-family:'Courier New',Courier,monospace; color:#222; margin:2px 0 4px;">
          Token : {{ $surat->token ?? $surat->qr_kode ?? '-' }}
        </div>
        <b>{{ $pejabat['nama'] }}</b><br>
        NIP. {{ $pejabat['nip'] }}
      </div>
    </div>
@endif
  
  <div class="catatan-token-bawah" style="margin-top: 14px; padding-top: 6px; border-top: 0.5px solid #bbb; font-size: 7.5pt; font-style: italic; color: #444; font-family: 'Times New Roman', Times, serif; line-height: 1.35;">
    Surat ini diproses melalui Aplikasi Layanan Akademik dan Kemahasiswaan Mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan. Untuk penelusuran gunakan Token : <span style="font-family: 'Courier New', Courier, monospace; font-weight: bold; font-style: normal;">{{ $surat->token ?? $surat->qr_kode ?? '-' }}</span>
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

    <p class="judul">LAMPIRAN</p>
    <p class="nomor">Surat Nomor : {{ $surat->nomor_surat }}<br>Hal : Permohonan Izin Observasi &mdash; Daftar Mahasiswa ({{ count($daftarMhs) }} orang)</p>
    <table class="tabel-mhs">
      <thead>
        <tr>
          <th style="width:40px;">No</th>
          <th>Nama</th>
          <th style="width:170px;">NIM</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($daftarMhs as $i => $m)
          <tr>
            <td style="text-align:center;">{{ $i + 1 }}</td>
            <td>{{ $m['nama'] }}</td>
            <td style="text-align:center;">{{ $m['nim'] }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif
</body>
</html>
