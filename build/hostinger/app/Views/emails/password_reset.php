<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Your new password</title></head>
<body style="margin:0;padding:0;background:#f1f3f8;font-family:Arial,Helvetica,sans-serif;">
  <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#f1f3f8;padding:24px 12px;">
    <tr><td align="center">
      <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
             style="max-width:560px;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 2px 10px rgba(0,0,0,.06);">

        <tr>
          <td style="background:#1f4d3a;padding:22px 28px;color:#ffffff;">
            <div style="font-size:19px;font-weight:bold;">Your password has been reset</div>
            <div style="font-size:13px;margin-top:3px;color:#b8923a;letter-spacing:2px;">NIVARA GRAND &middot; ANGC Infra</div>
          </td>
        </tr>

        <tr>
          <td style="padding:26px 28px;color:#1f2937;font-size:14px;line-height:1.6;">
            <p style="margin:0 0 14px;">Dear <?= esc($name) ?>,</p>

            <p style="margin:0 0 18px;">
              An administrator has reset the password on your ANGC Infra account. Your new
              password is below — please sign in with it and change it to something only
              you know.
            </p>

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                   style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;margin:0 0 18px;">
              <tr>
                <td style="padding:16px 18px;text-align:center;">
                  <div style="font-size:11px;letter-spacing:.08em;text-transform:uppercase;color:#64748b;margin-bottom:8px;">
                    New password
                  </div>
                  <!-- Monospace with generous letter-spacing: this is going to be
                       retyped by hand from a phone screen. -->
                  <div style="font-family:'Courier New',Courier,monospace;font-size:22px;font-weight:bold;
                              letter-spacing:2px;color:#0f172a;word-break:break-all;">
                    <?= esc($password) ?>
                  </div>
                </td>
              </tr>
            </table>

            <p style="margin:0 0 18px;text-align:center;">
              <a href="<?= esc($loginUrl) ?>"
                 style="display:inline-block;background:#1f4d3a;color:#ffffff;text-decoration:none;
                        padding:12px 26px;border-radius:8px;font-weight:bold;font-size:14px;">
                Sign in
              </a>
            </p>

            <table role="presentation" width="100%" cellpadding="0" cellspacing="0"
                   style="background:#fff7ed;border:1px solid #fed7aa;border-radius:8px;">
              <tr>
                <td style="padding:13px 16px;font-size:12.5px;color:#9a3412;line-height:1.55;">
                  <strong>Please change it after signing in.</strong>
                  This password was generated automatically and sent by email, so treat it as
                  temporary. Nobody at ANGC Infra can see it — not even the administrator who
                  reset it.
                </td>
              </tr>
            </table>

            <p style="margin:18px 0 0;font-size:12.5px;color:#6b7280;line-height:1.55;">
              If you did not expect this, contact us at
              <a href="mailto:admin@nivaragrand.com" style="color:#1f4d3a;">admin@nivaragrand.com</a>
              straight away — your previous password no longer works.
            </p>
          </td>
        </tr>

        <tr>
          <td style="background:#f8fafc;padding:16px 28px;font-size:11.5px;color:#94a3b8;text-align:center;">
            This is an automated message. Please do not reply.
          </td>
        </tr>

      </table>
    </td></tr>
  </table>
</body>
</html>
