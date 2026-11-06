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
        }

        if ($jenis !== '' && $jenis !== null) {
            $query->where('jenis_surat_id', $jenis);
        }

        if ($jurusan !== '' && $jurusan !== null) {
            $query->whereHas('mahasiswa', function ($m) use ($jurusan) {
                $m->whereHas('prodi', function ($p) use ($jurusan) {
                    $p->where('nama_prodi', $jurusan);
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
     * Aturan Bisnis 2: Meminta Revisi ke Mahasiswa
     * Ditolak jika semua berkas sudah Valid. Catatan revisi minimal 5 karakter.
     */
    public function ajukanRevisi(Request $request, $id)
    {
        $request->validate([
            'catatan' => ['required', 'string', 'min:5', 'max:2000'],
        ], [
            'catatan.required' => 'Catatan revisi wajib diisi.',
            'catatan.min' => 'Catatan revisi minimal 5 karakter.',
            'catatan.max' => 'Catatan revisi maksimal 2000 karakter.',
        ]);

        $pengajuan = Pengajuan::with('berkas')->findOrFail($id);
        $user = Auth::user();
        $admin = $user->admin;

        // Tolak revisi jika semua berkas yang ada sudah ditandai Valid
        if ($pengajuan->areAllBerkasValid()) {
            return back()->with('error', 'Semua berkas sudah ditandai Valid — tidak perlu mengajukan revisi. Tandai salah satu berkas Tidak Valid dulu kalau memang ada yang perlu diperbaiki.');
        }

        $catatan = strip_tags(trim((string)$request->catatan));

        DB::transaction(function () use ($pengajuan, $admin, $catatan) {
            $pengajuan->update(['status' => 'PERLU_REVISI']);

            Revisi::create([
                'pengajuan_id' => $pengajuan->id,
                'admin_id' => $admin ? $admin->id : 1,
                'catatan' => $catatan,
                'created_at' => now(),
            ]);

            StatusLog::create([
                'pengajuan_id' => $pengajuan->id,
                'status' => 'PERLU_REVISI',
                'catatan' => $catatan,
                'created_at' => now(),
            ]);
        });

        return back()->with('success', 'Catatan revisi berhasil dikirim ke mahasiswa.');
    }
}
