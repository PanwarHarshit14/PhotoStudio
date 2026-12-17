<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Verification Code — LUMEN ATELIER</title>
</head>
<body style="margin:0;padding:32px 16px;background-color:#FAF9F6;color:#141414;font-family:'Plus Jakarta Sans',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:520px;background-color:#FFFFFF;border:1px solid #E5E2DC;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="padding:32px 32px 24px;border-bottom:1px solid #E5E2DC;">
                            <p style="margin:0;font-size:18px;letter-spacing:0.22em;color:#141414;font-family:Georgia,serif;">LUMEN ATELIER</p>
                            <p style="margin:4px 0 0;font-size:10px;letter-spacing:0.25em;text-transform:uppercase;color:#9A7B4F;">Studio Admin Security</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;">
                            <p style="margin:0 0 12px;font-size:14px;color:#5C5A55;line-height:1.6;">
                                Hello <strong style="color:#141414;">{{ $adminName }}</strong>,
                            </p>
                            <p style="margin:0 0 24px;font-size:14px;color:#5C5A55;line-height:1.6;">
                                Use the following 6-digit verification code to reset your Lumen Atelier admin password. This code expires in 5 minutes.
                            </p>
                            <div style="margin:0 0 24px;padding:20px;background-color:#FAF9F6;border:1px solid #E5E2DC;border-radius:12px;text-align:center;">
                                <span style="font-family:Georgia,serif;font-size:32px;letter-spacing:0.35em;color:#141414;font-weight:600;">{{ $otp }}</span>
                            </div>
                            <p style="margin:0;font-size:12px;color:#5C5A55;line-height:1.6;">
                                If you did not request this password reset, you can safely ignore this message.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
