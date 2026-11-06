<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;
use App\Models\Pengaturan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Data mahasiswa tidak ditemukan.');
        }

        $pengajuanQuery = Pengajuan::where('mahasiswa_id', $mahasiswa->id);

        $stats = [
            'total'           => (clone $pengajuanQuery)->count(),
            'sedang_diproses' => (clone $pengajuanQuery)->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI', 'DISETUJUI', 'PENOMORAN'])->count(),
            'perlu_revisi'    => (clone $pengajuanQuery)->where('status', 'PERLU_REVISI')->count(),
            'selesai'         => (clone $pengajuanQuery)->where('status', 'SELESAI')->count(),
        ];

        $pengajuanTerbaru = (clone $pengajuanQuery)
            ->with('jenisSurat')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Status 3 kontrol periode mandiri
        $periodeCuti   = Pengaturan::get('periode_cuti_aktif', '1') !== '0';
        $periodeMutasi = Pengaturan::get('periode_mutasi', '1') !== '0';
        $periodeAktif  = Pengaturan::get('periode_aktif_kembali', '1') !== '0';

        return view('mahasiswa.dashboard', compact(
            'user', 'mahasiswa', 'stats', 'pengajuanTerbaru',
            'periodeCuti', 'periodeMutasi', 'periodeAktif'
        ));
    }
}
