<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi - SIPKaret</title>
</head>
<body style="margin: 0; padding: 0; background-color: #F1F5F9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1E293B;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #F1F5F9; padding: 36px 12px;">
        <tr>
            <td align="center">
                <!-- Main Container Card -->
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 520px; background-color: #ffffff; border-radius: 24px; box-shadow: 0 10px 30px rgba(0,0,0,0.06); border: 1px solid #E2E8F0; overflow: hidden;">
                    
                    <!-- Header (Identik Persis dengan Tampilan Web SIPKaret) -->
                    <tr>
                        <td style="background-color: #ffffff; padding: 32px 30px 20px; text-align: center; border-bottom: 1px solid #F1F5F9;">
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0" style="margin: 0 auto;">
                                <tr>
                                    <td style="vertical-align: middle; padding-right: 12px;">
                                        <img src="https://iili.io/oKwrUpj.png" width="42" height="42" style="display: block; width: 42px; height: 42px; border-radius: 12px; border: 0;" alt="SIPKaret Logo">
                                    </td>
                                    <td style="vertical-align: middle; text-align: left;">
                                        <span style="font-size: 22px; font-weight: 800; color: #1A5A54; letter-spacing: -0.5px; line-height: 1.1; display: block;">
                                            SIP<span style="color: #1E293B;">Karet</span>
                                        </span>
                                        <span style="display: block; font-size: 9px; color: #94A3B8; text-transform: uppercase; letter-spacing: 1.5px; font-weight: 700; margin-top: 2px;">
                                            PETANI KARET
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Body Content -->
                    <tr>
                        <td style="padding: 32px 30px 24px;">
                            <h1 style="font-size: 20px; font-weight: 800; color: #0F172A; margin: 0 0 14px; line-height: 1.3;">
                                Permintaan Atur Ulang Kata Sandi
                            </h1>
                            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0 0 16px;">
                                Halo, <strong>{{ $userName }}</strong>!
                            </p>
                            <p style="font-size: 14px; line-height: 1.6; color: #475569; margin: 0 0 28px;">
                                Kami menerima permintaan untuk mengatur ulang kata sandi akun SIPKaret Anda. Silakan klik tombol di bawah ini untuk membuat kata sandi baru:
                            </p>

                            <!-- CTA Button (Besar, Jelas, & Menggunakan HTTPS) -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 28px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}" target="_blank" rel="noopener noreferrer" style="display: inline-block; background-color: #1A5A54; color: #ffffff; font-size: 14px; font-weight: 800; text-decoration: none; padding: 15px 36px; border-radius: 14px; box-shadow: 0 6px 18px rgba(26, 90, 84, 0.35); text-transform: uppercase; letter-spacing: 0.5px;">
                                            Atur Ulang Kata Sandi
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Expiry Note (Berlaku 30 Menit) -->
                            <div style="background-color: #F7FEE7; border-left: 4px solid #A1B307; padding: 12px 16px; border-radius: 10px; margin-bottom: 24px;">
                                <p style="font-size: 12px; color: #134540; margin: 0; line-height: 1.5;">
                                    <strong>Perhatian:</strong> Tautan ini <strong>hanya berlaku selama 30 menit</strong> demi menjaga keamanan akun petani Anda.
                                </p>
                            </div>

                            <!-- Tautan Langsung HTTPS -->
                            <p style="font-size: 12px; line-height: 1.6; color: #64748B; margin: 0 0 8px;">
                                Jika tombol di atas tidak dapat diklik di aplikasi email Anda, klik tautan resmi berikut:
                            </p>
                            <div style="background-color: #F8FAFC; border: 1px solid #CBD5E1; padding: 12px 14px; border-radius: 10px; margin: 0 0 24px; word-break: break-all;">
                                <a href="{{ $resetUrl }}" target="_blank" rel="noopener noreferrer" style="font-size: 12px; line-height: 1.5; color: #1A5A54; text-decoration: underline; font-weight: 700; word-break: break-all;">
                                    {{ $resetUrl }}
                                </a>
                            </div>

                            <p style="font-size: 12px; line-height: 1.5; color: #94A3B8; margin: 0;">
                                Jika Anda tidak pernah meminta perubahan kata sandi ini, silakan abaikan pesan ini. Akun Anda tetap aman dan terlindungi.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #F8FAFC; border-top: 1px solid #F1F5F9; padding: 20px 30px; text-align: center;">
                            <p style="font-size: 11px; color: #94A3B8; margin: 0 0 6px;">
                                &copy; {{ date('Y') }} SIPKaret &bull; Sistem Informasi Petani Karet
                            </p>
                            <p style="font-size: 10px; color: #CBD5E1; margin: 0;">
                                Riau, Indonesia &bull; Akun Resmi Pengirim: bantuansipkaret@gmail.com
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
