<?php // app/Controllers/Api/PaymentController.php

namespace App\Controllers\Api;

use App\Models\PaymentModel;
use App\Models\UserModel;
use App\Models\RoiCodeModel;
use App\Models\CouponModel;
use App\Services\RazorpayService;
use App\Services\PurchaseGatewayService;
use CodeIgniter\I18n\Time;

/**
 * Mobile API — the user's own payments: pending purchases / instalment
 * schedules, the payment rows for a sale, TDS challan submission, and the
 * Razorpay top-up (instalment) checkout flow.
 *
 * The gateway flow here covers TOP-UPS only (paying balance/instalments against
 * an existing sale). Initial-purchase gateway initiation carries the large
 * tier/ROI/coupon/broker validation surface and is intentionally NOT exposed
 * yet — it needs its own dedicated port to avoid logic drift.
 */
class PaymentController extends BaseApiController
{
    protected PaymentModel $payments;
    protected UserModel $users;
    protected RoiCodeModel $roiCodes;
    protected CouponModel $coupons;

    public function __construct()
    {
        $this->payments = new PaymentModel();
        $this->users    = new UserModel();
        $this->roiCodes = new RoiCodeModel();
        $this->coupons  = new CouponModel();
    }

    // ── POST api/v1/payments/roi/validate ────────────────────────────────────
    // Validates an RoI code and returns the plan-aware discount (parity with
    // the web applyRoi). Returns headline % + per-plan multipliers so the app
    // can re-derive the discount when the plan tab changes.
    public function roiValidate()
    {
        $code = strtoupper(trim((string) ($this->input('roi_code') ?? '')));
        $cart = (float) ($this->input('cart_value') ?? 0);
        $units = (int) ($this->input('sold_units') ?? 0);
        $isReg = (string) ($this->input('is_registration') ?? '0') === '1';
        $plan = strtolower(trim((string) ($this->input('plan') ?? 'part')));
        if (!in_array($plan, ['part', '90day', 'emi'], true)) $plan = 'part';

        if ($code === '' || !preg_match('/^[A-Za-z0-9\-]+$/', $code)) {
            return $this->validationError(['roi_code' => 'Invalid RoI code format.']);
        }
        $roi = $this->roiCodes->where('code', $code)->first();
        if (!$roi) {
            return $this->fail('This RoI code is invalid or does not exist.', 422, null, 'roi_invalid');
        }
        // ROI codes are project-specific — see RoiCodeModel::projectBlockReason.
        $roiProjectId = (int) ($this->input('project_id') ?? 0);
        if (($projectBlock = RoiCodeModel::projectBlockReason($roi, $roiProjectId ?: null)) !== null) {
            return $this->fail($projectBlock, 422, null, 'roi_wrong_project');
        }
        if (!$roi['is_active']) {
            return $this->fail('This RoI code is currently inactive.', 422, null, 'roi_inactive');
        }
        if (!empty($roi['expires_at']) && Time::parse($roi['expires_at'])->isBefore(Time::now())) {
            return $this->fail('This RoI code has expired.', 422, null, 'roi_expired');
        }
        if ((int) $roi['usage_limit'] > 0 && (int) $roi['times_used'] >= (int) $roi['usage_limit']) {
            return $this->fail('This RoI code has reached its usage limit.', 422, null, 'roi_used_up');
        }
        if (!$isReg) {
            $minUnits = isset($roi['min_units']) ? (int) $roi['min_units'] : 5;
            if ($units < $minUnits) {
                return $this->fail('This RoI code requires a minimum of ' . $minUnits . ' unit(s).',
                    422, null, 'roi_min_units');
            }
        }

        $headline    = (float) $roi['roi_percent'];
        $multipliers = RoiCodeModel::multipliersFromRow($roi);
        $effective   = $headline * ($multipliers[$plan] ?? 1.0);
        $discount    = $cart * ($effective / 100);

        return $this->ok([
            'roi_id'            => (int) $roi['id'],
            'code'              => $roi['code'],
            'min_units'         => isset($roi['min_units']) ? (int) $roi['min_units'] : 5,
            'headline_percent'  => $headline,
            'effective_percent' => round($effective, 2),
            'multipliers'       => [
                'part'  => (float) $multipliers['part'],
                '90day' => (float) $multipliers['90day'],
                'emi'   => (float) $multipliers['emi'],
            ],
            'discount_amount'   => round($discount, 2),
            'new_total'         => round(max(0, $cart - $discount), 2),
        ], 'RoI code applied.');
    }

    // ── POST api/v1/payments/coupon/validate ─────────────────────────────────
    // Validates a coupon / credit-note code and returns its discount (parity
    // with the web applyDiscount).
    public function couponValidate()
    {
        $code = strtoupper(trim((string) ($this->input('coupon_code') ?? '')));
        $cart = (float) ($this->input('cart_value') ?? 0);

        if ($code === '' || !preg_match('/^[A-Za-z0-9\-]+$/', $code)) {
            return $this->validationError(['coupon_code' => 'Invalid coupon code format.']);
        }
        $coupon = $this->coupons->where('code', $code)->first();
        if (!$coupon) {
            return $this->fail('This coupon code is invalid or does not exist.', 422, null, 'coupon_invalid');
        }
        // Bulk broker-pool coupons are redeemable by brokers only.
        if (!empty($coupon['is_bulk'])) {
            $user = $this->users->find((int) $this->currentUser()['id']);
            if (strtolower((string) ($user['broker_investor'] ?? '')) !== 'broker') {
                return $this->fail('This credit note can only be redeemed by broker accounts.', 422, null, 'coupon_broker_only');
            }
        }
        if (!$coupon['is_active']) {
            return $this->fail('This coupon is currently inactive.', 422, null, 'coupon_inactive');
        }
        if (!empty($coupon['expires_at']) && Time::parse($coupon['expires_at'])->isBefore(Time::now())) {
            return $this->fail('This coupon has expired.', 422, null, 'coupon_expired');
        }
        if (\App\Models\CouponModel::isSpent($coupon)) {   // one note, one use
            return $this->fail('This coupon has reached its usage limit.', 422, null, 'coupon_used_up');
        }
        if ($cart < (float) $coupon['min_purchase']) {
            return $this->fail('A minimum purchase of ₹' . number_format((float) $coupon['min_purchase'], 2)
                . ' is required for this coupon.', 422, null, 'coupon_min_purchase');
        }

        $value = (float) $coupon['value'];
        $discount = ($coupon['type'] === 'percent')
            ? $cart * min(1.0, $value / 100)
            : min($cart, $value);

        return $this->ok([
            'coupon_id'       => (int) $coupon['id'],
            'code'            => $coupon['code'],
            'type'            => $coupon['type'],
            'value'           => $value,
            'min_purchase'    => (float) $coupon['min_purchase'],
            'discount_amount' => round($discount, 2),
            'new_total'       => round(max(0, $cart - $discount), 2),
        ], 'Coupon applied.');
    }

    // ── GET api/v1/payments/pending ──────────────────────────────────────────
    public function pending()
    {
        $userId = (int) $this->currentUser()['id'];
        return $this->ok(['pending' => $this->payments->getUserPendingPurchases($userId)], 'OK');
    }

    // ── GET api/v1/payments/upcoming ─────────────────────────────────────────
    // The authenticated member's own upcoming payment slots: one per open
    // sale — what to pay next, how much, by when, and whether it is already
    // overdue. Derived from the same computation as their dashboard, so the
    // app can never show a different date from the website.
    public function upcoming()
    {
        $userId = (int) $this->currentUser()['id'];
        $svc    = new \App\Services\UpcomingPaymentService($this->payments);
        $slots  = $svc->slotsForUser($userId);

        return $this->ok([
            'slots'   => array_map([$this, 'memberSlot'], $slots),
            'summary' => $svc->summary($slots),
        ], 'OK');
    }

    // ── GET api/v1/payments/upcoming/all ─────────────────────────────────────
    // Server-to-server (X-API-KEY): every member with a payment coming up or
    // overdue, filterable, with headline totals. This is the feed for
    // reminder campaigns — the same slots the daily reminder cron acts on.
    //
    // Query parameters, all optional:
    //   days=30            window ahead (1..730); overdue slots always included
    //   project_id=        one project
    //   user_id=           one member
    //   type=              Broker | Investor
    //   plan=              part | full | 90day | emi | delayed
    //   status=            upcoming | due_today | overdue
    //   include_tds=1      keep TDS-residual slots (default 1)
    //   page= / per_page=  pagination (per_page 1..500, default 100)
    public function upcomingAll()
    {
        $q = fn (string $k, $d = null) => $this->request->getGet($k) ?? $d;

        $opts = [
            'days'        => (int) $q('days', 30),
            'project_id'  => (int) $q('project_id', 0),
            'user_id'     => (int) $q('user_id', 0),
            'type'        => (string) $q('type', ''),
            'plan'        => (string) $q('plan', ''),
            'status'      => (string) $q('status', ''),
            'include_tds' => filter_var($q('include_tds', '1'), FILTER_VALIDATE_BOOL),
        ];

        // Refuse rather than silently drop an unknown filter value: a caller
        // that mistypes status=overdu should not receive "everything".
        $bad = [];
        if ($opts['plan'] !== '' && !in_array($opts['plan'], ['part', 'full', '90day', 'emi', 'delayed'], true)) {
            $bad['plan'] = 'Must be one of part, full, 90day, emi, delayed.';
        }
        if ($opts['status'] !== '' && !in_array($opts['status'], ['upcoming', 'due_today', 'overdue'], true)) {
            $bad['status'] = 'Must be one of upcoming, due_today, overdue.';
        }
        if ($opts['type'] !== '' && !in_array(strtolower($opts['type']), ['broker', 'investor', 'brokers', 'investors'], true)) {
            $bad['type'] = 'Must be Broker or Investor.';
        }
        if ($opts['days'] < 1 || $opts['days'] > 730) {
            $bad['days'] = 'Must be between 1 and 730.';
        }
        if ($bad) {
            return $this->validationError($bad);
        }

        $svc   = new \App\Services\UpcomingPaymentService($this->payments);
        $all   = $svc->slots($opts);
        $total = count($all);

        $perPage = max(1, min(500, (int) $q('per_page', 100)));
        $page    = max(1, (int) $q('page', 1));
        $slice   = array_slice($all, ($page - 1) * $perPage, $perPage);

        return $this->ok([
            'slots'   => $slice,
            // Totals describe the WHOLE filtered result, not just this page.
            'summary' => $svc->summary($all),
            'window'  => [
                'days'     => $opts['days'],
                'from'     => date('Y-m-d'),
                'to'       => date('Y-m-d', strtotime('+' . $opts['days'] . ' days')),
                'filters'  => array_filter([
                    'project_id' => $opts['project_id'] ?: null,
                    'user_id'    => $opts['user_id'] ?: null,
                    'type'       => $opts['type'] ?: null,
                    'plan'       => $opts['plan'] ?: null,
                    'status'     => $opts['status'] ?: null,
                ]),
            ],
            'pagination' => [
                'page'     => $page,
                'per_page' => $perPage,
                'total'    => $total,
                'pages'    => (int) ceil($total / $perPage),
            ],
        ], 'OK');
    }

    /**
     * A slot as the MEMBER should see it: their own contact details are not
     * news to them, and the internal ref code is not for the app.
     */
    private function memberSlot(array $s): array
    {
        unset($s['user_name'], $s['user_email'], $s['user_mobile'], $s['broker_investor'], $s['ref_code']);

        return $s;
    }

    // ── GET api/v1/payments/pending/{saleId} ─────────────────────────────────
    public function pendingBySale($saleId = null)
    {
        $userId = (int) $this->currentUser()['id'];
        $saleId = trim((string) $saleId);
        if ($saleId === '') {
            return $this->validationError(['sale_id' => 'A sale id is required.']);
        }
        $row = $this->payments->getUserPendingPurchaseBySale($userId, $saleId);
        if ($row === null) {
            return $this->fail('No pending balance for this sale.', 404, null, 'not_found');
        }
        return $this->ok(['pending' => $row], 'OK');
    }

    // ── GET api/v1/payments/sale/{saleId} ────────────────────────────────────
    // All payment rows for a sale that belongs to the authenticated user.
    public function salePayments($saleId = null)
    {
        $userId = (int) $this->currentUser()['id'];
        $saleId = trim((string) $saleId);
        if ($saleId === '') {
            return $this->validationError(['sale_id' => 'A sale id is required.']);
        }

        $rows = $this->payments->where('sale_id', $saleId)->where('id_user', $userId)
            ->orderBy('id', 'ASC')->findAll();
        if (empty($rows)) {
            return $this->fail('Sale not found or it does not belong to your account.', 404, null, 'not_found');
        }

        $out = [];
        foreach ($rows as $p) {
            $out[] = [
                'id'             => (int) $p['id'],
                'sale_id'        => $p['sale_id'],
                'project_id'     => (int) ($p['project_id'] ?? 0),
                'sold_units'     => (int) ($p['sold_units'] ?? 0),
                'plan'           => $p['plan'] ?? null,
                'amount_billed'  => (float) ($p['amount_billed'] ?? 0),
                'amount_paid'    => (float) ($p['amount_paid'] ?? 0),
                'balance'        => (float) ($p['balance'] ?? 0),
                'payment_method' => $p['payment_method'] ?? null,
                'status'         => $p['status'] ?? null,
                'registry_status'=> (int) ($p['registry_status'] ?? 0),
                'tds_amount'     => (float) ($p['tds_amount'] ?? 0),
                'tds_status'     => $p['tds_status'] ?? null,
                'transaction_id' => $p['transaction_id'] ?? null,
                'payment_date'   => $p['payment_date'] ?? null,
                'created_at'     => $p['created_at'] ?? null,
            ];
        }
        return $this->ok(['sale_id' => $saleId, 'payments' => $out], 'OK');
    }

    // ── POST api/v1/payments/tds-submit ──────────────────────────────────────
    // multipart: payment_id, tds_challan_no, tds_payment_date,
    //            tds_challan_file=<pdf/img>, tds_receipt_file=<pdf/img>
    public function tdsSubmit()
    {
        $userId = (int) $this->currentUser()['id'];

        $paymentId = (int) ($this->request->getPost('payment_id') ?? 0);
        $challanNo = trim((string) ($this->request->getPost('tds_challan_no') ?? ''));
        $dateStr   = trim((string) ($this->request->getPost('tds_payment_date') ?? ''));

        $errors = [];
        if ($paymentId <= 0)               $errors['payment_id']       = 'payment_id is required.';
        if (strlen($challanNo) < 5)        $errors['tds_challan_no']   = 'A valid challan number is required.';
        if ($dateStr === '')               $errors['tds_payment_date'] = 'A payment date is required.';
        if ($errors) {
            return $this->validationError($errors);
        }

        // Ownership check — the payment must belong to the caller.
        $payment = $this->payments->find($paymentId);
        if (!$payment || (int) $payment['id_user'] !== $userId) {
            return $this->fail('Payment record not found.', 404, null, 'not_found');
        }

        $challan = $this->request->getFile('tds_challan_file');
        $receipt = $this->request->getFile('tds_receipt_file');
        foreach (['tds_challan_file' => $challan, 'tds_receipt_file' => $receipt] as $field => $f) {
            if (!$f || !$f->isValid()) {
                return $this->validationError([$field => 'A valid PDF or image file is required.']);
            }
            if (!in_array(strtolower($f->getExtension()), ['pdf', 'jpg', 'jpeg', 'png'], true)) {
                return $this->validationError([$field => 'Allowed types: pdf, jpg, jpeg, png.']);
            }
            if ($f->getSize() > 5 * 1024 * 1024) {
                return $this->validationError([$field => 'File must be 5 MB or smaller.']);
            }
        }

        helper('upload');
        try {
            $challanPath = store_private_upload($challan);
            $receiptPath = store_private_upload($receipt);
        } catch (\Throwable $e) {
            log_message('error', 'API TDS upload failed: ' . $e->getMessage());
            return $this->fail('Could not store the uploaded files.', 500, null, 'upload_failed');
        }

        $this->payments->update($paymentId, [
            'tds_status'       => 'Submitted',
            'tds_challan_no'   => $challanNo,
            'tds_payment_date' => date('Y-m-d', strtotime($dateStr)),
            'tds_challan_file' => $challanPath,
            'tds_receipt_file' => $receiptPath,
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return $this->ok(['payment_id' => $paymentId, 'tds_status' => 'Submitted'],
            'TDS details submitted successfully. Awaiting verification.');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Razorpay top-up checkout (instalment payments against an existing sale)
    //
    // Flow:
    //   1) App → POST /payments/gateway/topup/order  → {key_id, order_id, amount, prefill}
    //   2) App opens the Razorpay mobile SDK with those values.
    //   3) On success the SDK returns order_id + payment_id + signature.
    //   4) App → POST /payments/gateway/topup/confirm → server verifies + flips row to 'New'.
    //
    // The created row is identical in shape to the web top-up row, so the
    // existing server-to-server webhook (payments/gateway-webhook) also
    // reconciles it if the app is killed before step 4.
    // ─────────────────────────────────────────────────────────────────────────

    // ── POST api/v1/payments/gateway/topup/order ─────────────────────────────
    // body: sale_id, amount (rupees)
    public function topupOrder()
    {
        $userId = (int) $this->currentUser()['id'];
        $user   = $this->users->find($userId);

        $saleId = trim((string) ($this->input('sale_id') ?? ''));
        $amount = (int) round((float) ($this->input('amount') ?? 0));
        if ($saleId === '') {
            return $this->validationError(['sale_id' => 'A sale id is required.']);
        }

        if (! RazorpayService::onlineEnabled()) {
            return $this->fail(RazorpayService::PAUSED_MESSAGE, 503, null, 'gateway_paused');
        }
        $rzp = new RazorpayService();
        if (!$rzp->isConfigured()) {
            return $this->fail('The payment gateway is not configured.', 503, null, 'gateway_unconfigured');
        }

        $pending = $this->payments->getUserPendingPurchaseBySale($userId, $saleId);
        if (!$pending) {
            return $this->fail('No pending balance for this sale.', 404, null, 'not_found');
        }

        // Plan-aware amount validation (mirror of web _validateTopupAmount).
        $validated = $this->validateTopupAmount($pending, $amount);
        if (is_string($validated)) {
            return $this->validationError(['amount' => $validated]);
        }
        $amount = $validated;

        $receipt = 'NG-TOPUP-' . $userId . '-' . time();
        $res = $rzp->createOrder($amount * 100, $receipt, [
            'sale_id' => $saleId,
            'kind'    => 'topup',
            'user_id' => (string) $userId,
            'plan'    => $pending['plan'],
        ]);
        if (!$res['ok'] || empty($res['order']['id'])) {
            return $this->fail('Gateway error — please try again.', 502, null, 'gateway_error');
        }
        $orderId = $res['order']['id'];

        // Dedup: abandon earlier un-paid Pending gateway rows for this sale
        // (transaction_id still an order_ ref, never a captured pay_ id).
        $stale = $this->payments
            ->where('id_user', $userId)->where('sale_id', $saleId)
            ->where('status', 'Pending')->where('payment_method', 'Payment Gateway')
            ->like('transaction_id', 'order_', 'after')->findAll();
        foreach ($stale as $s) {
            $this->payments->where('status', 'Pending')->update($s['id'], [
                'status' => 'Abandoned',
                'notes'  => 'RZP_ABANDONED|reason=topup_superseded|new_order=' . $orderId . '|original=' . ($s['notes'] ?? ''),
            ]);
        }

        // Pending row — flipped to 'New' on confirm (admin still verifies).
        $this->payments->insert([
            'id_user'        => $userId,
            'project_id'     => $pending['project_id'],
            'sale_id'        => $saleId,
            'broker_investor'=> $user['broker_investor'] ?? 'Investor',
            'sold_units'     => 0,
            'payment_date'   => date('Y-m-d H:i:s'),
            'amount_billed'  => $amount,
            'tds_percentage' => 0.00,
            'tds_amount'     => 0.00,
            'amount_paid'    => $amount,
            'balance'        => max(0, (float) $pending['balance'] - $amount),
            'payment_method' => 'Payment Gateway',
            'plan'           => $pending['plan'],
            'payment_pic'    => '',
            'transaction_id' => $orderId,
            'sponsor_id'     => $user['sponsor_id'] ?? '',
            'status'         => 'Pending',
            'is_coupon'      => 0,
            'notes'          => 'Top-up payment for ' . $saleId . ' via Razorpay (plan=' . $pending['plan'] . ') [mobile]',
        ]);

        return $this->ok([
            'key_id'        => $rzp->keyId(),
            'order_id'      => $orderId,
            'amount'        => $amount * 100, // paise, for the SDK
            'amount_rupees' => $amount,
            'currency'      => 'INR',
            'sale_id'       => $saleId,
            'prefill'       => [
                'name'    => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
                'email'   => $user['email']  ?? '',
                'contact' => $user['mobile'] ?? '',
            ],
        ], 'Order created.');
    }

    // ── POST api/v1/payments/gateway/topup/confirm ───────────────────────────
    // body: razorpay_order_id, razorpay_payment_id, razorpay_signature
    public function topupConfirm()
    {
        $userId = (int) $this->currentUser()['id'];

        $orderId   = trim((string) ($this->input('razorpay_order_id') ?? ''));
        $paymentId = trim((string) ($this->input('razorpay_payment_id') ?? ''));
        $signature = trim((string) ($this->input('razorpay_signature') ?? ''));
        if ($orderId === '' || $paymentId === '' || $signature === '') {
            return $this->validationError(['razorpay' => 'order_id, payment_id and signature are all required.']);
        }

        $rzp = new RazorpayService();
        if (!$rzp->verifySignature($orderId, $paymentId, $signature)) {
            return $this->fail('Signature mismatch — payment could not be verified.', 422, null, 'signature_mismatch');
        }

        $settlement = new \App\Services\GatewaySettlement();
        $row        = $settlement->findRow($orderId, $paymentId);
        if (!$row) {
            return $this->fail('Order not found.', 404, null, 'not_found');
        }
        if ((int) $row['id_user'] !== $userId) {
            return $this->fail('This order does not belong to you.', 403, null, 'forbidden');
        }

        if ($row['transaction_id'] === $orderId) {
            $result = $settlement->settle($row, $rzp->fetchPayment($paymentId) ?? [], 'mobile-topup');
            if ($result === 'not_captured' || $result === 'mismatch') {
                return $this->fail('We could not confirm your payment yet. If money was deducted it will be reconciled shortly.', 402, null, $result);
            }
        }
        $row = $this->payments->find($row['id']);
        if (in_array($row['status'], ['Rejected', 'Abandoned', 'Reversed'], true)) {
            return $this->fail('This payment was previously marked as ' . strtolower($row['status']) . '.', 422, null, 'already_rejected');
        }

        return $this->ok([
            'payment_id' => $paymentId,
            'sale_id'    => $row['sale_id'],
            'status'     => $row['status'],
        ], 'Payment successful. It will reflect once verified.');
    }

    // ─────────────────────────────────────────────────────────────────────────
    // Razorpay initial-purchase checkout (new units / broker registration)
    //
    //   1) App → POST /payments/gateway/purchase/order   → {key_id, order_id, amount, sale_id, prefill}
    //   2) App opens the Razorpay mobile SDK.
    //   3) On success it returns order_id + payment_id + signature.
    //   4) App → POST /payments/gateway/purchase/confirm → verify + finalise.
    //
    // All money validation (tier pricing, ROI/coupon, broker credit/gating, TDS)
    // is server-authoritative inside PurchaseGatewayService.
    // ─────────────────────────────────────────────────────────────────────────

    // ── POST api/v1/payments/gateway/purchase/order ──────────────────────────
    // body: project_id, sold_units, amount, plan, unit_cost?, roi_code?,
    //       coupon_amount?, is_registration?, brokerorinvestor?, upgradeToInvestor?, apinv?, notes?
    public function purchaseOrder()
    {
        $user = $this->users->find((int) $this->currentUser()['id']);
        $in = [
            'amount'            => $this->input('amount'),
            'sold_units'        => $this->input('sold_units'),
            'project_id'        => $this->input('project_id'),
            'is_registration'   => $this->input('is_registration'),
            'brokerorinvestor'  => $this->input('brokerorinvestor'),
            'plan'              => $this->input('plan'),
            'unit_cost'         => $this->input('unit_cost'),
            'roi_code'          => $this->input('roi_code'),
            'coupon_amount'     => $this->input('coupon_amount'),
            'upgradeToInvestor' => $this->input('upgradeToInvestor'),
            'apinv'             => $this->input('apinv'),
            'notes'             => $this->input('notes'),
        ];

        $res = (new PurchaseGatewayService())->buildOrder($user, $in);
        if (!$res['ok']) {
            return $this->fail($res['message'], $res['status'], $res['extra'] ?: null, $res['code']);
        }
        return $this->ok($res['data'], 'Order created.');
    }

    // ── POST api/v1/payments/gateway/purchase/confirm ────────────────────────
    // body: razorpay_order_id, razorpay_payment_id, razorpay_signature
    public function purchaseConfirm()
    {
        $userId = (int) $this->currentUser()['id'];
        $res = (new PurchaseGatewayService())->confirm([
            'razorpay_order_id'   => $this->input('razorpay_order_id'),
            'razorpay_payment_id' => $this->input('razorpay_payment_id'),
            'razorpay_signature'  => $this->input('razorpay_signature'),
        ], $userId);

        if (!$res['ok']) {
            return $this->fail($res['message'], $res['status'], $res['extra'] ?? null, $res['code']);
        }
        return $this->ok($res['data'], 'Payment successful. It will reflect once verified.');
    }

    // ── POST api/v1/payments/purchase/manual ─────────────────────────────────
    // multipart: project_id, sold_units, plan, amount, unit_cost?, roi_code?,
    //   coupon_amount?, is_registration?, brokerorinvestor?, upgradeToInvestor?,
    //   payment_method (Bank Transfer|UPI), transaction_id, receipt=<img/pdf>, notes?
    public function purchaseManual()
    {
        $user = $this->users->find((int) $this->currentUser()['id']);

        $method = (string) ($this->request->getPost('payment_method') ?? '');
        if (!in_array($method, ['Bank Transfer', 'UPI'], true)) {
            return $this->validationError(['payment_method' => 'payment_method must be "Bank Transfer" or "UPI".']);
        }
        $txn = trim((string) ($this->request->getPost('transaction_id') ?? ''));
        if ($txn === '') {
            return $this->validationError(['transaction_id' => 'A transaction / reference id is required.']);
        }

        // The mobile app originally sent this field as `receipt`, while the
        // web form uses `payment_pic`. Accept both so a multipart client does
        // not accidentally create a payment with no retrievable proof.
        $receipt = $this->request->getFile('receipt') ?? $this->request->getFile('payment_pic');
        if (!$receipt || !$receipt->isValid()) {
            return $this->validationError(['receipt' => 'A receipt image or PDF is required.']);
        }
        if (!in_array(strtolower($receipt->getExtension()), ['jpg', 'jpeg', 'png', 'gif', 'pdf'], true)) {
            return $this->validationError(['receipt' => 'Allowed types: jpg, jpeg, png, gif, pdf.']);
        }
        if ($receipt->getSize() > 5 * 1024 * 1024) {
            return $this->validationError(['receipt' => 'Receipt must be 5 MB or smaller.']);
        }

        try {
            // A relative public/uploads path is resolved from PHP's current
            // directory, which differs between the API server and web server.
            // Store exactly like the web purchase flow instead; SecureFileController
            // then streams the PDF/image after checking ownership.
            helper('upload');
            $receiptPath = store_private_upload($receipt);
        } catch (\Throwable $e) {
            log_message('error', 'API manual purchase receipt storage failed: ' . $e->getMessage());
            return $this->fail('Could not store the receipt.', 500, null, 'upload_failed');
        }

        $in = [
            'amount'            => $this->request->getPost('amount'),
            'sold_units'        => $this->request->getPost('sold_units'),
            'project_id'        => $this->request->getPost('project_id'),
            'is_registration'   => $this->request->getPost('is_registration'),
            'brokerorinvestor'  => $this->request->getPost('brokerorinvestor'),
            'plan'              => $this->request->getPost('plan'),
            'unit_cost'         => $this->request->getPost('unit_cost'),
            'roi_code'          => $this->request->getPost('roi_code'),
            'coupon_amount'     => $this->request->getPost('coupon_amount'),
            'upgradeToInvestor' => $this->request->getPost('upgradeToInvestor'),
        ];

        $res = (new PurchaseGatewayService())->submitManual($user, $in, [
            'payment_method' => $method,
            'transaction_id' => $txn,
            'receipt_path'   => $receiptPath,
            'notes'          => trim((string) ($this->request->getPost('notes') ?? '')) ?: null,
        ]);
        if (!$res['ok']) {
            return $this->fail($res['message'], $res['status'], $res['extra'] ?? null, $res['code']);
        }
        return $this->ok($res['data'], 'Payment submitted. It will reflect once verified.', 201);
    }

    /**
     * Plan-aware top-up amount validation. Returns the accepted integer amount,
     * or an error string. Mirror of PaymentController::_validateTopupAmount.
     */
    private function validateTopupAmount(array $pending, int $amount)
    {
        $balance = (float) $pending['balance'];
        if ($amount <= 0)        return 'Amount must be greater than zero.';
        // Full balance with paise is payable as the next whole rupee (see web controller).
        if ($amount > (int) ceil(round($balance, 2)))  return 'Amount cannot exceed the pending balance.';

        $plan = $pending['plan'] ?? 'part';
        if ($plan === 'part') {
            if ($amount < 100) return 'Minimum top-up is ₹100.';
            return $amount;
        }

        $rows = $pending['rows'] ?? [];
        $topupCount = max(0, count($rows) - 1);
        if ($plan === '90day') {
            $remaining = max(1, 2 - $topupCount);
        } elseif ($plan === 'emi') {
            $remaining = max(1, 12 - $topupCount);
        } else {
            $remaining = 1;
        }
        $scheduled = (int) round($balance / $remaining);
        if (abs($amount - $scheduled) > 1) {
            return 'Amount must equal the scheduled instalment of ₹' . number_format($scheduled, 0, '.', ',') . '.';
        }
        return $scheduled;
    }
}
