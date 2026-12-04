<?php

namespace App\Services;

use Illuminate\Http\Request;

class WebAuthnService
{
    /**
     * Hasilkan challenge kriptografis WebAuthn acak berformat base64url.
     */
    public function createChallenge(): string
    {
        return $this->base64UrlEncode(random_bytes(32));
    }

    /**
     * Verifikasi clientDataJSON WebAuthn (type, challenge sekali-pakai, dan origin).
     *
     * @param  array<string, mixed>|null  $sessionChallenge
     */
    public function verifyClientDataJson(
        Request $request,
        ?array $sessionChallenge,
        string $encodedClientData,
        string $expectedType
    ): bool {
        if (! is_array($sessionChallenge) || now()->timestamp > ($sessionChallenge['expires_at'] ?? 0)) {
            return false;
        }

        $decoded = $this->base64UrlDecode($encodedClientData);
        if ($decoded === false) {
            return false;
        }

        $clientData = json_decode($decoded, true);
        if (! is_array($clientData)) {
            return false;
        }

        if (($clientData['type'] ?? '') !== $expectedType) {
            return false;
        }

        if (! hash_equals((string) ($sessionChallenge['challenge'] ?? ''), (string) ($clientData['challenge'] ?? ''))) {
            return false;
        }

        $expectedOrigin = $request->getSchemeAndHttpHost();

        return ($clientData['origin'] ?? '') === $expectedOrigin;
    }

    /**
     * Verifikasi flag authenticatorData WebAuthn (User Present 0x01 & User Verified 0x04).
     */
    public function verifyUserVerifiedAuthData(string $encodedAuthData): bool
    {
        $authData = $this->base64UrlDecode($encodedAuthData);
        if ($authData === false || strlen($authData) < 37) {
            return false;
        }

        $flags = ord($authData[32]);

        return ($flags & 0x01) !== 0 && ($flags & 0x04) !== 0;
    }

    public function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }

    public function base64UrlDecode(string $encoded): string|false
    {
        $padded = strtr($encoded, '-_', '+/');
        $remainder = strlen($padded) % 4;
        if ($remainder > 0) {
            $padded .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode($padded, true);
    }
}
