<?php

namespace App\Services;

use App\Models\JenisSurat;
use App\Models\Pejabat;
use App\Models\Pengajuan;
use App\Models\Pengaturan;
use App\Models\Surat;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class SuratService
{
    /**
     * Nama resmi prodi tanpa akhiran singkatan kurung, misal:
     * "Pendidikan Agama Islam (PAI)" -> "Pendidikan Agama Islam"
     */
    public static function prodiResmi(?string $nama): string
    {
        return trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $nama ?? ''));
    }

    /**
     * Format dan rapikan nama Dosen Pembimbing Akademik (PA) beserta gelarnya.
     */
    public static function formatDosenPa(?string $nama, ?string $nip = null): string
    {
        return \App\Services\DosenService::formatNamaGelar($nama, $nip);
    }

    /**
     * Format dan rapikan nama Ketua Jurusan / Ketua Program Studi beserta gelarnya.
     */
    public static function formatKaprodi(?string $nama, ?string $nip = null): string
    {
        return \App\Services\DosenService::formatNamaGelar($nama, $nip);
    }

    /**
     * Cek kelengkapan biodata mahasiswa untuk layout yang butuh biodata lengkap
     */
    public static function biodataBelumLengkap($mahasiswa): array
    {
        $wajib = [
            'alamat' => 'Alamat',
            'no_whatsapp' => 'No. HP/WhatsApp'
        ];
        $kosong = [];
        foreach ($wajib as $kolom => $label) {
            $val = is_array($mahasiswa) ? ($mahasiswa[$kolom] ?? null) : $mahasiswa->$kolom;
            if (empty($val)) {
                $kosong[] = $label;
            }
        }
        return $kosong;
    }

    /**
     * Generate nomor pengajuan unik & anti-duplikat: PGJ-{tahun}-{urutan 6 digit}
     * Menggunakan pencarian nomor urut tertinggi dan validasi eksistensi berbasis do-while loop.
     */
    public static function generateNomorPengajuan(): string
    {
        $tahun = date('Y');
        $prefix = "PGJ-{$tahun}-";

        // Cari nomor urut tertinggi dari nomor_pengajuan tahun berjalan
        $allNumbers = Pengajuan::where('nomor_pengajuan', 'like', "{$prefix}%")
            ->pluck('nomor_pengajuan');

        $maxNumber = 0;
        foreach ($allNumbers as $no) {
            if (preg_match('/PGJ-\d{4}-(\d+)/', $no, $matches)) {
                $num = (int)$matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        $nextNumber = $maxNumber + 1;

        // Loop do-while untuk menjamin nomor kandidat belum pernah dipakai di database
        do {
            $candidate = $prefix . str_pad((string)$nextNumber, 6, '0', STR_PAD_LEFT);
            $exists = Pengajuan::where('nomor_pengajuan', $candidate)->exists();
            if (!$exists) {
                return $candidate;
            }
            $nextNumber++;
        } while (true);
    }

    /**
     * Generate kode verifikasi unik 16 karakter hex
     */
    public static function generateKodeVerifikasi(): string
    {
        return bin2hex(random_bytes(8));
    }

    /**
     * Konversi angka bulan ke format romawi
     */
    public static function angkaKeRomawi(int $angka): string
    {
        $romawi = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V',
            6 => 'VI', 7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X',
            11 => 'XI', 12 => 'XII', 13 => 'XIII', 14 => 'XIV',
            15 => 'XV', 16 => 'XVI', 17 => 'XVII', 18 => 'XVIII', 19 => 'XIX', 20 => 'XX'
        ];
        return $romawi[$angka] ?? (string)$angka;
    }

    /**
     * Konversi angka semester (misal 5, "5", "Semester 5") menjadi Angka Romawi (misal V, "Semester V")
     */
    public static function formatSemesterRomawi($val): string
    {
        if ($val === null || $val === '') return '-';
        $str = trim((string)$val);
        if (preg_match('/^(I|II|III|IV|V|VI|VII|VIII|IX|X|XI|XII|XIII|XIV|XV|XVI)$/i', $str)) {
            return strtoupper($str);
        }
        if (preg_match('/\b([1-9]|1[0-9]|20)\b/', $str, $matches)) {
            $num = (int)$matches[1];
            $rom = self::angkaKeRomawi($num);
            return preg_replace('/\b' . $matches[1] . '\b/', $rom, $str);
        }
        return $str;
    }

    /**
     * Generate format nomor surat otomatis berdasarkan pengaturan atau format jenis surat
     * Placeholder: {nomor}, {bulan}, {bulan_romawi}, {tahun}
     * Filter jenis_surat: jika $jenisSuratId diberikan, nomor urut dihitung mandiri per jenis surat
     */
    public static function generateNomorSuratOtomatis(?string $formatKhusus = null, ?Carbon $tanggalSurat = null, ?int $jenisSuratId = null): string
    {
        $date = $tanggalSurat ?: Carbon::now();
        $tahun = (int) $date->year;
        $bulanNum = (int) $date->month;

        $format = $formatKhusus ?: (Pengaturan::get('format_nomor_surat') ?: config('surat.format_nomor_default'));

        $query = Surat::whereYear('tanggal_surat', $tahun);
        if ($jenisSuratId) {
            $query->whereHas('pengajuan', function ($q) use ($jenisSuratId) {
                $q->where('jenis_surat_id', $jenisSuratId);
            });
        }
        $urutan = $query->count() + 1;

        do {
            $map = [
                '{nomor}' => (string) $urutan,
                '{bulan}' => str_pad((string)$bulanNum, 2, '0', STR_PAD_LEFT),
                '{bulan_romawi}' => self::angkaKeRomawi($bulanNum),
                '{tahun}' => (string) $tahun,
            ];

            $candidate = strtr($format, $map);
            if (!Surat::where('nomor_surat', $candidate)->exists()) {
                return $candidate;
            }
            $urutan++;
        } while (true);
    }

    /**
     * Ambil data kop surat universitas / fakultas
     */
    public static function getKop(?JenisSurat $jenisSurat = null): array
    {
        if ($jenisSurat && (!empty($jenisSurat->kop_nama) || !empty($jenisSurat->kop_alamat))) {
            return [
                'nama'   => $jenisSurat->kop_nama ?: (Pengaturan::get('kop_nama_kampus') ?: config('surat.kop_default.nama')),
                'alamat' => $jenisSurat->kop_alamat ?: (Pengaturan::get('kop_alamat_kampus') ?: config('surat.kop_default.alamat')),
            ];
        }

        return [
            'nama'   => Pengaturan::get('kop_nama_kampus') ?: config('surat.kop_default.nama'),
            'alamat' => Pengaturan::get('kop_alamat_kampus') ?: config('surat.kop_default.alamat'),
        ];
    }

    /**
     * Ambil data pejabat penandatangan berdasarkan kode
     */
    public static function getPejabat(?string $kode = 'DEKAN'): array
    {
        $kode = strtoupper($kode ?: 'DEKAN');
        $pejabat = Pejabat::where('kode', $kode)->where('aktif', true)->first();

        if ($pejabat) {
            return [
                'nama'    => $pejabat->nama,
                'nip'     => $pejabat->nip,
                'jabatan' => $pejabat->jabatan,
                'pangkat' => $pejabat->pangkat,
                'alamat'  => $pejabat->alamat ?? (Pengaturan::get('kop_alamat_kampus') ?: 'Jl. Perjuangan By Pass Sunyaragi Cirebon 45132'),
                'email'   => $pejabat->email ?? (Pengaturan::get('email_kampus') ?: 'fitk@syekhnurjati.ac.id'),
            ];
        }

        // Fallback default resmi Dekan
        return [
            'nama'    => 'Dr. H. Saifuddin, M.Ag',
            'nip'     => '197201072003121001',
            'jabatan' => 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan',
            'pangkat' => 'Pembina Tingkat I (IV/b)',
            'alamat'  => Pengaturan::get('kop_alamat_kampus') ?: 'Jl. Perjuangan By Pass Sunyaragi Cirebon 45132',
            'email'   => Pengaturan::get('email_kampus') ?: 'fitk@syekhnurjati.ac.id',
        ];
    }

    /**
     * Logo institusi URL
     */
    public static function logoUrl(): string
    {
        $customLogo = Pengaturan::get('logo_surat');
        if ($customLogo && file_exists(public_path('uploads/' . $customLogo))) {
            return asset('uploads/' . $customLogo);
        }

        $files = ['logo-uin.png', 'logo.png', 'logo-kemenag.png'];
        foreach ($files as $f) {
            if (file_exists(public_path('uploads/' . $f))) {
                return asset('uploads/' . $f);
            }
            if (file_exists(public_path('img/' . $f))) {
                return asset('img/' . $f);
            }
        }

        return asset('img/logo-uin.png');
    }

    /**
     * Render template isi surat untuk layout UMUM
     */
    public static function renderTemplateSurat(string $template, array $data): string
    {
        $map = [
            '{nama}' => $data['nama'] ?? '',
            '{nim}' => $data['nim'] ?? '',
            '{program_studi}' => self::prodiResmi($data['program_studi'] ?? ''),
            '{fakultas}' => $data['fakultas'] ?? '',
            '{tujuan_surat}' => $data['tujuan_surat'] ?? '',
            '{keperluan}' => strtolower($data['keperluan'] ?? ''),
            '{jenis_surat}' => strtolower($data['jenis_surat'] ?? ''),
            '{jumlah_anggota}' => $data['jumlah_anggota'] ?? '',
            '{alamat}' => $data['alamat'] ?? '',
        ];

        $fields = config('surat.field_tambahan', []);
        foreach ($fields as $key => $def) {
            $val = $data[$key] ?? '';
            if (($def['type'] ?? '') === 'date' && !empty($val) && $val !== '-') {
                if ($val instanceof Carbon) {
                    $map['{' . $key . '}'] = $val->translatedFormat('j F Y');
                } else {
                    try {
                        $map['{' . $key . '}'] = Carbon::parse($val)->translatedFormat('j F Y');
                    } catch (\Throwable $e) {
                        $map['{' . $key . '}'] = (string) $val;
                    }
                }
            } else {
                $map['{' . $key . '}'] = (string) $val;
            }
        }

        $isi = strtr($template, $map);
        $paragraf = preg_split('/\r?\n\r?\n/', trim($isi));

        return implode('', array_map(function ($p) {
            return '<p class="isi">' . nl2br(htmlspecialchars(trim($p), ENT_QUOTES, 'UTF-8')) . '</p>';
        }, array_filter($paragraf)));
    }

    /**
     * Dapatkan naskah template default utuh jika content_template di database kosong.
     * Menjamin kotak editor TIDAK BOLEH KOSONG saat dibuka admin.
     * Template PERSIS SAMA dengan cetak blade view masing-masing jenis surat.
     */
    public static function getDefaultContentTemplateFor(JenisSurat $jenis): string
    {
        $logoUrl = self::logoUrl();
        $layout  = $jenis->layout_surat ?? '';
        $nama    = $jenis->nama ?? '';
        $namaUC  = strtoupper(e($nama));

        // =====================================================================
        // 1. SURAT IZIN OBSERVASI / PPL  (layout: IZIN_OBSERVASI)
        // =====================================================================
        if ($layout === 'IZIN_OBSERVASI' || str_contains(strtoupper($nama), 'OBSERVASI') || str_contains(strtoupper($nama), 'PPL')) {
            return '<!-- Template: Surat Izin Observasi/PPL -->
<div style="display:flex; align-items:center; gap:14px; border-bottom:3px double #000; padding-bottom:6px; margin-bottom:14px;">
  <img src="' . $logoUrl . '" alt="Logo" style="width:82px; height:auto; flex-shrink:0;">
  <div style="flex:1; text-align:center; line-height:1.3;">
    <div style="font-weight:bold; font-size:11pt;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
    <div style="font-weight:bold; font-size:11pt;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
    <div style="font-weight:bold; font-size:12.5pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
    <div style="font-size:8pt; margin-top:3px;">Jl. Perjuangan By Pass Sunyaragi Cirebon 45131 Telp. (0231) 481264<br>Website: www.fitk.syekhnurjati.ac.id &bull; Email: fitk@syekhnurjati.ac.id</div>
  </div>
</div>

<table style="width:100%; border-collapse:collapse; margin-bottom:16px; font-size:11pt; line-height:1.4;">
  <tr>
    <td style="width:50%;">
      <table>
        <tr>
          <td style="width:75px; vertical-align:top;">Nomor</td>
          <td style="width:12px; vertical-align:top;">:</td>
          <td style="vertical-align:top;"><strong>{nomor_surat}</strong></td>
        </tr>
        <tr>
          <td style="vertical-align:top;">Lampiran</td>
          <td style="vertical-align:top;">:</td>
          <td style="vertical-align:top;">-</td>
        </tr>
        <tr>
          <td style="vertical-align:top;">Hal</td>
          <td style="vertical-align:top;">:</td>
          <td style="vertical-align:top;"><strong>Permohonan Izin Observasi / Penelitian</strong></td>
        </tr>
      </table>
    </td>
    <td style="text-align:right; vertical-align:top;">Cirebon, {tanggal_surat}</td>
  </tr>
</table>

<div style="margin-left:38px; margin-top:14px; margin-bottom:14px; line-height:1.45;">
  Kepada Yth.<br>
  <strong>{tujuan_surat}</strong><br>
  {lokasi_kegiatan}<br>
  di<br>
  &nbsp;&nbsp;&nbsp;&nbsp;{alamat_kegiatan}
</div>

<div style="margin-left:38px;">
  <p style="margin-top:12px; margin-bottom:8px;"><em>Assalamu\'alaikum Warahmatullahi Wabarakatuh</em></p>

  <p style="text-align:justify; text-indent:36px; margin:8px 0; line-height:1.45;">
    Dekan Fakultas Ilmu Tarbiyah dan Keguruan Universitas Islam Negeri Siber Syekh Nurjati Cirebon, dengan ini memohon perkenan Bapak/Ibu untuk menerima mahasiswa/i Program Studi <strong>{program_studi}</strong> melaksanakan kegiatan observasi/penelitian dalam rangka penyelesaian tugas Mata Kuliah <strong>{mata_kuliah}</strong> di {lokasi_kegiatan}.
  </p>

  <p style="margin:8px 0 4px;">Adapun nama mahasiswa/i yang dimaksud adalah sebagai berikut:</p>

  <table style="width:100%; border-collapse:collapse; margin:12px 0 14px; font-size:10.5pt;">
    <thead>
      <tr>
        <th style="border:1px solid #333; padding:5px 8px; background:#f4f4f4; text-align:center; width:45px;">No</th>
        <th style="border:1px solid #333; padding:5px 8px; background:#f4f4f4;">Nama Mahasiswa</th>
        <th style="border:1px solid #333; padding:5px 8px; background:#f4f4f4; text-align:center; width:200px;">NIM</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td style="border:1px solid #333; padding:5px 8px; text-align:center;">1</td>
        <td style="border:1px solid #333; padding:5px 8px;"><strong>{nama}</strong></td>
        <td style="border:1px solid #333; padding:5px 8px; text-align:center;">{nim}</td>
      </tr>
    </tbody>
  </table>

  <p style="text-align:justify; text-indent:36px; margin:8px 0; line-height:1.45;">
    Demikian surat permohonan ini kami sampaikan, atas perhatian, bantuan, dan kerja sama Bapak/Ibu kami ucapkan terima kasih.
  </p>

  <p style="margin:10px 0 16px;"><em>Wassalamu\'alaikum Warahmatullahi Wabarakatuh</em></p>
</div>

<div style="display:flex; justify-content:flex-end; margin-top:18px; page-break-inside:avoid;">
  <div style="width:270px; font-size:11pt; line-height:1.35;">
    a.n. Dekan,<br>
    {jabatan_pejabat},<br>
    <div style="margin:6px 0 3px;">{qr_code}</div>
    <div style="font-size:7.5pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 4px;">Token : {token}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>';
        }

        // =====================================================================
        // 2. SURAT REKOMENDASI BEASISWA  (layout: BEASISWA)
        // =====================================================================
        if ($layout === 'BEASISWA' || str_contains(strtoupper($nama), 'BEASISWA')) {
            return '<!-- Template: Surat Rekomendasi Beasiswa -->
<div style="display:flex; align-items:center; gap:14px; border-bottom:3px double #000; padding-bottom:6px; margin-bottom:14px;">
  <img src="' . $logoUrl . '" alt="Logo" style="width:84px; height:auto; flex-shrink:0;">
  <div style="flex:1; text-align:center; line-height:1.3;">
    <div style="font-weight:bold; font-size:11pt;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
    <div style="font-weight:bold; font-size:11pt;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
    <div style="font-weight:bold; font-size:12.5pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
    <div style="font-size:8pt; margin-top:3px;">Jl. Perjuangan By Pass Sunyaragi Cirebon 45131 Telp. (0231) 481264<br>Website: www.fitk.syekhnurjati.ac.id &bull; Email: fitk@syekhnurjati.ac.id</div>
  </div>
</div>

<div style="text-align:center; margin:14px 0 16px;">
  <p style="font-size:13pt; font-weight:bold; text-decoration:underline; margin:0; text-transform:uppercase; letter-spacing:0.5px;">SURAT REKOMENDASI BEASISWA</p>
  <p style="font-size:11pt; margin:4px 0 0;">Nomor : {nomor_surat}</p>
</div>

<p style="margin-bottom:6px;">Yang bertanda tangan di bawah ini :</p>
<table style="width:100%; border-collapse:collapse; margin:4px 0 10px 16px; font-size:11pt;">
  <tr><td style="width:160px; padding:2px 0; vertical-align:top;">Nama</td><td style="width:14px; text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;"><strong>{nama_pejabat}</strong></td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">NIP</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">{nip_pejabat}</td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">Pangkat/Gol</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">Pembina Tingkat I (IV/b)</td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">Jabatan</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">{jabatan_pejabat}</td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">Alamat Lembaga</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">Jl. Perjuangan By Pass Sunyaragi Cirebon 45132</td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">Email</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">fitk@syekhnurjati.ac.id</td></tr>
</table>

<p style="margin-top:14px; margin-bottom:6px;">memberi rekomendasi kepada mahasiswa berikut:</p>
<table style="width:100%; border-collapse:collapse; margin:4px 0 10px 16px; font-size:11pt;">
  <tr><td style="width:160px; padding:2px 0; vertical-align:top;">Nama</td><td style="width:14px; text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;"><strong>{nama}</strong></td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">NIM</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;"><strong>{nim}</strong></td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">Tempat, Tanggal Lahir</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">{ttl}</td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">Semester / Jurusan</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">{semester_romawi} / {program_studi}</td></tr>
  <tr><td style="padding:2px 0; vertical-align:top;">Fakultas</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">Fakultas Ilmu Tarbiyah dan Keguruan</td></tr>
</table>

<p style="text-align:justify; line-height:1.5; margin:8px 0;">
  untuk mendapatkan beasiswa <strong>{nama_beasiswa}</strong> sebagai persyaratan pendaftaran beasiswa tersebut pada Tahun Akademik {tahun_akademik}.
</p>

<p style="text-align:justify; line-height:1.5; margin:8px 0;">
  Demikian surat rekomendasi ini dibuat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
</p>

<div style="display:flex; justify-content:flex-end; margin-top:24px; page-break-inside:avoid;">
  <div style="width:270px; font-size:11pt; line-height:1.35;">
    Cirebon, {tanggal_surat}<br>
    Dekan Fakultas Ilmu Tarbiyah dan Keguruan,<br>
    <div style="margin:6px 0 3px;">{qr_code}</div>
    <div style="font-size:7.5pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 4px;">Token : {token}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>';
        }

        // =====================================================================
        // 3. SK CUTI KULIAH  (layout: SK_CUTI)
        // =====================================================================
        if ($layout === 'SK_CUTI' || str_contains(strtoupper($nama), 'CUTI')) {
            return '<!-- Template: SK Cuti Kuliah -->
<div style="text-align:center; margin-bottom:14px;">
  <img src="' . $logoUrl . '" alt="Logo UINSSC" style="width:68px; height:auto; margin-bottom:6px; display:block; margin-left:auto; margin-right:auto;">
  <h4 style="font-size:11.5pt; margin:0; font-weight:bold; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</h4>
  <p style="text-transform:uppercase; margin-top:4px; font-weight:bold;">NOMOR {nomor_surat} TAHUN {tahun}</p>
  <p style="margin-top:6px; font-weight:bold;">TENTANG<br>CUTI KULIAH MAHASISWA<br>FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UIN SIBER SYEKH NURJATI CIREBON</p>
</div>

<table style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td style="width:16%; vertical-align:top; font-weight:bold;">Menimbang</td>
    <td style="width:2%; vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">
      <div style="margin-bottom:4px;"><strong>a.</strong> surat Permohonan dari Saudara <strong>{nama}</strong> tanggal {tanggal_surat} tentang Permohonan Cuti Kuliah.;</div>
      <div><strong>b.</strong> bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Cuti Kuliah Mahasiswa atas nama <strong>{nama}</strong> terhitung mulai {tanggal_surat};</div>
    </td>
  </tr>
  <tr><td colspan="3" style="height:4px;"></td></tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">Mengingat</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">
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

<table style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td style="width:16%; vertical-align:top; font-weight:bold;">Menetapkan</td>
    <td style="width:2%; vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify; font-weight:bold;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG CUTI KULIAH MAHASISWA FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">KESATU</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">Memberi Rekomendasi kepada Saudara <strong>{nama}</strong> mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi {program_studi}, Semester {semester_romawi}, NIM. {nim} terhitung mulai {tanggal_surat} dinyatakan cuti kuliah di semester {semester_jenis} tahun akademik {tahun_akademik} pada Jurusan/Prodi tersebut.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">KEDUA</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">KETIGA</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">Surat Keputusan ini berlaku terhitung mulai {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.</td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:14px; page-break-inside:avoid;">
  <div style="width:260px; font-size:10.5pt; line-height:1.35;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN,</strong><br>
    <div style="margin:6px 0;">{qr_code}</div>
    <div style="font-size:7.5pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 4px;">Token : {token}</div>
    <strong><u>{nama_pejabat}</u></strong>
  </div>
</div>

<div style="margin-top:14px; font-size:9pt; line-height:1.35;">
  <strong>Tembusan:</strong>
  <ol style="margin:2px 0 0; padding-left:20px;">
    <li>Rektor UIN Siber Syekh Nurjati Cirebon;</li>
    <li>Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;</li>
    <li>Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;</li>
    <li>Wakil Dekan Bidang Akademik Fakultas Ilmu Tarbiyah dan Keguruan;</li>
    <li>Ketua Jurusan {program_studi} Fakultas Ilmu Tarbiyah dan Keguruan.</li>
    <li>Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;</li>
  </ol>
</div>';
        }

        // =====================================================================
        // 4. SK AKTIF KULIAH  (layout: SK_AKTIF)
        // =====================================================================
        if ($layout === 'SK_AKTIF' || str_contains(strtoupper($nama), 'AKTIF')) {
            return '<!-- Template: SK Aktif Kuliah -->
<div style="text-align:center; margin-bottom:14px;">
  <img src="' . $logoUrl . '" alt="Logo UINSSC" style="width:68px; height:auto; margin-bottom:6px; display:block; margin-left:auto; margin-right:auto;">
  <h4 style="font-size:11.5pt; margin:0; font-weight:bold; line-height:1.3;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</h4>
  <p style="text-transform:uppercase; margin-top:4px; font-weight:bold;">NOMOR {nomor_surat} TAHUN {tahun}</p>
  <p style="margin-top:6px; font-weight:bold;">TENTANG<br>AKTIF KULIAH MAHASISWA PROGRAM S1<br>FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>UIN SIBER SYEKH NURJATI CIREBON</p>
</div>

<table style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td style="width:16%; vertical-align:top; font-weight:bold;">Menimbang</td>
    <td style="width:2%; vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">
      <div style="margin-bottom:4px;"><strong>a.</strong> surat Permohonan dari Saudara <strong>{nama}</strong> tanggal {tanggal_surat} tentang Permohonan Aktif Kuliah setelah Izin Cuti Akademik.;</div>
      <div><strong>b.</strong> bahwa berdasarkan pertimbangan sebagaimana dimaksud dalam huruf a, dan untuk ketertiban dan kelancaran pelaksanaan perkuliahan, dipandang perlu menetapkan Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Aktif Kuliah Mahasiswa Program S1 setelah Izin Cuti Akademik atas nama <strong>{nama}</strong> terhitung mulai {tanggal_surat};</div>
    </td>
  </tr>
  <tr><td colspan="3" style="height:4px;"></td></tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">Mengingat</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">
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

<table style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td style="width:16%; vertical-align:top; font-weight:bold;">Menetapkan</td>
    <td style="width:2%; vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify; font-weight:bold;">KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON TENTANG AKTIF KULIAH MAHASISWA PROGRAM S1 FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">KESATU</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">Memberi Rekomendasi kepada Saudara <strong>{nama}</strong> mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan Program Studi Jurusan/Prodi {program_studi}, Semester {semester_romawi}, NIM. {nim} terhitung mulai {tanggal_surat} dinyatakan aktif kembali sebagai mahasiswa aktif di semester {semester_jenis} {tahun_akademik} pada Jurusan/Prodi tersebut.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">KEDUA</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">Mahasiswa yang bersangkutan diwajibkan menyelesaikan studi sesuai dengan program studinya dan diwajibkan menyelesaikan administrasi akademik sesuai dengan ketentuan pedoman akademik yang berlaku.</td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">KETIGA</td>
    <td style="vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">Surat Keputusan ini berlaku terhitung mulai bulan {tanggal_surat}, dengan ketentuan apabila terdapat kekeliruan akan diperbaiki di kemudian hari.</td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:14px; page-break-inside:avoid;">
  <div style="width:260px; font-size:10.5pt; line-height:1.35;">
    Ditetapkan di Cirebon<br>
    pada tanggal {tanggal_surat}<br><br>
    <strong>DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN,</strong><br>
    <div style="margin:6px 0;">{qr_code}</div>
    <div style="font-size:7.5pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 4px;">Token : {token}</div>
    <strong><u>{nama_pejabat}</u></strong>
  </div>
</div>

<div style="margin-top:14px; font-size:9pt; line-height:1.35;">
  <strong>Tembusan:</strong>
  <ol style="margin:2px 0 0; padding-left:20px;">
    <li>Rektor UIN Siber Syekh Nurjati Cirebon;</li>
    <li>Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;</li>
    <li>Wakil Rektor Bidang Akademik UIN Siber Syekh Nurjati Cirebon;</li>
    <li>Wakil Dekan Bidang Akademik Fakultas Ilmu Tarbiyah dan Keguruan;</li>
    <li>Ketua Jurusan {program_studi} Fakultas Ilmu Tarbiyah dan Keguruan.</li>
    <li>Kepala Pusat Teknologi, Informasi dan Komunikasi UIN Siber Syekh Nurjati Cirebon;</li>
  </ol>
</div>';
        }

        // =====================================================================
        // 5. SK PEMBIMBING SKRIPSI / MUNAQOSAH  (layout: SK_PEMBIMBING)
        // =====================================================================
        if ($layout === 'SK_PEMBIMBING' || str_contains(strtoupper($nama), 'PEMBIMBING') || str_contains(strtoupper($nama), 'MUNAQOSAH')) {
            return '<!-- Template: SK Pembimbing Skripsi/Munaqosah -->
<div style="text-align:center; margin-bottom:4px;">
  <img src="' . $logoUrl . '" alt="Logo" style="width:62px; height:auto;">
</div>
<p style="text-align:center; font-weight:bold; margin:1px 0; line-height:1.25; font-size:12.5pt;">KEPUTUSAN DEKAN</p>
<p style="text-align:center; font-weight:bold; margin:1px 0; line-height:1.25; font-size:10.5pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</p>
<p style="text-align:center; font-weight:bold; margin:1px 0; line-height:1.25; font-size:10.5pt;">UNIVERSITAS ISLAM NEGERI (UIN) SIBER SYEKH NURJATI CIREBON</p>
<p style="text-align:center; margin:2px 0; font-size:10pt;">Nomor: {nomor_surat}</p>
<p style="text-align:center; margin:2px 0; font-size:10pt;">tentang</p>
<p style="text-align:center; font-weight:bold; text-decoration:underline; margin:2px 0; font-size:11pt;">PENETAPAN DOSEN PEMBIMBING SKRIPSI</p>
<p style="text-align:center; font-weight:bold; margin:6px 0 2px; font-size:10pt;">DENGAN RAHMAT TUHAN YANG MAHA ESA</p>
<p style="text-align:center; font-weight:bold; margin-bottom:8px; font-size:10pt;">DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON</p>

<table style="width:100%; border-collapse:collapse; font-size:10pt; line-height:1.32;">
  <tr>
    <td style="width:14%; vertical-align:top; font-weight:bold;">Menimbang</td>
    <td style="width:2%; font-weight:bold; text-align:center; vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">
      <ol style="margin:0; padding-left:18px; list-style-type:lower-alpha;">
        <li style="margin-bottom:2px;">Bahwa untuk kelancaran penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan perlu ditetapkan Dosen Pembimbing Skripsi;</li>
        <li>Mereka yang namanya disebut dalam surat keputusan ini dipandang mampu dan memenuhi syarat untuk melakukan bimbingan penulisan skripsi mahasiswa Fakultas Ilmu Tarbiyah dan Keguruan;</li>
      </ol>
    </td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">Mengingat</td>
    <td style="font-weight:bold; text-align:center; vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">
      <ol style="margin:0; padding-left:18px;">
        <li style="margin-bottom:2px;">Undang-undang Nomor 20 Tahun 2003, tentang Sistem Pendidikan Nasional;</li>
        <li style="margin-bottom:2px;">Peraturan Pemerintah Nomor 4 Tahun 2014, tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;</li>
        <li style="margin-bottom:2px;">Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon;</li>
        <li style="margin-bottom:2px;">Peraturan Menteri Agama Nomor 31 Tahun 2024 tentang Organisasi dan Tata Kerja UIN Siber Syekh Nurjati Cirebon;</li>
        <li>Peraturan Menteri Agama Nomor 1 Tahun 2025 tentang Statuta UIN Siber Syekh Nurjati Cirebon.</li>
      </ol>
    </td>
  </tr>
</table>

<p style="text-align:center; font-weight:bold; margin:8px 0 4px;">MEMUTUSKAN</p>
<table style="width:100%; border-collapse:collapse; font-size:10pt; line-height:1.32;">
  <tr>
    <td style="width:14%; vertical-align:top; font-weight:bold;">Menetapkan</td>
    <td style="width:2%; font-weight:bold; text-align:center; vertical-align:top;">:</td>
    <td style="vertical-align:top;"><strong>Keputusan Dekan Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon tentang Penetapan Dosen Pembimbing Skripsi</strong></td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">Pertama</td>
    <td style="font-weight:bold; text-align:center; vertical-align:top;">:</td>
    <td style="vertical-align:top;">
      Menugaskan Saudara:
      <table style="border-collapse:collapse; margin:2px 0 4px; font-size:10pt;">
        <tr>
          <td style="padding-right:8px;">1.</td>
          <td style="padding-right:20px;"><strong>{pembimbing_1}</strong></td>
          <td>Sebagai Dosen Pembimbing I</td>
        </tr>
        <tr>
          <td>2.</td>
          <td style="padding-right:20px;"><strong>{pembimbing_2}</strong></td>
          <td>Sebagai Dosen Pembimbing II</td>
        </tr>
      </table>
      Dalam penulisan skripsi saudara : <strong>{nama}</strong> &nbsp; NIM : <strong>{nim}</strong> &nbsp; Jurusan : {program_studi} dengan judul : <strong><em>&ldquo;{judul_skripsi}&rdquo;</em></strong>
      <p style="margin-top:6px; margin-bottom:2px; text-align:justify;">
        Bimbingan dilaksanakan mulai tanggal {tanggal_surat} sampai dengan mahasiswa tersebut menyelesaikan ujian munaqosah.
      </p>
    </td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold;">Kedua</td>
    <td style="font-weight:bold; text-align:center; vertical-align:top;">:</td>
    <td style="vertical-align:top; text-align:justify;">
      Keputusan ini berlaku sejak tanggal ditetapkan dan akan ditinjau serta diperbaiki kembali sebagaimana mestinya, apabila terdapat kekeliruan dalam penetapan ini.
    </td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:14px; page-break-inside:avoid;">
  <div style="width:270px; font-size:10pt; line-height:1.3;">
    <table style="border-collapse:collapse; font-size:10pt;">
      <tr><td style="padding-right:6px;">Ditetapkan di</td><td>: Cirebon</td></tr>
      <tr><td>Pada Tanggal</td><td>: {tanggal_surat}</td></tr>
    </table>
    a.n. Dekan<br>
    Wakil Dekan I,<br>
    <div style="margin:4px 0 2px;">{qr_code}</div>
    <div style="font-size:7.5pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 3px;">Token : {token}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div style="margin-top:10px; font-size:8.5pt; line-height:1.3; page-break-inside:avoid;">
  <strong>Tembusan :</strong>
  <ol style="margin:2px 0; padding-left:18px;">
    <li>Ketua Jurusan / Prodi {program_studi};</li>
    <li>Pengelola Akademik Fakultas Ilmu Tarbiyah dan Keguruan.</li>
  </ol>
</div>';
        }

        // =====================================================================
        // 6. SURAT PENGANTAR MUTASI  (layout: SK_MUTASI / MUTASI)
        // =====================================================================
        if ($layout === 'SK_MUTASI' || str_contains(strtoupper($nama), 'MUTASI')) {
            return '<!-- Template: Surat Pengantar Mutasi -->
<div style="display:flex; align-items:center; gap:14px; border-bottom:3px double #000; padding-bottom:8px; margin-bottom:16px;">
  <img src="' . $logoUrl . '" alt="Logo" style="width:88px; height:auto; flex-shrink:0;">
  <div style="flex:1; text-align:center; line-height:1.3;">
    <div style="font-weight:bold; font-size:11.5pt; line-height:1.25;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
    <div style="font-weight:bold; font-size:11.5pt; line-height:1.25;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
    <div style="font-weight:bold; font-size:13pt; line-height:1.25;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
    <div style="font-size:8pt; line-height:1.3; margin-top:3px;">Jl. Perjuangan By Pass Sunyaragi Cirebon 45131 Telp. (0231) 481264<br>Website: www.fitk.syekhnurjati.ac.id &bull; Email: fitk@syekhnurjati.ac.id</div>
  </div>
</div>

<table style="width:100%; margin-bottom:15px; border-collapse:collapse;">
  <tr>
    <td style="width:14%; vertical-align:top; padding:2px 0;">Nomor</td>
    <td style="width:2%; vertical-align:top; padding:2px 0;">:</td>
    <td style="width:46%; vertical-align:top; padding:2px 0;">{nomor_surat}</td>
    <td style="width:38%; text-align:right; vertical-align:top;">Cirebon, {tanggal_surat}</td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;">Lampiran</td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td colspan="2" style="vertical-align:top; padding:2px 0;">1 (satu berkas)</td>
  </tr>
  <tr>
    <td style="vertical-align:top; padding:2px 0;">Hal</td>
    <td style="vertical-align:top; padding:2px 0;">:</td>
    <td colspan="2" style="vertical-align:top; padding:2px 0;"><strong>Surat Pengantar Pembuatan SK Mutasi Kuliah<br>(Pengunduran Diri)</strong></td>
  </tr>
</table>

<div style="margin-left:38px; margin-top:15px; margin-bottom:14px; line-height:1.4;">
  Kepada:<br>
  Yth. <strong>Rektor UIN Siber Syekh Nurjati Cirebon</strong><br>
  di<br>
  &nbsp;&nbsp;&nbsp;&nbsp;Cirebon
</div>

<div style="margin-left:38px;">
  <p style="margin-top:14px; margin-bottom:10px;"><em>Assalamu\'alaikum Wr. Wb.</em></p>

  <p style="text-align:justify; text-indent:32px; margin-bottom:14px; line-height:1.45;">
    Berdasarkan surat permohonan saudara/i <strong>{nama}</strong> Nomor Induk Mahasiswa <strong>{nim}</strong> jurusan <strong>{program_studi}</strong> pada tanggal {tanggal_surat}, sebagaimana pada pokok surat diatas, maka pada prinsipnya kami tidak keberatan yang bersangkutan Mutasi kuliah di Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon dan diberikan SK Mutasi Kuliah (Keluar).
  </p>

  <p style="text-align:justify; text-indent:32px; margin-bottom:14px; line-height:1.45;">
    Demikian Surat Pengantar ini kami sampaikan, atas perhatian dan kerja samanya kami ucapkan terimakasih.
  </p>

  <p style="margin-top:15px; margin-bottom:25px;"><em>Wassalamu\'alaikum Wr. Wb.</em></p>
</div>

<div style="display:flex; justify-content:flex-end; margin-top:25px; page-break-inside:avoid;">
  <div style="width:270px; font-size:11pt; line-height:1.35;">
    Dekan Fakultas Ilmu Tarbiyah dan Keguruan,<br>
    <div style="margin:8px 0;">{qr_code}</div>
    <div style="font-size:8pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 4px;">Token : {token}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div style="margin-top:30px; font-size:9.5pt; line-height:1.4;">
  <strong>Tembusan:</strong>
  <ol style="margin:3px 0 0 18px; padding:0; line-height:1.4;">
    <li>Wakil Rektor I Bid. Akademik UIN Siber Syekh Nurjati Cirebon;</li>
    <li>Kepala Biro AKU UIN Siber Syekh Nurjati Cirebon;</li>
  </ol>
</div>';
        }

        // =====================================================================
        // 7. SURAT KETERANGAN LULUS (SKL)  (layout: KETERANGAN_LULUS)
        // =====================================================================
        if ($layout === 'KETERANGAN_LULUS' || str_contains(strtoupper($nama), 'LULUS') || str_contains(strtoupper($nama), 'SKL')) {
            return '<!-- Template: Surat Keterangan Lulus -->
<div style="display:flex; align-items:center; gap:14px; border-bottom:3px double #000; padding-bottom:6px; margin-bottom:14px;">
  <img src="' . $logoUrl . '" alt="Logo" style="width:84px; height:auto; flex-shrink:0;">
  <div style="flex:1; text-align:center; line-height:1.3;">
    <div style="font-weight:bold; font-size:11pt;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
    <div style="font-weight:bold; font-size:11pt;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
    <div style="font-weight:bold; font-size:12.5pt;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
    <div style="font-size:8pt; margin-top:3px;">Jl. Perjuangan By Pass Sunyaragi Cirebon 45131 Telp. (0231) 481264<br>Website: www.fitk.syekhnurjati.ac.id &bull; Email: fitk@syekhnurjati.ac.id</div>
  </div>
</div>

<div style="text-align:center; margin:14px 0 18px;">
  <p style="font-size:13pt; font-weight:bold; text-decoration:underline; margin:0; text-transform:uppercase; letter-spacing:0.5px;">SURAT KETERANGAN LULUS</p>
  <p style="font-size:11pt; margin:4px 0 0;">Nomor : {nomor_surat}</p>
</div>

<p style="text-align:justify; line-height:1.5; margin:8px 0;">
  Dekan Fakultas Ilmu Tarbiyah dan Keguruan Universitas Islam Negeri Siber Syekh Nurjati Cirebon, menerangkan bahwa:
</p>

<table style="width:100%; border-collapse:collapse; margin:6px 0 10px 16px; font-size:11pt;">
  <tr><td style="width:160px; padding:2.5px 0; vertical-align:top;">Nama Lengkap</td><td style="width:14px; text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;"><strong>{nama}</strong></td></tr>
  <tr><td style="padding:2.5px 0; vertical-align:top;">NIM</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;"><strong>{nim}</strong></td></tr>
  <tr><td style="padding:2.5px 0; vertical-align:top;">Tempat, Tanggal Lahir</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">{ttl}</td></tr>
  <tr><td style="padding:2.5px 0; vertical-align:top;">Program Studi / Jurusan</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">{program_studi}</td></tr>
  <tr><td style="padding:2.5px 0; vertical-align:top;">Fakultas</td><td style="text-align:center; vertical-align:top;">:</td><td style="vertical-align:top;">Fakultas Ilmu Tarbiyah dan Keguruan</td></tr>
</table>

<p style="text-align:justify; line-height:1.5; margin:8px 0;">
  Telah menyelesaikan seluruh beban studi kurikulum yang dipersyaratkan dan dinyatakan <strong>LULUS</strong> dalam sidang <em>munaqosah</em> pada tanggal <strong>{tanggal_munaqosah}</strong> dengan judul skripsi:
</p>

<div style="text-align:center; font-weight:bold; font-style:italic; margin:8px 24px 10px; line-height:1.4;">
  &ldquo; {judul_skripsi} &rdquo;
</div>

<p style="text-align:justify; line-height:1.5; margin:8px 0;">
  dan telah mengikuti sidang yudisium pada tanggal <strong>{tanggal_yudisium}</strong>, kepada yang bersangkutan berhak menyandang gelar <strong>{gelar}</strong>.
</p>

<p style="text-align:justify; line-height:1.5; margin:8px 0;">
  Surat keterangan ini berlaku selama 6 (enam) bulan sejak diterbitkan dan dapat dipergunakan sebagai dokumen pengganti sementara sebelum ijazah asli diterbitkan.
</p>

<p style="text-align:justify; line-height:1.5; margin:8px 0;">
  Demikian surat keterangan ini diberikan dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
</p>

<div style="display:flex; justify-content:flex-end; margin-top:24px; page-break-inside:avoid;">
  <div style="width:270px; font-size:11pt; line-height:1.35;">
    Cirebon, {tanggal_surat}<br>
    Dekan Fakultas Ilmu Tarbiyah dan Keguruan,<br>
    <div style="margin:6px 0 3px;">{qr_code}</div>
    <div style="font-size:7.5pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 4px;">Token : {token}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>';
        }

        // =====================================================================
        // 8. FALLBACK: Surat Keterangan UMUM (default untuk jenis lain)
        // =====================================================================
        return '<!-- Template: Surat Keterangan Umum -->
<div style="display:flex; align-items:flex-start; gap:14px; border-bottom:3px double #000000; padding-bottom:10px; margin-bottom:14px;">
  <img src="{logo_url}" alt="Logo UIN Siber" style="width:76px; height:auto; flex-shrink:0;">
  <div style="flex:1; text-align:center; line-height:1.3;">
    <div style="font-weight:bold; font-size:11pt; line-height:1.25;">KEMENTERIAN AGAMA REPUBLIK INDONESIA</div>
    <div style="font-weight:bold; font-size:11pt; line-height:1.25;">UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON</div>
    <div style="font-weight:bold; font-size:12.5pt; line-height:1.25;">FAKULTAS ILMU TARBIYAH DAN KEGURUAN</div>
    <div style="font-size:8.5pt; line-height:1.3; margin-top:3px;">
      Jl. Perjuangan By Pass Sunyaragi Cirebon 45131 Telp. (0231) 481264<br>
      Website: www.fitk.syekhnurjati.ac.id &bull; Email: fitk@syekhnurjati.ac.id
    </div>
  </div>
</div>

<div style="text-align:center; margin:14px 0;">
  <h3 style="margin:0; font-size:13pt; font-weight:bold; text-decoration:underline; text-transform:uppercase;">' . $namaUC . '</h3>
  <p style="margin:4px 0 0; font-size:11pt; font-weight:bold;">Nomor : {nomor_surat}</p>
</div>

<p style="text-align:justify; font-size:11pt; line-height:1.5; margin-bottom:10px;">
  Dekan Fakultas Ilmu Tarbiyah dan Keguruan Universitas Islam Negeri Siber Syekh Nurjati Cirebon menerangkan dengan sesungguhnya bahwa:
</p>

<table style="width:calc(100% - 20px); margin-left:20px; border-collapse:collapse; margin-bottom:12px; font-size:11pt;">
  <tr><td style="width:150px; padding:3px 0;">Nama Mahasiswa</td><td style="width:16px;">:</td><td style="padding:3px 0;"><strong>{nama}</strong></td></tr>
  <tr><td style="padding:3px 0;">NIM</td><td>:</td><td style="padding:3px 0;">{nim}</td></tr>
  <tr><td style="padding:3px 0;">Tempat, Tgl Lahir</td><td>:</td><td style="padding:3px 0;">{ttl}</td></tr>
  <tr><td style="padding:3px 0;">Program Studi</td><td>:</td><td style="padding:3px 0;">{program_studi}</td></tr>
  <tr><td style="padding:3px 0;">Semester</td><td>:</td><td style="padding:3px 0;">{semester_romawi}</td></tr>
  <tr><td style="padding:3px 0;">Tahun Akademik</td><td>:</td><td style="padding:3px 0;">{tahun_akademik}</td></tr>
</table>

<p style="text-align:justify; font-size:11pt; line-height:1.5; margin-bottom:12px;">
  Surat keterangan ini diterbitkan kepada mahasiswa yang bersangkutan untuk keperluan <strong>{keperluan}</strong>. Demikian surat ini kami buat dengan sebenarnya untuk dapat dipergunakan sebagaimana mestinya.
</p>

<div style="display:flex; justify-content:flex-end; margin-top:24px; page-break-inside:avoid;">
  <div style="width:260px; font-size:11pt; line-height:1.35; text-align:left;">
    Cirebon, {tanggal_surat}<br>
    a.n. Dekan<br>
    {jabatan_pejabat},<br>
    <div style="height:55px;">{qr_code}</div>
    <div style="font-size:7.5pt; font-family:\'Courier New\',Courier,monospace; color:#222; margin:2px 0 4px;">
      Token : {token}
    </div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>';
    }

    /**
     * Bersihkan total bagian Lembar Persetujuan / Validasi dan catatan bawah agar dokumen PDF murni naskah resmi
     */
    public static function cleanLembarPersetujuanFromNaskah(string $html): string
    {
        // 1. Potong blok div dengan page-break-before:always yang memuat LEMBAR PERSETUJUAN / VALIDASI
        $cleaned = preg_replace('/<div[^>]*style="[^"]*page-break-before:\s*always[^"]*"[^>]*>[\s\S]*?(LEMBAR PERSETUJUAN|Lembar Persetujuan)[\s\S]*?<\/div>\s*$/i', '', $html);

        // 2. Jika masih tersisa blok lembar persetujuan tanpa div penutup di ujung
        if (str_contains($cleaned, 'LEMBAR PERSETUJUAN') || str_contains($cleaned, 'Lembar Persetujuan')) {
            $cleaned = preg_replace('/<div[^>]*style="[^"]*page-break-before:\s*always[^"]*"[^>]*>[\s\S]*?(LEMBAR PERSETUJUAN|Lembar Persetujuan)[\s\S]*/i', '', $cleaned);
        }

        // 3. Potong include atau custom tag draf persetujuan jika ada
        $cleaned = preg_replace('/\[LEMBAR_PERSETUJUAN\][\s\S]*?\[\/LEMBAR_PERSETUJUAN\]/i', '', $cleaned);

        // 4. Bersihkan catatan kaki token bawah "Surat ini diproses melalui Aplikasi Layanan Akademik..."
        $cleaned = preg_replace('/<div[^>]*>\s*Surat ini diproses melalui Aplikasi Layanan Akademik[\s\S]*?<\/div>/i', '', $cleaned);
        $cleaned = preg_replace('/<i>\s*<b>\s*Surat ini diproses melalui Aplikasi Layanan Akademik[\s\S]*?<\/b>\s*<\/i>/i', '', $cleaned);

        return trim($cleaned);
    }

    /**
     * Render naskah surat — mendukung dua mode:
     * 1. HTML mode: jika template berisi tag HTML (<div, <table, <p dst), langsung
     *    substitusi placeholder dan kembalikan sebagai HTML mentah.
     * 2. Plain-text mode (legacy): jika template berisi tag [KOP], [PENETAPAN], [TEMBUSAN],
     *    parse dan render menjadi HTML terformat.
     */
    public static function renderNaskahSurat(string $template, array $data): string
    {
        // Bersihkan total bagian Lembar Persetujuan agar cetak PDF murni naskah keputusan/pengantar resmi
        $template = self::cleanLembarPersetujuanFromNaskah($template);
        // Build placeholder map
        $map = [
            '{nomor_surat}'         => $data['nomor_surat'] ?? '',
            '{tahun}'               => $data['tahun'] ?? date('Y'),
            '{nama}'                => $data['nama'] ?? '',
            '{nim}'                 => $data['nim'] ?? '',
            '{program_studi}'       => self::prodiResmi($data['program_studi'] ?? ''),
            '{fakultas}'            => $data['fakultas'] ?? 'Fakultas Ilmu Tarbiyah dan Keguruan',
            '{semester_romawi}'     => $data['semester_romawi'] ?? '',
            '{semester_jenis}'      => $data['semester_jenis'] ?? '',
            '{tahun_akademik}'      => $data['tahun_akademik'] ?? '',
            '{tanggal_surat}'       => $data['tanggal_surat'] ?? '',
            '{tanggal_permohonan}'  => $data['tanggal_permohonan'] ?? '',
            '{tanggal_munaqosah}'   => $data['tanggal_munaqosah'] ?? '-',
            '{tanggal_yudisium}'    => $data['tanggal_yudisium'] ?? '-',
            '{tujuan_surat}'        => $data['tujuan_surat'] ?? '',
            '{lokasi_kegiatan}'     => $data['lokasi_kegiatan'] ?? '',
            '{alamat_kegiatan}'     => $data['alamat_kegiatan'] ?? 'Tempat',
            '{mata_kuliah}'         => $data['mata_kuliah'] ?? '',
            '{nama_beasiswa}'       => $data['nama_beasiswa'] ?? '',
            '{pembimbing_1}'        => $data['pembimbing_1'] ?? '',
            '{pembimbing_2}'        => $data['pembimbing_2'] ?? '',
            '{judul_kegiatan}'      => $data['judul_skripsi'] ?? $data['judul_kegiatan'] ?? '',
            '{judul_skripsi}'       => $data['judul_skripsi'] ?? $data['judul_kegiatan'] ?? '',
            '{token}'               => $data['token'] ?? $data['qr_kode'] ?? '',
            '{gelar}'               => $data['gelar'] ?? '',
            '{ttl}'                 => $data['ttl'] ?? '',
            '{nama_pejabat}'        => $data['nama_pejabat'] ?? 'SAIFUDDIN',
            '{nip_pejabat}'         => $data['nip_pejabat'] ?? '197201072003121001',
            '{jabatan_pejabat}'     => (isset($data['jabatan_pejabat']) && strcasecmp(trim($data['jabatan_pejabat']), 'Dekan') === 0) ? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan' : ($data['jabatan_pejabat'] ?? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan'),
            '{dosen_pa_nama}'       => $data['dosen_pa_nama'] ?? ($data['mahasiswa']->nama_dosen_pa ?? '........................................'),
            '{dosen_pa_nip}'        => $data['dosen_pa_nip'] ?? ($data['mahasiswa']->nip_dosen_pa ?? '........................................'),
            '{kajur_nama}'          => !empty($data['kajur_nama'])
                ? \App\Services\DosenService::formatNamaGelar($data['kajur_nama'], $data['kajur_nip'] ?? null)
                : (!empty($data['mahasiswa']->prodi->nama_kaprodi)
                    ? \App\Services\DosenService::formatNamaGelar($data['mahasiswa']->prodi->nama_kaprodi, $data['mahasiswa']->prodi->nip_kaprodi ?? null)
                    : 'Ketua Jurusan / Kaprodi'),
            '{kajur_nip}'           => $data['kajur_nip'] ?? ($data['mahasiswa']->prodi->nip_kaprodi ?? '........................................'),
            '{qr_code}'             => $data['qr_code'] ?? '',
            '{tabel_mahasiswa}'     => $data['tabel_mahasiswa'] ?? '',
            '{logo_url}'            => $data['logo'] ?? self::logoUrl(),
        ];

        $fields = config('surat.field_tambahan', []);
        foreach ($fields as $key => $def) {
            $val = $data[$key] ?? '';
            if (($def['type'] ?? '') === 'date' && !empty($val) && $val !== '-') {
                if ($val instanceof Carbon) {
                    $map['{' . $key . '}'] = $val->translatedFormat('j F Y');
                } else {
                    try {
                        $map['{' . $key . '}'] = Carbon::parse($val)->translatedFormat('j F Y');
                    } catch (\Throwable $e) {
                        $map['{' . $key . '}'] = (string) $val;
                    }
                }
            } else {
                $map['{' . $key . '}'] = (string) $val;
            }
        }

        // --- MODE 1: HTML template (dari Quill.js / editor baru) ---
        // Deteksi dengan kehadiran tag HTML
        $isHtmlTemplate = preg_match('/<(div|table|p|h[1-6]|strong|span|br)\b/i', $template);
        if ($isHtmlTemplate) {
            if (!empty($data['daftar_mahasiswa']) && count($data['daftar_mahasiswa']) > 1) {
                $rows = '';
                foreach ($data['daftar_mahasiswa'] as $i => $m) {
                    $no = $i + 1;
                    $nm = htmlspecialchars($m['nama'] ?? '', ENT_QUOTES, 'UTF-8');
                    $ni = htmlspecialchars($m['nim'] ?? '', ENT_QUOTES, 'UTF-8');
                    $rows .= "<tr><td style=\"border:1px solid #333; padding:5px 8px; text-align:center;\">{$no}</td><td style=\"border:1px solid #333; padding:5px 8px;\"><strong>{$nm}</strong></td><td style=\"border:1px solid #333; padding:5px 8px; text-align:center;\">{$ni}</td></tr>";
                }
                $template = preg_replace('/<tr>(?:(?!<\/tr>).)*?\{nama\}(?:(?!<\/tr>).)*?<\/tr>/is', $rows, $template);
            }
            return strtr($template, $map);
        }

        // --- MODE 2: Plain-text legacy dengan [KOP], [PENETAPAN], [TEMBUSAN] ---
        $text = strtr($template, $map);

        // Format KOP jika ada tag [KOP]
        $kopHtml = '';
        if (preg_match('/\[KOP\](.*?)\[\/KOP\]/s', $text, $kopMatch)) {
            $rawKop = trim($kopMatch[1]);
            $kopLines = array_filter(array_map('trim', explode("\n", $rawKop)));
            $kopNamaLines = [];
            $kopAlamatLines = [];
            foreach ($kopLines as $line) {
                if (preg_match('/^(alamat|website|telp|faks|email):?/i', $line)) {
                    $kopAlamatLines[] = $line;
                } else {
                    $kopNamaLines[] = $line;
                }
            }
            $logoUrl = $data['logo'] ?? self::logoUrl();
            $kopHtml = '<div class="kop">' .
                '<img class="kop-logo" src="' . e($logoUrl) . '" alt="Logo">' .
                '<div class="kop-teks">';
            foreach ($kopNamaLines as $i => $nl) {
                $cls = ($i === 0) ? 'kop-nama kop-nama-1' : 'kop-nama';
                $kopHtml .= '<div class="' . $cls . '">' . e($nl) . '</div>';
            }
            foreach ($kopAlamatLines as $al) {
                $kopHtml .= '<div class="kop-alamat">' . e($al) . '</div>';
            }
            $kopHtml .= '</div></div>';
            $text = str_replace($kopMatch[0], '', $text);
        }

        // Format Tembusan jika ada tag [TEMBUSAN]
        $tembusanHtml = '';
        if (preg_match('/\[TEMBUSAN\](.*?)\[\/TEMBUSAN\]/s', $text, $tembusanMatch)) {
            $rawTembusan = trim($tembusanMatch[1]);
            $tembusanHtml = '<div class="tembusan-box" style="margin-top:20px; font-size:9pt; line-height:1.35;">' . nl2br(e($rawTembusan)) . '</div>';
            $text = str_replace($tembusanMatch[0], '', $text);
        }

        // Format Penetapan / TTD jika ada tag [PENETAPAN]
        $penetapanHtml = '';
        if (preg_match('/\[PENETAPAN\](.*?)\[\/PENETAPAN\]/s', $text, $penetapanMatch)) {
            $rawPenetapan = trim($penetapanMatch[1]);
            $lines = explode("\n", $rawPenetapan);
            $parsedPenetapan = '';
            foreach ($lines as $pline) {
                $trimmed = trim($pline);
                if (empty($trimmed)) {
                    $parsedPenetapan .= '<div style="height:4px;"></div>';
                } elseif (str_contains($trimmed, '<div class="qr-box">') || str_contains($trimmed, '<svg')) {
                    $parsedPenetapan .= $trimmed;
                } elseif (preg_match('/^(DEKAN|Wakil Dekan|SAIFUDDIN|Dr\.)/i', $trimmed)) {
                    $parsedPenetapan .= '<b><u>' . e($trimmed) . '</u></b><br>';
                } else {
                    $parsedPenetapan .= e($trimmed) . '<br>';
                }
            }
            $penetapanHtml = '<div class="ttd-wrap" style="display:flex; justify-content:flex-end; margin-top:16px; page-break-inside:avoid;"><div class="ttd" style="width:260px; text-align:left;">' . $parsedPenetapan . '</div></div>';
            $text = str_replace($penetapanMatch[0], '', $text);
        }

        // Format Paragraph & Tabel Konten
        $bodyHtml = '';
        $paragraphs = preg_split('/\r?\n\r?\n/', trim($text));

        foreach ($paragraphs as $para) {
            $p = trim($para);
            if (empty($p)) continue;

            if (str_contains($p, '<table')) {
                $bodyHtml .= $p;
                continue;
            }

            if (preg_match('/^(KEPUTUSAN DEKAN|SURAT KETERANGAN|SURAT REKOMENDASI|NOMOR|TENTANG)/i', $p)) {
                $lines = explode("\n", $p);
                $bodyHtml .= '<div class="title-box" style="text-align:center; margin:10px 0 12px;">';
                foreach ($lines as $line) {
                    $l = trim($line);
                    if (preg_match('/^(KEPUTUSAN DEKAN|SURAT KETERANGAN|SURAT REKOMENDASI)/i', $l)) {
                        $bodyHtml .= '<h4 style="margin:0; font-size:11pt; font-weight:bold; line-height:1.3;">' . e($l) . '</h4>';
                    } elseif (preg_match('/^NOMOR/i', $l)) {
                        $bodyHtml .= '<p style="margin:3px 0; font-size:10pt; font-weight:bold;">' . e($l) . '</p>';
                    } else {
                        $bodyHtml .= '<p style="margin:2px 0; font-size:10pt; font-weight:bold;">' . e($l) . '</p>';
                    }
                }
                $bodyHtml .= '</div>';
                continue;
            }

            if (preg_match('/^(Menimbang|Mengingat|Menetapkan|KESATU|KEDUA|KETIGA)\s*:/i', $p, $mTag)) {
                $tag = $mTag[1];
                $content = trim(substr($p, strlen($mTag[0])));
                $bodyHtml .= '<table class="content-table" style="width:100%; border-collapse:collapse; margin-bottom:5px; font-size:10.5pt;"><tr>' .
                    '<td width="16%" style="vertical-align:top; padding:2px 0;"><strong>' . e($tag) . '</strong></td>' .
                    '<td width="2%" style="vertical-align:top; padding:2px 0;">:</td>' .
                    '<td width="82%" style="vertical-align:top; padding:2px 0; text-align:justify;">' . nl2br(e($content)) . '</td>' .
                    '</tr></table>';
                continue;
            }

            if (preg_match('/^MEMUTUSKAN\s*:?/i', $p)) {
                $bodyHtml .= '<div style="text-align:center; font-weight:bold; margin:8px 0 6px;">MEMUTUSKAN :</div>';
                continue;
            }

            if (preg_match('/^(Nomor|Lampiran|Hal)\s*:/i', $p)) {
                $lines = explode("\n", $p);
                $bodyHtml .= '<div style="margin-bottom:12px; font-size:10.5pt; line-height:1.4;">';
                foreach ($lines as $line) {
                    $bodyHtml .= '<div>' . e(trim($line)) . '</div>';
                }
                $bodyHtml .= '</div>';
                continue;
            }

            if (preg_match('/^(Nama|NIM|Tempat|Program|Fakultas)\s*:/i', $p)) {
                $lines = explode("\n", $p);
                $bodyHtml .= '<table class="biodata" style="margin:4px 0 8px 16px; width:calc(100% - 16px); border-collapse:collapse;">';
                foreach ($lines as $line) {
                    $parts = explode(':', $line, 2);
                    if (count($parts) === 2) {
                        $bodyHtml .= '<tr><td style="width:130px; padding:1px 0;">' . e(trim($parts[0])) . '</td><td style="width:16px;">:</td><td style="padding:1px 0;"><strong>' . e(trim($parts[1])) . '</strong></td></tr>';
                    } else {
                        $bodyHtml .= '<tr><td colspan="3">' . e($line) . '</td></tr>';
                    }
                }
                $bodyHtml .= '</table>';
                continue;
            }

            $bodyHtml .= '<p class="isi" style="text-align:justify; margin-bottom:8px; line-height:1.35; font-size:10.5pt;">' . nl2br(e($p)) . '</p>';
        }

        return $kopHtml . $bodyHtml . $penetapanHtml . $tembusanHtml;
    }
}
