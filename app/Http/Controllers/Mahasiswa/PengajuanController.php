<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Http\Requests\CreatePengajuanRequest;
use App\Http\Requests\ResubmitPengajuanRequest;
use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\PengajuanAnggota;
use App\Models\Pengaturan;
use App\Models\PersyaratanBerkas;
use App\Models\Revisi;
use App\Models\StatusLog;
use App\Services\BerkasUploadService;
use App\Services\Payment\UktPaymentChecker;
use App\Services\SuratService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    /**
     * Daftar pengajuan surat mahasiswa (Pengajuan Saya dengan filter tab)
     */
    public function index(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $tab = $request->input('tab', 'semua');

        $baseQuery = Pengajuan::with(['jenisSurat', 'surat'])
            ->where('mahasiswa_id', $mahasiswa->id);

        $isPersetujuanFilter = function ($q) {
            $q->whereHas('jenisSurat', function ($j) {
                $j->where('nama', 'like', '%cuti%')
                  ->orWhere('nama', 'like', '%aktif%')
                  ->orWhere('nama', 'like', '%mutasi%')
                  ->orWhere('nama', 'like', '%keluar%');
            });
        };

        $counts = [
            'semua'       => (clone $baseQuery)->count(),
            'persetujuan' => (clone $baseQuery)->where($isPersetujuanFilter)->count(),
            'diproses'    => (clone $baseQuery)->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI', 'DISETUJUI', 'PENOMORAN'])->count(),
            'revisi'      => (clone $baseQuery)->where('status', 'PERLU_REVISI')->count(),
            'selesai'     => (clone $baseQuery)->where('status', 'SELESAI')->count(),
        ];

        $query = clone $baseQuery;
        if ($tab === 'persetujuan') {
            $query->where($isPersetujuanFilter);
        } elseif ($tab === 'diproses') {
            $query->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI', 'DISETUJUI', 'PENOMORAN']);
        } elseif ($tab === 'revisi') {
            $query->where('status', 'PERLU_REVISI');
        } elseif ($tab === 'selesai') {
            $query->where('status', 'SELESAI');
        }

        $list = $query->orderBy('created_at', 'desc')->get();

        return view('mahasiswa.pengajuan.index', compact('list', 'tab', 'counts'));
    }

    /**
     * Form pengajuan 4 langkah (Wizard)
     */
    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $jenisSuratList = JenisSurat::where('aktif', true)->where('is_active', true)->orderBy('urutan')->orderBy('id')->get();

        $persyaratanMap = [];
        $semuaSyarat = PersyaratanBerkas::orderBy('urutan')->orderBy('id')->get();
        foreach ($semuaSyarat as $p) {
            $persyaratanMap[(int)$p->jenis_surat_id][] = [
                'id' => (int)$p->id,
                'varian' => $p->varian,
                'nama' => $p->nama,
                'wajib' => (bool)$p->wajib,
            ];
        }

        $biodataKosong = SuratService::biodataBelumLengkap($mahasiswa);
        $periodeCuti = Pengaturan::get('periode_cuti_aktif', '1');
        $periodeAktif = Pengaturan::get('periode_aktif_kembali', '1');
        $periodeMutasi = Pengaturan::get('periode_mutasi', '1');
        $periodeAkademik = $periodeCuti;

        // Ambil jenis surat yang sedang diproses oleh mahasiswa ini (untuk cegah spam)
        $activePengajuanJenisIds = Pengajuan::where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI', 'PERLU_REVISI', 'DISETUJUI', 'PENOMORAN'])
            ->pluck('status', 'jenis_surat_id')
            ->toArray();

        return view('mahasiswa.pengajuan.create', compact(
            'mahasiswa', 'jenisSuratList', 'persyaratanMap', 'biodataKosong',
            'periodeAkademik', 'periodeCuti', 'periodeAktif', 'periodeMutasi', 'activePengajuanJenisIds'
        ));
    }

    /**
     * Menyimpan pengajuan baru
     */
    public function store(CreatePengajuanRequest $request, BerkasUploadService $uploadService, UktPaymentChecker $uktChecker)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $jenis = JenisSurat::findOrFail($request->jenis_surat_id);

        if (!$jenis->aktif || !$jenis->is_active) {
            return back()->withInput()->with('error', "Layanan pengajuan untuk {$jenis->nama} saat ini sedang dinonaktifkan oleh administrator.");
        }

        $namaLower = strtolower($jenis->nama);
        $isCuti = str_contains($namaLower, 'cuti') && !str_contains($namaLower, 'setelah cuti');
        $isAktif = str_contains($namaLower, 'aktif') || str_contains($namaLower, 'setelah cuti');
        $isMutasi = str_contains($namaLower, 'mutasi') || str_contains($namaLower, 'keluar');
        $isAkademikKhusus = $isCuti || $isAktif || $isMutasi;

        // Validasi Kontrol Periode 3 Jenis Surat Mandiri
        if ($isCuti && Pengaturan::get('periode_cuti_aktif', '1') === '0') {
            return back()->with('error', 'Layanan pengajuan SK Cuti Kuliah sedang DITUTUP sesuai Kalender Akademik Universitas.')->withInput();
        }
        if ($isAktif && Pengaturan::get('periode_aktif_kembali', '1') === '0') {
            return back()->with('error', 'Layanan pengajuan SK Aktif Kembali Setelah Cuti sedang DITUTUP sesuai Kalender Akademik Universitas.')->withInput();
        }
        if ($isMutasi && Pengaturan::get('periode_mutasi', '1') === '0') {
            return back()->with('error', 'Layanan pengajuan Surat Pengantar Mutasi / Keluar sedang DITUTUP sesuai Kalender Akademik Universitas.')->withInput();
        }

        // Validasi Aturan Bisnis: Cegah spam pengajuan jika surat sejenis masih dalam proses
        $pendingPengajuan = Pengajuan::where('mahasiswa_id', $mahasiswa->id)
            ->where('jenis_surat_id', $jenis->id)
            ->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI', 'PERLU_REVISI', 'DISETUJUI', 'PENOMORAN'])
            ->latest()
            ->first();

        if ($pendingPengajuan) {
            $statusLabel = config('surat.status_label.' . $pendingPengajuan->status, $pendingPengajuan->status);
            return back()->withInput()->with('error', "Pengajuan ditolak: Anda masih memiliki pengajuan {$jenis->nama} yang sedang diproses ({$pendingPengajuan->nomor_pengajuan} - Status: {$statusLabel}). Mohon tunggu hingga pengajuan tersebut selesai sebelum mengajukan surat baru.");
        }

        // Validasi pembayaran UKT
        if ($isAkademikKhusus) {
            $semesterAktif = (string) ($request->input('semester') ?: 'Semester Berjalan');
            if (!$uktChecker->checkPaymentStatus($mahasiswa->nim, $semesterAktif)) {
                return back()->with('error', 'Status pembayaran UKT untuk semester ini belum terverifikasi lunas. Silakan selesaikan administrasi UKT terlebih dahulu.')->withInput();
            }
        }

        $alasanInput = strip_tags(trim((string)$request->input('alasan', '')));
        $tujuanSurat = $jenis->tampilkan_tujuan_surat ? strip_tags(trim((string)$request->tujuan_surat)) : null;
        $keperluan = $jenis->tampilkan_keperluan ? strip_tags(trim((string)$request->keperluan)) : ($alasanInput ?: null);
        if ($alasanInput !== '' && empty($keperluan)) {
            $keperluan = $alasanInput;
        }
        $keterangan = $jenis->layout_surat === 'UMUM' ? (strip_tags(trim((string)$request->keterangan)) ?: ($alasanInput ? 'Alasan: ' . $alasanInput : null)) : null;

        $fieldDefs = config('surat.field_tambahan', []);
        $relevan = $jenis->field_relevan_list;
        $dataTambahan = [];

        foreach ($fieldDefs as $key => $def) {
            if (in_array($key, $relevan, true)) {
                $val = trim((string)$request->input($key, ''));
                if ($key === 'judul_kegiatan' && $jenis->layout_surat === 'SK_PEMBIMBING') {
                    $val = mb_strtoupper($val, 'UTF-8');
                }
                $dataTambahan[$key] = $val !== '' ? $val : null;
            } else {
                $dataTambahan[$key] = null;
            }
        }

        // Otomatis sinkronisasi semester ganjil / genap berdasarkan angka semester
        if (!empty($dataTambahan['semester']) && in_array('semester_jenis', $relevan, true)) {
            $semInt = (int) $dataTambahan['semester'];
            if ($semInt > 0) {
                $dataTambahan['semester_jenis'] = ($semInt % 2 === 1) ? 'Ganjil' : 'Genap';
            }
        }

        $hasilBerkas = $uploadService->collectFiles($jenis, $keperluan, $request->file('berkas'));
        if (!empty($hasilBerkas['errors'])) {
            return back()->withInput()->with('error', 'Lengkapi dulu: ' . implode(' ', $hasilBerkas['errors']));
        }

        $barisBerkas = [];
        $pengajuanId = null;

        DB::transaction(function () use (
            $mahasiswa, $jenis, $tujuanSurat, $keperluan, $keterangan, $dataTambahan,
            $request, $uploadService, $hasilBerkas, &$pengajuanId, &$barisBerkas
        ) {
            $pengajuan = null;
            $attempts = 0;
            $maxAttempts = 5;

            while ($attempts < $maxAttempts) {
                try {
                    $nomorPengajuan = SuratService::generateNomorPengajuan();

                    $pengajuan = Pengajuan::create(array_merge([
                        'nomor_pengajuan' => $nomorPengajuan,
                        'mahasiswa_id' => $mahasiswa->id,
                        'jenis_surat_id' => $jenis->id,
                        'tujuan_surat' => $tujuanSurat,
                        'keperluan' => $keperluan,
                        'keterangan' => $keterangan,
                        'status' => 'DIAJUKAN',
                    ], $dataTambahan));

                    break;
                } catch (\Illuminate\Database\UniqueConstraintViolationException|\Illuminate\Database\QueryException $e) {
                    if (str_contains($e->getMessage(), 'Duplicate entry') || $e->getCode() == 23000) {
                        $attempts++;
                        if ($attempts >= $maxAttempts) {
                            throw $e;
                        }
                        usleep(50000); // 50ms pause before retry
                        continue;
                    }
                    throw $e;
                }
            }

            $pengajuanId = $pengajuan->id;

            StatusLog::create([
                'pengajuan_id' => $pengajuanId,
                'status' => 'DIAJUKAN',
                'created_at' => now(),
            ]);

            if ($jenis->isKelompok()) {
                $namaArr = $request->input('anggota_nama', []);
                $nimArr = $request->input('anggota_nim', []);
                $urutan = 0;
                foreach ($namaArr as $i => $nama) {
                    $nama = strip_tags(trim((string)$nama));
                    $nim = preg_replace('/[^a-zA-Z0-9.\-]/', '', trim((string)($nimArr[$i] ?? '')));
                    if ($nama !== '' && $nim !== '') {
                        PengajuanAnggota::create([
                            'pengajuan_id' => $pengajuanId,
                            'nama' => $nama,
                            'nim' => $nim,
                            'prodi' => $mahasiswa->program_studi ?? null,
                            'urutan' => $urutan++,
                        ]);
                    }
                }
            }

            if (!empty($hasilBerkas['valid'])) {
                $barisBerkas = $uploadService->saveFiles($pengajuanId, $hasilBerkas['valid']);
            }
        });

        return redirect()->route('mahasiswa.pengajuan.show', $pengajuanId)
            ->with('success', 'Pengajuan surat berhasil dikirim.');
    }

    /**
     * Detail pengajuan surat
     */
    public function show($id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuan = Pengajuan::with(['jenisSurat', 'anggota', 'berkas', 'revisi.admin', 'statusLogs', 'surat'])
            ->where('id', $id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->firstOrFail();

        $revisiAktif = $pengajuan->revisi->whereNull('resolved_at')->first();

        return view('mahasiswa.pengajuan.show', compact('pengajuan', 'revisiAktif', 'mahasiswa'));
    }

    /**
     * Riwayat pengajuan surat (Dialihkan ke halaman terpadu Pengajuan Saya tab Selesai)
     */
    public function riwayat()
    {
        return redirect()->route('mahasiswa.pengajuan.index', ['tab' => 'selesai']);
    }

    /**
     * Form perbaikan / revisi pengajuan (Mendukung revisi Data Surat dan/atau Berkas)
     */
    public function revisiForm($id)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuan = Pengajuan::with(['jenisSurat', 'berkas', 'revisi', 'anggota'])
            ->where('id', $id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'PERLU_REVISI')
            ->firstOrFail();

        $revisiAktif = $pengajuan->revisi->whereNull('resolved_at')->first();

        $persyaratan = PersyaratanBerkas::where('jenis_surat_id', $pengajuan->jenis_surat_id)
            ->where(function ($q) use ($pengajuan) {
                $q->whereNull('varian')->orWhere('varian', $pengajuan->keperluan);
            })
            ->orderBy('urutan')
            ->get();

        $berkasPerLabel = [];
        foreach ($pengajuan->berkas as $b) {
            $berkasPerLabel[$b->label][] = $b;
        }

        $fieldDef = config('surat.field_tambahan', []);
        $cekFields = array_filter(array_map('trim', explode(',', (string)$pengajuan->jenisSurat->field_relevan)));

        return view('mahasiswa.pengajuan.revisi', compact(
            'pengajuan', 'revisiAktif', 'persyaratan', 'berkasPerLabel', 'fieldDef', 'cekFields'
        ));
    }

    /**
     * Kirim ulang pengajuan hasil revisi (Data Surat dan/atau Berkas)
     */
    public function resubmit(ResubmitPengajuanRequest $request, $id, BerkasUploadService $uploadService)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuan = Pengajuan::with(['jenisSurat', 'berkas', 'anggota'])
            ->where('id', $id)
            ->where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'PERLU_REVISI')
            ->firstOrFail();

        $uploadedFiles = $request->file('berkas');
        $hasFiles = !empty($uploadedFiles);

        $hasil = null;
        if ($hasFiles) {
            $hasil = $uploadService->collectFiles($pengajuan->jenisSurat, $pengajuan->keperluan, $uploadedFiles, true);
            if (!empty($hasil['errors'])) {
                return back()->with('error', 'Lengkapi dulu: ' . implode(' ', $hasil['errors']));
            }
        }

        // Kumpulkan data teks perbaikan surat
        $dataUpdate = [];
        $allowedFields = [
            'keperluan', 'tujuan_surat', 'keterangan', 'mata_kuliah', 'kelas',
            'dosen_pengampu', 'lokasi_kegiatan', 'alamat_kegiatan', 'tanggal_mulai',
            'tanggal_selesai', 'judul_skripsi', 'judul_kegiatan', 'pembimbing_1',
            'pembimbing_2', 'semester', 'semester_jenis', 'alamat', 'nama_beasiswa',
            'tanggal_munaqosah', 'tanggal_yudisium',
        ];

        foreach ($allowedFields as $field) {
            if ($request->has($field)) {
                $dataUpdate[$field] = $request->input($field);
            }
        }

        // Validasi: Cegah pengajuan ulang tanpa melakukan perubahan apapun
        $revisiAktif = Revisi::where('pengajuan_id', $pengajuan->id)
            ->whereNull('resolved_at')
            ->latest()
            ->first();

        $tipeRevisi = strtoupper($revisiAktif->tipe_revisi ?? 'SEMUA');
        $hasNewFiles = $hasFiles && !empty($hasil['valid']);

        $dataChanged = false;
        foreach ($dataUpdate as $field => $val) {
            $oldVal = $pengajuan->getRawOriginal($field) ?? $pengajuan->$field;
            if ($oldVal instanceof \Carbon\Carbon || $oldVal instanceof \DateTimeInterface) {
                $oldValStr = $oldVal->format('Y-m-d');
            } else {
                $oldValStr = (string)$oldVal;
            }
            $newValStr = (string)$val;
            if (trim($oldValStr) !== trim($newValStr)) {
                $dataChanged = true;
                break;
            }
        }

        // Cek perubahan anggota jika ada
        if (!$dataChanged && $request->has('anggota') && is_array($request->input('anggota'))) {
            $oldAnggota = $pengajuan->anggota->map(fn($a) => ['nama' => trim($a->nama), 'nim' => trim($a->nim)])->toArray();
            $newAnggota = [];
            foreach ($request->input('anggota') as $item) {
                $nMhs = trim((string)($item['nama'] ?? ''));
                $nNim = trim((string)($item['nim'] ?? ''));
                if ($nMhs !== '' || $nNim !== '') {
                    $newAnggota[] = ['nama' => $nMhs, 'nim' => $nNim];
                }
            }
            if ($oldAnggota !== $newAnggota) {
                $dataChanged = true;
            }
        }

        if ($tipeRevisi === 'BERKAS') {
            if (!$hasNewFiles) {
                return back()->withInput()->with('error', 'Admin meminta revisi Berkas Dokumen. Silakan unggah minimal satu berkas perbaikan sebelum mengirim kembali.');
            }
        } elseif ($tipeRevisi === 'DATA') {
            if (!$dataChanged) {
                return back()->withInput()->with('error', 'Admin meminta revisi Data Surat. Anda belum melakukan perubahan data apapun. Silakan periksa dan perbaiki data yang diminta sebelum mengirim.');
            }
        } else {
            // Tipe SEMUA (Data & Berkas)
            $adaBerkasTidakValid = $pengajuan->berkas()->where('status', 'TIDAK_VALID')->exists();
            if ($adaBerkasTidakValid && !$hasNewFiles) {
                return back()->withInput()->with('error', 'Admin meminta revisi berkas dokumen (terdapat berkas yang tidak valid). Silakan unggah berkas pengganti yang diminta.');
            }
            if (!$hasNewFiles && !$dataChanged) {
                return back()->withInput()->with('error', 'Anda belum melakukan perbaikan data maupun berkas. Silakan periksa kembali catatan revisi dari admin dan lakukan perbaikan sebelum mengirim.');
            }
        }

        DB::transaction(function () use ($pengajuan, $hasil, $hasFiles, $uploadService, $dataUpdate, $request) {
            // Update berkas dokumen jika ada yang diunggah ulang
            if ($hasFiles && !empty($hasil['valid'])) {
                $uploadService->replaceFilesByLabel($pengajuan->id, $hasil['valid']);
            }

            // Update data surat jika ada perubahan data
            if (!empty($dataUpdate)) {
                $pengajuan->update($dataUpdate);
            }

            // Update anggota observasi / kelompok jika ada input anggota
            if ($request->has('anggota') && is_array($request->input('anggota'))) {
                $pengajuan->anggota()->delete();
                $urutan = 1;
                foreach ($request->input('anggota') as $item) {
                    $namaMhs = trim((string)($item['nama'] ?? ''));
                    $nimMhs  = trim((string)($item['nim'] ?? ''));
                    $prodiMhs = trim((string)($item['prodi'] ?? ''));
                    if ($namaMhs !== '' || $nimMhs !== '') {
                        PengajuanAnggota::create([
                            'pengajuan_id' => $pengajuan->id,
                            'urutan'       => $urutan++,
                            'nama'         => $namaMhs,
                            'nim'          => $nimMhs,
                            'prodi'        => $prodiMhs ?: ($pengajuan->mahasiswa->program_studi ?? null),
                        ]);
                    }
                }
            }

            // Update status menjadi SEDANG_DIVERIFIKASI
            $pengajuan->update(['status' => 'SEDANG_DIVERIFIKASI']);

            // Selesaikan revisi aktif
            Revisi::where('pengajuan_id', $pengajuan->id)
                ->whereNull('resolved_at')
                ->update(['resolved_at' => now()]);

            $catatanLog = 'Pengajuan diperbaiki dan dikirim ulang oleh mahasiswa';
            if ($hasFiles && !empty($dataUpdate)) {
                $catatanLog .= ' (Data Surat & Berkas diperbarui)';
            } elseif ($hasFiles) {
                $catatanLog .= ' (Berkas Dokumen diperbarui)';
            } elseif (!empty($dataUpdate)) {
                $catatanLog .= ' (Data Surat diperbarui)';
            }

            StatusLog::create([
                'pengajuan_id' => $pengajuan->id,
                'status'       => 'SEDANG_DIVERIFIKASI',
                'catatan'      => $catatanLog,
                'created_at'   => now(),
            ]);
        });

        return redirect()->route('mahasiswa.pengajuan.show', $pengajuan->id)
            ->with('success', 'Perbaikan pengajuan (Data Surat & Berkas) berhasil dikirim.');
    }

    /**
     * Unduh template lembar persetujuan terisi data mahasiswa
     */
    public function downloadTemplate(string $jenis)
    {
        $periode = Pengaturan::get('periode_cuti_aktif', '1');
        if ($periode === '0') {
            return back()->with('error', 'Layanan pengunduhan lembar persetujuan sedang ditutup sesuai Kalender Akademik.');
        }

        $mahasiswa = Auth::user()->mahasiswa;
        $pejabatDekan = SuratService::getPejabat('DEKAN');
        $dekan = (object) [
            'nama' => $pejabatDekan['nama'] ?? 'Dr. H. Saifuddin, M.Ag',
            'nip'  => $pejabatDekan['nip']  ?? '197201072003121001',
        ];
        $logo = SuratService::logoUrl();
        $kop = SuratService::getKop();
        $kopNama = array_filter(array_map('trim', explode("\n", $kop['nama'])));
        $kopAlamat = array_filter(array_map('trim', explode("\n", $kop['alamat'])));
        $alasan = strip_tags(trim((string)request()->input('alasan', '')));

        // Ambil data Dosen Pembimbing Akademik dari profil mahasiswa
        $dosenPa = (object) [
            'nama' => $mahasiswa->nama_dosen_pa ?? null,
            'nip'  => $mahasiswa->nip_dosen_pa ?? null,
        ];

        if ($jenis === 'cuti') {
            return view('cetak.lembar-persetujuan-cuti', compact('mahasiswa', 'dekan', 'logo', 'kop', 'kopNama', 'kopAlamat', 'alasan', 'dosenPa'));
        } elseif ($jenis === 'aktif' || $jenis === 'aktif-kuliah') {
            return view('cetak.lembar-persetujuan-aktif', compact('mahasiswa', 'dekan', 'logo', 'kop', 'kopNama', 'kopAlamat', 'alasan', 'dosenPa'));
        } elseif ($jenis === 'mutasi') {
            return view('cetak.lembar-persetujuan-mutasi', compact('mahasiswa', 'dekan', 'logo', 'kop', 'kopNama', 'kopAlamat', 'alasan', 'dosenPa'));
        }

        abort(404);
    }
}
