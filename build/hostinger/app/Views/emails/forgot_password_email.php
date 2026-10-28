<?= view('emails/_brand_top', ['title' => 'Nivara Grand password recovery']) ?>
    <p style="margin:0 0 14px;">Hello,</p>
    <p style="margin:0 0 20px;">We received a request to reset the password on your Nivara Grand account. Click the button below to choose a new password.</p>
    <p style="margin:0 0 22px;text-align:center;"><a href="<?= esc($resetLink) ?>" style="display:inline-block;padding:14px 30px;background:#1f4d3a;border-radius:7px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">Reset Password</a></p>
    <p style="margin:0 0 6px;font-size:13px;color:#5f6b64;">If the button doesn't work, copy and paste this link into your browser:</p>
    <p style="margin:0 0 16px;font-size:13px;word-break:break-all;"><a href="<?= esc($resetLink) ?>" style="color:#1f4d3a;"><?= esc($resetLink) ?></a></p>
    <p style="margin:0 0 6px;font-size:13px;color:#5f6b64;">This link will expire in one hour. If you did not request a password reset, you can safely ignore this email.</p>
<?= view('emails/_brand_bottom') ?>
