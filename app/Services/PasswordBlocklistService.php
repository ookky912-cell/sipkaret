<?php

namespace App\Services;

class PasswordBlocklistService
{
    /**
     * Daftar kata sandi umum dan rentan yang ditolak sesuai pedoman NIST SP 800-63B-4.
     *
     * @var list<string>
     */
    private const COMMON_PASSWORDS = [
        '12345678',
        '123456789',
        '1234567890',
        '00000000',
        '11111111',
        'password',
        'password1',
        'qwerty123',
        'qwertyui',
        'qwertyuiop',
        'abcdefgh',
        'admin123',
        'admin1234',
        'iloveyou',
        'letmein1',
        'welcome1',
        'indonesia',
        'sipkaret',
        'sipkaret123',
        'petanikaret',
        'petanikaret123',
    ];

    /**
     * Periksa apakah kata sandi termasuk daftar umum/rentan atau identik dengan email pengguna.
     */
    public function isCompromised(string $password, ?string $email = null): bool
    {
        $normalized = strtolower(trim($password));

        if (in_array($normalized, self::COMMON_PASSWORDS, true)) {
            return true;
        }

        if ($email !== null && $email !== '') {
            $normalizedEmail = strtolower(trim($email));
            $localPart = explode('@', $normalizedEmail)[0] ?? '';

            if ($normalized === $normalizedEmail || ($localPart !== '' && strlen($localPart) >= 4 && $normalized === $localPart)) {
                return true;
            }
        }

        return false;
    }
}
