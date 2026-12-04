<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    /**
     * Provider OAuth yang didukung.
     *
     * @var list<string>
     */
    protected array $supportedProviders = ['google', 'facebook'];

    /**
     * Redirect langsung pengguna ke server resmi OAuth Google / Facebook.
     */
    public function redirectToProvider(string $provider): RedirectResponse
    {
        $provider = strtolower($provider);

        if (! in_array($provider, $this->supportedProviders, true)) {
            return redirect()->route('login')->withErrors([
                'login' => 'Metode masuk sosial tidak didukung.',
            ]);
        }

        if (Auth::check()) {
            $current = Auth::user();
            $homeRoute = match (true) {
                $current?->isAdmin() => route('admin.dashboard'),
                $current?->isPengepul() => route('pengepul.dashboard'),
                default => route('beranda'),
            };

            return redirect($homeRoute);
        }

        $clientId = config("services.{$provider}.client_id") ?: env(strtoupper($provider).'_CLIENT_ID');

        // Jika Client ID belum diisi di .env, beri informasi yang jelas
        if (empty($clientId)) {
            $providerTitle = ucfirst($provider);
            $keyName = strtoupper($provider).'_CLIENT_ID';

            return redirect()->route('login')->withErrors([
                'login' => "Login {$providerTitle} memerlukan {$keyName} di file .env. Masukkan Client ID untuk mengaktifkannya.",
            ]);
        }

        $state = Str::random(40);
        session(["oauth_state_{$provider}" => $state]);

        // 1. Google OAuth 2.0 (Langsung ke accounts.google.com)
        if ($provider === 'google') {
            $query = http_build_query([
                'client_id' => $clientId,
                'redirect_uri' => $this->getRedirectUri('google'),
                'response_type' => 'code',
                'scope' => 'openid profile email',
                'access_type' => 'online',
                'prompt' => 'select_account',
                'state' => $state,
            ]);

            return redirect('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
        }

        // 2. Facebook OAuth (Langsung ke facebook.com)
        if ($provider === 'facebook') {
            $query = http_build_query([
                'client_id' => $clientId,
                'redirect_uri' => $this->getRedirectUri('facebook'),
                'response_type' => 'code',
                'scope' => 'email,public_profile',
                'state' => $state,
            ]);

            return redirect('https://www.facebook.com/v19.0/dialog/oauth?'.$query);
        }

        return redirect()->route('login');
    }

    /**
     * Dapatkan URL callback resmi untuk provider yang dipilih.
     */
    protected function getRedirectUri(string $provider): string
    {
        $configured = config("services.{$provider}.redirect");

        if (! empty($configured)) {
            return $configured;
        }

        return route('auth.social.callback', $provider);
    }

    /**
     * Tangani callback resmi dari server OAuth Google / Facebook.
     */
    public function handleProviderCallback(string $provider, Request $request): RedirectResponse
    {
        $provider = strtolower($provider);

        if (! in_array($provider, $this->supportedProviders, true)) {
            return redirect()->route('login')->withErrors(['login' => 'Provider tidak valid.']);
        }

        // Verifikasi parameter state OAuth untuk mencegah serangan Login CSRF
        $expectedState = (string) $request->session()->pull("oauth_state_{$provider}", '');
        $returnedState = (string) $request->query('state', '');

        if ($expectedState === '' || $returnedState === '' || ! hash_equals($expectedState, $returnedState)) {
            return redirect()->route('login')->withErrors([
                'login' => 'Sesi autentikasi tidak valid atau kedaluwarsa. Silakan coba masuk kembali.',
            ]);
        }

        $code = $request->query('code');

        if (! $code) {
            return redirect()->route('login')->withErrors([
                'login' => 'Proses masuk melalui '.ucfirst($provider).' dibatalkan. Silakan coba lagi.',
            ]);
        }

        try {
            $name = null;
            $email = null;

            $httpClient = app()->isLocal() ? Http::withoutVerifying() : Http::asForm();

            if ($provider === 'google') {
                // Tukar authorization code dengan Google Access Token
                $tokenResponse = (app()->isLocal() ? Http::withoutVerifying() : Http::asForm())
                    ->asForm()
                    ->post('https://oauth2.googleapis.com/token', [
                        'code' => $code,
                        'client_id' => config('services.google.client_id') ?: env('GOOGLE_CLIENT_ID'),
                        'client_secret' => config('services.google.client_secret') ?: env('GOOGLE_CLIENT_SECRET'),
                        'redirect_uri' => $this->getRedirectUri('google'),
                        'grant_type' => 'authorization_code',
                    ]);

                if (! $tokenResponse->successful()) {
                    Log::warning('Google OAuth token exchange failed', ['status' => $tokenResponse->status()]);

                    return redirect()->route('login')->withErrors([
                        'login' => 'Gagal memverifikasi akun Google. Silakan coba lagi.',
                    ]);
                }

                $accessToken = $tokenResponse->json('access_token');

                // Ambil profil resmi pengguna dari Google API
                $profileResponse = (app()->isLocal() ? Http::withoutVerifying() : Http::asJson())
                    ->withToken($accessToken)
                    ->get('https://www.googleapis.com/oauth2/v3/userinfo');

                if (! $profileResponse->successful()) {
                    return redirect()->route('login')->withErrors(['login' => 'Gagal mengambil data profil Google.']);
                }

                $profile = $profileResponse->json();
                $name = $profile['name'] ?? 'Pengguna Google';
                $email = $profile['email'] ?? null;
            } elseif ($provider === 'facebook') {
                // Tukar authorization code dengan Facebook Access Token
                $tokenResponse = (app()->isLocal() ? Http::withoutVerifying() : Http::asJson())
                    ->get('https://graph.facebook.com/v19.0/oauth/access_token', [
                        'client_id' => config('services.facebook.client_id') ?: env('FACEBOOK_CLIENT_ID'),
                        'client_secret' => config('services.facebook.client_secret') ?: env('FACEBOOK_CLIENT_SECRET'),
                        'redirect_uri' => $this->getRedirectUri('facebook'),
                        'code' => $code,
                    ]);

                if (! $tokenResponse->successful()) {
                    Log::warning('Facebook OAuth token exchange failed', ['status' => $tokenResponse->status()]);

                    return redirect()->route('login')->withErrors([
                        'login' => 'Gagal memverifikasi akun Facebook. Silakan coba lagi.',
                    ]);
                }

                $accessToken = $tokenResponse->json('access_token');

                // Ambil profil resmi pengguna dari Facebook Graph API
                $profileResponse = (app()->isLocal() ? Http::withoutVerifying() : Http::asJson())
                    ->get('https://graph.facebook.com/v19.0/me', [
                        'fields' => 'id,name,email',
                        'access_token' => $accessToken,
                    ]);

                if (! $profileResponse->successful()) {
                    return redirect()->route('login')->withErrors(['login' => 'Gagal mengambil data profil Facebook.']);
                }

                $profile = $profileResponse->json();
                $name = $profile['name'] ?? 'Pengguna Facebook';
                $email = $profile['email'] ?? "fb_{$profile['id']}@facebook.com";
            }

            if (empty($email)) {
                return redirect()->route('login')->withErrors(['login' => 'Akun tidak menyediakan alamat email.']);
            }

            // Temukan pengguna atau buat akun baru
            $user = User::where('email', strtolower($email))->first();

            if (! $user) {
                $user = new User;
                $user->nama_lengkap = mb_substr($name, 0, 100);
                $user->email = strtolower($email);
                $user->password = Hash::make(Str::random(32));
                $user->luas_lahan = null;
                $user->role = 'petani';
                $user->save();
            }

            if ($user->hasTwoFactorEnabled()) {
                $request->session()->put('pending_2fa_user_id', $user->id_user);
                $request->session()->put('pending_2fa_remember', true);
                $request->session()->put('pending_2fa_expires_at', now()->addMinutes(10)->timestamp);

                return redirect()->route('two-factor.challenge');
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            $providerTitle = ucfirst($provider);
            $fallbackHome = match (true) {
                $user->isAdmin() => route('admin.dashboard'),
                $user->isPengepul() => route('pengepul.dashboard'),
                default => route('beranda'),
            };

            return redirect($fallbackHome)->with(
                'success',
                "Berhasil masuk dengan akun {$providerTitle}! Selamat datang, {$user->nama_lengkap}."
            );
        } catch (\Throwable $e) {
            Log::error("Social auth error ({$provider}): ".$e->getMessage());

            return redirect()->route('login')->withErrors([
                'login' => 'Terjadi gangguan saat autentikasi '.ucfirst($provider).'. Silakan coba lagi.',
            ]);
        }
    }
}
