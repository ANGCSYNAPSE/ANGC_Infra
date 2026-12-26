<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\NotificationModel;
use App\Models\UserModel;
use App\Models\PaymentModel;
use App\Services\EmailService;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * NotificationController — all in-app notification endpoints.
 *
 *  Admin-facing
 *  ─────────────
 *    GET  /admin/notifications              → composer UI + sent log
 *    POST /admin/notifications/send         → create + fan out
 *    GET  /admin/notifications/preview      → resolve target → count + sample
 *    GET  /admin/notifications/sent         → JSON sent history
 *
 *  User-facing
 *  ─────────────
 *    GET  /notifications                    → full list page
 *    GET  /notifications/feed               → JSON for topbar dropdown
 *    GET  /notifications/unreadCount        → JSON {count}
 *    POST /notifications/markRead/(:num)    → mark one read
 *    POST /notifications/markAllRead        → mark all read
 *
 *  Cron-only (token-authenticated, NOT session-authenticated)
 *  ─────────────
 *    GET  /cron/notifications/dailyReminders?token=XXX
 *
 *  ⚠ The cron endpoint never relies on session. It's authorised by a
 *    shared secret in app/Config/Cron.php (or env). Anybody hitting it
 *    without the right token gets 403, regardless of login state.
 */
class NotificationController extends BaseController
{
    protected $notificationModel;
    protected $userModel;
    protected $paymentModel;
    protected $emailService;

    /**
     * Shared secret for cron auth. In production, put this in .env
     * (NOTIFICATION_CRON_TOKEN) and read via env(). The fallback is a
     * loud placeholder so a misconfigured deploy refuses to run.
     */
    private const CRON_TOKEN_FALLBACK = 'CHANGE_ME_BEFORE_DEPLOY';

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
        $this->userModel         = new UserModel();
        $this->paymentModel      = new PaymentModel();
        $this->emailService      = new EmailService();
    }

    // ════════════════════════════════════════════════════════════════════════
    // ADMIN — composer + send
    // ════════════════════════════════════════════════════════════════════════

    /**
     * GET /admin/notifications
     * Renders the composer page. Lists recent sends + counts.
     */
    public function adminIndex()
    {
        if (!$this->requireAdmin()) {
            return redirect()->to('/dashboard')->with('error', 'Unauthorized.');
        }

        $db = \Config\Database::connect();
        $recentSends = $db->table('notification_sends')
                          ->orderBy('id', 'DESC')
                          ->limit(20)
                          ->get()->getResultArray();

        // Pre-fetch counts for each group target so the picker shows useful
        // hints ("Payments due — 47 users", "All users — 312 users").
        $groupCounts = [
            'payments_due'     => count($this->notificationModel->resolveTargets(['type' => 'group', 'group' => 'payments_due'])),
            'unverified'       => count($this->notificationModel->resolveTargets(['type' => 'group', 'group' => 'unverified'])),
            'verified'         => count($this->notificationModel->resolveTargets(['type' => 'group', 'group' => 'verified'])),
            'brokers'          => count($this->notificationModel->resolveTargets(['type' => 'group', 'group' => 'brokers'])),
            'all'              => count($this->notificationModel->resolveTargets(['type' => 'all'])),
        ];

        return view('admin/notifications_admin', [
            'recentSends' => $recentSends,
            'groupCounts' => $groupCounts,
        ]);
    }

    /**
     * POST /admin/notifications/send
     * Creates a notification_sends log row, fans out to notifications, and
     * (optionally) emails. Returns JSON summary.
     */
    public function send()
    {
        if (!$this->requireAdmin()) {
            return $this->fail('Not authenticated.');
        }

        $post = $this->request->getPost();

        // ── Validation ──────────────────────────────────────────────────────
        $title   = trim((string) ($post['title'] ?? ''));
        $body    = trim((string) ($post['body']  ?? ''));
        $tType   = (string) ($post['target_type'] ?? '');
        $tParam  = trim((string) ($post['target_param'] ?? ''));
        $severity= (string) ($post['severity'] ?? 'info');
        $link    = trim((string) ($post['link'] ?? ''));
        $sendEmail = (int) ($post['send_email'] ?? 0) === 1;

        if ($title === '' || mb_strlen($title) > 160) {
            return $this->json([
                'success' => false,
                'message' => 'Title is required (max 160 chars).',
            ], 422);
        }
        if ($body === '' || mb_strlen($body) > 5000) {
            return $this->json([
                'success' => false,
                'message' => 'Message body is required (max 5000 chars).',
            ], 422);
        }
        if (!in_array($severity, ['info','success','warning','danger'], true)) {
            $severity = 'info';
        }
        if (!in_array($tType, ['single','group','all'], true)) {
            return $this->json([
                'success' => false,
                'message' => 'Invalid target type.',
            ], 422);
        }

        

        // ── Resolve recipients ──────────────────────────────────────────────
        $target = ['type' => $tType];
        if ($tType === 'single') {
            $uid = (int) $tParam;
            if ($uid <= 0) {
                return $this->json([
                    'success' => false,
                    'message' => 'Please pick a user.',
                ], 422);
            }
            $target['user_id'] = $uid;
        } elseif ($tType === 'group') {
            $target['group'] = $tParam;
        }

        $userIds = $this->notificationModel->resolveTargets($target);
        if (empty($userIds)) {
            return $this->json([
                'success' => false,
                'message' => 'No users matched the selected target.',
            ], 422);
        }

        $adminId = (int) session()->get('user_id');

        // ── Fan out (in-app) ────────────────────────────────────────────────
        // Manual sends have NO dedup_key — each press of "Send" is a distinct
        // event. If the admin sends the same text twice, both arrive.
        // An admin broadcast may optionally be about one project ("all HYBRID
        // FARMIN buyers"). Absent, it stays company-wide and carries no project.
        $broadcastProjectId   = (int) ($this->request->getPost('project_id') ?: 0);
        $broadcastProjectName = '';
        if ($broadcastProjectId > 0) {
            $broadcastProjectName = (string) ((new \App\Models\ProjectModel())
                ->find($broadcastProjectId)['project_name'] ?? '');
            if ($broadcastProjectName === '') {
                $broadcastProjectId = 0;   // unknown id — treat as company-wide
            }
        }

        $inserted = $this->notificationModel->fanOutToUsers($userIds, [
            'title'      => $title,
            'body'       => $body,
            'kind'       => 'manual_admin',
            'project_id' => $broadcastProjectId,
            'severity'   => $severity,
            'link'       => $link ?: null,
            'created_by' => $adminId,
        ]);

        // ── Email (best-effort, never fail the send on email error) ─────────
        $emailedCount = 0;
        if ($sendEmail) {
            // Pull email addresses in batch (avoids N+1)
            $db = \Config\Database::connect();
            $userRows = $db->table('users')
                           ->select('id, first_name, last_name, email')
                           ->whereIn('id', $userIds)
                           ->get()->getResultArray();

            foreach ($userRows as $u) {
                if (empty($u['email'])) continue;
                try {
                    $ok = $this->emailService->sendNotificationEmail(
                        (string) $u['email'],
                        trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? '')) ?: 'User',
                        $title,
                        $body,
                        $severity,
                        $link,
                        $broadcastProjectName
                    );
                    if ($ok) $emailedCount++;
                } catch (\Throwable $e) {
                    // Per-user email failure is logged inside EmailService;
                    // here we just continue to the next recipient.
                    log_message('error', 'notif email exception u=' . $u['id'] . ': ' . $e->getMessage());
                }
            }
        }

        // ── Log the send ────────────────────────────────────────────────────
        $db = \Config\Database::connect();
        $db->table('notification_sends')->insert([
            'title'           => $title,
            'body'            => $body,
            'target_type'     => $tType,
            'target_param'    => $tParam,
            'severity'        => $severity,
            'link'            => $link ?: null,
            'send_email'      => $sendEmail ? 1 : 0,
            'recipient_count' => $inserted,
            'email_count'     => $emailedCount,
            'created_by'      => $adminId,
        ]);

        return $this->json([
            'success'         => true,
            'message'         => 'Notification sent.',
            'recipient_count' => $inserted,
            'targeted_count'  => count($userIds),
            'email_count'     => $emailedCount,
            'csrf_hash'       => csrf_hash(),
        ]);
    }

    /**
     * GET /admin/notifications/preview?target_type=group&target_param=payments_due
     * Returns a quick count of who would receive (no rows inserted).
     */
    public function preview()
    {
        if (!$this->requireAdmin()) {
            return $this->fail('Not authenticated.');
        }

        $tType  = (string) ($this->request->getGet('target_type') ?? '');
        $tParam = trim((string) ($this->request->getGet('target_param') ?? ''));

        $target = ['type' => $tType];
        if ($tType === 'single') $target['user_id'] = (int) $tParam;
        if ($tType === 'group')  $target['group']   = $tParam;

        $ids = $this->notificationModel->resolveTargets($target);

        // Sample up to 5 names for confirmation
        $sample = [];
        if (!empty($ids)) {
            $db = \Config\Database::connect();
            $rows = $db->table('users')
                       ->select('first_name, last_name, email')
                       ->whereIn('id', array_slice($ids, 0, 5))
                       ->get()->getResultArray();
            foreach ($rows as $r) {
                $sample[] = trim(($r['first_name'] ?? '') . ' ' . ($r['last_name'] ?? '')) . ' <' . $r['email'] . '>';
            }
        }

        return $this->json([
            'success' => true,
            'count'   => count($ids),
            'sample'  => $sample,
        ]);
    }

    // ════════════════════════════════════════════════════════════════════════
    // USER — feed + mark-read
    // ════════════════════════════════════════════════════════════════════════

    public function userIndex()
    {
        if (!session()->get('user_id')) {
            return redirect()->to('/login');
        }
        $uid     = (int) session()->get('user_id');
        $page    = max(1, (int) $this->request->getGet('page'));
        $perPage = 20;
        $total   = $this->notificationModel->countForUser($uid);
        $feed    = $this->notificationModel->feedForUser($uid, $perPage, false, ($page - 1) * $perPage);
        return view('notifications/notifications_index', [
            'feed'       => $feed,
            'page'       => $page,
            'perPage'    => $perPage,
            'total'      => $total,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ]);
    }

    public function feed()
    {
        if (!session()->get('user_id')) {
            return $this->fail('Not authenticated.');
        }
        // The bell dropdown fetches this via AJAX and expects clean JSON back.
        // Any uncaught error here (a PHP warning promoted to an exception in
        // dev, a bad row) used to leak an HTML error page into the response,
        // which fetch().json() can't parse — the dropdown just showed
        // "Couldn't load" with no way to tell why. Catch and log instead.
        try {
            $uid  = (int) session()->get('user_id');
            $page = max(1, (int) $this->request->getGet('page'));
            $perPage = min(100, max(1, (int) $this->request->getGet('per_page') ?: 10));
            // forDropdown=true → hide read items older than 30 days
            $feed = $this->notificationModel->feedForUser($uid, $perPage, true, ($page - 1) * $perPage);
            $total = $this->notificationModel->countForUser($uid);
            return $this->json([
                'success'      => true,
                'feed'         => $feed,
                'unread_count' => $this->notificationModel->unreadCount($uid),
                'pagination'   => ['page' => $page, 'per_page' => $perPage, 'total' => $total, 'total_pages' => max(1, (int) ceil($total / $perPage))],
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'NotificationController::feed failed: ' . $e->getMessage());
            return $this->json(['success' => false, 'message' => 'Could not load notifications.'], 500);
        }
    }

    /**
     * Live sidebar counts. Every member gets unread payment / withdrawal
     * notice counts; staff additionally get their work-queue counts.
     */
    public function navCounts()
    {
        $uid = (int) session()->get('user_id');
        if ($uid <= 0) {
            return $this->json(['success' => false], 401);
        }
        $role    = (int) session()->get('role_id');
        $isAdmin = (bool) session()->get('isAdmin');
        $db  = \Config\Database::connect();
        $out = [
            'success'        => true,
            'my_payments'    => $this->notificationModel->unreadCountByKind($uid, 'payment'),
            'my_withdrawals' => $this->notificationModel->unreadCountByKind($uid, 'withdrawal'),
        ];
        // Fingerprint of everything an admin can switch for this member (type, sub-broker,
        // powers, status). When it changes the topbar swaps in the affected areas of the open page.
        $me = $db->table('users')->where('id', $uid)->get()->getRowArray() ?? [];
        $mine = array_intersect_key($me, array_flip([
            'role_id', 'status', 'verified', 'rank_id', 'broker_investor', 'user_kind', 'is_sub_broker',
            'can_promote_sub_broker', 'can_pay_with_income', 'can_upgrade_rank', 'broker_url_enabled',
            'can_create_creditnote', 'active_credit_note', 'is_partial_pay_allowed', 'set_partial_payment',
            'refund_request_enabled', 'online_kyc_enabled',
        ]));
        // their direct team (joins, payments, sub-broker changes), so a broker's team screens follow too
        $team = empty($me['ref_code']) ? [] : $db->query(
            'SELECT COUNT(*) n, COALESCE(SUM(CRC32(CONCAT_WS(":", id, verified, status, is_sub_broker, broker_investor, total_purchase_value, rank_id))), 0) c
               FROM users WHERE sponsor_id = ?', [$me['ref_code']]
        )->getRowArray();
        $out['access'] = md5(json_encode([$mine, $team]));
        if ($isAdmin) {
            $out['stage_a'] = (int) $db->table('payments')->where('status', 'New')->countAllResults();
            $out['stage_b'] = (int) $db->table('payments')->where('status', 'AVerified')->countAllResults();
            try {
                $out['refunds'] = (int) $db->table('refunds')->whereIn('status', ['pending', 'processing'])->countAllResults();
            } catch (\Throwable $e) {
                // refunds table absent on an older schema: no badge rather than a broken poll
            }
        }
        if ($isAdmin || in_array($role, [8, 9], true)) {
            $out['wd_pending']  = (int) $db->table('withdrawals')->where('status', 'pending')->countAllResults();
            $out['wd_approved'] = (int) $db->table('withdrawals')->where('status', 'processing')->countAllResults();
        }
        return $this->json($out);
    }

    public function unreadCount()
    {
        if (!session()->get('user_id')) {
            return $this->json(['count' => 0]);
        }
        try {
            $uid = (int) session()->get('user_id');
            return $this->json([
                'count' => $this->notificationModel->unreadCount($uid),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'NotificationController::unreadCount failed: ' . $e->getMessage());
            return $this->json(['count' => 0]);
        }
    }

    public function markRead($id)
    {
        if (!session()->get('user_id')) {
            return $this->fail('Not authenticated.');
        }
        $uid = (int) session()->get('user_id');
        $ok  = $this->notificationModel->markRead($uid, (int) $id);
        return $this->json([
            'success'      => $ok,
            'unread_count' => $this->notificationModel->unreadCount($uid),
            'csrf_hash'    => csrf_hash(),
        ]);
    }

    public function markAllRead()
    {
        if (!session()->get('user_id')) {
            return $this->fail('Not authenticated.');
        }
        $uid     = (int) session()->get('user_id');
        $updated = $this->notificationModel->markAllRead($uid);
        return $this->json([
            'success'   => true,
            'updated'   => $updated,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /** DELETE /notifications/{id} — a member may dismiss only their own row. */
    public function destroy($id)
    {
        if (!session()->get('user_id')) return $this->fail('Not authenticated.');
        $uid = (int) session()->get('user_id');
        $ok  = $this->notificationModel->deleteForUser($uid, (int) $id);
        return $this->json([
            'success'      => $ok,
            'unread_count' => $this->notificationModel->unreadCount($uid),
            'csrf_hash'    => csrf_hash(),
        ], $ok ? 200 : 404);
    }

    /**
     * Authenticated Server-Sent Events stream. This is real-time push over one
     * HTTP connection and needs no third-party key. It reconnects automatically
     * in browsers; a future WebSocket gateway can consume the same notification
     * rows without changing the API contract.
     */
    public function stream()
    {
        if (!session()->get('user_id')) {
            return $this->response->setStatusCode(401)->setJSON(['message' => 'Not authenticated.']);
        }
        $uid = (int) session()->get('user_id');
        session()->close(); // do not lock the member's browser session for 25 seconds

        // ── Where to start ───────────────────────────────────────────────
        // The stream deliberately ends after 25 seconds and the browser's
        // EventSource reconnects on its own, sending the last `id:` it saw as
        // the Last-Event-ID header. That header was never read; only an
        // ?after_id= query parameter was, and the page never sends one. So
        // every connection began at id > 0 and replayed the user's OLDEST 25
        // notifications as brand-new live events — on every page load, and
        // again every 25 seconds. With staff now receiving a notification per
        // payment event, that would have been a toast storm.
        //
        // Resolution order: the header (a genuine reconnect), then the query
        // parameter (a client that tracks its own cursor), then — for a fresh
        // connection with no cursor at all — the user's CURRENT newest id, so
        // the stream is live from now and history stays in the feed where it
        // belongs.
        $lastEventId = (int) ($this->request->getHeaderLine('Last-Event-ID') ?: 0);
        $afterId     = max(0, (int) $this->request->getGet('after_id'), $lastEventId);
        if ($afterId === 0) {
            $afterId = $this->notificationModel->latestIdForUser($uid);
        }

        header('Content-Type: text/event-stream');
        header('Cache-Control: no-cache, no-store');
        header('X-Accel-Buffering: no');
        header('Connection: keep-alive');

        $until = time() + 25;
        while (time() < $until && !connection_aborted()) {
            $rows = $this->notificationModel->newerForUser($uid, $afterId);
            foreach ($rows as $row) {
                $afterId = max($afterId, (int) $row['id']);
                echo "event: notification\n";
                echo 'id: ' . $afterId . "\n";
                echo 'data: ' . json_encode($row, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n\n";
            }
            echo ": heartbeat\n\n";
            @ob_flush(); flush();
            sleep(1);
        }
        exit;
    }

    // ════════════════════════════════════════════════════════════════════════
    // CRON — auto reminders (token-authenticated)
    // ════════════════════════════════════════════════════════════════════════

    /**
     * GET /cron/notifications/dailyReminders?token=XXX
     *
     * Walks all open balances and inserts day-bucket reminders for each.
     * Idempotent — re-running it the same day is a no-op (dedup_key
     * = "remind:{sale_id}:{stage}:{YYYY-MM-DD}" UNIQUE per user).
     *
     * Stages emitted, relative to next-due-date (D):
     *   -15d, -10d, -5d, -2d, -1d, 0d   → kind=payment_reminder, severity=info/warning
     *   +1d…+15d                        → kind=payment_penalty,  severity=warning
     *   +15d                            → kind=payment_blocked,  severity=danger
     *
     * Run frequency: ONCE PER DAY (typically early morning, e.g. 6 AM IST).
     */
    public function cronDailyReminders()
    {
        // ── Token check (no session, this is called by cron, not a browser) ─
        $supplied = (string) $this->request->getGet('token');
        $expected = env('NOTIFICATION_CRON_TOKEN', self::CRON_TOKEN_FALLBACK);
        if ($supplied === '' || !hash_equals($expected, $supplied)) {
            return $this->json([
                'success' => false,
                'message' => 'Forbidden.',
            ], 403);
        }
        if ($expected === self::CRON_TOKEN_FALLBACK) {
            // Refuse to operate with the placeholder token in place.
            log_message('error', 'NOTIFICATION_CRON_TOKEN not configured; aborting cron run.');
            return $this->json([
                'success' => false,
                'message' => 'Cron token not configured. Set NOTIFICATION_CRON_TOKEN in .env.',
            ], 500);
        }

        // ── Fetch ALL upcoming-payment rows from a wide window (60 days)    ─
        // The model already produces the right shape; we just walk it.
        $upcoming = $this->paymentModel->getUpcomingInstalments(60);

        $today    = strtotime('today');
        $todayKey = date('Y-m-d', $today);
        $stats    = [
            'scanned'         => count($upcoming),
            'reminders'       => 0,
            'penalties'       => 0,
            'blocked_notices' => 0,
            'skipped_dedup'   => 0,
        ];

        // Map "days_until_due" → reminder spec
        // Keys: number of days before due (positive). For overdue (negative
        // days_until_due) we use the special branches below.
        $reminderStages = [
            15 => ['label' => '-15d', 'severity' => 'info',    'lead' => 'in 15 days'],
            10 => ['label' => '-10d', 'severity' => 'info',    'lead' => 'in 10 days'],
             5 => ['label' => '-5d',  'severity' => 'warning', 'lead' => 'in 5 days'],
             2 => ['label' => '-2d',  'severity' => 'warning', 'lead' => 'in 2 days'],
             1 => ['label' => '-1d',  'severity' => 'warning', 'lead' => 'tomorrow'],
             0 => ['label' => '0d',   'severity' => 'danger',  'lead' => 'today'],
        ];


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

        foreach ($upcoming as $row) {
            $userId    = (int) $row['user_id'];
            $saleId    = (string) $row['sale_id'];
            $dueDate   = (string) $row['due_date'];
            $daysUntil = (int) $row['days_until_due'];
            $amount    = (float) $row['amount_due'];
            $plan      = (string) $row['plan'];
            $planLabel = (string) $row['plan_label'];
            $isTds     = !empty($row['is_tds_residual']);

            // TDS residuals get their own dedicated reminder kind regardless
            // of day-bucket — we don't want to call the user "in 5 days for
            // your payment" when they actually owe their TDS, not a payment.
            if ($isTds) {
                $key = "tds:{$saleId}:{$todayKey}";
                $inserted = $this->notificationModel->notifyOnce($userId, [
                    'title'    => 'TDS Submission Pending',
                    'body'     => "Your Net Investment for {$saleId} is fully paid. ₹" . number_format((int) round($amount)) .
                                  " of TDS (1% self-assessment) remains to be submitted to the tax authority. Please submit your challan and notify us via your profile.",
                    'kind'     => 'tds_reminder',
                    'project_id' => (int) ($row['project_id'] ?? 0),
                    'severity' => 'info',
                    'link'     => site_url('profile#tds-submit'),
                ], $key);
                if ($inserted === false) $stats['skipped_dedup']++;
                else                     $stats['reminders']++;
                continue;
            }

            // Pre-due day-bucket reminders
            if ($daysUntil >= 0 && isset($reminderStages[$daysUntil])) {
                $stage = $reminderStages[$daysUntil];
                $key   = "remind:{$saleId}:{$stage['label']}:{$todayKey}";
                $inserted = $this->notificationModel->notifyOnce($userId, [
                    'title'    => "Payment due {$stage['lead']}: ₹" . number_format((int) round($amount)),
                    'body'     => "Your {$planLabel} instalment for Sale ID {$saleId} (₹" . number_format((int) round($amount)) .
                                  ") is due on " . date('d M Y', strtotime($dueDate)) . " ({$stage['lead']}). " .
                                  ($daysUntil === 0 ? "Please complete payment today to avoid penalty charges."
                                                    : "Please plan to complete the payment on or before the due date."),
                    'kind'     => 'payment_reminder',
                    'project_id' => (int) ($row['project_id'] ?? 0),
                    'severity' => $stage['severity'],
                    'link'     => site_url('payments/pay-now/' . rawurlencode($saleId)),
                ], $key);
                if ($inserted === false) $stats['skipped_dedup']++;
                else                     $stats['reminders']++;
                continue;
            }

            // Penalty period: 1 to 14 days overdue → 1%/day reminder
            if ($daysUntil >= -14 && $daysUntil <= -1) {
                $overdueDays = abs($daysUntil);
                $penaltyAmt  = round($amount * 0.01 * $overdueDays, 2);
                $key = "penalty:{$saleId}:{$todayKey}";
                $inserted = $this->notificationModel->notifyOnce($userId, [
                    'title'    => "⚠ Payment overdue — penalty active",
                    'body'     => "Your instalment of ₹" . number_format((int) round($amount)) .
                                  " for Sale ID {$saleId} was due " . date('d M Y', strtotime($dueDate)) .
                                  " ({$overdueDays} day" . ($overdueDays === 1 ? '' : 's') . " overdue). " .
                                  "A penalty of 1% per day (currently ₹" . number_format((int) round($penaltyAmt)) . ") is accruing. " .
                                  "The penalty keeps accruing daily until the balance is cleared. " . $deactivationClause,
                    'kind'     => 'payment_penalty',
                    'project_id' => (int) ($row['project_id'] ?? 0),
                    'severity' => 'warning',
                    'link'     => site_url('payments/pay-now/' . rawurlencode($saleId)),
                ], $key);
                if ($inserted === false) $stats['skipped_dedup']++;
                else                     $stats['penalties']++;
                continue;
            }

            // 15+ days overdue → account-block notice. We don't actually
            // block the account here — that's a separate operations decision
            // — but we tell the user it's about to happen / has happened.
            if ($daysUntil <= -15) {
                $key = "blocked:{$saleId}";  // ONE-TIME notice; no day-bucket
                $inserted = $this->notificationModel->notifyOnce($userId, [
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
                if ($inserted === false) $stats['skipped_dedup']++;
                else                     $stats['blocked_notices']++;
            }
        }

        return $this->json([
            'success' => true,
            'date'    => $todayKey,
            'stats'   => $stats,
        ]);
    }

    // ════════════════════════════════════════════════════════════════════════
    // HELPERS
    // ════════════════════════════════════════════════════════════════════════

    private function requireAdmin(): bool
    {
        if (!session()->get('email')) return false;
        return strtolower((string) session()->get('role_name')) === 'admin';
    }

    /**
     * Return a JSON response. Wraps $this->response->setJSON() so we don't
     * depend on ResourceController being the parent (the project's
     * BaseController extends plain Controller, not ResourceController, so
     * the inherited `respond()` method is unavailable).
     */
    private function json(array $body, int $status = 200)
    {
        return $this->response
            ->setStatusCode($status)
            ->setContentType('application/json')
            ->setJSON($body);
    }

    /**
     * Short helper for the common "unauthorised" path.
     */
    private function fail(string $message = 'Unauthorized.', int $status = 401)
    {
        return $this->json(['success' => false, 'message' => $message], $status);
    }
}
