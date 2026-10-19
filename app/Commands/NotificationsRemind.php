<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use App\Models\NotificationModel;
use App\Models\PaymentModel;

/**
 * php spark notifications:remind
 *
 * Daily-reminders cron. Idempotent — re-running the same day inserts nothing
 * (the underlying notifications row has a UNIQUE(user_id, dedup_key) index).
 *
 * Designed for Hostinger / cPanel shared hosting where the recommended way
 * to run scheduled jobs is a CLI cron entry. Sample crontab:
 *
 *   0 9 * * *  /usr/bin/php /home/u123456789/public_html/spark notifications:remind > /dev/null 2>&1
 *
 * (Adjust the absolute PHP path and project path per Hostinger's panel —
 *  Hostinger's hPanel typically shows the correct PHP CLI path under
 *  "Advanced → Cron Jobs → PHP Configuration".)
 *
 * The same logic is ALSO accessible via the HTTP endpoint
 *   /cron/notifications/dailyReminders?token=XXX
 * for manual testing from a browser. Both paths call the same underlying
 * routine in NotificationModel.
 */
class NotificationsRemind extends BaseCommand
{
    protected $group       = 'Notifications';
    protected $name        = 'notifications:remind';
    protected $description = 'Generate daily payment-reminder notifications (idempotent).';
    protected $usage       = 'notifications:remind [--quiet]';
    protected $arguments   = [];
    protected $options     = [
        '--quiet' => 'Suppress per-stage progress lines (only the final summary prints).',
    ];

    public function run(array $params)
    {
        $quiet = array_key_exists('quiet', $params);

        if (!$quiet) {
            CLI::write('Running daily notification reminders…', 'cyan');
        }

        $notificationModel = new NotificationModel();
        $paymentModel      = new PaymentModel();

        // Reach 60 days forward — every stage between today and +60 lives in
        // this window. Overdue rows (negative days_until_due) are also
        // returned by the model.
        $upcoming = $paymentModel->getUpcomingInstalments(60);

        // ── Deactivation policy, admin-controlled ───────────────────────────
        // The Terms & Conditions carry a clause about deactivation and
        // forfeiture on prolonged default. Nothing in the code has ever carried
        // it out, so for a long time these notices threatened a consequence
        // that never arrived — which teaches members to discount every other
        // warning, including the penalty, which IS real.
        //
        // Rather than delete a clause the business may genuinely intend to
        // enforce, whether it is in force is now the admin's decision. OFF by
        // default: a policy nobody has switched on should not be announced.
        //
        // Enabling it states the policy. It does NOT deactivate anyone
        // automatically — acting on a default stays a human decision, taken in
        // User Management. If that is ever automated, this is the flag it
        // should read.
        $deactivationClause = ((new \App\Models\SettingModel())
            ->getSetting('deactivation_policy_enabled') === 'true')
            ? 'Under the payment terms you accepted, continued default may lead to your '
              . 'account being deactivated and amounts paid being forfeited. '
            : '';


        $today    = strtotime('today');
        $todayKey = date('Y-m-d', $today);
        $stats    = [
            'scanned'         => count($upcoming),
            'reminders'       => 0,
            'penalties'       => 0,
            'blocked_notices' => 0,
            'tds_reminders'   => 0,
            'skipped_dedup'   => 0,
        ];

        // Day-bucket spec — keys are "days until due" (positive integer).
        $reminderStages = [
            15 => ['label' => '-15d', 'severity' => 'info',    'lead' => 'in 15 days'],
            10 => ['label' => '-10d', 'severity' => 'info',    'lead' => 'in 10 days'],
             5 => ['label' => '-5d',  'severity' => 'warning', 'lead' => 'in 5 days'],
             2 => ['label' => '-2d',  'severity' => 'warning', 'lead' => 'in 2 days'],
             1 => ['label' => '-1d',  'severity' => 'warning', 'lead' => 'tomorrow'],
             0 => ['label' => '0d',   'severity' => 'danger',  'lead' => 'today'],
        ];

        foreach ($upcoming as $row) {
            $userId    = (int) $row['user_id'];
            $saleId    = (string) $row['sale_id'];
            $dueDate   = (string) $row['due_date'];
            $daysUntil = (int) $row['days_until_due'];
            $amount    = (float) $row['amount_due'];
            $planLabel = (string) $row['plan_label'];
            $isTds     = !empty($row['is_tds_residual']);

            if ($isTds) {
                $key = "tds:{$saleId}:{$todayKey}";
                $ins = $notificationModel->notifyOnce($userId, [
                    'title'    => 'TDS Submission Pending',
                    'body'     => "Your Net Investment for {$saleId} is fully paid. ₹" . number_format((int) round($amount)) .
                                  " of TDS (1% self-assessment) remains to be submitted to the tax authority. " .
                                  "Please submit your challan and notify us via your profile.",
                    'kind'     => 'tds_reminder',
                    'project_id' => (int) ($row['project_id'] ?? 0),
                    'severity' => 'info',
                    'link'     => site_url('profile#tds-submit'),
                ], $key);
                if ($ins === false) $stats['skipped_dedup']++;
                else                $stats['tds_reminders']++;
                continue;
            }

            if ($daysUntil >= 0 && isset($reminderStages[$daysUntil])) {
                $stage = $reminderStages[$daysUntil];
                $key   = "remind:{$saleId}:{$stage['label']}:{$todayKey}";
                $ins = $notificationModel->notifyOnce($userId, [
                    'title'    => "Payment due {$stage['lead']}: ₹" . number_format((int) round($amount)),
                    'body'     => "Your {$planLabel} instalment for Sale ID {$saleId} (₹" .
                                  number_format((int) round($amount)) . ") is due on " .
                                  date('d M Y', strtotime($dueDate)) . " ({$stage['lead']}). " .
                                  ($daysUntil === 0 ? "Please complete payment today to avoid penalty charges."
                                                    : "Please plan to complete the payment on or before the due date."),
                    'kind'     => 'payment_reminder',
                    'project_id' => (int) ($row['project_id'] ?? 0),
                    'severity' => $stage['severity'],
                    'link'     => site_url('payments/pay-now/' . rawurlencode($saleId)),
                ], $key);
                if ($ins === false) $stats['skipped_dedup']++;
                else                $stats['reminders']++;
                continue;
            }

            if ($daysUntil >= -14 && $daysUntil <= -1) {
                $overdueDays = abs($daysUntil);
                $penaltyAmt  = round($amount * 0.01 * $overdueDays, 2);
                $key = "penalty:{$saleId}:{$todayKey}";
                $ins = $notificationModel->notifyOnce($userId, [
                    'title'    => "⚠ Payment overdue — penalty active",
                    'body'     => "Your instalment of ₹" . number_format((int) round($amount)) .
                                  " for Sale ID {$saleId} was due " . date('d M Y', strtotime($dueDate)) .
                                  " ({$overdueDays} day" . ($overdueDays === 1 ? '' : 's') . " overdue). " .
                                  "A penalty of 1% per day (currently ₹" .
                                  number_format((int) round($penaltyAmt)) . ") is accruing. " .
                                  "The penalty keeps accruing daily until the balance is cleared. " . $deactivationClause,
                    'kind'     => 'payment_penalty',
                    'project_id' => (int) ($row['project_id'] ?? 0),
                    'severity' => 'warning',
                    'link'     => site_url('payments/pay-now/' . rawurlencode($saleId)),
                ], $key);
                if ($ins === false) $stats['skipped_dedup']++;
                else                $stats['penalties']++;
                continue;
            }

            if ($daysUntil <= -15) {
                $key = "blocked:{$saleId}";  // ONE-TIME notice; no day-bucket
                $ins = $notificationModel->notifyOnce($userId, [
                    'title'    => 'Payment seriously overdue',
                    'body'     => "Your instalment for Sale ID {$saleId} has been unpaid for 15+ days. " .
                                  "A penalty of 1% per day is accruing on the outstanding principal and continues " .
                                  "until the balance is cleared. " . $deactivationClause .
                                  "Please clear the balance, or contact support to arrange a schedule or if " .
                                  "you believe this is in error.",
                    'kind'     => 'payment_blocked',
                    'project_id' => (int) ($row['project_id'] ?? 0),
                    'severity' => 'danger',
                    'link'     => site_url('payments/pay-now/' . rawurlencode($saleId)),
                ], $key);
                if ($ins === false) $stats['skipped_dedup']++;
                else                $stats['blocked_notices']++;
            }
        }

        // ── Summary ─────────────────────────────────────────────────────────
        CLI::newLine();
        CLI::write('═══════════════════════════════════════════════', 'green');
        CLI::write(' Daily Notification Reminders — ' . $todayKey, 'green');
        CLI::write('═══════════════════════════════════════════════', 'green');
        CLI::write(' Open-balance rows scanned : ' . str_pad((string)$stats['scanned'],         4, ' ', STR_PAD_LEFT));
        CLI::write(' Pre-due reminders sent    : ' . str_pad((string)$stats['reminders'],       4, ' ', STR_PAD_LEFT));
        CLI::write(' Penalty reminders sent    : ' . str_pad((string)$stats['penalties'],       4, ' ', STR_PAD_LEFT));
        CLI::write(' TDS reminders sent        : ' . str_pad((string)$stats['tds_reminders'],   4, ' ', STR_PAD_LEFT));
        CLI::write(' Account-block notices     : ' . str_pad((string)$stats['blocked_notices'], 4, ' ', STR_PAD_LEFT));
        CLI::write(' Skipped (already sent)    : ' . str_pad((string)$stats['skipped_dedup'],   4, ' ', STR_PAD_LEFT), 'yellow');
        CLI::write('═══════════════════════════════════════════════', 'green');

        return 0;
    }
}