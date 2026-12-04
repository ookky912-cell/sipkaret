<?php

namespace App\Http\Controllers;

use App\Models\HargaGetah;
use App\Models\User;
use App\Models\UserDeviceSession;
use App\Services\HargaDaerahService;
use App\Services\PasswordBlocklistService;
use App\Services\TotpService;
use App\Services\WebAuthnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Tampilkan form login
     */
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->homeRouteFor(Auth::user()));
        }

        return view('auth.login');
    }

    /**
     * Proses autentikasi login pengguna (Kata Sandi, Kode Email OTP, atau Kunci Layar Perangkat WebAuthn) dengan dukungan 2FA & API stateless.
     */
    public function login(Request $request, WebAuthnService $webAuthnService): RedirectResponse|JsonResponse
    {
        if ($request->is('api/*') || ! $request->hasSession()) {
            $credentials = $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ]);

            $user = User::where('email', strtolower(trim($credentials['email'])))->first();

            if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Email atau kata sandi salah.',
                ], 401);
            }

            if ($user->hasTwoFactorEnabled()) {
                return response()->json([
                    'ok' => false,
                    'two_factor_required' => true,
                    'message' => 'Akun memerlukan Verifikasi 2 Langkah melalui antarmuka web.',
                ], 403);
            }

            return response()->json([
                'ok' => true,
                'message' => 'Berhasil masuk.',
                'user' => [
                    'id_user' => $user->id_user,
                    'nama_lengkap' => $user->nama_lengkap,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ]);
        }

        $metode = (string) $request->input('metode_login', 'password');
        if (! in_array($metode, ['password', 'otp', 'perangkat'], true)) {
            return back()->withErrors(['login' => 'Metode masuk tidak valid.']);
        }

        $user = null;

        if ($metode === 'password') {
            $credentials = $request->validate([
                'email' => 'required|string|email',
                'password' => 'required|string',
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'password.required' => 'Kata sandi wajib diisi.',
            ]);

            $email = strtolower(trim($credentials['email']));
            $user = User::where('email', $email)->first();

            if ($user === null || ! Hash::check($credentials['password'], $user->password)) {
                return back()->withInput($request->only('email', 'metode_login'))->withErrors([
                    'login' => 'Email atau kata sandi salah. Coba lagi.',
                ]);
            }
        } elseif ($metode === 'otp') {
            $data = $request->validate([
                'email' => 'required|string|email',
                'kode_otp' => ['required', 'digits:6'],
            ], [
                'email.required' => 'Email wajib diisi.',
                'email.email' => 'Format email tidak valid.',
                'kode_otp.required' => 'Masukkan kode masuk 6 digit yang dikirim ke email Anda.',
                'kode_otp.digits' => 'Kode masuk harus berupa 6 digit angka.',
            ]);

            $email = strtolower(trim($data['email']));
            $otpData = $request->session()->get('login_email_otp');

            if (! is_array($otpData)
                || ($otpData['email'] ?? '') !== $email
                || now()->timestamp > ($otpData['expires_at'] ?? 0)
            ) {
                return back()->withInput($request->only('email', 'metode_login'))->withErrors([
                    'login' => 'Kode masuk tidak ditemukan atau sudah kedaluwarsa. Silakan kirim ulang kode ke email.',
                ]);
            }

            if (($otpData['attempts'] ?? 0) >= 5) {
                $request->session()->forget('login_email_otp');

                return back()->withInput($request->only('email', 'metode_login'))->withErrors([
                    'login' => 'Terlalu banyak percobaan salah. Silakan kirim ulang kode masuk baru.',
                ]);
            }

            if (! Hash::check((string) $data['kode_otp'], (string) ($otpData['hash'] ?? ''))) {
                $otpData['attempts'] = ($otpData['attempts'] ?? 0) + 1;
                $request->session()->put('login_email_otp', $otpData);

                return back()->withInput($request->only('email', 'metode_login'))->withErrors([
                    'login' => 'Kode masuk 6 digit tidak cocok. Periksa kembali email Anda.',
                ]);
            }

            $request->session()->forget('login_email_otp');
            $user = User::where('email', $email)->first();

            if ($user === null) {
                return back()->withInput($request->only('email', 'metode_login'))->withErrors([
                    'login' => 'Akun tidak ditemukan.',
                ]);
            }
        } else {
            $data = $request->validate([
                'email' => 'required|string|email',
                'credential_id' => ['required', 'string', 'max:512'],
                'client_data_json' => ['required', 'string'],
                'authenticator_data' => ['required', 'string'],
            ], [
                'email.required' => 'Masukkan email akun Anda terlebih dahulu.',
                'credential_id.required' => 'Verifikasi kunci layar perangkat belum diselesaikan.',
            ]);

            $email = strtolower(trim($data['email']));
            $user = User::where('email', $email)->first();
            $sessionChallenge = $request->session()->get('webauthn_login_challenge');

            $validChallenge = is_array($sessionChallenge)
                && $user !== null
                && (int) ($sessionChallenge['user_id'] ?? 0) === (int) $user->id_user
                && ! empty($user->biometric_credential_id)
                && hash_equals((string) $user->biometric_credential_id, (string) $data['credential_id'])
                && $webAuthnService->verifyClientDataJson($request, $sessionChallenge, (string) $data['client_data_json'], 'webauthn.get')
                && $webAuthnService->verifyUserVerifiedAuthData((string) $data['authenticator_data']);

            $request->session()->forget('webauthn_login_challenge');

            if (! $validChallenge || $user === null) {
                return back()->withInput($request->only('email', 'metode_login'))->withErrors([
                    'login' => 'Verifikasi kunci layar perangkat (Sidik Jari / Face ID / PIN) gagal atau kedaluwarsa. Coba lagi.',
                ]);
            }
        }

        if ($user->hasTwoFactorEnabled() && ! $this->hasValidTrustedDeviceCookie($request, $user)) {
            $request->session()->put('pending_2fa_user_id', $user->id_user);
            $request->session()->put('pending_2fa_remember', $request->boolean('remember'));
            $request->session()->put('pending_2fa_expires_at', now()->addMinutes(10)->timestamp);

            return redirect()->route('two-factor.challenge');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectAfterLogin($request, $user);
    }

    /**
     * Kirim kode masuk 6 digit (OTP) ke email terdaftar tanpa membocorkan status keberadaan email (anti-enumeration).
     */
    public function sendLoginOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Masukkan alamat email akun Anda terlebih dahulu.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if ($user !== null && ! str_ends_with(strtolower($user->email), '@facebook.com')) {
            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            $request->session()->put('login_email_otp', [
                'email' => $email,
                'hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(10)->timestamp,
                'attempts' => 0,
            ]);

            try {
                $useLogFallback = config('mail.default') === 'smtp'
                    && (empty(config('mail.mailers.smtp.username')) || empty(config('mail.mailers.smtp.password')));
                $mailer = $useLogFallback ? Mail::mailer('log') : Mail::mailer();

                $mailer->raw(
                    "Halo {$user->nama_lengkap},\n\nKode masuk akun SIPKaret Anda adalah: {$otp}\n\nKode ini berlaku selama 10 menit. JANGAN berikan kode ini kepada siapa pun. Jika Anda tidak mencoba masuk, abaikan pesan ini.",
                    function ($message) use ($user): void {
                        $message->to($user->email)->subject('Kode Masuk Akun SIPKaret');
                    }
                );
            } catch (\Throwable $e) {
                Log::warning('Gagal mengirim OTP login: '.$e->getMessage());

                return response()->json([
                    'ok' => false,
                    'message' => 'Gagal mengirim email saat ini. Silakan gunakan Kata Sandi atau Kunci HP/PC.',
                ], 500);
            }
        }

        return response()->json([
            'ok' => true,
            'message' => 'Jika email terdaftar di SIPKaret, kode masuk 6 digit telah dikirim. Periksa kotak masuk atau folder Spam Anda.',
        ]);
    }

    /**
     * Buat challenge kriptografis WebAuthn untuk login dengan kunci layar HP/PC (Sidik Jari / Face ID / PIN / Windows Hello).
     */
    public function biometricLoginChallenge(Request $request, WebAuthnService $webAuthnService): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email'],
        ], [
            'email.required' => 'Masukkan email akun Anda terlebih dahulu.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if ($user === null || empty($user->biometric_credential_id)) {
            return response()->json([
                'ok' => false,
                'message' => 'Kunci HP/PC belum terdaftar untuk email ini. Masuk dengan Kata Sandi atau Kode Email terlebih dahulu, lalu daftarkan Kunci Perangkat di menu Akun.',
            ], 422);
        }

        $challenge = $webAuthnService->createChallenge();
        $request->session()->put('webauthn_login_challenge', [
            'challenge' => $challenge,
            'user_id' => $user->id_user,
            'expires_at' => now()->addMinutes(5)->timestamp,
        ]);

        return response()->json([
            'ok' => true,
            'challenge' => $challenge,
            'rpId' => $request->getHost(),
            'credentialId' => $user->biometric_credential_id,
        ]);
    }

    /**
     * Tampilkan layar Verifikasi 2 Langkah (kode 6 digit atau kode cadangan).
     */
    public function showTwoFactorChallenge(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->homeRouteFor(Auth::user()));
        }

        $pendingUserId = $request->session()->get('pending_2fa_user_id');
        $expiresAt = (int) $request->session()->get('pending_2fa_expires_at', 0);

        if (! $pendingUserId || now()->timestamp > $expiresAt) {
            $request->session()->forget(['pending_2fa_user_id', 'pending_2fa_remember', 'pending_2fa_expires_at']);

            return redirect()->route('login')
                ->with('info', 'Sesi verifikasi telah berakhir. Silakan masuk kembali.');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verifikasi kode 6 digit autentikator atau kode cadangan sekali pakai.
     */
    public function verifyTwoFactorChallenge(Request $request, TotpService $totpService): RedirectResponse
    {
        $pendingUserId = $request->session()->get('pending_2fa_user_id');
        $expiresAt = (int) $request->session()->get('pending_2fa_expires_at', 0);

        if (! $pendingUserId || now()->timestamp > $expiresAt) {
            $request->session()->forget(['pending_2fa_user_id', 'pending_2fa_remember', 'pending_2fa_expires_at']);

            return redirect()->route('login')
                ->withErrors(['login' => 'Sesi verifikasi telah berakhir. Silakan masuk kembali.']);
        }

        $user = User::find($pendingUserId);
        if ($user === null || ! $user->hasTwoFactorEnabled()) {
            $request->session()->forget(['pending_2fa_user_id', 'pending_2fa_remember', 'pending_2fa_expires_at']);

            return redirect()->route('login');
        }

        $method = (string) $request->input('method', 'totp');
        $verified = false;

        if ($method === 'recovery') {
            $request->validate([
                'recovery_code' => ['required', 'string', 'max:32'],
            ], [
                'recovery_code.required' => 'Masukkan salah satu kode cadangan Anda.',
            ]);

            $inputCode = strtoupper(trim((string) $request->input('recovery_code')));
            $codes = $this->decryptRecoveryCodes($user);

            foreach ($codes as $index => $storedCode) {
                if (hash_equals(strtoupper($storedCode), $inputCode)) {
                    unset($codes[$index]);
                    $user->two_factor_recovery_codes = Crypt::encryptString(json_encode(array_values($codes)));
                    $user->save();
                    $verified = true;
                    break;
                }
            }

            if (! $verified) {
                return back()->withInput(['method' => 'recovery'])->withErrors([
                    'recovery_code' => 'Kode cadangan tidak valid atau sudah pernah digunakan.',
                ]);
            }
        } else {
            $request->validate([
                'code' => ['required', 'string', 'max:12'],
            ], [
                'code.required' => 'Masukkan 6 digit kode dari aplikasi autentikator Anda.',
            ]);

            try {
                $secret = Crypt::decryptString((string) $user->two_factor_secret);
            } catch (\Throwable) {
                return redirect()->route('login')
                    ->withErrors(['login' => 'Konfigurasi verifikasi tidak valid. Hubungi layanan bantuan SIPKaret.']);
            }

            $verified = $totpService->verifyCode($secret, (string) $request->input('code'));
            if (! $verified) {
                return back()->withErrors([
                    'code' => 'Kode 6 digit tidak sesuai atau sudah kedaluwarsa. Periksa aplikasi autentikator Anda.',
                ]);
            }
        }

        $remember = (bool) $request->session()->get('pending_2fa_remember', false);
        $request->session()->forget(['pending_2fa_user_id', 'pending_2fa_remember', 'pending_2fa_expires_at']);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        if ($request->boolean('trust_device')) {
            $token = $this->trustedDeviceTokenFor($user);
            Cookie::queue(cookie(
                name: 'sipkaret_trusted_device',
                value: $token,
                minutes: 60 * 24 * 30,
                secure: $request->isSecure(),
                httpOnly: true,
                sameSite: 'lax',
            ));
        }

        return $this->redirectAfterLogin($request, $user);
    }

    /**
     * Tampilkan form pendaftaran petani atau pembeli/pengepul
     */
    public function showRegister(HargaDaerahService $hargaDaerahService): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect($this->homeRouteFor(Auth::user()));
        }

        return view('auth.register', [
            'daftarKabupaten' => $hargaDaerahService->daftarKabupatenPerProvinsi(),
        ]);
    }

    /**
     * Proses registrasi akun baru (Petani atau Pembeli/Pengepul; panjang min. 8 karakter + cek blocklist NIST SP 800-63B-4).
     */
    public function register(
        Request $request,
        HargaDaerahService $hargaDaerahService,
        PasswordBlocklistService $blocklistService
    ): RedirectResponse|JsonResponse {
        $kabupatenValid = array_keys($hargaDaerahService->daftarKabupaten());

        $data = $request->validate([
            'jenis_akun' => 'nullable|string|in:petani,pengepul',
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|string|email|max:100|unique:users,email',
            'luas_lahan' => 'nullable|numeric|min:0|max:999.99',
            'kabupaten' => ['nullable', 'string', 'max:100', 'in:'.implode(',', $kabupatenValid)],
            'nama_usaha' => 'nullable|string|max:120',
            'harga_beli_per_kg' => 'nullable|numeric|min:1000|max:100000',
            'alamat_lapak' => 'nullable|string|max:200',
            'password' => 'required|string|min:8|max:128|confirmed',
        ], [
            'jenis_akun.in' => 'Pilihan jenis akun tidak valid.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar, silakan gunakan email lain.',
            'luas_lahan.numeric' => 'Luas lahan harus berupa angka (hektar).',
            'kabupaten.in' => 'Pilihan kabupaten tidak valid.',
            'harga_beli_per_kg.numeric' => 'Harga beli harus berupa angka (Rp/Kg).',
            'harga_beli_per_kg.min' => 'Harga beli minimal Rp 1.000/Kg.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter (boleh menggunakan spasi).',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        if ($blocklistService->isCompromised($data['password'], $data['email'])) {
            return back()->withInput($request->except(['password', 'password_confirmation']))->withErrors([
                'password' => 'Kata sandi ini terlalu umum atau mudah ditebak. Gunakan frasa kata sandi yang lebih unik.',
            ]);
        }

        $isPengepul = ($data['jenis_akun'] ?? 'petani') === 'pengepul';

        $user = User::create([
            'nama_lengkap' => $data['nama_lengkap'],
            'email' => strtolower($data['email']),
            'luas_lahan' => $isPengepul ? null : ($data['luas_lahan'] ?? null),
            'kabupaten' => ($data['kabupaten'] ?? null) ?: null,
            'nama_usaha' => $isPengepul ? (($data['nama_usaha'] ?? null) ?: null) : null,
            'harga_beli_per_kg' => $isPengepul ? ($data['harga_beli_per_kg'] ?? null) : null,
            'alamat_lapak' => $isPengepul ? (($data['alamat_lapak'] ?? null) ?: null) : null,
            'status_beli_aktif' => true,
            'password' => Hash::make($data['password']),
        ]);

        // Penetapan role dilakukan eksplisit di server dengan allow-list ketat (hanya petani atau pengepul, bukan admin).
        $user->role = $isPengepul ? 'pengepul' : 'petani';
        $user->save();

        if ($isPengepul && ! empty($data['harga_beli_per_kg']) && Schema::hasTable('harga_getah')) {
            HargaGetah::updateOrCreate(
                [
                    'tanggal' => now('Asia/Jakarta')->toDateString(),
                    'wilayah' => $user->kabupaten ?: 'Riau',
                    'sumber_harga' => $user->displayName(),
                ],
                [
                    'id_user' => $user->id_user,
                    'harga_per_kg' => $data['harga_beli_per_kg'],
                ]
            );
        }

        if ($request->is('api/*') || ! $request->hasSession()) {
            return response()->json([
                'ok' => true,
                'message' => 'Akun berhasil didaftarkan.',
                'user' => [
                    'id_user' => $user->id_user,
                    'nama_lengkap' => $user->nama_lengkap,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
            ], 201);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect($this->homeRouteFor($user))->with('success', 'Akun berhasil disimpan! Selamat datang di SIPKaret.');
    }

    /**
     * Proses logout pengguna dan hapus catatan sesi perangkat saat ini.
     */
    public function logout(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->is('api/*') || ! $request->hasSession()) {
            return response()->json([
                'ok' => true,
                'message' => 'Berhasil keluar.',
            ]);
        }

        $sessionId = $request->session()->getId();
        if ($sessionId !== '' && Schema::hasTable('user_device_sessions')) {
            UserDeviceSession::where('session_id', $sessionId)->delete();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah berhasil keluar. Jika memakai komputer bersama, tutup tab browser Anda.');
    }

    private function homeRouteFor(User $user): string
    {
        return match (true) {
            $user->isAdmin() => route('admin.dashboard'),
            $user->isPengepul() => route('pengepul.dashboard'),
            default => route('beranda'),
        };
    }

    private function redirectAfterLogin(Request $request, User $user): RedirectResponse
    {
        $intended = $request->session()->get('url.intended');
        if (is_string($intended) && $intended !== '') {
            $path = ltrim((string) parse_url($intended, PHP_URL_PATH), '/');
            $isPetaniOnlyPath = str_starts_with($path, 'beranda')
                || str_starts_with($path, 'cuaca')
                || str_starts_with($path, 'catat-hasil')
                || str_starts_with($path, 'hasil-sadapan')
                || str_starts_with($path, 'harga-getah')
                || str_starts_with($path, 'harga-jual')
                || str_starts_with($path, 'riwayat')
                || str_starts_with($path, 'daftar-pengepul');
            $isPengepulOnlyPath = str_starts_with($path, 'pengepul');
            $isAdminOnlyPath = str_starts_with($path, 'admin');

            $mismatch = ($user->isPengepul() && ($isPetaniOnlyPath || $isAdminOnlyPath))
                || ($user->isPetani() && ($isPengepulOnlyPath || $isAdminOnlyPath))
                || ($user->isAdmin() && ($isPetaniOnlyPath || $isPengepulOnlyPath));

            if ($mismatch) {
                $request->session()->forget('url.intended');

                return redirect($this->homeRouteFor($user))
                    ->with('success', 'Selamat datang, '.$user->nama_lengkap.'!');
            }
        }

        return redirect()->intended($this->homeRouteFor($user))
            ->with('success', 'Selamat datang, '.$user->nama_lengkap.'!');
    }

    private function trustedDeviceTokenFor(User $user): string
    {
        return hash_hmac('sha256', $user->id_user.'|'.(string) $user->two_factor_secret, (string) config('app.key'));
    }

    private function hasValidTrustedDeviceCookie(Request $request, User $user): bool
    {
        $cookie = $request->cookie('sipkaret_trusted_device');
        if (! is_string($cookie) || $cookie === '') {
            return false;
        }

        return hash_equals($this->trustedDeviceTokenFor($user), $cookie);
    }

    /**
     * @return list<string>
     */
    private function decryptRecoveryCodes(User $user): array
    {
        if (empty($user->two_factor_recovery_codes)) {
            return [];
        }

        try {
            $decoded = json_decode(Crypt::decryptString((string) $user->two_factor_recovery_codes), true);

            return is_array($decoded) ? array_values(array_filter($decoded, 'is_string')) : [];
        } catch (\Throwable) {
            return [];
        }
    }
}
