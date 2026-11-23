<?php

namespace App\Http\Controllers;

use App\Models\BerkasPengajuan;
use App\Models\Pengajuan;
use App\Models\Pengaturan;
use App\Models\StatusLog;
use App\Services\SuratService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * LetterRequestController — Pengelolaan Modul 3 Lembar Persetujuan:
 * 1. Unduh / Cetak Draf Lembar Persetujuan (cuti, mutasi, aktif).
 * 2. Unggah kembali dokumen PDF yang telah diotorisasi via DocuSign UIN SSC.
 * 3. Verifikasi lembar persetujuan selesai oleh Staf TU / Admin.
 */
class LetterRequestController extends Controller
{
    /**
     * Unduh / Tampilkan Draf Lembar Persetujuan otomatis terisi data mahasiswa.
     * Rute: GET /persetujuan/draf/{jenis} -> route('letter-request.draft')
     */
    public function downloadDraft(string $jenis)
    {
        $jenisMap = [
            'cuti'         => 'cetak.lembar-persetujuan-cuti',
            'aktif'        => 'cetak.lembar-persetujuan-aktif',
            'aktif-kuliah' => 'cetak.lembar-persetujuan-aktif',
            'mutasi'       => 'cetak.lembar-persetujuan-mutasi',
        ];

        if (!array_key_exists($jenis, $jenisMap)) {
            abort(404, 'Jenis draf lembar persetujuan tidak ditemukan.');
        }

        // Cek jika periode akademik ditutup per jenis surat mandiri
        if ($jenis === 'cuti' && Pengaturan::get('periode_cuti_aktif', '1') === '0') {
            return redirect()->back(fallback: route('mahasiswa.dashboard'))->with('error', 'Layanan Lembar Persetujuan Cuti Kuliah sedang DITUTUP / bukan periode cuti sesuai Kalender Akademik Universitas.');
        }
        if ($jenis === 'aktif' && Pengaturan::get('periode_aktif_kembali', '1') === '0') {
            return redirect()->back(fallback: route('mahasiswa.dashboard'))->with('error', 'Layanan Lembar Persetujuan Aktif Kuliah sedang DITUTUP / bukan periode aktif kuliah sesuai Kalender Akademik Universitas.');
        }
        if ($jenis === 'mutasi' && Pengaturan::get('periode_mutasi', '1') === '0') {
            return redirect()->back(fallback: route('mahasiswa.dashboard'))->with('error', 'Layanan Lembar Persetujuan Mutasi Mahasiswa sedang DITUTUP / bukan periode mutasi sesuai Kalender Akademik Universitas.');
        }

        $user = Auth::user();
        $mahasiswa = null;

        if ($user && $user->isMahasiswa()) {
            $mahasiswa = $user->mahasiswa;
        }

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

        // Validasi tambahan: SK Aktif Kuliah wajib ada keterangan cuti
        if (in_array($jenis, ['aktif', 'aktif-kuliah'])) {
            $semesterCutiQ = trim((string)request()->input('semester_cuti', ''));
            if (empty($semesterCutiQ)) {
                return redirect()->back(fallback: route('mahasiswa.pengajuan.create'))
                    ->with('error', 'Mohon pilih atau isi terlebih dahulu Semester Cuti sebelum mengunduh Lembar Persetujuan Aktif Kuliah.');
            }
        }

        // Validasi tambahan: Lembar Mutasi wajib ada nama perguruan tinggi tujuan
        if ($jenis === 'mutasi') {
            $namaPtQ = trim((string)request()->input('nama_pt', ''));
            if (empty($namaPtQ)) {
                return redirect()->back(fallback: route('mahasiswa.pengajuan.create'))
                    ->with('error', 'Mohon isi terlebih dahulu Nama Perguruan Tinggi Tujuan sebelum mengunduh Lembar Persetujuan Mutasi.');
            }
        }

        // Ambil data Dosen Pembimbing Akademik dari profil mahasiswa
        $dosenPa = (object) [
            'nama' => $mahasiswa?->nama_dosen_pa ?? null,
            'nip'  => $mahasiswa?->nip_dosen_pa ?? null,
        ];

        // Ketua Jurusan / Kaprodi: jika tidak ada di API, biarkan kosong (null)
        $kaprodi = null;

        return view($jenisMap[$jenis], compact('mahasiswa', 'dekan', 'logo', 'kop', 'kopNama', 'kopAlamat', 'user', 'alasan', 'dosenPa', 'kaprodi'));
    }

    /**
     * Form & proses unggah kembali dokumen PDF yang telah diotorisasi via DocuSign UIN SSC.
     * Rute: POST /pengajuan/{id}/reupload-docusign -> route('letter-request.reupload')
     */
    public function reuploadDocusign(Request $request, $id)
    {
        $user = Auth::user();
        $pengajuan = Pengajuan::findOrFail($id);

        // Hanya pemilik pengajuan atau admin yang dapat mengunggah
        if ($user && $user->isMahasiswa() && $pengajuan->mahasiswa_id !== $user->mahasiswa?->id) {
            abort(403, 'Anda tidak memiliki hak akses ke pengajuan ini.');
        }

        $request->validate([
            'berkas_docusign' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ], [
            'berkas_docusign.required' => 'File PDF ber-TTD DocuSign wajib diunggah.',
            'berkas_docusign.mimes'    => 'Format file harus berupa PDF.',
            'berkas_docusign.max'      => 'Ukuran file PDF maksimal 5MB.',
        ]);

        $file = $request->file('berkas_docusign');
        $namaFileAsli = strip_tags(basename($file->getClientOriginalName()));
        $ekstensi = strtolower($file->extension() ?: 'pdf');
        $mime = $file->getMimeType() ?: 'application/pdf';
        $ukuran = $file->getSize();

        $path = $file->store('berkas_pengajuan/' . date('Y/m'), 'private');

        DB::transaction(function () use ($pengajuan, $path, $namaFileAsli, $ekstensi, $mime, $ukuran) {
            // Cari berkas lembar persetujuan yang sudah ada, atau buat baru
            $berkasPersetujuan = $pengajuan->berkas()
                ->where(function ($q) {
                    $q->where('nama_file', 'like', '%Persetujuan%')
                      ->orWhere('nama_file', 'like', '%DocuSign%')
                      ->orWhere('file_nama_asli', 'like', '%Persetujuan%')
                      ->orWhere('file_nama_asli', 'like', '%DocuSign%')
                      ->orWhere('label', 'like', '%Persetujuan%')
                      ->orWhere('label', 'like', '%DocuSign%');
                })->first();

            if ($berkasPersetujuan) {
                $oldPath = $berkasPersetujuan->path ?: $berkasPersetujuan->file_path;
                if ($oldPath && Storage::disk('private')->exists($oldPath)) {
                    Storage::disk('private')->delete($oldPath);
                }

                $berkasPersetujuan->update([
                    'path'           => $path,
                    'file_path'      => $path,
                    'nama_file'      => $namaFileAsli,
                    'file_nama_asli' => $namaFileAsli,
                    'tipe_file'      => $mime,
                    'ukuran_bytes'   => $ukuran,
                    'status'         => 'MENUNGGU',
                    'is_valid'       => null,
                    'catatan'        => 'Berkas terotorisasi via DocuSign UIN SSC telah diunggah kembali.',
                    'uploaded_at'    => now(),
                ]);
            } else {
                $pengajuan->berkas()->create([
                    'persyaratan_surat_id' => null,
                    'label'                => 'Lembar Persetujuan Ber-TTD DocuSign',
                    'nama_file'            => $namaFileAsli,
                    'file_nama_asli'       => $namaFileAsli,
                    'path'                 => $path,
                    'file_path'            => $path,
                    'tipe_file'            => $mime,
                    'ukuran_bytes'         => $ukuran,
                    'status'               => 'MENUNGGU',
                    'is_valid'             => null,
                    'catatan'              => 'Berkas terotorisasi via DocuSign UIN SSC.',
                    'uploaded_at'          => now(),
                ]);
            }

            StatusLog::create([
                'pengajuan_id' => $pengajuan->id,
                'status'       => $pengajuan->status,
                'catatan'      => 'Mahasiswa mengunggah kembali Lembar Persetujuan DocuSign.',
                'created_at'   => now(),
            ]);
        });

        return redirect()->back()->with('success', 'Dokumen ber-TTD DocuSign UIN SSC berhasil diunggah kembali.');
    }

    /**
     * Staf TU / Admin: Verifikasi berkas lembar persetujuan langsung menjadi 'Selesai'.
     * Rute: POST /admin/pengajuan/{id}/verifikasi-selesai -> route('letter-request.verifikasi-selesai')
     */
    public function verifikasiSelesai(Request $request, $id)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Hanya Staf TU / Admin yang berhak memverifikasi.');
        }

        $pengajuan = Pengajuan::with('berkas')->findOrFail($id);

        DB::transaction(function () use ($pengajuan, $user, $request) {
            foreach ($pengajuan->berkas as $b) {
                $b->update([
                    'status'   => 'VALID',
                    'is_valid' => 1,
                ]);
            }

            $pengajuan->status = 'SELESAI';
            $pengajuan->save();

            StatusLog::create([
                'pengajuan_id' => $pengajuan->id,
                'status'       => 'SELESAI',
                'catatan'      => $request->input('catatan', 'Verifikasi Lembar Persetujuan selesai oleh Staf Tata Usaha.'),
                'created_at'   => now(),
            ]);
        });

        return redirect()->back()->with('success', 'Pengajuan lembar persetujuan berhasil diverifikasi dan diselesaikan.');
    }
}

