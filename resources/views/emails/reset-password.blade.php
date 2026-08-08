<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — BurnoutShield</title>
</head>
<body style="margin:0;padding:0;font-family:'Inter',Arial,sans-serif;background-color:#f8fafc;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color:#f8fafc;padding:32px 16px;">
        <tr>
            <td align="center">
                <table width="560" cellpadding="0" cellspacing="0" style="background-color:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 1px 3px rgba(0,0,0,.08);">

                    <!-- Header -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#3d50c3,#4f63d2);padding:32px 32px 24px;text-align:center;">
                            <div style="font-size:28px;margin-bottom:8px;">🔥</div>
                            <h1 style="margin:0;color:#ffffff;font-size:20px;font-weight:700;">BurnoutShield</h1>
                            <p style="margin:4px 0 0;color:rgba(255,255,255,.8);font-size:13px;">AI-Powered Employee Wellness</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:32px;">
                            <h2 style="margin:0 0 8px;color:#1e293b;font-size:18px;font-weight:700;">Reset Password</h2>
                            <p style="margin:0 0 20px;color:#64748b;font-size:14px;line-height:1.6;">
                                Kami menerima permintaan reset password untuk akun ini. Klik tombol di bawah untuk mengatur password baru.
                            </p>

                            <!-- CTA Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $resetUrl }}"
                                           style="display:inline-block;background-color:#3d50c3;color:#ffffff;text-decoration:none;font-weight:600;font-size:14px;padding:12px 32px;border-radius:8px;">
                                            Reset Password
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <!-- Info box -->
                            <div style="margin-top:24px;padding:14px;background-color:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
                                <p style="margin:0;color:#64748b;font-size:12px;line-height:1.6;">
                                    <strong style="color:#334155;">Tautan ini:</strong><br>
                                    • Berlaku selama <strong>60 menit</strong><br>
                                    • Hanya dapat digunakan <strong>sekali</strong><br>
                                    • Jika Anda tidak meminta reset password, abaikan email ini
                                </p>
                            </div>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="padding:20px 32px;background-color:#f1f5f9;text-align:center;border-top:1px solid #e2e8f0;">
                            <p style="margin:0;color:#94a3b8;font-size:12px;">
                                © {{ date('Y') }} BurnoutShield — AI-Powered Employee Wellness
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
