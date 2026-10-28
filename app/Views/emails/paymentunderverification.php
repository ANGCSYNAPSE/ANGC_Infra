<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Payment is Under Verification - Nivara Grand</title>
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
            background-color: #0d6efd; /* Brand primary blue */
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
        .info-box {
            background-color: #fff8e1; /* Soft yellow for notice */
            border-left: 4px solid #b8923a;
            padding: 15px;
            margin: 25px 0;
            border-radius: 0 4px 4px 0;
            font-size: 14px;
            color: #664d03;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            margin: 25px 0;
            font-size: 15px;
        }
        .details-table th, .details-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eeeeee;
        }
        .details-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            width: 40%;
            color: #555555;
        }
        .details-table td {
            font-weight: 500;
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
                            <h1>Payment Acknowledgement</h1>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td class="email-body">
                            <p>Dear <strong><?= esc($name) ?></strong>,</p>
                            <?php $proj = trim((string) ($projectName ?? '')); if ($proj !== ''): ?>
                            <p style="margin:0 0 12px;">Project: <strong><?= esc($proj) ?></strong></p>
                            <?php endif; ?>
                            
                            <p>Thank you for submitting your payment for the <strong>Nivara Grand</strong>. We have successfully received your payment details.</p>
                            
                            <!-- Highlighted Notice -->
                            <div class="info-box">
                                <strong>Verification Pending:</strong> We are currently verifying your payment with our bank. Please note that this process can take up to a maximum of <strong>5 working days</strong> to complete. You will receive a confirmation email once the verification is successful.
                            </div>
                            
                            <p>For your records, here is a summary of the details you submitted:</p>
                            
                            <!-- Payment Details Table -->
                            <table class="details-table" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <th>Transaction ID</th>
                                    <td><?= esc($transid) ?></td>
                                </tr>
                                <tr>
                                    <th>Amount Billed</th>
                                    <td>₹<?= esc($bamt) ?></td>
                                </tr>
                                <tr>
                                    <th>Amount Paid</th>
                                    <td style="color: #198754;">₹<?= esc($pamt) ?></td>
                                </tr>
                                <tr>
                                    <th>Payment Method</th>
                                    <td><?= esc($pmethod) ?></td>
                                </tr>
                            </table>

                            <!-- ============================================================== -->
                            <!-- Bank details for future direct transfers (no gateway fees)     -->
                            <!-- Rendered only when $bank is present in scope (passed from      -->
                            <!-- EmailService::sendPaymentAckEmail). Silent skip otherwise.     -->
                            <!-- ============================================================== -->
                            <?php if (!empty($bank)): ?>
                                <?= $this->include('emails/_bank_details') ?>
                            <?php endif; ?>

                            <p>If you have any questions or require immediate assistance, please do not hesitate to contact our support team.</p>
                            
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