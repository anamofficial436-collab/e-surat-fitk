<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Pengajuan;
use App\Models\Surat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403, 'Akses khusus staf TU / Admin.');
        }

        $admin = $user->admin ?? Admin::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama'           => $user->name ?: 'Admin TU FITK',
                'jabatan'        => 'Staf Tata Usaha FITK',
                'is_super_admin' => $user->isSuperAdmin(),
            ]
        );

        $stats = [
            'total_pengajuan' => Pengajuan::count(),
            'perlu_revisi'    => Pengajuan::where('status', 'PERLU_REVISI')->count(),
            'surat_terbit'    => Surat::count(),
        ];

        return view('admin.profil', compact('admin', 'user', 'stats'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'nama'    => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
        ]);

        $admin = $user->admin ?? Admin::firstOrCreate(['user_id' => $user->id]);
        $admin->update([
            'nama'    => trim($request->nama),
            'jabatan' => trim($request->jabatan) ?: null,
        ]);

        $user->update([
            'name' => trim($request->nama),
        ]);

        return back()->with('success', 'Profil admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        if (!$user || !$user->isAdmin()) {
            abort(403);
        }

        $request->validate([
            'current_password' => ['required', 'string'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required'         => 'Kata sandi baru wajib diisi.',
            'password.min'              => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed'        => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Kata sandi saat ini yang Anda masukkan salah.');
        }

        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Kata sandi berhasil diperbarui.');
    }
}
