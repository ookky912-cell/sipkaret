<?php

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

function makeAvatarTestUser(string $role = 'petani'): User
{
    $user = User::create([
        'nama_lengkap' => 'Pengguna Foto '.$role,
        'email' => 'foto.'.$role.'.'.uniqid().'@example.com',
        'password' => Hash::make('kebun karet aman 2026'),
        'kabupaten' => 'Bengkalis',
    ]);
    $user->role = $role;
    $user->save();

    return $user->fresh();
}

test('pengguna dapat mengunggah, melihat, mengganti, dan menghapus foto profil dari galeri', function (): void {
    Storage::fake('local');
    $user = makeAvatarTestUser();

    $this->actingAs($user)
        ->postJson(route('akun.avatar.update'), [
            'avatar' => UploadedFile::fake()->image('galeri.jpg', 320, 320),
        ])
        ->assertOk()
        ->assertJsonPath('ok', true);

    $firstPath = $user->fresh()->avatar_path;
    expect($firstPath)->not->toBeNull();
    Storage::disk('local')->assertExists($firstPath);

    $this->actingAs($user)
        ->get(route('user.avatar', $user->id_user))
        ->assertOk()
        ->assertHeader('X-Content-Type-Options', 'nosniff');

    $this->actingAs($user)
        ->postJson(route('akun.avatar.update'), [
            'avatar' => UploadedFile::fake()->image('baru.png', 320, 320),
        ])
        ->assertOk();

    $secondPath = $user->fresh()->avatar_path;
    expect($secondPath)->not->toBe($firstPath);
    Storage::disk('local')->assertMissing($firstPath);
    Storage::disk('local')->assertExists($secondPath);

    $this->actingAs($user)
        ->deleteJson(route('akun.avatar.destroy'))
        ->assertOk()
        ->assertJsonPath('avatar_url', null);

    expect($user->fresh()->avatar_path)->toBeNull();
    Storage::disk('local')->assertMissing($secondPath);
    $this->actingAs($user)->get(route('user.avatar', $user->id_user))->assertNotFound();
});

test('unggah foto profil menolak file bukan gambar dan foto tidak dapat diakses tamu', function (): void {
    Storage::fake('local');
    $user = makeAvatarTestUser('pengepul');

    $this->actingAs($user)
        ->postJson(route('akun.avatar.update'), [
            'avatar' => UploadedFile::fake()->create('skrip.php', 10, 'application/x-php'),
        ])
        ->assertStatus(422)
        ->assertJsonValidationErrors('avatar');

    expect($user->fresh()->avatar_path)->toBeNull();

    auth()->logout();
    $this->get(route('user.avatar', $user->id_user))->assertRedirect(route('login'));
});

test('foto profil ikut terhapus saat akun dihapus permanen', function (): void {
    Storage::fake('local');
    $user = makeAvatarTestUser();

    $this->actingAs($user)
        ->postJson(route('akun.avatar.update'), [
            'avatar' => UploadedFile::fake()->image('galeri.jpg', 200, 200),
        ])
        ->assertOk();

    $path = $user->fresh()->avatar_path;
    Storage::disk('local')->assertExists($path);

    $this->actingAs($user)
        ->delete(route('akun.hapus'), [
            'metode_verifikasi' => 'password',
            'password_hapus' => 'kebun karet aman 2026',
        ])
        ->assertRedirect(route('landing'));

    $this->assertDatabaseMissing('users', ['id_user' => $user->id_user]);
    Storage::disk('local')->assertMissing($path);
});

test('aplikasi menyediakan manifest PWA dan service worker untuk notifikasi HP', function (): void {
    expect(public_path('manifest.json'))->toBeFile();
    expect(public_path('sw.js'))->toBeFile();

    $manifest = json_decode((string) file_get_contents(public_path('manifest.json')), true);
    expect($manifest['short_name'])->toBe('SIPKaret');
    expect($manifest['display'])->toBe('standalone');

    $this->get(route('landing'))->assertOk()->assertSee('manifest.json', false);
});

test('pengguna dapat mengirim dan memutar pesan suara (VN) di chat', function (): void {
    Storage::fake('local');
    $petani = makeAvatarTestUser('petani');
    $pengepul = makeAvatarTestUser('pengepul');

    $conversation = ChatConversation::create([
        'petani_id' => $petani->id_user,
        'pengepul_id' => $pengepul->id_user,
        'last_message_at' => now(),
    ]);

    // Minimal valid Ogg header bytes agar dikenali sebagai audio/ogg
    $fakeAudio = UploadedFile::fake()->createWithContent('vn-1700000000.ogg', "OggS\x00\x02".str_repeat("\x00", 64));

    $resp = $this->actingAs($petani)
        ->post(route('chat.send', $conversation->id_conversation), [
            'is_e2ee' => '0',
            'attachment' => $fakeAudio,
        ], ['Accept' => 'application/json'])
        ->assertCreated()
        ->assertJsonPath('ok', true)
        ->assertJsonPath('message.is_audio', true);

    $msgId = (int) $resp->json('message.id');
    expect(ChatMessage::findOrFail($msgId)->previewText())->toBe('Pesan suara (VN)');

    $this->actingAs($pengepul)
        ->get(route('chat.attachment', [$conversation->id_conversation, $msgId]))
        ->assertOk()
        ->assertHeader('Accept-Ranges', 'bytes');
});

test('sinkronisasi otomatis kunci E2EE lintas perangkat menyimpan kunci terenkripsi di server dan dapat dipulihkan pemilik', function (): void {
    $petani = makeAvatarTestUser('petani');

    $pubJwk = json_encode([
        'kty' => 'EC',
        'crv' => 'P-256',
        'x' => 'f83OJ3D2xF1Bg8vub9tLe1gHMzV76e8Tus9uPHvRVEU',
        'y' => 'x_FEzRu9m36HLN_tue659LNpXW6pCyStikYjKIWI5a0',
        'ext' => true,
    ], JSON_THROW_ON_ERROR);

    $privJwk = json_encode([
        'kty' => 'EC',
        'crv' => 'P-256',
        'x' => 'f83OJ3D2xF1Bg8vub9tLe1gHMzV76e8Tus9uPHvRVEU',
        'y' => 'x_FEzRu9m36HLN_tue659LNpXW6pCyStikYjKIWI5a0',
        'd' => 'jpsQnnGQmL-YBIffH1BSy6uoljWaLQeEpC3WaxN_test',
        'ext' => true,
    ], JSON_THROW_ON_ERROR);

    $this->actingAs($petani)
        ->postJson(route('chat.e2ee.key'), [
            'public_key' => $pubJwk,
            'auto_private_key' => $privJwk,
        ])
        ->assertOk()
        ->assertJsonPath('has_auto_sync', true)
        ->assertJsonPath('has_pin_backup', false);

    // Kunci privat di DB wajib terenkripsi (bukan JWK mentah)
    $rawStored = (string) $petani->fresh()->e2ee_encrypted_private_key;
    expect($rawStored)->not->toContain('jpsQnnGQmL-YBIffH1BSy6uoljWaLQeEpC3WaxN_test');

    // Perangkat kedua milik akun yang sama dapat menyinkronkan kunci secara otomatis
    $this->actingAs($petani)
        ->getJson(route('chat.e2ee.backup'))
        ->assertOk()
        ->assertJsonPath('is_auto_sync', true)
        ->assertJsonPath('auto_private_key', $privJwk);
});
