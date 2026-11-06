<?php

namespace App\Services\Auth;

use App\Contracts\Auth\CredentialCheckerContract;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Implementasi CredentialChecker terpusat.
 * Alur pemeriksaan kredensial:
 *   1. Integrasi Bridge API v2 & profil.json (BridgeAuthService) untuk akun demo & eksternal.
 *   2. Coba via Portal Akademik API (stub / live bila dikonfigurasi).
 *   3. Fallback ke database lokal (email di tabel users, atau NIM di tabel mahasiswa).
 */
class CredentialChecker implements CredentialCheckerContract
{
    protected BridgeAuthService $bridgeAuthService;

    public function __construct(?BridgeAuthService $bridgeAuthService = null)
    {
        $this->bridgeAuthService = $bridgeAuthService ?? app(BridgeAuthService::class);
    }

    /**
     * Periksa kredensial pengguna secara terpusat.
     * Menerima identifier berupa NIM, NIP, atau Email.
     */
    public function check(string $identifier, string $password): ?User
    {
        $identifier = trim($identifier);

        // 1. Integrasi Bridge API v2 & profil.json (Akun Demo & Eksternal)
        $bridgeUser = $this->bridgeAuthService->authenticate($identifier, $password);
        if ($bridgeUser) {
            return $bridgeUser;
        }

        // 2. Coba verifikasi melalui Portal Akademik eksternal (Stub API Integration)
        $portalUser = $this->checkPortalAkademik($identifier, $password);
        if ($portalUser) {
            return $portalUser;
        }

        // 3. Fallback: Otentikasi database lokal berbasis NIM / NIP / Email
        return $this->checkLocalDatabase($identifier, $password);
    }

    /**
     * Data stub lokal meniru API Pustikom / Portal Akademik.
     * Digunakan ketika driver disetel ke 'stub' (default).
     */
    protected array $stubData = [
        '2388010021' => [
            'email'    => 'khaerul@mhs.kampus.ac.id',
            'password' => 'password123',
            'nama'     => 'Khaerul Anam',
            'role'     => 'MAHASISWA',
        ],
        '198503152010121002' => [
            'email'    => 'admin@kampus.ac.id',
            'password' => 'admin123',
            'nama'     => 'Dr. Siti Rahayu, M.Kom',
            'role'     => 'ADMIN',
        ],
    ];

    /**
     * STUB FUNCTION: Integrasi API / Web Service Portal Akademik Kampus (Pustikom)
     */
    public function checkPortalAkademik(string $identifier, string $password): ?User
    {
        $driver = config('services.portal_akademik.driver', 'stub');

        // Mode Stub (Mock Pustikom)
        if ($driver === 'stub') {
            if (isset($this->stubData[$identifier])) {
                $stub = $this->stubData[$identifier];
                if ($stub['password'] === $password) {
                    return User::where('email', $stub['email'])->first();
                }
                return null;
            }
            return null;
        }

        // Mode Live API
        $portalApiUrl = config('services.portal_akademik.url');
        if (empty($portalApiUrl)) {
            return null;
        }

        try {
            // Live REST API call (bila dikonfigurasi)
        } catch (\Throwable $e) {
            Log::warning('Gagal menghubungi Portal Akademik API: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Pengecekan kredensial di database lokal.
     * Mendukung login menggunakan:
     * - Email akun User (misal: admin@fitk.ac.id, mahasiswa@fitk.ac.id)
     * - NIM Mahasiswa (misal: 2388010001) — dicari di tabel mahasiswa
     */
    public function checkLocalDatabase(string $identifier, string $password): ?User
    {
        // 1. Cari berdasarkan email di tabel users
        $user = User::where('email', $identifier)->first();

        // 2. Jika tidak ditemukan, cari berdasarkan NIM di tabel mahasiswa
        if (! $user) {
            $mahasiswa = Mahasiswa::where('nim', $identifier)->first();
            if ($mahasiswa && $mahasiswa->user) {
                $user = $mahasiswa->user;
            }
        }

        // 3. Verifikasi hash kata sandi jika user ditemukan
        if ($user && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }
}
