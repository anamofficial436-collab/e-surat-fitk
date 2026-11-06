<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Menampilkan form profil mahasiswa.
     */
    public function index()
    {
        $user = Auth::user();
        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.profil');
        }

        $mahasiswa = $user?->mahasiswa;

        if (!$mahasiswa) {
            abort(403, 'Data mahasiswa tidak ditemukan.');
        }

        return view('profile', compact('user', 'mahasiswa'));
    }

    /**
     * Memperbarui profil dan mengunggah foto avatar mahasiswa.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $mahasiswa = $user->mahasiswa;

        $request->validate([
            'nama' => ['nullable', 'string', 'max:150'],
            'no_whatsapp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:2048'],
        ], [
            'avatar.image' => 'File avatar harus berupa gambar.',
            'avatar.mimes' => 'Format foto avatar harus JPG, JPEG, atau PNG.',
            'avatar.max' => 'Ukuran foto avatar maksimal 2MB (2048 KB).',
        ]);

        // Upload avatar jika ada
        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $ext = strtolower($file->extension() ?: 'jpg');
            $fileName = 'avatar_' . (int)$user->id . '_' . time() . '_' . \Illuminate\Support\Str::random(8) . '.' . $ext;

            // Simpan ke storage/app/public/avatars
            $file->storeAs('avatars', $fileName, 'public');

            // Hapus avatar lama jika ada (dengan basename untuk proteksi traversal)
            if ($user->avatar) {
                $oldAvatarName = basename($user->avatar);
                if (Storage::disk('public')->exists('avatars/' . $oldAvatarName)) {
                    Storage::disk('public')->delete('avatars/' . $oldAvatarName);
                }
            }
            if ($mahasiswa && $mahasiswa->avatar) {
                $oldMhsAvatar = basename($mahasiswa->avatar);
                if (Storage::disk('public')->exists('avatars/' . $oldMhsAvatar)) {
                    Storage::disk('public')->delete('avatars/' . $oldMhsAvatar);
                }
            }

            $user->avatar = $fileName;
            $user->save();

            if ($mahasiswa) {
                $mahasiswa->avatar = $fileName;
            }
        }

        // Update data diri mahasiswa jika login sebagai mahasiswa
        if ($mahasiswa) {
            if ($request->filled('nama')) {
                $mahasiswa->nama = trim((string)$request->input('nama'));
            }
            if ($request->has('no_whatsapp')) {
                $mahasiswa->no_whatsapp = trim((string)$request->input('no_whatsapp'));
            }
            if ($request->has('alamat')) {
                $mahasiswa->alamat = trim((string)$request->input('alamat'));
            }
            $mahasiswa->save();
        }

        return redirect()->back()->with('success', 'Profil dan foto avatar berhasil diperbarui.');
    }
}
