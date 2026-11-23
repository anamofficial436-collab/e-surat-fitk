<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use App\Services\BridgeSSOService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    protected BridgeSSOService $bridgeSSO;

    public function __construct(BridgeSSOService $bridgeSSO)
    {
        $this->bridgeSSO = $bridgeSSO;
    }

    /**
     * Tampilkan halaman formulir login.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return $this->handleAuthenticatedRedirect(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi masuk (Login).
     *
     * Logika Alur:
     * 1. Jika input berformat Email -> Autentikasi lokal via database biasa (Admin/Mitra).
     * 2. Jika input berupa Angka / Alphanumeric (NIM/NIP) -> Autentikasi via REST API BridgeSSOService (SSO Kampus).
     * 3. Jika SSO berhasil -> Update or Create user lokal & relasi profilnya, login-kan sesi.
     * 4. Error Handling & Fallback -> Tangani offline/timeout dengan mode mock/fallback yang aman.
     */
    public function login(Request $request)
    {
        // Mendukung input 'login', 'username', atau 'email'
        $identifier = trim((string) ($request->input('login') ?? $request->input('username') ?? $request->input('email') ?? ''));
        $password   = (string) $request->input('password', '');

        if ($identifier === '' || $password === '') {
            return back()->withErrors([
                'login' => 'NIM / NIP / Email dan password wajib diisi.',
            ])->withInput($request->except('password'));
        }

        try {
            // =========================================================================
            // 1. INPUT FORMAT EMAIL -> AUTENTIKASI DATABASE LOKAL
            // =========================================================================
            if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
                $credentials = [
                    'email'    => $identifier,
                    'password' => $password,
                ];

                if (Auth::attempt($credentials, $request->boolean('remember'))) {
                    $request->session()->regenerate();
                    return $this->handleAuthenticatedRedirect(Auth::user(), $request);
                }

                return back()->withErrors([
                    'login' => 'Kredensial email atau password yang Anda masukkan tidak sesuai.',
                ])->withInput($request->except('password'));
            }

            // =========================================================================
            // 2. INPUT ANGKAT / ALPHANUMERIC (NIM / NIP) -> LEMPAR KE SSO BRIDGE API v2
            // =========================================================================
            $ssoData = $this->bridgeSSO->authenticate($identifier, $password);

            if (!$ssoData) {
                return back()->withErrors([
                    'login' => 'NIM/NIP atau password portal salah, atau koneksi ke server portal gagal.',
                ])->withInput($request->except('password'));
            }

            // =========================================================================
            // 3. SSO BERHASIL -> SIMPAN / PERBARUI DATA LOKAL DENGAN updateOrCreate()
            // =========================================================================
            $user = $this->syncUserFromSSO($identifier, $password, $ssoData);

            // Login ke sesi Laravel & regenerasi session ID untuk proteksi session fixation
            Auth::login($user, $request->boolean('remember'));
            $request->session()->regenerate();

            // Simpan Bearer token SSO ke sesi jika sewaktu-waktu dibutuhkan untuk panggilan API lanjutan
            if (!empty($ssoData['token'])) {
                $request->session()->put('sso_token', $ssoData['token']);
            }

            return $this->handleAuthenticatedRedirect($user, $request);

        } catch (\Throwable $e) {
            Log::error("Login Exception [{$identifier}]: " . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->withErrors([
                'login' => 'Terjadi gangguan sistem saat proses autentikasi. Silakan coba beberapa saat lagi.',
            ])->withInput($request->except('password'));
        }
    }

    /**
     * Sinkronisasi data User dan relasi profil lokal dari data SSO.
     */
    protected function syncUserFromSSO(string $identifier, string $password, array $ssoData): User
    {
        $email = !empty($ssoData['email']) ? $ssoData['email'] : "{$identifier}@uinssc.ac.id";
        $name  = $ssoData['name'] ?? $ssoData['nama'] ?? "Pengguna {$identifier}";
        $role  = strtolower((string) ($ssoData['role'] ?? 'mahasiswa'));

        // Cek apakah akun ini sudah ada sebelumnya di database lokal
        $existingUser = User::where('email', $email)->first();

        // Cari via relasi Mahasiswa jika belum ketemu by email
        if (!$existingUser && !empty($ssoData['nim'])) {
            $mhs = Mahasiswa::where('nim', $ssoData['nim'])->first();
            if ($mhs && $mhs->user) {
                $existingUser = $mhs->user;
            }
        }

        // Keamanan: Jika user lokal sebelumnya memiliki peran admin/staf, jangan turunkan ke mahasiswa
        if ($existingUser && $existingUser->isAdmin() && $role === 'mahasiswa') {
            $role = strtolower($existingUser->role);
        }

        // Simpan / update ke tabel users
        $user = User::updateOrCreate(
            ['email' => $email],
            [
                'name'     => $name,
                'role'     => $role,
                'password' => Hash::make($password),
            ]
        );

        // Sinkronisasi data profil berdasarkan peran
        if ($user->isAdmin()) {
            $this->syncAdminProfile($user, $ssoData);
        } else {
            $this->syncMahasiswaProfile($user, $identifier, $ssoData);
        }

        return $user;
    }

    /**
     * Sinkronisasi profil mahasiswa (tabel mahasiswa & prodi).
     */
    protected function syncMahasiswaProfile(User $user, string $identifier, array $ssoData): void
    {
        $nim       = $ssoData['nim'] ?? $identifier;
        $prodiKode = $ssoData['prodi_kode'] ?? null;
        $prodiNama = $ssoData['prodi'] ?? null;

        // 1. Cari entitas Program Studi yang paling akurat
        $prodi = $this->resolveProdi($prodiKode, $prodiNama, (string)$nim);

        // 2. Cari record mahasiswa berdasarkan user_id atau NIM untuk mencegah duplikasi unique key
        $mhs = Mahasiswa::where('user_id', $user->id)
            ->orWhere('nim', (string) $nim)
            ->first();

        if (!$mhs) {
            $mhs = new Mahasiswa();
            $mhs->user_id = $user->id;
            $mhs->nim     = (string) $nim;
        }

        $namaLengkap = $ssoData['nama'] ?? $ssoData['name'] ?? $user->name;

        $mhs->user_id      = $user->id;
        $mhs->nim          = (string) $nim;
        $mhs->nama_lengkap = (string) $namaLengkap;
        $mhs->prodi_id     = $prodi->id;
        $mhs->semester     = (string) ($ssoData['semester'] ?? ($mhs->semester ?: '5'));
        $mhs->tahun_masuk  = (string) ($ssoData['tahun_masuk'] ?? ($mhs->tahun_masuk ?: '2023'));

        // 3. Sinkronisasi Dosen Pembimbing Akademik (PA)
        $namaDosenPa     = $ssoData['nama_dosen_pa'] ?? $ssoData['dosen_pa'] ?? $ssoData['dosen_wali'] ?? $ssoData['pembimbing_akademik'] ?? $ssoData['nama_pa'] ?? null;
        $nipDosenPa      = $ssoData['nip_dosen_pa'] ?? $ssoData['nip_pa'] ?? $ssoData['dosen_wali_username'] ?? null;
        $gelarDepanPa    = $ssoData['dosen_wali_gelar_depan'] ?? $ssoData['gelar_depan_pa'] ?? $ssoData['gelar_depan_dosen_pa'] ?? null;
        $gelarBelakangPa = $ssoData['dosen_wali_gelar_belakang'] ?? $ssoData['gelar_belakang_pa'] ?? $ssoData['gelar_belakang_dosen_pa'] ?? null;

        if (!empty($namaDosenPa) || !empty($nipDosenPa)) {
            $formattedDosenPa = \App\Services\DosenService::formatNamaGelar($namaDosenPa, $nipDosenPa, $gelarDepanPa, $gelarBelakangPa);
            $mhs->nama_dosen_pa = $formattedDosenPa;
        }
        if (!empty($nipDosenPa)) {
            $mhs->nip_dosen_pa = $nipDosenPa;
        }

        // 4. Kontak, Alamat, Tempat & Tanggal Lahir
        if (!empty($ssoData['telepon']) || !empty($ssoData['nomor_hp'])) {
            $mhs->nomor_hp = $ssoData['telepon'] ?? $ssoData['nomor_hp'];
        }
        if (!empty($ssoData['alamat'])) {
            $mhs->alamat = $ssoData['alamat'];
        }
        if (!empty($ssoData['tempat_lahir'])) {
            $mhs->tempat_lahir = $ssoData['tempat_lahir'];
        }
        if (!empty($ssoData['tanggal_lahir'])) {
            $mhs->tanggal_lahir = $ssoData['tanggal_lahir'];
        }

        $mhs->save();

        // 5. Pastikan nama akun user di tabel users selaras
        if ($user->name !== $mhs->nama_lengkap) {
            $user->name = $mhs->nama_lengkap;
            $user->save();
        }
    }

    /**
     * Cari entitas Program Studi yang paling akurat berdasarkan kode atau nama.
     */
    protected function resolveProdi(?string $kode, ?string $nama, ?string $nim = null): Prodi
    {
        // 0. Akun khusus mahasiswa Informatika contoh (2388010021)
        if (strval($nim) === '2388010021') {
            $p = Prodi::where('kode_prodi', 'IF')->first();
            if ($p) {
                return $p;
            }
        }

        // 1. Cari berdasarkan kode prodi persis (e.g. IF, PAI, MPI, PBA, dsb)
        if (!empty($kode)) {
            $p = Prodi::where('kode_prodi', $kode)->first();
            if ($p) {
                return $p;
            }
        }

        // 2. Jika ada nama prodi (misal: "S1 - INFORMATIKA (S1)", "Informatika", "Manajemen Pendidikan Islam")
        if (!empty($nama)) {
            if (stripos($nama, 'informatika') !== false) {
                $p = Prodi::where('kode_prodi', 'IF')->first();
                if ($p) {
                    return $p;
                }
            }

            // Coba pencarian langsung LIKE
            $p = Prodi::where('nama_prodi', 'LIKE', '%' . trim($nama) . '%')->first();
            if ($p) {
                return $p;
            }

            // Bersihkan label jenjang seperti S1, S2, D3, tanda kurung, dsb
            $cleaned = preg_replace('/^(S1|S2|S3|D3|D4)\s*[-–]\s*/i', '', trim($nama));
            $cleaned = preg_replace('/\s*\((S1|S2|S3|D3|D4)\)/i', '', $cleaned);
            $cleaned = trim(preg_replace('/\s*\(.*?\)/', '', $cleaned));

            if (!empty($cleaned)) {
                $p = Prodi::where('nama_prodi', 'LIKE', '%' . $cleaned . '%')
                    ->orWhere('kode_prodi', $cleaned)
                    ->first();
                if ($p) {
                    return $p;
                }

                // Cek pencocokan dua arah dengan daftar semua prodi
                foreach (Prodi::all() as $item) {
                    $baseDbName = trim(preg_replace('/\s*\(.*?\)/', '', $item->nama_prodi));
                    if (
                        strcasecmp($baseDbName, $cleaned) === 0 ||
                        stripos($cleaned, $baseDbName) !== false ||
                        stripos($baseDbName, $cleaned) !== false ||
                        stripos($nama, $item->kode_prodi) !== false
                    ) {
                        return $item;
                    }
                }
            }
        }

        // 3. Fallback digit NIM jika ada
        if (!empty($nim) && strlen($nim) >= 6) {
            $digitJurusan = substr($nim, 4, 2);
            $prodiMap = [
                '01' => 'PAI',
                '02' => 'PBA',
                '03' => 'TBI',
                '04' => 'TIPS',
                '05' => 'TMAT',
                '06' => 'TBIO',
                '07' => 'TBIN',
                '08' => 'TKIM',
                '09' => 'PGMI',
                '10' => 'PIAUD',
                '11' => 'MPI',
                '12' => 'IF',
                '13' => 'MAT',
            ];

            if (isset($prodiMap[$digitJurusan])) {
                $p = Prodi::where('kode_prodi', $prodiMap[$digitJurusan])->first();
                if ($p) {
                    return $p;
                }
            }
        }

        // 4. Default fallback
        return Prodi::where('kode_prodi', 'PAI')->first() ?? Prodi::first();
    }

    /**
     * Sinkronisasi profil admin/staf (tabel admins).
     */
    protected function syncAdminProfile(User $user, array $ssoData): void
    {
        $isSuper = $user->isSuperAdmin() || ($ssoData['role'] ?? '') === 'superadmin';
        $defaultJabatan = $isSuper ? 'Super Administrator FITK' : 'Staf Tata Usaha FITK';

        Admin::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nama'           => $user->name,
                'jabatan'        => $ssoData['jabatan'] ?? $ssoData['unit'] ?? $defaultJabatan,
                'is_super_admin' => $isSuper,
            ]
        );
    }

    /**
     * Pengalihan rute setelah autentikasi berhasil sesuai peran (Role-based redirect).
     */
    protected function handleAuthenticatedRedirect(User $user, ?Request $request = null)
    {
        $userRole = strtolower(trim((string) $user->role));
        $isAdmin  = in_array($userRole, ['admin', 'tu', 'superadmin'], true) || (method_exists($user, 'isAdmin') && $user->isAdmin());

        if ($isAdmin) {
            $intended = redirect()->getIntendedUrl();
            if ($intended && str_contains($intended, '/admin')) {
                return redirect()->intended(route('admin.dashboard'));
            }

            $request?->session()->forget('url.intended');
            return redirect()->route('admin.dashboard');
        }

        // Pengguna Mahasiswa: pastikan tidak terlempar ke URL admin yang tersisa di sesi intended
        $intended = redirect()->getIntendedUrl();
        if ($intended && str_contains($intended, '/admin')) {
            $request?->session()->forget('url.intended');
            return redirect()->route('mahasiswa.dashboard');
        }

        return redirect()->intended(route('mahasiswa.dashboard'));
    }

    /**
     * Logout pengguna dari sesi lokal dan panggil endpoint logout SSO jika tersedia.
     */
    public function logout(Request $request)
    {
        $ssoToken = $request->session()->get('sso_token');
        if (!empty($ssoToken) && is_string($ssoToken)) {
            try {
                $this->bridgeSSO->logout($ssoToken);
            } catch (\Throwable $e) {
                Log::info('Bridge SSO Logout: ' . $e->getMessage());
            }
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
