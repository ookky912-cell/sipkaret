<?php

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\HasilSadapan;
use App\Models\Penjualan;
use App\Models\User;
use App\Models\UserDeviceSession;
use Database\Seeders\PengepulSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

/**
 * Helper membuat pengguna dengan role eksplisit untuk skenario uji.
 */
function createUserWithRole(string $role, array $attributes = []): User
{
    $user = User::create(array_merge([
        'nama_lengkap' => 'Pengguna '.$role,
        'email' => $role.'.'.uniqid().'@example.com',
        'password' => Hash::make('kebun karet aman 2026'),
        'kabupaten' => 'Bengkalis',
    ], $attributes));

    $user->role = $role;
    $user->save();

    return $user->fresh();
}

test('registrasi sebagai pembeli atau pengepul menetapkan role pengepul dan menolak eskalasi ke admin', function (): void {
    // Penyerang mencoba mengirim jenis_akun = admin harus ditolak validasi
    $this->post(route('register.submit'), [
        'jenis_akun' => 'admin',
        'nama_lengkap' => 'Penyerang',
        'email' => 'penyerang@example.com',
        'password' => 'kebun karet aman 2026',
        'password_confirmation' => 'kebun karet aman 2026',
    ])->assertSessionHasErrors('jenis_akun');

    $this->assertDatabaseMissing('users', ['email' => 'penyerang@example.com']);

    // Registrasi sah sebagai Pengepul
    $this->post(route('register.submit'), [
        'jenis_akun' => 'pengepul',
        'nama_lengkap' => 'H. Rudi Hartono',
        'email' => 'rudi.pengepul@example.com',
        'nama_usaha' => 'Lapak Karet Sumber Makmur',
        'kabupaten' => 'Bengkalis',
        'harga_beli_per_kg' => 13200,
        'alamat_lapak' => 'Kec. Bantan',
        'password' => 'kebun karet aman 2026',
        'password_confirmation' => 'kebun karet aman 2026',
    ])->assertRedirect(route('pengepul.dashboard'));

    $this->assertDatabaseHas('users', [
        'email' => 'rudi.pengepul@example.com',
        'role' => 'pengepul',
        'nama_usaha' => 'Lapak Karet Sumber Makmur',
        'harga_beli_per_kg' => 13200,
    ]);

    $this->assertDatabaseHas('harga_getah', [
        'wilayah' => 'Bengkalis',
        'sumber_harga' => 'Lapak Karet Sumber Makmur',
        'harga_per_kg' => 13200,
    ]);
});

test('batas otorisasi memisahkan rute pengepul dan rute petani dengan benar', function (): void {
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Uji']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Uji',
        'nama_usaha' => 'Lapak Uji',
        'harga_beli_per_kg' => 12900,
    ]);

    // Login pengepul diarahkan ke beranda pengepul
    $this->post(route('login.submit'), [
        'email' => $pengepul->email,
        'password' => 'kebun karet aman 2026',
    ])->assertRedirect(route('pengepul.dashboard'));

    // Pengepul boleh akses beranda website publik (menampilkan harga pembeli aktif), dashboard pengepul, daftar petani, chat, dan akun
    $this->actingAs($pengepul)
        ->get(route('landing'))
        ->assertOk()
        ->assertSee(route('pengepul.dashboard'))
        ->assertSee('Harga Beli Pengepul')
        ->assertSee('Lapak Uji')
        ->assertSee('Daftar Pengepul Getah')
        ->assertSee('Pesan Chat Langsung');
    $this->actingAs($pengepul)->get(route('kontak'))->assertOk()->assertSee(route('landing'))->assertSee(route('pengepul.dashboard'));
    $this->actingAs($pengepul)->get(route('pengepul.dashboard'))->assertOk()->assertSee('Lapak Uji')->assertSee('tour-side-pengaturan-akun')->assertSee('Pengaturan Akun');
    $this->actingAs($pengepul)->get(route('pengepul.petani'))->assertOk();
    $this->actingAs($pengepul)->get(route('chat.index'))->assertOk();
    $this->actingAs($pengepul)->get(route('akun'))->assertOk()->assertSee('Profil Pengepul');

    // Pengepul ditolak (403) saat mengakses rute khusus petani
    $this->actingAs($pengepul)->get(route('catat-hasil'))->assertForbidden();
    $this->actingAs($pengepul)->get(route('riwayat'))->assertForbidden();
    $this->actingAs($pengepul)->get(route('beranda'))->assertForbidden();

    // Petani ditolak (403) saat mengakses rute khusus pengepul
    $this->actingAs($petani)->get(route('pengepul.dashboard'))->assertForbidden();
    $this->actingAs($petani)->get(route('pengepul.petani'))->assertForbidden();

    // Petani boleh melihat beranda website publik (tidak di-redirect ke dashboard), serta daftar pembeli / pengepul dan menu drop-up mobile
    $this->actingAs($petani)->get(route('landing'))->assertOk()->assertSee(route('beranda'));
    $this->actingAs($petani)
        ->get(route('petani.pengepul'))
        ->assertOk()
        ->assertSee('Lapak Uji')
        ->assertSee('12.900')
        ->assertSee('mobile-catat-dropup')
        ->assertSee(route('harga-getah'))
        ->assertSee(route('riwayat'))
        ->assertSee(route('cuaca'));
});

test('pengepul dapat memperbarui harga beli harian dan daftar petani menghormati privasi profil', function (): void {
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Bengkalis',
        'nama_usaha' => 'Lapak Lama',
        'harga_beli_per_kg' => 12000,
    ]);

    $petaniPrivat = createUserWithRole('petani', [
        'nama_lengkap' => 'Petani Privat',
        'email' => 'rahasia.privat@example.com',
        'luas_lahan' => 2.5,
    ]);

    $petaniTerbuka = createUserWithRole('petani', [
        'nama_lengkap' => 'Petani Terbuka',
        'email' => 'terbuka.publik@example.com',
        'luas_lahan' => 3.5,
    ]);
    $petaniTerbuka->privacy_profil_privat = false;
    $petaniTerbuka->save();

    // Update harga beli pengepul
    $this->actingAs($pengepul)
        ->post(route('pengepul.harga.update'), [
            'nama_usaha' => 'Lapak Karet Makmur Jaya',
            'harga_beli_per_kg' => 13400,
            'kabupaten' => 'Bengkalis',
            'alamat_lapak' => 'Jl. Utama Bengkalis',
            'catatan_pembelian' => 'Siap jemput ke kebun',
            'status_beli_aktif' => '1',
        ])
        ->assertRedirect(route('pengepul.harga'))
        ->assertSessionHas('success');

    $pengepul->refresh();
    expect($pengepul->nama_usaha)->toBe('Lapak Karet Makmur Jaya');
    expect($pengepul->harga_beli_per_kg)->toBe(13400.0);

    $this->assertDatabaseHas('harga_getah', [
        'id_user' => $pengepul->id_user,
        'wilayah' => 'Bengkalis',
        'sumber_harga' => 'Lapak Karet Makmur Jaya',
        'harga_per_kg' => 13400,
    ]);

    // Daftar petani menyembunyikan email petani privat dan menampilkan informasi petani terbuka
    $this->actingAs($pengepul)
        ->get(route('pengepul.petani'))
        ->assertOk()
        ->assertSee('Petani Privat')
        ->assertDontSee('rahasia.privat@example.com')
        ->assertSee('Petani Terbuka')
        ->assertSee('terbuka.publik@example.com');
});

test('chat terhubung dua arah antara petani dan pengepul mendukung tawaran, polling real-time, read receipt, dan anti-IDOR', function (): void {
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Okky Petani']);
    $petaniLain = createUserWithRole('petani', ['nama_lengkap' => 'Petani Orang Lain']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Rudi Pengepul',
        'nama_usaha' => 'Lapak Sumber Makmur',
        'harga_beli_per_kg' => 13000,
    ]);

    // Petani tidak boleh memulai chat dengan sesama petani
    $this->actingAs($petani)
        ->post(route('chat.start'), ['target_user_id' => $petaniLain->id_user])
        ->assertSessionHasErrors('chat');

    // Petani memulai percakapan dengan pengepul
    $startResp = $this->actingAs($petani)
        ->post(route('chat.start'), ['target_user_id' => $pengepul->id_user]);

    $conversation = ChatConversation::where('petani_id', $petani->id_user)
        ->where('pengepul_id', $pengepul->id_user)
        ->firstOrFail();

    $startResp->assertRedirect(route('chat.show', $conversation->id_conversation));

    // Memulai lagi percakapan dengan pasangan yang sama tidak membuat duplikat
    $this->actingAs($pengepul)
        ->post(route('chat.start'), ['target_user_id' => $petani->id_user])
        ->assertRedirect(route('chat.show', $conversation->id_conversation));
    expect(ChatConversation::count())->toBe(1);

    // 1. Petani kirim pesan beserta kartu tawaran getah (30 kg x Rp 13.000) via AJAX JSON
    $sendPetani = $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'body' => 'Halo Pak, saya ada getah kering 30 kg siap jual besok pagi.',
            'offer_kg' => 30,
            'offer_price' => 13000,
        ])
        ->assertCreated()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('message.offer_total', 390000);

    $firstMsgId = (int) $sendPetani->json('message.id');

    // 2. Pengepul mengecek jumlah belum dibaca -> 1 pesan + ringkasan aman untuk notifikasi HP
    $this->actingAs($pengepul)
        ->getJson(route('chat.unread'))
        ->assertOk()
        ->assertJsonPath('unread_count', 1)
        ->assertJsonPath('latest_unread.id', $firstMsgId)
        ->assertJsonPath('latest_unread.conversation_id', (int) $conversation->id_conversation)
        ->assertJsonPath('latest_unread.url', route('chat.show', $conversation->id_conversation));

    // 3. Pengepul polling ruang chat -> menerima pesan petani & otomatis menandai sudah dibaca
    $this->actingAs($pengepul)
        ->getJson(route('chat.poll', $conversation->id_conversation).'?after_id=0')
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonCount(1, 'messages')
        ->assertJsonPath('messages.0.id', $firstMsgId)
        ->assertJsonPath('total_unread', 0);

    // 4. Pengepul membalas pesan
    $sendPengepul = $this->actingAs($pengepul)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'body' => 'Siap Pak Okky, besok jam 08.30 kami jemput ke kebun.',
        ])
        ->assertCreated()
        ->assertJsonPath('ok', true);

    $replyMsgId = (int) $sendPengepul->json('message.id');

    // 5. Petani polling dengan after_id pesan pertama -> menerima balasan pengepul + status dibaca (read receipt)
    $this->actingAs($petani)
        ->getJson(route('chat.poll', $conversation->id_conversation).'?after_id='.$firstMsgId)
        ->assertOk()
        ->assertJsonCount(1, 'messages')
        ->assertJsonPath('messages.0.id', $replyMsgId)
        ->assertJsonPath('read_message_ids.0', $firstMsgId);

    // 6. Anti-IDOR: Pengguna lain yang bukan peserta percakapan mendapat 404
    $this->actingAs($petaniLain)->get(route('chat.show', $conversation->id_conversation))->assertNotFound();
    $this->actingAs($petaniLain)->getJson(route('chat.poll', $conversation->id_conversation))->assertNotFound();
    $this->actingAs($petaniLain)->postJson(route('chat.send', $conversation->id_conversation), [
        'body' => 'Coba menyusup',
    ])->assertNotFound();
});

test('seeder pengepul bersifat idempoten dan menyiapkan akun pembeli contoh serta percakapan awal', function (): void {
    createUserWithRole('petani', ['nama_lengkap' => 'Petani Awal', 'email' => 'petani.awal@example.com']);

    $this->seed(PengepulSeeder::class);
    $this->seed(PengepulSeeder::class);

    expect(User::where('role', 'pengepul')->count())->toBe(3);
    expect(ChatConversation::count())->toBe(1);
});

test('daftar petani menampilkan jumlah getah terkumpul dan login pengepul tidak terjebak intended beranda petani', function (): void {
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Siak',
        'nama_usaha' => 'Lapak Siak Jaya',
        'harga_beli_per_kg' => 13000,
    ]);

    $petaniAdaStok = createUserWithRole('petani', [
        'nama_lengkap' => 'Petani Ada Getah',
        'email' => 'rahasia.stok@example.com',
    ]);

    $petaniKosong = createUserWithRole('petani', [
        'nama_lengkap' => 'Petani Belum Sadap',
        'email' => 'kosong@example.com',
    ]);

    HasilSadapan::create([
        'id_user' => $petaniAdaStok->id_user,
        'tanggal' => '2026-11-25',
        'jumlah_kg' => 45.5,
    ]);

    Penjualan::create([
        'id_user' => $petaniAdaStok->id_user,
        'tanggal_jual' => '2026-11-26',
        'jumlah_kg' => 10.0,
        'harga_per_kg' => 12500,
        'nama_pembeli' => 'Pengepul Lokal',
        'total' => 125000,
    ]);

    // Beranda Pengepul hanya ringkasan (tanpa form harga, riwayat harga, daftar petani, atau pesan masuk)
    $this->actingAs($pengepul)
        ->get(route('pengepul.dashboard'))
        ->assertOk()
        ->assertSee('Lapak Siak Jaya')
        ->assertSee(route('pengepul.harga'))
        ->assertDontSee('Atur Harga Beli')
        ->assertDontSee('Riwayat Harga Beli Anda')
        ->assertDontSee('Petani di Sekitar Wilayah')
        ->assertDontSee('Pesan Masuk dari Petani');

    // Menu Harga & Lapak memuat form atur harga beli dan riwayat harga milik lapak sendiri
    $this->actingAs($pengepul)
        ->get(route('pengepul.harga'))
        ->assertOk()
        ->assertSee('Atur Harga Beli')
        ->assertSee('Riwayat Harga Beli Anda')
        ->assertDontSee('Petani Ada Getah');

    // Pengepul melihat 35,5 Kg (45,5 - 10,0) di menu Daftar Petani tanpa membocorkan email privat
    $this->actingAs($pengepul)
        ->get(route('pengepul.petani'))
        ->assertOk()
        ->assertSee('Petani Ada Getah')
        ->assertSee('35,5 Kg')
        ->assertDontSee('rahasia.stok@example.com')
        ->assertSee('Petani Belum Sadap');

    // Filter ada_getah=1 menyaring petani yang memiliki catatan getah
    $this->actingAs($pengepul)
        ->get(route('pengepul.petani', ['ada_getah' => 1]))
        ->assertOk()
        ->assertSee('Petani Ada Getah')
        ->assertDontSee('Petani Belum Sadap');

    // Logout dulu agar rute guest login dapat menguji redirect url.intended
    $this->post(route('logout'));

    // Intended URL khusus petani di sesi tidak menyebabkan pengepul diarahkan ke halaman 403 saat login
    $this->withSession(['url.intended' => route('beranda')])
        ->post(route('login.submit'), [
            'email' => $pengepul->email,
            'password' => 'kebun karet aman 2026',
        ])
        ->assertRedirect(route('pengepul.dashboard'));
});

test('admin melihat statistik pengepul dan dapat mencari, mengubah peran, serta memoderasi status lapak', function (): void {
    $admin = createUserWithRole('admin', ['nama_lengkap' => 'Admin Utama']);
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Calon Pengepul']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Moderasi',
        'nama_usaha' => 'Lapak Moderasi',
        'harga_beli_per_kg' => 13100,
    ]);

    // Admin diarahkan ke panel admin saat login, dan tetap dapat melihat beranda website publik beserta tombol Dashboard admin
    $this->actingAs($admin)->get(route('landing'))->assertOk()->assertSee(route('admin.dashboard'));
    $this->actingAs($admin)->get(route('kontak'))->assertOk()->assertSee(route('landing'))->assertSee(route('admin.dashboard'));

    // Dashboard admin menampilkan statistik & sidebar bersih khusus admin (tanpa Pratinjau Petani/Pembeli/Harga Acuan)
    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Panel Administrator')
        ->assertSee('Menu Administrator')
        ->assertDontSee('Pantau &amp; Pratinjau', false)
        ->assertDontSee('Tampilan Petani')
        ->assertDontSee('Tampilan Pengepul')
        ->assertDontSee('MENU UTAMA')
        ->assertDontSee('Harga Acuan Getah')
        ->assertDontSee('Input Harga Acuan')
        ->assertDontSee('Pesan Kontak')
        ->assertDontSee('Getah Dicatat')
        ->assertDontSee('Total Penjualan')
        ->assertDontSee('Kontak &amp; Bantuan', false)
        ->assertSee('sidebar-logout-btn')
        ->assertSee('Pengguna Online')
        ->assertSee('Wilayah Terjangkau')
        ->assertSee('Pengepul Terdaftar')
        ->assertSee('Petani Terdaftar');

    // Akses /admin/kontak lama diarahkan rapi ke Dashboard Admin
    $this->actingAs($admin)->get('/admin/kontak')->assertRedirect('/admin/dashboard');

    // Halaman Akun Admin menampilkan Profil Administrator tanpa field kebun petani atau privasi panen
    $this->actingAs($admin)
        ->get(route('akun'))
        ->assertOk()
        ->assertSee('Profil Administrator')
        ->assertDontSee('Profil Petani')
        ->assertDontSee('Luas Lahan yang Disadap')
        ->assertDontSee('Analitik Panen Anonim');

    // Daftar Pengguna Admin menampilkan label Akun Administrator untuk kolom Info Kebun / Lapak
    $this->actingAs($admin)
        ->get(route('admin.users'))
        ->assertOk()
        ->assertSee('Akun Administrator');

    // Halaman harga getah menampilkan harga pembeli aktif per daerah tanpa form input Admin
    $this->actingAs($petani)
        ->get(route('harga-getah'))
        ->assertOk()
        ->assertSee('Harga Beli dari Pengepul per Daerah')
        ->assertSee('Lapak Moderasi')
        ->assertSee('13.100')
        ->assertDontSee('Input Harga Acuan (Admin)');

    // Admin memfilter daftar pengguna berdasarkan role pengepul
    $this->actingAs($admin)
        ->get(route('admin.users', ['role' => 'pengepul']))
        ->assertOk()
        ->assertSee('Lapak Moderasi')
        ->assertDontSee('Petani Calon Pengepul');

    // Admin dapat mengubah peran petani menjadi pengepul (dan dilarang mengubah peran sendiri)
    $this->actingAs($admin)
        ->patch(route('admin.users.role', $petani->id_user), ['role' => 'pengepul'])
        ->assertRedirect(route('admin.users'));

    expect($petani->fresh()->role)->toBe('pengepul');

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $admin->id_user), ['role' => 'petani'])
        ->assertSessionHas('error');

    expect($admin->fresh()->role)->toBe('admin');

    // Admin dapat menutup sementara lalu membuka kembali lapak pengepul
    $this->actingAs($admin)
        ->patch(route('admin.users.toggle-lapak', $pengepul->id_user))
        ->assertRedirect(route('admin.users'));

    expect($pengepul->fresh()->status_beli_aktif)->toBeFalse();
});

test('halaman login tetap ringkas dan opsi kode email serta kunci hp pc berada di lupa password', function (): void {
    $this->get(route('login'))
        ->assertOk()
        ->assertDontSee('tab-login-perangkat');

    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('Pemulihan Kata Sandi')
        ->assertSee('Tautan Reset')
        ->assertSee('Kode Email')
        ->assertSee('Kunci HP/PC');

    $admin = createUserWithRole('admin', [
        'nama_lengkap' => 'Admin OTP & Biometrik',
        'email' => 'bantuansipkaret@example.com',
    ]);

    // 1. Endpoint OTP login tetap menjawab netral pada email yang tidak terdaftar (anti-enumeration)
    $this->postJson(route('login.otp'), ['email' => 'tidakada@example.com'])
        ->assertOk()
        ->assertJsonPath('ok', true);

    // 2. Login via Kode OTP Email
    $otpCode = '482913';
    $this->withSession([
        'login_email_otp' => [
            'email' => 'bantuansipkaret@example.com',
            'hash' => Hash::make($otpCode),
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
        ],
    ])->post(route('login.submit'), [
        'metode_login' => 'otp',
        'email' => 'bantuansipkaret@example.com',
        'kode_otp' => $otpCode,
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);

    // 3. Daftarkan kunci layar perangkat di akun, logout, lalu masuk kembali via Kunci HP/PC
    $b64Url = fn (string $bin): string => rtrim(strtr(base64_encode($bin), '+/', '-_'), '=');
    $regChallengeResp = $this->actingAs($admin)->postJson(route('akun.biometrik.challenge'))->assertOk();
    $createClientData = $b64Url(json_encode([
        'type' => 'webauthn.create',
        'challenge' => $regChallengeResp->json('challenge'),
        'origin' => 'http://localhost',
    ]));

    $this->actingAs($admin)
        ->postJson(route('akun.biometrik.register'), [
            'credential_id' => 'cred-hp-admin-777',
            'client_data_json' => $createClientData,
        ])
        ->assertOk()
        ->assertJsonPath('ok', true);

    $this->post(route('logout'));
    $this->assertGuest();

    $loginChallengeResp = $this->postJson(route('login.biometrik.challenge'), [
        'email' => 'bantuansipkaret@example.com',
    ])->assertOk();

    $getClientData = $b64Url(json_encode([
        'type' => 'webauthn.get',
        'challenge' => $loginChallengeResp->json('challenge'),
        'origin' => 'http://localhost',
    ]));
    $validAuthData = $b64Url(str_repeat("\x00", 32).chr(0x05).str_repeat("\x00", 4));

    $this->post(route('login.submit'), [
        'metode_login' => 'perangkat',
        'email' => 'bantuansipkaret@example.com',
        'credential_id' => 'cred-hp-admin-777',
        'client_data_json' => $getClientData,
        'authenticator_data' => $validAuthData,
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

test('chat mendukung pengiriman foto dan file lampiran secara aman khusus peserta percakapan', function (): void {
    Storage::fake('local');

    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Lampiran']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Lampiran',
        'nama_usaha' => 'Lapak Lampiran',
        'harga_beli_per_kg' => 13500,
    ]);
    $orangLain = createUserWithRole('petani', ['nama_lengkap' => 'Penyusup Lampiran']);

    $conversation = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);

    // 1. Kirim foto getah tanpa perlu teks wajib
    $photo = UploadedFile::fake()->image('hasil-getah.png', 320, 240);
    $photoResp = $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'attachment' => $photo,
        ])
        ->assertCreated()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('message.has_attachment', true)
        ->assertJsonPath('message.is_image', true)
        ->assertJsonPath('message.attachment_name', 'hasil-getah.png');

    $photoUrl = (string) $photoResp->json('message.attachment_url');

    // 2. Kirim file PDF beserta catatan teks
    $pdf = UploadedFile::fake()->create('nota-timbangan.pdf', 128, 'application/pdf');
    $pdfResp = $this->actingAs($pengepul)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'body' => 'Berikut nota timbangan terlampir.',
            'attachment' => $pdf,
        ])
        ->assertCreated()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('message.has_attachment', true)
        ->assertJsonPath('message.is_image', false)
        ->assertJsonPath('message.attachment_name', 'nota-timbangan.pdf');

    $pdfUrl = (string) $pdfResp->json('message.attachment_url');

    // 3. Peserta percakapan dapat membuka foto & mengunduh file, penyusup ditolak 404 (anti-IDOR)
    $this->actingAs($pengepul)->get($photoUrl)->assertOk();
    $this->actingAs($petani)->get($pdfUrl)->assertOk();
    $this->actingAs($orangLain)->get($photoUrl)->assertNotFound();
    $this->actingAs($orangLain)->get($pdfUrl)->assertNotFound();

    // 4. Unggahan berbahaya seperti skrip PHP / SVG ditolak validasi
    $badFile = UploadedFile::fake()->create('script.php', 10, 'application/x-php');
    $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'attachment' => $badFile,
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors('attachment');
});

test('pengirim dapat mengubah dan menghapus pesan chat miliknya beserta sinkronisasi polling', function (): void {
    Storage::fake('local');

    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Edit Hapus']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Edit Hapus',
        'nama_usaha' => 'Lapak Edit Hapus',
        'harga_beli_per_kg' => 13800,
    ]);
    $orangLain = createUserWithRole('petani', ['nama_lengkap' => 'Pengguna Luar']);

    $conversation = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);

    // 1. Petani mengirim pesan teks dan pesan berlampiran foto
    $sendTextResp = $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'body' => 'Pesan awal salah ketik',
        ])
        ->assertCreated();
    $textMsgId = (int) $sendTextResp->json('message.id');

    $photoResp = $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'body' => 'Foto getah sebelum dihapus',
            'attachment' => UploadedFile::fake()->image('getah.png', 160, 120),
        ])
        ->assertCreated();
    $photoMsgId = (int) $photoResp->json('message.id');

    $photoRecord = ChatMessage::findOrFail($photoMsgId);
    $storedPath = (string) $photoRecord->attachment_path;
    Storage::disk('local')->assertExists($storedPath);

    // 2. Halaman chat merender menu pop-over klik ala WhatsApp (Ubah & Hapus) serta modal
    $this->actingAs($petani)
        ->get(route('chat.show', $conversation->id_conversation))
        ->assertOk()
        ->assertSee('data-chat-bubble="mine"', false)
        ->assertSee('data-msg-menu', false)
        ->assertSee('data-action="toggle-msg-menu"', false)
        ->assertSee('data-action="edit-message"', false)
        ->assertSee('data-action="delete-message"', false)
        ->assertSee('chat-edit-modal')
        ->assertSee('chat-delete-modal');

    // 3. Lawan bicara & pengguna luar tidak boleh mengubah atau menghapus pesan milik petani
    $this->actingAs($pengepul)
        ->patchJson(route('chat.message.update', [
            'conversation' => $conversation->id_conversation,
            'message' => $textMsgId,
        ]), ['body' => 'Dibajak pembeli'])
        ->assertForbidden();

    $this->actingAs($pengepul)
        ->deleteJson(route('chat.message.destroy', [
            'conversation' => $conversation->id_conversation,
            'message' => $textMsgId,
        ]))
        ->assertForbidden();

    $this->actingAs($orangLain)
        ->deleteJson(route('chat.message.destroy', [
            'conversation' => $conversation->id_conversation,
            'message' => $textMsgId,
        ]))
        ->assertNotFound();

    // 4. Mengubah pesan teks menjadi kosong ditolak (422)
    $this->actingAs($petani)
        ->patchJson(route('chat.message.update', [
            'conversation' => $conversation->id_conversation,
            'message' => $textMsgId,
        ]), ['body' => '   '])
        ->assertStatus(422);

    // 5. Pengirim mengubah pesan teks miliknya
    $this->actingAs($petani)
        ->patchJson(route('chat.message.update', [
            'conversation' => $conversation->id_conversation,
            'message' => $textMsgId,
        ]), ['body' => 'Pesan sudah diperbaiki'])
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('message.body', 'Pesan sudah diperbaiki')
        ->assertJsonPath('message.is_edited', true);

    $rawDbBody = (string) DB::table('chat_messages')
        ->where('id_message', $textMsgId)
        ->value('body');
    expect($rawDbBody)->toStartWith(ChatMessage::SERVER_ENC_PREFIX);
    expect($rawDbBody)->not->toContain('Pesan sudah diperbaiki');

    $updatedRecord = ChatMessage::findOrFail($textMsgId);
    expect($updatedRecord->body)->toBe('Pesan sudah diperbaiki');
    expect($updatedRecord->edited_at)->not->toBeNull();

    // 6. Pengirim menghapus pesan foto -> record & file lampiran ikut terhapus
    $this->actingAs($petani)
        ->deleteJson(route('chat.message.destroy', [
            'conversation' => $conversation->id_conversation,
            'message' => $photoMsgId,
        ]))
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('deleted_id', $photoMsgId);

    $this->assertDatabaseMissing('chat_messages', [
        'id_message' => $photoMsgId,
    ]);
    Storage::disk('local')->assertMissing($storedPath);

    // 7. Polling lawan bicara menerima pesan teredit dan daftar ID aktif tanpa pesan yang terhapus
    $pollResp = $this->actingAs($pengepul)
        ->getJson(route('chat.poll', $conversation->id_conversation).'?after_id='.$photoMsgId)
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('edited_messages.0.id', $textMsgId)
        ->assertJsonPath('edited_messages.0.body', 'Pesan sudah diperbaiki')
        ->assertJsonPath('edited_messages.0.is_edited', true);

    expect($pollResp->json('existing_message_ids'))->toBe([$textMsgId]);
});

test('audit perbaikan kontak publik, filter tahun riwayat, dan validasi lokasi refresh cuaca', function (): void {
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Audit']);

    // 1. Halaman Kontak publik fokus pada saluran WhatsApp & Email langsung
    $this->get(route('kontak'))
        ->assertOk()
        ->assertSee('Kirim via WhatsApp')
        ->assertSee('Kirim via Email')
        ->assertDontSee('Kirim ke Admin Web');

    // 2. Halaman Riwayat tanpa filter tahun menampilkan opsi Semua Tahun sebagai default (tidak salah pilih tahun aktif)
    $riwayatHtml = $this->actingAs($petani)->get(route('riwayat'))->assertOk()->getContent();
    expect($riwayatHtml)->not->toContain('value="'.date('Y').'" selected');

    // 3. Refresh cuaca dengan lokasi tidak valid aman jatuh ke Riau
    $this->actingAs($petani)
        ->get(route('cuaca.refresh', ['lokasi' => 'WilayahTidakValid']))
        ->assertRedirect(route('cuaca', ['lokasi' => 'Riau']));
});

test('end-to-end kompatibilitas akun legacy user, lupa sandi auth vs guest, sinkron harga akun pembeli, pembersihan lampiran hapus akun, dan API login', function (): void {
    Storage::fake('local');

    // 1. Halaman Lupa Sandi menampilkan tab Kode Email bagi guest
    $this->get(route('password.request'))
        ->assertOk()
        ->assertSee('id="tab-lupa-otp"', false)
        ->assertSee('Kembali ke Masuk');

    // 2. Akun petani legacy dengan role="user" tetap dapat mengakses seluruh menu petani tanpa 403, dan saat login hanya melihat Tautan Reset di Lupa Sandi
    $legacyUser = createUserWithRole('user', ['nama_lengkap' => 'Petani Legacy']);
    $this->actingAs($legacyUser)->get(route('beranda'))->assertOk();
    $this->actingAs($legacyUser)->get(route('akun'))->assertOk();
    $this->actingAs($legacyUser)->get(route('chat.index'))->assertOk();

    $this->actingAs($legacyUser)
        ->get(route('password.request'))
        ->assertOk()
        ->assertDontSee('id="tab-lupa-otp"', false)
        ->assertSee('Kembali ke Pengaturan Akun');

    // 3. Pengepul yang mengubah profil akun tidak menimpa data lapak & harga beli miliknya
    $pembeli = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Akun Sync',
        'nama_usaha' => 'Lapak Sync Riau',
        'harga_beli_per_kg' => 14200,
        'kabupaten' => 'Siak',
    ]);

    $this->actingAs($pembeli)
        ->post(route('akun.profil'), [
            'nama_lengkap' => 'Pengepul Akun Diubah',
            'nama_usaha' => 'Lapak Palsu',
            'harga_beli_per_kg' => 99999,
            'kabupaten' => 'Bengkalis',
        ])
        ->assertRedirect(route('akun'));

    $pembeli->refresh();
    expect($pembeli->nama_lengkap)->toBe('Pengepul Akun Diubah')
        ->and($pembeli->kabupaten)->toBe('Bengkalis')
        ->and($pembeli->nama_usaha)->toBe('Lapak Sync Riau')
        ->and((float) $pembeli->harga_beli_per_kg)->toBe(14200.0);

    // 4. Penghapusan akun membersihkan file lampiran chat di storage lokal
    $conversation = ChatConversation::create([
        'petani_id' => $legacyUser->id_user,
        'pengepul_id' => $pembeli->id_user,
        'last_message_at' => now(),
    ]);

    $sendResp = $this->actingAs($legacyUser)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'body' => 'Foto sebelum hapus akun',
            'attachment' => UploadedFile::fake()->image('sebelum-hapus.png', 100, 100),
        ])
        ->assertCreated();

    $msgRecord = ChatMessage::findOrFail((int) $sendResp->json('message.id'));
    $attPath = (string) $msgRecord->attachment_path;
    Storage::disk('local')->assertExists($attPath);

    $this->actingAs($legacyUser)
        ->delete(route('akun.hapus'), [
            'metode_verifikasi' => 'password',
            'password_hapus' => 'kebun karet aman 2026',
        ])
        ->assertRedirect(route('landing'));

    Storage::disk('local')->assertMissing($attPath);

    // 5. Endpoint stateless /api/login dan /api/register merespons JSON bersih tanpa error session
    $this->postJson('/api/login', [
        'email' => $pembeli->email,
        'password' => 'salah-sandi',
    ])->assertStatus(401)->assertJsonPath('ok', false);

    $this->postJson('/api/login', [
        'email' => $pembeli->email,
        'password' => 'kebun karet aman 2026',
    ])->assertOk()->assertJsonPath('ok', true)->assertJsonPath('user.email', $pembeli->email);
});

test('chat mendukung enkripsi end-to-end zero-knowledge, cadangan pin kunci, lampiran terenkripsi, dan kompatibilitas pesan lama', function (): void {
    Storage::fake('local');

    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani E2EE']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul E2EE',
        'nama_usaha' => 'Lapak Aman E2EE',
        'harga_beli_per_kg' => 14500,
    ]);
    $orangLain = createUserWithRole('petani', ['nama_lengkap' => 'Penyusup E2EE']);

    $validPubKeyPetani = json_encode([
        'kty' => 'EC',
        'crv' => 'P-256',
        'x' => 'f83OJ3D2xF1Bg8vub9tLe1gHMzV76e8Tus9uPHvRVEU',
        'y' => 'x_FEzRu9m36HLN_tue659LNpXW6pCyStikYjKIWI5a0',
        'ext' => true,
    ], JSON_THROW_ON_ERROR);

    $validPubKeyPengepul = json_encode([
        'kty' => 'EC',
        'crv' => 'P-256',
        'x' => '1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6q7r8s9t0u1v2',
        'y' => '9z8y7x6w5v4u3t2s1r0q9p8o7n6m5l4k3j2i1h0g9f8',
        'ext' => true,
    ], JSON_THROW_ON_ERROR);

    $leakedPrivateKeyJwk = json_encode([
        'kty' => 'EC',
        'crv' => 'P-256',
        'x' => 'f83OJ3D2xF1Bg8vub9tLe1gHMzV76e8Tus9uPHvRVEU',
        'y' => 'x_FEzRu9m36HLN_tue659LNpXW6pCyStikYjKIWI5a0',
        'd' => 'jpsQnnGQmL-YBIffH1BSy6uoljWaLQeEpC3WaxN creation',
    ], JSON_THROW_ON_ERROR);

    // 1. Server wajib menolak JWK yang mengandung komponen kunci privat ("d")
    $this->actingAs($petani)
        ->postJson(route('chat.e2ee.key'), [
            'public_key' => $leakedPrivateKeyJwk,
        ])
        ->assertStatus(422);

    // 2. Simpan kunci publik valid + cadangan PIN terenkripsi (zero-knowledge)
    $this->actingAs($petani)
        ->postJson(route('chat.e2ee.key'), [
            'public_key' => $validPubKeyPetani,
            'encrypted_private_key' => 'cipherPrivateKeyBase64UrlExample',
            'key_salt' => 'saltBase64Url1234',
            'key_iv' => 'ivBase64Url5678',
        ])
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('has_key', true)
        ->assertJsonPath('has_backup', true);

    $this->actingAs($pengepul)
        ->postJson(route('chat.e2ee.key'), [
            'public_key' => $validPubKeyPengepul,
        ])
        ->assertOk()
        ->assertJsonPath('has_key', true)
        ->assertJsonPath('has_backup', false);

    // Field cadangan privat tersembunyi dari serialisasi model User, tetapi tersedia khusus di endpoint backup pemilik
    $petaniFresh = $petani->fresh();
    expect($petaniFresh->toArray())->not->toHaveKeys([
        'e2ee_encrypted_private_key',
        'e2ee_key_salt',
        'e2ee_key_iv',
    ]);

    $this->actingAs($petani)
        ->getJson(route('chat.e2ee.backup'))
        ->assertOk()
        ->assertJsonPath('has_backup', true)
        ->assertJsonPath('encrypted_private_key', 'cipherPrivateKeyBase64UrlExample')
        ->assertJsonPath('key_salt', 'saltBase64Url1234')
        ->assertJsonPath('key_iv', 'ivBase64Url5678');

    $conversation = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);

    // 3. Pesan dengan is_e2ee=true wajib memakai format ciphertext e2ee:v1:
    $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'is_e2ee' => true,
            'body' => 'teks-biasa-tanpa-prefix',
        ])
        ->assertStatus(422);

    // 4. Kirim pesan teks terenkripsi E2EE -> disimpan persis apa adanya di DB (zero-knowledge)
    $cipherBody = 'e2ee:v1:YWJjZGVmZ2hpamts.MTIzNDU2Nzg5MDEyMzQ1Njc4OTA';
    $sendE2eeResp = $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'is_e2ee' => true,
            'body' => $cipherBody,
        ])
        ->assertCreated()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('message.is_e2ee', true)
        ->assertJsonPath('message.body', $cipherBody);

    $e2eeMsgId = (int) $sendE2eeResp->json('message.id');
    expect(DB::table('chat_messages')->where('id_message', $e2eeMsgId)->value('body'))->toBe($cipherBody);
    expect(ChatMessage::findOrFail($e2eeMsgId)->previewText())->toBe('Pesan terenkripsi E2EE');

    // Ringkasan notifikasi HP untuk pesan E2EE tidak pernah membocorkan ciphertext
    $unreadResp = $this->actingAs($pengepul)
        ->getJson(route('chat.unread'))
        ->assertOk()
        ->assertJsonPath('latest_unread.id', $e2eeMsgId)
        ->assertJsonPath('latest_unread.preview', 'Pesan terenkripsi E2EE')
        ->assertJsonPath('latest_unread.is_e2ee', true);
    expect($unreadResp->getContent())->not->toContain('YWJjZGVmZ2hpamts');

    // 5. Kirim lampiran terenkripsi E2EE (blob biner + metadata terenkripsi)
    $encMeta = 'e2ee:v1:aXZtZXRhMTIzNDU2.Y2lwaGVybWV0YQ';
    $encBlob = UploadedFile::fake()->createWithContent('lampiran-terenkripsi.enc', random_bytes(64));
    $sendFileResp = $this->actingAs($petani)
        ->postJson(route('chat.send', $conversation->id_conversation), [
            'is_e2ee' => true,
            'attachment' => $encBlob,
            'attachment_meta_encrypted' => $encMeta,
        ])
        ->assertCreated()
        ->assertJsonPath('message.is_e2ee', true)
        ->assertJsonPath('message.has_attachment', true)
        ->assertJsonPath('message.attachment_name', 'lampiran-terenkripsi.enc')
        ->assertJsonPath('message.attachment_meta_encrypted', $encMeta);

    $encAttUrl = (string) $sendFileResp->json('message.attachment_url');
    $this->actingAs($pengepul)
        ->get($encAttUrl)
        ->assertOk()
        ->assertHeader('Content-Type', 'application/octet-stream');
    $this->actingAs($orangLain)->get($encAttUrl)->assertNotFound();

    // 6. Edit pesan E2EE wajib berupa ciphertext baru dan tersinkron lewat polling beserta kunci publik lawan
    $editedCipher = 'e2ee:v1:bmV3aXZ2YWx1ZTEy.bmV3Y2lwaGVydGV4dA';
    $this->actingAs($petani)
        ->patchJson(route('chat.message.update', [
            'conversation' => $conversation->id_conversation,
            'message' => $e2eeMsgId,
        ]), ['body' => 'bukan-ciphertext'])
        ->assertStatus(422);

    $this->actingAs($petani)
        ->patchJson(route('chat.message.update', [
            'conversation' => $conversation->id_conversation,
            'message' => $e2eeMsgId,
        ]), ['body' => $editedCipher, 'is_e2ee' => true])
        ->assertOk()
        ->assertJsonPath('message.is_e2ee', true)
        ->assertJsonPath('message.body', $editedCipher)
        ->assertJsonPath('message.is_edited', true);

    $this->actingAs($pengepul)
        ->getJson(route('chat.poll', $conversation->id_conversation).'?after_id='.$e2eeMsgId)
        ->assertOk()
        ->assertJsonPath('counterpart_public_key', $petaniFresh->e2ee_public_key)
        ->assertJsonPath('edited_messages.0.id', $e2eeMsgId)
        ->assertJsonPath('edited_messages.0.body', $editedCipher)
        ->assertJsonPath('inbox_meta.0.last_is_e2ee', true);

    // 7. Pesan teks lama (legacy plaintext tanpa prefix srv:v1:) tetap terbaca normal tanpa error
    $legacyId = DB::table('chat_messages')->insertGetId([
        'id_conversation' => $conversation->id_conversation,
        'sender_id' => $pengepul->id_user,
        'body' => 'Pesan lama sebelum enkripsi aktif',
        'is_e2ee' => false,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    expect(ChatMessage::findOrFail($legacyId)->body)->toBe('Pesan lama sebelum enkripsi aktif');

    // 8. Halaman chat merender indikator, modal info E2EE, modal pemulihan PIN, dan engine WebCrypto
    $this->actingAs($petani)
        ->get(route('chat.show', $conversation->id_conversation))
        ->assertOk()
        ->assertSee('chat-e2ee-badge')
        ->assertSee('chat-e2ee-banner')
        ->assertSee('chat-e2ee-modal')
        ->assertSee('chat-e2ee-unlock-modal')
        ->assertSee('chat-image-viewer-modal')
        ->assertSee('chat-counterpart-online-text')
        ->assertSee('sipkaret-e2ee.js');
});

test('chat menampilkan status online real-time ketika lawan aktif di web dan menyembunyikannya saat offline', function (): void {
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Aktif']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Aktif',
        'nama_usaha' => 'Lapak Online Jaya',
    ]);

    $conversation = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);

    // Awalnya pengepul belum aktif -> counterpart_online harus false (offline tidak menampilkan label khusus)
    $this->actingAs($petani)
        ->getJson(route('chat.poll', $conversation->id_conversation).'?after_id=0')
        ->assertOk()
        ->assertJsonPath('counterpart_online', false)
        ->assertJsonPath('inbox_meta.0.counterpart_online', false);

    // Polling background (?bg=1) dari pengepul tidak menandai pengepul sebagai online
    $this->actingAs($pengepul)
        ->getJson(route('chat.unread').'?bg=1')
        ->assertOk();

    expect($pengepul->isOnline())->toBeFalse();

    // Pengepul membuka halaman web secara aktif -> langsung terdeteksi online
    UserDeviceSession::create([
        'id_user' => $pengepul->id_user,
        'session_id' => 'sess-online-pengepul',
        'device_name' => 'Chrome Android',
        'ip_address' => '127.0.0.1',
        'last_active_at' => now(),
        'created_at' => now(),
    ]);

    expect($pengepul->isOnline())->toBeTrue();

    $this->actingAs($petani)
        ->getJson(route('chat.poll', $conversation->id_conversation).'?after_id=0')
        ->assertOk()
        ->assertJsonPath('counterpart_online', true)
        ->assertJsonPath('inbox_meta.0.counterpart_online', true);

    // Jika sesi pengepul sudah tidak aktif lebih dari 45 detik -> kembali offline (false)
    UserDeviceSession::where('session_id', 'sess-online-pengepul')->update([
        'last_active_at' => now()->subSeconds(60),
    ]);

    expect($pengepul->isOnline())->toBeFalse();

    $this->actingAs($petani)
        ->getJson(route('chat.poll', $conversation->id_conversation).'?after_id=0')
        ->assertOk()
        ->assertJsonPath('counterpart_online', false)
        ->assertJsonPath('inbox_meta.0.counterpart_online', false);
});

test('chat mendukung hapus untuk semua dengan bekas, hapus untuk saya, teruskan ke kontak baru, dan foto sekali lihat', function (): void {
    Storage::fake('local');

    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani WA']);
    $pengepulA = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul A',
        'nama_usaha' => 'Lapak A',
    ]);
    $pengepulB = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul B',
        'nama_usaha' => 'Lapak B',
    ]);

    $conv = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepulA->id_user,
        'last_message_at' => now(),
    ]);

    // 1. Kirim pesan teks lalu Hapus untuk Semua Orang (scope=everyone) -> meninggalkan jejak & tidak bisa diedit lagi
    $msgResp = $this->actingAs($petani)
        ->postJson(route('chat.send', $conv->id_conversation), [
            'body' => 'Pesan rahasia yang mau ditarik',
        ])
        ->assertCreated();
    $msgId = (int) $msgResp->json('message.id');

    // Lawan bicara tidak boleh Hapus untuk Semua Orang (403)
    $this->actingAs($pengepulA)
        ->deleteJson(route('chat.message.destroy', [
            'conversation' => $conv->id_conversation,
            'message' => $msgId,
        ]), ['scope' => 'everyone'])
        ->assertForbidden();

    // Pengirim Hapus untuk Semua Orang -> tersinkron ke polling lawan sebagai is_deleted_for_everyone
    $this->actingAs($petani)
        ->deleteJson(route('chat.message.destroy', [
            'conversation' => $conv->id_conversation,
            'message' => $msgId,
        ]), ['scope' => 'everyone'])
        ->assertOk()
        ->assertJsonPath('scope', 'everyone')
        ->assertJsonPath('message.is_deleted_for_everyone', true)
        ->assertJsonPath('message.body', '');

    expect(ChatMessage::findOrFail($msgId)->previewText())->toBe('Pesan ini telah dihapus');

    $this->actingAs($pengepulA)
        ->getJson(route('chat.poll', $conv->id_conversation).'?after_id='.$msgId)
        ->assertOk()
        ->assertJsonPath('edited_messages.0.id', $msgId)
        ->assertJsonPath('edited_messages.0.is_deleted_for_everyone', true);

    // 2. Hapus untuk Saya (scope=me) pada pesan lawan -> hilang dari tampilan pengepulA, tapi tetap terlihat oleh petani
    $msgPetani2 = (int) $this->actingAs($petani)
        ->postJson(route('chat.send', $conv->id_conversation), [
            'body' => '[[fwd]]'."\n".'Info harga terbaru hari ini',
        ])
        ->assertCreated()
        ->json('message.id');

    expect(ChatMessage::findOrFail($msgPetani2)->previewText())->toBe('Info harga terbaru hari ini');

    $this->actingAs($pengepulA)
        ->deleteJson(route('chat.message.destroy', [
            'conversation' => $conv->id_conversation,
            'message' => $msgPetani2,
        ]), ['scope' => 'me'])
        ->assertOk()
        ->assertJsonPath('scope', 'me')
        ->assertJsonPath('deleted_id', $msgPetani2);

    $pollPengepulA = $this->actingAs($pengepulA)
        ->getJson(route('chat.poll', $conv->id_conversation).'?after_id=0')
        ->assertOk();
    expect($pollPengepulA->json('existing_message_ids'))->not->toContain($msgPetani2);

    $pollPetani = $this->actingAs($petani)
        ->getJson(route('chat.poll', $conv->id_conversation).'?after_id=0')
        ->assertOk();
    expect($pollPetani->json('existing_message_ids'))->toContain($msgPetani2);

    // 3. Endpoint siapkan percakapan (chat.ensure) untuk Teruskan Pesan ke kontak baru (Lapak B)
    $ensureResp = $this->actingAs($petani)
        ->postJson(route('chat.ensure'), ['target_user_id' => $pengepulB->id_user])
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('counterpart_name', 'Lapak B');
    expect((int) $ensureResp->json('conversation_id'))->toBeGreaterThan(0);

    // 4. Foto Sekali Lihat (View Once): pengirim tidak bisa buka sendiri, penerima hanya bisa buka 1x lalu file terhapus
    $voPhoto = UploadedFile::fake()->image('sekali-lihat.jpg', 320, 320);
    $voResp = $this->actingAs($petani)
        ->postJson(route('chat.send', $conv->id_conversation), [
            'attachment' => $voPhoto,
            'is_view_once' => true,
        ])
        ->assertCreated()
        ->assertJsonPath('message.is_view_once', true)
        ->assertJsonPath('message.is_view_once_opened', false);

    $voId = (int) $voResp->json('message.id');
    $voRecord = ChatMessage::findOrFail($voId);
    $voStoredPath = (string) $voRecord->attachment_path;
    Storage::disk('local')->assertExists($voStoredPath);

    // Pengirim ditolak saat coba buka / unduh foto sekali lihat miliknya sendiri
    $this->actingAs($petani)
        ->postJson(route('chat.message.view-once', [
            'conversation' => $conv->id_conversation,
            'message' => $voId,
        ]))
        ->assertForbidden();

    $this->actingAs($petani)
        ->get(route('chat.attachment', [
            'conversation' => $conv->id_conversation,
            'message' => $voId,
        ]))
        ->assertForbidden();

    // Penerima mengunduh foto sekali lihat, lalu mengkonsumsinya (1x saja)
    $this->actingAs($pengepulA)
        ->get(route('chat.attachment', [
            'conversation' => $conv->id_conversation,
            'message' => $voId,
        ]))
        ->assertOk();

    $this->actingAs($pengepulA)
        ->postJson(route('chat.message.view-once', [
            'conversation' => $conv->id_conversation,
            'message' => $voId,
        ]))
        ->assertOk()
        ->assertJsonPath('message.is_view_once_opened', true)
        ->assertJsonPath('message.has_attachment', false);

    Storage::disk('local')->assertMissing($voStoredPath);

    // Percobaan membuka kedua kali langsung ditolak (410 Gone) & lampiran 404
    $this->actingAs($pengepulA)
        ->postJson(route('chat.message.view-once', [
            'conversation' => $conv->id_conversation,
            'message' => $voId,
        ]))
        ->assertStatus(410);

    $this->actingAs($pengepulA)
        ->get(route('chat.attachment', [
            'conversation' => $conv->id_conversation,
            'message' => $voId,
        ]))
        ->assertNotFound();

    // Pengirim menerima update status "Dibuka" lewat polling
    $this->actingAs($petani)
        ->getJson(route('chat.poll', $conv->id_conversation).'?after_id='.$voId)
        ->assertOk()
        ->assertJsonPath('edited_messages.1.id', $voId)
        ->assertJsonPath('edited_messages.1.is_view_once_opened', true);
});

test('menu chat menampilkan daftar percakapan tanpa langsung membuka isi chat dan pratinjau selalu pesan terakhir', function (): void {
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Inbox']);
    $pengepul = createUserWithRole('pengepul', [
        'nama_lengkap' => 'Pengepul Inbox',
        'nama_usaha' => 'Lapak Sumber Jaya',
    ]);

    $conv = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);

    $this->actingAs($petani)->postJson(route('chat.send', $conv->id_conversation), ['body' => 'p'])->assertCreated();
    $this->actingAs($pengepul)->postJson(route('chat.send', $conv->id_conversation), ['body' => 'yoww'])->assertCreated();
    $lastResp = $this->actingAs($pengepul)->postJson(route('chat.send', $conv->id_conversation), ['body' => 'karet sekilo bang'])->assertCreated();
    $lastMsgId = (int) $lastResp->json('message.id');

    // Klik menu Chat (/chat) -> tidak langsung membuka isi chat & tidak otomatis menandai pesan belum dibaca sebagai dibaca
    $this->actingAs($petani)
        ->get(route('chat.index'))
        ->assertOk()
        ->assertSee('Lapak Sumber Jaya')
        ->assertSee('karet sekilo bang')
        ->assertDontSee('id="chat-messages-box"', false);

    expect(ChatMessage::findOrFail($lastMsgId)->read_at)->toBeNull();

    // Saat ruang chat dibuka & polling berjalan, pratinjau inbox tetap menampilkan pesan terakhir (bukan pesan pertama 'p')
    $this->actingAs($petani)
        ->getJson(route('chat.poll', $conv->id_conversation).'?after_id=0')
        ->assertOk()
        ->assertJsonPath('inbox_meta.0.last_preview', 'karet sekilo bang');
});

test('header chat ala whatsapp tampil dan bersihkan obrolan hanya berlaku untuk pengguna yang membersihkan', function (): void {
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Bersih']);
    $pengepul = createUserWithRole('pengepul', ['nama_lengkap' => 'Pengepul Bersih']);
    $outsider = createUserWithRole('petani', ['nama_lengkap' => 'Orang Luar']);

    $conv = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);

    $this->actingAs($petani)->postJson(route('chat.send', $conv->id_conversation), ['body' => 'halo'])->assertCreated();
    $this->actingAs($pengepul)->postJson(route('chat.send', $conv->id_conversation), ['body' => 'iya bang'])->assertCreated();

    $this->actingAs($petani)
        ->get(route('chat.show', $conv->id_conversation))
        ->assertOk()
        ->assertSee('id="chat-header-menu"', false)
        ->assertSee('id="chat-search-toggle-btn"', false)
        ->assertSee('id="chat-contact-info-modal"', false)
        ->assertSee('id="chat-theme-modal"', false);

    $this->actingAs($outsider)
        ->postJson(route('chat.clear', $conv->id_conversation))
        ->assertNotFound();

    $this->actingAs($petani)
        ->postJson(route('chat.clear', $conv->id_conversation))
        ->assertOk()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('cleared_count', 2);

    $this->actingAs($petani)
        ->get(route('chat.show', $conv->id_conversation))
        ->assertOk()
        ->assertDontSee('iya bang');

    $this->actingAs($pengepul)
        ->get(route('chat.show', $conv->id_conversation))
        ->assertOk()
        ->assertSee('iya bang');
});

test('akun admin utama yang dilindungi tidak dapat diubah perannya atau dihapus admin lain', function (): void {
    $protected = createUserWithRole('admin', [
        'nama_lengkap' => 'Bantuan Sipkaret',
        'email' => 'bantuansipkaret@gmail.com',
    ]);
    $otherAdmin = createUserWithRole('admin', ['nama_lengkap' => 'Admin Lain']);

    $this->actingAs($otherAdmin)
        ->patch(route('admin.users.role', $protected->id_user), ['role' => 'petani'])
        ->assertSessionHas('error');

    $this->actingAs($otherAdmin)
        ->patch(route('admin.users.role', $protected->id_user), ['role' => 'pengepul'])
        ->assertSessionHas('error');

    $this->actingAs($otherAdmin)
        ->delete(route('admin.users.destroy', $protected->id_user))
        ->assertSessionHas('error');

    expect($protected->fresh())->not->toBeNull()
        ->and($protected->fresh()->role)->toBe('admin');

    $this->actingAs($otherAdmin)
        ->get(route('admin.users'))
        ->assertOk()
        ->assertSee('Akun dilindungi');
});

test('pengguna yang dijadikan admin kehilangan profil dan seluruh percakapan chatnya', function (): void {
    $admin = createUserWithRole('admin', ['nama_lengkap' => 'Admin Pengubah']);
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Naik Jabatan']);
    $pengepul = createUserWithRole('pengepul', ['nama_lengkap' => 'Pengepul Lawan']);

    $conv = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);
    $this->actingAs($petani)->postJson(route('chat.send', $conv->id_conversation), ['body' => 'halo bos'])->assertCreated();

    $this->actingAs($pengepul)
        ->get(route('chat.index'))
        ->assertOk()
        ->assertSee('Petani Naik Jabatan');

    $this->actingAs($admin)
        ->patch(route('admin.users.role', $petani->id_user), ['role' => 'admin'])
        ->assertRedirect(route('admin.users'));

    expect(ChatConversation::query()->whereKey($conv->id_conversation)->exists())->toBeFalse()
        ->and(ChatMessage::query()->where('id_conversation', $conv->id_conversation)->exists())->toBeFalse();

    $this->actingAs($pengepul)
        ->get(route('chat.index'))
        ->assertOk()
        ->assertDontSee('halo bos');
});

test('endpoint inbox mengurutkan percakapan dengan pesan terbaru di paling atas', function (): void {
    $pengepul = createUserWithRole('pengepul', ['nama_lengkap' => 'Pengepul Inbox Cepat']);
    $petaniLama = createUserWithRole('petani', ['nama_lengkap' => 'Petani Lama']);
    $petaniBaru = createUserWithRole('petani', ['nama_lengkap' => 'Petani Baru']);

    $convLama = ChatConversation::create([
        'petani_id' => $petaniLama->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now()->subMinutes(10),
    ]);
    $convBaru = ChatConversation::create([
        'petani_id' => $petaniBaru->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now()->subMinutes(5),
    ]);

    $this->actingAs($pengepul)
        ->getJson(route('chat.inbox'))
        ->assertOk()
        ->assertJsonPath('inbox_meta.0.id', $convBaru->id_conversation)
        ->assertJsonPath('inbox_meta.1.id', $convLama->id_conversation);

    $this->actingAs($petaniLama)
        ->postJson(route('chat.send', $convLama->id_conversation), ['body' => 'terbaru nih'])
        ->assertCreated();

    $this->actingAs($pengepul)
        ->getJson(route('chat.inbox'))
        ->assertOk()
        ->assertJsonPath('inbox_meta.0.id', $convLama->id_conversation)
        ->assertJsonPath('inbox_meta.0.last_preview', 'terbaru nih')
        ->assertJsonPath('inbox_meta.0.unread_count', 1)
        ->assertJsonPath('total_unread', 1);
});

test('halaman edit profil tersendiri bergaya tiktok tampil sesuai peran dan menyimpan perubahan', function (): void {
    $petani = createUserWithRole('petani', ['nama_lengkap' => 'Petani Profil', 'luas_lahan' => 1.5]);
    $pengepul = createUserWithRole('pengepul', ['nama_lengkap' => 'Pengepul Profil', 'nama_usaha' => 'Lapak Maju']);
    $admin = createUserWithRole('admin', ['nama_lengkap' => 'Admin Profil']);

    $this->actingAs($petani)
        ->get(route('akun'))
        ->assertOk()
        ->assertSee('Edit profil')
        ->assertSee(route('akun.edit-profil'), false)
        ->assertDontSee('Simpan Perubahan Profil');

    $this->actingAs($petani)
        ->get(route('akun.edit-profil'))
        ->assertOk()
        ->assertSee('Edit profil')
        ->assertSee('Ubah foto')
        ->assertSee('Tentang Anda')
        ->assertSee('Luas Kebun');

    $this->actingAs($pengepul)
        ->get(route('akun.edit-profil'))
        ->assertOk()
        ->assertSee('Profil Pengepul')
        ->assertDontSee('Informasi Lapak')
        ->assertDontSee('Harga Beli Hari Ini');

    $this->actingAs($admin)
        ->get(route('akun.edit-profil'))
        ->assertOk()
        ->assertSee('Profil Administrator')
        ->assertDontSee('Luas Kebun')
        ->assertDontSee('Informasi Lapak');

    $this->actingAs($petani)
        ->post(route('akun.profil'), [
            'stay_on_edit' => '1',
            'nama_lengkap' => 'Petani Profil Baru',
            'luas_lahan' => '2.5',
            'kabupaten' => 'Bengkalis',
        ])
        ->assertRedirect(route('akun.edit-profil'));

    expect($petani->fresh()->nama_lengkap)->toBe('Petani Profil Baru')
        ->and((float) $petani->fresh()->luas_lahan)->toBe(2.5)
        ->and($petani->fresh()->kabupaten)->toBe('Bengkalis');
});
