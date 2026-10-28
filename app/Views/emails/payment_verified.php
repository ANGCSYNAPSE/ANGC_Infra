<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Confirmation - Nivara Grand</title>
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
            background-color: #1f4d3a; /* Success Green */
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
        .success-box {
            background-color: #e8f0ea; /* Soft green */
            border-left: 4px solid #1f4d3a;
            padding: 15px;
            margin: 25px 0;
            border-radius: 0 4px 4px 0;
            font-size: 15px;
            color: #1f4d3a;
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
                            <h1>Payment Verified</h1>
                        </td>
                    </tr>
                    
                    <!-- Body -->
                    <tr>
                        <td class="email-body">
                            <p>Dear <strong><?= esc($name) ?></strong>,</p>
                            
                            <p>Thank you for being a valued part of our growing team.</p>
                            
                            <!-- Highlighted Success Notice -->
                            <div class="success-box">
                                <strong>✅ Confirmed:</strong> Your payment has been successfully verified and confirmed in our bank records. 
                            </div>
                            
                            <p>This is a formal confirmation of the payment you have made for the purchase of plot with us. Below are the details of your confirmed transaction:</p>
                            
                            <!-- Payment Details Table -->
                            <table class="details-table" cellpadding="0" cellspacing="0" border="0">
                                <tr>
                                    <th>Project Name</th>
                                    <td><?= esc($projectName) ?></td>
                                </tr>
                                <tr>
                                    <th>Amount Paid</th>
                                    <td style="color: #1f4d3a; font-size: 16px;"><strong>₹<?= esc($amount) ?></strong></td>
                                </tr>
                            </table>

                            <?php if (!empty($hasReceipt)): ?>
                            <p><strong>Your payment receipt is attached to this email as a PDF.</strong> You can also download it at any time from <a href="<?= site_url('properties/purchasehistory') ?>">Purchase History</a>.</p>
                            <?php else: ?>
                            <p>You can download your payment receipt at any time from <a href="<?= site_url('properties/purchasehistory') ?>">Purchase History</a>.</p>
                            <?php endif; ?>

                            <p>We appreciate your trust in us and look forward to a successful journey together. If you have any further questions, please feel free to reach out.</p>
                            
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