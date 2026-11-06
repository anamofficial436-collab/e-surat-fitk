<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\Auth\BridgeAuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    protected BridgeAuthService $bridgeAuth;

    public function __construct(BridgeAuthService $bridgeAuth)
    {
        $this->bridgeAuth = $bridgeAuth;
    }

    // Tampilkan form login
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        $identifier = trim((string)($request->input('username') ?? $request->input('login') ?? $request->input('email') ?? ''));
        $password   = (string)$request->input('password', '');

        if ($identifier === '' || $password === '') {
            return back()->withErrors([
                'login' => 'NIM / Username dan password wajib diisi.',
            ])->withInput($request->except('password'));
        }

        try {
            // Panggil service autentikasi (Live Bridge API v2 / Fallback profil.json)
            $user = $this->bridgeAuth->authenticate($identifier, $password);

            if ($user) {
                // Autentikasi berhasil, login-kan user ke session Laravel
                Auth::login($user, $request->filled('remember'));
                $request->session()->regenerate();

                // Cek role untuk pengalihan halaman dashboard (admin, tu, superadmin wajib ke /admin/dashboard)
                $userRole = strtolower(trim((string) $user->role));
                $isAdmin  = in_array($userRole, ['admin', 'tu', 'superadmin'], true) || (method_exists($user, 'isAdmin') && $user->isAdmin());

                if ($isAdmin) {
                    $intended = redirect()->getIntendedUrl();
                    // Jika ada intended URL khusus rute admin, izinkan akses; selain itu selalu arahkan ke admin.dashboard
                    if ($intended && str_contains($intended, '/admin')) {
                        return redirect()->intended(route('admin.dashboard'));
                    }

                    $request->session()->forget('url.intended');
                    return redirect()->route('admin.dashboard');
                }

                // Untuk mahasiswa: pastikan tidak terlempar ke rute admin yang tertinggal di sesi
                $intended = redirect()->getIntendedUrl();
                if ($intended && str_contains($intended, '/admin')) {
                    $request->session()->forget('url.intended');
                    return redirect()->route('mahasiswa.dashboard');
                }

                return redirect()->intended(route('mahasiswa.dashboard'));
            }

            // Jika gagal
            return back()->withErrors([
                'login' => 'NIM/Username atau password salah, atau gagal terhubung ke server portal.',
            ])->withInput($request->except('password'));

        } catch (\Throwable $e) {
            Log::error('Login Error: ' . $e->getMessage());
            return back()->withErrors([
                'login' => 'Terjadi kesalahan sistem saat mencoba login.',
            ])->withInput($request->except('password'));
        }
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
