<?php

use App\Models\HasilSadapan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('halaman web menyertakan HTTP security headers lengkap', function (): void {
    $response = $this->get('/');

    $response->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});

test('callback OAuth menolak request tanpa state yang valid (anti Login CSRF)', function (): void {
    $response = $this->get('/auth/google/callback?code=fake-code&state=invalid-state');

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors('login');
});

test('endpoint API privat sadapan dan statistik admin wajib autentikasi', function (): void {
    $this->getJson('/api/sadapan-data')->assertUnauthorized();
    $this->postJson('/api/sadapan-data', [
        'id_user' => 1,
        'tanggal' => '2026-11-28',
        'jumlah_kg' => 25,
    ])->assertUnauthorized();
    $this->getJson('/api/stats-data')->assertUnauthorized();
});

test('petani dapat menghapus akun menggunakan verifikasi kata sandi dan menolak sandi salah', function (): void {
    $user = User::create([
        'nama_lengkap' => 'Petani Hapus',
        'email' => 'hapus@example.com',
        'password' => Hash::make('password123'),
        'luas_lahan' => 1.5,
    ]);

    HasilSadapan::create([
        'id_user' => $user->id_user,
        'tanggal' => '2026-11-29',
        'jumlah_kg' => 20.0,
    ]);

    // Sandi salah harus ditolak
    $this->actingAs($user)
        ->delete(route('akun.hapus'), [
            'metode_verifikasi' => 'password',
            'password_hapus' => 'salah-banget',
        ])
        ->assertSessionHasErrors('konfirmasi_hapus');
    $this->assertDatabaseHas('users', ['id_user' => $user->id_user]);

    // Sandi benar menghapus akun & seluruh data terkait
    $this->actingAs($user)
        ->delete(route('akun.hapus'), [
            'metode_verifikasi' => 'password',
            'password_hapus' => 'password123',
        ])
        ->assertRedirect(route('landing'))
        ->assertSessionHas('success');

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id_user' => $user->id_user]);
    $this->assertDatabaseMissing('hasil_sadapan', ['id_user' => $user->id_user]);
});

test('petani dapat menghapus akun menggunakan verifikasi kunci layar perangkat WebAuthn', function (): void {
    $user = User::create([
        'nama_lengkap' => 'Petani Biometrik',
        'email' => 'bio@example.com',
        'password' => Hash::make('random-social-pass'),
        'luas_lahan' => 2.0,
    ]);
    $user->biometric_credential_id = 'cred-device-123';
    $user->save();

    // 1. Minta challenge dari server
    $chResp = $this->actingAs($user)->postJson(route('akun.biometrik.challenge'))->assertOk();
    $challenge = $chResp->json('challenge');

    $b64Url = fn (string $bin): string => rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
    $clientData = $b64Url(json_encode([
        'type' => 'webauthn.get',
        'challenge' => $challenge,
        'origin' => 'http://localhost',
    ]));
    // 37-byte authenticatorData with flags = 0x05 (UP | UV)
    $authData = $b64Url(str_repeat("\x00", 32).chr(0x05).str_repeat("\x00", 4));

    $this->actingAs($user)
        ->delete(route('akun.hapus'), [
            'metode_verifikasi' => 'perangkat',
            'credential_id' => 'cred-device-123',
            'client_data_json' => $clientData,
            'authenticator_data' => $authData,
        ])
        ->assertRedirect(route('landing'))
        ->assertSessionHas('success');

    $this->assertGuest();
    $this->assertDatabaseMissing('users', ['id_user' => $user->id_user]);
});
