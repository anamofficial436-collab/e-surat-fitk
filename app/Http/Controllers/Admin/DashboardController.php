<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengajuan;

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

        $terbaru = Pengajuan::with(['mahasiswa', 'jenisSurat'])
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $bars = [
            ['label' => 'Baru', 'value' => $stats['baru'], 'color' => '#9ca3af'],
            ['label' => 'Verifikasi', 'value' => $stats['verifikasi'], 'color' => '#3b82f6'],
            ['label' => 'Revisi', 'value' => $stats['revisi'], 'color' => '#f97316'],
            ['label' => 'Disetujui', 'value' => $stats['disetujui'], 'color' => '#2f7d5e'],
            ['label' => 'Selesai', 'value' => $stats['selesai'], 'color' => '#15342a'],
        ];

        $maxVal = max(1, ...array_column($bars, 'value'));

        return view('admin.dashboard', compact('user', 'stats', 'terbaru', 'bars', 'maxVal'));
    }
}
