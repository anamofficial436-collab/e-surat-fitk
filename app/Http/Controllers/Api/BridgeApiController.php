<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\Auth\BridgeAuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

/**
 * BridgeApiController — Menangani endpoint Bridge API v2 sesuai Postman Collection:
 * 1. POST /api/v2/portal/login
 * 2. GET /api/v2/profil
 * 3. POST /api/v2/logout
 */
class BridgeApiController extends Controller
{
    protected BridgeAuthService $bridgeAuthService;

    public function __construct(BridgeAuthService $bridgeAuthService)
    {
        $this->bridgeAuthService = $bridgeAuthService;
    }

    /**
     * POST /api/v2/portal/login
     */
    public function login(Request $request): JsonResponse
    {
        $username = trim((string)($request->input('username') ?? $request->input('login') ?? ''));
        $password = (string)$request->input('password', '');

        if (empty($username) || empty($password)) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Username dan password wajib diisi.',
            ], 422);
        }

        $user = $this->bridgeAuthService->authenticate($username, $password);
        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Username atau password salah.',
            ], 401);
        }

        // Buat token autentikasi API
        $token = 'bridge_token_' . Str::random(40);
        $profile = $this->bridgeAuthService->findProfile($username) ?? [
            'username' => $user->email,
            'nim'      => $username,
            'email'    => $user->email,
            'name'     => $user->name,
            'nama'     => $user->name,
            'role'     => $user->role,
        ];

        // Simpan sesi profil berdasarkan token untuk dipanggil endpoint /api/v2/profil
        try {
            Cache::put('bridge_session_' . $token, $profile, now()->addHours(2));
        } catch (\Throwable) {}

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil via Bridge API v2',
            'token'   => $token,
            'data'    => [
                'token' => $token,
                'user'  => [
                    'id'       => $user->id,
                    'name'     => $user->name,
                    'nama'     => $user->name,
                    'email'    => $user->email,
                    'role'     => $user->role,
                    'profile'  => $profile,
                ],
            ],
        ]);
    }

    /**
     * GET /api/v2/profil
     */
    public function profil(Request $request): JsonResponse
    {
        $bearer = $request->bearerToken();
        $cachedProfile = null;

        if ($bearer) {
            try {
                $cachedProfile = Cache::get('bridge_session_' . $bearer);
            } catch (\Throwable) {}
        }

        if ($cachedProfile && is_array($cachedProfile)) {
            return response()->json([
                'status'  => 'success',
                'message' => 'Data profil berhasil diambil via Bridge API v2',
                'data'    => $cachedProfile,
            ]);
        }

        $profiles = $this->bridgeAuthService->getProfiles();

        // Ambil profil default mahasiswa atau admin
        $defaultMhs = $profiles['default_accounts']['mahasiswa'] ?? [];
        $defaultAdmin = $profiles['default_accounts']['admin'] ?? [];

        return response()->json([
            'status' => 'success',
            'message' => 'Data profil berhasil diambil via Bridge API v2',
            'data' => [
                'system' => $profiles['system'] ?? [],
                'mahasiswa' => $defaultMhs,
                'admin' => $defaultAdmin,
                'all_profiles' => $profiles['users'] ?? [],
            ],
        ]);
    }

    /**
     * POST /api/v2/logout
     */
    public function logout(): JsonResponse
    {
        return response()->json([
            'status'  => 'success',
            'message' => 'Logout berhasil via Bridge API v2',
        ]);
    }
}

