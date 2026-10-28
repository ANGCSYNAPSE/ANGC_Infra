<!DOCTYPE html>
<html>
<head>
    <title>You Payment is under verification for Nivara Grand Account</title>
</head>
<body>
    <p>Dear <?= esc($name) ?>,</p>
    
    <p>Thank you for making payment for ANGC Infra - Desi Fasls Project.</p>

    <p>We are verifying your payment with our bank and will confirm once the process is complete.<b>This can take upto a maximum of 5 working days to Complete the verification Process. Below is your payment details as submitted by you.</p>
    
    <p>Transaction ID : <?= esc($transid) ?></p>
    <p>Amount Billed : <?= esc($bamt) ?></p>
    <p>Amount Paid : <?= esc($pamt) ?></p>
    <p>Payment Method : <?= esc($pmethod) ?></p>
    
    
    <p>Regards,<br>Team Nivara Grand</p>
</body>
</html>