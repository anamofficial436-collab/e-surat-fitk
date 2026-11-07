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
     * Generate nomor pengajuan unik: PGJ-{tahun}-{urutan 6 digit per tahun}
     */
    public static function generateNomorPengajuan(): string
    {
        $tahun = date('Y');
        $count = Pengajuan::whereYear('created_at', $tahun)->count() + 1;
        return "PGJ-{$tahun}-" . str_pad((string)$count, 6, '0', STR_PAD_LEFT);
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
    public static function angkaKeRomawi(int $bulan): string
    {
        $romawi = ['', 'I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'];
        return $romawi[$bulan] ?? '';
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

        $map = [
            '{nomor}' => (string) $urutan,
            '{bulan}' => str_pad((string)$bulanNum, 2, '0', STR_PAD_LEFT),
            '{bulan_romawi}' => self::angkaKeRomawi($bulanNum),
            '{tahun}' => (string) $tahun,
        ];

        return strtr($format, $map);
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
            if ($def['type'] === 'date' && !empty($val)) {
                $map['{' . $key . '}'] = ($val instanceof Carbon) ? $val->translatedFormat('j F Y') : Carbon::parse($val)->translatedFormat('j F Y');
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
     */
    public static function getDefaultContentTemplateFor(JenisSurat $jenis): string
    {
        if (!empty($jenis->content_template) && trim($jenis->content_template) !== '' && $jenis->content_template !== '<p><br></p>') {
            return $jenis->content_template;
        }

        $logoUrl = self::logoUrl();
        $isSk = in_array($jenis->layout_surat, ['SK_CUTI', 'SK_AKTIF', 'SK_PEMBIMBING']) || str_contains(strtoupper($jenis->nama), 'SK ') || str_contains(strtoupper($jenis->nama), 'KEPUTUSAN');

        if ($isSk) {
            return '<div style="text-align:center; margin-bottom:6px;">
  <img src="' . $logoUrl . '" alt="Logo UINSSC" style="width:68px; height:auto;">
</div>

<div style="text-align:center; margin-bottom:14px;">
  <h4 style="margin:0; font-size:12pt; font-weight:bold; line-height:1.35; text-transform:uppercase;">
    KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN<br>
    UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON
  </h4>
  <p style="margin:4px 0 2px; font-size:11pt; font-weight:bold;">NOMOR : {nomor_surat}</p>
  <p style="margin:2px 0 0; font-size:11pt; font-weight:bold; text-transform:uppercase;">TENTANG<br>' . strtoupper(e($jenis->nama)) . '<br>TAHUN AKADEMIK {tahun_akademik}</p>
</div>

<p style="text-align:center; font-weight:bold; margin:10px 0 8px; font-size:11pt;">
  DENGAN RAHMAT TUHAN YANG MAHA ESA<br>
  DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UNIVERSITAS ISLAM NEGERI SIBER SYEKH NURJATI CIREBON,
</p>

<table style="width:100%; border-collapse:collapse; margin-bottom:6px; font-size:10.5pt;">
  <tr>
    <td style="width:15%; vertical-align:top; font-weight:bold;">Menimbang</td>
    <td style="width:2%; vertical-align:top; font-weight:bold;">:</td>
    <td style="vertical-align:top; text-align:justify;">
      a. &nbsp;bahwa untuk kelancaran penyelenggaraan kegiatan akademik mahasiswa pada Fakultas Ilmu Tarbiyah dan Keguruan UIN Siber Syekh Nurjati Cirebon, dipandang perlu menerbitkan Keputusan Dekan;<br>
      b. &nbsp;bahwa mahasiswa yang bersangkutan telah memenuhi seluruh persyaratan yang telah ditetapkan.
    </td>
  </tr>
</table>

<table style="width:100%; border-collapse:collapse; margin-bottom:10px; font-size:10.5pt;">
  <tr>
    <td style="width:15%; vertical-align:top; font-weight:bold;">Mengingat</td>
    <td style="width:2%; vertical-align:top; font-weight:bold;">:</td>
    <td style="vertical-align:top; text-align:justify;">
      1. &nbsp;Undang-Undang Nomor 20 Tahun 2003 tentang Sistem Pendidikan Nasional;<br>
      2. &nbsp;Undang-Undang Nomor 12 Tahun 2012 tentang Pendidikan Tinggi;<br>
      3. &nbsp;Peraturan Pemerintah Nomor 4 Tahun 2014 tentang Penyelenggaraan Pendidikan Tinggi dan Pengelolaan Perguruan Tinggi;<br>
      4. &nbsp;Peraturan Presiden Republik Indonesia Nomor 60 Tahun 2024 tentang Universitas Islam Negeri Siber Syekh Nurjati Cirebon.
    </td>
  </tr>
</table>

<div style="text-align:center; font-weight:bold; margin:12px 0 8px; font-size:11pt;">MEMUTUSKAN :</div>

<table style="width:100%; border-collapse:collapse; margin-bottom:14px; font-size:10.5pt;">
  <tr>
    <td style="width:15%; vertical-align:top; font-weight:bold;">Menetapkan</td>
    <td style="width:2%; vertical-align:top; font-weight:bold;">:</td>
    <td style="vertical-align:top; text-align:justify; font-weight:bold;">
      KEPUTUSAN DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN UIN SIBER SYEKH NURJATI CIREBON TENTANG ' . strtoupper(e($jenis->nama)) . '.
    </td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold; padding-top:6px;">KESATU</td>
    <td style="vertical-align:top; font-weight:bold; padding-top:6px;">:</td>
    <td style="vertical-align:top; text-align:justify; padding-top:6px;">
      Menerbitkan persetujuan permohonan ' . e($jenis->nama) . ' kepada mahasiswa dengan data sebagai berikut:<br>
      Nama : <strong>{nama}</strong><br>
      NIM : {nim}<br>
      Program Studi : {program_studi}<br>
      Semester : {semester_romawi} ({semester_jenis})<br>
      Tahun Akademik : {tahun_akademik}
    </td>
  </tr>
  <tr>
    <td style="vertical-align:top; font-weight:bold; padding-top:6px;">KEDUA</td>
    <td style="vertical-align:top; font-weight:bold; padding-top:6px;">:</td>
    <td style="vertical-align:top; text-align:justify; padding-top:6px;">
      Keputusan ini berlaku sejak tanggal ditetapkan dengan ketentuan apabila di kemudian hari terdapat kekeliruan akan diubah dan diperbaiki sebagaimana mestinya.
    </td>
  </tr>
</table>

<div style="display:flex; justify-content:flex-end; margin-top:20px; page-break-inside:avoid;">
  <div style="width:260px; font-size:10.5pt; line-height:1.35;">
    Ditetapkan di Cirebon<br>
    Pada tanggal {tanggal_surat}<br>
    DEKAN FAKULTAS ILMU TARBIYAH DAN KEGURUAN,<br>
    <div style="height:55px;">{qr_code}</div>
    <strong><u>{nama_pejabat}</u></strong><br>
    NIP. {nip_pejabat}
  </div>
</div>

<div style="margin-top:16px; font-size:9.5pt; line-height:1.4;">
  <strong>Tembusan:</strong><br>
  1. &nbsp;Rektor UIN Siber Syekh Nurjati Cirebon;<br>
  2. &nbsp;Wakil Dekan Bidang Akademik FITK UIN Siber Cirebon;<br>
  3. &nbsp;Ketua Jurusan {program_studi} FITK.
</div>';
        }

        // Default untuk surat permohonan / izin / rekomendasi / keterangan umum
        // Gunakan INLINE STYLE penuh agar Quill editor bisa render tanpa bergantung stylesheet eksternal
        $nonSkHtml = '<div style="display:flex; align-items:flex-start; gap:14px; border-bottom:3px double #000000; padding-bottom:10px; margin-bottom:14px;">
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
  <h3 style="margin:0; font-size:13pt; font-weight:bold; text-decoration:underline; text-transform:uppercase;">' . strtoupper(e($jenis->nama)) . '</h3>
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

        return $nonSkHtml;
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
            '{kajur_nama}'          => $data['kajur_nama'] ?? ($data['mahasiswa']->prodi->nama_kaprodi ?? 'Ketua Jurusan / Kaprodi'),
            '{kajur_nip}'           => $data['kajur_nip'] ?? ($data['mahasiswa']->prodi->nip_kaprodi ?? '........................................'),
            '{qr_code}'             => $data['qr_code'] ?? '',
            '{tabel_mahasiswa}'     => $data['tabel_mahasiswa'] ?? '',
            '{logo_url}'            => $data['logo'] ?? self::logoUrl(),
        ];

        $fields = config('surat.field_tambahan', []);
        foreach ($fields as $key => $def) {
            $val = $data[$key] ?? '';
            if ($def['type'] === 'date' && !empty($val)) {
                $map['{' . $key . '}'] = ($val instanceof Carbon)
                    ? $val->translatedFormat('j F Y')
                    : Carbon::parse($val)->translatedFormat('j F Y');
            } else {
                $map['{' . $key . '}'] = (string) $val;
            }
        }

        // --- MODE 1: HTML template (dari Quill.js / editor baru) ---
        // Deteksi dengan kehadiran tag HTML
        $isHtmlTemplate = preg_match('/<(div|table|p|h[1-6]|strong|span|br)\b/i', $template);
        if ($isHtmlTemplate) {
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
