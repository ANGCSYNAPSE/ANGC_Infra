<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Note For Your Nivara Grand Account</title>
    <style>
        /* Reset styles for email compatibility */
        body, table, td, div, p, a {
            font-family: 'Segoe UI', Arial, Helvetica, sans-serif;
            margin: 0;
            padding: 0;
            color: #333333;
        }
        body {
            background-color: #f4f7f6;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        .email-header {
            background-color: #1f4d3a; /* Brand primary blue */
            color: #ffffff;
            padding: 25px 20px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
            color: #ffffff;
            letter-spacing: 0.5px;
        }
        .email-body {
            padding: 30px;
            line-height: 1.6;
        }
        .email-body p {
            margin-bottom: 15px;
            font-size: 15px;
        }
        .credit-note-box {
            background-color: #f8f9fa;
            border: 2px dashed #1f4d3a;
            padding: 20px;
            text-align: center;
            margin: 30px 0;
            border-radius: 8px;
        }
        .credit-note-label {
            font-size: 13px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: bold;
        }
        .credit-note-value {
            font-size: 28px;
            color: #1f4d3a;
            display: block;
            margin-top: 10px;
            letter-spacing: 2px;
            font-weight: bold;
            word-break: break-all;
        }
        .btn-container {
            text-align: center;
            margin: 30px 0 20px 0;
        }
        .btn-primary {
            background-color: #1f4d3a;
            color: #ffffff;
            padding: 14px 30px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            font-size: 16px;
            display: inline-block;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #777777;
            border-top: 1px solid #eeeeee;
        }
        .email-footer p {
            margin-bottom: 5px;
            font-size: 12px;
        }
    </style>
</head>
<body style="background-color: #f4f7f6; padding: 20px;">

    <!-- Wrapper table for email client compatibility -->
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f7f6;">
        <tr>
            <td align="center">
                
                <!-- Main Email Card -->
                <table class="email-container" cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width: 600px; text-align: left;">
                    
                    <!-- Brand -->
                    <tr>
                        <td align="center" style="background:#1f4d3a;padding:20px 24px 16px;border-bottom:4px solid #b8923a;">
                            <div style="color:#ffffff;font-family:Georgia,'Times New Roman',serif;font-size:22px;letter-spacing:3px;font-weight:700;">NIVARA GRAND</div>
                            <div style="color:#b8923a;font-size:10px;letter-spacing:4px;margin-top:4px;">PLOTTING PROJECT</div>
                        </td>
                    </tr>
                    <!-- Header -->
                    <tr>
                        <td class="email-header">
                            <h1>Your Credit Note</h1>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td class="email-body">
                            <p>Dear <strong><?= esc($name) ?></strong>,</p>
                            
                            <p>Thank you for creating your account with the <strong>Nivara Grand</strong>.</p>
                            
                            <p>To activate your account, please log in with your credentials and complete the payment process using the special Credit Note provided below.</p>
                            
                            <!-- Highlighted Credit Note Box -->
                            <div class="credit-note-box">
                                <span class="credit-note-label">Your Credit Note Code</span>
                                <span class="credit-note-value"><?= esc($creditnote) ?></span>
                            </div>
                            
                            <!-- Action Button -->
                            <div class="btn-container">
                                <a href="<?= base_url('login') ?>" class="btn-primary" style="color: #ffffff;">Log In & Complete Payment</a>
                            </div>
                            
                            <p style="font-size: 13px; color: #6c757d; text-align: center;">
                                <em>Simply copy the code above and paste it during your checkout process.</em>
                            </p>
                            
                            <p style="margin-top: 30px;">
                                Best Regards,<br>
                                <strong>Team Nivara Grand &middot; ANGC Infra</strong>
                            </p>
                        </td>
                    </tr>
                    
                    <!-- Footer -->
                    <tr>
                        <td class="email-footer">
                            <p>&copy; <?= date('Y') ?> ANGC Infra. All rights reserved.</p>
                            <p>This is an automated email, please do not reply directly to this address.</p>
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>