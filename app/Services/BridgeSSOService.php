<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service untuk integrasi REST API SSO Portal Kampus
 * Bridge API v2 (eCampuz UIN SSC).
 *
 * Mendukung autentikasi berbasis Bearer token & endpoint profil,
 * serta mode simulasi/mock lokal saat server kampus offline/timeout.
 */
class BridgeSSOService
{
    protected string $baseUrl;
    protected int $timeout;
    protected bool $mockEnabled;
    protected ?array $cachedMockData = null;

    public function __construct(
        ?string $baseUrl = null,
        ?int $timeout = null,
        ?bool $mockEnabled = null
    ) {
        $this->baseUrl     = rtrim($baseUrl ?? config('services.bridge_sso.base_url', env('BRIDGE_SSO_BASE_URL', 'https://bridge.ecampuz.com')), '/');
        $this->timeout     = $timeout ?? (int) config('services.bridge_sso.timeout', env('BRIDGE_SSO_TIMEOUT', 10));
        $this->mockEnabled = $mockEnabled ?? (bool) config('services.bridge_sso.mock', env('BRIDGE_SSO_MOCK', false));
    }

    /**
     * Dapatkan Base URL yang sedang aktif.
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * Cek apakah mode mock aktif.
     */
    public function isMockEnabled(): bool
    {
        return $this->mockEnabled;
    }

    /**
     * Endpoint 1: Login Portal Kampus
     * Method: POST
     * Path: /api/v2/portal/login
     * Body (urlencoded): username (NIM/NIP) & password
     * Header: Accept: application/json
     *
     * @return string|null Bearer token jika berhasil, null jika gagal
     */
    public function login(string $username, string $password): ?string
    {
        $username = trim($username);

        // Jika mode mock dipaksa via konfigurasi, langsung cari di mock lokal
        if ($this->mockEnabled) {
            return $this->mockLogin($username, $password);
        }

        $loginUrl = $this->baseUrl . '/api/v2/portal/login';

        try {
            $response = Http::asForm()
                ->acceptJson()
                ->timeout($this->timeout)
                ->post($loginUrl, [
                    'username' => $username,
                    'password' => $password,
                ]);

            if ($response->successful()) {
                $body  = $response->json();
                Log::info("Bridge SSO Login Response Body for '{$username}': " . json_encode($body));
                $token = $body['data']['token'] ?? $body['token'] ?? null;

                if (!empty($token) && is_string($token)) {
                    Log::info("Bridge SSO: Login berhasil untuk user '{$username}'");
                    return $token;
                }

                Log::warning("Bridge SSO: Respons login berhasil tapi token tidak ditemukan untuk user '{$username}'", [
                    'response' => $body,
                ]);
                return null;
            }

            Log::warning("Bridge SSO: Login ditolak dari server kampus untuk '{$username}' (Status: {$response->status()})");
            return null;

        } catch (ConnectionException $e) {
            Log::warning("Bridge SSO: Koneksi timeout/down ({$e->getMessage()}) ke {$loginUrl}");
            return $this->mockEnabled ? $this->mockLogin($username, $password) : null;
        } catch (RequestException $e) {
            Log::warning("Bridge SSO: Request error ({$e->getMessage()}) ke {$loginUrl}");
            return $this->mockEnabled ? $this->mockLogin($username, $password) : null;
        } catch (\Throwable $e) {
            Log::error("Bridge SSO: Terjadi kendala saat login portal ({$e->getMessage()}) ke {$loginUrl}");
            return $this->mockEnabled ? $this->mockLogin($username, $password) : null;
        }
    }

    /**
     * Endpoint 2: Ambil Data Profil Pengguna
     * Method: GET
     * Path: /api/v2/profil
     * Header: Accept: application/json, Authorization: Bearer {token}
     *
     * @return array|null Data profil pengguna
     */
    public function getProfile(string $token): ?array
    {
        // Token mock lokal
        if (str_starts_with($token, 'mock_token_') || $this->mockEnabled) {
            $username = str_replace('mock_token_', '', $token);
            return $this->getMockProfileData($username);
        }

        $profilUrl = $this->baseUrl . '/api/v2/profil';

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout($this->timeout)
                ->get($profilUrl);

            if ($response->successful()) {
                $body = $response->json();
                Log::info("Bridge SSO Profil Response Body: " . json_encode($body));
                $data = $body['data'] ?? $body;
                return is_array($data) ? $data : null;
            }

            Log::warning("Bridge SSO: Gagal mengambil data profil (Status: {$response->status()})");
            return null;

        } catch (\Throwable $e) {
            Log::error("Bridge SSO: Kendala mengambil profil via token: {$e->getMessage()}");
            return null;
        }
    }

    /**
     * Endpoint 3: Logout Portal Kampus
     * Method: POST
     * Path: /api/v2/logout
     * Header: Accept: application/json, Authorization: Bearer {token}
     */
    public function logout(string $token): bool
    {
        if (str_starts_with($token, 'mock_token_') || $this->mockEnabled) {
            return true;
        }

        $logoutUrl = $this->baseUrl . '/api/v2/logout';

        try {
            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout($this->timeout)
                ->post($logoutUrl);

            return $response->successful();
        } catch (\Throwable $e) {
            Log::warning("Bridge SSO: Gagal memanggil endpoint logout: {$e->getMessage()}");
            return false;
        }
    }

    /**
     * Metode Utilitas Tingkat Tinggi:
     * Melakukan login SSO, mengambil profil via token, dan menormalkan format data.
     *
     * @param string $username NIM / NIP
     * @param string $password Password portal
     * @return array|null Array berisi data profil yang ternormalisasi atau null jika gagal
     */
    public function authenticate(string $username, string $password): ?array
    {
        $token = $this->login($username, $password);
        if (!$token) {
            return null;
        }

        $rawProfile = $this->getProfile($token);
        if (!$rawProfile) {
            // Jika pengambilan profil via token gagal tetapi login sukses, buat fallback minimal
            $rawProfile = [
                'username' => $username,
                'nim'      => $username,
            ];
        }

        return $this->normalizeProfile($rawProfile, $username, $token);
    }

    /**
     * Normalisasi data profil pengguna agar seragam saat digunakan Controller.
     */
    public function normalizeProfile(array $raw, string $username, ?string $token = null): array
    {
        // Unpack relasi bersarang jika respons membungkus user / mahasiswa / data
        $merged = $raw;
        if (isset($raw['data']) && is_array($raw['data'])) {
            $merged = array_merge($merged, $raw['data']);
        }
        if (isset($raw['user']) && is_array($raw['user'])) {
            $merged = array_merge($merged, $raw['user']);
        }
        if (isset($raw['mahasiswa']) && is_array($raw['mahasiswa'])) {
            $mhsNim = $raw['mahasiswa']['nim'] ?? $raw['mahasiswa']['username'] ?? null;
            if (!$mhsNim || strval($mhsNim) === strval($username)) {
                $merged = array_merge($merged, $raw['mahasiswa']);
            }
        }

        $identifier = $merged['nim'] ?? $merged['nip'] ?? $merged['username'] ?? $username;
        $name       = $merged['nama'] ?? $merged['name'] ?? $merged['nama_lengkap'] ?? null;
        if (empty($name)) {
            $name = "Mahasiswa {$identifier}";
        }

        $emailKampus = $merged['email_kampus'] ?? null;
        if ($emailKampus === '-' || empty($emailKampus)) {
            $emailKampus = null;
        }
        $email = $emailKampus ?? $merged['email'] ?? "{$identifier}@uinssc.ac.id";
        $role  = strtolower((string) ($merged['role'] ?? 'mahasiswa'));

        // Normalisasi prodi / jurusan (ekstraksi persis field eCampuz UINSSC: program_studi_nama & program_studi_kode)
        $prodi = $merged['program_studi_nama']
            ?? $merged['nama_program_studi']
            ?? $merged['nama_prodi']
            ?? $merged['nm_prodi']
            ?? $merged['prodi_nama']
            ?? $merged['jurusan']
            ?? null;

        $prodiKode = $merged['program_studi_kode']
            ?? $merged['kode_prodi']
            ?? $merged['prodi_kode']
            ?? null;

        if (empty($prodi) && isset($merged['prodi'])) {
            if (is_array($merged['prodi'])) {
                $prodi     = $merged['prodi']['nama'] ?? $merged['prodi']['nama_prodi'] ?? null;
                $prodiKode = $merged['prodi']['kode'] ?? $merged['prodi']['kode_prodi'] ?? null;
            } elseif (is_string($merged['prodi'])) {
                $prodi = $merged['prodi'];
            }
        }

        // Normalisasi Dosen Pembimbing Akademik / Wali (field resmi server eCampuz: dosen_wali & dosen_wali_username)
        $namaDosenPa = $merged['dosen_wali']
            ?? $merged['nama_dosen_pa']
            ?? $merged['dosen_pa']
            ?? $merged['pembimbing_akademik']
            ?? $merged['nama_pa']
            ?? null;

        $nipDosenPa = $merged['dosen_wali_username']
            ?? $merged['nip_dosen_pa']
            ?? $merged['nip_pa']
            ?? null;

        // Bersihkan koma di akhir nama dosen jika ada dari database kampus (contoh: "NOVIANTI MUSPIROH,")
        if (!empty($namaDosenPa)) {
            $namaDosenPa = rtrim(trim($namaDosenPa), ', ');
            // Rapikan gelar dosen umum jika terpotong di portal
            $dosenTitleMap = [
                'NOVIANTI MUSPIROH' => 'Dr. Hj. Novianti Muspiroh, M.P.',
                'SALUKY'            => 'Dr. SALUKY, M.Kom',
                'HURIYAH'           => 'Dr. Hj. Huriyah, M.Pd',
                'AHMAD ASMUNI'      => 'Dr. H. Ahmad Asmuni, M.A',
                'MASRI\'AN'         => 'Dr. H. Masri’an, M.Pd.I',
                'KARTIMI'           => 'Dr. Kartimi, M.Pd',
            ];
            foreach ($dosenTitleMap as $rawKey => $fullTitle) {
                if (stripos($namaDosenPa, $rawKey) !== false && !str_contains($namaDosenPa, 'M.P') && !str_contains($namaDosenPa, 'M.Kom') && !str_contains($namaDosenPa, 'M.Pd') && !str_contains($namaDosenPa, 'M.A')) {
                    $namaDosenPa = $fullTitle;
                    break;
                }
            }
        }

        // Normalisasi Tahun Masuk & Semester
        $tahunMasuk = $merged['tahun_masuk'] ?? $merged['angkatan'] ?? null;
        if (empty($tahunMasuk) && strlen((string)$identifier) >= 2) {
            $prefixTahun = substr((string)$identifier, 0, 2);
            if (is_numeric($prefixTahun)) {
                $tahunMasuk = '20' . $prefixTahun;
            }
        }
        $tahunMasuk = (string) ($tahunMasuk ?: '2023');

        // Hitung Semester berjalan secara otomatis dan akurat dari tahun masuk (angkatan)
        $semester = $merged['semester'] ?? null;
        if (empty($semester)) {
            $thnInt = (int) $tahunMasuk;
            if ($thnInt < 100) {
                $thnInt += 2000;
            }

            // Acuan angkatan mahasiswa baru berjalan aktif (Tahun Akademik 2026/2027 Ganjil)
            // Angkatan 26 (2026) -> Semester 1 (Mahasiswa Baru)
            // Angkatan 25 (2025) -> Semester 3
            // Angkatan 24 (2024) -> Semester 5
            // Angkatan 23 (2023) -> Semester 7
            // Angkatan 22 (2022) -> Semester 9
            // Angkatan 21 (2021) -> Semester 11
            // Angkatan 20 (2020) -> Semester 13
            $tahunAcuan = 2026;
            $selisihTahun = max(0, $tahunAcuan - $thnInt);
            $semesterCalculated = 1 + ($selisihTahun * 2);
            $semester = (string) min(14, max(1, $semesterCalculated));
        }

        // Normalisasi nomor kontak telepon / hp
        $telepon = $merged['no_hp'] ?? $merged['no_telepon'] ?? $merged['telepon'] ?? $merged['nomor_hp'] ?? $merged['phone'] ?? null;

        // Normalisasi alamat
        $alamat = $merged['alamat'] ?? $merged['alamat_domisili'] ?? $merged['alamat_tinggal'] ?? null;

        $tempatLahir  = $merged['tempat_lahir'] ?? null;
        $tanggalLahir = $merged['tanggal_lahir'] ?? null;
        $fakultas     = $merged['fakultas_nama'] ?? $merged['fakultas'] ?? 'Fakultas Ilmu Tarbiyah dan Keguruan';

        return [
            'identifier'    => (string) $identifier,
            'nim'           => (string) $identifier,
            'nip'           => (string) ($merged['nip'] ?? $identifier),
            'name'          => (string) $name,
            'nama'          => (string) $name,
            'email'         => (string) $email,
            'role'          => $role,
            'prodi'         => $prodi,
            'prodi_kode'    => $prodiKode,
            'telepon'       => $telepon,
            'nomor_hp'      => $telepon,
            'nama_dosen_pa' => $namaDosenPa,
            'nip_dosen_pa'  => $nipDosenPa,
            'tempat_lahir'  => $tempatLahir,
            'tanggal_lahir' => $tanggalLahir,
            'fakultas'      => $fakultas,
            'semester'      => (string) $semester,
            'tahun_masuk'   => (string) $tahunMasuk,
            'alamat'        => $alamat,
            'token'         => $token,
            'raw_profile'   => $raw,
        ];
    }

    // =========================================================================
    // SIMULASI / MOCK LOCAL DEVELOPMENT & FALLBACK
    // =========================================================================

    /**
     * Login via Mock lokal (digunakan untuk development offline atau fallback saat API down).
     */
    protected function mockLogin(string $username, string $password): ?string
    {
        $mock = $this->getMockProfileData($username);
        if (!$mock) {
            return null;
        }

        // Verifikasi password mock jika tersedia
        $expectedPass = (string) ($mock['password'] ?? 'password123');
        $matches = ($password === $expectedPass);

        if (!$matches && (str_starts_with($expectedPass, '$2y$') || str_starts_with($expectedPass, '$2a$'))) {
            $matches = Hash::check($password, $expectedPass);
        }

        // Jika belum cocok, periksa juga apakah user ada di DB lokal dan password cocok dengan hash DB lokal
        if (!$matches) {
            try {
                $user = \App\Models\User::where('email', $mock['email'] ?? '')->first();
                if (!$user && !empty($mock['nim'])) {
                    $mhs = \App\Models\Mahasiswa::where('nim', $mock['nim'])->first();
                    $user = $mhs?->user;
                }
                if ($user && Hash::check($password, $user->password)) {
                    $matches = true;
                }
            } catch (\Throwable) {
                // Abaikan jika database belum terhubung
            }
        }

        if ($matches) {
            Log::info("Bridge SSO [MOCK]: Kredensial valid untuk '{$username}'");
            return 'mock_token_' . $username;
        }

        Log::warning("Bridge SSO [MOCK]: Password salah untuk user '{$username}'");
        return null;
    }

    /**
     * Membaca data profil mock dari storage/app/profil.json atau data default built-in.
     */
    public function getMockProfileData(string $username): ?array
    {
        $usernameLower = strtolower(trim($username));
        $allProfiles   = $this->loadProfilesFromJson();

        // 1. Cek dari default_accounts di profil.json
        if (isset($allProfiles['default_accounts']) && is_array($allProfiles['default_accounts'])) {
            foreach ($allProfiles['default_accounts'] as $key => $acc) {
                if (
                    $key === $usernameLower ||
                    strtolower($acc['username'] ?? '') === $usernameLower ||
                    strtolower($acc['nim'] ?? '') === $usernameLower ||
                    strtolower($acc['nip'] ?? '') === $usernameLower ||
                    strtolower($acc['email'] ?? '') === $usernameLower
                ) {
                    return $acc;
                }
            }
        }

        // 2. Cek dari users list di profil.json
        if (isset($allProfiles['users']) && is_array($allProfiles['users'])) {
            foreach ($allProfiles['users'] as $u) {
                if (
                    strtolower($u['username'] ?? '') === $usernameLower ||
                    strtolower($u['nim'] ?? '') === $usernameLower ||
                    strtolower($u['nip'] ?? '') === $usernameLower ||
                    strtolower($u['identifier'] ?? '') === $usernameLower ||
                    strtolower($u['email'] ?? '') === $usernameLower
                ) {
                    return $u;
                }
            }
        }

        // 3. Built-in Fallback akun demo umum jika profil.json tidak memiliki data akun
        $builtInDefaults = [
            '2388010037' => [
                'username'      => '2388010037',
                'nim'           => '2388010037',
                'password'      => 'password123',
                'role'          => 'mahasiswa',
                'nama'          => 'Siti Nurhaliza',
                'name'          => 'Siti Nurhaliza',
                'email'         => '2388010037@uinssc.ac.id',
                'prodi'         => 'Pendidikan Agama Islam (PAI)',
                'prodi_kode'    => 'PAI',
                'semester'      => '5',
                'tahun_masuk'   => '2023',
                'nomor_hp'      => '082198765432',
                'alamat'        => 'Jl. Sunan Gunung Jati No. 45 Cirebon',
                'tempat_lahir'  => 'Cirebon',
                'tanggal_lahir' => '2003-08-17',
                'nama_dosen_pa' => 'Dr. H. Ahmad Asmuni, M.A',
                'nip_dosen_pa'  => '196807101994031003',
                'fakultas'      => 'Fakultas Ilmu Tarbiyah dan Keguruan',
            ],
            '2388010021' => [
                'username'      => '2388010021',
                'nim'           => '2388010021',
                'password'      => 'password123',
                'role'          => 'mahasiswa',
                'nama'          => 'KHAERUL ANAM',
                'name'          => 'KHAERUL ANAM',
                'email'         => 'anaminformatika@mail.syekhnurjati.ac.id',
                'email_pribadi' => 'anamcirebonjeh@gmail.com',
                'prodi'         => 'S1 - INFORMATIKA (S1)',
                'prodi_kode'    => 'IF',
                'semester'      => '5',
                'tahun_masuk'   => '2023',
                'nomor_hp'      => '083140443663',
                'alamat'        => 'Dusun 05 / Blok Kliwon RT/RW 003/009 Desa Japura Lor Kecamatan Pangenan Kabupaten Cirebon',
                'tempat_lahir'  => 'Cirebon',
                'tanggal_lahir' => '2003-08-17',
                'nama_dosen_pa' => 'Dr. SALUKY, M.Kom',
                'nip_dosen_pa'  => '197809012005011003',
                'fakultas'      => 'Ilmu Tarbiyah dan Keguruan',
            ],
            '2388010001' => [
                'username'      => '2388010001',
                'nim'           => '2388010001',
                'password'      => 'password123',
                'role'          => 'mahasiswa',
                'nama'          => 'Mahasiswa Contoh FITK',
                'name'          => 'Mahasiswa Contoh FITK',
                'email'         => 'mahasiswa@uinssc.ac.id',
                'prodi'         => 'Pendidikan Agama Islam (PAI)',
                'prodi_kode'    => 'PAI',
                'semester'      => '5',
                'tahun_masuk'   => '2022',
                'nomor_hp'      => '081234567890',
                'alamat'        => 'Jl. Perjuangan By Pass Sunyaragi Cirebon',
                'tempat_lahir'  => 'Cirebon',
                'tanggal_lahir' => '2001-03-15',
                'nama_dosen_pa' => 'Dr. Saluky, M.Kom',
                'nip_dosen_pa'  => '197809012005011003',
                'fakultas'      => 'Fakultas Ilmu Tarbiyah dan Keguruan',
            ],
            '210101001' => [
                'username'      => '210101001',
                'nim'           => '210101001',
                'password'      => 'password123',
                'role'          => 'mahasiswa',
                'nama'          => 'Ahmad Fauzi (Bridge v2 Demo)',
                'name'          => 'Ahmad Fauzi (Bridge v2 Demo)',
                'email'         => '210101001@uinssc.ac.id',
                'prodi'         => 'Pendidikan Agama Islam (PAI)',
                'prodi_kode'    => 'PAI',
                'semester'      => '4',
                'tahun_masuk'   => '2023',
                'nomor_hp'      => '081298765432',
                'alamat'        => 'Jl. Perjuangan By Pass Sunyaragi Cirebon',
                'tempat_lahir'  => 'Cirebon',
                'tanggal_lahir' => '2002-04-10',
                'nama_dosen_pa' => 'Dr. H. Ahmad Asmuni, M.A',
                'nip_dosen_pa'  => '196807101994031003',
                'fakultas'      => 'Fakultas Ilmu Tarbiyah dan Keguruan',
            ],
            '198005122008011003' => [
                'username'    => '198005122008011003',
                'nip'         => '198005122008011003',
                'password'    => 'password123',
                'role'        => 'tu',
                'nama'        => 'Staf Tata Usaha FITK',
                'email'       => 'admin@uinssc.ac.id',
                'unit'        => 'Tata Usaha FITK',
                'jabatan'     => 'Staf Pelayanan Tata Usaha FITK',
                'nomor_hp'    => '081234567891',
            ],
        ];

        if (isset($builtInDefaults[$usernameLower])) {
            return $builtInDefaults[$usernameLower];
        }

        // Jika tidak ditemukan di profil.json maupun builtIn, tolak login (jangan karang data sembarang)
        return null;
    }

    /**
     * Memuat isi storage/app/profil.json dengan caching sederhana.
     */
    protected function loadProfilesFromJson(): array
    {
        if ($this->cachedMockData !== null) {
            return $this->cachedMockData;
        }

        $candidates = [
            storage_path('app/profil.json'),
            base_path('storage/app/profil.json'),
        ];

        foreach ($candidates as $path) {
            if (File::exists($path)) {
                $content = File::get($path);
                $decoded = json_decode($content, true);
                if (is_array($decoded)) {
                    $this->cachedMockData = $decoded;
                    return $this->cachedMockData;
                }
            }
        }

        $this->cachedMockData = [];
        return $this->cachedMockData;
    }
}

