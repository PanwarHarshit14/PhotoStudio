<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Shoot Enquiry — LUMEN ATELIER</title>
</head>
<body style="margin:0;padding:32px 16px;background-color:#FAF9F6;color:#141414;font-family:'Plus Jakarta Sans',Arial,sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="max-width:560px;background-color:#FFFFFF;border:1px solid #E5E2DC;border-radius:16px;overflow:hidden;">
                    <tr>
                        <td style="padding:28px 32px;border-bottom:1px solid #E5E2DC;">
                            <p style="margin:0;font-size:18px;letter-spacing:0.22em;color:#141414;font-family:Georgia,serif;">LUMEN ATELIER</p>
                            <p style="margin:4px 0 0;font-size:10px;letter-spacing:0.25em;text-transform:uppercase;color:#9A7B4F;">New Shoot Enquiry</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px;">
                            <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="border-collapse:collapse;font-size:14px;">
                                <tr>
                                    <th align="left" style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#5C5A55;font-weight:500;width:150px;">Service</th>
                                    <td style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#9A7B4F;font-weight:600;">{{ $serviceType ?? 'General Enquiry' }}</td>
                                </tr>
                                <tr>
                                    <th align="left" style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#5C5A55;font-weight:500;">Name</th>
                                    <td style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#141414;">{{ $name }}</td>
                                </tr>
                                @if (!empty($companyName))
                                <tr>
                                    <th align="left" style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#5C5A55;font-weight:500;">Brand / Company</th>
                                    <td style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#141414;">{{ $companyName }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th align="left" style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#5C5A55;font-weight:500;">Phone</th>
                                    <td style="padding:10px 0;border-bottom:1px solid #E5E2DC;"><a href="tel:{{ $phone }}" style="color:#141414;text-decoration:none;">{{ $phone }}</a></td>
                                </tr>
                                <tr>
                                    <th align="left" style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#5C5A55;font-weight:500;">Email</th>
                                    <td style="padding:10px 0;border-bottom:1px solid #E5E2DC;"><a href="mailto:{{ $email }}" style="color:#9A7B4F;">{{ $email }}</a></td>
                                </tr>
                                @if (!empty($shootDate))
                                <tr>
                                    <th align="left" style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#5C5A55;font-weight:500;">Preferred Date</th>
                                    <td style="padding:10px 0;border-bottom:1px solid #E5E2DC;color:#141414;">{{ $shootDate }}</td>
                                </tr>
                                @endif
                            </table>

                            <div style="margin-top:20px;padding:18px;background-color:#FAF9F6;border:1px solid #E5E2DC;border-radius:12px;">
                                <p style="margin:0 0 8px;font-size:10px;letter-spacing:0.22em;text-transform:uppercase;color:#9A7B4F;font-weight:600;">Project Brief</p>
                                <p style="margin:0;font-size:14px;line-height:1.65;color:#141414;">{!! nl2br(e($messages)) !!}</p>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
