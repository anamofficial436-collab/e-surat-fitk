<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\Prodi;
use App\Models\ProgramStudi;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total'          => Pengajuan::count(),
            'baru'           => Pengajuan::where('status', 'DIAJUKAN')->count(),
            'verifikasi'     => Pengajuan::where('status', 'SEDANG_DIVERIFIKASI')->count(),
            'perlu_tindakan' => Pengajuan::whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI'])->count(),
            'revisi'         => Pengajuan::where('status', 'PERLU_REVISI')->count(),
            'disetujui'      => Pengajuan::whereIn('status', ['DISETUJUI', 'PENOMORAN'])->count(),
            'selesai'        => Pengajuan::where('status', 'SELESAI')->count(),
        ];

        // Pengajuan terbaru TANPA status SELESAI — yang selesai hanya tampil di Surat Diterbitkan
        $terbaru = Pengajuan::with(['mahasiswa.prodi', 'jenisSurat'])
            ->where('status', '!=', 'SELESAI')
            ->orderBy('created_at', 'desc')
            ->limit(12)
            ->get();

        // Statistik per Jurusan / Program Studi FITK
        $prodis = Prodi::all()->keyBy('id');

        $prodiList = ProgramStudi::where('aktif', true)
            ->orderBy('nama', 'asc')
            ->get()
            ->map(function ($prodi) use ($prodis) {
                $matchingProdi = $prodis->get($prodi->id) ?? Prodi::where('nama_prodi', $prodi->nama)->first();
                $prodiId = $matchingProdi ? $matchingProdi->id : $prodi->id;

                $prodi->mahasiswa_count = Mahasiswa::where('prodi_id', $prodiId)->count();

                // Hitung pengajuan BELUM selesai per jurusan (untuk notif di tab)
                $pengajuanBase = Pengajuan::where('status', '!=', 'SELESAI')
                    ->whereHas('mahasiswa', function ($m) use ($prodiId) {
                        $m->where('prodi_id', $prodiId);
                    });

                $prodi->pengajuan_count = (clone $pengajuanBase)->count();
                $prodi->pending_count   = (clone $pengajuanBase)->whereIn('status', ['DIAJUKAN', 'SEDANG_DIVERIFIKASI'])->count();

                // Singkatan / Kode resmi jurusan
                if (preg_match('/\(([^)]+)\)/', $prodi->nama, $matches)) {
                    $prodi->kode = $matches[1];
                } elseif ($matchingProdi && !empty($matchingProdi->kode_prodi) && !str_contains($matchingProdi->kode_prodi, '_TEST')) {
                    $prodi->kode = $matchingProdi->kode_prodi;
                } else {
                    $clean = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $prodi->nama));
                    $prodi->kode = strtoupper(substr($clean, 0, 4));
                }

                $prodi->nama_bersih = trim(preg_replace('/\s*\([^)]*\)\s*$/', '', $prodi->nama));

                return $prodi;
            });

        return view('admin.dashboard', compact(
            'user', 'stats', 'terbaru', 'prodiList'
        ));
    }
}
