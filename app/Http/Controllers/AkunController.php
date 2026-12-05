<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\HargaGetah;
use App\Models\User;
use App\Models\UserDeviceSession;
use App\Services\HargaDaerahService;
use App\Services\PasswordBlocklistService;
use App\Services\TotpService;
use App\Services\WebAuthnService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AkunController extends Controller
{
    /**
     * Tampilkan halaman Akun: Profil, Ubah Sandi, Verifikasi 2 Langkah, Perangkat Aktif, Privasi, dan Hapus Akun.
     */
    public function index(Request $request, HargaDaerahService $hargaDaerahService, TotpService $totpService): View
    {
        $user = Auth::user();
        $currentSessionId = $request->session()->getId();

        $deviceSessions = Schema::hasTable('user_device_sessions')
            ? UserDeviceSession::where('id_user', $user->id_user)
                ->whereNull('revoked_at')
                ->orderByDesc('last_active_at')
                ->get()
            : collect();

        $pendingSecret = $request->session()->get('pending_2fa_secret');
        $pendingSecretFormatted = is_string($pendingSecret) && $pendingSecret !== ''
            ? $totpService->formatSecret($pendingSecret)
            : null;
        $pendingOtpAuthUri = is_string($pendingSecret) && $pendingSecret !== ''
            ? $totpService->getOtpAuthUri($user->email, $pendingSecret)
            : null;

        return view('petani.akun', [
            'user' => $user,
            'daftarKabupaten' => $hargaDaerahService->daftarKabupatenPerProvinsi(),
            'deviceSessions' => $deviceSessions,
            'currentSessionId' => $currentSessionId,
            'pendingSecret' => $pendingSecret,
            'pendingSecretFormatted' => $pendingSecretFormatted,
            'pendingOtpAuthUri' => $pendingOtpAuthUri,
            'freshRecoveryCodes' => $request->session()->get('fresh_recovery_codes'),
        ]);
    }

    /**
     * Tampilkan halaman khusus Edit Profil bergaya TikTok (tersendiri dari ringkasan akun).
     */
    public function editProfile(HargaDaerahService $hargaDaerahService): View
    {
        return view('petani.edit-profil', [
            'user' => Auth::user(),
            'daftarKabupaten' => $hargaDaerahService->daftarKabupatenPerProvinsi(),
        ]);
    }

    /**
     * Perbarui data profil pengguna (Petani: Nama, Luas Lahan, Kabupaten; Pengepul: Nama, Lapak, Harga Beli, Kabupaten).
     */
    public function updateProfile(Request $request, HargaDaerahService $hargaDaerahService): RedirectResponse
    {
        $user = Auth::user();
        $kabupatenValid = array_keys($hargaDaerahService->daftarKabupaten());

        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'luas_lahan' => 'nullable|numeric|min:0|max:999.99',
            'kabupaten' => ['nullable', 'string', 'max:100', 'in:'.implode(',', $kabupatenValid)],
            'nama_usaha' => 'nullable|string|max:120',
            'harga_beli_per_kg' => 'nullable|numeric|min:1000|max:100000',
            'alamat_lapak' => 'nullable|string|max:200',
            'catatan_pembelian' => 'nullable|string|max:255',
            'status_beli_aktif' => 'nullable|boolean',
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'luas_lahan.numeric' => 'Luas lahan harus berupa angka (hektar).',
            'kabupaten.in' => 'Pilihan kabupaten tidak valid.',
            'harga_beli_per_kg.numeric' => 'Harga beli harus berupa angka (Rp/Kg).',
            'harga_beli_per_kg.min' => 'Harga beli minimal Rp 1.000/Kg.',
        ]);

        $payload = [
            'nama_lengkap' => $data['nama_lengkap'],
        ];

        if ($user->isAdmin()) {
            $user->update($payload);

            $targetRoute = $request->boolean('stay_on_edit') ? 'akun.edit-profil' : 'akun';

            return redirect()->route($targetRoute)->with('success', 'Profil administrator berhasil diperbarui.');
        }

        $payload['kabupaten'] = ($data['kabupaten'] ?? null) ?: null;

        if ($user->isPengepul()) {
            $payload['nama_usaha'] = ($data['nama_usaha'] ?? null) ?: null;
            $payload['harga_beli_per_kg'] = $data['harga_beli_per_kg'] ?? $user->harga_beli_per_kg;
            $payload['alamat_lapak'] = ($data['alamat_lapak'] ?? null) ?: null;
            $payload['catatan_pembelian'] = ($data['catatan_pembelian'] ?? null) ?: null;
            $payload['status_beli_aktif'] = $request->boolean('status_beli_aktif', true);
        } else {
            $payload['luas_lahan'] = $data['luas_lahan'] ?? null;
        }

        $user->update($payload);

        if ($user->isPengepul() && ! empty($user->harga_beli_per_kg) && Schema::hasTable('harga_getah')) {
            HargaGetah::updateOrCreate(
                [
                    'tanggal' => now('Asia/Jakarta')->toDateString(),
                    'wilayah' => $user->kabupaten ?: 'Riau',
                    'sumber_harga' => $user->displayName(),
                ],
                [
                    'id_user' => $user->id_user,
                    'harga_per_kg' => $user->harga_beli_per_kg,
                ]
            );
        }

        $targetRoute = $request->boolean('stay_on_edit') ? 'akun.edit-profil' : 'akun';

        return redirect()->route($targetRoute)->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Unggah atau ganti foto profil akun dari galeri perangkat pengguna (gaya WhatsApp).
     * Validasi memakai getimagesize() agar tetap bekerja aman walau ekstensi PHP fileinfo nonaktif di shared hosting.
     */
    public function updateAvatar(Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        $request->validate([
            'avatar' => ['required', 'file', 'max:2048'],
        ], [
            'avatar.required' => 'Pilih foto dari galeri terlebih dahulu.',
            'avatar.file' => 'File foto tidak valid.',
            'avatar.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $uploadedFile = $request->file('avatar');
        $realPath = $uploadedFile?->getRealPath();
        $imageInfo = is_string($realPath) && $realPath !== '' ? @getimagesize($realPath) : false;

        $extension = match ($imageInfo[2] ?? null) {
            IMAGETYPE_JPEG => 'jpg',
            IMAGETYPE_PNG => 'png',
            IMAGETYPE_WEBP => 'webp',
            default => null,
        };

        if ($extension === null) {
            throw ValidationException::withMessages([
                'avatar' => ['Format foto harus gambar JPG, PNG, atau WEBP yang valid.'],
            ]);
        }

        if (! Schema::hasColumn('users', 'avatar_path')) {
            $msg = 'Kolom foto profil belum tersedia di database. Jalankan php artisan migrate --force di server.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 503)
                : back()->withErrors(['avatar' => $msg]);
        }

        $disk = Storage::disk('local');
        $oldPath = $user->avatar_path;
        $filename = Str::uuid()->toString().'.'.$extension;
        $newPath = $disk->putFileAs('avatars', $uploadedFile, $filename);

        if (! is_string($newPath) || $newPath === '') {
            Log::error('Gagal menulis file avatar ke disk local untuk user '.$user->id_user);
            $msg = 'Gagal menyimpan file foto di server. Periksa izin folder storage/app/private.';

            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => $msg], 500)
                : back()->withErrors(['avatar' => $msg]);
        }

        $user->avatar_path = $newPath;
        $user->save();

        if (! empty($oldPath) && $oldPath !== $newPath && $disk->exists((string) $oldPath)) {
            $disk->delete((string) $oldPath);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'avatar_url' => $user->avatarUrl(),
                'message' => 'Foto profil berhasil diperbarui.',
            ]);
        }

        return redirect()->route('akun')->with('success', 'Foto profil berhasil diperbarui.');
    }

    /**
     * Hapus foto profil akun dan kembalikan ke ikon bawaan.
     */
    public function destroyAvatar(Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();
        $disk = Storage::disk('local');

        if (! empty($user->avatar_path) && $disk->exists((string) $user->avatar_path)) {
            $disk->delete((string) $user->avatar_path);
        }

        $user->avatar_path = null;
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'avatar_url' => null,
                'message' => 'Foto profil telah dihapus.',
            ]);
        }

        return redirect()->route('akun')->with('success', 'Foto profil telah dihapus.');
    }

    /**
     * Sajikan foto profil pengguna secara aman dari penyimpanan lokal tanpa bergantung pada ekstensi fileinfo.
     */
    public function showAvatar(User $user): StreamedResponse
    {
        $disk = Storage::disk('local');
        $path = (string) ($user->avatar_path ?? '');

        if ($path === '' || ! $disk->exists($path)) {
            abort(404);
        }

        $mimeType = match (strtolower(pathinfo($path, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'webp' => 'image/webp',
            default => 'image/jpeg',
        };

        return response()->stream(function () use ($disk, $path): void {
            $stream = $disk->readStream($path);
            if (is_resource($stream)) {
                fpassthru($stream);
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mimeType,
            'Cache-Control' => 'private, max-age=604800',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    /**
     * Ganti kata sandi petani sesuai pedoman berbasis panjang & blocklist (NIST SP 800-63B-4).
     */
    public function updatePassword(Request $request, PasswordBlocklistService $blocklistService): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|max:128|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter (boleh menggunakan spasi).',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check((string) $request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
        }

        if ($blocklistService->isCompromised((string) $request->password, $user->email)) {
            return back()->withErrors([
                'password' => 'Kata sandi ini terlalu umum atau mudah ditebak. Gunakan frasa kata sandi yang lebih unik.',
            ]);
        }

        $user->update([
            'password' => Hash::make((string) $request->password),
        ]);

        $request->session()->regenerate();

        return redirect()->route('akun')->with('success', 'Kata sandi berhasil diperbarui.');
    }

    /**
     * Perbarui kontrol privasi dan persetujuan data granular milik petani.
     */
    public function updatePrivacy(Request $request): RedirectResponse|JsonResponse
    {
        $user = Auth::user();

        if ($request->boolean('cabut_opsional')) {
            $user->privacy_profil_privat = true;
            $user->privacy_analitik_anonim = false;
            $user->privacy_notifikasi_harga = false;
            $user->privacy_consent_at = now();
            $user->save();

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => true,
                    'message' => 'Seluruh persetujuan opsional telah dinonaktifkan.',
                ]);
            }

            return redirect()->route('akun')->with('success', 'Seluruh persetujuan opsional telah dinonaktifkan.');
        }

        $user->privacy_profil_privat = $request->boolean('privacy_profil_privat', true);
        $user->privacy_analitik_anonim = $request->boolean('privacy_analitik_anonim', false);
        $user->privacy_notifikasi_harga = $request->boolean('privacy_notifikasi_harga', false);
        $user->privacy_consent_at = now();
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Pengaturan privasi berhasil disimpan.',
            ]);
        }

        return redirect()->route('akun')->with('success', 'Pengaturan privasi berhasil disimpan.');
    }

    /**
     * Mulai persiapan aktivasi Verifikasi 2 Langkah (menghasilkan secret sementara di sesi).
     */
    public function startTwoFactorSetup(Request $request, TotpService $totpService): RedirectResponse
    {
        $secret = $totpService->generateSecret(16);
        $request->session()->put('pending_2fa_secret', $secret);

        return redirect(route('akun').'#keamanan-2fa')
            ->with('info', 'Pindai kode QR atau masukkan kunci manual ke aplikasi autentikator, lalu masukkan 6 digit kodenya di bawah.');
    }

    /**
     * Konfirmasi aktivasi Verifikasi 2 Langkah setelah kode 6 digit pertama berhasil diverifikasi.
     */
    public function confirmTwoFactorSetup(Request $request, TotpService $totpService): RedirectResponse
    {
        $user = Auth::user();
        $pendingSecret = $request->session()->get('pending_2fa_secret');

        if (! is_string($pendingSecret) || $pendingSecret === '') {
            return redirect(route('akun').'#keamanan-2fa')
                ->withErrors(['two_factor_code' => 'Sesi pengaturan tidak ditemukan. Klik Mulai Aktivasi kembali.']);
        }

        $request->validate([
            'two_factor_code' => ['required', 'string', 'max:12'],
        ], [
            'two_factor_code.required' => 'Masukkan 6 digit kode dari aplikasi autentikator Anda.',
        ]);

        if (! $totpService->verifyCode($pendingSecret, (string) $request->input('two_factor_code'))) {
            return redirect(route('akun').'#keamanan-2fa')
                ->withErrors(['two_factor_code' => 'Kode 6 digit tidak sesuai atau sudah kedaluwarsa. Silakan coba kode terbaru.']);
        }

        $recoveryCodes = $totpService->generateRecoveryCodes(8);

        $user->two_factor_secret = Crypt::encryptString($pendingSecret);
        $user->two_factor_recovery_codes = Crypt::encryptString(json_encode($recoveryCodes));
        $user->two_factor_confirmed_at = now();
        $user->save();

        $request->session()->forget('pending_2fa_secret');

        return redirect(route('akun').'#keamanan-2fa')
            ->with('success', 'Verifikasi 2 Langkah berhasil diaktifkan! Simpan 8 kode cadangan Anda di tempat aman.')
            ->with('fresh_recovery_codes', $recoveryCodes);
    }

    /**
     * Batalkan proses persiapan Verifikasi 2 Langkah sebelum diaktifkan.
     */
    public function cancelTwoFactorSetup(Request $request): RedirectResponse
    {
        $request->session()->forget('pending_2fa_secret');

        return redirect(route('akun').'#keamanan-2fa')
            ->with('info', 'Pengaturan Verifikasi 2 Langkah dibatalkan.');
    }

    /**
     * Nonaktifkan Verifikasi 2 Langkah dengan re-authentication kata sandi.
     */
    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $request->validate([
            'password_disable_2fa' => ['required', 'string'],
        ], [
            'password_disable_2fa.required' => 'Masukkan kata sandi Anda untuk menonaktifkan Verifikasi 2 Langkah.',
        ]);

        if (! Hash::check((string) $request->input('password_disable_2fa'), $user->password)) {
            return redirect(route('akun').'#keamanan-2fa')
                ->withErrors(['password_disable_2fa' => 'Kata sandi yang Anda masukkan tidak cocok.']);
        }

        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();

        return redirect(route('akun').'#keamanan-2fa')
            ->with('success', 'Verifikasi 2 Langkah telah dinonaktifkan.');
    }

    /**
     * Akhiri sesi satu perangkat tertentu (bukan perangkat saat ini).
     */
    public function revokeDeviceSession(Request $request, int $id): RedirectResponse
    {
        $user = Auth::user();
        $currentSessionId = $request->session()->getId();

        $session = UserDeviceSession::where('id', $id)
            ->where('id_user', $user->id_user)
            ->whereNull('revoked_at')
            ->firstOrFail();

        if ($session->session_id === $currentSessionId) {
            return redirect(route('akun').'#perangkat-sesi')
                ->with('info', 'Gunakan tombol Keluar untuk mengakhiri sesi pada perangkat ini.');
        }

        $session->revoked_at = now();
        $session->save();

        return redirect(route('akun').'#perangkat-sesi')
            ->with('success', 'Sesi pada '.$session->device_name.' telah diakhiri.');
    }

    /**
     * Keluar dari seluruh perangkat lain kecuali perangkat yang sedang digunakan saat ini.
     */
    public function revokeOtherDeviceSessions(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $currentSessionId = $request->session()->getId();

        $affected = UserDeviceSession::where('id_user', $user->id_user)
            ->where('session_id', '!=', $currentSessionId)
            ->whereNull('revoked_at')
            ->update(['revoked_at' => now()]);

        $message = $affected > 0
            ? "Berhasil mengakhiri {$affected} sesi perangkat lain."
            : 'Tidak ada perangkat lain yang sedang aktif.';

        return redirect(route('akun').'#perangkat-sesi')
            ->with('success', $message);
    }

    /**
     * Perpanjang sesi aktif saat pengguna menekan "Tetap Masuk" pada modal peringatan sesi.
     */
    public function extendSession(Request $request): JsonResponse
    {
        $request->session()->put('last_session_extended_at', now()->timestamp);

        return response()->json([
            'ok' => true,
            'csrf_token' => csrf_token(),
            'expires_in_minutes' => (int) config('session.lifetime', 120),
        ]);
    }

    /**
     * Kirim kode OTP 6 digit ke email terdaftar untuk verifikasi hapus akun (termasuk akun Google/Facebook ber-email).
     */
    public function sendDeleteOtp(Request $request): JsonResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return response()->json(['ok' => false, 'message' => 'Akun administrator tidak dapat dihapus melalui menu ini.'], 403);
        }

        if (str_ends_with(strtolower($user->email), '@facebook.com')) {
            return response()->json(['ok' => false, 'message' => 'Akun Facebook tanpa email aktif tidak dapat menerima kode OTP email. Gunakan metode kunci perangkat atau konfirmasi nama.'], 422);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $request->session()->put('delete_account_otp', [
            'hash' => Hash::make($otp),
            'expires_at' => now()->addMinutes(10)->timestamp,
            'attempts' => 0,
        ]);

        try {
            $useLogFallback = config('mail.default') === 'smtp'
                && (empty(config('mail.mailers.smtp.username')) || empty(config('mail.mailers.smtp.password')));
            $mailer = $useLogFallback ? Mail::mailer('log') : Mail::mailer();

            $mailer->raw(
                "Halo {$user->nama_lengkap},\n\nKode verifikasi penghapusan akun SIPKaret Anda adalah: {$otp}\n\nKode ini berlaku selama 10 menit. JANGAN berikan kode ini kepada siapa pun. Jika Anda tidak meminta penghapusan akun, abaikan pesan ini.",
                function ($message) use ($user): void {
                    $message->to($user->email)->subject('Kode Verifikasi Hapus Akun SIPKaret');
                }
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim OTP hapus akun: '.$e->getMessage());

            return response()->json([
                'ok' => false,
                'message' => 'Gagal mengirim email verifikasi saat ini. Silakan coba lagi atau gunakan metode kata sandi / kunci perangkat.',
            ], 500);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Kode verifikasi 6 digit telah dikirim ke '.$user->email.' (berlaku 10 menit).',
        ]);
    }

    /**
     * Buat challenge kriptografis WebAuthn untuk verifikasi & pendaftaran kunci layar perangkat (Sidik Jari / Pola / PIN / Face ID).
     */
    public function biometricChallenge(Request $request, WebAuthnService $webAuthnService): JsonResponse
    {
        $user = Auth::user();
        $challenge = $webAuthnService->createChallenge();

        $request->session()->put('webauthn_delete_challenge', [
            'challenge' => $challenge,
            'expires_at' => now()->addMinutes(5)->timestamp,
        ]);

        return response()->json([
            'ok' => true,
            'challenge' => $challenge,
            'rpId' => $request->getHost(),
            'rpName' => 'SIPKaret',
            'userId' => $webAuthnService->base64UrlEncode('sipkaret-user-'.$user->id_user),
            'userName' => $user->email,
            'userDisplayName' => $user->nama_lengkap,
            'credentialId' => $user->biometric_credential_id,
        ]);
    }

    /**
     * Simpan credential kunci layar perangkat (WebAuthn Platform Authenticator) milik pengguna.
     */
    public function registerBiometric(Request $request, WebAuthnService $webAuthnService): JsonResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'credential_id' => ['required', 'string', 'max:512'],
            'client_data_json' => ['required', 'string'],
        ]);

        $sessionChallenge = $request->session()->get('webauthn_delete_challenge');
        if (! $webAuthnService->verifyClientDataJson($request, $sessionChallenge, $data['client_data_json'], 'webauthn.create')) {
            return response()->json(['ok' => false, 'message' => 'Verifikasi pendaftaran kunci perangkat tidak valid atau kedaluwarsa.'], 422);
        }

        $user->biometric_credential_id = $data['credential_id'];
        $user->save();

        return response()->json(['ok' => true, 'message' => 'Kunci perangkat berhasil didaftarkan untuk login cepat & keamanan akun.']);
    }

    /**
     * Hapus akun dan seluruh data pengguna secara mandiri dan permanen (Password / OTP Email / Kunci Perangkat).
     */
    public function destroyAccount(Request $request, WebAuthnService $webAuthnService): RedirectResponse
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return back()->withErrors([
                'konfirmasi_hapus' => 'Akun administrator tidak dapat dihapus melalui menu ini.',
            ]);
        }

        $metode = (string) $request->input('metode_verifikasi', 'password');

        if (! in_array($metode, ['password', 'otp', 'perangkat', 'facebook_tanpa_email'], true)) {
            return back()->withErrors(['konfirmasi_hapus' => 'Metode verifikasi tidak valid.']);
        }

        if ($metode === 'password') {
            $request->validate([
                'password_hapus' => ['required', 'string'],
            ], [
                'password_hapus.required' => 'Masukkan kata sandi akun Anda untuk mengonfirmasi penghapusan.',
            ]);

            if (! Hash::check((string) $request->input('password_hapus'), $user->password)) {
                return back()->withErrors([
                    'konfirmasi_hapus' => 'Kata sandi yang Anda masukkan salah.',
                ]);
            }
        } elseif ($metode === 'otp') {
            $request->validate([
                'kode_otp' => ['required', 'digits:6'],
            ], [
                'kode_otp.required' => 'Masukkan kode verifikasi 6 digit yang dikirim ke email Anda.',
                'kode_otp.digits' => 'Kode verifikasi harus berupa 6 digit angka.',
            ]);

            $otpData = $request->session()->get('delete_account_otp');

            if (! is_array($otpData) || now()->timestamp > ($otpData['expires_at'] ?? 0)) {
                return back()->withErrors([
                    'konfirmasi_hapus' => 'Kode verifikasi tidak ditemukan atau sudah kedaluwarsa. Silakan kirim ulang kode.',
                ]);
            }

            if (($otpData['attempts'] ?? 0) >= 5) {
                $request->session()->forget('delete_account_otp');

                return back()->withErrors([
                    'konfirmasi_hapus' => 'Terlalu banyak percobaan salah. Silakan kirim ulang kode verifikasi baru.',
                ]);
            }

            if (! Hash::check((string) $request->input('kode_otp'), (string) ($otpData['hash'] ?? ''))) {
                $otpData['attempts'] = ($otpData['attempts'] ?? 0) + 1;
                $request->session()->put('delete_account_otp', $otpData);

                return back()->withErrors([
                    'konfirmasi_hapus' => 'Kode verifikasi 6 digit tidak cocok.',
                ]);
            }

            $request->session()->forget('delete_account_otp');
        } elseif ($metode === 'perangkat') {
            $request->validate([
                'credential_id' => ['required', 'string', 'max:512'],
                'client_data_json' => ['required', 'string'],
                'authenticator_data' => ['required', 'string'],
            ], [
                'credential_id.required' => 'Verifikasi kunci layar perangkat belum diselesaikan.',
            ]);

            if (empty($user->biometric_credential_id) || ! hash_equals($user->biometric_credential_id, (string) $request->input('credential_id'))) {
                return back()->withErrors([
                    'konfirmasi_hapus' => 'Kunci perangkat tidak cocok dengan akun ini.',
                ]);
            }

            $sessionChallenge = $request->session()->get('webauthn_delete_challenge');
            if (! $webAuthnService->verifyClientDataJson($request, $sessionChallenge, (string) $request->input('client_data_json'), 'webauthn.get')) {
                return back()->withErrors([
                    'konfirmasi_hapus' => 'Sesi verifikasi kunci perangkat tidak valid atau kedaluwarsa. Silakan coba lagi.',
                ]);
            }

            $request->session()->forget('webauthn_delete_challenge');

            if (! $webAuthnService->verifyUserVerifiedAuthData((string) $request->input('authenticator_data'))) {
                return back()->withErrors([
                    'konfirmasi_hapus' => 'Verifikasi kunci layar perangkat (Sidik Jari / Pola / PIN) wajib berhasil.',
                ]);
            }
        } elseif ($metode === 'facebook_tanpa_email') {
            if (! str_ends_with(strtolower($user->email), '@facebook.com')) {
                return back()->withErrors([
                    'konfirmasi_hapus' => 'Gunakan verifikasi kata sandi, kode email, atau kunci perangkat.',
                ]);
            }

            $request->validate([
                'konfirmasi_hapus' => ['required', 'string', 'in:HAPUS,hapus'],
            ], [
                'konfirmasi_hapus.required' => 'Ketik kata HAPUS untuk mengonfirmasi penghapusan akun.',
                'konfirmasi_hapus.in' => 'Konfirmasi tidak sesuai. Ketik HAPUS dengan benar.',
            ]);
        }

        $userEmail = $user->email;

        DB::transaction(function () use ($user, $userEmail): void {
            if (Schema::hasTable('chat_messages') && Schema::hasTable('chat_conversations')) {
                $attachmentPaths = ChatMessage::query()
                    ->whereNotNull('attachment_path')
                    ->whereHas('conversation', function ($query) use ($user): void {
                        $query->where('petani_id', $user->id_user)
                            ->orWhere('pengepul_id', $user->id_user);
                    })
                    ->pluck('attachment_path');

                $disk = Storage::disk('local');
                foreach ($attachmentPaths as $path) {
                    if ($path && $disk->exists((string) $path)) {
                        $disk->delete((string) $path);
                    }
                }
            }

            if (! empty($user->avatar_path) && Storage::disk('local')->exists((string) $user->avatar_path)) {
                Storage::disk('local')->delete((string) $user->avatar_path);
            }

            $user->hasilSadapan()->delete();
            $user->penjualan()->withTrashed()->forceDelete();
            if (Schema::hasTable('user_device_sessions')) {
                $user->deviceSessions()->delete();
            }
            DB::table('password_reset_tokens')->where('email', $userEmail)->delete();
            $user->delete();
        });

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Akun dan seluruh data Anda telah dihapus permanen dari SIPKaret.');
    }
}
