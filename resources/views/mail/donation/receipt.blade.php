<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="x-apple-disable-message-reformatting">
    <title>Thank you for your donation</title>
</head>
<body style="margin: 0; padding: 0; background-color: #e3ebfe; color: #003754; font-family: Arial, Helvetica, sans-serif;">
    <div style="display: none; max-height: 0; overflow: hidden; opacity: 0;">
        Your support is helping create a cleaner, healthier future.
    </div>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="background-color: #e3ebfe;">
        <tr>
            <td align="center" style="padding: 36px 16px;">
                <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="width: 100%; max-width: 600px; background-color: #ffffff; border-radius: 12px; overflow: hidden;">
                    <tr>
                        <td align="center" style="padding: 30px 24px; background-color: #003754; color: #ffffff;">
                            <p style="margin: 0; font-size: 13px; font-weight: bold; letter-spacing: 2px; text-transform: uppercase;">Clean Water</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 40px 36px 24px;">
                            <p style="margin: 0 0 12px; color: #053754; font-size: 14px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase;">Thank you</p>
                            <h1 style="margin: 0 0 18px; color: #003754; font-size: 28px; line-height: 1.3;">Your generosity makes a difference.</h1>
                            <p style="margin: 0; color: #526577; font-size: 16px; line-height: 1.7;">
                                Hello {{ $donation->name ?: 'there' }}, thank you for supporting a cleaner, healthier future. Your contribution will help make a real impact.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 36px 32px;">
                            <table role="presentation" cellpadding="0" cellspacing="0" border="0" width="100%" style="border: 1px solid #dce8ed; border-radius: 8px;">
                                <tr>
                                    <td colspan="2" style="padding: 18px 20px; border-bottom: 1px solid #dce8ed; color: #003754; font-size: 16px; font-weight: bold;">Donation summary</td>
                                </tr>
                                <tr>
                                    <td style="padding: 16px 20px; color: #687985; font-size: 14px;">Project</td>
                                    <td align="right" style="padding: 16px 20px; color: #003754; font-size: 14px; font-weight: bold;">{{ $donation->project->name }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 0 20px 16px; color: #687985; font-size: 14px;">Donation type</td>
                                    <td align="right" style="padding: 0 20px 16px; color: #003754; font-size: 14px; font-weight: bold;">{{ $donation->subscription_id ? 'Monthly donation' : 'One-time donation' }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 0 20px 18px; color: #687985; font-size: 14px;">Donation amount</td>
                                    <td align="right" style="padding: 0 20px 18px; color: #053754; font-size: 18px; font-weight: bold;">€{{ number_format($donation->amount_cents / 100, 2, ',', '.') }}</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 0 36px 38px; color: #526577; font-size: 15px; line-height: 1.7;">
                            <p style="margin: 0;">Together, we can make a lasting difference. Thank you for being part of it.</p>
                            <p style="margin: 20px 0 0; color: #003754;">With gratitude,<br><strong>The Clean Water team</strong></p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding: 22px 24px; background-color: #f5fcfd; color: #687985; font-size: 12px; line-height: 1.6;">
                            This email confirms your donation to the project shown above.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
