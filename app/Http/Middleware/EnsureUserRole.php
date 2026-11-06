<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware pemeriksaan peran pengguna.
 * Alias: 'role' — digunakan sebagai Route::middleware('role:ADMIN') atau 'role:MAHASISWA'.
 * Standar Laravel 13 & PHP 8.3+.
 */
class EnsureUserRole
{
    /**
     * Memeriksa apakah pengguna memiliki peran yang sesuai.
     * Mendukung multi-role (cth: role:admin,tu,superadmin atau variadic).
     * Mengizinkan admin, tu, dan superadmin untuk seluruh path /admin/*.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $userRole = strtoupper(trim((string) $user->role));
        $adminRoles = ['ADMIN', 'SUPERADMIN', 'TU'];
        $isAdmin = in_array($userRole, $adminRoles, true) || (method_exists($user, 'isAdmin') && $user->isAdmin());

        // 1. Jika rute berada di bawah path /admin/* atau /admin,
        // izinkan SEMUA peran pengelola: admin, tu, dan superadmin
        if ($request->is('admin') || $request->is('admin/*')) {
            if ($isAdmin) {
                return $next($request);
            }
            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        // 2. Jika tidak ada parameter roles spesifik yang diberikan, lanjutkan
        if (empty($roles)) {
            return $next($request);
        }

        // 3. Normalisasi parameter peran (mendukung pemisah koma maupun variadic)
        $expectedRoles = [];
        foreach ($roles as $role) {
            foreach (explode(',', (string) $role) as $subRole) {
                $trimmed = strtoupper(trim($subRole));
                if ($trimmed !== '') {
                    $expectedRoles[] = $trimmed;
                }
            }
        }

        // 4. Jika rute memerlukan peran pengelola (admin / tu / superadmin),
        // izinkan pengguna dengan salah satu peran tersebut
        $requiresAdminRole = false;
        foreach ($expectedRoles as $exp) {
            if (in_array($exp, $adminRoles, true)) {
                $requiresAdminRole = true;
                break;
            }
        }

        if ($requiresAdminRole && $isAdmin) {
            return $next($request);
        }

        // 5. Cek apakah peran user cocok dengan salah satu expected role
        if (in_array($userRole, $expectedRoles, true)) {
            return $next($request);
        }

        abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk mengakses halaman ini.');
    }
}
