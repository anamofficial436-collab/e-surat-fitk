<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JenisSurat;
use App\Models\Notifikasi;
use App\Models\Pengajuan;
use App\Models\ProgramStudi;
use App\Models\StatusLog;
use App\Models\Surat;
use App\Services\SuratService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class SuratController extends Controller
{
    /**
     * Daftar Surat Diterbitkan Admin
     */
    public function index(Request $request)
    {
        $q = trim((string)$request->input('q', ''));
        $jenis = $request->input('jenis', '');
        $jurusan = $request->input('jurusan', '');
        $periode = $request->input('periode', '');

        $query = Surat::with(['pengajuan.mahasiswa', 'pengajuan.jenisSurat', 'pejabat']);

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('nomor_surat', 'like', "%{$q}%")
                  ->orWhereHas('pengajuan.mahasiswa', function ($m) use ($q) {
                      $m->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nim', 'like', "%{$q}%");
                  });
            });
        }

        if ($jenis !== '' && $jenis !== null) {
            if ($jenis === 'sk_cuti') {
                $query->whereHas('pengajuan.jenisSurat', function ($js) {
                    $js->where('layout_surat', 'SK_CUTI')
                       ->orWhere('nama', 'like', '%Cuti Kuliah%')
                       ->orWhere('kode_jenis', 'like', '%CUTI%');
                })->whereHas('pengajuan.jenisSurat', function ($js) {
                    $js->where('nama', 'not like', '%Aktif Setelah Cuti%');
                });
            } elseif ($jenis === 'mutasi') {
                $query->whereHas('pengajuan.jenisSurat', function ($js) {
                    $js->where('layout_surat', 'SK_MUTASI')
                       ->orWhere('nama', 'like', '%Mutasi%')
                       ->orWhere('nama', 'like', '%Pindah%')
                       ->orWhere('kode_jenis', 'like', '%MUTASI%');
                });
            } elseif ($jenis === 'sk_aktif' || $jenis === 'aktif') {
                $query->whereHas('pengajuan.jenisSurat', function ($js) {
                    $js->where('layout_surat', 'SK_AKTIF')
                       ->orWhere('nama', 'like', '%Aktif Setelah Cuti%')
                       ->orWhere('nama', 'like', '%Aktif Kembali%')
                       ->orWhere('kode_jenis', 'like', '%AKTIF%');
                });
            } else {
                $query->whereHas('pengajuan', function ($p) use ($jenis) {
                    $p->where('jenis_surat_id', $jenis);
                });
            }
        }

        if ($jurusan !== '' && $jurusan !== null) {
            $query->whereHas('pengajuan.mahasiswa', function ($m) use ($jurusan) {
                $m->whereHas('prodi', function ($pr) use ($jurusan) {
                    $pr->where('nama_prodi', $jurusan);
                });
            });
        }

        if ($periode === 'hari_ini') {
            $query->whereDate('tanggal_surat', now()->toDateString());
        } elseif ($periode === 'bulan_ini') {
            $query->whereYear('tanggal_surat', now()->year)
                  ->whereMonth('tanggal_surat', now()->month);
        }

        $totalCount = (clone $query)->count();
        $rows = $query->orderBy('tanggal_surat', 'desc')->orderBy('id', 'desc')->paginate(10)->withQueryString();

        $jenisSuratList = JenisSurat::where('aktif', true)->orderBy('nama')->get();
        $prodiList = ProgramStudi::where('aktif', true)->orderBy('nama')->get();

        return view('admin.surat.index', compact(
            'rows', 'totalCount', 'jenisSuratList', 'prodiList',
            'q', 'jenis', 'jurusan', 'periode'
        ));
    }

    /**
     * Detail Dokumen Surat Diterbitkan (Arsip Resmi Surat Keluar FITK)
     * Menampilkan informasi resmi penerbitan, penandatangan, nomor surat,
     * token verifikasi / QR Code, data pemohon, dan akses cetak PDF.
     */
    public function show($id)
    {
        $surat = Surat::with([
            'pengajuan.mahasiswa.prodi',
            'pengajuan.jenisSurat',
            'pengajuan.berkas',
            'pengajuan.statusLogs',
            'pengajuan.anggota',
            'pejabat',
        ])->findOrFail($id);

        $pengajuan = $surat->pengajuan;
        $pejabatConfig = SuratService::getPejabat($pengajuan->jenisSurat->penandatangan ?? 'DEKAN');

        return view('admin.surat.show', compact('surat', 'pengajuan', 'pejabatConfig'));
    }

    /**
     * KOREKSI 2 & Rules: Menerbitkan Surat Resmi
     * Validasi nomor_surat & tanggal_surat (bisa dipilih admin)
     */
    public function terbitkan(Request $request, $id)
    {
        $request->validate([
            'nomor_surat' => ['required', 'string', 'max:100'],
            'tanggal_surat' => ['required', 'date_format:Y-m-d'],
        ], [
            'nomor_surat.required' => 'Nomor surat wajib diisi.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tanggal_surat.date_format' => 'Format tanggal surat harus YYYY-MM-DD.',
        ]);

        $pengajuan = Pengajuan::with(['mahasiswa.user', 'jenisSurat'])->findOrFail($id);
        $user = Auth::user();
        $admin = $user->admin;

        if ($pengajuan->status !== 'DISETUJUI') {
            return back()->with('error', 'Pengajuan harus berstatus Disetujui sebelum surat diterbitkan.');
        }

        // Cek jika nomor surat sudah digunakan pada surat lain
        $duplikat = Surat::where('nomor_surat', $request->nomor_surat)
            ->where('pengajuan_id', '!=', $pengajuan->id)
            ->exists();
        if ($duplikat) {
            return back()->with('error', 'Nomor surat tersebut sudah digunakan untuk surat lain. Gunakan nomor yang berbeda.')->withInput();
        }

        try {
            DB::transaction(function () use ($pengajuan, $admin, $user, $request) {
                $kodeVerifikasi = SuratService::generateKodeVerifikasi();
                $cleanNomorSurat = strip_tags(trim((string)$request->nomor_surat));

                $surat = Surat::updateOrCreate(
                    ['pengajuan_id' => $pengajuan->id],
                    [
                        'nomor_surat' => $cleanNomorSurat,
                        'tanggal_surat' => $request->tanggal_surat, // KOREKSI 2: tanggal surat bebas dipilih admin
                        'pejabat_id' => $admin ? $admin->id : 1,
                        'qr_kode' => $kodeVerifikasi,
                    ]
                );

                $pengajuan->update([
                    'status' => 'SELESAI',
                    'tanggal_disetujui' => $pengajuan->tanggal_disetujui ?? now(),
                ]);

                StatusLog::create([
                    'pengajuan_id' => $pengajuan->id,
                    'status' => 'SELESAI',
                    'catatan' => 'Surat diterbitkan oleh ' . ($admin->nama ?? $user->nama ?? 'Admin'),
                    'created_at' => now(),
                ]);

                // Notifikasi untuk mahasiswa
                if ($pengajuan->mahasiswa && $pengajuan->mahasiswa->user_id) {
                    Notifikasi::create([
                        'user_id' => $pengajuan->mahasiswa->user_id,
                        'judul' => 'Surat Anda telah terbit',
                        'pesan' => "Surat rekomendasi {$surat->nomor_surat} sudah bisa diunduh.",
                        'is_read' => false,
                        'created_at' => now(),
                    ]);
                }
            });

            return back()->with('success', 'Surat berhasil diterbitkan.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('TERBITKAN_FAIL: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->with('error', 'Gagal menerbitkan surat: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Cetak Surat / Tampilan PDF Printable
     * Hak akses: Admin boleh cetak semua, Mahasiswa hanya pengajuannya sendiri
     */
    public function cetak($id)
    {
        $user = Auth::user();
        $pengajuan = null;

        // 1. Coba cari Pengajuan berdasarkan ID
        $pengajuanCandidate = Pengajuan::with([
            'mahasiswa.user', 'jenisSurat', 'anggota', 'surat.pejabat'
        ])->find($id);

        // 2. Coba cari Surat berdasarkan ID
        $suratCandidate = Surat::with([
            'pengajuan.mahasiswa.user', 'pengajuan.jenisSurat', 'pengajuan.anggota', 'pejabat'
        ])->find($id);

        // Cari pengajuan yang memiliki surat diterbitkan
        if ($pengajuanCandidate && $pengajuanCandidate->surat) {
            $pengajuan = $pengajuanCandidate;
        } elseif ($suratCandidate && $suratCandidate->pengajuan) {
            $pengajuan = $suratCandidate->pengajuan;
        }

        if (!$pengajuan || !$pengajuan->surat) {
            abort(404, 'Surat tidak ditemukan atau belum diterbitkan.');
        }

        // Admin memiliki hak akses penuh mencetak surat mana saja.
        // Mahasiswa dibatasi hanya untuk surat miliknya sendiri.
        if ($user && $user->isMahasiswa()) {
            if (!$pengajuan->mahasiswa || $pengajuan->mahasiswa->user_id !== $user->id) {
                abort(403, 'Anda tidak memiliki akses ke surat ini.');
            }
        }

        $surat = $pengajuan->surat;
        $layout = $pengajuan->jenisSurat->layout_surat;
        $tglSurat = $surat->tanggal_surat ? $surat->tanggal_surat->translatedFormat('j F Y') : Carbon::now()->translatedFormat('j F Y');
        $tahunSurat = $surat->tanggal_surat ? $surat->tanggal_surat->format('Y') : date('Y');
        $pejabat = SuratService::getPejabat($pengajuan->jenisSurat->penandatangan ?? 'DEKAN');
        if (empty($pejabat['alamat'])) {
            $pejabat['alamat'] = $surat->lembaga_alamat ?? (Pengaturan::get('kop_alamat_kampus') ?: 'Jl. Perjuangan By Pass Sunyaragi Cirebon 45132');
        }
        if (empty($pejabat['email'])) {
            $pejabat['email'] = Pengaturan::get('email_kampus') ?: 'fitk@syekhnurjati.ac.id';
        }
        $prodi = SuratService::prodiResmi($pengajuan->mahasiswa->program_studi ?? '');
        $namaBesar = mb_strtoupper($pengajuan->mahasiswa->nama ?? '', 'UTF-8');

        $ttl = trim(
            ($pengajuan->mahasiswa->tempat_lahir ?? '') .
            ($pengajuan->mahasiswa->tanggal_lahir ? ', ' . $pengajuan->mahasiswa->tanggal_lahir->translatedFormat('j F Y') : ''),
            ', '
        );

        $verifikasiUrl = route('verifikasi', ['kode' => $surat->qr_kode]);

        // QR Code SVG Lokal (tanpa dependensi GD/Imagick atau API luar)
        $qrSize = ($layout === 'SK_PEMBIMBING') ? 60 : 74;
        try {
            $rawSvg = (string) QrCode::size($qrSize)->generate($verifikasiUrl);
            $qrSvg = preg_replace('/^\s*<\?xml[^>]*\?>\s*/i', '', $rawSvg);
        } catch (\Throwable $e) {
            $qrSvg = '<svg width="' . $qrSize . '" height="' . $qrSize . '" xmlns="http://www.w3.org/2000/svg"><rect width="100%" height="100%" fill="#eee"/><text x="50%" y="50%" text-anchor="middle" font-size="9" dy=".3em">QR Code</text></svg>';
        }

        $kop = SuratService::getKop($pengajuan->jenisSurat);
        $kopNama = array_filter(array_map('trim', explode("\n", $kop['nama'])));
        $kopAlamat = array_filter(array_map('trim', explode("\n", $kop['alamat'])));
        $logo = SuratService::logoUrl();

        // Mahasiswa yang tercantum (pemohon + anggota kelompok)
        $daftarMhs = [
            [
                'nama' => $pengajuan->mahasiswa->nama ?? '',
                'nim' => $pengajuan->mahasiswa->nim ?? '',
            ]
        ];
        if ($pengajuan->jenisSurat && $pengajuan->jenisSurat->kategori === 'KELOMPOK' && $pengajuan->anggota) {
            foreach ($pengajuan->anggota as $anggota) {
                $daftarMhs[] = [
                    'nama' => $anggota->nama,
                    'nim' => $anggota->nim,
                ];
            }
        }

        // Aturan Lampiran Observasi: melompat ke lampiran jika jumlah pemohon > 8 orang
        $perluLampiran = count($daftarMhs) > 8;
        $gelar = ProgramStudi::where('nama', $pengajuan->mahasiswa->program_studi ?? '')->value('gelar') ?? 'Sarjana Komputer (S.Kom)';

        $rawSem = $pengajuan->semester ?? ($pengajuan->data_khusus['semester'] ?? 1);
        $romanToInt = ['I'=>1, 'II'=>2, 'III'=>3, 'IV'=>4, 'V'=>5, 'VI'=>6, 'VII'=>7, 'VIII'=>8, 'IX'=>9, 'X'=>10, 'XI'=>11, 'XII'=>12, 'XIII'=>13, 'XIV'=>14];
        if (is_string($rawSem) && isset($romanToInt[strtoupper(trim($rawSem))])) {
            $semesterNum = $romanToInt[strtoupper(trim($rawSem))];
            $semesterRomawi = strtoupper(trim($rawSem));
        } else {
            $semesterNum = (int) $rawSem ?: 1;
            $semesterRomawi = SuratService::angkaKeRomawi($semesterNum);
        }
        $semesterJenis = ($semesterNum % 2 === 0) ? 'genap' : 'ganjil';

        $tahunSekarang = $surat->tanggal_surat ? (int)$surat->tanggal_surat->format('Y') : (int)date('Y');
        $tahunAkademik = $pengajuan->data_khusus['tahun_akademik'] ?? ($tahunSekarang . '/' . ($tahunSekarang + 1));
        $tglPermohonan = $pengajuan->created_at ? $pengajuan->created_at->translatedFormat('j F Y') : $tglSurat;

        // Tabel mahasiswa jika observasi / kelompok
        $tabelMhsHtml = '';
        if (!$perluLampiran) {
            $tabelMhsHtml = '<table class="tabel-mhs"><thead><tr><th style="width:40px;">No</th><th>Nama</th><th style="width:170px;">NIM</th></tr></thead><tbody>';
            foreach ($daftarMhs as $idx => $m) {
                $tabelMhsHtml .= '<tr><td style="text-align:center;">' . ($idx + 1) . '</td><td>' . e($m['nama']) . '</td><td style="text-align:center;">' . e($m['nim']) . '</td></tr>';
            }
            $tabelMhsHtml .= '</tbody></table>';
        } else {
            $tabelMhsHtml = '<em>(Daftar mahasiswa terlampir pada lembar ke-2)</em>';
        }

        $namaPejabat = $pejabat['nama'] ?? 'Dr. H. Saifuddin, M.Ag';
        $nipPejabat = $pejabat['nip'] ?? '197201072003121001';
        $jabatanPejabat = (strcasecmp(trim($pejabat['jabatan'] ?? ''), 'Dekan') === 0 || empty($pejabat['jabatan']))
            ? 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan'
            : $pejabat['jabatan'];

        $renderData = array_merge($pengajuan->toArray(), [
            'nomor_surat'        => $surat->nomor_surat,
            'tahun'              => $tahunSurat,
            'nama'               => $pengajuan->mahasiswa->nama ?? '',
            'nim'                => $pengajuan->mahasiswa->nim ?? '',
            'program_studi'      => $prodi,
            'fakultas'           => $pengajuan->mahasiswa->fakultas ?? 'Fakultas Ilmu Tarbiyah dan Keguruan',
            'semester'           => $semesterRomawi,
            'semester_romawi'    => $semesterRomawi,
            'semester_jenis'     => $semesterJenis,
            'tahun_akademik'     => $tahunAkademik,
            'tanggal_surat'      => $tglSurat,
            'tanggal_permohonan' => $tglPermohonan,
            'tujuan_surat'       => $pengajuan->tujuan_surat ?? '',
            'lokasi_kegiatan'    => $pengajuan->lokasi_kegiatan ?? '',
            'alamat_kegiatan'    => $pengajuan->alamat_kegiatan ?? 'Tempat',
            'mata_kuliah'        => $pengajuan->mata_kuliah ?? '',
            'nama_beasiswa'      => $pengajuan->nama_beasiswa ?? '',
            'pembimbing_1'       => $pengajuan->pembimbing_1 ?? '',
            'pembimbing_2'       => $pengajuan->pembimbing_2 ?? '',
            'judul_kegiatan'     => $pengajuan->judul_skripsi ?? $pengajuan->judul_kegiatan ?? '',
            'judul_skripsi'      => $pengajuan->judul_skripsi ?? $pengajuan->judul_kegiatan ?? '',
            'tanggal_munaqosah'  => (!empty($pengajuan->tanggal_munaqosah) && $pengajuan->tanggal_munaqosah !== '-') ? (function() use ($pengajuan) {
                try { return ($pengajuan->tanggal_munaqosah instanceof \Carbon\Carbon) ? $pengajuan->tanggal_munaqosah->translatedFormat('j F Y') : \Carbon\Carbon::parse($pengajuan->tanggal_munaqosah)->translatedFormat('j F Y'); } catch (\Throwable $e) { return (string)$pengajuan->tanggal_munaqosah; }
            })() : '-',
            'tanggal_yudisium'   => (!empty($pengajuan->tanggal_yudisium) && $pengajuan->tanggal_yudisium !== '-') ? (function() use ($pengajuan) {
                try { return ($pengajuan->tanggal_yudisium instanceof \Carbon\Carbon) ? $pengajuan->tanggal_yudisium->translatedFormat('j F Y') : \Carbon\Carbon::parse($pengajuan->tanggal_yudisium)->translatedFormat('j F Y'); } catch (\Throwable $e) { return (string)$pengajuan->tanggal_yudisium; }
            })() : '-',
            'daftar_mahasiswa'   => $daftarMhs,
            'token'              => $surat->qr_kode ?? '',
            'gelar'              => $gelar,
            'ttl'                => $ttl,
            'alasan'             => $pengajuan->alasan ?? $pengajuan->keperluan ?? 'Keperluan Akademik',
            'dosen_pa_nama'      => $pengajuan->mahasiswa->nama_dosen_pa ?? '........................................',
            'dosen_pa_nip'       => $pengajuan->mahasiswa->nip_dosen_pa ?? '........................................',
            'kajur_nama'         => $pengajuan->mahasiswa->prodi->nama_kaprodi ?? 'Ketua Jurusan / Kaprodi',
            'kajur_nip'          => $pengajuan->mahasiswa->prodi->nip_kaprodi ?? '........................................',
            'mahasiswa'          => $pengajuan->mahasiswa,
            'nama_pejabat'       => $namaPejabat,
            'nip_pejabat'        => $nipPejabat,
            'jabatan_pejabat'    => $jabatanPejabat,
            'qr_code'            => '<div class="qr-box">' . $qrSvg . '</div>',
            'tabel_mahasiswa'    => $tabelMhsHtml,
            'logo'               => $logo,
        ]);

        $renderedNaskahHtml = null;
        if (!empty($pengajuan->jenisSurat->content_template)) {
            $renderedNaskahHtml = SuratService::cleanLembarPersetujuanFromNaskah(
                SuratService::renderNaskahSurat($pengajuan->jenisSurat->content_template, $renderData)
            );
        }

        $compactData = compact(
            'pengajuan', 'surat', 'layout', 'tglSurat', 'tahunSurat', 'pejabat',
            'prodi', 'namaBesar', 'ttl', 'verifikasiUrl', 'qrSvg',
            'kopNama', 'kopAlamat', 'logo', 'daftarMhs', 'perluLampiran', 'gelar',
            'renderedNaskahHtml', 'renderData'
        );

        $namaSurat = strtolower($pengajuan->jenisSurat->nama ?? '');
        $kodeJenis = strtoupper($pengajuan->jenisSurat->kode_jenis ?? '');

        // 1. Surat Izin Observasi Mata Kuliah / Penelitian (Prioritas Cetak Observasi Resmi)
        if ($layout === 'IZIN_OBSERVASI' || str_contains($namaSurat, 'observasi') || str_contains($kodeJenis, 'OBSER') || str_contains($namaSurat, 'penelitian')) {
            $compactData['layout'] = 'IZIN_OBSERVASI';
            return view('cetak.surat-observasi', $compactData);
        }

        // 2. SK Cuti Kuliah (WAJIB dipisah agar tidak kena filter 'aktif' atau sebaliknya)
        if (($layout === 'SK_CUTI' || str_contains($namaSurat, 'cuti') || str_contains($kodeJenis, 'CUTI')) && !str_contains($namaSurat, 'aktif')) {
            $compactData['layout'] = 'SK_CUTI';
            return view('cetak.sk-cuti', $compactData);
        }

        // 3. SK Aktif Kuliah / Aktif Setelah Cuti
        if ($layout === 'SK_AKTIF' || str_contains($namaSurat, 'aktif') || str_contains($kodeJenis, 'AKTIF')) {
            $compactData['layout'] = 'SK_AKTIF';
            return view('cetak.sk-aktif', $compactData);
        }

        // 4. Surat Pengantar Mutasi Kuliah
        if ($layout === 'SK_MUTASI' || str_contains($namaSurat, 'mutasi') || str_contains($kodeJenis, 'MUTASI') || str_contains($namaSurat, 'pindah') || str_contains($namaSurat, 'keluar')) {
            $compactData['layout'] = 'SK_MUTASI';
            return view('cetak.sk-mutasi', $compactData);
        }

        // 5. Surat Keterangan Lulus (SKL)
        if ($layout === 'KETERANGAN_LULUS' || str_contains($namaSurat, 'lulus') || str_contains($namaSurat, 'skl') || str_contains($kodeJenis, 'LULUS') || str_contains($kodeJenis, 'SKL')) {
            $compactData['layout'] = 'KETERANGAN_LULUS';
            return view('cetak.sk-lulus', $compactData);
        }

        // 6. SK Pembimbing Skripsi
        if ($layout === 'SK_PEMBIMBING' || str_contains($namaSurat, 'pembimbing') || str_contains($namaSurat, 'skripsi') || str_contains($kodeJenis, 'PEMBIMBING') || str_contains($kodeJenis, 'SKRIPSI')) {
            $compactData['layout'] = 'SK_PEMBIMBING';
            return view('cetak.sk-pembimbing', $compactData);
        }

        // 7. Surat Rekomendasi Beasiswa
        if ($layout === 'BEASISWA' || str_contains($namaSurat, 'beasiswa') || str_contains($kodeJenis, 'BEASISWA')) {
            $compactData['layout'] = 'BEASISWA';
            return view('cetak.surat-beasiswa', $compactData);
        }

        return view('surat.cetak', $compactData);
    }
}
