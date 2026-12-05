<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AkunController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CuacaController;
use App\Http\Controllers\HargaGetahController;
use App\Http\Controllers\HasilSadapanController;
use App\Http\Controllers\InfoController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PengepulController;
use App\Http\Controllers\SocialAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes (SIPKaret - Sistem Informasi Petani Karet)
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. RUTE PUBLIK & INFORMASI UMUM (Dapat diakses siapapun)
// ==========================================
Route::get('/', [BerandaController::class, 'landing'])->name('landing');
Route::get('/tentang', [InfoController::class, 'tentang'])->name('tentang');
Route::get('/panduan', [InfoController::class, 'panduan'])->name('panduan');
Route::get('/kontak', [InfoController::class, 'kontak'])->name('kontak');
Route::post('/kontak', [InfoController::class, 'kirimKontak'])->middleware('throttle:5,1')->name('kontak.kirim');
Route::view('/kebijakan-privasi', 'public.kebijakan-privasi')->name('privasi');
Route::redirect('/kebijakan-privasi-doc', '/kebijakan-privasi')->name('kebijakan-privasi');
Route::view('/video', 'public.video')->name('video');
Route::view('/fitur-mendatang', 'public.fitur-mendatang')->name('fitur-mendatang');
Route::view('/karakter', 'public.karakter')->name('karakter');
Route::view('/game', 'public.game')->name('game');

// ==========================================
// 2. RUTE GUEST (Hanya sebelum login)
// ==========================================
Route::middleware('guest')->group(function (): void {
    // Login (Kata Sandi, Kode OTP Email, dan Kunci Layar HP/PC)
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
    Route::post('/login/kirim-otp', [AuthController::class, 'sendLoginOtp'])->middleware('throttle:5,1')->name('login.otp');
    Route::post('/login/biometrik/challenge', [AuthController::class, 'biometricLoginChallenge'])->middleware('throttle:10,1')->name('login.biometrik.challenge');

    // Verifikasi 2 Langkah saat Login
    Route::get('/verifikasi-2-langkah', [AuthController::class, 'showTwoFactorChallenge'])->name('two-factor.challenge');
    Route::post('/verifikasi-2-langkah', [AuthController::class, 'verifyTwoFactorChallenge'])->middleware('throttle:10,1')->name('two-factor.verify');

    // Register
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.submit');

    // Otentikasi Sosial Resmi (Google & Facebook)
    Route::get('/auth/{provider}', [SocialAuthController::class, 'redirectToProvider'])->name('auth.social');
    Route::get('/auth/{provider}/callback', [SocialAuthController::class, 'handleProviderCallback'])->name('auth.social.callback');
});

// ==========================================
// RUTE LUPA & ATUR ULANG KATA SANDI (Dapat diakses Guest maupun Pengguna yang Sedang Login)
// ==========================================
Route::get('/lupa-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');
Route::post('/lupa-password', [PasswordResetController::class, 'sendResetLink'])->middleware('throttle:5,1')->name('password.email');
Route::get('/reset-password/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->middleware('throttle:5,1')->name('password.update');
Route::get('/reset-password-berhasil', [PasswordResetController::class, 'showSuccess'])->name('password.success');

// ==========================================
// 3. RUTE FITUR APLIKASI PETANI (Wajib Login role:petani,admin)
// ==========================================
Route::middleware(['auth', 'role:petani,admin'])->group(function (): void {
    // 1. Beranda Petani (Dashboard Pribadi)
    Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');

    // 2. Fitur Cuaca & Rekomendasi Sadap Real-Time
    Route::get('/cuaca', [CuacaController::class, 'index'])->name('cuaca');
    Route::match(['get', 'post'], '/cuaca/refresh', [CuacaController::class, 'refresh'])->name('cuaca.refresh');

    // 3. Fitur Catat Hasil Sadapan
    Route::get('/catat-hasil', [HasilSadapanController::class, 'catatHasil'])->name('catat-hasil');
    Route::post('/catat-hasil/simpan', [HasilSadapanController::class, 'simpanHasil'])->name('catat-hasil.simpan');
    Route::post('/hasil-sadapan/store', [HasilSadapanController::class, 'simpanHasil'])->name('hasil-sadapan.store');
    Route::put('/hasil-sadapan/{id}', [HasilSadapanController::class, 'update'])->name('hasil-sadapan.update');
    Route::delete('/hasil-sadapan/{id}', [HasilSadapanController::class, 'destroy'])->name('hasil-sadapan.destroy');

    // 4. Fitur Harga Getah & Transaksi Penjualan
    Route::get('/harga-getah', [HargaGetahController::class, 'index'])->name('harga-getah');
    Route::get('/harga-jual', [HargaGetahController::class, 'index'])->name('harga-jual');
    Route::post('/harga-getah/store-harga', [HargaGetahController::class, 'storeHarga'])->middleware('role:admin')->name('harga-getah.store-harga');
    Route::post('/harga-getah/store-penjualan', [HargaGetahController::class, 'storePenjualan'])->name('harga-getah.store-penjualan');
    Route::put('/harga-getah/penjualan/{id}', [HargaGetahController::class, 'updatePenjualan'])->name('harga-getah.update-penjualan');
    Route::delete('/harga-getah/penjualan/{id}', [HargaGetahController::class, 'destroyPenjualan'])->name('harga-getah.destroy-penjualan');
    Route::post('/harga-getah/penjualan/{id}/pulihkan', [HargaGetahController::class, 'restorePenjualan'])->name('harga-getah.restore-penjualan');
    Route::delete('/harga-getah/penjualan/{id}/permanen', [HargaGetahController::class, 'forceDestroyPenjualan'])->name('harga-getah.force-destroy-penjualan');

    // 5. Fitur Riwayat Sadapan & Pembukuan
    Route::get('/riwayat', [HasilSadapanController::class, 'riwayat'])->name('riwayat');
    Route::get('/hasil-sadapan', [HasilSadapanController::class, 'riwayat'])->name('hasil-sadapan');

    // 6. Direktori Pembeli / Pengepul untuk Petani
    Route::get('/daftar-pengepul', [PengepulController::class, 'daftarPengepul'])->name('petani.pengepul');
});

// ==========================================
// 4. RUTE KHUSUS PEMBELI / PENGEPUL (RBAC role:pengepul,admin)
// ==========================================
Route::middleware(['auth', 'role:pengepul,admin'])->prefix('pengepul')->name('pengepul.')->group(function (): void {
    Route::get('/', [PengepulController::class, 'dashboard'])->name('dashboard');
    Route::get('/harga', [PengepulController::class, 'harga'])->name('harga');
    Route::post('/harga', [PengepulController::class, 'updateHarga'])->name('harga.update');
    Route::get('/petani', [PengepulController::class, 'daftarPetani'])->name('petani');
});

// ==========================================
// 5. RUTE BERSAMA PENGGUNA TERAUTENTIKASI (Akun, Keamanan, Chat Petani <-> Pengepul, Logout)
// ==========================================
Route::middleware(['auth', 'role:petani,pengepul,admin'])->group(function (): void {
    // Chat Terhubung Petani <-> Pembeli
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/unread-count', [ChatController::class, 'unreadCount'])->name('chat.unread');
    Route::get('/chat/inbox', [ChatController::class, 'inbox'])->name('chat.inbox');
    Route::post('/chat/e2ee/kunci', [ChatController::class, 'saveE2eeKey'])->name('chat.e2ee.key');
    Route::get('/chat/e2ee/cadangan', [ChatController::class, 'getE2eeKeyBackup'])->name('chat.e2ee.backup');
    Route::post('/chat/mulai', [ChatController::class, 'start'])->name('chat.start');
    Route::post('/chat/siapkan', [ChatController::class, 'ensureConversation'])->name('chat.ensure');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->whereNumber('conversation')->name('chat.show');
    Route::get('/chat/{conversation}/pesan', [ChatController::class, 'poll'])->whereNumber('conversation')->name('chat.poll');
    Route::get('/chat/{conversation}/lampiran/{message}', [ChatController::class, 'downloadAttachment'])
        ->whereNumber(['conversation', 'message'])
        ->name('chat.attachment');
    Route::post('/chat/{conversation}/kirim', [ChatController::class, 'send'])
        ->whereNumber('conversation')
        ->middleware('throttle:30,1')
        ->name('chat.send');
    Route::patch('/chat/{conversation}/pesan/{message}', [ChatController::class, 'updateMessage'])
        ->whereNumber(['conversation', 'message'])
        ->name('chat.message.update');
    Route::post('/chat/{conversation}/pesan/{message}/buka-sekali-lihat', [ChatController::class, 'openViewOnce'])
        ->whereNumber(['conversation', 'message'])
        ->name('chat.message.view-once');
    Route::delete('/chat/{conversation}/pesan/{message}', [ChatController::class, 'destroyMessage'])
        ->whereNumber(['conversation', 'message'])
        ->name('chat.message.destroy');
    Route::post('/chat/{conversation}/bersihkan', [ChatController::class, 'clearForMe'])
        ->whereNumber('conversation')
        ->name('chat.clear');

    // Akun Saya, Foto Profil Galeri, Keamanan Sesi, Verifikasi 2 Langkah, Privasi & Hapus Akun Mandiri
    Route::get('/akun', [AkunController::class, 'index'])->name('akun');
    Route::get('/akun/edit-profil', [AkunController::class, 'editProfile'])->name('akun.edit-profil');
    Route::post('/akun/profil', [AkunController::class, 'updateProfile'])->name('akun.profil');
    Route::post('/akun/foto', [AkunController::class, 'updateAvatar'])->middleware('throttle:15,1')->name('akun.avatar.update');
    Route::delete('/akun/foto', [AkunController::class, 'destroyAvatar'])->middleware('throttle:15,1')->name('akun.avatar.destroy');
    Route::get('/pengguna/{user}/foto', [AkunController::class, 'showAvatar'])->whereNumber('user')->name('user.avatar');
    Route::post('/akun/password', [AkunController::class, 'updatePassword'])->middleware('throttle:10,1')->name('akun.password');
    Route::post('/akun/privasi', [AkunController::class, 'updatePrivacy'])->name('akun.privasi');
    Route::post('/akun/verifikasi-2-langkah/mulai', [AkunController::class, 'startTwoFactorSetup'])->middleware('throttle:10,1')->name('akun.two-factor.start');
    Route::post('/akun/verifikasi-2-langkah/konfirmasi', [AkunController::class, 'confirmTwoFactorSetup'])->middleware('throttle:10,1')->name('akun.two-factor.confirm');
    Route::delete('/akun/verifikasi-2-langkah/batal', [AkunController::class, 'cancelTwoFactorSetup'])->name('akun.two-factor.cancel');
    Route::delete('/akun/verifikasi-2-langkah', [AkunController::class, 'disableTwoFactor'])->middleware('throttle:10,1')->name('akun.two-factor.disable');
    Route::delete('/akun/sesi/{id}', [AkunController::class, 'revokeDeviceSession'])->name('akun.sesi.revoke');
    Route::delete('/akun/sesi-lain', [AkunController::class, 'revokeOtherDeviceSessions'])->name('akun.sesi.revoke-others');
    Route::post('/sesi/perpanjang', [AkunController::class, 'extendSession'])->name('sesi.perpanjang');
    Route::post('/akun/hapus/kirim-otp', [AkunController::class, 'sendDeleteOtp'])->middleware('throttle:5,1')->name('akun.hapus.otp');
    Route::post('/akun/biometrik/challenge', [AkunController::class, 'biometricChallenge'])->middleware('throttle:10,1')->name('akun.biometrik.challenge');
    Route::post('/akun/biometrik/daftar', [AkunController::class, 'registerBiometric'])->middleware('throttle:10,1')->name('akun.biometrik.register');
    Route::delete('/akun/hapus', [AkunController::class, 'destroyAccount'])->middleware('throttle:5,1')->name('akun.hapus');

    // Logout Aman
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// ==========================================
// 6. RUTE KHUSUS ADMINISTRATOR (RBAC role:admin)
// ==========================================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    // Dashboard Admin
    Route::get('/', [AdminController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Manajemen Pengguna (Cari, Filter, Ubah Peran, Moderasi Lapak Pengepul, Hapus)
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::patch('/users/{id}/role', [AdminController::class, 'updateUserRole'])->name('users.role');
    Route::patch('/users/{id}/toggle-lapak', [AdminController::class, 'togglePengepulStatus'])->name('users.toggle-lapak');
    Route::delete('/users/{id}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Redirect rute lama /admin/kontak ke Dashboard Admin (bantuan difokuskan lewat WhatsApp & Email)
    Route::redirect('/kontak', '/admin/dashboard');
});
