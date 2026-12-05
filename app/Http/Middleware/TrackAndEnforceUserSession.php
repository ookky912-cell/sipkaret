<?php

namespace App\Http\Middleware;

use App\Models\UserDeviceSession;
use App\Services\TotpService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class TrackAndEnforceUserSession
{
    public function __construct(public TotpService $totpService) {}

    /**
     * Catat perangkat aktif dan hentikan sesi secara otomatis jika telah dicabut dari perangkat lain.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Schema::hasTable('user_device_sessions')) {
            $user = Auth::user();
            $sessionId = $request->session()->getId();

            if ($user !== null && $sessionId !== '') {
                $existing = UserDeviceSession::where('session_id', $sessionId)->first();

                if ($existing !== null && $existing->revoked_at !== null) {
                    Auth::logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();

                    if ($request->expectsJson()) {
                        return response()->json([
                            'ok' => false,
                            'message' => 'Sesi pada perangkat ini telah diakhiri dari perangkat lain.',
                        ], 401);
                    }

                    return redirect()->route('login')
                        ->with('info', 'Sesi pada perangkat ini telah diakhiri dari perangkat lain. Silakan masuk kembali.');
                }

                if (! $request->boolean('bg')) {
                    UserDeviceSession::updateOrCreate(
                        ['session_id' => $sessionId],
                        [
                            'id_user' => $user->id_user,
                            'device_name' => $this->totpService->parseDeviceLabel($request->userAgent()),
                            'ip_address' => $request->ip(),
                            'last_active_at' => now(),
                            'created_at' => $existing?->created_at ?? now(),
                        ]
                    );
                }
            }
        }

        return $next($request);
    }
}
