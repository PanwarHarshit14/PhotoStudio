<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You — LUMEN ATELIER</title>
</head>
<body style="margin:0;padding:32px 16px;background-color:#FAF9F6;color:#141414;font-family:'Plus Jakarta Sans',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:520px;background-color:#FFFFFF;border:1px solid #E5E2DC;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 32px;border-bottom:1px solid #E5E2DC;">
                            <p style="margin:0;font-size:18px;letter-spacing:0.22em;color:#141414;font-family:Georgia,serif;">
                                {{ strtoupper($contact?->name ?? config('app.name', 'LUMEN ATELIER')) }}
                            </p>
                            <p style="margin:4px 0 0;font-size:10px;letter-spacing:0.25em;text-transform:uppercase;color:#9A7B4F;">Enquiry Confirmation</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:32px;font-size:14px;line-height:1.7;color:#5C5A55;">
                            <h2 style="margin:0 0 12px;font-family:Georgia,serif;font-size:26px;font-weight:400;color:#141414;">
                                Thank you, {{ $name }}.
                            </h2>
                            <p style="margin:0 0 14px;">
                                We have received your shoot enquiry and creative brief. Our studio producer will review your deliverables and respond within 24 business hours.
                            </p>
                            <p style="margin:24px 0 0;color:#141414;">
                                Best regards,<br>
                                <strong>{{ $contact?->name ?? config('app.name', 'Lumen Atelier') }}</strong>
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
