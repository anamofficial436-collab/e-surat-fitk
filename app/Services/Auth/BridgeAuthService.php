<?php

namespace App\Services\Auth;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * BridgeAuthService — Layanan autentikasi & profil berbasis Bridge API v2 & profil.json.
 * Mendukung dua mode:
 *   1. Live Bridge API (jika BRIDGE_API_ENABLED=true & BRIDGE_API_URL/TOKEN terisi di .env)
 *   2. Demo/fallback via profil.json (jika Bridge API tidak dikonfigurasi)
 *
 * TIDAK ada credential/token yang di-hardcode di sini.
 * Semua konfigurasi sensitif dibaca dari environment (.env).
 */
class BridgeAuthService
{
    protected ?array $cachedProfiles = null;

    /**
     * Path file profil.json
     */
    public function getProfilJsonPath(): string
    {
        $customPath = storage_path('app/profil.json');
        if (file_exists($customPath)) {
            return $customPath;
        }

        return base_path('storage/app/profil.json');
    }

    /**
     * Membaca seluruh data dari profil.json
     */
    public function getProfiles(): array
    {
        if ($this->cachedProfiles !== null) {
            return $this->cachedProfiles;
        }

        $path = $this->getProfilJsonPath();
        if (!file_exists($path)) {
            return [];
        }

        $content = file_get_contents($path);
        $data = json_decode($content, true);

        $this->cachedProfiles = is_array($data) ? $data : [];
        return $this->cachedProfiles;
    }

    /**
     * Mencari data profil berdasarkan identifier (email / username / NIM)
     */
    public function findProfile(string $identifier): ?array
    {
        $profiles = $this->getProfiles();
        $identifier = trim(strtolower($identifier));

        // 1. Cek default accounts
        if (isset($profiles['default_accounts'])) {
            // Cek langsung key array (e.g. 'superadmin', 'admin', 'mahasiswa')
            if (isset($profiles['default_accounts'][$identifier])) {
                return $profiles['default_accounts'][$identifier];
            }
            if ($identifier === 'tu' && isset($profiles['default_accounts']['admin'])) {
                return $profiles['default_accounts']['admin'];
            }

            foreach ($profiles['default_accounts'] as $acc) {
                if (
                    strtolower($acc['username'] ?? '') === $identifier ||
                    strtolower($acc['email'] ?? '') === $identifier ||
                    strtolower($acc['nim'] ?? '') === $identifier ||
                    ($identifier === 'superadmin' && str_contains(strtolower($acc['email'] ?? ''), 'superadmin')) ||
                    (($identifier === 'admin' || $identifier === 'tu') && str_contains(strtolower($acc['email'] ?? ''), 'admin@'))
                ) {
                    return $acc;
                }
            }
        }

        // 2. Cek daftar users
        if (isset($profiles['users']) && is_array($profiles['users'])) {
            foreach ($profiles['users'] as $u) {
                if (
                    strtolower($u['identifier'] ?? '') === $identifier ||
                    strtolower($u['username'] ?? '') === $identifier ||
                    strtolower($u['email'] ?? '') === $identifier ||
                    strtolower($u['nim'] ?? '') === $identifier ||
                    ($identifier === 'superadmin' && str_contains(strtolower($u['email'] ?? ''), 'superadmin')) ||
                    (($identifier === 'admin' || $identifier === 'tu') && str_contains(strtolower($u['email'] ?? ''), 'admin@'))
                ) {
                    return $u;
                }
            }
        }

        // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
    }

    /**
     * Autentikasi utama.
     * Urutan prioritas:
     *   1. Live Bridge API (jika BRIDGE_API_ENABLED=true dan konfigurasi .env terisi)
     *   2. Fallback profil.json (demo / development)
     *   3. Fallback Database Lokal langsung (jika user sudah ada di database)
     */
    public function authenticate(string $identifier, string $password): ?User
    {
        $identifier = trim($identifier);

        // 1. Coba Live Bridge SSO ke server resmi kampus (https://bridge.uinssc.ac.id)
        if (!filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            $sso = app(\App\Services\BridgeSSOService::class);
            $ssoData = $sso->authenticate($identifier, $password);
            if ($ssoData) {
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
                return User::create([
                    'name'     => $ssoData['nama'] ?? $ssoData['name'] ?? "Pengguna {$identifier}",
                    'email'    => $email,
                    'role'     => strtolower((string)($ssoData['role'] ?? 'mahasiswa')),
                    'password' => Hash::make($password),
                ]);
            }

            // Jika autentikasi server kampus gagal untuk NIM/NIP, tolak langsung
            return null;
        }

        // 2. Format Email -> Database Lokal langsung (khusus staf / email admin)
        return $this->authenticateViaLocalDatabase($identifier, $password);
    }

    /**
     * Fallback autentikasi langsung ke database lokal.
     * Memastikan akun admin/TU yang ada di DB lokal dapat login dan perannya terjaga.
     */
    protected function authenticateViaLocalDatabase(string $identifier, string $password): ?User
    {
        $idLower = strtolower(trim($identifier));

        // Cari user berdasarkan email
        $localUser = User::where('email', $idLower)->first();

        // Dukung alias username singkat untuk admin demo (admin / superadmin / tu)
        if (!$localUser) {
            if ($idLower === 'admin' || $idLower === 'tu') {
                $localUser = User::where('email', 'admin@uinssc.ac.id')->first();
            } elseif ($idLower === 'superadmin') {
                $localUser = User::where('email', 'superadmin@uinssc.ac.id')->first();
            }
        }

        // Jika tidak ditemukan by email/alias, coba cari via NIM jika identifier berupa angka/NIM
        if (!$localUser) {
            $mhs = Mahasiswa::where('nim', $identifier)->first();
            if ($mhs && $mhs->user) {
                $localUser = $mhs->user;
            }
        }

        if ($localUser && Hash::check($password, $localUser->password)) {
            // Pastikan akun staf/admin tidak salah role
            $strictRole = $this->resolveStrictRole($localUser->email, [
                'role' => $localUser->role,
                'username' => $identifier,
            ]);

            if ($localUser->role !== $strictRole) {
                $localUser->role = $strictRole;
                $localUser->save();
            }

            // Pastikan relasi Admin ada jika rolenya adalah staf/admin
            if ($localUser->isAdmin() && !$localUser->admin) {
                \App\Models\Admin::create([
                    'user_id'        => $localUser->id,
                    'nama'           => $localUser->name,
                    'jabatan'        => $localUser->isSuperAdmin() ? 'Super Administrator FITK' : 'Staf Tata Usaha FITK',
                    'is_super_admin' => $localUser->isSuperAdmin(),
                ]);
            }

            return $localUser;
        }

        // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
    }

    /**
     * Menentukan peran (role) secara ketat dan aman.
     * Mencegah akun admin/TU tertimpa atau ditetapkan sembarangan menjadi 'mahasiswa'.
     */
    public function resolveStrictRole(string $identifier, array $profile = []): string
    {
        $idLower        = strtolower(trim($identifier));
        $emailLower     = strtolower(trim($profile['email'] ?? ''));
        $usernameLower  = strtolower(trim($profile['username'] ?? ''));
        $roleDeclared   = strtolower(trim($profile['role'] ?? ''));

        // 1. Cek Super Admin
        if (
            $idLower === 'superadmin@uinssc.ac.id' ||
            $emailLower === 'superadmin@uinssc.ac.id' ||
            $usernameLower === 'superadmin@uinssc.ac.id' ||
            $usernameLower === 'superadmin' ||
            $roleDeclared === 'superadmin' ||
            !empty($profile['is_super_admin'])
        ) {
            return 'superadmin';
        }

        // 2. Cek Admin Biasa / TU
        if (
            $idLower === 'admin@uinssc.ac.id' ||
            $emailLower === 'admin@uinssc.ac.id' ||
            $usernameLower === 'admin@uinssc.ac.id' ||
            $usernameLower === 'admin' ||
            $idLower === 'tu@uinssc.ac.id' ||
            $emailLower === 'tu@uinssc.ac.id' ||
            $roleDeclared === 'tu' ||
            $roleDeclared === 'admin' ||
            str_contains($idLower, 'admin@') ||
            str_contains($emailLower, 'admin@')
        ) {
            return ($roleDeclared === 'tu') ? 'tu' : 'admin';
        }

        // 3. Cek apakah user sudah terdaftar sebagai Admin di DB lokal
        $existing = User::where('email', $identifier)
            ->orWhere('email', $emailLower)
            ->first();
        if ($existing && $existing->isAdmin()) {
            return strtolower($existing->role);
        }

        // 4. Default untuk akun non-admin/staf adalah mahasiswa
        return 'mahasiswa';
    }

    /**
     * Cek apakah Live Bridge API aktif dan terkonfigurasi.
     * Aktif jika BRIDGE_API_ENABLED=true DAN BRIDGE_API_URL terisi di .env.
     */
    public function isBridgeApiEnabled(): bool
    {
        $enabled = config('services.bridge_api.enabled', false);
        return filter_var($enabled, FILTER_VALIDATE_BOOLEAN)
            && !empty(config('services.bridge_api.url'));
    }

    /**
     * Autentikasi via Live Bridge API Portal Akademik.
     *
     * Sesuai Postman Collection Bridge API v2:
     * 1. Endpoint Login: POST /api/v2/portal/login (payload urlencoded: username & password, Accept: application/json)
     * 2. Endpoint Profil: GET /api/v2/profil (header: Authorization: Bearer {token})
     *
     * KEAMANAN & KEHANDALAN:
     * - Graceful connection: jika portal offline/timeout/gagal respons, otomatis return null agar beralih ke fallback.
     * - Tidak melempar uncaught exception ke controller (mencegah error 500).
     */
    protected function authenticateViaBridgeApi(string $identifier, string $password): ?User
    {
        $baseUrl = rtrim(config('services.bridge_api.url', ''), '/');
        $timeout = (int) config('services.bridge_api.timeout', 8);

        if (empty($baseUrl)) {
            // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
        }

        $loginUrl = str_ends_with($baseUrl, '/api/v2')
            ? $baseUrl . '/portal/login'
            : (str_contains($baseUrl, '/api/v2') ? $baseUrl . '/portal/login' : $baseUrl . '/api/v2/portal/login');

        $profilUrl = str_ends_with($baseUrl, '/api/v2')
            ? $baseUrl . '/profil'
            : (str_contains($baseUrl, '/api/v2') ? $baseUrl . '/profil' : $baseUrl . '/api/v2/profil');

        try {
            // 1. Endpoint Login: POST /api/v2/portal/login (urlencoded per Postman Collection)
            $response = Http::asForm()
                ->acceptJson()
                ->timeout($timeout)
                ->post($loginUrl, [
                    'username' => $identifier,
                    'password' => $password,
                ]);

            if (!$response->successful()) {
                Log::warning('Bridge API: Autentikasi ditolak dari portal untuk ' . $identifier . ' (Status HTTP ' . $response->status() . '). Mengalihkan ke fallback lokal.');
                // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
            }

            $body = $response->json();
            if (!is_array($body)) {
                Log::warning('Bridge API: Format respons login bukan JSON yang valid.');
                // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
            }

            // Validasi status response login jika ada flag 'status'
            if (isset($body['status']) && !in_array($body['status'], ['success', 'true', true, 200], true)) {
                Log::warning('Bridge API: Status login portal bukan success (' . json_encode($body) . ')');
                // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
            }

            // Dapatkan Bearer token yang dikembalikan dari login (Postman: data.token atau token)
            $token    = $body['token'] ?? $body['data']['token'] ?? $body['access_token'] ?? null;
            $userData = $body['data']['user'] ?? $body['user'] ?? $body['data'] ?? [];
            if (!is_array($userData)) {
                $userData = [];
            }

            // 2. Endpoint Profil: GET /api/v2/profil dengan Bearer token
            $profileData = [];
            if (!empty($token)) {
                try {
                    $profilResponse = Http::withToken($token)
                        ->acceptJson()
                        ->timeout($timeout)
                        ->get($profilUrl);

                    if ($profilResponse->successful()) {
                        $profilBody = $profilResponse->json();
                        if (is_array($profilBody)) {
                            $pData = $profilBody['data'] ?? $profilBody;
                            if (is_array($pData)) {
                                $profileData = $pData;
                                if (isset($pData['user']) && is_array($pData['user'])) {
                                    $profileData = array_merge($profileData, $pData['user']);
                                }
                                if (isset($pData['mahasiswa']) && is_array($pData['mahasiswa'])) {
                                    $profileData = array_merge($profileData, $pData['mahasiswa']);
                                }
                                if (isset($pData['admin']) && is_array($pData['admin'])) {
                                    $profileData = array_merge($profileData, $pData['admin']);
                                }
                            }
                        }
                    } else {
                        Log::warning('Bridge API: Gagal mengambil profil detail via Bearer token (HTTP ' . $profilResponse->status() . '). Melanjutkan dengan data login.');
                    }
                } catch (\Throwable $te) {
                    Log::warning('Bridge API: Timeout / kendala saat memuat profil via token: ' . $te->getMessage());
                }
            }

            // Gabungkan data dari respons login & endpoint profil
            $merged = array_merge($userData, $profileData);

            $email = $merged['email'] ?? null;
            if (empty($email)) {
                $email = str_contains($identifier, '@') ? $identifier : ($identifier . '@uinssc.ac.id');
            }

            $profile = [
                'nim'            => $merged['nim'] ?? $merged['username'] ?? $identifier,
                'username'       => $merged['username'] ?? $identifier,
                'email'          => $email,
                'name'           => $merged['name'] ?? $merged['nama'] ?? 'Pengguna E-Surat',
                'role'           => strtolower($merged['role'] ?? ''),
                'prodi'          => $merged['prodi'] ?? $merged['program_studi'] ?? null,
                'prodi_kode'     => $merged['prodi_kode'] ?? $merged['kode_prodi'] ?? null,
                'semester'       => $merged['semester'] ?? null,
                'tahun_masuk'    => $merged['tahun_masuk'] ?? $merged['angkatan'] ?? null,
                'nomor_hp'       => $merged['nomor_hp'] ?? $merged['no_hp'] ?? null,
                'alamat'         => $merged['alamat'] ?? null,
                'tempat_lahir'   => $merged['tempat_lahir'] ?? $merged['place_of_birth'] ?? null,
                'tanggal_lahir'  => $merged['tanggal_lahir'] ?? $merged['date_of_birth'] ?? null,
                'nama_dosen_pa'  => $merged['nama_dosen_pa'] ?? $merged['dosen_pa'] ?? $merged['nama_pa'] ?? $merged['pembimbing_akademik'] ?? null,
                'nip_dosen_pa'   => $merged['nip_dosen_pa'] ?? $merged['nip_pa'] ?? null,
                'jabatan'        => $merged['jabatan'] ?? null,
                'is_super_admin' => !empty($merged['is_super_admin']) || strtolower($merged['role'] ?? '') === 'superadmin',
            ];

            Log::info('Bridge API: Autentikasi dan sinkronisasi akun portal berhasil untuk ' . $identifier);

            return $this->syncUserToDatabase($profile, $password);

        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::warning('Bridge API: Server portal offline atau koneksi timeout (' . $e->getMessage() . '). Mengalihkan ke fallback database lokal.');
            // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
        } catch (\Illuminate\Http\Client\RequestException $e) {
            Log::warning('Bridge API: Respons error dari server portal (' . $e->getMessage() . '). Mengalihkan ke fallback database lokal.');
            // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
        } catch (\Throwable $e) {
            Log::warning('Bridge API: Kendala koneksi portal (' . $e->getMessage() . '). Mengalihkan ke fallback database lokal.');
            // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
        }
    }

    /**
     * Autentikasi via profil.json (demo / development fallback).
     */
    protected function authenticateViaProfilJson(string $identifier, string $password): ?User
    {
        $profile = $this->findProfile($identifier);
        if (!$profile) {
            // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
        }

        // Cek kecocokan password (mendukung teks langsung atau Hash::check)
        $expectedPassword = (string)($profile['password'] ?? '');
        $passwordMatches  = ($expectedPassword === $password);
        if (!$passwordMatches && (str_starts_with($expectedPassword, '$2y$') || str_starts_with($expectedPassword, '$2a$'))) {
            $passwordMatches = Hash::check($password, $expectedPassword);
        }

        if (!$passwordMatches) {
            // 3. Fallback ke BridgeSSOService mock profile
        $ssoMock = app(\App\Services\BridgeSSOService::class)->getMockProfileData($identifier);
        if ($ssoMock) {
            return $ssoMock;
        }

        return null;
        }

        // Sinkronisasi data ke database lokal jika valid
        return $this->syncUserToDatabase($profile, $password);
    }

    /**
     * Menyinkronkan data profil dari Bridge API / profil.json ke database lokal (users, admins, mahasiswa).
     * Auto-sync: role mapping dilakukan secara ketat untuk mencegah akun staf/admin menjadi mahasiswa.
     */
    public function syncUserToDatabase(array $profile, string $plainPassword): User
    {
        $email   = $profile['email'] ?? ($profile['username'] . '@uinssc.ac.id');
        $role    = $this->resolveStrictRole($email, $profile);
        $name    = $profile['name'] ?? $profile['nama'] ?? 'Pengguna E-Surat';
        $isStaff = in_array($role, ['superadmin', 'admin', 'tu']);

        // 1. Cari atau buat User di tabel users
        $user = User::where('email', $email)->first();

        // PENTING: Jangan pernah mencocokkan akun staf/admin dengan data mahasiswa!
        if (!$user && !$isStaff && !empty($profile['nim'])) {
            $existingMhs = Mahasiswa::where('nim', $profile['nim'])->first();
            if ($existingMhs && $existingMhs->user) {
                $user = $existingMhs->user;
            }
        }

        if (!$user) {
            $user = User::create([
                'name'     => $name,
                'email'    => $email,
                'password' => Hash::make($plainPassword),
                'role'     => $role,
            ]);
        } else {
            // Update password & role saat login
            $user->password = Hash::make($plainPassword);
            $user->name     = $name;

            // Jika user lokal sudah staf/admin, jangan pernah diturunkan jadi mahasiswa
            if ($user->isAdmin() && $role === 'mahasiswa') {
                $role = strtolower($user->role);
            } else {
                $user->role = $role;
            }
            $user->save();
        }

        // 2. Jika role adalah staf/admin, buat/update record Admin dan JANGAN buat record Mahasiswa
        if ($isStaff || in_array($role, ['superadmin', 'admin', 'tu'])) {
            $isSuper = ($role === 'superadmin') || !empty($profile['is_super_admin']);
            $jabatanDefault = $isSuper ? 'Super Administrator FITK' : 'Staf Tata Usaha FITK';

            \App\Models\Admin::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'nama'           => $name,
                    'jabatan'        => $profile['jabatan'] ?? $jabatanDefault,
                    'is_super_admin' => $isSuper,
                ]
            );

            // Bersihkan relasi mahasiswa jika tidak sengaja pernah terasosiasi
            if ($user->mahasiswa && $user->mahasiswa->pengajuan()->count() === 0) {
                $user->mahasiswa->delete();
            }

            return $user;
        }

        // 3. Hanya jika murni role Mahasiswa, sinkronkan data di tabel mahasiswa
        if ($role === 'mahasiswa') {
            $nim       = $profile['nim'] ?? $profile['username'] ?? '2388010001';
            $prodiKode = $profile['prodi_kode'] ?? 'MPI';

            $prodi = Prodi::where('kode_prodi', $prodiKode)->first();
            if (!$prodi) {
                $prodi = Prodi::firstOrCreate(
                    ['kode_prodi' => 'MPI'],
                    [
                        'nama_prodi'   => $profile['prodi'] ?? 'Manajemen Pendidikan Islam',
                        'jurusan'      => 'Tarbiyah',
                        'nama_kaprodi' => 'Dr. Hj. Septi Gumiandari, M.Ag',
                        'nip_kaprodi'  => '197209032003122002',
                    ]
                );
            }

            $mhs = Mahasiswa::where('user_id', $user->id)->first();
            if (!$mhs) {
                $mhs = Mahasiswa::where('nim', $nim)->first();
            }

            if ($mhs) {
                // PRIORITAS LOKAL: Hanya timpa field yang masih kosong/default di database lokal.
                // Jika user sudah mengisi/edit datanya di profil, JANGAN ditimpa dari API/profil.json.
                $updateData = ['user_id' => $user->id, 'prodi_id' => $prodi->id];

                // Nama: update dari API jika nama lokal masih kosong
                if (empty($mhs->nama_lengkap)) {
                    $updateData['nama_lengkap'] = $name;
                }
                // Semester: update dari API jika masih default '5'
                if (!empty($profile['semester']) && (empty($mhs->semester) || $mhs->semester === '5')) {
                    $updateData['semester'] = (string)$profile['semester'];
                }
                // Tahun masuk: update dari API jika masih default '2022'
                if (!empty($profile['tahun_masuk']) && (empty($mhs->tahun_masuk) || $mhs->tahun_masuk === '2022')) {
                    $updateData['tahun_masuk'] = (string)$profile['tahun_masuk'];
                }
                // No HP: hanya isi dari API jika lokal masih kosong / default
                if (!empty($profile['nomor_hp']) && (empty($mhs->nomor_hp) || $mhs->nomor_hp === '081234567890')) {
                    $updateData['nomor_hp'] = $profile['nomor_hp'];
                }
                // Alamat: hanya isi dari API jika lokal masih kosong / default
                if (!empty($profile['alamat']) && (empty($mhs->alamat) || $mhs->alamat === 'Cirebon')) {
                    $updateData['alamat'] = $profile['alamat'];
                }
                // Tempat lahir: hanya isi dari API jika masih kosong
                if (!empty($profile['tempat_lahir']) && empty($mhs->tempat_lahir)) {
                    $updateData['tempat_lahir'] = $profile['tempat_lahir'];
                }
                // Tanggal lahir: hanya isi dari API jika masih kosong
                if (!empty($profile['tanggal_lahir']) && empty($mhs->tanggal_lahir)) {
                    $updateData['tanggal_lahir'] = $profile['tanggal_lahir'];
                }
                // Dosen PA: selalu sync dari API karena bisa berubah kapan saja
                if (!empty($profile['nama_dosen_pa'])) {
                    $updateData['nama_dosen_pa'] = $profile['nama_dosen_pa'];
                }
                if (!empty($profile['nip_dosen_pa'])) {
                    $updateData['nip_dosen_pa'] = $profile['nip_dosen_pa'];
                }

                $mhs->update($updateData);
            } else {
                Mahasiswa::create([
                    'user_id'       => $user->id,
                    'nim'           => $nim,
                    'prodi_id'      => $prodi->id,
                    'nama_lengkap'  => $name,
                    'semester'      => (string)($profile['semester'] ?? '5'),
                    'tahun_masuk'   => (string)($profile['tahun_masuk'] ?? '2022'),
                    'nomor_hp'      => $profile['nomor_hp'] ?? null,
                    'alamat'        => $profile['alamat'] ?? null,
                    'tempat_lahir'  => $profile['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $profile['tanggal_lahir'] ?? null,
                    'nama_dosen_pa' => $profile['nama_dosen_pa'] ?? null,
                    'nip_dosen_pa'  => $profile['nip_dosen_pa'] ?? null,
                ]);
            }
        }

        return $user;
    }
}
