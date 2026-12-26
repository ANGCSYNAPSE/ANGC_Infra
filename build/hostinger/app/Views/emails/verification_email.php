<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="x-apple-disable-message-reformatting">
    <title>Verify your email address</title>
</head>
<body style="margin:0; padding:0; background:#f3f6f3; color:#26352b; font-family:Arial, Helvetica, sans-serif;">
    <div style="display:none; max-height:0; overflow:hidden; opacity:0; color:transparent;">
        Verify your Nivara Grand email address to complete your registration.
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="width:100%; background:#f3f6f3;">
        <tr>
            <td align="center" style="padding:36px 16px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:100%; max-width:600px; background:#ffffff; border-radius:16px; overflow:hidden;">
                    <tr>
                        <td align="center" style="padding:30px 32px 26px; background:#1f4d3a; border-bottom:4px solid #b8923a;">
                            <div style="color:#ffffff; font-family:Georgia, 'Times New Roman', serif; font-size:26px; letter-spacing:3px; font-weight:700;">NIVARA GRAND</div>
                            <div style="color:#b8923a; font-size:11px; letter-spacing:4px; margin-top:4px;">PLOTTING PROJECT</div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:38px 38px 18px;">
                            <p style="margin:0 0 12px; color:#5f8d67; font-size:12px; font-weight:700; letter-spacing:2px; text-transform:uppercase;">Account verification</p>
                            <h1 style="margin:0 0 18px; color:#183c24; font-size:28px; line-height:36px; font-weight:700;">Welcome to Nivara Grand, <?= esc($name) ?>.</h1>
                            <p style="margin:0; color:#58675d; font-size:16px; line-height:25px;">Thank you for registering. Please confirm your email address to activate your account and continue securely.</p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:18px 38px 30px;">
                            <a href="<?= esc($verificationLink) ?>" style="display:inline-block; padding:15px 30px; background:#1f5932; border-radius:7px; color:#ffffff; font-size:16px; font-weight:700; line-height:20px; text-decoration:none;">Verify my email</a>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:0 38px 30px;">
                            <p style="margin:0 0 12px; color:#58675d; font-size:14px; line-height:22px;">This verification link expires in <strong style="color:#26352b;">one hour</strong>.</p>
                            <p style="margin:0; color:#58675d; font-size:14px; line-height:22px;">If you did not create a Nivara Grand account, you can safely ignore this email.</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:24px 38px; background:#f7faf7; border-top:1px solid #e4ebe5;">
                            <p style="margin:0 0 8px; color:#26352b; font-size:14px; line-height:21px;">Button not working? Copy this link into your browser:</p>
                            <p style="margin:0; word-break:break-all; color:#377248; font-size:13px; line-height:20px;"><a href="<?= esc($verificationLink) ?>" style="color:#377248; text-decoration:underline;"><?= esc($verificationLink) ?></a></p>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" style="padding:24px 32px 32px;">
                            <p style="margin:0; color:#7a867d; font-size:12px; line-height:18px;">&copy; <?= date('Y') ?> ANGC Infra. All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
