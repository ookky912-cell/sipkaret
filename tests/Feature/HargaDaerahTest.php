<?php

use App\Models\HargaGetah;
use App\Models\Penjualan;
use App\Models\User;
use App\Services\HargaDaerahService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('petani dapat memilih kabupaten saat mendaftar dan memperbarui profil', function (): void {
    $response = $this->post('/register', [
        'nama_lengkap' => 'Pak Budi',
        'email' => 'budi.kampar@example.com',
        'luas_lahan' => 1.2,
        'kabupaten' => 'Kampar',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $response->assertRedirect('/beranda');
    $this->assertDatabaseHas('users', [
        'email' => 'budi.kampar@example.com',
        'kabupaten' => 'Kampar',
    ]);

    $user = User::where('email', 'budi.kampar@example.com')->firstOrFail();

    $this->actingAs($user)
        ->post('/akun/profil', [
            'nama_lengkap' => 'Pak Budi',
            'luas_lahan' => 1.5,
            'kabupaten' => 'Siak',
        ])
        ->assertRedirect('/akun');

    $this->assertDatabaseHas('users', [
        'id_user' => $user->id_user,
        'kabupaten' => 'Siak',
    ]);
});

test('setiap akun melihat harga jual terakhir pribadinya masing-masing', function (): void {
    $budi = User::create([
        'nama_lengkap' => 'Pak Budi',
        'email' => 'budi@example.com',
        'password' => Hash::make('password'),
        'kabupaten' => 'Kampar',
    ]);

    $joko = User::create([
        'nama_lengkap' => 'Pak Joko',
        'email' => 'joko@example.com',
        'password' => Hash::make('password'),
        'kabupaten' => 'Siak',
    ]);

    Penjualan::create([
        'id_user' => $budi->id_user,
        'tanggal_jual' => now()->toDateString(),
        'jumlah_kg' => 15,
        'harga_per_kg' => 12600,
        'nama_pembeli' => 'Toke Kampar',
        'total' => 189000,
    ]);

    Penjualan::create([
        'id_user' => $joko->id_user,
        'tanggal_jual' => now()->toDateString(),
        'jumlah_kg' => 20,
        'harga_per_kg' => 11900,
        'nama_pembeli' => 'Toke Siak',
        'total' => 238000,
    ]);

    $this->actingAs($budi)
        ->get('/harga-getah')
        ->assertStatus(200)
        ->assertSee('Harga Jual Terakhir Saya')
        ->assertSee('12.600')
        ->assertSee('Toke Kampar')
        ->assertDontSee('Toke Siak');

    $this->actingAs($joko)
        ->get('/harga-getah')
        ->assertStatus(200)
        ->assertSee('11.900')
        ->assertSee('Toke Siak')
        ->assertDontSee('Toke Kampar');
});

test('median harga daerah dihitung otomatis dari laporan penjualan petani dan menyaring harga tidak wajar', function (): void {
    $petani1 = User::create([
        'nama_lengkap' => 'Petani 1',
        'email' => 'p1@example.com',
        'password' => Hash::make('password'),
        'kabupaten' => 'Kampar',
    ]);
    $petani2 = User::create([
        'nama_lengkap' => 'Petani 2',
        'email' => 'p2@example.com',
        'password' => Hash::make('password'),
        'kabupaten' => 'Kampar',
    ]);
    $petani3 = User::create([
        'nama_lengkap' => 'Petani 3',
        'email' => 'p3@example.com',
        'password' => Hash::make('password'),
        'kabupaten' => 'Kampar',
    ]);

    // 3 laporan wajar di Kampar: 12000, 12600, 13000 -> median = 12600
    Penjualan::create([
        'id_user' => $petani1->id_user,
        'tanggal_jual' => now()->subDays(2)->toDateString(),
        'jumlah_kg' => 10,
        'harga_per_kg' => 12000,
        'total' => 120000,
    ]);
    Penjualan::create([
        'id_user' => $petani2->id_user,
        'tanggal_jual' => now()->subDay()->toDateString(),
        'jumlah_kg' => 12,
        'harga_per_kg' => 12600,
        'total' => 151200,
    ]);
    Penjualan::create([
        'id_user' => $petani3->id_user,
        'tanggal_jual' => now()->toDateString(),
        'jumlah_kg' => 15,
        'harga_per_kg' => 13000,
        'total' => 195000,
    ]);

    // Laporan tidak wajar (typo Rp 999.999) harus diabaikan dari perhitungan median
    Penjualan::create([
        'id_user' => $petani3->id_user,
        'tanggal_jual' => now()->toDateString(),
        'jumlah_kg' => 5,
        'harga_per_kg' => 999999,
        'total' => 4999995,
    ]);

    $service = new HargaDaerahService;
    $statistik = $service->hitungStatistikDaerah();

    expect($statistik)->toHaveCount(1);
    expect($statistik->first()['kabupaten'])->toBe('Kampar');
    expect($statistik->first()['median'])->toBe(12600);
    expect($statistik->first()['jumlah_laporan'])->toBe(3);
    expect($statistik->first()['jumlah_petani'])->toBe(3);

    // Petani 1 (jual Rp 12.000) melihat peringatan Rp 600 di bawah median Kampar
    $this->actingAs($petani1)
        ->get('/harga-getah')
        ->assertStatus(200)
        ->assertSee('600 di bawah median Kampar');
});

test('pencatatan penjualan petani tidak mengubah tabel harga acuan global dan petani diblokir dari store-harga', function (): void {
    $petani = User::create([
        'nama_lengkap' => 'Petani Biasa',
        'email' => 'petani.biasa@example.com',
        'password' => Hash::make('password'),
        'kabupaten' => 'Bengkalis',
    ]);

    $this->actingAs($petani)
        ->post('/harga-getah/store-penjualan', [
            'tanggal_jual' => now()->toDateString(),
            'jumlah_kg' => 10,
            'harga_per_kg' => 12400,
            'nama_pembeli' => 'Toke Bengkalis',
        ])
        ->assertRedirect('/harga-jual');

    expect(HargaGetah::count())->toBe(0);
    $this->assertDatabaseHas('penjualan', [
        'id_user' => $petani->id_user,
        'harga_per_kg' => 12400,
        'id_harga' => null,
    ]);

    // Petani biasa tidak boleh mengubah harga acuan global
    $this->actingAs($petani)
        ->post('/harga-getah/store-harga', [
            'tanggal' => now()->toDateString(),
            'harga_per_kg' => 15000,
            'sumber_harga' => 'Palsu',
        ])
        ->assertStatus(403);

    // Admin tetap diperbolehkan
    $admin = User::create([
        'nama_lengkap' => 'Admin SIPKaret',
        'email' => 'admin.harga@example.com',
        'password' => Hash::make('password'),
    ]);
    $admin->role = 'admin';
    $admin->save();

    $this->actingAs($admin)
        ->post('/harga-getah/store-harga', [
            'tanggal' => now()->toDateString(),
            'harga_per_kg' => 12800,
            'sumber_harga' => 'Disbun Riau',
        ])
        ->assertRedirect('/harga-jual');

    $this->assertDatabaseHas('harga_getah', [
        'harga_per_kg' => 12800,
        'sumber_harga' => 'Disbun Riau',
    ]);
});
