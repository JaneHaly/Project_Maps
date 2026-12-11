<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode Verifikasi</title>
</head>

<body style="margin:0; padding:30px 15px; background:#f4f7fa; font-family:Arial,sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">

                <table width="100%" cellpadding="0" cellspacing="0"
                    style="max-width:500px; background:#ffffff; border-radius:12px; border:1px solid #e2e8f0;">

                    <tr>
                        <td align="center" style="padding:30px 25px 20px;">

                            <h2 style="margin:0; color:#142d4e; font-size:22px;">
                                CAMPUS MAP UNESA
                            </h2>

                            <p style="margin:7px 0 0; color:#718096; font-size:13px;">
                                Pemulihan Akun
                            </p>

                        </td>
                    </tr>

                    <tr>
                        <td style="padding:10px 30px 30px;">

                            <h3 style="color:#1e293b; font-size:20px;">
                                Kode Verifikasi Anda
                            </h3>

                            <p style="color:#64748b; font-size:14px; line-height:1.7;">
                                Kami menerima permintaan untuk mengatur ulang
                                kata sandi akun Campus Map UNESA Anda.
                            </p>

                            <p style="color:#64748b; font-size:14px;">
                                Gunakan kode berikut untuk memverifikasi akun:
                            </p>

                            <div style="margin:25px 0; padding:20px; background:#f1f5f9; border-radius:10px; text-align:center;">

                                <span style="color:#142d4e; font-size:32px; font-weight:bold; letter-spacing:10px;">
                                    {{ $otp }}
                                </span>

                            </div>

                            <p style="color:#64748b; font-size:13px; line-height:1.6;">
                                Kode ini berlaku selama
                                <strong>{{ $validMinutes }} menit</strong>.
                                Jangan membagikan kode ini kepada siapa pun.
                            </p>

                            <p style="color:#64748b; font-size:13px; line-height:1.6;">
                                Apabila Anda tidak meminta perubahan kata sandi,
                                abaikan email ini.
                            </p>

                            <hr style="border:none; border-top:1px solid #e2e8f0; margin:25px 0;">

                            <p style="color:#94a3b8; font-size:11px; text-align:center;">
                                Email otomatis dari Campus Map UNESA.<br>
                                Universitas Negeri Surabaya
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
