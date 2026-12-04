<?php

namespace App\Services;

class TotpService
{
    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Hasilkan kunci rahasia Base32 untuk aplikasi autentikator (RFC 6238).
     */
    public function generateSecret(int $length = 16): string
    {
        $alphabet = self::BASE32_ALPHABET;
        $secret = '';

        for ($i = 0; $i < $length; $i++) {
            $secret .= $alphabet[random_int(0, 31)];
        }

        return $secret;
    }

    /**
     * Format kunci rahasia manual agar mudah diketik pengguna (contoh: ABCD-EFGH-IJKL-MNOP).
     */
    public function formatSecret(string $secret): string
    {
        return implode('-', str_split(strtoupper($secret), 4));
    }

    /**
     * Bangun URI otpauth:// standar untuk Google / Microsoft Authenticator.
     */
    public function getOtpAuthUri(string $email, string $secret, string $issuer = 'SIPKaret'): string
    {
        $label = rawurlencode($issuer.':'.$email);
        $encodedIssuer = rawurlencode($issuer);

        return "otpauth://totp/{$label}?secret={$secret}&issuer={$encodedIssuer}&algorithm=SHA1&digits=6&period=30";
    }

    /**
     * Verifikasi kode TOTP 6 digit dengan toleransi pergeseran waktu (±1 jendela 30 detik).
     */
    public function verifyCode(string $secret, string $code, int $window = 1, ?int $timestamp = null): bool
    {
        $normalizedCode = preg_replace('/\D+/', '', $code) ?? '';
        if (strlen($normalizedCode) !== 6) {
            return false;
        }

        $now = $timestamp ?? time();
        $timeSlice = (int) floor($now / 30);

        for ($offset = -$window; $offset <= $window; $offset++) {
            $expected = $this->generateCodeForSlice($secret, $timeSlice + $offset);
            if (hash_equals($expected, $normalizedCode)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Hitung kode TOTP 6 digit untuk timestamp tertentu (berguna untuk pengujian dan verifikasi).
     */
    public function generateCurrentCode(string $secret, ?int $timestamp = null): string
    {
        $now = $timestamp ?? time();

        return $this->generateCodeForSlice($secret, (int) floor($now / 30));
    }

    /**
     * Hasilkan daftar kode cadangan sekali pakai (format XXXX-XXXX).
     *
     * @return list<string>
     */
    public function generateRecoveryCodes(int $count = 8): array
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $maxIndex = strlen($chars) - 1;
        $codes = [];

        for ($i = 0; $i < $count; $i++) {
            $partA = '';
            $partB = '';
            for ($j = 0; $j < 4; $j++) {
                $partA .= $chars[random_int(0, $maxIndex)];
                $partB .= $chars[random_int(0, $maxIndex)];
            }
            $codes[] = "{$partA}-{$partB}";
        }

        return $codes;
    }

    /**
     * Ubah User-Agent menjadi label perangkat yang ringkas dan mudah dipahami petani.
     */
    public function parseDeviceLabel(?string $userAgent): string
    {
        $ua = (string) ($userAgent ?? '');
        if ($ua === '') {
            return 'Perangkat Browser';
        }

        $os = match (true) {
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') => 'iPhone',
            str_contains($ua, 'iPad') => 'iPad',
            str_contains($ua, 'Windows NT 10') => 'Windows 10/11',
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac OS X') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Perangkat Lain',
        };

        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Microsoft Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Browser Web',
        };

        return "{$os} — {$browser}";
    }

    private function generateCodeForSlice(string $secret, int $timeSlice): string
    {
        $secretKey = $this->base32Decode($secret);
        $timeBytes = pack('N*', 0).pack('N*', $timeSlice);
        $hash = hash_hmac('sha1', $timeBytes, $secretKey, true);
        $offset = ord(substr($hash, -1)) & 0x0F;
        $binary = ((ord($hash[$offset]) & 0x7F) << 24)
            | ((ord($hash[$offset + 1]) & 0xFF) << 16)
            | ((ord($hash[$offset + 2]) & 0xFF) << 8)
            | (ord($hash[$offset + 3]) & 0xFF);

        return str_pad((string) ($binary % 1000000), 6, '0', STR_PAD_LEFT);
    }

    private function base32Decode(string $secret): string
    {
        $clean = strtoupper(preg_replace('/[^A-Z2-7]/', '', $secret) ?? '');
        $bits = '';
        $length = strlen($clean);

        for ($i = 0; $i < $length; $i++) {
            $pos = strpos(self::BASE32_ALPHABET, $clean[$i]);
            if ($pos !== false) {
                $bits .= str_pad(decbin($pos), 5, '0', STR_PAD_LEFT);
            }
        }

        $output = '';
        $chunks = str_split($bits, 8);
        foreach ($chunks as $chunk) {
            if (strlen($chunk) === 8) {
                $output .= chr((int) bindec($chunk));
            }
        }

        return $output;
    }
}
