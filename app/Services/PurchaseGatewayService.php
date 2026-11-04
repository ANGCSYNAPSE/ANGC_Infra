<?php // app/Services/PurchaseGatewayService.php

namespace App\Services;

use App\Models\PaymentModel;
use App\Models\UserModel;
use App\Models\ProjectModel;
use App\Models\RoiCodeModel;

/**
 * Initial-purchase Razorpay flow for the mobile API.
 *
 * This is an ADDITIVE PARALLEL of PaymentController::initiateGatewayPayment +
 * gatewayCallback — the web purchase path is left byte-for-byte untouched (per
 * the chosen approach). The server-authoritative money rules are replicated
 * faithfully here:
 *   • tier-aware gross (via the shared ProjectPricingService — same source the
 *     /projects endpoint uses, so the app's displayed price matches),
 *   • broker-registration fee + coupon cap, broker→investor credit + gating,
 *   • ROI plan-aware discount, TDS (informational), net-billed + balance,
 *   • dedup of stale pending rows, pending-row insert,
 *   • signature + captured-status verification on confirm.
 *
 * NOTE: because this duplicates web logic, any future change to the web pricing
 * rules must be mirrored here. (See the "Logic sharing" decision.)
 */
class PurchaseGatewayService
{
    private const DEFAULT_BROKER_REG_FEE = 5100;
    private const MAX_LOT = 10;

    private PaymentModel $payments;
    private UserModel $users;
    private ProjectModel $projects;
    private RoiCodeModel $roiCodes;
    private RazorpayService $rzp;
    private $db;

    public function __construct()
    {
        $this->payments = new PaymentModel();
        $this->users    = new UserModel();
        $this->projects = new ProjectModel();
        $this->roiCodes = new RoiCodeModel();
        $this->rzp      = new RazorpayService();
        $this->db       = \Config\Database::connect();
    }

    /** Convenience result helpers. */
    private function err(int $status, string $code, string $message, array $extra = []): array
    {
        return ['ok' => false, 'status' => $status, 'code' => $code, 'message' => $message, 'extra' => $extra];
    }
    private function okResult(array $data): array
    {
        return ['ok' => true, 'data' => $data];
    }

    public function isConfigured(): bool
    {
        return $this->rzp->isConfigured();
    }

    /**
     * Validate the purchase, create the Razorpay order, insert the pending row.
     *
     * @param array $user  authenticated user row
     * @param array $in    client inputs (project_id, sold_units, amount, plan,
     *                      unit_cost, roi_code, coupon_amount, is_registration,
     *                      brokerorinvestor, upgradeToInvestor, apinv, notes)
     */
    /**
     * Shared validation + server-authoritative pricing for a purchase. Returns
     * ['ok'=>true,'data'=>[...computed...]] or an err(). Used by both the
     * gateway (buildOrder) and the manual (submitManual) flows.
     */
    private function price(array $user, array $in): array
    {
        $userId         = (int) $user['id'];
        $amount         = (int) ($in['amount'] ?? 0);
        $soldUnits      = (int) ($in['sold_units'] ?? 0);
        $projectId      = (int) ($in['project_id'] ?? 1);
        $isRegistration = (bool) ($in['is_registration'] ?? false);
        $boi            = (string) ($in['brokerorinvestor'] ?? 'Investor');
        $plan           = strtolower(trim((string) ($in['plan'] ?? 'part')));
        if (!in_array($plan, ['part', '90day', 'emi', 'broker', 'full'], true)) $plan = 'part';

        // Same purchase guard as the web gateway: real units and a known plan. The app does not
        // offer the staged plan, so it is never accepted here.
        $guardErr = PurchaseGuard::planError($plan === 'milestone' ? '' : $plan, $isRegistration, $soldUnits);
        if ($guardErr !== null) {
            return $this->err(422, 'invalid_purchase', $guardErr);
        }

        // ── Access gate: permitted to buy this project? ──────────────────────
        // Mirrors both web paths. Without it the mobile API would be a way
        // round the restriction entirely.
        if (!$isRegistration) {
            $accessBlock = (new \App\Services\ProjectAccessService())
                ->blockReason($userId, $projectId);
            if ($accessBlock !== null) {
                return $this->err(403, 'project_not_permitted', $accessBlock);
            }
        }

        // ── Pending-payment block (non-registration) ─────────────────────────
        // Project-scoped on both halves: this project's own rule, tested against
        // dues in this project only. Arrears elsewhere are not this project's
        // business (owner's decision, 2026-08-03). Must stay identical to
        // PaymentController::initiateGatewayPayment(), or the app and the web
        // site disagree about whether a purchase is allowed.
        if (!$isRegistration) {
            $projSettings = new \App\Services\ProjectSettingService();
            if ($projSettings->getBool('purchase_with_pending_payment', $projectId)) {
                $pending = $this->payments->getUserPendingPurchase($userId, $projectId);
                if ($pending && (float) $pending['balance'] > 0) {
                    return $this->err(409, 'pending_payment',
                        'You have a pending payment from a previous purchase. Please clear it before starting a new purchase.',
                        ['pending_sale' => $pending['sale_id']]);
                }
            }
        }

        if ($amount <= 0) {
            return $this->err(422, 'invalid_amount', 'Invalid payment amount.');
        }

        // A credit note is only ever applied after the server has validated its CODE (web: _validateCoupon).
        // The app sends a bare amount, which must never be trusted — it would let any member set their own
        // discount — so credit notes are not applied through the app until it sends a code.
        $coupon_amount       = 0.0;
        $roi_code            = trim((string) ($in['roi_code'] ?? ''));
        $roi_percent         = 0.0;
        $roi_discount_amount = 0.0;
        $authoritativeGross  = $amount; // default for registration

        // ── Broker registration: server-authoritative net ───────────────────
        if ($isRegistration) {
            $fee       = $this->brokerRegFee();
            $maxCoupon = max(0, $fee - 100);
            $authoritativeGross = $fee;
            $coupon_amount = min($coupon_amount, (float) $maxCoupon);
            $expectedNet   = max(100, $fee - (int) $coupon_amount);
            if ((int) $amount !== (int) $expectedNet) {
                $amount = $expectedNet; // force server value
            }
        }

        // ── Non-registration: tier-aware gross + inventory + price check ─────
        if (!$isRegistration && $soldUnits > 0) {
            $project = $this->projects->find($projectId);
            if (!$project) {
                return $this->err(404, 'project_not_found', 'Project not found. Please refresh and try again.');
            }
            $calc = (new ProjectPricingService($this->db))->calculate($project, (int) ($in['plot_id'] ?? 0));
            $unitsLeft = (int) ($calc['units_left_total'] ?? 0);
            if ($unitsLeft < $soldUnits) {
                return $this->err(409, 'insufficient_inventory',
                    'Only ' . $unitsLeft . ' unit(s) are available now. Please refresh and try again.',
                    ['units_left' => $unitsLeft, 'price_changed' => true]);
            }
            $serverUnitCost     = (float) $calc['current_value_raw'];
            $authoritativeGross = $serverUnitCost * $soldUnits;

            // Stale-tier guard: the price the app saw must match the live price.
            $clientUnitCost = (float) str_replace(',', '', (string) ($in['unit_cost'] ?? '0'));
            if ($clientUnitCost > 0 && abs($serverUnitCost - $clientUnitCost) > 1.00) {
                return $this->err(409, 'price_changed',
                    'The unit price has been updated since you loaded this page. Please refresh and try again.',
                    ['new_unit_price' => $serverUnitCost, 'old_unit_price' => $clientUnitCost, 'price_changed' => true]);
            }
        }

        // ── ROI discount (plan-aware) ────────────────────────────────────────
        if ($roi_code !== '') {
            $roiRecord = $this->roiCodes->where('code', strtoupper($roi_code))->where('is_active', 1)->first();
            // ROI codes are project-specific. Silently dropping the discount
            // (rather than failing the purchase) matches how an invalid code is
            // already handled on this path.
            if ($roiRecord && RoiCodeModel::projectBlockReason($roiRecord, $projectId ?: null) !== null) {
                $roiRecord = null;
            }
            if ($roiRecord) {
                $planForRoi = in_array($plan, ['part', '90day', 'emi'], true) ? $plan : 'part';
                $effectivePct        = RoiCodeModel::effectivePercentForPlan($roiRecord, $planForRoi);
                $roi_percent         = $effectivePct;
                $roi_discount_amount = $authoritativeGross * ($effectivePct / 100);
            } else {
                $roi_code = '';
            }
        }

        // The plan's own % off the total (Payment Plans › "% off"), added to any ROI code, as on the web.
        if (!$isRegistration) {
            $planPctOff = (new PlanCatalogueService())->purchasePercentOff(
                $projectId, $plan, (int) ($in['plot_id'] ?? 0), (int) ($in['house_type_id'] ?? 0)
            );
            $roi_percent         += $planPctOff;
            $roi_discount_amount += round($authoritativeGross * $planPctOff / 100, 2);
        }

        // ── Broker → Investor upgrade credit + gating ────────────────────────
        $isUpgradePurchase = ((string) ($in['upgradeToInvestor'] ?? '0') === '1') && !$isRegistration && $soldUnits > 0;
        $userIsBroker = (($user['broker_investor'] ?? '') === 'Broker');
        if ($isUpgradePurchase && $userIsBroker && !$this->hasApprovedBrokerRegistration($userId)) {
            return $this->err(422, 'registration_not_approved',
                'Your broker registration payment is not approved yet. Please complete and get it approved before purchasing a unit.');
        }
        $brokerCredit = $isUpgradePurchase ? $this->brokerRegistrationCredit($userId) : 0.0;

        // ── Net billed + TDS ─────────────────────────────────────────────────
        $netBilled = max(0, $authoritativeGross - $brokerCredit - $roi_discount_amount - $coupon_amount);
        $isFirstTimeBroker = ($boi === 'Broker' && $isRegistration);
        $tds_percentage    = ($isFirstTimeBroker || $isRegistration) ? 0.00 : 1.00;
        $tds_amount        = round($netBilled * ($tds_percentage / 100), 2);
        $calculated_balance = max(0, $netBilled - $amount);

        // Part / 90-day / Company Instl. have a fixed or bracketed first payment: charge the server's
        // figure, never the amount the app sent (a token amount would otherwise book inventory).
        if (!$isRegistration && in_array($plan, ['part', '90day', 'emi'], true)) {
            $catalogue     = new PlanCatalogueService();
            $floorKind     = $catalogue->planKindForPurchase($projectId, (int) ($in['plot_id'] ?? 0), (int) ($in['house_type_id'] ?? 0)) === 'shop' ? 'shop' : 'plot';
            $expectedToday = $catalogue->minimumFirstPayment($projectId, $plan, $soldUnits, $coupon_amount, $floorKind);   // shop plots: the Shop plans
            if ($expectedToday !== null) {
                $amount = (int) round($expectedToday);
                $calculated_balance = max(0, $netBilled - $amount);
            }
        }

        if ($amount < 1) {
            return $this->err(422, 'invalid_amount', 'Payment amount must be at least ₹1.00.');
        }

        // ── Full Payment: floor on the FIRST payment ─────────────────────────
        // Mirrors PaymentController::createPayment() and initiateGatewayPayment().
        // Units are booked when the first payment is approved, so a token amount
        // would otherwise hold a project's inventory. Floor is ₹91,000, or the
        // total when that is smaller, so a small purchase stays payable.
        if ($plan === 'full' && $netBilled > 0) {
            $fullFloor = min(\App\Controllers\PaymentController::FULL_PLAN_MIN_FIRST, $netBilled);
            if ($amount + 0.01 < $fullFloor) {
                return $this->err(422, 'below_full_plan_floor',
                    'The first payment on a Full Payment purchase must be at least ₹'
                    . number_format($fullFloor, 0) . '.',
                    ['minimum_first_payment' => $fullFloor]);
            }
        }

        return $this->okResult([
            'userId' => $userId, 'amount' => $amount, 'soldUnits' => $soldUnits,
            'projectId' => $projectId, 'isRegistration' => $isRegistration, 'boi' => $boi,
            'plan' => $plan, 'coupon_amount' => $coupon_amount, 'roi_code' => $roi_code,
            'roi_percent' => $roi_percent, 'roi_discount_amount' => $roi_discount_amount,
            'netBilled' => $netBilled, 'tds_percentage' => $tds_percentage,
            'tds_amount' => $tds_amount, 'calculated_balance' => $calculated_balance,
            'isUpgradePurchase' => $isUpgradePurchase,
        ]);
    }

    /**
     * Validate the purchase, create the Razorpay order, insert the pending row.
     */
    public function buildOrder(array $user, array $in): array
    {
        if (!$this->rzp->isConfigured()) {
            return $this->err(503, 'gateway_unconfigured', 'The payment gateway is not configured.');
        }
        $p = $this->price($user, $in);
        if (!$p['ok']) return $p;
        $d = $p['data'];

        $userId = $d['userId']; $amount = $d['amount']; $soldUnits = $d['soldUnits'];
        $projectId = $d['projectId']; $isRegistration = $d['isRegistration']; $boi = $d['boi'];
        $plan = $d['plan']; $coupon_amount = $d['coupon_amount']; $roi_code = $d['roi_code'];
        $roi_percent = $d['roi_percent']; $roi_discount_amount = $d['roi_discount_amount'];
        $netBilled = $d['netBilled']; $tds_percentage = $d['tds_percentage'];
        $tds_amount = $d['tds_amount']; $calculated_balance = $d['calculated_balance'];

        // ── Create the Razorpay order ────────────────────────────────────────
        $receipt = 'NG-' . $userId . '-' . time();
        $notes = [
            'user_id'           => (string) $userId,
            'sold_units'        => (string) $soldUnits,
            'project_id'        => (string) $projectId,
            'is_registration'   => $isRegistration ? '1' : '0',
            'broker_investor'   => $boi,
            'upgradeToInvestor' => (string) ($in['upgradeToInvestor'] ?? '0'),
            'apinv'             => (string) ($in['apinv'] ?? '0'),
            'roi_code'          => $roi_code,
            'roi_discount'      => (string) $roi_discount_amount,
            'coupon_amount'     => (string) $coupon_amount,
            'plan'              => $plan,
            'humanNotes'        => substr((string) ($in['notes'] ?? ''), 0, 256),
        ];
        $res = $this->rzp->createOrder($amount * 100, $receipt, $notes);
        if (!$res['ok'] || empty($res['order']['id'])) {
            return $this->err(502, 'gateway_error', 'Could not reach the payment gateway. Please try again.');
        }
        $orderId = $res['order']['id'];

        // ── Dedup stale pending rows (this user + project, gateway, order_ ref)
        $stale = $this->payments
            ->where('id_user', $userId)->where('project_id', $projectId)
            ->where('status', 'Pending')->where('payment_method', 'Payment Gateway')
            ->like('transaction_id', 'order_', 'after')->findAll();
        foreach ($stale as $s) {
            $this->payments->update($s['id'], [
                'status' => 'Abandoned',
                'notes'  => 'RZP_ABANDONED|superseded_by_order=' . $orderId . '|original=' . ($s['notes'] ?? ''),
            ]);
        }

        // ── Insert the pending row ───────────────────────────────────────────
        $saleId = $this->nextSaleId();
        $this->payments->insert([
            'sale_id'               => $saleId,
            'id_user'               => $userId,
            'project_id'            => $projectId,
            'transaction_id'        => $orderId,
            'amount_billed'         => $netBilled,
            'tds_percentage'        => $tds_percentage,
            'tds_amount'            => $tds_amount,
            'amount_paid'           => $amount,
            'sold_units'            => $soldUnits,
            'balance'               => $calculated_balance,
            'payment_method'        => 'Payment Gateway',
            'plan'                  => $plan,
            'broker_investor'       => $boi,
            'sponsor_id'            => $user['sponsor_id'] ?? '',
            'payment_date'          => date('Y-m-d H:i:s'),
            'notes'                 => 'RZP_PENDING|orderId=' . $orderId . '|receipt=' . $receipt . '|plan=' . $plan . ' [mobile]',
            'is_coupon'             => $coupon_amount > 0 ? '1' : '0',
            'coupon_applied_amount' => $coupon_amount,
            'roi_code'              => $roi_code,
            'roi_percent'           => $roi_percent,
            'roi_discount_amount'   => $roi_discount_amount,
            'status'                => 'Pending',
            'payment_pic'           => 'uploads/pg_pending.png',
        ]);

        return $this->okResult([
            'key_id'        => $this->rzp->keyId(),
            'order_id'      => $orderId,
            'amount'        => $amount * 100, // paise for the SDK
            'amount_rupees' => $amount,
            'currency'      => 'INR',
            'sale_id'       => $saleId,
            'net_billed'    => round($netBilled, 2),
            'balance'       => round($calculated_balance, 2),
            'tds_amount'    => $tds_amount,
            'description'   => $isRegistration
                                ? 'Broker Registration'
                                : ('Investment (' . $soldUnits . ' unit' . ($soldUnits === 1 ? '' : 's') . ')'),
            'prefill'       => [
                'name'    => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
                'email'   => $user['email']  ?? '',
                'contact' => $user['mobile'] ?? '',
            ],
        ]);
    }

    /**
     * Record a MANUAL initial purchase (Bank Transfer / UPI). Same validation
     * and server-authoritative pricing as the gateway flow, but instead of a
     * Razorpay order it inserts a 'New' row (awaiting admin verification) with
     * the user's transaction reference + uploaded receipt.
     *
     * @param array $opts {payment_method:'Bank Transfer'|'UPI', transaction_id, receipt_path, notes?}
     */
    public function submitManual(array $user, array $in, array $opts): array
    {
        $p = $this->price($user, $in);
        if (!$p['ok']) return $p;
        $d = $p['data'];

        $method = ($opts['payment_method'] ?? '') === 'UPI' ? 'UPI' : 'Bank Transfer';
        $saleId = $this->nextSaleId();

        $this->payments->insert([
            'sale_id'               => $saleId,
            'id_user'               => $d['userId'],
            'project_id'            => $d['projectId'],
            'transaction_id'        => (string) ($opts['transaction_id'] ?? ''),
            'amount_billed'         => $d['netBilled'],
            'tds_percentage'        => $d['tds_percentage'],
            'tds_amount'            => $d['tds_amount'],
            'amount_paid'           => $d['amount'],
            'sold_units'            => $d['soldUnits'],
            'balance'               => $d['calculated_balance'],
            'payment_method'        => $method,
            'plan'                  => $d['plan'],
            'broker_investor'       => $d['boi'],
            'sponsor_id'            => $user['sponsor_id'] ?? '',
            'payment_date'          => date('Y-m-d H:i:s'),
            'notes'                 => ($opts['notes'] ?? ('Payment via ' . $method)) . ' [mobile]',
            'is_coupon'             => $d['coupon_amount'] > 0 ? '1' : '0',
            'coupon_applied_amount' => $d['coupon_amount'],
            'roi_code'              => $d['roi_code'],
            'roi_percent'           => $d['roi_percent'],
            'roi_discount_amount'   => $d['roi_discount_amount'],
            'status'                => 'New', // awaiting admin verification
            'payment_pic'           => (string) ($opts['receipt_path'] ?? ''),
        ]);
        $paymentRow = [
            'id'             => (int) $this->payments->insertID(),
            'id_user'        => $d['userId'],
            'project_id'     => $d['projectId'],
            'sale_id'        => $saleId,
            'amount_paid'    => $d['amount'],
            'payment_method' => $method,
        ];

        // Advance the user's verified state (and broker→investor on upgrade).
        $udata = ['verified' => $this->resolveVerifiedAfterPayment($d['userId'])];
        if ($d['isUpgradePurchase']) {
            $udata['broker_investor']      = 'Investor';
            $udata['upgraded_from_broker'] = 1;
        }
        $this->users->update($d['userId'], $udata);

        // API manual purchases must have the same customer confirmation and
        // accounts-queue notification as browser-submitted purchases.
        (new PaymentNotifier())->submitted($paymentRow);
        try {
            (new EmailService())->sendPaymentAckEmail(
                (string) ($user['email'] ?? ''),
                (string) ($opts['transaction_id'] ?? ''),
                (string) $d['netBilled'],
                (string) $d['amount'],
                $method,
                trim((string) (($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))),
                (string) ($this->projects->find($d['projectId'])['project_name'] ?? '')
            );
        } catch (\Throwable $e) {
            log_message('error', '[API manual purchase] acknowledgement email failed: ' . $e->getMessage());
        }

        return $this->okResult([
            'sale_id'    => $saleId,
            'status'     => 'New',
            'net_billed' => round($d['netBilled'], 2),
            'balance'    => round($d['calculated_balance'], 2),
        ]);
    }

    /**
     * Verify a completed purchase and finalise the pending row.
     *
     * @param array $params {razorpay_order_id, razorpay_payment_id, razorpay_signature}
     * @param int   $expectedUserId  the authenticated user (ownership guard)
     */
    public function confirm(array $params, int $expectedUserId): array
    {
        $orderId   = trim((string) ($params['razorpay_order_id'] ?? ''));
        $paymentId = trim((string) ($params['razorpay_payment_id'] ?? ''));
        $signature = trim((string) ($params['razorpay_signature'] ?? ''));
        if ($orderId === '') {
            return $this->err(422, 'missing_params', 'razorpay_order_id is required.');
        }

        $payment = $this->payments->where('transaction_id', $orderId)->orderBy('id', 'DESC')->first();
        if (!$payment) {
            return $this->err(404, 'not_found', 'Payment reference not found. If money was deducted, contact support with order id ' . $orderId . '.');
        }
        if ((int) $payment['id_user'] !== $expectedUserId) {
            return $this->err(403, 'forbidden', 'This order does not belong to you.');
        }

        // Already finalised (e.g. webhook beat us to it) → treat as success.
        // 'AVerified' = advanced past 'New' into Stage B → also already-processed.
        if (in_array($payment['status'], ['New', 'AVerified', 'Approved'], true)) {
            return $this->okResult(['already_processed' => true, 'sale_id' => $payment['sale_id'], 'status' => $payment['status']]);
        }
        if ($payment['status'] === 'Rejected') {
            return $this->err(422, 'already_rejected', 'This payment was previously marked failed. Contact support with payment id ' . $paymentId . '.');
        }

        // Missing payment id / signature → failure.
        if ($paymentId === '' || $signature === '') {
            $this->payments->update($payment['id'], ['notes' => 'RZP_FAILED|reason=incomplete_callback', 'status' => 'Rejected']);
            return $this->err(422, 'payment_incomplete', 'Payment was not completed.');
        }

        // Signature check.
        if (!$this->rzp->verifySignature($orderId, $paymentId, $signature)) {
            $this->payments->update($payment['id'], ['notes' => 'RZP_FAILED|reason=signature_mismatch', 'status' => 'Rejected']);
            return $this->err(422, 'signature_mismatch', 'Payment verification failed (signature mismatch).');
        }

        // Captured-status verification (signature alone ≠ money moved).
        $rzpPayment = $this->rzp->fetchPayment($paymentId);
        $rzpStatus  = is_array($rzpPayment) ? ($rzpPayment['status'] ?? '') : '';
        if (!in_array($rzpStatus, ['captured', 'authorized'], true)) {
            // Leave Pending — a captured webhook may still arrive.
            return $this->err(402, 'not_captured',
                'We could not confirm your payment as completed' . ($rzpStatus ? ' (status: ' . $rzpStatus . ')' : '')
                . '. If money was deducted it will reconcile shortly, or contact support with payment id ' . $paymentId . '.');
        }

        // Success — preserve human notes for broker registration.
        $upgradeToInvestor = '0';
        $rzpOrder = $this->rzp->fetchOrder($orderId);
        if ($rzpOrder && isset($rzpOrder['notes']['upgradeToInvestor'])) {
            $upgradeToInvestor = (string) $rzpOrder['notes']['upgradeToInvestor'];
        }
        $existingPlan = strtolower((string) ($payment['plan'] ?? ''));
        if ($existingPlan === 'broker') {
            $brokerNote = (string) ($rzpOrder['notes']['humanNotes'] ?? 'Broker Registration');
            $finalNotes = $brokerNote . ' | RZP=' . $paymentId;
        } else {
            $finalNotes = 'RZP_SUCCESS|orderId=' . $orderId . '|paymentId=' . $paymentId . '|signature=' . $signature . ' [mobile]';
        }

        // balance is intentionally NOT touched — the pending row already holds
        // the correct remaining balance for part/90day/emi plans.
        $this->payments->update($payment['id'], [
            'transaction_id' => $paymentId,
            'notes'          => $finalNotes,
            'payment_method' => 'Payment Gateway',
            'status'         => 'New', // admin verification still required
            'payment_pic'    => 'uploads/pg_auto_confirmed.png',
        ]);

        // Update the user's verified state (and broker→investor on upgrade).
        $verifiedVal = $this->resolveVerifiedAfterPayment($expectedUserId);
        $udata = ['verified' => $verifiedVal];
        if ($upgradeToInvestor === '1') {
            $udata['broker_investor']      = 'Investor';
            $udata['upgraded_from_broker'] = 1;
        }
        $this->users->update($expectedUserId, $udata);

        (new PaymentNotifier())->submitted($payment + ['payment_method' => 'Payment Gateway']);

        // Ack email (best effort).
        try {
            $u = $this->users->find($expectedUserId);
            if ($u) {
                (new EmailService())->sendPaymentAckEmail(
                    $u['email'], $paymentId, $payment['amount_billed'], $payment['amount_paid'],
                    'Payment Gateway (Razorpay)', trim(($u['first_name'] ?? '') . ' ' . ($u['last_name'] ?? '')),
                    (string) ($this->projects->find((int) $payment['project_id'])['project_name'] ?? '')
                );
            }
        } catch (\Throwable $e) {
            log_message('error', '[API gatewayConfirm] ack email failed: ' . $e->getMessage());
        }

        return $this->okResult([
            'payment_id' => $paymentId,
            'sale_id'    => $payment['sale_id'],
            'status'     => 'New',
            'upgraded'   => $upgradeToInvestor === '1',
        ]);
    }

    // ── replicated web helpers (kept private; mirror PaymentController) ───────

    private function brokerRegFee(): int
    {
        $fee = self::DEFAULT_BROKER_REG_FEE;
        try {
            $row = $this->db->table('settings')->select('value')->where('key', 'broker_registration_fee')->get()->getRowArray();
            if ($row && is_numeric($row['value']) && (int) $row['value'] > 0) {
                $fee = (int) $row['value'];
            }
        } catch (\Throwable $e) {
            log_message('error', 'PurchaseGatewayService::brokerRegFee: ' . $e->getMessage());
        }
        return $fee;
    }

    private function getApprovedBrokerRegistration(int $userId): ?array
    {
        if ($userId <= 0) return null;
        $user = $this->db->table('users')->select('broker_investor, upgraded_from_broker')->where('id', $userId)->get()->getRowArray();
        if (!$user) return null;
        if (($user['broker_investor'] ?? '') === 'Investor') return null;
        if (!empty($user['upgraded_from_broker'])) return null;

        $row = $this->db->table('payments')->select('amount_paid')
            ->where('id_user', $userId)->where('plan', 'broker')->where('status', 'Approved')
            ->orderBy('id', 'ASC')->get()->getRowArray();
        if ($row) return $row;

        $legacy = $this->db->table('payments')->select('amount_paid')
            ->where('id_user', $userId)->where('sold_units', 0)->where('status', 'Approved')
            ->orderBy('id', 'ASC')->get()->getRowArray();
        return $legacy ?: null;
    }

    private function hasApprovedBrokerRegistration(int $userId): bool
    {
        return $this->getApprovedBrokerRegistration($userId) !== null;
    }

    private function brokerRegistrationCredit(int $userId): float
    {
        $row = $this->getApprovedBrokerRegistration($userId);
        return ($row && (float) $row['amount_paid'] > 0) ? (float) $row['amount_paid'] : 0.0;
    }

    private function resolveVerifiedAfterPayment(int $userId): string
    {
        $u = $this->db->table('users')->select('verified')->where('id', $userId)->get()->getRowArray();
        $current = (string) ($u['verified'] ?? '');
        return in_array($current, ['3', '11'], true) ? $current : '11';
    }

    private function nextSaleId(): string
    {
        $last = $this->payments->orderBy('id', 'DESC')->first();
        if (!$last) {
            return 'NG-A00001';
        }
        $parts   = explode('-', $last['sale_id']);
        $letter  = substr($parts[1], 0, 1);
        $numeric = intval(substr($parts[1], 1));
        if ($numeric >= 99999) {
            return sprintf('NG-%s%05d', chr(ord($letter) + 1), 1);
        }
        return sprintf('NG-%s%05d', $letter, $numeric + 1);
    }
}
