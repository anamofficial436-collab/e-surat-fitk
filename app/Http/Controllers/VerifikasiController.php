<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Services\SuratService;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    /**
     * Halaman Publik Verifikasi Keaslian Surat
     */
    public function show($kode)
    {
        $surat = Surat::with(['pengajuan.mahasiswa', 'pengajuan.jenisSurat', 'pejabat'])
            ->where('qr_kode', $kode)
            ->first();

        $logoUrl = SuratService::logoUrl();

        return view('verifikasi', compact('surat', 'kode', 'logoUrl'));
    }
}
