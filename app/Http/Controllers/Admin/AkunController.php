<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AkunController extends Controller
{
    private function checkSuperAdmin()
    {
        $user = Auth::user();
        if (!$user || !$user->isSuperAdmin()) {
            abort(403, 'Hanya Super Admin yang dapat mengelola akun admin/TU.');
        }
    }

    public function index()
    {
        $this->checkSuperAdmin();

        $adminList = Admin::with('user')
            ->orderBy('is_super_admin', 'desc')
            ->orderBy('nama', 'asc')
            ->get();

        $jumlahSuperAdmin = Admin::where('is_super_admin', true)->count();

        return view('admin.akun.index', compact('adminList', 'jumlahSuperAdmin'));
    }

    public function store(Request $request)
    {
        $this->checkSuperAdmin();

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'jabatan' => ['nullable', 'string', 'max:255'],
        ], [
            'email.unique' => 'Email sudah terdaftar, gunakan email lain.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'email' => trim($request->email),
                'password' => Hash::make($request->password),
                'role' => 'ADMIN',
            ]);

            Admin::create([
                'user_id' => $user->id,
                'nama' => trim($request->nama),
                'jabatan' => trim($request->jabatan) ?: null,
                'is_super_admin' => $request->has('is_super_admin'),
            ]);
        });

        return redirect()->route('admin.akun.index')->with('success', 'Akun admin baru berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $this->checkSuperAdmin();

        $admin = Admin::findOrFail($id);

        $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'jabatan' => ['nullable', 'string', 'max:255'],
        ]);

        $admin->update([
            'nama' => trim($request->nama),
            'jabatan' => trim($request->jabatan) ?: null,
        ]);

        return redirect()->route('admin.akun.index')->with('success', 'Data admin berhasil diperbarui.');
    }

    public function toggleSuperAdmin(Request $request, $id)
    {
        $this->checkSuperAdmin();

        $admin = Admin::findOrFail($id);

        if ($admin->is_super_admin) {
            $jumlahSuperAdmin = Admin::where('is_super_admin', true)->count();
            if ($jumlahSuperAdmin <= 1) {
                return redirect()->route('admin.akun.index')->with('error', 'Tidak bisa mencabut status ini — minimal harus ada 1 Super Admin di sistem.');
            }
        }

        $admin->update(['is_super_admin' => !$admin->is_super_admin]);

        $msg = $admin->is_super_admin ? 'Akun berhasil dijadikan Super Admin.' : 'Status Super Admin berhasil dicabut.';
        return redirect()->route('admin.akun.index')->with('success', $msg);
    }

    public function resetPassword(Request $request, $id)
    {
        $this->checkSuperAdmin();

        $request->validate([
            'password_baru' => ['required', 'string', 'min:6'],
        ], [
            'password_baru.min' => 'Kata sandi baru minimal 6 karakter.',
        ]);

        $admin = Admin::with('user')->findOrFail($id);
        $admin->user->update([
            'password' => Hash::make($request->password_baru),
        ]);

        return redirect()->route('admin.akun.index')->with('success', 'Kata sandi admin berhasil direset.');
    }

    public function destroy($id)
    {
        $this->checkSuperAdmin();

        $admin = Admin::findOrFail($id);

        if ($admin->user_id === Auth::id()) {
            return back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        if ($admin->is_super_admin) {
            $jumlahSuperAdmin = Admin::where('is_super_admin', true)->count();
            if ($jumlahSuperAdmin <= 1) {
                return back()->with('error', 'Tidak bisa menghapus Super Admin terakhir di sistem.');
            }
        }

        DB::transaction(function () use ($admin) {
            $user = $admin->user;
            $admin->delete();
            if ($user) {
                $user->delete();
            }
        });

        return redirect()->route('admin.akun.index')->with('success', 'Akun admin berhasil dihapus.');
    }
}
