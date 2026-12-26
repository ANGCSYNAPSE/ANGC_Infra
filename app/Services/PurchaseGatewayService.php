<?php // app/Services/PurchaseGatewayService.php

namespace App\Services;

use App\Models\PaymentModel;
use App\Models\UserModel;
use App\Models\ProjectModel;
use App\Models\RoiCodeModel;
use App\Models\ProjectPlotModel;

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
        // The member's type comes from the account, never from the app.
        $boi            = ($user['broker_investor'] ?? '') === 'Broker' ? 'Broker' : 'Investor';
        if ($isRegistration) {
            if ($boi !== 'Broker') {
                return $this->err(403, 'not_a_broker', 'Only broker accounts can make a broker registration payment.');
            }
            $soldUnits = 0;   // a registration fee buys no units
            $projectId = 0;
        } elseif ($boi === 'Broker' && in_array((string) ($user['verified'] ?? '0'), ['0', '1', '2', '5'], true)) {
            return $this->err(403, 'profile_unverified', 'Please complete and verify your profile before making a purchase.');
        }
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

        // ── Same rules as the website: open project, a chosen plot, a plan that is offered ──
        if (!$isRegistration) {
            $project = $projectId > 0 ? $this->projects->find($projectId) : null;
            if (!$project) {
                return $this->err(404, 'project_not_found', 'Please select a valid project before continuing.');
            }
            $blocked = $this->projects->purchaseBlockReason($projectId);
            if ($blocked !== null) {
                return $this->err(409, 'project_closed', $blocked);
            }
            $plotId = (int) ($in['plot_id'] ?? 0);
            $plot   = $plotId > 0
                ? $this->db->table('project_plots')->select('id, house_type_id, plot_kind')->where('id', $plotId)->where('project_id', $projectId)->get()->getRowArray()
                : null;
            $kind    = PurchaseGuard::purchaseKind((array) $project, $plot, (int) ($in['house_type_id'] ?? 0));
            $problem = PurchaseGuard::plotError((array) $project, $plot)
                ?? PurchaseGuard::offeredPlanError($projectId, $plan, PurchaseGuard::planKind($kind, $plot, $projectId));
            if ($problem !== null) {
                return $this->err(422, 'invalid_purchase', $problem);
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

        // ── Code discount (plan-aware) ────────────────────────────────────────
        if ($roi_code !== '') {
            $roiRecord = $this->roiCodes->where('code', strtoupper($roi_code))->first();
            // Same rules as the web checkout: project, active, expiry, usage, minimum units.
            $roiWhy = $roiRecord
                ? RoiCodeModel::refusal($roiRecord, $projectId, $soldUnits, $isRegistration)
                : 'This Discount Code is invalid or does not exist.';
            if ($roiWhy !== null) {
                return $this->err(422, 'roi_refused', $roiWhy);
            }
            if ($roiRecord) {
                $planForRoi = in_array($plan, ['part', '90day', 'emi'], true) ? $plan : 'part';
                $effectivePct        = RoiCodeModel::effectivePercentForPlan($roiRecord, $planForRoi);
                $roi_percent         = $effectivePct;
                $roi_discount_amount = $authoritativeGross * ($effectivePct / 100);
            }
        }

        // The plan's own % off the total (Payment Plans › "% off"), added to any Discount code, as on the web.
        if (!$isRegistration) {
            $planPctOff = (new PlanCatalogueService())->purchasePercentOff(
                $projectId, $plan, (int) ($in['plot_id'] ?? 0), (int) ($in['house_type_id'] ?? 0)
            );
            $roi_percent         += $planPctOff;
            $roi_discount_amount += round($authoritativeGross * $planPctOff / 100, 2);
        }

        // Buying never changes a Broker's classification (that is an explicit admin action), same as the website.

        // ── Net billed + TDS ─────────────────────────────────────────────────
        $netBilled = max(0, $authoritativeGross - $roi_discount_amount - $coupon_amount);
        $isFirstTimeBroker = ($boi === 'Broker' && $isRegistration);
        $tds_percentage    = ($isFirstTimeBroker || $isRegistration) ? 0.00 : 1.00;
        $tds_amount        = round($netBilled * ($tds_percentage / 100), 2);
        $calculated_balance = max(0, $netBilled - $amount);

        // RERA section 13: a booking takes at most 10% of the price, as on the website.
        $agreementCap = (! $isRegistration && $soldUnits > 0) ? SaleAgreementService::cap((float) $netBilled) : null;

        // A project booked at a share of the plot price (booking_percent), as on the web checkout.
        $booking = null;
        if (!$isRegistration && $soldUnits > 0 && (int) ($in['house_type_id'] ?? 0) === 0) {
            $catalogue = new PlanCatalogueService();
            $booking   = $catalogue->plotBooking($projectId, $catalogue->planKindForPurchase($projectId, (int) ($in['plot_id'] ?? 0), 0),
                $authoritativeGross);
        }
        if ($booking !== null && $netBilled > 0) {
            $today = PlanCatalogueService::bookingToday($booking, (float) $coupon_amount, (float) $netBilled);
            $today = min($today, $agreementCap ?? $today);
            if ($plan === 'full' && $amount + 0.01 < $today) {
                return $this->err(422, 'below_booking_amount', 'The booking payment must be at least ₹' . number_format($today, 0) . '.',
                    ['minimum_first_payment' => $today]);
            }
            if ($plan !== 'full') {
                $amount = $today;
            }
            $calculated_balance = max(0, $netBilled - $amount);
        }

        // Part / 90-day / Company Instl. have a fixed or bracketed first payment: charge the server's
        // figure, never the amount the app sent (a token amount would otherwise book inventory).
        if ($booking === null && !$isRegistration && in_array($plan, ['part', '90day', 'emi'], true)) {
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
        if ($booking === null && $plan === 'full' && $netBilled > 0) {
            $fullFloor = min(\App\Controllers\PaymentController::FULL_PLAN_MIN_FIRST, $netBilled, $agreementCap ?? $netBilled);
            if ($amount + 0.01 < $fullFloor) {
                return $this->err(422, 'below_full_plan_floor',
                    'The first payment on a Full Payment purchase must be at least ₹'
                    . number_format($fullFloor, 0) . '.',
                    ['minimum_first_payment' => $fullFloor]);
            }
        }

        if ($agreementCap !== null && $amount > $agreementCap) {
            if ($plan === 'full') {
                return $this->err(422, 'above_agreement_limit', SaleAgreementService::message((float) $agreementCap),
                    ['maximum_first_payment' => $agreementCap]);
            }
            $amount = $agreementCap;
            $calculated_balance = max(0, $netBilled - $amount);
        }

        return $this->okResult([
            'userId' => $userId, 'amount' => $amount, 'soldUnits' => $soldUnits,
            'projectId' => $projectId, 'isRegistration' => $isRegistration, 'boi' => $boi,
            'plan' => $plan, 'coupon_amount' => $coupon_amount, 'roi_code' => $roi_code,
            'roi_percent' => $roi_percent, 'roi_discount_amount' => $roi_discount_amount,
            'netBilled' => $netBilled, 'tds_percentage' => $tds_percentage,
            'tds_amount' => $tds_amount, 'calculated_balance' => $calculated_balance,
            'plotId' => (int) ($in['plot_id'] ?? 0), 'houseTypeId' => (int) ($in['house_type_id'] ?? 0),
        ]);
    }

    /**
     * Validate the purchase, create the Razorpay order, insert the pending row.
     */
    public function buildOrder(array $user, array $in): array
    {
        if (! RazorpayService::onlineEnabled()) {
            return $this->err(503, 'gateway_paused', RazorpayService::PAUSED_MESSAGE);
        }
        if (!$this->rzp->isConfigured()) {
            return $this->err(503, 'gateway_unconfigured', 'The payment gateway is not configured.');
        }
        // As on the website: one attempt per buyer at a time, and a new attempt gives up their own unpaid hold.
        if (! ProjectPlotModel::lockBuyer((int) $user['id'])) {
            return $this->err(409, 'purchase_in_progress', 'Another purchase of yours is still being processed. Please try again in a moment.');
        }
        if (empty($in['is_registration'])) {
            (new ProjectPlotModel())->releaseOwnCheckoutHolds((int) $user['id'], (int) ($in['project_id'] ?? 0));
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
        $plotId = $d['plotId']; $houseTypeId = $d['houseTypeId'];

        // ── Create the Razorpay order ────────────────────────────────────────
        $receipt = 'NG-' . $userId . '-' . time();
        $notes = [
            'user_id'           => (string) $userId,
            'sold_units'        => (string) $soldUnits,
            'project_id'        => (string) $projectId,
            'is_registration'   => $isRegistration ? '1' : '0',
            'broker_investor'   => $boi,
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
            $this->payments->where('status', 'Pending')->update($s['id'], [
                'status' => 'Abandoned',
                'notes'  => 'RZP_ABANDONED|superseded_by_order=' . $orderId . '|original=' . ($s['notes'] ?? ''),
            ]);
        }

        // ── Hold the plot, then insert the pending row ───────────────────────
        $saleId = $this->payments->nextSaleId();
        if (! $isRegistration && $plotId > 0) {
            $hold = (new ProjectPlotModel())->holdForSale($projectId, $plotId, $saleId, $userId, $soldUnits, $houseTypeId);
            if (! $hold['ok']) {
                $this->payments->unlockSaleIds();

                return $this->err(409, 'plot_unavailable', $hold['error']);
            }
        }
        $inserted = $this->payments->insert([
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
        ] + ProjectPlotModel::paymentRef($plotId, $houseTypeId));
        $this->payments->unlockSaleIds();
        if ($inserted === false) {
            (new ProjectPlotModel())->releaseForSale($saleId);

            return $this->err(500, 'not_recorded', 'Could not record the pending payment. Please contact support.');
        }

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

        // Same rule as the website: the first payment for a unit is made online. Only a broker's
        // registration fee is accepted with a receipt.
        if (! $d['isRegistration']) {
            return $this->err(422, 'online_only', 'The first payment for a unit purchase is made online. Please choose Pay Online.');
        }

        $method = ($opts['payment_method'] ?? '') === 'UPI' ? 'UPI' : 'Bank Transfer';
        $saleId = $this->payments->nextSaleId();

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
        $paymentId = (int) $this->payments->getInsertID();
        $this->payments->unlockSaleIds();
        $paymentRow = [
            'id'             => $paymentId,
            'id_user'        => $d['userId'],
            'project_id'     => $d['projectId'],
            'sale_id'        => $saleId,
            'amount_paid'    => $d['amount'],
            'payment_method' => $method,
        ];

        $this->users->update($d['userId'], ['verified' => $this->resolveVerifiedAfterPayment($d['userId'])]);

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

        $settlement = new GatewaySettlement();
        $signed     = $this->rzp->verifySignature($orderId, $paymentId, $signature);
        $payment    = $settlement->findRow($orderId, $signed ? $paymentId : '');
        if (!$payment) {
            return $this->err(404, 'not_found', 'Payment reference not found. If money was deducted, contact support with order id ' . $orderId . '.');
        }
        if ((int) $payment['id_user'] !== $expectedUserId) {
            return $this->err(403, 'forbidden', 'This order does not belong to you.');
        }

        // A failed or unsigned attempt finalises nothing: the same order can still be paid.
        if ($paymentId === '' || $signature === '') {
            return $this->err(422, 'payment_incomplete', 'Payment was not completed.');
        }
        if (!$signed) {
            return $this->err(422, 'signature_mismatch', 'Payment verification failed (signature mismatch).');
        }

        $result = 'already';
        if ($payment['transaction_id'] === $orderId) {
            // Captured-status verification (signature alone ≠ money moved).
            $result = $settlement->settle($payment, $this->rzp->fetchPayment($paymentId) ?? [], 'mobile');
            if ($result === 'not_captured' || $result === 'mismatch') {
                return $this->err(402, 'not_captured', 'We could not confirm your payment as completed. If money was deducted it '
                    . 'will reconcile shortly, or contact support with payment id ' . $paymentId . '.');
            }
        }

        $row = $this->payments->find($payment['id']);
        if (in_array($row['status'], ['Rejected', 'Abandoned', 'Reversed'], true)) {
            return $this->err(422, 'already_rejected', 'This payment was previously marked failed. Contact support with payment id ' . $paymentId . '.');
        }
        $user = $this->users->find($expectedUserId);

        return $this->okResult([
            'already_processed' => $result !== 'settled',
            'payment_id'        => $paymentId,
            'sale_id'           => $row['sale_id'],
            'status'            => $row['status'],
            'upgraded'          => (int) ($user['upgraded_from_broker'] ?? 0) === 1,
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

    private function resolveVerifiedAfterPayment(int $userId): string
    {
        $u = $this->db->table('users')->select('verified')->where('id', $userId)->get()->getRowArray();
        $current = (string) ($u['verified'] ?? '');
        return in_array($current, ['3', '11'], true) ? $current : '11';
    }

}
