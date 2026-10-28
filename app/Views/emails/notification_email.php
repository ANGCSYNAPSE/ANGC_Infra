<?php
/**
 * Email template for in-app notifications.
 * Expected variables (set by EmailService::sendNotificationEmail):
 *   $name     — recipient's display name
 *   $title    — notification title
 *   $body     — body text (plain or basic HTML)
 *   $severity — info | success | warning | danger
 *   $link     — optional CTA URL (renders button if non-empty)
 *   $projectName — project the notice concerns; '' when company-wide
 *
 * Severity palettes match the in-app dropdown for visual consistency.
 */
$palettes = [
    'info'    => ['bg' => '#eff6ff', 'border' => '#3b82f6', 'badge_bg' => '#dbeafe', 'badge_fg' => '#1e40af', 'label' => 'Info'],
    'success' => ['bg' => '#f0fdf4', 'border' => '#16a34a', 'badge_bg' => '#dcfce7', 'badge_fg' => '#166534', 'label' => 'Success'],
    'warning' => ['bg' => '#fff7ed', 'border' => '#f59e0b', 'badge_bg' => '#fef3c7', 'badge_fg' => '#92400e', 'label' => 'Action Needed'],
    'danger'  => ['bg' => '#fef2f2', 'border' => '#dc2626', 'badge_bg' => '#fee2e2', 'badge_fg' => '#991b1b', 'label' => 'Urgent'],
];
$pal = $palettes[$severity] ?? $palettes['info'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
</head>
<body style="margin:0;padding:20px;background:#f4f7f6;font-family:'Segoe UI',Arial,Helvetica,sans-serif;color:#333;">
    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f4f7f6;">
        <tr><td align="center">

            <table cellpadding="0" cellspacing="0" border="0" width="100%" style="max-width:600px;background:#fff;border-radius:8px;overflow:hidden;box-shadow:0 4px 15px rgba(0,0,0,0.05);text-align:left;">

                <tr>
                        <td align="center" style="background:#1f4d3a;padding:20px 24px 16px;border-bottom:4px solid #b8923a;">
                            <div style="color:#ffffff;font-family:Georgia,'Times New Roman',serif;font-size:22px;letter-spacing:3px;font-weight:700;">NIVARA GRAND</div>
                            <div style="color:#b8923a;font-size:10px;letter-spacing:4px;margin-top:4px;">PLOTTING PROJECT</div>
                        </td>
                    </tr>
                    <!-- Header strip with severity colour -->
                <tr>
                    <td style="background:<?= $pal['border'] ?>;height:6px;line-height:6px;font-size:0;">&nbsp;</td>
                </tr>

                <!-- Body -->
                <tr>
                    <td style="padding:30px;line-height:1.6;">

                        <span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.04em;background:<?= $pal['badge_bg'] ?>;color:<?= $pal['badge_fg'] ?>;margin-bottom:14px;">
                            <?= esc($pal['label']) ?>
                        </span>
<?php $proj = trim((string) ($projectName ?? '')); if ($proj !== ''): ?>
                        <?php /* Which project this notice concerns. Absent on
                                company-wide notices, where naming one would be wrong. */ ?>
                        <span style="display:inline-block;padding:3px 10px;border-radius:20px;font-size:11px;font-weight:700;background:#e8f0ea;color:#1f4d3a;margin:0 0 14px 6px;">
                            <?= esc($proj) ?>
                        </span>
<?php endif; ?>

                        <h2 style="margin:0 0 14px;font-size:20px;color:#0f172a;font-weight:600;line-height:1.35;">
                            <?= esc($title) ?>
                        </h2>

                        <p style="margin:0 0 10px;font-size:15px;color:#475569;">
                            Dear <strong><?= esc($name) ?></strong>,
                        </p>

                        <div style="background:<?= $pal['bg'] ?>;border-left:4px solid <?= $pal['border'] ?>;padding:14px 16px;margin:14px 0;border-radius:0 6px 6px 0;font-size:14px;color:#334155;line-height:1.6;">
                            <?= nl2br(esc($body)) ?>
                        </div>

                        <?php if (!empty($link)): ?>
                        <table cellpadding="0" cellspacing="0" border="0" style="margin:20px 0;">
                            <tr>
                                <td style="border-radius:6px;background:<?= $pal['border'] ?>;">
                                    <a href="<?= esc($link) ?>" style="display:inline-block;padding:11px 22px;color:#fff;font-weight:600;text-decoration:none;font-size:14px;border-radius:6px;">
                                        Open in Dashboard &nbsp;&rsaquo;
                                    </a>
                                </td>
                            </tr>
                        </table>
                        <?php endif; ?>

                        <p style="margin:24px 0 0;font-size:13px;color:#64748b;">
                            You can view all your notifications anytime by logging into your dashboard
                            and clicking the bell icon in the top bar.
                        </p>

                        <p style="margin-top:30px;font-size:14px;">
                            Best regards,<br>
                            <strong>Team Nivara Grand</strong>
                        </p>
                    </td>
                </tr>

                <!-- Footer -->
                <tr>
                    <td style="background:#f8f9fa;padding:18px 20px;text-align:center;font-size:12px;color:#94a3b8;border-top:1px solid #eee;">
                        &copy; <?= date('Y') ?> ANGC Infra. All rights reserved.<br>
                        This is an automated notification email; please do not reply to this address.
                    </td>
                </tr>

            </table>

        </td></tr>
    </table>
</body>
</html>