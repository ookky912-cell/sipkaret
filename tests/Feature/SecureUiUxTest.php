<?php

use App\Models\Penjualan;
use App\Models\User;
use App\Models\UserDeviceSession;
use App\Services\TotpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('kebijakan kata sandi menolak daftar sandi umum dan menerima passphrase ber-spasi', function (): void {
    // Tolak sandi lemah pada registrasi
    $this->post('/register', [
        'nama_lengkap' => 'Petani Uji',
        'email' => 'uji.nist@example.com',
        'password' => '12345678',
        'password_confirmation' => '12345678',
    ])->assertSessionHasErrors('password');

    // Terima passphrase panjang dengan spasi
    $this->post('/register', [
        'nama_lengkap' => 'Petani Uji',
        'email' => 'uji.nist@example.com',
        'password' => 'kebun karet riau subur 2026',
        'password_confirmation' => 'kebun karet riau subur 2026',
    ])->assertRedirect(route('beranda'));

    $this->assertDatabaseHas('users', ['email' => 'uji.nist@example.com']);
});

test('alur lengkap aktivasi, login TOTP, kode cadangan sekali pakai, dan nonaktifkan verifikasi 2 langkah', function (): void {
    $totp = app(TotpService::class);
    $user = User::create([
        'nama_lengkap' => 'Petani 2FA',
        'email' => 'petani.2fa@example.com',
        'password' => Hash::make('kebun karet aman 2026'),
    ]);

    // 1. Mulai aktivasi -> simpan secret sementara di sesi
    $this->actingAs($user)
        ->post(route('akun.two-factor.start'))
        ->assertRedirect(route('akun').'#keamanan-2fa');

    $pendingSecret = session('pending_2fa_secret');
    expect($pendingSecret)->toBeString()->not->toBeEmpty();

    // 2. Kode salah harus ditolak
    $this->actingAs($user)
        ->post(route('akun.two-factor.confirm'), ['two_factor_code' => '000000'])
        ->assertSessionHasErrors('two_factor_code');
    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();

    // 3. Kode TOTP benar mengaktifkan 2FA & menerbitkan 8 kode cadangan
    $validCode = $totp->generateCurrentCode($pendingSecret);
    $confirmResp = $this->actingAs($user)
        ->post(route('akun.two-factor.confirm'), ['two_factor_code' => $validCode])
        ->assertRedirect(route('akun').'#keamanan-2fa')
        ->assertSessionHas('fresh_recovery_codes');

    $recoveryCodes = session('fresh_recovery_codes');
    expect($recoveryCodes)->toBeArray()->toHaveCount(8);
    expect($user->fresh()->hasTwoFactorEnabled())->toBeTrue();

    // 4. Logout lalu login ulang -> wajib melewati layar Verifikasi 2 Langkah
    $this->actingAs($user)->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();

    $this->post(route('login.submit'), [
        'email' => 'petani.2fa@example.com',
        'password' => 'kebun karet aman 2026',
    ])->assertRedirect(route('two-factor.challenge'));
    $this->assertGuest();

    // 5. Masuk dengan salah satu kode cadangan sekali pakai
    $usedRecoveryCode = $recoveryCodes[0];
    $this->post(route('two-factor.verify'), [
        'method' => 'recovery',
        'recovery_code' => $usedRecoveryCode,
        'trust_device' => '1',
    ])
        ->assertRedirect(route('beranda'))
        ->assertCookie('sipkaret_trusted_device');

    $this->assertAuthenticatedAs($user);

    // Pastikan kode cadangan yang sudah dipakai langsung hangus (sisa 7 kode)
    $remaining = json_decode(Crypt::decryptString((string) $user->fresh()->two_factor_recovery_codes), true);
    expect($remaining)->toHaveCount(7)->not->toContain($usedRecoveryCode);

    // 6. Nonaktifkan 2FA menolak sandi salah dan menerima sandi benar
    $this->actingAs($user->fresh())
        ->delete(route('akun.two-factor.disable'), ['password_disable_2fa' => 'salah'])
        ->assertSessionHasErrors('password_disable_2fa');

    $this->actingAs($user->fresh())
        ->delete(route('akun.two-factor.disable'), ['password_disable_2fa' => 'kebun karet aman 2026'])
        ->assertRedirect(route('akun').'#keamanan-2fa');

    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('pengelolaan perangkat sesi aktif, keluar perangkat lain, dan perpanjang sesi bekerja', function (): void {
    $user = User::create([
        'nama_lengkap' => 'Petani Sesi',
        'email' => 'sesi@example.com',
        'password' => Hash::make('kebun karet aman 2026'),
    ]);

    $otherSession = UserDeviceSession::create([
        'id_user' => $user->id_user,
        'session_id' => 'other-device-session-xyz',
        'device_name' => 'Android — Chrome',
        'ip_address' => '192.168.1.99',
        'last_active_at' => now()->subHour(),
        'created_at' => now()->subHours(2),
    ]);

    // Akses halaman akun otomatis mencatat sesi perangkat saat ini
    $this->actingAs($user)
        ->get(route('akun'))
        ->assertOk()
        ->assertSee('Perangkat & Sesi Aktif')
        ->assertSee('Android — Chrome');

    // Keluar dari semua perangkat lain mencabut sesi perangkat lain saja
    $this->actingAs($user)
        ->delete(route('akun.sesi.revoke-others'))
        ->assertRedirect(route('akun').'#perangkat-sesi')
        ->assertSessionHas('success');

    expect($otherSession->fresh()->revoked_at)->not->toBeNull();

    // Perpanjang sesi mengembalikan token CSRF baru
    $this->actingAs($user)
        ->postJson(route('sesi.perpanjang'))
        ->assertOk()
        ->assertJsonStructure(['ok', 'csrf_token', 'expires_in_minutes']);
});

test('pengaturan privasi menerapkan default privat dan mendukung ubah serta cabut opsional', function (): void {
    $user = User::create([
        'nama_lengkap' => 'Petani Privasi',
        'email' => 'privasi@example.com',
        'password' => Hash::make('kebun karet aman 2026'),
    ]);
    $user->refresh();

    expect($user->privacy_profil_privat)->toBeTrue();
    expect($user->privacy_analitik_anonim)->toBeFalse();
    expect($user->privacy_notifikasi_harga)->toBeFalse();
    expect($user->privacy_consent_at)->toBeNull();

    // Simpan persetujuan granular
    $this->actingAs($user)
        ->post(route('akun.privasi'), [
            'privacy_profil_privat' => '1',
            'privacy_analitik_anonim' => '1',
            'privacy_notifikasi_harga' => '0',
        ])
        ->assertRedirect(route('akun'));

    $user->refresh();
    expect($user->privacy_analitik_anonim)->toBeTrue();
    expect($user->privacy_notifikasi_harga)->toBeFalse();
    expect($user->privacy_consent_at)->not->toBeNull();

    // Cabut semua persetujuan opsional
    $this->actingAs($user)
        ->post(route('akun.privasi'), ['cabut_opsional' => '1'])
        ->assertRedirect(route('akun'));

    $user->refresh();
    expect($user->privacy_profil_privat)->toBeTrue();
    expect($user->privacy_analitik_anonim)->toBeFalse();
    expect($user->privacy_notifikasi_harga)->toBeFalse();
});

test('hapus penjualan memindahkan ke sampah dengan undo dan memproteksi pemulihan dari user lain', function (): void {
    $owner = User::create([
        'nama_lengkap' => 'Petani Pemilik',
        'email' => 'pemilik@example.com',
        'password' => Hash::make('kebun karet aman 2026'),
    ]);
    $other = User::create([
        'nama_lengkap' => 'Petani Lain',
        'email' => 'lain@example.com',
        'password' => Hash::make('kebun karet aman 2026'),
    ]);

    $sale = Penjualan::create([
        'id_user' => $owner->id_user,
        'tanggal_jual' => '2026-12-01',
        'jumlah_kg' => 14.5,
        'harga_per_kg' => 12500,
        'nama_pembeli' => 'KUD Bengkalis',
        'total' => 181250,
    ]);

    // Soft delete memindahkan ke Sampah + flash undo
    $this->actingAs($owner)
        ->delete(route('harga-getah.destroy-penjualan', $sale->id_penjualan))
        ->assertSessionHas('undo_penjualan_id', $sale->id_penjualan);

    $this->assertSoftDeleted('penjualan', ['id_penjualan' => $sale->id_penjualan]);

    // Pengguna lain tidak boleh memulihkan sampah milik pemilik (IDOR -> 404)
    $this->actingAs($other)
        ->post(route('harga-getah.restore-penjualan', $sale->id_penjualan))
        ->assertNotFound();

    // Pemilik dapat memulihkan kembali dari Sampah / tombol Batalkan
    $this->actingAs($owner)
        ->post(route('harga-getah.restore-penjualan', $sale->id_penjualan))
        ->assertRedirect(route('riwayat'));

    $this->assertNotSoftDeleted('penjualan', ['id_penjualan' => $sale->id_penjualan]);

    // Soft delete lalu hapus permanen
    $this->actingAs($owner)->delete(route('harga-getah.destroy-penjualan', $sale->id_penjualan));
    $this->actingAs($owner)
        ->delete(route('harga-getah.force-destroy-penjualan', $sale->id_penjualan))
        ->assertRedirect(route('riwayat'));

    $this->assertDatabaseMissing('penjualan', ['id_penjualan' => $sale->id_penjualan]);
});
