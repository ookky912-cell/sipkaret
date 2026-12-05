<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;

class User extends Authenticatable
{
    use Notifiable;

    public const ONLINE_WINDOW_SECONDS = 45;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    public $timestamps = false;

    /**
     * Nilai default atribut model.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'role' => 'petani',
    ];

    /**
     * The attributes that are mass assignable.
     * Catatan Keamanan: Kolom 'role' sengaja TIDAK dimasukkan ke dalam $fillable
     * untuk mencegah Privilege Escalation via Mass Assignment (Jobsheet 3 & Jobsheet 5).
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'luas_lahan',
        'kabupaten',
        'nama_usaha',
        'harga_beli_per_kg',
        'alamat_lapak',
        'catatan_pembelian',
        'status_beli_aktif',
        'remember_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'avatar_path',
        'biometric_credential_id',
        'e2ee_encrypted_private_key',
        'e2ee_key_salt',
        'e2ee_key_iv',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'harga_beli_per_kg' => 'float',
            'status_beli_aktif' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
            'e2ee_key_updated_at' => 'datetime',
            'privacy_profil_privat' => 'boolean',
            'privacy_analitik_anonim' => 'boolean',
            'privacy_notifikasi_harga' => 'boolean',
            'privacy_consent_at' => 'datetime',
        ];
    }

    /**
     * Cek apakah pengguna telah memiliki kunci publik E2EE (ECDH P-256).
     */
    public function hasE2eeKey(): bool
    {
        return ! empty($this->e2ee_public_key);
    }

    /**
     * Cek apakah pengguna memiliki cadangan kunci privat E2EE (sinkronisasi otomatis maupun PIN).
     */
    public function hasE2eeBackup(): bool
    {
        return ! empty($this->e2ee_encrypted_private_key)
            && ! empty($this->e2ee_key_salt)
            && ! empty($this->e2ee_key_iv);
    }

    /**
     * Cek apakah cadangan kunci E2EE memakai sinkronisasi otomatis lintas perangkat (HP & Laptop).
     */
    public function hasAutoSyncE2eeKey(): bool
    {
        return $this->hasE2eeBackup()
            && $this->e2ee_key_salt === 'auto-sync'
            && $this->e2ee_key_iv === 'laravel-crypt';
    }

    /**
     * Cek apakah pengguna sudah mengaktifkan cadangan PIN pemulihan zero-knowledge.
     */
    public function hasPinE2eeBackup(): bool
    {
        return $this->hasE2eeBackup() && ! $this->hasAutoSyncE2eeKey();
    }

    /**
     * Cek apakah Verifikasi 2 Langkah telah aktif dan terkonfirmasi.
     */
    public function hasTwoFactorEnabled(): bool
    {
        return ! empty($this->two_factor_secret) && $this->two_factor_confirmed_at !== null;
    }

    /**
     * Relasi 1-N ke daftar sesi perangkat aktif milik pengguna.
     */
    public function deviceSessions(): HasMany
    {
        return $this->hasMany(UserDeviceSession::class, 'id_user', 'id_user');
    }

    /**
     * Cek apakah pengguna sedang aktif membuka web SIPKaret dalam rentang detik terakhir.
     */
    public function isOnline(int $windowSeconds = self::ONLINE_WINDOW_SECONDS): bool
    {
        return in_array((int) $this->id_user, self::onlineUserIds([(int) $this->id_user], $windowSeconds), true);
    }

    /**
     * Ambil daftar ID pengguna yang sedang aktif membuka web SIPKaret dalam satu kueri ringan.
     *
     * @param  array<int, int|string|null>  $userIds
     * @return list<int>
     */
    public static function onlineUserIds(array $userIds, int $windowSeconds = self::ONLINE_WINDOW_SECONDS): array
    {
        $cleanIds = array_values(array_unique(array_filter(
            array_map(static fn (mixed $id): int => (int) $id, $userIds),
            static fn (int $id): bool => $id > 0
        )));

        if ($cleanIds === [] || ! Schema::hasTable('user_device_sessions')) {
            return [];
        }

        return UserDeviceSession::query()
            ->whereIn('id_user', $cleanIds)
            ->whereNull('revoked_at')
            ->where('last_active_at', '>=', now()->subSeconds($windowSeconds))
            ->distinct()
            ->pluck('id_user')
            ->map(static fn (mixed $id): int => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Get the password for the user.
     */
    public function getAuthPassword(): string
    {
        return $this->password;
    }

    /**
     * Cek apakah pengguna memiliki hak akses Administrator (RBAC Jobsheet 5)
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Akun administrator utama yang tidak boleh diubah peran/dihapus oleh admin lain.
     *
     * @var list<string>
     */
    public const PROTECTED_ACCOUNT_EMAILS = ['bantuansipkaret@gmail.com'];

    public function isProtectedAccount(): bool
    {
        return in_array(strtolower((string) $this->email), self::PROTECTED_ACCOUNT_EMAILS, true);
    }

    /**
     * Cek apakah pengguna adalah Petani
     */
    public function isPetani(): bool
    {
        return $this->role === 'petani' || $this->role === 'user';
    }

    /**
     * Cek apakah pengguna adalah Pembeli / Pengepul getah karet.
     */
    public function isPengepul(): bool
    {
        return $this->role === 'pengepul';
    }

    /**
     * Nama tampilan utama (untuk Pengepul menampilkan nama usaha bila tersedia).
     */
    public function displayName(): string
    {
        if ($this->isPengepul() && ! empty($this->nama_usaha)) {
            return (string) $this->nama_usaha;
        }

        return (string) $this->nama_lengkap;
    }

    /**
     * URL foto profil akun jika pengguna sudah mengunggah foto dari galeri.
     */
    public function avatarUrl(): ?string
    {
        if (empty($this->avatar_path)) {
            return null;
        }

        return route('user.avatar', [
            'user' => $this->id_user,
            'v' => substr(md5((string) $this->avatar_path), 0, 10),
        ]);
    }

    /**
     * Label peran ramah pengguna untuk header dan lencana UI.
     */
    public function roleLabel(): string
    {
        return match ($this->role) {
            'admin' => 'Administrator',
            'pengepul' => 'Pembeli',
            default => 'Petani Karet',
        };
    }

    /**
     * Relasi 1-N ke Hasil Sadapan Harian
     */
    public function hasilSadapan(): HasMany
    {
        return $this->hasMany(HasilSadapan::class, 'id_user', 'id_user');
    }

    /**
     * Relasi 1-N ke Penjualan Getah
     */
    public function penjualan(): HasMany
    {
        return $this->hasMany(Penjualan::class, 'id_user', 'id_user');
    }

    /**
     * Relasi 1-N ke riwayat referensi harga getah yang diperbarui oleh pengepul/admin.
     */
    public function hargaGetah(): HasMany
    {
        return $this->hasMany(HargaGetah::class, 'id_user', 'id_user');
    }

    /**
     * Percakapan chat ketika pengguna berperan sebagai Petani.
     */
    public function petaniConversations(): HasMany
    {
        return $this->hasMany(ChatConversation::class, 'petani_id', 'id_user');
    }

    /**
     * Percakapan chat ketika pengguna berperan sebagai Pembeli / Pengepul.
     */
    public function pengepulConversations(): HasMany
    {
        return $this->hasMany(ChatConversation::class, 'pengepul_id', 'id_user');
    }

    /**
     * Pesan chat yang dikirim oleh pengguna ini.
     */
    public function sentChatMessages(): HasMany
    {
        return $this->hasMany(ChatMessage::class, 'sender_id', 'id_user');
    }
}
