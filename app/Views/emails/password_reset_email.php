<?= view('emails/_brand_top', ['title' => 'Your Nivara Grand password has been reset']) ?>
    <p style="margin:0 0 14px;">Hello <strong><?= esc($name ?: 'there') ?></strong>,</p>
    <p style="margin:0 0 16px;">Your account password has been reset by our team. You can sign in with the temporary password below. For your security, please change it after logging in.</p>
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f0f5f1;border:1px solid #d8e4da;border-radius:10px;margin:0 0 20px;">
      <tr><td style="padding:14px 18px;font-size:14px;color:#3b4a40;">
        <div style="margin-bottom:8px;">Email: <strong style="color:#1f2937;"><?= esc($email) ?></strong></div>
        <div>Temporary password: <strong style="color:#1f2937;font-family:'Courier New',monospace;font-size:16px;letter-spacing:.5px;"><?= esc($newPassword) ?></strong></div>
      </td></tr>
    </table>
    <p style="margin:0 0 22px;text-align:center;"><a href="<?= esc($loginUrl, 'attr') ?>" style="display:inline-block;padding:14px 30px;background:#1f4d3a;border-radius:7px;color:#ffffff;font-size:15px;font-weight:700;text-decoration:none;">Sign In</a></p>
    <p style="margin:0 0 6px;font-size:13px;color:#5f6b64;">If you did not expect this, or you think it was a mistake, please contact us at <a href="mailto:admin@nivaragrand.com" style="color:#1f4d3a;">admin@nivaragrand.com</a> straight away. Never share this password with anyone.</p>
<?= view('emails/_brand_bottom') ?>
