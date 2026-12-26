<?= view('emails/_brand_top', ['title' => 'Complete your Nivara Grand profile']) ?>
    <p style="margin:0 0 14px;">Hello <strong><?= esc($name ?: 'there') ?></strong>,</p>
    <p style="margin:0 0 14px;">Thank you for starting your plot booking with Nivara Grand. Use the secure link below to return to your account and <strong>complete your profile</strong> &mdash; you'll set a password and add your PAN, Aadhaar and bank details for KYC.</p>
    <p style="margin:0 0 22px;text-align:center;"><a href="<?= esc($link, 'attr') ?>" style="display:inline-block;padding:14px 30px;background:#1f4d3a;border-radius:7px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">Complete My Profile</a></p>
    <p style="margin:0 0 6px;font-size:13px;color:#5f6b64;">This link is valid for <strong>7 days</strong> and can be used once. If the button doesn't work, copy and paste this address into your browser:</p>
    <p style="margin:0 0 14px;font-size:13px;word-break:break-all;"><a href="<?= esc($link, 'attr') ?>" style="color:#1f4d3a;"><?= esc($link) ?></a></p>
    <p style="margin:0 0 6px;font-size:13px;color:#5f6b64;">Until your KYC is complete, withdrawals, credit notes and refunds remain locked on your account. If you didn't start this, you can safely ignore this email.</p>
<?= view('emails/_brand_bottom') ?>
