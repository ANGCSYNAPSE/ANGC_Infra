<?= view('emails/_brand_top', ['title' => 'Your withdrawal has been completed']) ?>
    <p style="margin:0 0 14px;">Dear <strong><?= esc($name) ?></strong>,</p>
    <p style="margin:0 0 22px;">Your withdrawal request has been <strong>completed</strong>. You can review the details from your account at any time.</p>
    <p style="margin:0 0 22px;text-align:center;"><a href="<?= esc($loginlink) ?>" style="display:inline-block;padding:14px 30px;background:#1f4d3a;border-radius:7px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">Log in to your account</a></p>
    <p style="margin:0 0 6px;font-size:13px;color:#5f6b64;">If the button doesn't work, copy and paste this link into your browser:</p>
    <p style="margin:0 0 10px;font-size:13px;word-break:break-all;"><a href="<?= esc($loginlink) ?>" style="color:#1f4d3a;"><?= esc($loginlink) ?></a></p>
<?= view('emails/_brand_bottom') ?>
