<?php

namespace App\Services\Auth;

use App\Contracts\Auth\CredentialCheckerContract;
use App\Models\Mahasiswa;
use App\Models\User;
use App\Services\BridgeSSOService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Implementasi CredentialChecker terpusat.
 * Terhubung langsung ke BridgeSSOService (Live Bridge API v2 eCampuz Kampus)
 * dan database lokal (untuk staf/admin).
 *
 * TIDAK MENGGUNAKAN STUB ATAU HARDCODE PASSWORD.
 */
class CredentialChecker implements CredentialCheckerContract
{
    protected BridgeSSOService $bridgeSSO;

    public function __construct(?BridgeSSOService $bridgeSSO = null)
    {
        $this->bridgeSSO = $bridgeSSO ?? app(BridgeSSOService::class);
    }

    /**
     * Periksa kredensial pengguna secara terpusat.
     * Menerima identifier berupa NIM, NIP, atau Email.
     */
    public function check(string $identifier, string $password): ?User
    {
        $identifier = trim($identifier);
        if ($identifier === '' || $password === '') {
            return null;
        }

        // 1. Jika bukan format email (NIM atau NIP) -> Verifikasi Live ke Server SSO Kampus
        if (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            return $this->checkPortalAkademik($identifier, $password);
        }

        // 2. Format Email -> Database Lokal (Akun Staf/Admin/TU)
        return $this->checkLocalDatabase($identifier, $password);
    }

    /**
     * Periksa via Portal Akademik eksternal (Bridge API v2 eCampuz / SSO).
     */
    public function checkPortalAkademik(string $identifier, string $password): ?User
    {
        $ssoData = $this->bridgeSSO->authenticate($identifier, $password);
        if ($ssoData) {
            // Cari atau sinkronisasi user lokal
            $email = !empty($ssoData['email']) ? $ssoData['email'] : "{$identifier}@uinssc.ac.id";
            $user = User::where('email', $email)->first();
            if (!$user) {
                $mhs = Mahasiswa::where('nim', $identifier)->first();
                if ($mhs && $mhs->user) {
                    $user = $mhs->user;
                }
            }

            if ($user) {
                $user->password = Hash::make($password);
                $user->save();
                return $user;
            }

            // Buat user baru dari data SSO jika belum ada
            return User::create([
                'name'     => $ssoData['nama'] ?? $ssoData['name'] ?? "Pengguna {$identifier}",
                'email'    => $email,
                'role'     => strtolower((string)($ssoData['role'] ?? 'mahasiswa')),
                'password' => Hash::make($password),
            ]);
        }

        return null;
    }

    /**
     * Pengecekan kredensial di database lokal (khusus staf / email admin).
     */
    public function checkLocalDatabase(string $identifier, string $password): ?User
    {
        $user = User::where('email', $identifier)->first();

        if ($user && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }
}
