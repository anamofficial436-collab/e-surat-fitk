<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BerkasPengajuan;
use App\Models\JenisSurat;
use App\Models\Pengajuan;
use App\Models\ProgramStudi;
use App\Models\Revisi;
use App\Models\StatusLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengajuanController extends Controller
{
    /**
     * Daftar Pengajuan Masuk Admin dengan pencarian, filter, dan pagination
     */
    public function index(Request $request)
    {
        $q = trim((string)$request->input('q', ''));
        $status = $request->input('status', '');
        $jenis = $request->input('jenis', '');
        $jurusan = $request->input('jurusan', '');
        $periode = $request->input('periode', '');
        $kategori = $request->input('kategori', '');

        $query = Pengajuan::with(['mahasiswa', 'jenisSurat']);

        if ($kategori === 'persetujuan') {
            $query->whereHas('jenisSurat', function ($j) {
                $j->where('nama', 'like', '%cuti%')
                  ->orWhere('nama', 'like', '%aktif%')
                  ->orWhere('nama', 'like', '%mutasi%')
                  ->orWhere('nama', 'like', '%keluar%');
            });
        }

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('nomor_pengajuan', 'like', "%{$q}%")
                  ->orWhereHas('mahasiswa', function ($m) use ($q) {
                      $m->where('nama_lengkap', 'like', "%{$q}%")
                        ->orWhere('nim', 'like', "%{$q}%");
                  });
            });
        }

        if ($status !== '' && $status !== null) {
            if ($status === 'DIAJUKAN_DIPROSES') {
                $query->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI']);
            } else {
                $query->where('status', $status);
            }
        } else {
            // Secara default, pengajuan yang sudah SELESAI tidak ditampilkan di Pengajuan Masuk
            // Surat yang selesai hanya tampil di menu Surat Diterbitkan
            $query->where('status', '!=', 'SELESAI');
        }

        if ($jenis !== '' && $jenis !== null) {
            $query->where('jenis_surat_id', $jenis);
        }

        if ($jurusan !== '' && $jurusan !== null) {
            $cleanJurusan = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $jurusan));
            $query->whereHas('mahasiswa', function ($m) use ($jurusan, $cleanJurusan) {
                $m->whereHas('prodi', function ($p) use ($jurusan, $cleanJurusan) {
                    $p->where('nama_prodi', $jurusan)
                      ->orWhere('nama_prodi', 'like', "%{$cleanJurusan}%")
                      ->orWhere('kode_prodi', $jurusan);
                });
            });
        }

        if ($periode === 'hari_ini') {
            $query->whereDate('created_at', now()->toDateString());
        } elseif ($periode === 'bulan_ini') {
            $query->whereYear('created_at', now()->year)
                  ->whereMonth('created_at', now()->month);
        }

        $totalCount = (clone $query)->count();
        $rows = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        $jenisSuratList = JenisSurat::where('aktif', true)->orderBy('urutan')->orderBy('id')->get();
        $prodiList = ProgramStudi::where('aktif', true)->orderBy('nama')->get();

        return view('admin.pengajuan.index', compact(
            'rows', 'totalCount', 'jenisSuratList', 'prodiList',
            'q', 'status', 'jenis', 'jurusan', 'periode', 'kategori'
        ));
    }

    /**
     * Detail Pengajuan Sisi Admin
     */
    public function show($id)
    {
        $pengajuan = Pengajuan::with([
            'mahasiswa', 'jenisSurat', 'anggota', 'berkas', 'revisi.admin', 'statusLogs', 'surat'
        ])->findOrFail($id);

        $berkasBermasalah = $pengajuan->berkas->where('status', '!=', 'VALID')->count();
        $semuaBerkasValid = $berkasBermasalah === 0;
        $isBerkasLocked = $pengajuan->isBerkasLocked();
        $revisiTerbaru = $pengajuan->revisi->sortByDesc('created_at')->first();

        return view('admin.pengajuan.show', compact(
            'pengajuan', 'berkasBermasalah', 'semuaBerkasValid', 'isBerkasLocked', 'revisiTerbaru'
        ));
    }

    /**
     * KOREKSI 1: Menandai Berkas Valid / Tidak Valid
     * Ditolak di server jika pengajuan sudah DISETUJUI, PENOMORAN, atau SELESAI
     */
    public function tandaiBerkas(Request $request, $id)
    {
        $request->validate([
            'berkas_id' => ['required', 'integer', 'exists:berkas_pengajuan,id'],
            'status' => ['required', 'in:VALID,TIDAK_VALID'],
        ]);

        $pengajuan = Pengajuan::findOrFail($id);

        // KOREKSI 1: Tolak perubahan status berkas setelah pengajuan disetujui
        if ($pengajuan->isBerkasLocked()) {
            return back()->with('error', 'Pengajuan sudah disetujui, status berkas tidak dapat diubah.');
        }

        $berkas = BerkasPengajuan::where('id', $request->berkas_id)
            ->where('pengajuan_id', $pengajuan->id)
            ->firstOrFail();

        $berkas->update(['status' => $request->status]);

        $msg = $request->status === 'VALID' ? 'Berkas ditandai valid.' : 'Berkas ditandai tidak valid.';
        return back()->with('success', $msg);
    }

    /**
     * Aturan Bisnis 1: Menyetujui Pengajuan
     * Hanya boleh dari DIAJUKAN/SEDANG_DIVERIFIKASI dan SEMUA berkas harus VALID
     */
    public function setujui(Request $request, $id)
    {
        $pengajuan = Pengajuan::with('berkas')->findOrFail($id);
        $user = Auth::user();
        $admin = $user->admin;

        if (!in_array($pengajuan->status, ['DIAJUKAN', 'SEDANG_DIVERIFIKASI'])) {
            return back()->with('error', 'Pengajuan tidak dalam status yang bisa disetujui.');
        }

        $berkasBermasalah = $pengajuan->berkas->where('status', '!=', 'VALID')->count();
        if ($berkasBermasalah > 0) {
            return back()->with('error', "Tidak bisa disetujui — ada {$berkasBermasalah} berkas yang belum ditandai Valid (Tidak Valid/Menunggu). Periksa dan tandai semua berkas Valid dulu, atau kirim revisi ke mahasiswa.");
        }

        DB::transaction(function () use ($pengajuan, $admin, $user) {
            $pengajuan->update([
                'status' => 'DISETUJUI',
                'tanggal_disetujui' => now(),
            ]);

            StatusLog::create([
                'pengajuan_id' => $pengajuan->id,
                'status' => 'DISETUJUI',
                'catatan' => 'Disetujui oleh ' . ($admin->nama ?? $user->nama ?? 'Admin'),
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Pengajuan berhasil disetujui.');
    }

    /**
     * Meminta Revisi ke Mahasiswa:
     * Kini mendukung 3 pilihan revisi:
     * 1. DATA   - Hanya Data Surat yang salah diisi (keperluan, tanggal, judul, dsb)
     * 2. BERKAS - Hanya Berkas Dokumen yang buram / salah
     * 3. SEMUA  - Data Surat & Berkas Dokumen keduanya perlu diperbaiki
     */
    public function ajukanRevisi(Request $request, $id)
    {
        $request->validate([
            'catatan'     => ['required', 'string', 'min:5', 'max:2000'],
            'tipe_revisi' => ['nullable', 'in:DATA,BERKAS,SEMUA'],
        ], [
            'catatan.required' => 'Catatan revisi wajib diisi.',
            'catatan.min'      => 'Catatan revisi minimal 5 karakter.',
            'catatan.max'      => 'Catatan revisi maksimal 2000 karakter.',
        ]);

        $pengajuan = Pengajuan::with('berkas')->findOrFail($id);
        $user = Auth::user();
        $admin = $user->admin;

        $catatan = strip_tags(trim((string)$request->catatan));
        $tipeRevisi = strtoupper($request->input('tipe_revisi', 'SEMUA'));

        DB::transaction(function () use ($pengajuan, $admin, $catatan, $tipeRevisi) {
            $pengajuan->update([
                'status'         => 'PERLU_REVISI',
                'catatan_revisi' => $catatan,
            ]);

            Revisi::create([
                'pengajuan_id' => $pengajuan->id,
                'admin_id'     => $admin ? $admin->id : 1,
                'tipe_revisi'  => $tipeRevisi,
                'catatan'      => $catatan,
                'created_at'   => now(),
            ]);

            $tipeLabel = match ($tipeRevisi) {
                'DATA' => 'Perlu Revisi Data Surat',
                'BERKAS' => 'Perlu Revisi Berkas Dokumen',
                default => 'Perlu Revisi Data & Berkas',
            };

            StatusLog::create([
                'pengajuan_id' => $pengajuan->id,
                'status'       => 'PERLU_REVISI',
                'catatan'      => "{$tipeLabel}: {$catatan}",
                'created_at'   => now(),
            ]);
        });

        return back()->with('success', 'Catatan revisi berhasil dikirim ke mahasiswa.');
    }

    /**
     * Tolak Pengajuan:
     * Mengubah status pengajuan menjadi DITOLAK dengan catatan alasan,
     * sehingga mahasiswa tahu pengajuannya dibatalkan dan dapat mengajukan ulang dari awal.
     */
    public function tolak(Request $request, $id)
    {
        $request->validate([
            'alasan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan.required' => 'Alasan penolakan wajib diisi.',
            'alasan.min'      => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $pengajuan = Pengajuan::findOrFail($id);
        $alasan = strip_tags(trim((string)$request->alasan));

        DB::transaction(function () use ($pengajuan, $alasan) {
            $pengajuan->update([
                'status'         => 'DITOLAK',
                'catatan_revisi' => $alasan,
            ]);

            StatusLog::create([
                'pengajuan_id' => $pengajuan->id,
                'status'       => 'DITOLAK',
                'catatan'      => "Pengajuan ditolak oleh Admin. Alasan: {$alasan}",
                'created_at'   => now(),
            ]);
        });

        return back()->with('success', 'Pengajuan berhasil ditolak.');
    }

    /**
     * Hapus Pengajuan Surat (CRUD Hapus):
     * Hanya bisa menghapus pengajuan yang BELUM selesai/disetujui.
     * Status DISETUJUI, PENOMORAN, dan SELESAI TIDAK BISA dihapus.
     */
    public function destroy($id)
    {
        $pengajuan = Pengajuan::with(['berkas', 'revisi', 'statusLogs', 'anggota', 'surat'])->findOrFail($id);

        // Guard: Tidak bisa menghapus pengajuan yang sudah disetujui atau selesai
        if (in_array($pengajuan->status, ['DISETUJUI', 'PENOMORAN', 'SELESAI'])) {
            return back()->with('error', 'Pengajuan yang sudah disetujui atau selesai tidak dapat dihapus.');
        }

        $nomor = $pengajuan->nomor_pengajuan;

        DB::transaction(function () use ($pengajuan) {
            // Hapus file fisik dokumen pengajuan jika ada
            foreach ($pengajuan->berkas as $b) {
                $filePath = $b->path ?: $b->file_path;
                if ($filePath) {
                    try {
                        \Illuminate\Support\Facades\Storage::disk('public')->delete($filePath);
                    } catch (\Throwable $e) {}
                    try {
                        \Illuminate\Support\Facades\Storage::delete($filePath);
                    } catch (\Throwable $e) {}
                    $fullPublic = public_path($filePath);
                    if (file_exists($fullPublic) && !is_dir($fullPublic)) {
                        @unlink($fullPublic);
                    }
                }
            }

            // Hapus relasi
            $pengajuan->berkas()->delete();
            $pengajuan->revisi()->delete();
            $pengajuan->statusLogs()->delete();
            $pengajuan->anggota()->delete();
            if ($pengajuan->surat) {
                $pengajuan->surat()->delete();
            }

            // Hapus record pengajuan
            $pengajuan->delete();
        });

        return redirect()->route('admin.pengajuan.index')
            ->with('success', "Pengajuan {$nomor} berhasil dihapus dari sistem.");
    }
}
