<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pejabat;
use App\Models\Pengaturan;
use App\Services\SuratService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class PengaturanController extends Controller
{
    public function index()
    {
        $logoUrl = SuratService::logoUrl();
        $logoCustom = false;
        foreach (['logo.png', 'logo.jpg', 'logo.jpeg'] as $f) {
            if (File::exists(public_path('uploads/' . $f))) {
                $logoCustom = true;
                break;
            }
        }

        $kop = SuratService::getKop();
        $kopNama = $kop['nama'];
        $kopAlamat = $kop['alamat'];

        // Ambil daftar pejabat dari database
        $pejabatList = Pejabat::orderByDesc('aktif')->orderBy('id')->get();

        // Status periode akademik 3 jenis surat mandiri
        $periodeCuti = Pengaturan::get('periode_cuti_aktif', '1');
        $periodeAktif = Pengaturan::get('periode_aktif_kembali', '1');
        $periodeMutasi = Pengaturan::get('periode_mutasi', '1');
        $periodeAkademik = $periodeCuti;

        return view('admin.pengaturan.index', compact(
            'logoUrl', 'logoCustom', 'kopNama', 'kopAlamat',
            'pejabatList', 'periodeAkademik', 'periodeCuti', 'periodeAktif', 'periodeMutasi'
        ));
    }

    public function update(Request $request)
    {
        // 0. Toggle Periode Mandiri 3 Jenis Surat
        if ($request->has('toggle_periode_cuti')) {
            $current = Pengaturan::get('periode_cuti_aktif', '1');
            $newVal = ($current === '1' || $current === null) ? '0' : '1';
            Pengaturan::set('periode_cuti_aktif', $newVal);
            $statusText = $newVal === '1' ? 'DIBUKA' : 'DITUTUP';
            return back()->with('success', "Periode Layanan SK Cuti Akademik berhasil {$statusText}.");
        }

        if ($request->has('toggle_periode_aktif')) {
            $current = Pengaturan::get('periode_aktif_kembali', '1');
            $newVal = ($current === '1' || $current === null) ? '0' : '1';
            Pengaturan::set('periode_aktif_kembali', $newVal);
            $statusText = $newVal === '1' ? 'DIBUKA' : 'DITUTUP';
            return back()->with('success', "Periode Layanan SK Aktif Kembali berhasil {$statusText}.");
        }

        if ($request->has('toggle_periode_mutasi')) {
            $current = Pengaturan::get('periode_mutasi', '1');
            $newVal = ($current === '1' || $current === null) ? '0' : '1';
            Pengaturan::set('periode_mutasi', $newVal);
            $statusText = $newVal === '1' ? 'DIBUKA' : 'DITUTUP';
            return back()->with('success', "Periode Layanan Mutasi / Surat Pengantar berhasil {$statusText}.");
        }

        // Toggle Periode Akademik Keseluruhan (Legacy)
        if ($request->has('toggle_periode_akademik')) {
            $current = Pengaturan::get('periode_cuti_aktif', '1');
            $newVal = ($current === '1' || $current === null) ? '0' : '1';
            Pengaturan::set('periode_cuti_aktif', $newVal);
            Pengaturan::set('periode_aktif_kembali', $newVal);
            Pengaturan::set('periode_mutasi', $newVal);
            $statusText = $newVal === '1' ? 'DIBUKA' : 'DITUTUP';
            return back()->with('success', "Periode Layanan Akademik berhasil {$statusText}.");
        }
        // 1. Update Kop Surat
        if ($request->has('nama_kampus')) {
            $request->validate([
                'nama_kampus' => ['required', 'string'],
                'alamat_kampus' => ['required', 'string'],
            ]);
            Pengaturan::set('kop_nama_kampus', trim($request->nama_kampus));
            Pengaturan::set('kop_alamat_kampus', trim($request->alamat_kampus));
            return back()->with('success', 'Teks kop surat berhasil disimpan.');
        }

        // 2. Update Pejabat Penandatangan
        if ($request->has('DEKAN_nama')) {
            foreach (['nama', 'nip', 'pangkat', 'jabatan', 'alamat', 'email'] as $f) {
                if ($request->has('DEKAN_' . $f)) {
                    Pengaturan::set('pejabat_dekan_' . $f, trim($request->input('DEKAN_' . $f)));
                }
            }
            foreach (['nama', 'nip', 'jabatan'] as $f) {
                if ($request->has('WADEK1_' . $f)) {
                    Pengaturan::set('pejabat_wadek1_' . $f, trim($request->input('WADEK1_' . $f)));
                }
            }
            return back()->with('success', 'Data pejabat penandatangan berhasil disimpan.');
        }

        // 3. Update Format Nomor Surat
        if ($request->has('format_nomor_surat')) {
            $request->validate([
                'format_nomor_surat' => ['required', 'string'],
            ]);
            Pengaturan::set('format_nomor_surat', trim($request->format_nomor_surat));
            return back()->with('success', 'Format nomor surat berhasil disimpan.');
        }

        return back();
    }

    public function uploadLogo(Request $request)
    {
        $request->validate([
            'logo' => ['required', 'file', 'mimes:png,jpg,jpeg', 'max:2048'],
        ], [
            'logo.required' => 'Pilih file logo terlebih dahulu.',
            'logo.mimes' => 'Format logo harus PNG atau JPG.',
            'logo.max' => 'Ukuran logo maksimal 2MB.',
        ]);

        $uploadDir = public_path('uploads');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true, true);
        }

        // Hapus logo lama
        foreach (['logo.png', 'logo.jpg', 'logo.jpeg'] as $old) {
            if (File::exists($uploadDir . '/' . $old)) {
                File::delete($uploadDir . '/' . $old);
            }
        }

        $file = $request->file('logo');
        $ext = strtolower($file->extension() ?: 'png');
        $file->move($uploadDir, 'logo.' . $ext);

        return back()->with('success', 'Logo kop surat berhasil disimpan.');
    }
}
