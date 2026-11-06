<?php

namespace App\Http\Controllers;

use App\Models\BerkasPengajuan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class BerkasController extends Controller
{
    /**
     * Menyajikan berkas privat dengan proteksi hak akses
     */
    public function show($id)
    {
        $berkas = BerkasPengajuan::with('pengajuan')->findOrFail($id);
        $user = Auth::user();

        if (!$user) {
            abort(401);
        }

        // Cek hak akses: admin boleh semua, mahasiswa hanya berkas pengajuan miliknya
        if ($user->isMahasiswa()) {
            if (!$user->mahasiswa || $berkas->pengajuan->mahasiswa_id !== $user->mahasiswa->id) {
                abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk melihat berkas ini.');
            }
        } elseif (!$user->isAdmin()) {
            abort(403);
        }

        $fullPath = storage_path('app/' . $berkas->path);

        if (!File::exists($fullPath)) {
            abort(404, 'File berkas tidak ditemukan di storage server.');
        }

        // Mitigasi Path Traversal: pastikan file berada di dalam direktori storage yang diizinkan
        $realPath = realpath($fullPath);
        $allowedBase = realpath(storage_path('app'));
        if ($realPath === false || !str_starts_with($realPath, $allowedBase)) {
            abort(403, 'Akses file tidak diizinkan.');
        }

        // Sanitasi nama file untuk Content-Disposition (mencegah header injection)
        $safeFileName = preg_replace('/[\r\n"]+/', '', basename((string)$berkas->nama_file ?: 'berkas'));

        return response()->file($realPath, [
            'Content-Type' => $berkas->tipe_file ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . $safeFileName . '"',
        ]);
    }
}
