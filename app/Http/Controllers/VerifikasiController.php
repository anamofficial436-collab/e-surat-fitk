<?php

namespace App\Http\Controllers;

use App\Models\Surat;
use App\Services\SuratService;
use Illuminate\Http\Request;

class VerifikasiController extends Controller
{
    /**
     * Penelusuran Surat Berdasarkan Token / Nomor Surat dari Form Widget
     */
    public function cekToken(Request $request)
    {
        $token = trim($request->input('token', ''));

        if (!$token) {
            return redirect()->back()->with('error', 'Silakan masukkan kode token atau nomor surat.');
        }

        return redirect()->route('verifikasi', ['kode' => $token]);
    }

    /**
     * Halaman Publik Verifikasi Keaslian Surat (Scan QR Code / Cek Token)
     */
    public function show($kode)
    {
        $cleanKode = trim($kode);

        $surat = Surat::with(['pengajuan.mahasiswa', 'pengajuan.jenisSurat', 'pejabat', 'penandatangan'])
            ->where('qr_kode', $cleanKode)
            ->orWhere('qr_code_hash', $cleanKode)
            ->orWhere('nomor_surat', $cleanKode)
            ->first();

        // Ambil data pejabat penandatangan resmi dokumen (bukan akun admin operator)
        $pejabatInfo = null;
        if ($surat) {
            $penandatanganKode = $surat->pengajuan?->jenisSurat?->penandatangan ?? 'DEKAN';
            $defaultPejabat = SuratService::getPejabat($penandatanganKode);

            // Prioritaskan model Penandatangan resmi atau master Pejabat FITK
            $penandatanganModel = $surat->penandatangan;
            $nama = $penandatanganModel?->nama ?? $defaultPejabat['nama'] ?? 'Dr. H. Saifuddin, M.Ag';
            $nip = $penandatanganModel?->nip ?? $defaultPejabat['nip'] ?? '197201072003121001';
            $rawJabatan = $penandatanganModel?->jabatan ?? $defaultPejabat['jabatan'] ?? 'Dekan';

            // Normalisasi penamaan jabatan: pastikan Dekan tampil dengan nama fakultas lengkap
            if (strcasecmp(trim($rawJabatan), 'Dekan') === 0 || strtoupper((string)$penandatanganKode) === 'DEKAN') {
                $jabatan = 'Dekan Fakultas Ilmu Tarbiyah dan Keguruan';
            } else {
                $jabatan = $rawJabatan;
            }

            $pejabatInfo = [
                'nama'    => $nama,
                'nip'     => $nip,
                'jabatan' => $jabatan,
                'kode'    => strtoupper((string)$penandatanganKode),
            ];
        }

        $logoUrl = SuratService::logoUrl();

        return view('verifikasi', compact('surat', 'kode', 'logoUrl', 'pejabatInfo'));
    }
}
