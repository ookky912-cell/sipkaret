<?php

namespace App\Http\Controllers;

use App\Mail\ResetPasswordMail;
use App\Models\User;
use App\Models\UserDeviceSession;
use App\Services\PasswordBlocklistService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PasswordResetController extends Controller
{
    /**
     * Tampilkan formulir permintaan reset kata sandi (State 3: Lupa Sandi)
     */
    public function showForgotForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Proses pengiriman tautan atur ulang kata sandi ke email pengguna
     * (Transisi ke State 4: Cek Email)
     */
    public function sendResetLink(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = strtolower(trim($request->email));

        if (str_ends_with($email, '@facebook.com')) {
            return back()->withInput()->withErrors([
                'email' => 'Akun Facebook ini tidak memiliki email aktif. Silakan masuk kembali menggunakan tombol Facebook.',
            ]);
        }

        $user = User::where('email', $email)->first();

        // Hindari email enumeration: selalu tampilkan layar Cek Email meskipun email tidak terdaftar
        if (! $user) {
            return redirect()->route('password.request')
                ->with('status', 'cek-email')
                ->with('email', $email);
        }

        // Buat token acak yang aman (64 karakter)
        $token = Str::random(64);

        // Simpan token yang di-hash ke tabel password_reset_tokens
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $email],
            [
                'token' => Hash::make($token),
                'created_at' => Carbon::now(),
            ]
        );

        $resetUrl = route('password.reset', ['token' => $token, 'email' => $email]);

        // Kirim email ke akun pengguna (JANGAN pernah menampilkan $resetUrl di halaman web)
        try {
            if (! empty(config('mail.mailers.smtp.username')) && ! empty(config('mail.mailers.smtp.password'))) {
                Mail::to($email)->send(new ResetPasswordMail($resetUrl, $user->nama_lengkap ?? 'Petani'));
            } else {
                Mail::mailer('log')->to($email)->send(new ResetPasswordMail($resetUrl, $user->nama_lengkap ?? 'Petani'));
            }
        } catch (\Throwable $e) {
            Log::warning('Pengiriman email via SMTP gagal ke '.$email.': '.$e->getMessage());
        }

        return redirect()->route('password.request')
            ->with('status', 'cek-email')
            ->with('email', $email);
    }

    /**
     * Tampilkan formulir penetapan kata sandi baru (State 5: Sandi Baru)
     */
    public function showResetForm(Request $request, string $token): View|RedirectResponse
    {
        $email = $request->query('email');

        return view('auth.reset-password', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    /**
     * Proses penyimpanan kata sandi baru berbasis panjang & blocklist (NIST SP 800-63B-4).
     */
    public function resetPassword(Request $request, PasswordBlocklistService $blocklistService): RedirectResponse
    {
        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'min:8',
                'max:128',
                'confirmed',
            ],
        ], [
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter (boleh menggunakan spasi).',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = strtolower(trim($request->email));

        if ($blocklistService->isCompromised((string) $request->password, $email)) {
            return back()->withInput($request->only('email'))->withErrors([
                'password' => 'Kata sandi ini terlalu umum atau mudah ditebak. Gunakan frasa kata sandi yang lebih unik.',
            ]);
        }

        $record = DB::table('password_reset_tokens')->where('email', $email)->first();

        if (! $record) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'Permintaan atur ulang kata sandi tidak ditemukan atau sudah digunakan.']);
        }

        // Cek kedaluwarsa token (berlaku 30 menit sesuai modul LKM)
        if (Carbon::parse($record->created_at)->addMinutes(30)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $email)->delete();

            return back()->withInput($request->only('email'))->withErrors(['email' => 'Tautan atur ulang kata sandi telah kedaluwarsa (lebih dari 30 menit). Silakan minta tautan baru.']);
        }

        // Verifikasi kecocokan token
        if (! Hash::check($request->token, $record->token)) {
            return back()->withInput($request->only('email'))->withErrors(['token' => 'Token atur ulang kata sandi tidak valid.']);
        }

        // Perbarui kata sandi pengguna
        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'Pengguna dengan email ini tidak ditemukan.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Cabut semua sesi perangkat lain demi keamanan setelah kata sandi berubah
        if (Schema::hasTable('user_device_sessions')) {
            UserDeviceSession::where('id_user', $user->id_user)
                ->whereNull('revoked_at')
                ->update(['revoked_at' => now()]);
        }

        // Hapus token yang sudah berhasil digunakan
        DB::table('password_reset_tokens')->where('email', $email)->delete();

        // Jika sebelumnya user sedang login, akhiri sesi lama agar login kembali dengan sandi baru
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        // Sesuai State 6 Wireframe Gambar 2 & Test Suite:
        // Kembalikan ke layar login dengan status berhasil ubah kata sandi
        return redirect()->route('login')
            ->with('success', 'Kata sandi berhasil diubah. Silakan masuk kembali dengan kata sandi baru Anda.')
            ->with('reset_success', true);
    }

    /**
     * Tampilkan layar konfirmasi berhasil ubah kata sandi (State 6: Berhasil)
     */
    public function showSuccess(): View
    {
        return view('auth.reset-success');
    }
}
