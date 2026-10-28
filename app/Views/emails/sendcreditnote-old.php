<!DOCTYPE html>
<html>
<head>
    <title>Credit Note For Your Nivara Grand Account</title>
</head>
<body>
    <p>Dear <?= esc($name) ?>,</p>
    
    <p>Thank you for creating your account with ANGC Infra - Desi Fasls Project.</p>

    <p>Kindly Login with your credentials at the below given link and <b>Complete the Payment Process using the Credit Note Provided in this email and Activate Your Account</b>.</p>
    
    <p><a href="" style="padding: 10px 20px; background-color: #007bff; color: white; text-decoration: none; border-radius: 5px;"><?= esc($creditnote) ?></a></p>
    
    <p>If the button doesn't work, copy and paste this credit note while making your payment. </p>
    <p><?= esc($creditnote) ?></p>
    
    <p>Regards,<br>Team Nivara Grand</p>
</body>
</html>