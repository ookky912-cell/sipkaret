<?php

namespace Tests\Feature;

use App\Models\Cuaca;
use App\Models\HargaGetah;
use App\Models\HasilSadapan;
use App\Models\Kontak;
use App\Models\RekomendasiNgaret;
use App\Models\User;
use App\Services\WeatherService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SipetaniKaretTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test 1: Halaman publik dapat diakses tanpa login
     */
    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200)->assertSee('SIP')->assertSee('Karet');
        $this->get('/tentang')->assertStatus(200)->assertSee('Tentang SIPKaret');
        $this->get('/panduan')->assertStatus(200)->assertSee('Panduan Penggunaan');
        $this->get('/kontak')->assertStatus(200)->assertSee('Hubungi Kami');
    }

    /**
     * Test 2: Formulir kontak publik menyimpan pesan dengan validasi (Jobsheet 2 & 4)
     */
    public function test_contact_form_stores_message_successfully(): void
    {
        $response = $this->post('/kontak', [
            'nama' => 'Ahmad Petani',
            'kontak' => '081299998888',
            'subjek' => 'Pertanyaan Cuaca',
            'pesan' => 'Bagaimana cara melihat prakiraan cuaca besok?',
        ]);

        $response->assertRedirect('/kontak');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('kontak', [
            'nama' => 'Ahmad Petani',
            'kontak' => '081299998888',
            'subjek' => 'Pertanyaan Cuaca',
        ]);
    }

    /**
     * Test 3: Registrasi akun baru otomatis role petani dan memproteksi Privilege Escalation (Jobsheet 3 & 5)
     */
    public function test_register_creates_petani_and_prevents_privilege_escalation(): void
    {
        // Penyerang mencoba menyisipkan 'role' => 'admin' dalam payload form registrasi
        $response = $this->post('/register', [
            'nama_lengkap' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'luas_lahan' => 1.5,
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            'role' => 'admin', // Attack vector: Mass assignment privilege escalation
        ]);

        $response->assertRedirect('/beranda');

        // Pastikan akun tersimpan dengan role default 'petani', BUKAN 'admin'!
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'nama_lengkap' => 'Budi Santoso',
            'role' => 'petani',
        ]);

        $user = User::where('email', 'budi@example.com')->first();
        $this->assertFalse($user->isAdmin());
        $this->assertTrue($user->isPetani());
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    /**
     * Test 4: Pencegahan Account Enumeration pada saat login salah (Jobsheet 5 / OWASP A07)
     */
    public function test_login_failure_returns_generic_error_message(): void
    {
        $response = $this->post('/login', [
            'email' => 'nonexistent@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors(['login']);
        $errors = session('errors')->get('login');
        $this->assertStringContainsString('Email atau kata sandi salah.', $errors[0]);
    }

    /**
     * Test 5: Pengguna dapat login dan sesi diamankan (Jobsheet 5)
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::create([
            'email' => 'petani@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Petani Roslina',
            'luas_lahan' => 1.0,
        ]);

        $response = $this->post('/login', [
            'email' => 'petani@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/beranda');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test 6: Beranda menampilkan metrik pengguna yang terautentikasi
     */
    public function test_beranda_displays_metrics_for_authenticated_petani(): void
    {
        $user = User::create([
            'email' => 'roslina@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Roslina',
            'luas_lahan' => 1.0,
        ]);

        $cuaca = Cuaca::create([
            'tanggal' => now()->toDateString(),
            'lokasi' => 'Riau',
            'kondisi_cuaca' => 'cerah',
            'prakiraan_hujan' => 10,
        ]);

        RekomendasiNgaret::create([
            'id_cuaca' => $cuaca->id_cuaca,
            'tanggal' => now()->toDateString(),
            'rekomendasi' => 'sadap',
            'keterangan' => 'Waktu baik untuk menyadap',
        ]);

        HargaGetah::create([
            'tanggal' => now()->toDateString(),
            'harga_per_kg' => 12500,
            'sumber_harga' => 'Pengepul',
        ]);

        HasilSadapan::create([
            'id_user' => $user->id_user,
            'tanggal' => now()->toDateString(),
            'jumlah_kg' => 15.0,
            'catatan' => 'Lateks segar',
        ]);

        $response = $this->actingAs($user)->get('/beranda');
        $response->assertStatus(200);
        $response->assertSee('Roslina');
        $response->assertSee('12.500');
        $response->assertSee('15,0');
    }

    /**
     * Test 7: Operasi CRUD Hasil Sadapan dengan Method Spoofing PUT & DELETE (Jobsheet 4)
     */
    public function test_petani_can_record_update_and_delete_hasil_sadapan(): void
    {
        $user = User::create([
            'email' => 'roslina@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Roslina',
            'luas_lahan' => 1.0,
        ]);

        // 1. Simpan sadapan baru via POST
        $response = $this->actingAs($user)->post('/hasil-sadapan/store', [
            'tanggal' => '2026-10-15',
            'jumlah_kg' => 20.5,
            'catatan' => 'Panen lebat',
        ]);
        $response->assertRedirect('/hasil-sadapan');
        $this->assertDatabaseHas('hasil_sadapan', [
            'id_user' => $user->id_user,
            'tanggal' => '2026-10-15',
            'jumlah_kg' => 20.5,
        ]);

        $sadapan = HasilSadapan::where('id_user', $user->id_user)->first();

        // 2. Ubah data sadapan via PUT (Method Spoofing Jobsheet 4)
        $response = $this->actingAs($user)->put("/hasil-sadapan/{$sadapan->id_hasil}", [
            'tanggal' => '2026-10-15',
            'jumlah_kg' => 22.0,
            'catatan' => 'Revisi timbangan',
        ]);
        $response->assertRedirect('/hasil-sadapan');
        $this->assertDatabaseHas('hasil_sadapan', [
            'id_hasil' => $sadapan->id_hasil,
            'jumlah_kg' => 22.0,
        ]);

        // 3. Hapus data sadapan via DELETE (Method Spoofing Jobsheet 4)
        $response = $this->actingAs($user)->delete("/hasil-sadapan/{$sadapan->id_hasil}");
        $response->assertRedirect('/hasil-sadapan');
        $this->assertDatabaseMissing('hasil_sadapan', [
            'id_hasil' => $sadapan->id_hasil,
        ]);
    }

    /**
     * Test 8: Pengguna lain tidak dapat mengubah atau menghapus data milik petani lain (IDOR Prevention / Jobsheet 4)
     */
    public function test_user_cannot_update_or_delete_other_users_data(): void
    {
        $user1 = User::create([
            'email' => 'user1@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'User Satu',
        ]);

        $user2 = User::create([
            'email' => 'user2@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'User Dua',
        ]);

        $sadapan = HasilSadapan::create([
            'id_user' => $user1->id_user,
            'tanggal' => '2026-10-15',
            'jumlah_kg' => 10.0,
            'catatan' => 'Milik user 1',
        ]);

        // User 2 mencoba mengubah data User 1 -> harus 404 (firstOrFail scoped to Auth::id())
        $response = $this->actingAs($user2)->put("/hasil-sadapan/{$sadapan->id_hasil}", [
            'tanggal' => '2026-10-15',
            'jumlah_kg' => 50.0,
        ]);
        $response->assertStatus(404);

        // User 2 mencoba menghapus data User 1 -> harus 404
        $deleteResponse = $this->actingAs($user2)->delete("/hasil-sadapan/{$sadapan->id_hasil}");
        $deleteResponse->assertStatus(404);

        // Data tetap ada di database
        $this->assertDatabaseHas('hasil_sadapan', [
            'id_hasil' => $sadapan->id_hasil,
            'jumlah_kg' => 10.0,
        ]);
    }

    /**
     * Test 9: RBAC Otorisasi - Petani diblokir mengakses rute Admin dengan 403 Forbidden (Jobsheet 5)
     */
    public function test_petani_cannot_access_admin_routes(): void
    {
        $petani = User::create([
            'email' => 'petani_biasa@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Petani Biasa',
        ]);
        $this->assertEquals('petani', $petani->role);

        // Petani mencoba membuka Dashboard Admin -> 403
        $response = $this->actingAs($petani)->get('/admin/dashboard');
        $response->assertStatus(403);

        // Petani mencoba membuka Manajemen Pengguna Admin -> 403
        $responseUsers = $this->actingAs($petani)->get('/admin/users');
        $responseUsers->assertStatus(403);
    }

    /**
     * Test 10: RBAC Otorisasi - Admin dapat mengakses rute admin dan mengelola pengguna (Jobsheet 5)
     */
    public function test_admin_can_access_admin_routes_and_delete_user(): void
    {
        $admin = User::create([
            'email' => 'admin_super@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Admin Super',
        ]);
        $admin->role = 'admin';
        $admin->save();

        $petani = User::create([
            'email' => 'petani_hapus@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Petani Hapus',
        ]);

        // Admin mengakses Dashboard Admin -> 200 OK
        $response = $this->actingAs($admin)->get('/admin/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Panel Administrator');

        // Admin mengakses daftar pengguna -> 200 OK
        $responseUsers = $this->actingAs($admin)->get('/admin/users');
        $responseUsers->assertStatus(200);
        $responseUsers->assertSee('Petani Hapus');

        // Admin menghapus akun petani via DELETE -> Redirect & database missing
        $deleteResponse = $this->actingAs($admin)->delete("/admin/users/{$petani->id_user}");
        $deleteResponse->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', [
            'id_user' => $petani->id_user,
        ]);

        // Proteksi self-deletion: Admin tidak dapat menghapus akunnya sendiri
        $selfDeleteResponse = $this->actingAs($admin)->delete("/admin/users/{$admin->id_user}");
        $selfDeleteResponse->assertSessionHas('error');
        $this->assertDatabaseHas('users', [
            'id_user' => $admin->id_user,
        ]);
    }

    /**
     * Test 11: Logout aman dengan POST dan invalidasi sesi (Jobsheet 5)
     */
    public function test_logout_terminates_session_securely(): void
    {
        $user = User::create([
            'email' => 'roslina@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Roslina',
        ]);

        $response = $this->actingAs($user)->post('/logout');
        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    /**
     * Test 12: Halaman Lupa Kata Sandi dan Reset Kata Sandi dapat diakses
     */
    public function test_forgot_and_reset_password_pages_render_successfully(): void
    {
        $responseForgot = $this->get('/lupa-password');
        $responseForgot->assertStatus(200);
        $responseForgot->assertSee('Pemulihan Kata Sandi');

        $responseReset = $this->get('/reset-password/sample-token?email=test@example.com');
        $responseReset->assertStatus(200);
        $responseReset->assertSee('Buat Kata Sandi Baru');
    }

    /**
     * Test 13: Permintaan pemulihan kata sandi menghasilkan token di database
     */
    public function test_forgot_password_generates_token(): void
    {
        $user = User::create([
            'email' => 'petani_lupa@example.com',
            'password' => Hash::make('oldpassword'),
            'nama_lengkap' => 'Petani Lupa',
        ]);

        $response = $this->post('/lupa-password', [
            'email' => 'petani_lupa@example.com',
        ]);

        $response->assertSessionHas('status', 'cek-email');
        $response->assertSessionMissing('reset_url');

        $this->assertDatabaseHas('password_reset_tokens', [
            'email' => 'petani_lupa@example.com',
        ]);
    }

    /**
     * Test 14: Pengguna dapat mereset kata sandi dengan token yang sah
     */
    public function test_user_can_reset_password_with_valid_token(): void
    {
        $user = User::create([
            'email' => 'reset_user@example.com',
            'password' => Hash::make('oldpassword123'),
            'nama_lengkap' => 'Reset User',
        ]);

        $rawToken = 'test-secret-token-123456789012345678901234567890';
        DB::table('password_reset_tokens')->insert([
            'email' => 'reset_user@example.com',
            'token' => Hash::make($rawToken),
            'created_at' => now(),
        ]);

        $response = $this->post('/reset-password', [
            'token' => $rawToken,
            'email' => 'reset_user@example.com',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHas('success');

        // Pastikan password di database terupdate
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));

        // Pastikan token sudah dibersihkan setelah digunakan
        $this->assertDatabaseMissing('password_reset_tokens', [
            'email' => 'reset_user@example.com',
        ]);
    }

    /**
     * Test 15: Layanan Cuaca Real-Time Open-Meteo mengisi metrik suhu, kelembapan, dan angin
     */
    public function test_weather_sync_populates_realtime_sensor_metrics(): void
    {
        Http::fake([
            'https://api.open-meteo.com/*' => Http::response([
                'current' => [
                    'temperature_2m' => 26.5,
                    'relative_humidity_2m' => 88,
                    'wind_speed_10m' => 4.2,
                    'weather_code' => 1,
                    'precipitation' => 0.0,
                ],
                'daily' => [
                    'time' => [
                        now()->format('Y-m-d'),
                        now()->addDays(1)->format('Y-m-d'),
                        now()->addDays(2)->format('Y-m-d'),
                        now()->addDays(3)->format('Y-m-d'),
                        now()->addDays(4)->format('Y-m-d'),
                    ],
                    'weather_code' => [1, 2, 0, 3, 51],
                    'precipitation_probability_max' => [10, 20, 15, 30, 60],
                    'temperature_2m_max' => [32.0, 31.0, 33.0, 30.0, 29.0],
                    'temperature_2m_min' => [23.0, 24.0, 23.0, 24.0, 23.0],
                ],
            ], 200),
        ]);

        $weatherService = new WeatherService;
        $result = $weatherService->syncWeather('Riau');

        $this->assertTrue($result['success']);

        $cuaca = Cuaca::where('tanggal', now()->toDateString())->where('lokasi', 'Riau')->first();
        $this->assertNotNull($cuaca);
        $this->assertEquals(26.5, (float) $cuaca->suhu);
        $this->assertEquals(88, $cuaca->kelembapan);
        $this->assertEquals(4.2, (float) $cuaca->kecepatan_angin);
    }

    /**
     * Test 16: Setiap 10 menu memiliki halaman & URL tersendiri yang dapat diakses melalui navigasi
     */
    public function test_all_10_menus_have_distinct_pages_and_urls(): void
    {
        Http::fake();

        $user = User::create([
            'email' => 'ujimenu@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Uji Menu Petani',
            'luas_lahan' => 2.0,
        ]);

        // 9. Masuk, Daftar, & Lupa Password (Konteks Tamu / Guest)
        $this->get('/login')->assertStatus(200)->assertSee('Kata Sandi')->assertSee('Masuk ke Beranda');
        $this->get('/register')->assertStatus(200)->assertSee('Daftar Akun Petani');
        $this->get('/lupa-password')->assertStatus(200)->assertSee('Lupa Kata Sandi');

        // 1. Beranda (Publik)
        $this->get('/')->assertStatus(200)->assertSee('SIP')->assertSee('Karet');

        // 6. Tentang Kami (/tentang)
        $this->get('/tentang')->assertStatus(200)->assertSee('Tentang SIPKaret');

        // 7. Panduan Penggunaan (/panduan)
        $this->get('/panduan')->assertStatus(200)->assertSee('Panduan Penggunaan');

        // 8. Kontak Kami (/kontak)
        $this->get('/kontak')->assertStatus(200)->assertSee('Hubungi Kami');

        // Konteks Terautentikasi Petani
        $this->actingAs($user)->get('/beranda')->assertStatus(200)->assertSee('Beranda Petani Karet');
        $this->actingAs($user)->get('/cuaca')->assertStatus(200)->assertSee('Prakiraan Cuaca');
        $this->actingAs($user)->get('/catat-hasil')->assertStatus(200)->assertSee('Catat Hasil Sadapan Getah Karet');
        $this->actingAs($user)->get('/harga-getah')->assertStatus(200)->assertSee('Harga Getah dari Laporan Petani per Daerah');
        $this->actingAs($user)->get('/riwayat')->assertStatus(200)->assertSee('Riwayat Sadapan & Penjualan');

        // 10. Profil Akun (/akun)
        $this->actingAs($user)->get('/akun')->assertStatus(200)->assertSee('Profil Petani');
    }

    /**
     * Test 17: Navbar publik mengarahkan langsung ke URL tersendiri tanpa link anchor '#'
     */
    public function test_public_navbar_links_to_distinct_routes_not_anchors(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);

        // Pastikan route navigasi langsung ada di dalam navbar
        $response->assertSee(route('cuaca'));
        $response->assertSee(route('catat-hasil'));
        $response->assertSee(route('harga-getah'));
        $response->assertSee(route('riwayat'));
        $response->assertSee(route('tentang'));
        $response->assertSee(route('panduan'));
        $response->assertSee(route('kontak'));
    }

    /**
     * Test 18: Formulir Catat Hasil menghitung dan menyimpan data sadapan serta penjualan secara fungsional
     */
    public function test_catat_hasil_form_stores_sadapan_and_penjualan_functionally(): void
    {
        $user = User::create([
            'email' => 'catatfungsional@example.com',
            'password' => Hash::make('password123'),
            'nama_lengkap' => 'Petani Fungsional',
            'luas_lahan' => 1.5,
        ]);

        $response = $this->actingAs($user)->post('/catat-hasil/simpan', [
            'tanggal' => '2026-11-01',
            'jumlah_kg' => 25.5,
            'harga_per_kg' => 12500,
            'nama_pembeli' => 'KUD Tani Makmur',
            'catatan' => 'Getah bersih mangkok baru',
        ]);

        $response->assertRedirect('/hasil-sadapan');
        $response->assertSessionHas('success');

        // Pastikan hasil sadapan tersimpan
        $this->assertDatabaseHas('hasil_sadapan', [
            'id_user' => $user->id_user,
            'tanggal' => '2026-11-01',
            'jumlah_kg' => 25.5,
            'catatan' => 'Getah bersih mangkok baru',
        ]);

        // Pastikan kalkulasi otomatis pendapatan tersimpan ke tabel penjualan
        // 25.5 kg * 12.500 = 318.750
        $this->assertDatabaseHas('penjualan', [
            'id_user' => $user->id_user,
            'tanggal_jual' => '2026-11-01',
            'jumlah_kg' => 25.5,
            'harga_per_kg' => 12500,
            'nama_pembeli' => 'KUD Tani Makmur',
            'total' => 318750,
        ]);
    }

    /**
     * Test 19: Fitur Cuaca mendukung pergantian wilayah sentra karet secara fungsional
     */
    public function test_cuaca_supports_switching_regions(): void
    {
        Http::fake();

        // Buat data cuaca untuk wilayah Siak
        $cuacaSiak = Cuaca::create([
            'tanggal' => now()->toDateString(),
            'lokasi' => 'Siak',
            'kondisi_cuaca' => 'berawan',
            'prakiraan_hujan' => 25,
            'suhu' => 29.0,
            'kelembapan' => 82,
            'kecepatan_angin' => 6.0,
        ]);

        $user = User::create([
            'email' => 'petanisiak@example.com',
            'password' => Hash::make('password'),
            'nama_lengkap' => 'Petani Siak',
        ]);

        $response = $this->actingAs($user)->get('/cuaca?lokasi=Siak');
        $response->assertStatus(200);
        $response->assertSee('Siak');
        $response->assertSee('29');
    }

    /**
     * Test 20: Halaman Video Edukasi dan Fitur yang Akan Datang dapat diakses publik
     */
    public function test_video_and_fitur_mendatang_pages_render_successfully(): void
    {
        $this->get('/video')
            ->assertStatus(200)
            ->assertSee('Video Edukasi')
            ->assertSee('Panduan Penggunaan SIPKaret');

        $this->get('/fitur-mendatang')
            ->assertStatus(200)
            ->assertSee('Fitur yang Akan Datang')
            ->assertSee('Jual Beli Online');
    }

    /**
     * Test 21: Halaman Karakter Lemari Outfit dan Mini Game Sadap Karet dapat diakses publik
     */
    public function test_karakter_and_game_pages_render_successfully(): void
    {
        $this->get('/karakter')
            ->assertStatus(200)
            ->assertSee('Lemari Outfit')
            ->assertSee('Karetio');

        $this->get('/game')
            ->assertStatus(200)
            ->assertSee('Petualangan Sadap Getah Karet')
            ->assertSee('Saldo Poin Getah');
    }
}
