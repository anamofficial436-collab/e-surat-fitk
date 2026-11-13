<?php

use App\Http\Controllers\Admin\AkunController as AdminAkunController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JenisSuratController as AdminJenisSuratController;
use App\Http\Controllers\Admin\PejabatController as AdminPejabatController;
use App\Http\Controllers\Admin\PengajuanController as AdminPengajuanController;
use App\Http\Controllers\Admin\PengaturanController as AdminPengaturanController;
use App\Http\Controllers\Admin\ProfilController as AdminProfilController;
use App\Http\Controllers\Admin\ProgramStudiController as AdminProgramStudiController;
use App\Http\Controllers\Admin\SuratController as AdminSuratController;
use App\Http\Controllers\Api\BridgeApiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\DraftController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LetterRequestController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\PengajuanController as MahasiswaPengajuanController;
use App\Http\Controllers\Mahasiswa\ProfilController as MahasiswaProfilController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerifikasiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — E-Surat FITK (Laravel 13)
|--------------------------------------------------------------------------
*/

// 1. Landing Page Publik & Panduan Resmi
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/panduan', [LandingController::class, 'guide'])->name('panduan');

// Switcher Bahasa Real-Time (ID, EN, AR)
Route::get('/lang/{locale}', function (string $locale) {
    if (in_array($locale, ['id', 'en', 'ar'], true)) {
        session(['locale' => $locale]);
        cookie()->queue(cookie('locale', $locale, 60 * 24 * 365));
    }
    return redirect()->back();
})->name('lang.switch');

// 2. Rute Publik Unduh Draf Template Lembar Persetujuan (tanpa login, throttle 5/menit)
Route::get('/draf/{jenis}', [DraftController::class, 'show'])
    ->middleware('throttle:5,1')
    ->name('draft.show')
    ->where('jenis', 'cuti|mutasi|aktif|aktif-kuliah');

// Rute Draf Terisi / Khusus Mahasiswa (LetterRequestController)
Route::get('/persetujuan/draf/{jenis}', [LetterRequestController::class, 'downloadDraft'])
    ->name('letter-request.draft')
    ->where('jenis', 'cuti|mutasi|aktif|aktif-kuliah');
Route::get('/mahasiswa/template-persetujuan/{jenis}', [LetterRequestController::class, 'downloadDraft'])
    ->name('mahasiswa.template-persetujuan')
    ->where('jenis', 'cuti|mutasi|aktif|aktif-kuliah');

// 3. Autentikasi — Login / Logout
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::match(['get', 'post'], '/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// 4. Redirect umum /dashboard ──> sesuai peran (admin, tu, superadmin ke admin.dashboard)
Route::get('/dashboard', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }
    $user = auth()->user();
    $role = strtolower(trim((string) $user->role));
    $isAdmin = in_array($role, ['admin', 'tu', 'superadmin'], true) || (method_exists($user, 'isAdmin') && $user->isAdmin());

    return redirect($isAdmin
        ? route('admin.dashboard')
        : route('mahasiswa.dashboard'));
})->middleware('auth')->name('dashboard');

// 5. Fitur Edit Profil & Unggah Foto Avatar Mahasiswa (Auth)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'index'])->name('profile.edit');
    Route::match(['post', 'put'], '/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Berkas Route Privat (dengan cek hak akses pemilik / admin)
    Route::get('/berkas/{id}', [BerkasController::class, 'show'])->name('berkas.show');

    // Cetak Surat (Bisa diakses Mahasiswa pemilik pengajuan atau Admin)
    Route::get('/surat/{id}/cetak', [AdminSuratController::class, 'cetak'])->name('surat.cetak');

    // Unggah ulang dokumen PDF ber-TTD DocuSign
    Route::post('/pengajuan/{id}/reupload-docusign', [LetterRequestController::class, 'reuploadDocusign'])->name('letter-request.reupload');
});

// Verifikasi Surat Publik (Scan QR Code & Cek Token)
Route::get('/verifikasi/{kode}', [VerifikasiController::class, 'show'])->name('verifikasi');
Route::post('/surat/cek-token', [VerifikasiController::class, 'cekToken'])->name('surat.cek-token');

// 6. Mahasiswa Routes
Route::middleware(['auth', 'role:MAHASISWA'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pengajuan', [MahasiswaPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/buat', [MahasiswaPengajuanController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan', [MahasiswaPengajuanController::class, 'store'])->name('pengajuan.store');
        Route::get('/pengajuan/{id}', [MahasiswaPengajuanController::class, 'show'])->name('pengajuan.show');
        Route::get('/pengajuan/{id}/cetak', [AdminSuratController::class, 'cetak'])->name('pengajuan.cetak');
        Route::get('/pengajuan/{id}/revisi', [MahasiswaPengajuanController::class, 'revisiForm'])->name('pengajuan.revisi');
        Route::post('/pengajuan/{id}/revisi', [MahasiswaPengajuanController::class, 'resubmit'])->name('pengajuan.resubmit');
        Route::get('/riwayat', [MahasiswaPengajuanController::class, 'riwayat'])->name('riwayat');
        Route::get('/profil', [MahasiswaProfilController::class, 'index'])->name('profil');
        Route::get('/panduan', [LandingController::class, 'mahasiswaGuide'])->name('panduan');
        Route::get('/template-persetujuan/{jenis}', [MahasiswaPengajuanController::class, 'downloadTemplate'])->name('template.persetujuan');
    });

// Verifikasi Lembar Persetujuan oleh Staf TU
Route::middleware(['auth', 'role:ADMIN'])->group(function () {
    Route::post('/admin/pengajuan/{id}/verifikasi-selesai', [LetterRequestController::class, 'verifikasiSelesai'])->name('letter-request.verifikasi-selesai');
});

// 7. Admin Routes
Route::middleware(['auth', 'role:ADMIN'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [AdminProfilController::class, 'index'])->name('profil');
        Route::put('/profil', [AdminProfilController::class, 'update'])->name('profil.update');
        Route::post('/profil/password', [AdminProfilController::class, 'updatePassword'])->name('profil.password');

        // Pengajuan Masuk
        Route::get('/pengajuan', [AdminPengajuanController::class, 'index'])->name('pengajuan.index');
        Route::get('/pengajuan/{id}', [AdminPengajuanController::class, 'show'])->name('pengajuan.show');
        Route::delete('/pengajuan/{id}', [AdminPengajuanController::class, 'destroy'])->name('pengajuan.destroy');
        Route::post('/pengajuan/{id}/tolak', [AdminPengajuanController::class, 'tolak'])->name('pengajuan.tolak');
        Route::post('/pengajuan/{id}/tandai-berkas', [AdminPengajuanController::class, 'tandaiBerkas'])->name('pengajuan.tandai-berkas');
        Route::post('/pengajuan/{id}/setujui', [AdminPengajuanController::class, 'setujui'])->name('pengajuan.setujui');
        Route::post('/pengajuan/{id}/revisi', [AdminPengajuanController::class, 'ajukanRevisi'])->name('pengajuan.revisi');

        // Surat Diterbitkan
        Route::get('/surat', [AdminSuratController::class, 'index'])->name('surat.index');
        Route::get('/surat/{id}', [AdminSuratController::class, 'show'])->name('surat.show');
        Route::post('/pengajuan/{id}/terbitkan', [AdminSuratController::class, 'terbitkan'])->name('surat.terbitkan');
        Route::get('/surat/{id}/cetak', [AdminSuratController::class, 'cetak'])->name('surat.cetak');

        // Jenis Surat
        Route::get('/jenis-surat', [AdminJenisSuratController::class, 'index'])->name('jenis-surat.index');
        Route::get('/jenis-surat/buat', [AdminJenisSuratController::class, 'create'])->name('jenis-surat.create');
        Route::post('/jenis-surat', [AdminJenisSuratController::class, 'store'])->name('jenis-surat.store');
        Route::get('/jenis-surat/{id}/edit', [AdminJenisSuratController::class, 'edit'])->name('jenis-surat.edit');
        Route::put('/jenis-surat/{id}', [AdminJenisSuratController::class, 'update'])->name('jenis-surat.update');
        Route::delete('/jenis-surat/{id}', [AdminJenisSuratController::class, 'destroy'])->name('jenis-surat.destroy');
        Route::post('/jenis-surat/{id}/toggle', [AdminJenisSuratController::class, 'toggleAktif'])->name('jenis-surat.toggle');
        Route::get('/jenis-surat/{id}/persyaratan', [AdminJenisSuratController::class, 'persyaratan'])->name('jenis-surat.persyaratan');
        Route::post('/jenis-surat/{id}/persyaratan', [AdminJenisSuratController::class, 'tambahPersyaratan'])->name('jenis-surat.persyaratan.store');
        Route::delete('/persyaratan/{id}', [AdminJenisSuratController::class, 'hapusPersyaratan'])->name('persyaratan.destroy');

        // Program Studi
        Route::get('/program-studi', [AdminProgramStudiController::class, 'index'])->name('program-studi.index');
        Route::post('/program-studi', [AdminProgramStudiController::class, 'store'])->name('program-studi.store');
        Route::put('/program-studi/{id}', [AdminProgramStudiController::class, 'update'])->name('program-studi.update');
        Route::delete('/program-studi/{id}', [AdminProgramStudiController::class, 'destroy'])->name('program-studi.destroy');
        Route::post('/program-studi/{id}/toggle', [AdminProgramStudiController::class, 'toggleAktif'])->name('program-studi.toggle');

        // Kelola Akun Admin
        Route::get('/akun', [AdminAkunController::class, 'index'])->name('akun.index');
        Route::post('/akun', [AdminAkunController::class, 'store'])->name('akun.store');
        Route::put('/akun/{id}', [AdminAkunController::class, 'update'])->name('akun.update');
        Route::delete('/akun/{id}', [AdminAkunController::class, 'destroy'])->name('akun.destroy');
        Route::post('/akun/{id}/toggle-super', [AdminAkunController::class, 'toggleSuperAdmin'])->name('akun.toggle-super');
        Route::post('/akun/{id}/reset-password', [AdminAkunController::class, 'resetPassword'])->name('akun.reset-password');

        // Pengaturan Sistem
        Route::get('/pengaturan', [AdminPengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('/pengaturan', [AdminPengaturanController::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/logo', [AdminPengaturanController::class, 'uploadLogo'])->name('pengaturan.logo');

        // CRUD Pejabat Penandatangan
        Route::post('/pejabat', [AdminPejabatController::class, 'store'])->name('pejabat.store');
        Route::put('/pejabat/{id}', [AdminPejabatController::class, 'update'])->name('pejabat.update');
        Route::post('/pejabat/{id}/toggle', [AdminPejabatController::class, 'toggleAktif'])->name('pejabat.toggle');
        Route::delete('/pejabat/{id}', [AdminPejabatController::class, 'destroy'])->name('pejabat.destroy');
    });

// 8. Bridge API v2 Endpoints (Auth & Profil untuk integrasi demo & Postman collection)
Route::prefix('api/v2')->group(function () {
    Route::post('/portal/login', [BridgeApiController::class, 'login']);
    Route::get('/profil', [BridgeApiController::class, 'profil']);
    Route::post('/logout', [BridgeApiController::class, 'logout']);
});
