<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\SaleModel;
use App\Models\UserModel;
use App\Models\ProjectModel;
use App\Models\RankModel;
use App\Models\IncomeModel;
use App\Models\CouponModel;
use App\Models\RoiCodeModel;
use App\Services\RankService;
use App\Services\CreditNoteService;
use App\Services\DownlineService;
use CodeIgniter\I18n\Time;

class PaymentController extends BaseController
{
    /**
     * The maximum units a single transaction may purchase. Mirrored on the
     * front-end as `MAX_UNITS_PER_TXN`. Used by tier-aware pricing to decide
     * whether to "promote" a partially-exhausted price step to the next
     * step's price (so the user always sees a price they can fully transact
     * at without crossing a tier boundary mid-purchase).
     */
    const MAX_UNITS_PER_TXN_DEFAULT = 10;

    protected $paymentModel;
    protected $saleModel;
    protected $userModel;
    protected $projectModel;
    protected $rankModel;
    protected $incomeModel;
    protected $validation;
    protected $rankService;
    protected $couponModel;
    protected $roiCodeModel;

    /**
     * Per-request cache for the broker registration fee (read from the
     * settings table). Null until first lookup. See getBrokerRegFee().
     */
    private $_brokerRegFeeCache = null;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->saleModel = new SaleModel();
        $this->userModel = new UserModel();
        $this->projectModel = new ProjectModel();
        $this->rankModel = new RankModel();
        $this->couponModel = new CouponModel();
        $this->roiCodeModel = new RoiCodeModel();
        $this->incomeModel = new IncomeModel();
        $this->rankService = new RankService();
        $this->validation = \Config\Services::validation();
    }

    public function index($saleId = null)
    {
        $sale = $this->saleModel->find($saleId);

        if (!$sale) {
            return redirect()->to('/sales')->with('error', 'Sale not found.');
        }

        $payments = $this->paymentModel->where('sale_id', $saleId)->findAll();
        
        $data = [
            'title' => 'Payments for Sale ID: ' . $saleId,
            'sale' => $sale,
            'payments' => $payments
        ];

        return view('templates/header', $data)
             . view('payments/index', $data)
             . view('templates/footer');
    }

    /**
     * PayNow - Make payment for your purchase
     */
    /**
     * Loads the payment model and fetches the Total Payment Received for all users.
     *
     * for Admin Dashboard.
     */
    public function getTotalPayment()
    {
        // Fetch the data using the model function
        $data = $this->paymentModel->getTotalReceived();
        return $data;
    }

    /**
     * All Payments by a user for Dashboard
     */
    public function userTotalPayment($userid = null)
    {
        $user = $this->saleModel->find($userid);

        if (!$user) {
            return redirect()->to('/sales')->with('error', 'Sale not found.');
        }

        // Fetch the data using the model function
        $data = $this->paymentModel->getTotalReceived();

        return $data;

    }

    /**
     * All Payments by a user
     */
    public function userPayment($userid = null)
    {
        $user = $this->saleModel->find($userid);

        if (!$user) {
            return redirect()->to('/sales')->with('error', 'Sale not found.');
        }

        // Fetch the data using the model function
        $data = $this->paymentModel->getTotalReceived();

        // Optional: Load a view and pass the data to it
        // This assumes you have a view file at app/Views/payments/list.php
        return $data;

        $payments = $this->paymentModel->where('id_user', $userid)->findAll();
        
        $data = [
            'title' => 'Payments for Sale ID: ' . $userid,
            'sale' => $user,
            'payments' => $payments
        ];

        return view('templates/header', $data)
             . view('payments/index', $data)
             . view('templates/footer');
    }


    /**
     * Records a manual (Bank Transfer / UPI / Credit Note) purchase.
     *
     * ── WHY THIS IS A WRAPPER ────────────────────────────────────────────────
     * The submit flow below answers every outcome with a redirect, which is
     * right for a plain form POST and wrong for the purchase page. That page is
     * a wizard: the member picks a project, a quantity, a plan, types a
     * transaction id and attaches a receipt. A redirect back to
     * `properties/purchase` throws all of it away and returns them to step one
     * — and a receipt file cannot be restored by withInput() at all, so they
     * had to find and attach it again.
     *
     * That is what happened on a transaction id one character too short: a
     * rule the page never checked, enforced only after everything was gone,
     * and reported as a banner at the top of a freshly-reset page.
     *
     * So when the page asks over AJAX, the outcome is translated into JSON and
     * the page stays exactly as the member left it — the message goes to a
     * toast, and only a genuine success navigates. A plain POST (no JS, or an
     * older client) still gets the redirects, unchanged: the flow below is not
     * touched, so there is no second copy of this logic to drift.
     */
    public function createPayment()
    {
        // What was already in the session before this submit ran. Flashdata set
        // by the PREVIOUS request is still readable during this one, so without
        // this an unrelated leftover would be reported as though this purchase
        // had failed.
        $errorBefore = $this->session->has('error') ? (string) $this->session->get('error') : null;

        $result = $this->createPaymentSubmit();

        if (! $this->request->isAJAX()) {
            return $result;
        }

        // An error was flashed for a page that is no longer going to load, so
        // it has to be read out and cleared here — left set, it would surface
        // again on whatever the member opened next.
        $errorNow = $this->session->has('error') ? (string) $this->session->get('error') : null;
        $error    = ($errorNow !== null && $errorNow !== $errorBefore) ? trim($errorNow) : '';

        if ($error !== '') {
            $this->session->remove('error');
            $this->session->remove('_ci_old_input');   // withInput(), now moot

            return $this->response->setJSON([
                'success' => false,
                'message' => $error,
                'csrf'    => $this->_pgCsrfData(),
            ]);
        }

        // No error flashed — a real navigation (the purchase went through, or
        // the flow deliberately sent the member elsewhere, e.g. the dashboard
        // when an earlier balance is outstanding). Any success message is left
        // in the session for the destination page to render.
        $target = '';
        if ($result instanceof \CodeIgniter\HTTP\RedirectResponse) {
            $target = $result->getHeaderLine('Location');

            // Under IIS, CodeIgniter redirects with `Refresh: 0;url=…` instead
            // of Location. Reading only Location there would silently drop the
            // real destination and send everyone to the acknowledgement page.
            if ($target === '') {
                $refresh = $result->getHeaderLine('Refresh');
                if ($refresh !== '' && ($pos = stripos($refresh, 'url=')) !== false) {
                    $target = substr($refresh, $pos + 4);
                }
            }
        }

        return $this->response->setJSON([
            'success'  => true,
            'redirect' => $target !== '' ? $target : site_url('payments/acknowledge'),
            'csrf'     => $this->_pgCsrfData(),
        ]);
    }

    /**
     * The purchase submit itself. Returns a RedirectResponse in every case;
     * createPayment() adapts that for AJAX callers.
     */
    private function createPaymentSubmit()
    {
        helper('file');
        helper('form');
        helper('text');
        // // Get all form data from the request
        // $data = $this->request->getPost();
        $data = [];
        $curr_unit_cost = 0;
        $userid = esc(session()->get('user_id'));
        $user = $this->userModel->find($userid);
        
        if ($this->request->getPost()) {
            // Get form data
            $post = $this->request->getPost();

            // ── Idempotency gate: has this exact submission already been recorded? ──
            // The purchase page mints a one-time request_token per render. If a
            // payment already carries this token the user is not buying again —
            // they refreshed, pressed back, opened a second tab, or the browser
            // retried the POST. Recording it a second time is what produced the
            // duplicate payment rows (and, downstream, a duplicate commission set
            // that had to be reversed by hand).
            //
            // This SELECT is the friendly path — it returns the user to their
            // existing sale instead of showing an error. It is NOT the guard:
            // two truly concurrent submissions can both pass it. The UNIQUE index
            // on payments.request_token is the guard, and the insert below is
            // wrapped to catch its violation.
            $requestToken = trim((string) ($post['request_token'] ?? ''));
            if ($requestToken !== '') {
                $already = $this->paymentModel->findByRequestToken($requestToken);
                if ($already) {
                    log_message('info', '[Purchase] Duplicate submission blocked for user '
                        . $userid . ' — token ' . $requestToken
                        . ' already recorded as payment ' . $already['id']
                        . ' (' . $already['sale_id'] . ').');
                    $this->session->setFlashdata('success',
                        'This purchase has already been recorded as '
                        . esc($already['sale_id']) . '. You have not been charged twice.');
                    return redirect()->to('payments/acknowledge');
                }
            }

            // Broker/Investor is a member classification, not a browser choice
            // and not an RBAC role. Never accept it from a hidden form field.
            $boi = (string) ($user['broker_investor'] ?? 'Investor');
            if ($boi !== 'Broker' && $boi !== 'Investor') {
                $boi = 'Investor';
            }
            $project_id = (int) ($post['project_id'] ?? 0);

            // ── Gate: only an APPROVED broker may upgrade to Investor ──────────
            // Mirror of initiateGatewayPayment. A Broker can buy a unit (upgrade)
            // only after their registration payment is Approved. Blocks the
            // manual / credit-note path from upgrading an abandoned/unapproved
            // registration. Checked against the DB role, not the client flag.
            if (!empty($post['is_registration']) && $boi !== 'Broker') {
                $this->session->setFlashdata('error', 'Only broker accounts can make a broker registration payment.');
                return redirect()->to('payments/acknowledge');
            }

            // ── Gate: pending-payment block ───────────────────────────────────
            // Same rule as initiateGatewayPayment: if the user has unpaid
            // balance from a previous purchase and setting=1, block this new
            // purchase. Broker registration payments are exempt.
            // No flash data — dashboard's pending-payment widget already shows
            // the prominent Pay Now message. Flash data leaks into other UIs
            // (e.g. the Withdrawal modal) that render session flashes globally.
            $isRegistrationPayment = ($boi === 'Broker' && !empty($post['is_registration']));
            if ($isRegistrationPayment) {
                $project_id = 0;
            }

            // ── Gate: only a VERIFIED broker may purchase units ───────────────
            // Unverified brokers (verified 0/1/2/5) can browse the purchase page
            // but must complete and verify their profile before buying. Mirrors
            // the client-side IS_ACTIVATED gate so a crafted POST cannot bypass it.
            // INVESTORS are exempt: they may purchase whether or not their profile
            // is verified yet.
            if (!$isRegistrationPayment
                && strtolower((string) ($user['broker_investor'] ?? '')) !== 'investor'
                && in_array((string) ($user['verified'] ?? '0'), ['0', '1', '2', '5'], true)) {
                $this->session->setFlashdata('error', 'Please complete and verify your profile before making a purchase.');
                return redirect()->to('profile');
            }

            // ── P0-1: a unit purchase must carry a real, existing project_id
            // (registration is project-independent; leave its legacy value).
            if (!$isRegistrationPayment && ($project_id <= 0 || !$this->projectModel->find($project_id))) {
                $this->session->setFlashdata('error', 'Please select a valid project before proceeding.');
                return redirect()->to('payments/acknowledge');
            }

            // ── Access gate: is this member permitted to buy this project? ──
            // The purchase page filters the list, but the client is not the
            // authority — a crafted POST could name any project id.
            if (!$isRegistrationPayment) {
                $accessBlock = (new \App\Services\ProjectAccessService())
                    ->blockReason((int) $userid, $project_id);
                if ($accessBlock !== null) {
                    $this->session->setFlashdata('error', $accessBlock);
                    return redirect()->to('payments/acknowledge');
                }
            }

            // ── Lifecycle gate: only an ACTIVE project accepts a NEW purchase.
            // Disabled / sold-out / completed projects stay fully readable to
            // their existing buyers (property, history, dues) — those run
            // through the separate top-up routes and are NOT gated here.
            if (!$isRegistrationPayment) {
                $blockReason = $this->projectModel->purchaseBlockReason($project_id);
                if ($blockReason !== null) {
                    $this->session->setFlashdata('error', $blockReason);
                    return redirect()->to('payments/acknowledge');
                }
            }

            if (!$isRegistrationPayment) {
                // Both the rule and the dues it looks at are confined to THIS
                // project. Each project decides whether it blocks, and arrears
                // on one project never stop a purchase in another (owner's
                // decision, 2026-08-03).
                $projSettings = new \App\Services\ProjectSettingService();
                if ($projSettings->getBool('purchase_with_pending_payment', $project_id)) {
                    $pending = $this->paymentModel->getUserPendingPurchase((int)$userid, $project_id);
                    if ($pending && (float)$pending['balance'] > 0) {
                        return redirect()->to(site_url('dashboard?pending=1'));
                    }
                }
            }

            //check if 'is_processing_payment' in project table is 0. Proceed for payment, other wise wait for it to reset to zero
            $ipp = $isRegistrationPayment ? null : $this->projectModel->getIsProcessingPayment($project_id);
            
            // if ($ipp['is_processing_payment'] == '0'){
                //Set is_processing_payment to 1 and Process payment
                $prdata = [
                    'is_processing_payment' => '1'
                ];
                if (!$isRegistrationPayment) { $this->projectModel->update($project_id, $prdata); }
                
                if ($boi == 'Investor'){
                    //Get Latest Project unit cose
                    $projectData = $this->getCurrentUnitCost($project_id, (int) ($post['plot_id'] ?? 0));
                    $curr_unit_cost = (float)$projectData['current_value'];    
                }

                $bamt = (float)str_replace(',', '', $post['amount_billed']);
                $pamt = (float)str_replace(',', '', $post['amount_paid']);
                $datetime = date('Y-m-d H:i:s');
                $soldUnits = (float)$post['sold_units'];
                if ($boi == 'Investor'){
                    $perUnitCost = round(($bamt / $soldUnits), 2);

                    // ── Tier-aware price guard ─────────────────────────────
                    // Recompute the current per-unit cost from the live tier
                    // logic (which factors in committed-but-unverified payments).
                    // If pricing has shifted since the page loaded, redirect
                    // back with a clear message instead of charging the wrong
                    // amount.
                    if ($soldUnits > 0) {
                        $projectInfo = $this->getCurrentUnitCost($project_id, (int) ($post['plot_id'] ?? 0));
                        if ($projectInfo) {
                            // Sold-out / not enough inventory left
                            if ((int)$projectInfo['units_left_total'] < $soldUnits) {
                                // Reset is_processing_payment before bailing
                                if (!$isRegistrationPayment) { $this->projectModel->update($project_id, ['is_processing_payment' => '0']); }
                                $this->session->setFlashdata('error',
                                    'Only ' . $projectInfo['units_left_total'] . ' unit(s) are available now. Your payment was not recorded — please refresh the purchase page and try again.'
                                );
                                return redirect()->to('payments/acknowledge');
                            }

                            $serverUnitCost = (float)$projectInfo['current_value_raw'];
                            $tolerance      = 1.00;   // ₹1 per-unit tolerance

                            if (abs($serverUnitCost - $perUnitCost) > $tolerance) {
                                // Reset is_processing_payment before bailing
                                if (!$isRegistrationPayment) { $this->projectModel->update($project_id, ['is_processing_payment' => '0']); }
                                $this->session->setFlashdata('error',
                                    'The unit price has been updated since you loaded this page (was ₹' .
                                    number_format($perUnitCost, 2) . ', now ₹' .
                                    number_format($serverUnitCost, 2) .
                                    '). Your payment was not recorded — please refresh the purchase page and try again.'
                                );
                                return redirect()->to('payments/acknowledge');
                            }

                            // Authoritative — overwrite client values
                            $perUnitCost = $serverUnitCost;
                            $bamt        = $perUnitCost * $soldUnits;
                        }
                    }
                }
                
                // --- ADDED TDS SECURE SERVER-SIDE LOGIC ---
                // RoI discount (if a valid RoI code was applied on the frontend)
                $roi_code            = isset($post['roi_code'])            ? trim($post['roi_code'])            : '';
                // Never the page's figures: set below only from a valid ROI code and the plan's own % off.
                $roi_percent         = 0.0;
                $roi_discount_amount = 0.0;

                // Server-side guard: recalculate the RoI discount from DB if a code was provided.
                // Per-plan ROI multipliers are honoured: the effective % is
                //   headline % × multiplier_for_plan
                // (e.g. 18% ROI on Company Instl. with multiplier 0.6667 = 12%).
                if (!empty($roi_code)) {
                    $roiRecord = $this->roiCodeModel->where('code', strtoupper($roi_code))
                                                    ->where('is_active', 1)
                                                    ->first();
                    // ROI codes are project-specific: a code may only be applied
                    // to a purchase in its own project. Checked HERE as well as
                    // in applyRoi() because this is the authoritative recompute —
                    // the AJAX preview can be bypassed by posting directly.
                    if ($roiRecord && \App\Models\RoiCodeModel::projectBlockReason($roiRecord, (int) $project_id) !== null) {
                        $roiRecord = null;
                    }
                    if ($roiRecord) {
                        // Derive plan from POST. Manual Bank/UPI path doesn't
                        // always send `plan` explicitly; fall back via payment_method.
                        $planForRoi = strtolower((string)($post['plan'] ?? ''));
                        if ($planForRoi === '') { $planForRoi = strtolower(trim((string)($post['plan_name'] ?? ''))); }   // the page sends plan_name
                        if ($planForRoi === '') {
                            $pmRaw = strtolower((string)($post['paymentMethod'] ?? ''));
                            if (str_contains($pmRaw, '90 days plan')) $planForRoi = '90day';
                            else if (str_contains($pmRaw, 'company emi') || str_contains($pmRaw, 'company instl')) $planForRoi = 'emi';
                            else $planForRoi = 'part';
                        }
                        $headlinePct  = (float)$roiRecord['roi_percent'];
                        $effectivePct = \App\Models\RoiCodeModel::effectivePercentForPlan($roiRecord, $planForRoi);
                        $roi_percent         = $effectivePct;
                        $roi_discount_amount = $bamt * ($effectivePct / 100);
                    } else {
                        // Code invalid — ignore any frontend-supplied values
                        $roi_code            = '';
                        $roi_percent         = 0.0;
                        $roi_discount_amount = 0.0;
                    }
                }

                // The plan's own % off the total (Payment Plans › "% off"), added to any ROI code. Kept in the
                // ROI discount figures, so receipts, the ledger and refunds read it like any other discount.
                if (!$isRegistrationPayment) {
                    $planPctOff = (new \App\Services\PlanCatalogueService())->purchasePercentOff(
                        (int) $project_id, (string) ($post['plan'] ?? '') ?: (string) ($post['plan_name'] ?? ''),
                        (int) ($post['plot_id'] ?? 0), (int) ($post['house_type_id'] ?? 0)
                    );
                    $roi_percent         += $planPctOff;
                    $roi_discount_amount += round($bamt * $planPctOff / 100, 2);
                }

                // ─────────────────────────────────────────────────────────────
                // Final amount calculations.
                //
                // Convention (applies uniformly across ALL plans and ALL payment
                // methods — Gateway, Bank Transfer, UPI, Coupon):
                //
                //   amount_billed = Gross − ROI − Coupon         (the Net Investment)
                //   tds_amount    = 1% × amount_billed           (informational only;
                //                                                 paid separately by user,
                //                                                 NEVER deducted)
                //   balance       = amount_billed − amount_paid  (simple: what's left)
                //
                // The ROI / Coupon amounts are stored as separate reference columns
                // (`roi_discount_amount`, `coupon_applied_amount`) for audit, but
                // they are NOT used in the balance formula — they're already baked
                // into `amount_billed`.
                // ─────────────────────────────────────────────────────────────

                $is_coupon   = $post['is_coupon'] ?? '0';

                // ── Credit note: validated HERE, never trusted from the form ──
                // The manual path used to take `is_coupon` and the discount
                // straight from hidden fields and recorded the coupon CODE only
                // in `transid` when the note covered everything. A note used
                // together with a bank / UPI payment therefore never had its
                // code recorded, so usage was never counted (times_used stayed 0
                // and the same note could be spent again and again) and the
                // discount itself was whatever the browser said it was.
                // The code now arrives in its own field and goes through the same
                // gates as the gateway path.
                $coupon    = strtoupper(trim((string) ($post['coupon_code'] ?? '')));
                $couponAmt = 0.0;
                if ($is_coupon == '1') {
                    if ($coupon === '' && ($post['paymentMethod'] ?? '') === 'CouponCode') {
                        $coupon = strtoupper(trim((string) ($post['transid'] ?? '')));   // legacy full-cover submit
                    }
                    $couponCheck = $coupon === ''
                        ? ['ok' => false, 'message' => 'Credit note code is missing. Please re-apply your credit note and try again.']
                        : $this->_validateCoupon($coupon, (float) $bamt, $user);
                    if (!$couponCheck['ok']) {
                        if (!$isRegistrationPayment) { $this->projectModel->update($project_id, ['is_processing_payment' => '0']); }
                        $this->session->setFlashdata('error', $couponCheck['message']);
                        return redirect()->to('properties/purchase');
                    }
                    $couponAmt = (float) $couponCheck['discount'];
                    if ($isRegistrationPayment) {
                        $couponAmt = min($couponAmt, max(0.0, (float) $bamt - 100));   // at least ₹100 stays payable
                    }
                }

                // CouponCode is the payment method only when NOTHING is left to
                // pay today. (It used to test `coupon >= amount paid`, which a
                // credit note almost always satisfies now that it is deducted from
                // today's payment — so a bank transfer with a note was relabelled
                // 'CouponCode' and its receipt was thrown away.)
                if ($is_coupon == '1' && $pamt <= 0.009) {
                    $paymentmethod = 'CouponCode';
                } else {
                    $paymentmethod = $post['paymentMethod'];
                }

                // Net (billed) = Gross − ROI − Coupon. Clamp non-negative.
                $netBilled = max(0, $bamt - $roi_discount_amount - $couponAmt);

                // TDS = 1% of Net Billed. Informational only — NOT deducted from
                // balance or amount_paid. The user pays this separately to the
                // tax authority and informs the company via the dashboard.
                // Registration carries no TDS. Decided by WHAT THIS PAYMENT IS,
                // never by its amount: the fee is configurable (see
                // getBrokerRegFee), so the old `$bamt == 8100` test silently
                // stopped matching when the fee moved to ₹5,100 and started
                // stamping 1% TDS on every bank-transfer registration — while
                // the gateway path, which asks the same question properly,
                // charged 0%. Same rule as initiateGatewayPayment() now.
                $isFirstTimeBroker = $isRegistrationPayment;
                $tds_percentage    = $isFirstTimeBroker ? 0.00 : 1.00;
                $tds_amount        = round($netBilled * ($tds_percentage / 100), 2);

                // Balance = Net Billed − Amount Paid today.
                $calculated_balance = max(0, $netBilled - $pamt);

                // Prepare data for the model
                // $data = [
                //     'id_user'                   => $userid,
                //     'project_id'                => $post['project_id'],
                //     'transaction_id'            => $post['transid'],
                //     'amount_billed'             => $bamt,
                //     'amount_paid'               => $pamt,
                //     'sold_units'                => $post['sold_units'],
                //     'balance'                   => (float)$bamt - (float)$pamt,
                //     'payment_method'            => $paymentmethod,
                //     'broker_investor'           => $post['brokerorinvestor'],
                //     'sponsor_id'                => $post['sponsor'],
                //     'payment_date'              => $datetime,
                //     'notes'                     => '',
                //     'is_coupon'                 => $is_coupon,
                //     'coupon_applied_amount'     => $post['coupon_applied_amount']
                // ];

                // Derive the plan from POST. Frontend sends 'plan' (part/90day/emi/broker)
                // explicitly; if missing (legacy clients), fall back to inspecting
                // the payment_method string for known prefixes.
                $planForRow = strtolower(trim((string)($post['plan'] ?? '')));
                $planName = strtolower(trim((string)($post['plan_name'] ?? '')));
                $knownPlans = ['part', '90day', 'emi', 'broker', 'full', 'milestone'];
                // The purchase page sends the chosen plan as plan_name (there was
                // no `plan` field on the bank / UPI form), so read that before
                // guessing. Guessing from the payment method turned a Full Payment
                // into 'part'.
                if (!in_array($planForRow, $knownPlans, true) && in_array($planName, $knownPlans, true)) {
                    $planForRow = $planName;
                }
                // Only a plan the page actually named may drive the server's
                // pay-today correction below; a guessed one must never rewrite
                // what the member paid.
                // The admin's own plan, switched on for this project, is kept as named.
                if (!in_array($planForRow, $knownPlans, true) && !$isRegistrationPayment) {
                    foreach ([$planForRow, $planName] as $cand) {
                        if ($cand !== '' && (new \App\Models\PaymentPlanModel())->where('project_id', (int) $project_id)->where('code', $cand)
                                ->where('superseded_by', null)->where('is_active', 1)->countAllResults() > 0) {
                            $planForRow = $cand;
                            $knownPlans[] = $cand;
                            break;
                        }
                    }
                }
                $planIsKnown = in_array($planForRow, $knownPlans, true);
                // 'full' must be listed, or the fallback below silently rewrites
                // a Full Payment purchase to 'part' — which would give it Part
                // Pay's 30-day window instead of its own 7-day one.
                if (!in_array($planForRow, $knownPlans, true)) {
                    $pmLow = strtolower((string)$paymentmethod);
                    if (str_contains($pmLow, '90 days plan'))                                       $planForRow = '90day';
                    else if (str_contains($pmLow, 'company emi') || str_contains($pmLow, 'company instl')) $planForRow = 'emi';
                    else                                                                            $planForRow = 'part';
                }

                // ── Today's payment is the server's figure for fixed plans ─────
                // Same rule as the gateway path: plan initial less the validated
                // credit note. A stale or tampered page can no longer record a
                // different amount_paid (and so a wrong balance).
                if ($planIsKnown && !$isRegistrationPayment && in_array($planForRow, ['part', '90day', 'emi'], true) && (int) $soldUnits > 0) {
                    $expectedToday = (new \App\Services\PlanCatalogueService())
                        ->minimumFirstPayment((int) $project_id, $planForRow, (int) $soldUnits, (float) $couponAmt);
                    if ($expectedToday !== null && abs($pamt - round($expectedToday)) > 0.5) {
                        log_message('info', '[Purchase] pay-today recomputed for user ' . $userid
                            . ' — client=' . $pamt . ' server=' . round($expectedToday) . ' plan=' . $planForRow);
                        $pamt = (float) round($expectedToday);
                        $calculated_balance = max(0, $netBilled - $pamt);
                        $paymentmethod = ($is_coupon == '1' && $pamt <= 0.009) ? 'CouponCode' : $post['paymentMethod'];
                    }
                }

                // ── The first payment on a unit purchase is made ONLINE only ──
                // Bank Transfer / UPI are no longer offered on the purchase screen, so a hand-made
                // request must not get around that. A purchase fully covered by a credit note / coupon
                // (CouponCode — nothing left to pay) and broker registration are exempt. The balance is
                // paid later from Pay Now, which has its own manual channels.
                if (!$isRegistrationPayment && $paymentmethod !== 'CouponCode' && (int) $soldUnits > 0) {
                    $this->session->setFlashdata('error',
                        'The first payment for a unit purchase is made online. Please choose Pay Online.');
                    $this->projectModel->update($project_id, ['is_processing_payment' => '0']);
                    return redirect()->to('properties/purchase');
                }

                // ── Full Payment: server-side floor on the FIRST payment ──────
                // The client caps this too, but the client is not the authority.
                // Units are booked when the first payment is approved, so without
                // this a crafted POST could hold a whole project's inventory for
                // ₹100. Floor is ₹91,000, or the total when that is smaller — a
                // single-unit purchase below the floor must stay payable.
                if ($planForRow === 'full') {
                    $fullFloor = min((new \App\Services\PlanCatalogueService())->fullPlanMinFirst((int) $project_id, (float) self::FULL_PLAN_MIN_FIRST), $netBilled);
                    if ($netBilled > 0 && $pamt + 0.01 < $fullFloor) {
                        $this->session->setFlashdata('error',
                            'The first payment on a Full Payment purchase must be at least ₹'
                            . number_format($fullFloor, 0) . '.');
                        if (!$isRegistrationPayment) { $this->projectModel->update($project_id, ['is_processing_payment' => '0']); }
                        return redirect()->to('properties/purchase');
                    }
                }

                // Human-readable notes string carrying the plan name — kept for
                // back-compat with code that reads `notes` to detect the plan
                // (PaymentModel::detectPlan() falls back to this when the new
                // `plan` column is NULL on older rows).
                // For broker registration, preserve the discount-aware notes
                // the frontend already built (e.g. "Broker Registration with
                // Applied discount of Rs. 5000"). Don't overwrite it with
                // the generic '{plan} initial via {method}' template.
                $planNoteMap = [
                    'part'   => 'Part Payment initial via ' . $paymentmethod,
                    '90day'  => '90 Days Plan initial via ' . $paymentmethod,
                    'emi'    => 'Company Instl. initial via ' . $paymentmethod,
                    // Without this the one plan the member chose by name was the
                    // one their history did not name, falling through to the
                    // generic 'Initial payment via …' below.
                    'full'   => 'Full Payment initial via ' . $paymentmethod,
                    'milestone' => 'Milestone Plan initial via ' . $paymentmethod,
                    'broker' => (string)($post['notes'] ?? 'Broker Registration'),
                ];
                $planNote = $planNoteMap[$planForRow] ?? ('Initial payment via ' . $paymentmethod);
                // Tag the payment with the note it spent, so usage can always be
                // traced back from payments (CouponModel::countRealUses).
                if ($is_coupon == '1' && $coupon !== '') {
                    $planNote .= ' | CN:' . $coupon;
                }
                 
                // Prepare data for the model.
                //   amount_billed → $netBilled (= Gross − ROI − Coupon, the "Net Investment")
                //   roi_discount_amount / coupon_applied_amount → audit references
                //   plan         → primary source of truth for the user's chosen plan
                //   notes        → secondary (human-readable + back-compat detection)
                $data = [
                    'id_user'                   => $userid,
                    'project_id'                => $project_id,
                    'transaction_id'            => $post['transid'],
                    'amount_billed'             => $netBilled,
                    'tds_percentage'            => $tds_percentage,
                    'tds_amount'                => $tds_amount,
                    'amount_paid'               => $pamt,
                    'sold_units'                => $post['sold_units'],
                    'balance'                   => $calculated_balance,
                    'payment_method'            => $paymentmethod,
                    'plan'                      => $planName,                           //$planForRow,
                    'broker_investor'           => $boi,
                    'sponsor_id'                => $post['sponsor'],
                    'payment_date'              => $datetime,
                    'notes'                     => $planNote,
                    'is_coupon'                 => $is_coupon,
                    'coupon_applied_amount'     => $couponAmt,
                    'roi_code'                  => $roi_code,
                    'roi_percent'               => $roi_percent,
                    'roi_discount_amount'       => $roi_discount_amount,
                    // House builder: the designed house and its price, as on the gateway path
                    'house_config'              => ! empty($projectInfo['house_quote'] ?? null) ? json_encode($projectInfo['house_quote'], JSON_UNESCAPED_UNICODE) : null,
                    // Consumes the one-time token checked at the top of this
                    // method. NULL (not '') when the form did not send one, so
                    // the UNIQUE index ignores it — MySQL allows many NULLs.
                    'request_token'             => $requestToken !== '' ? $requestToken : null,
                ];

                // One generator, shared with the gateway path. This was a second
                // copy of the same logic, so a fix to one silently left the
                // other wrong.
                $nextSaleId = $this->_nextSaleId();

                // Get the uploaded file

                $file = $this->request->getFile('payment_pic');
                // var_dump($file);exit();
                // --- Step 1: Validation ---
                $validationRules = [
                    'transid'        => 'required|min_length[12]|max_length[30]',
                    'payment_pic'       => [
                        'uploaded[payment_pic]',
                        // ADDED application/pdf TO THE MIME TYPES BELOW:
                        'mime_in[payment_pic,image/jpg,image/jpeg,image/png,image/gif,image/webp,image/avif,application/pdf]',
                        'max_size[payment_pic,5120]', // Max size of 5MB
                    ],
                ];
                $validRules = [
                    'transid'        => 'required|min_length[12]|max_length[30]',
                ];

                if ($paymentmethod === 'CouponCode'){   // Credit note covers the whole payment: no receipt exists.
                    if (! $this->validate($validRules)) {
                        // If validation fails, redirect back with input and errors
                        if (!$isRegistrationPayment) {
                            $this->projectModel->update($project_id, ['is_processing_payment' => '0']);
                        }
                        return redirect()->to('properties/purchase')->withInput()
                            ->with('error', esc(implode(' ', $this->validator->getErrors())));
                    } else {
                        $data['payment_pic'] = 'uploads/receipt_123.jpg';
                    }
                    
                }else {
                    if (! $this->validate($validationRules)) {
                        // If validation fails, redirect back with input and errors
                        if (!$isRegistrationPayment) {
                            $this->projectModel->update($project_id, ['is_processing_payment' => '0']);
                        }
                        // UploadedFile objects inside the validator cannot be serialized into a session.
                        return redirect()->to('properties/purchase')->withInput()
                            ->with('error', esc(implode(' ', $this->validator->getErrors()))
                                . ' Please reselect your receipt (image or PDF, up to 5 MB).');
                    } else {
                        // --- Step 2: Image Upload ---
                        //
                        // ABSOLUTE destination, and the stored path is relative
                        // to the docroot so base_url() resolves it.
                        //
                        // This used to move() to the RELATIVE path
                        // 'public/uploads/', which resolves against the working
                        // directory — the docroot under one server config, its
                        // parent under another. The row always said
                        // 'public/uploads/<name>', so on one machine the URL
                        // found the file and on another it 404'd, and the
                        // verification modal showed a broken image with nothing
                        // to explain it. FCPATH is the docroot by definition, so
                        // there is nothing left to depend on.
                        //
                        // Old rows are still readable — receiptUrl() tests both
                        // shapes on disk.
                        if ($file->isValid() && ! $file->hasMoved()) {

                            // Random name: the member's filename is untrusted
                            // input and collisions are silent data loss.
                            // Outside the docroot: a receipt shows bank details
                            // and the payer's name, and must not be fetchable by
                            // anyone holding the URL. Served via /secure/receipt.
                            helper('upload');
                            $data['payment_pic'] = store_private_upload($file);
                        }
                    }
                }

                

                // Add the generated sale_id to the payment data
                $data['sale_id'] = $nextSaleId;

                // ── PLOT-3: claim the chosen plot for this sale (plot projects) ──
                // Atomic hold; fails if the plot was just taken or the size does
                // not match the billed units.
                $plotIdIn = $isRegistrationPayment ? 0 : (int) ($post['plot_id'] ?? 0);
                if ($plotIdIn > 0) {
                    $hold = (new \App\Models\ProjectPlotModel())
                        ->holdForSale($project_id, $plotIdIn, (string) $nextSaleId, (int) $userid, (int) ($post['sold_units'] ?? 0), (int) ($post['house_type_id'] ?? 0));
                    if (!$hold['ok']) {
                        $this->session->setFlashdata('error', $hold['error']);
                        return redirect()->to('payments/acknowledge');
                    }
                }

                // Insert the data into the database.
                //
                // Wrapped because payments.request_token is UNIQUE: a second,
                // truly concurrent submission of the same purchase gets a 1062
                // here instead of a duplicate row. That is the success case for
                // this guard, not an error — the money was already recorded, so
                // send the user to their existing sale. Any other exception is a
                // real failure and falls through to the error path below.
                try {
                    $inserted = (bool) $this->paymentModel->insert($data);
                } catch (\Throwable $e) {
                    if (\App\Models\PaymentModel::isDuplicateKeyError($e)) {
                        $already = $this->paymentModel->findByRequestToken($requestToken);
                        log_message('info', '[Purchase] Concurrent duplicate rejected by unique index for user '
                            . $userid . ' — token ' . $requestToken
                            . ($already ? ' (kept payment ' . $already['id'] . ')' : ''));
                        // Release the plot hold this losing request took out, or
                        // the parcel would stay reserved against a sale that was
                        // never recorded.
                        if (!empty($plotIdIn) && $plotIdIn > 0) {
                            (new \App\Models\ProjectPlotModel())->releaseForSale((string) $nextSaleId);
                        }
                        if (!$isRegistrationPayment) { $this->projectModel->update($project_id, ['is_processing_payment' => '0']); }
                        $this->session->setFlashdata('success',
                            'This purchase has already been recorded'
                            . ($already ? ' as ' . esc($already['sale_id']) : '')
                            . '. You have not been charged twice.');
                        return redirect()->to('payments/acknowledge');
                    }
                    throw $e;
                }

                if ($inserted){                                //INSET Payment Data to Payment Table
                    // Real-time: staff see it in their queue, the member gets a
                    // receipt. The row is committed, so this cannot un-record it.
                    (new \App\Services\PaymentNotifier())->submitted(
                        $data + ['id' => (int) $this->paymentModel->insertID()]
                    );

                    //MArk user as Investor if $post['upgradeToInvestor'] == '1'
                    if ( $post['apinv'] == '0') {
                        $verifiedVal = $this->resolveVerifiedAfterPayment((int)$userid);
                        $udata = [
                        'verified' => $verifiedVal       //First payment → 11; later → unchanged
                        ];
                        $this->userModel->update($userid, $udata);
                        $this->session->set('verified', $verifiedVal);
                    }
                    
                    //Update Coupon Usage
                    if ($is_coupon == '1'){
                        // Pass the redeeming user so an unassigned bulk broker
                        // coupon gets its real owner stamped on at this point.
                        // For regular coupons this context is simply ignored.
                        $redeemer = [
                            'user_id'  => $userid,
                            'ref_code' => $user['ref_code'] ?? '',
                            'name'     => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
                        ];
                        $updateSuccess = $this->couponModel->incrementUsage($coupon, $redeemer);     //Update using Coupon Code
                    }

                    // Update RoI code usage on the same event. Previously never
                    // incremented anywhere, so usage_limit was unenforceable.
                    if (!empty($roi_code)) {
                        // insert() above returns bool here, so the row id is read
                        // from the model rather than assumed to be in scope.
                        $this->_finalizeRoiUsage(
                            $roi_code,
                            (int) $userid,
                            (int) ($this->paymentModel->getInsertID() ?: 0)
                        );
                    }
                    //Set is_processing_payment back to 0
                    $prdata = [
                        'is_processing_payment' => '0'
                    ];
                    if (!$isRegistrationPayment) { $this->projectModel->update($project_id, $prdata); }

                    //Send payment under verification acknowledgement to the user
                    // 2. Send the verification email
                    $emailService = new \App\Services\EmailService();
                    $emailService->sendPaymentAckEmail(
                        $user['email'], 
                        $coupon,                   //Basically Transaction ID
                        $bamt,
                        $pamt,
                        $paymentmethod,
                        $user['first_name'].' '.$user['last_name'],
                        // Name the project the payment was for — a member may
                        // have payments in flight on more than one.
                        $isRegistrationPayment ? 'Broker Registration' : (string) ($this->projectModel->find((int) $project_id)['project_name'] ?? '')
                    ); 
                    
                    //Show Success message in FlastData. redirect to payment acknowledgement screen.
                    $this->session->setFlashdata('success', 'Congratulations for becoming a member of our growing community. Your Payment is under verification.<br>An acknowledgement will be sent via email once the payment is verified by our accounts team. <br> Once Verified, you are required to <b>complete your Profile and KYC Document Upload to proceed with Registry Process</b>.');
                    // Redirect to a success page or project list
                    return redirect()->to('payments/acknowledge');
                }
                    

                // With DBDebug off, CI4 returns false rather than throwing, so the
                // duplicate-key catch above never fires. If the token is present
                // now, a concurrent request recorded this purchase — that is the
                // guard working, not a failure, so say so instead of alarming the
                // buyer about money they did pay.
                if ($requestToken !== '') {
                    $already = $this->paymentModel->findByRequestToken($requestToken);
                    if ($already) {
                        log_message('info', '[Purchase] Duplicate detected via insert=false for user '
                            . $userid . ' — kept payment ' . $already['id']);
                        if (!$isRegistrationPayment) { $this->projectModel->update($project_id, ['is_processing_payment' => '0']); }
                        $this->session->setFlashdata('success',
                            'This purchase has already been recorded as '
                            . esc($already['sale_id']) . '. You have not been charged twice.');
                        return redirect()->to('payments/acknowledge');
                    }
                }

                //Show Success message in FlastData. redirect to payment acknowledgement screen.
                $this->session->setFlashdata('error', 'Some Error while uploading payment. Contact Admin for payment verification.');
                // Redirect to a success page or project list
                return redirect()->to('payments/acknowledge');


            // } else {
            //     printf('ELSE');
            //     var_dump($ipp['is_processing_payment']);exit();
            // }

            
        } else {
            //Show ERROR message in FlastData. redirect to payment acknowledgement screen.
            $this->session->setFlashdata('error', 'ERROR P02: Some Error while uploading payment.<br/>Kindly try again after some time.<br/>In case of repeated failure, contact at <b>admin@nivaragrand.com</b> with your user details, payment data and screenshots.');
            // Redirect to a success page or project list
            return redirect()->to('properties/purchase');
        }
        
    }

    /**
     * Compute the current unit cost for a project, factoring in:
     *
     *   1. The "effective sold" count — `projects.units_sold` (which only
     *      counts Approved payments) PLUS the sum of `sold_units` from any
     *      `payments` rows still in status 'New' (paid but pending accounts
     *      verification). This means pricing reacts the moment a buyer's
     *      payment lands in the queue, not only after admin verification.
     *      Pending and Rejected rows are deliberately excluded.
     *
     *   2. The `project_pricing_tiers` table, which defines tiered pricing
     *      ranges (start_unit..end_unit) each with their own increase rule
     *      (percentage/amount + step size). The active tier is selected by
     *      where the next-to-be-sold unit falls.
     *
     *      Falls back to the legacy single-rule logic on `projects` columns
     *      if no tier rows exist for this project.
     *
     *   3. The "use new tier" boundary policy — if the buyer's selected qty
     *      would cross a tier boundary, the entire purchase is priced at the
     *      higher tier. Charge per-unit price returned here is the price the
     *      *next* committed unit would be sold at.
     *
     * Returned array (on top of the project row) adds:
     *   - current_value             : per-unit price as a number-formatted string ("110,000.00")
     *   - current_value_raw         : per-unit price as a float (110000.00)
     *   - effective_units_sold      : units_sold + sum(New payments)
     *   - units_left_total          : total_units - effective_units_sold
     *   - units_left_at_current_step: units left in the current pricing step
     *                                  before the next price bump
     *   - current_tier_label        : human label e.g. "Tier 1 (1-25000)"
     *   - current_status            : 'Available' | 'SoldOut'
     */
    public function getCurrentUnitCost($project_id, int $plotId = 0)
    {
        $calc = $this->computeUnitCost($project_id);
        if ($calc) {
            // Price steps by area sold: the rate for this plot (same rule as ProjectPricingService::calculate).
            $db = \Config\Database::connect();
            \App\Services\ProjectPricingService::applySlabs($calc, $db, \App\Services\ProjectPricingService::plotSize($db, $plotId));
            // Housing: the house's own price (plot + building cost), not the project rate.
            \App\Models\ProjectPlotModel::applyHousePricing($calc, $calc, $plotId);
            \App\Models\ProjectPlotModel::applyShopPricing($calc, $plotId);   // shop plots: the shop rate
        }

        return $calc;
    }

    private function computeUnitCost($project_id)
    {
        $project = $this->projectModel->where('id', $project_id)->first();
        if (!$project) {
            return null;
        }

        $totalUnits = (int) $project['total_units'];
        $basePrice  = (float) $project['unit_base_price'];

        // ── 1. Effective sold count (Approved + in-verification) ──────────────
        // `units_sold` already represents Approved payments. Add the in-queue
        // (status 'New' AND 'AVerified') payments so pricing reflects committed
        // inventory across BOTH stages of the maker-checker flow — a payment
        // that cleared Stage A but not Stage B is still committed inventory.
        $approvedSold = (int) $project['units_sold'];

        $db = \Config\Database::connect();
        $newRow = $db->table('payments')
            ->selectSum('sold_units', 'newSold')
            ->where('project_id', $project_id)
            ->whereIn('status', PaymentModel::PENDING_VERIFICATION_STATUSES)
            ->get()
            ->getRowArray();
        $newSold = (int) ($newRow['newSold'] ?? 0);

        $effectiveSold = $approvedSold + $newSold;
        // Cap at total just in case (shouldn't happen but defensive)
        if ($effectiveSold > $totalUnits) $effectiveSold = $totalUnits;

        $project['effective_units_sold'] = $effectiveSold;
        $project['units_left_total']     = max(0, $totalUnits - $effectiveSold);
        $project['current_status']       = ($effectiveSold < $totalUnits) ? 'Available' : 'SoldOut';

        // ── 2. Load active tier from project_pricing_tiers ────────────────────
        // The "next unit" is what the buyer is about to buy — we use that as
        // the lookup key into the tier table.
        $nextUnitNumber = $effectiveSold + 1;

        $tier = $db->table('project_pricing_tiers')
            ->where('project_id', $project_id)
            ->where('start_unit <=', $nextUnitNumber)
            ->where('end_unit >=', $nextUnitNumber)
            ->orderBy('start_unit', 'ASC')
            ->limit(1)
            ->get()
            ->getRowArray();

        // ── 3. Compute the current price and step headroom ────────────────────
        if ($tier) {
            // Tier-aware pricing.
            $tierStart      = (int)   $tier['start_unit'];
            $tierEnd        = (int)   $tier['end_unit'];
            $increaseValue  = (float) $tier['increase_value'];
            $increaseType   =          $tier['increase_type'];   // 'percentage' | 'amount'
            $increaseStep   = max(1, (int) $tier['increase_step']);

            // Walk all tiers up to and including the active one.
            $allTiers = $db->table('project_pricing_tiers')
                ->where('project_id', $project_id)
                ->where('start_unit <=', $nextUnitNumber)
                ->orderBy('start_unit', 'ASC')
                ->get()
                ->getResultArray();

            $currentPrice = $basePrice;
            $stepsTakenInActiveTier = 0;

            foreach ($allTiers as $t) {
                $tStart  = (int)   $t['start_unit'];
                $tEnd    = (int)   $t['end_unit'];
                $tStep   = max(1, (int) $t['increase_step']);
                $tValue  = (float) $t['increase_value'];
                $tType   =          $t['increase_type'];

                // ── Boundary-based bump count ───────────────────────────────
                // A tier T defines step-boundaries at:
                //     tStart, tStart + tStep, tStart + 2*tStep, ...
                // Each crossed boundary applies the tier's increase rule once.
                // Entering the tier (allotting unit tStart to a buyer) IS
                // the first boundary, so the rule applies on tier entry.
                $bumps = 0;
                if ($nextUnitNumber >= $tStart) {
                    $highestConsidered = min($nextUnitNumber, $tEnd);
                    $bumps = intdiv($highestConsidered - $tStart, $tStep) + 1;
                }

                for ($i = 0; $i < $bumps; $i++) {
                    if ($tType === 'percentage') {
                        $currentPrice += $currentPrice * ($tValue / 100);
                    } else {
                        $currentPrice += $tValue;
                    }
                }

                // Track how many bumps in the active tier (for step headroom)
                if ($tStart === $tierStart && $tEnd === $tierEnd) {
                    $stepsTakenInActiveTier = $bumps;
                }
            }

            // ── Step headroom: units between latest boundary and next ──
            // Latest boundary in active tier: tierStart + (bumps - 1) * step
            // Next boundary:                  tierStart + bumps * step
            // Units sharing the current price = nextBoundary - nextUnitNumber
            if ($stepsTakenInActiveTier > 0) {
                $nextBoundary = $tierStart + $stepsTakenInActiveTier * $increaseStep;
                $unitsLeftAtThisStep = max(0, $nextBoundary - $nextUnitNumber);
            } else {
                $unitsLeftAtThisStep = max(0, $tierStart - $nextUnitNumber);
            }

            // Don't let it exceed the tier itself or the project total
            $unitsLeftInTier  = max(0, $tierEnd - $effectiveSold);
            $unitsLeftAtThisStep = min($unitsLeftAtThisStep, $unitsLeftInTier, $project['units_left_total']);

            // ── PRICE PROMOTION ─────────────────────────────────────────────
            // When the current step has fewer than MAX_LOT (10) units left,
            // promote to the next step's price. The user transacts a full lot
            // at the higher rate (residual of current step + balance from next
            // step all at the promoted price). Skipped when project headroom
            // < MAX_LOT (project nearing sold-out).
            $MAX_LOT = self::MAX_UNITS_PER_TXN_DEFAULT;
            $displayPrice    = $currentPrice;
            $displayStepLeft = $unitsLeftAtThisStep;
            $promoted        = false;
            $nextTierPrice   = null;
            $nextTierLabel   = null;

            if ($unitsLeftAtThisStep > 0
                && $unitsLeftAtThisStep < $MAX_LOT
                && (int)$project['units_left_total'] >= $MAX_LOT) {

                $afterStepSold = $effectiveSold + $unitsLeftAtThisStep;
                $nextTier      = $tier;
                if ($afterStepSold >= $tierEnd) {
                    // Crossing into next tier
                    $nextTier = $db->table('project_pricing_tiers')
                        ->where('project_id', $project_id)
                        ->where('start_unit <=', $afterStepSold + 1)
                        ->where('end_unit >=',   $afterStepSold + 1)
                        ->orderBy('start_unit', 'ASC')
                        ->limit(1)
                        ->get()
                        ->getRowArray();
                }

                if ($nextTier) {
                    $bumpType  = $nextTier['increase_type'];
                    $bumpValue = (float)$nextTier['increase_value'];
                    if ($bumpType === 'percentage') {
                        $displayPrice = $currentPrice + $currentPrice * ($bumpValue / 100);
                    } else {
                        $displayPrice = $currentPrice + $bumpValue;
                    }
                    $nextTierLabel = 'Tier ' . $nextTier['id']
                        . ' (' . (int)$nextTier['start_unit'] . '-' . (int)$nextTier['end_unit'] . ')';
                    $nextTierPrice = round($displayPrice, 2);
                }

                $displayStepLeft = min($MAX_LOT, (int)$project['units_left_total']);
                $promoted        = true;
            }

            $displayPriceInt = (int) round($displayPrice);
            $project['current_value_raw']           = $displayPriceInt;
            $project['current_value']               = number_format($displayPriceInt, 0, '.', '');
            $project['units_left_at_current_step']  = $displayStepLeft;
            $project['price_promoted']              = $promoted;
            $project['next_tier_price']             = $nextTierPrice ? (int) round($nextTierPrice) : null;
            if ($promoted && $nextTierLabel) {
                $project['current_tier_id']    = 0;
                $project['current_tier_label'] = $nextTierLabel;
            } else {
                $project['current_tier_id']    = (int)$tier['id'];
                $project['current_tier_label'] = 'Tier ' . $tier['id'] . ' (' . $tierStart . '-' . $tierEnd . ')';
            }

        } else {
            // ── Fallback: legacy single-rule pricing on the projects row ──
            // (Used when no project_pricing_tiers row exists.)
            $increaseThreshold = max(1, (int) $project['price_increase_threshold']);
            $priceIncreaseUnit = $project['price_increase_unit'];
            $increaseValue     = (float) $project['price_increase_value'];

            $stepsCompleted = intdiv($effectiveSold, $increaseThreshold);
            $currentPrice   = $basePrice;
            for ($i = 0; $i < $stepsCompleted; $i++) {
                if ($priceIncreaseUnit === 'percentage') {
                    $currentPrice += $currentPrice * ($increaseValue / 100);
                } else {
                    $currentPrice += $increaseValue;
                }
            }

            $unitsBeforeNextStep = ($stepsCompleted + 1) * $increaseThreshold;
            $unitsLeftAtThisStep = max(0, $unitsBeforeNextStep - $effectiveSold);
            $unitsLeftAtThisStep = min($unitsLeftAtThisStep, $project['units_left_total']);

            // ── Price promotion (legacy single-rule path) ──────────────────
            $MAX_LOT         = self::MAX_UNITS_PER_TXN_DEFAULT;
            $displayPrice    = $currentPrice;
            $displayStepLeft = $unitsLeftAtThisStep;
            $promoted        = false;
            $nextTierPrice   = null;

            if ($unitsLeftAtThisStep > 0
                && $unitsLeftAtThisStep < $MAX_LOT
                && (int)$project['units_left_total'] >= $MAX_LOT) {
                if ($priceIncreaseUnit === 'percentage') {
                    $displayPrice = $currentPrice + $currentPrice * ($increaseValue / 100);
                } else {
                    $displayPrice = $currentPrice + $increaseValue;
                }
                $nextTierPrice   = round($displayPrice, 2);
                $displayStepLeft = min($MAX_LOT, (int)$project['units_left_total']);
                $promoted        = true;
            }

            $displayPriceInt = (int) round($displayPrice);
            $project['current_value_raw']          = $displayPriceInt;
            $project['current_value']              = number_format($displayPriceInt, 0, '.', '');
            $project['units_left_at_current_step'] = $displayStepLeft;
            $project['current_tier_label']         = 'Default (legacy)';
            $project['current_tier_id']            = 0;
            $project['price_promoted']             = $promoted;
            $project['next_tier_price']            = $nextTierPrice ? (int) round($nextTierPrice) : null;
        }

        return $project;
    }

    /**
     * STAGE A queue (AccountsA / Admin): 'New' payments awaiting details
     * verification. Renders the shared queue view in stage 'A' mode, whose
     * action posts to markDetailsVerified().
     */
    public function paymentReceived() {
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A])) {
            $this->session->setFlashdata('error', 'This queue is for Accounts (A) — payment details verification.');
            return redirect()->to('/dashboard');
        }

        // ── DELIBERATELY NOT PROJECT-SCOPED ─────────────────────────────────
        // This is a work queue, not a report. Nothing in the schema ties staff
        // to projects — there is no users.project_id and no staff equivalent of
        // project_user_access, which governs what MEMBERS may see and buy. Every
        // verifier at GSIPL works across all projects.
        //
        // Scoping it split one person's inbox behind a picker they had to
        // remember to change, while the sidebar badge counted every project. The
        // badge read 5, the queue showed 2, and the other three sat unverified
        // with nothing on screen to say they existed. That is expensive: late
        // penalties accrue at 1%/day, and a broker cannot upgrade to Investor
        // until their registration payment is approved.
        //
        // Passing null shows every pending payment. The project column names
        // each row's project (and shows "—" for a registration fee, which
        // belongs to none), so nothing is lost by not filtering. The per-project
        // views — receipts, ledger, history, sales — are still scoped, because
        // that is where per-project numbers actually mean something.
        $payments = $this->paymentModel->findAllNewPayments(null);

        $data = [
            'title'    => 'Stage A — Verify Payment Details',
            'stage'    => 'A',
            'payments' => $payments,
        ];

        return view('payments/received', $data);
    }

    /**
     * STAGE B queue (AccountsB / Admin): 'AVerified' payments awaiting bank-
     * receipt confirmation + final approval. Renders the shared queue view in
     * stage 'B' mode (adds the bank-account picker), posting to
     * markVerifiedPayment().
     */
    public function paymentBankConfirm() {
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_B])) {
            $this->session->setFlashdata('error', 'This queue is for Accounts (B) — bank receipt confirmation.');
            return redirect()->to('/dashboard');
        }

        // All company bank accounts (active one listed first) so the checker can
        // record exactly which account the money actually landed in.
        $bankAccounts = (new \App\Models\CompanyBankModel())
            ->orderBy('is_active', 'DESC')->orderBy('bank_name', 'ASC')->findAll();

        // Not project-scoped, for the same reasons as Stage A above. Scoping
        // only Stage A would be worse than scoping neither: a payment would
        // appear in the first queue and then vanish from the second, mid-way
        // through the maker-checker flow that is supposed to guarantee two
        // people look at it.
        $data = [
            'title'        => 'Stage B — Confirm Bank Receipt & Approve',
            'stage'        => 'B',
            'payments'     => $this->paymentModel->findAllStageBPending(null),
            'bankAccounts' => $bankAccounts,
        ];

        return view('payments/received', $data);
    }

    public function paymentSent() {

        $data = [
            'title' => 'User Wise Sent Payments Details'
        ];

        return view('payments/sent', $data);
    }
    public function paymentReceivedHistory() {

        // Only verified money-in rows: Approved + Partial.
        $scope    = new \App\Services\ProjectScopeService();
        $today    = date('Y-m-d');
        $dateOrToday = static function ($value, string $fallback): string {
            $value = trim((string) $value);
            $date  = \DateTimeImmutable::createFromFormat('!Y-m-d', $value);

            return $date !== false && $date->format('Y-m-d') === $value
                ? $value
                : $fallback;
        };

        // Received History opens on today's ledger entries. Admins can choose a
        // single day or a date range with the calendar on this screen.
        $fromDate = $dateOrToday($this->request->getGet('from'), $today);
        $toDate   = $dateOrToday($this->request->getGet('to'), $fromDate);
        if ($toDate < $fromDate) {
            [$fromDate, $toDate] = [$toDate, $fromDate];
        }
        $toDateExclusive = (new \DateTimeImmutable($toDate))->modify('+1 day')->format('Y-m-d');

        // Resolve each receipt server-side: the view used to guess three URLs
        // and let the browser try them, which cannot distinguish "wrong path"
        // from "file is gone".
        $payments = $this->annotateReceipts(
            $this->paymentModel->findAllReceivedHistory($scope->resolve(), $fromDate, $toDateExclusive)
        );
        // var_dump($payments);exit();

        $data = array_merge([
            'title'       => 'User Wise Received Payments Details',
            'pageHeading' => 'All Received Payment Details',
            'cardHeading' => 'View All Received Payments',
            'payments'    => $payments,
            'fromDate'    => $fromDate,
            'toDate'      => $toDate,
        ], $scope->viewData());

        return view('payments/receivedhistory', $data);
    }

    public function paymentRejectHistory() {

        // Rejected + Abandoned payments (the non-received outcomes).
        $scope    = new \App\Services\ProjectScopeService();
        $payments = $this->annotateReceipts(
            $this->paymentModel->findAllRejectPayments($scope->resolve())
        );
        // var_dump($payments);exit();

        $data = array_merge([
            'title'       => 'User Wise Rejected & Abandoned Payments',
            'pageHeading' => 'Rejected & Abandoned Payments',
            'cardHeading' => 'View Rejected & Abandoned Payments',
            'payments'    => $payments
        ], $scope->viewData());

        // Reuse the modern Received-History view (handles all statuses).
        return view('payments/receivedhistory', $data);
    }

    /**
     * Recover a payment accidentally rejected/abandoned by staff.
     *
     * A Stage-B rejection has already passed Stage A, so it returns directly
     * to the bank-confirmation queue. An abandoned gateway attempt has not
     * been verified at all, therefore it must start at Stage A. This avoids
     * bypassing the maker-checker control while giving an administrator a safe
     * way to repair an accidental rejection.
     */
    public function reopenPaymentForReview()
    {
        if (! $this->request->getPost() || ! $this->roleAllowed([self::ROLE_ADMIN])) {
            $this->session->setFlashdata('error', 'Only an administrator can reopen a rejected payment.');
            return redirect()->to('payments/rejecthistory');
        }

        $id = (int) $this->request->getPost('payment_id');
        $payment = $this->paymentModel->find($id);
        if (! $payment || ! in_array((string) $payment['status'], ['Rejected', 'Abandoned'], true)) {
            $this->session->setFlashdata('error', 'That payment is no longer available for recovery.');
            return redirect()->to('payments/rejecthistory');
        }

        $wasStageAApproved = ! empty($payment['verified_a_at']) || ! empty($payment['verified_a_by']);
        $targetStatus = $wasStageAApproved ? 'AVerified' : 'New';
        $actor = (int) session()->get('user_id');
        $audit = '[' . date('Y-m-d H:i:s') . '] Reopened by administrator ' . $actor
            . ' from ' . $payment['status'] . ' to ' . $targetStatus . ' for verification.';

        $update = [
            'status' => $targetStatus,
            'rejection_reason' => null,
            'notes' => trim((string) ($payment['notes'] ?? '') . "\n" . $audit),
        ];
        if ($targetStatus === 'New') {
            $update += [
                'verified_a_by' => null, 'verified_a_at' => null,
                'verified_b_by' => null, 'verified_b_at' => null,
                'bank_account_id' => null,
            ];
        }

        if (! $this->paymentModel->update($id, $update)) {
            $this->session->setFlashdata('error', 'The payment could not be reopened. Try again.');
            return redirect()->to('payments/rejecthistory');
        }

        // Payment rejection is never an account lock. Restore only a payment
        // rejection state; never downgrade somebody who was already verified.
        $member = $this->userModel->find((int) $payment['id_user']);
        if ($member && (int) ($member['verified'] ?? 0) === 12) {
            $this->userModel->update((int) $payment['id_user'], ['verified' => 11]);
        }

        (new \App\Services\PaymentNotifier())->reopened($payment, $targetStatus, $actor);

        $queue = $targetStatus === 'AVerified' ? 'payments/bankconfirm' : 'payments/received';
        $this->session->setFlashdata('success', 'Payment reopened and returned to ' . ($targetStatus === 'AVerified' ? 'Stage B bank confirmation' : 'Stage A details verification') . '.');
        return redirect()->to($queue);
    }

    public function paymentSentHistory() {

        $data = [
            'title' => 'User Wise Sent Payments Details'
        ];

        return view('payments/sent', $data);
    }
    public function approvePayment() {

        $data = [
            'title' => 'Approve Payments'
        ];

        return view('payments/approve', $data);
    }

    /**
     * Get Payment History for All User (if Admin) or LoggedIn User
     */
    public function paymentHistory( ) {

        $getAllPayDetails = [];
        $scope = new \App\Services\ProjectScopeService();

        $utype = esc(session()->get('role_name'));
        if ($utype == 'Admin'){
            $getAllPayDetails = $this->paymentModel->findAllPayments($scope->resolve());
        } else if ($utype == 'User'){
            // Was session('role_name') — the literal string "User" was passed
            // where a user id is expected, so the query became
            // `where id_user = 'User'`, which MySQL coerces to 0 and matches
            // nothing. A member's payment history was always empty.
            $userid = (int) session()->get('user_id');
            $getAllPayDetails = $this->paymentModel->findAllUserPayments($userid, $scope->resolve());
        }

        $data = array_merge([
            'title' => 'User Wise Payments History',
            'payments' => $getAllPayDetails
        ], $scope->viewData());
        // var_dump($data); exit();

        return view('payments/history', $data);
    }

    /**
     * Loads the payment model and fetches the data for a specific user.
     *
     * @param int $id_user The ID of the user.
     */
    public function getDetails($id_user)
    {
        // Fetch the data using the model function
        $data = $this->paymentModel->getUserPaymentsAndTotals($id_user);

        // Optional: Load a view and pass the data to it
        // This assumes you have a view file at app/Views/payments/list.php
        return view('payments/list', $data);
    }

    /**
     * Loads payment data for the Verify Payment modal.
     *
     * Accepts EITHER:
     *   - A numeric payment row id (preferred — uniquely identifies one row)
     *   - A sale_id string (legacy — returns the FIRST row matching that sale)
     *
     * The id-based lookup fixes a bug where the modal showed the wrong
     * payment when multiple rows shared a sale_id (e.g. an original unit
     * purchase + a later top-up against the same sale). Passing the row's
     * `id` from the grid resolves that ambiguity.
     *
     * @param string $key Numeric id (e.g. "55") or sale_id (e.g. "NG-A00039")
     */
    public function getPaymentDetails($key)
    {
        $data = [];
        $bi   = ['bi' => ''];

        // Branch on key type. ctype_digit catches the row-id case without
        // catching sale_ids like "NG-A00039" (those contain letters/dash).
        if (ctype_digit((string)$key)) {
            // ── ID-based lookup: fetch the exact row the grid clicked on ──
            $db  = \Config\Database::connect();
            // LEFT: a broker registration fee is project-independent
            // (project_id = 0), and an inner join here returned NO row at all —
            // the Verify modal opened empty on the one payment type that has no
            // project. project_name simply comes back null instead.
            $row = $db->table('payments')
                      ->select('payments.*, users.first_name, users.last_name, users.broker_investor as broinv, users.ref_code, users.email, users.mobile, users.pancard, users.address, users.city, users.state, users.pincode, users.country, projects.project_name, projects.id as pid')
                      ->join('users',    'payments.id_user = users.id')
                      ->join('projects', 'payments.project_id = projects.id', 'left')
                      ->where('payments.id', (int)$key)
                      ->get()->getRowArray();

            if ($row) {
                $bi   = ['bi' => $row['broinv'] ?? ''];
                $data = ['payments' => $row];
            }
        } else {
            // ── Legacy sale_id lookup ──
            $sale_id = (string) $key;
            $bi = $this->paymentModel->getBrokerInvestor($sale_id);
            if (($bi['bi'] ?? '') === 'Investor') {
                $data = $this->paymentModel->getInvestorSalesData($sale_id);
            } else {
                $data = $this->paymentModel->getBrokerSalesData($sale_id);
            }
        }

        // --- Fetch initial broker registration payment for broker upgrades ---
        $initialPayment = null;

        // Find the user ID safely from the fetched payment data
        $userId = null;
        if (isset($data['payments']['id_user'])) {
            $userId = $data['payments']['id_user'];
        } elseif (isset($data['id_user'])) {
            $userId = $data['id_user'];
        }

        if ($userId) {
            $db = \Config\Database::connect();
            // Match the broker registration payment regardless of rate
            // (old ₹8,100 or new ₹5,100). Prefer the plan='broker' marker;
            // fall back to the known fee amounts on a zero-units row.
            // The fallback amount list includes the CURRENT configured fee
            // plus historical rates, so future rate changes are matched too.
            $regFeeAmounts = array_values(array_unique([$this->getBrokerRegFee(), 8100, 5100]));
            $initialPayment = $db->table('payments')
                ->select('payment_date as reg_payment_date, payment_method as reg_payment_method, transaction_id as reg_transaction_id, amount_paid as reg_amount')
                ->where('id_user', $userId)
                ->groupStart()
                    ->where('plan', 'broker')
                    ->orGroupStart()
                        ->where('sold_units', 0)
                        ->whereIn('amount_paid', $regFeeAmounts)
                    ->groupEnd()
                ->groupEnd()
                ->orderBy('id', 'ASC')
                ->limit(1)
                ->get()
                ->getRowArray();
        }

        // Append the initial payment data to the response object for the JS to parse
        if (is_array($data)) {
            $data['initial_payment'] = $initialPayment;
        }
        // -------------------------------------------------------------

        // Resolve the receipt to a URL that actually exists. The browser can
        // only report "broken image"; the server can look, so it does.
        if (is_array($data) && isset($data['payments']['payment_pic'])) {
            $resolved = $this->receiptUrl((string) $data['payments']['payment_pic'], (int) ($data['payments']['id'] ?? 0));
            $data['payments']['payment_pic_url']    = $resolved['url'];
            $data['payments']['payment_pic_exists'] = $resolved['exists'];
            $data['payments']['payment_pic_placeholder'] = $resolved['placeholder'];
        }

        // A member may download the official invoice only after Accounts has
        // actually sent it. This is deliberately separate from final payment
        // verification: an uploaded proof or an approved payment alone must
        // never unlock an invoice download.
        if (is_array($data) && isset($data['payments'])) {
            $data['payments']['receipt_issued'] = ! empty($data['payments']['invoice_sent_at']);
        }

        // Credit note used on this payment, checked against the note admin issued.
        if (is_array($data) && isset($data['payments']) && (int) ($data['payments']['is_coupon'] ?? 0) === 1) {
            $data['payments']['credit_note'] = $this->_creditNoteCheck($data['payments']);
        }

        $rdata = [
            'response' => $data,
            'bi' => $bi
        ];

        // return data as json
        return json_encode($rdata);
    }

    /**
     * GET payments/verifycreditnote/{paymentId} — staff re-check of the credit
     * note a payment used, against Credit Notes (the coupons admin issued).
     * Read-only apart from an activity-log line recording who checked it.
     */
    public function verifyCreditNote($paymentId = null)
    {
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A, self::ROLE_ACCOUNTS_B])) {
            return $this->response->setStatusCode(403)->setJSON(['ok' => false, 'message' => 'Not authorised.']);
        }
        $pay = $this->paymentModel->find((int) $paymentId);
        if (!$pay) {
            return $this->response->setStatusCode(404)->setJSON(['ok' => false, 'message' => 'Payment not found.']);
        }
        if ((int) ($pay['is_coupon'] ?? 0) !== 1) {
            return $this->response->setJSON(['ok' => true, 'check' => null, 'message' => 'This payment used no credit note.']);
        }
        $check = $this->_creditNoteCheck($pay);
        try {
            (new \App\Models\ActivityLogModel())->logActivity(
                'Credit note ' . ($check['code'] ?: '(unidentified)') . ' checked for payment PAY-' . (int) $pay['id']
                . ' — ' . ($check['ok'] ? 'valid' : 'issues: ' . implode('; ', $check['issues'])),
                'payment', (int) $pay['id_user']
            );
        } catch (\Throwable $e) {}

        return $this->response->setJSON(['ok' => true, 'check' => $check]);
    }

    /**
     * Find the credit note a payment used and check it.
     *
     * The code is read from the payment: "CN:<code>" in notes (all payments
     * since usage tracking), or transaction_id when the note paid everything.
     * Older rows carry neither, so the member's own note for exactly the
     * applied amount is used and the match is labelled as such.
     *
     * @return array{found:bool,code:string,matched_by:string,value:float,applied:float,expected:float,
     *               owner:string,project:string,expires_at:?string,used:string,ok:bool,issues:list<string>}
     */
    private function _creditNoteCheck(array $pay): array
    {
        $applied = round((float) ($pay['coupon_applied_amount'] ?? 0), 2);
        $out = ['found' => false, 'code' => '', 'matched_by' => '', 'value' => 0.0, 'applied' => $applied,
                'expected' => 0.0, 'owner' => '', 'project' => '', 'expires_at' => null, 'used' => '',
                'ok' => false, 'issues' => []];

        $code = '';
        if (preg_match('/CN:([A-Za-z0-9\-]+)/', (string) ($pay['notes'] ?? ''), $m)) {
            $code = strtoupper($m[1]); $out['matched_by'] = 'recorded on the payment';
        } elseif (($pay['payment_method'] ?? '') === 'CouponCode' && !empty($pay['transaction_id'])) {
            $code = strtoupper((string) $pay['transaction_id']); $out['matched_by'] = 'recorded on the payment';
        }

        $coupon = $code !== '' ? $this->couponModel->where('code', $code)->first() : null;
        if (!$coupon && $code === '') {
            // Legacy payment: the member's note issued for exactly this amount.
            $coupon = $this->couponModel->where('user_id', (int) ($pay['id_user'] ?? 0))
                ->where('ABS(value - ' . $applied . ') <', 0.01, false)
                ->orderBy('id', 'DESC')->first();
            if ($coupon) { $out['matched_by'] = 'matched by owner and amount (older payment — code not recorded)'; }
        }
        if (!$coupon) {
            $out['code']     = $code;
            $out['issues'][] = $code !== ''
                ? 'Credit note ' . $code . ' does not exist in Credit Notes.'
                : 'No credit note issued to this member matches the ₹' . number_format($applied, 2) . ' applied.';
            return $out;
        }

        $out['found']      = true;
        $out['code']       = (string) $coupon['code'];
        $out['value']      = round((float) $coupon['value'], 2);
        $out['expires_at'] = $coupon['expires_at'] ?? null;
        $out['used']       = (int) $coupon['times_used'] . ' / 1 (single use)';

        $owner = $this->userModel->select('first_name, last_name, ref_code')->find((int) ($coupon['user_id'] ?? 0));
        $out['owner'] = $owner ? trim(($owner['first_name'] ?? '') . ' ' . ($owner['last_name'] ?? '')) . (!empty($owner['ref_code']) ? ' (' . $owner['ref_code'] . ')' : '') : '—';
        if (!empty($coupon['project_id'])) {
            $pr = $this->projectModel->find((int) $coupon['project_id']);
            $out['project'] = (string) ($pr['project_name'] ?? ('#' . $coupon['project_id']));
        } else {
            $out['project'] = 'Any project';
        }

        // 1. Issued to this member
        if ((int) ($coupon['user_id'] ?? 0) !== (int) ($pay['id_user'] ?? 0)) {
            $out['issues'][] = 'Issued to ' . $out['owner'] . ', not to the member who paid.';
        }
        // 2. Amount: what the note allows on this purchase
        $gross = (float) ($pay['amount_billed'] ?? 0) + $applied + (float) ($pay['roi_discount_amount'] ?? 0);
        $out['expected'] = ($coupon['type'] ?? 'fixed') === 'percent'
            ? round($gross * min(1, (float) $coupon['value'] / 100), 2)
            : round(min($gross, (float) $coupon['value']), 2);
        if (abs($applied - $out['expected']) > 1.0) {
            $out['issues'][] = 'Applied ₹' . number_format($applied, 2) . ' but this note allows ₹' . number_format($out['expected'], 2) . '.';
        }
        // 3. Project
        if (!empty($coupon['project_id']) && (int) $coupon['project_id'] !== (int) ($pay['project_id'] ?? 0)) {
            $out['issues'][] = 'Valid only for ' . $out['project'] . '.';
        }
        // 4. Expiry, judged at the time of payment
        $paidAt = (string) ($pay['payment_date'] ?? $pay['created_at'] ?? '');
        if (!empty($coupon['expires_at']) && $paidAt !== '' && strtotime((string) $coupon['expires_at']) < strtotime($paidAt)) {
            $out['issues'][] = 'Expired on ' . date('d M Y', strtotime((string) $coupon['expires_at'])) . ', before this payment was made.';
        }
        // 5. Usage: this payment should be within the limit
        if ((int) $coupon['times_used'] > \App\Models\CouponModel::USES_PER_NOTE) {
            $out['issues'][] = 'Used ' . (int) $coupon['times_used'] . ' times — a credit note may be used only once.';
        }
        // 6. Minimum purchase
        if ((float) ($coupon['min_purchase'] ?? 0) > 0 && $gross + 0.01 < (float) $coupon['min_purchase']) {
            $out['issues'][] = 'Purchase of ₹' . number_format($gross, 2) . ' is below its minimum of ₹' . number_format((float) $coupon['min_purchase'], 2) . '.';
        }

        $out['ok'] = $out['issues'] === [];
        return $out;
    }

    /**
     * Allocate a number of newly-sold units across a project's Khasra parcels.
     *
     * Khasras are filled in creation order: the first Khasra absorbs units up
     * to its remaining capacity, and only once it is fully sold does the
     * overflow move to the next Khasra. This mirrors the lumpsum units_sold
     * tracked on the projects table, but broken down per parcel in
     * project_khasra_details.
     *
     * @param int $projectId Project whose Khasras should be updated
     * @param int $units     Number of units to distribute (must be > 0)
     */
    protected function allocateUnitsToKhasras($projectId, $units)
    {
        $units = (int) $units;
        if ($units <= 0) {
            return;
        }

        $db    = \Config\Database::connect();
        $table = $db->table('project_khasra_details');

        // Oldest Khasra first so capacity is consumed in the order added.
        $khasras = $table->where('project_id', $projectId)
            ->orderBy('id', 'ASC')
            ->get()
            ->getResultArray();

        $remaining = $units;
        foreach ($khasras as $k) {
            if ($remaining <= 0) {
                break;
            }

            $capacity  = (int) $k['total_units'];
            $alreadyS  = (int) $k['units_sold'];
            $available = $capacity - $alreadyS;
            if ($available <= 0) {
                continue; // this Khasra is already full, move to the next
            }

            $allocate  = min($available, $remaining);
            $newSold   = $alreadyS + $allocate;

            $table->where('id', $k['id'])->update(['units_sold' => $newSold]);

            $remaining -= $allocate;
        }

        // If $remaining > 0 here, the project oversold its Khasra capacity.
        // The lumpsum projects.units_sold still reflects the sale; the surplus
        // simply has no parcel left to land in.
        if ($remaining > 0) {
            log_message('warning', "Project {$projectId}: {$remaining} sold unit(s) could not be allocated to any Khasra (capacity exhausted).");
        }
    }

    /**
     * Release a number of units back to a project's Khasra parcels (reversal).
     *
     * This unwinds allocateUnitsToKhasras(): units are returned to the
     * newest-filled Khasra first (descending creation order), so the parcel
     * that was filled last is emptied first. units_sold per Khasra never drops
     * below zero.
     *
     * @param int $projectId Project whose Khasras should be updated
     * @param int $units     Number of units to release (must be > 0)
     */
    protected function deallocateUnitsFromKhasras($projectId, $units)
    {
        $units = (int) $units;
        if ($units <= 0) {
            return;
        }

        $db    = \Config\Database::connect();
        $table = $db->table('project_khasra_details');

        // Newest Khasra first so units are released in reverse fill order.
        $khasras = $table->where('project_id', $projectId)
            ->orderBy('id', 'DESC')
            ->get()
            ->getResultArray();

        $remaining = $units;
        foreach ($khasras as $k) {
            if ($remaining <= 0) {
                break;
            }

            $alreadyS = (int) $k['units_sold'];
            if ($alreadyS <= 0) {
                continue; // nothing sold in this Khasra, move to the previous one
            }

            $release = min($alreadyS, $remaining);
            $newSold = $alreadyS - $release;

            $table->where('id', $k['id'])->update(['units_sold' => $newSold]);

            $remaining -= $release;
        }
    }

    /**
     * Get sponsor's rank value so the direct income can be added to his account
     * Check if Admin, then value is 13.5%
     */
    public function getSponsorValue($sponsor_id = null, $project_id=null)
    {
        $retValue = '0';
        $user = $this->userModel->where('ref_code', $sponsor_id)->first();

        // ── P0-2: guard a missing sponsor. Previously $user['role_id'] below
        // would fatal on a null. Return 0 commission + log instead of crashing.
        if (!$user) {
            log_message('error', "getSponsorValue: sponsor ref_code not found: {$sponsor_id}");
            return 0.0;
        }

        // A plain investor cannot recruit and earns no commission (sub-brokers and brokers do).
        helper('team');
        if (is_plain_investor($user)) {
            return 0.0;
        }

        // ── P1-5: broker REGISTRATION is project-independent (project_id = 0), so
        // its commission resolves against the default (first) project's ladder.
        if (empty($project_id)) {
            $defProj = $this->projectModel->orderBy('id', 'ASC')->first();
            if ($defProj) { $project_id = $defProj['id']; }
        }

        // ── PHASE 2 (P2-1): resolve the sponsor's LEVEL inside the SALE's project.
        // The member's global users.rank_id belongs to one project's ladder, so
        // RankModel maps that level into this project (by name, then position).
        // This replaces both the old (rank_id + project_id) lookup — which found
        // nothing across projects (C3) — and the Admin "always use the first
        // project" shortcut, since admins now resolve in the sale's project too.
        $rank = (int) $user['rank_id'];
        $row  = $this->rankModel->rowForProject($rank, (int) $project_id);

        if (! $row) {
            log_message('error', "getSponsorValue: no rank level for rank_id={$rank} in project {$project_id} (sponsor {$sponsor_id})");
            return 0.0;
        }

        return $row->rank_value;
    }

    /**
     * Mark a payment as Verified
     * Get sponsor's rank value so the direct income can be added to his account
     */
    /**
     * Role ids used by the two-stage (maker-checker) payment verification.
     * The permission filter is currently disabled app-wide, so these two
     * actions gate themselves explicitly on the session role_id.
     */
    const ROLE_ADMIN     = 1;
    const ROLE_ACCOUNTS_A = 5;   // Stage A — verifies payment details
    const ROLE_ACCOUNTS_B = 6;   // Stage B — confirms bank receipt + final approve

    /**
     * Minimum FIRST payment on the Full Payment plan.
     *
     * Units are booked when the first payment is approved, not when the balance
     * clears, so without a floor a member could hold a whole project's inventory
     * for a token amount. Applies to the opening payment only — once the sale is
     * open, the rest may be settled in any instalments within the 7-day window.
     *
     * When the total payable is below this, the floor becomes the total: a small
     * purchase must not be made unpayable by its own minimum.
     */
    public const FULL_PLAN_MIN_FIRST = 91000;

    /** True if the logged-in user's role is in the allowed list. */
    private function roleAllowed(array $roleIds): bool
    {
        return in_array((int) session()->get('role_id'), $roleIds, true);
    }

    /**
     * STAGE A (AccountsA / Admin): verify the payment DETAILS supplied by the
     * user or the payment gateway. Moves the row 'New' -> 'AVerified' and stamps
     * who/when. Deliberately does NOT allocate units or credit any income — that
     * only happens at Stage B (final bank-confirmed approval).
     */
    public function markDetailsVerified() {
        if (!$this->request->getPost()) {
            return redirect()->to('payments/received');
        }
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A])) {
            $this->session->setFlashdata('error', 'You are not authorised to verify payment details (Stage A).');
            return redirect()->to('payments/received');
        }

        $id  = $this->request->getPost('id');
        $pay = $this->paymentModel->where('id', $id)->first();

        // Only a fresh 'New' row can be details-verified. Guards against double
        // submits and against acting on already-advanced/rejected rows.
        if (!$pay || $pay['status'] !== 'New') {
            $this->session->setFlashdata('error', 'This payment is no longer awaiting details verification.');
            return redirect()->to('payments/received');
        }

        $ok = $this->paymentModel->update($id, [
            'status'        => 'AVerified',
            'verified_a_by' => (int) session()->get('user_id'),
            'verified_a_at' => Time::now()->toDateTimeString(),
        ]);

        if ($ok) {
            // Stage B's queue lights up; the member sees progress.
            (new \App\Services\PaymentNotifier())->detailsVerified($pay, (int) session()->get('user_id'));
            $this->session->setFlashdata('success', 'Payment details verified. Forwarded to Accounts (B) for bank receipt confirmation.');
        } else {
            $this->session->setFlashdata('error', 'Could not verify payment details. Try again later.');
        }
        return redirect()->to('payments/received');
    }

    public function markVerifiedPayment() {
        $data = [];
        if ($this->request->getPost()) {
            // Get form data
            $post = $this->request->getPost();
            
            $id = $post['id'];
            $sale_id = $post['sale_id'];
            $pid = $post['prid'];
            $units = $post['units'];
            

            //get payment data from paymentModel
            $pay = $this->paymentModel->where('id', $id)->first();

            // ── P0-3: book units against the payment's OWN project_id, not the
            // POSTed `prid` (which is client-supplied and could be tampered/stale).
            // Everything downstream ($pid → units_sold increment, khasra
            // allocation, income attribution) then uses the authoritative project.
            if ($pay && isset($pay['project_id']) && (int)$pay['project_id'] > 0) {
                $pid = (int)$pay['project_id'];
            }

            // ── STAGE B GATE (AccountsB / Admin): final approval only ──
            // This is the second, bank-confirmation step of the maker-checker
            // flow. It may only run on a row that Stage A already details-
            // verified, it must be performed by a DIFFERENT user than Stage A
            // (segregation of duties), and it requires the company bank account
            // the money was reconciled against.
            if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_B])) {
                $this->session->setFlashdata('error', 'You are not authorised to confirm bank receipt (Stage B).');
                return redirect()->to('payments/bankconfirm');
            }
            if (!$pay || $pay['status'] !== 'AVerified') {
                $this->session->setFlashdata('error', 'This payment is not awaiting bank-receipt confirmation.');
                return redirect()->to('payments/bankconfirm');
            }
            // Maker-checker: Stage B must normally be a DIFFERENT user than Stage A.
            // A FULL ADMIN (role_id 1) is exempt — they are the ultimate authority
            // and, in a single-operator setup, must be able to complete both
            // stages. Dedicated Accounts A/B staff (roles 5/6) are still held to
            // segregation of duties and cannot self-approve their own Stage A row.
            $currentUserId = (int) session()->get('user_id');
            $isFullAdmin   = $this->roleAllowed([self::ROLE_ADMIN]);
            if (!$isFullAdmin && (int) $pay['verified_a_by'] === $currentUserId) {
                $this->session->setFlashdata('error', 'Stage B must be approved by a different user than Stage A (maker-checker). This payment was details-verified by you.');
                return redirect()->to('payments/bankconfirm');
            }
            // Credit-note (fully-covered coupon) payments have NO incoming bank
            // money to reconcile, so the bank-account requirement doesn't apply
            // to them — otherwise a credit-note broker registration could never
            // be approved and the user would be stuck on the "pay registration"
            // prompt. Every other method still requires the receiving account.
            $isCreditNote = ($pay['payment_method'] === 'CouponCode')
                || ((string) ($pay['is_coupon'] ?? '0') === '1');
            $bankAccountId = (int) $this->request->getPost('bank_account_id');
            if (!$isCreditNote && $bankAccountId <= 0) {
                $this->session->setFlashdata('error', 'Please select the company bank account the money was received in.');
                return redirect()->to('payments/bankconfirm');
            }

            $payUserId = $pay['id_user'];
            $sponsor_id = $pay['sponsor_id'];
            $is_coupon = $pay['is_coupon'];
            $payment_method = $pay['payment_method'];


            $rank_value = $this->getSponsorValue($sponsor_id,  $pid);      //Get Rank_Value of the Sponsor at the time of payment verification
            $direct = (float)$pay['amount_paid'] * ($rank_value / 100);

            // Choose 'Approved' vs 'Part' based on whether the row's balance
            // is cleared. A partial payment (balance > 0) becomes 'Part';
            // a fully-paid row becomes 'Approved'. This is the canonical
            // place where Part/Approved is decided — user-side callbacks
            // and webhooks only ever set 'New', so every verification flows
            // through here.
            $isFullyPaid = ((float)($pay['balance'] ?? 0) <= 0);
            $finalStatus = $isFullyPaid ? 'Approved' : 'Part';
            $data = [
                'status'          => $finalStatus,
                'verified_b_by'   => $currentUserId,
                'verified_b_at'   => Time::now()->toDateTimeString(),
                'bank_account_id' => $bankAccountId,
            ];

            // Update the data into the database
            if ($this->paymentModel->update($id, $data)){
                // Stage B complete — email the payer that their payment is now
                // bank-confirmed and approved by the company. Best-effort: a mail
                // failure must never roll back the verification.
                try {
                    $payer = $this->userModel->find($payUserId);
                    $proj  = $this->projectModel->where('id', $pid)->first();
                    if ($payer && !empty($payer['email'])) {
                        // Attach the company receipt; if the PDF cannot be built
                        // the email can still go, but it must not unlock the
                        // member's invoice-download control without its document.
                        $receipt = null;
                        try {
                            $receipt = (new \App\Services\PaymentReceiptService())->forPayment((int) $id);
                        } catch (\Throwable $e) {
                            log_message('error', 'Payment receipt PDF failed for payment ' . $id . ': ' . $e->getMessage());
                        }
                        $invoiceSent = (new \App\Services\EmailService())->paymentVerified(
                            $payer['email'],
                            $proj['project_name'] ?? ($proj['name'] ?? 'Nivara Grand'),
                            trim(($payer['first_name'] ?? '') . ' ' . ($payer['last_name'] ?? '')),
                            number_format((float) $pay['amount_paid'], 2),
                            $receipt
                        );

                        // Record the actual invoice issue only after the mailer
                        // accepted an email that includes the official PDF.
                        if ($invoiceSent && $receipt !== null) {
                            $this->paymentModel->update($id, [
                                'invoice_sent_at' => Time::now()->toDateTimeString(),
                            ]);
                        }
                    }
                } catch (\Throwable $e) {
                    log_message('error', 'paymentVerified email failed for payment ' . $id . ': ' . $e->getMessage());
                }

                if ($units != '0'){     //IF The Payment is for Unit Purchase, Increment Sold Unit Count
                    $proj = $this->projectModel->where('id', $pid)->first();
                    $curr_units = $units + $proj['units_sold'];
                    $pdata = ['units_sold' => $curr_units];
                    $this->projectModel->update($proj['id'], $pdata);

                    // ── PLOT-3: on approval the held plot(s) for this sale become SOLD ──
                    if (in_array($proj['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
                        $soldPlots = (new \App\Models\ProjectPlotModel())
                            ->markSoldForSale((string) $sale_id, (int) $pay['id_user']);
                        log_message('info', "PLOT-3: marked {$soldPlots} plot(s) sold for sale {$sale_id}");
                    }

                    // Inventory just shrank — flip the project to Sold Out if it
                    // is now exhausted (skipped when an admin has set the status
                    // by hand). Keeps the chooser honest without manual watching.
                    $this->projectModel->syncSoldOut((int) $proj['id']);

                    // Distribute the purchased units across Khasra parcels.
                    // Fill the earliest-created Khasra first; once it is fully
                    // sold, spill the remainder into the next one, and so on.
                    // The project-level units_sold above is the lumpsum count;
                    // this keeps project_khasra_details.units_sold in sync.
                    $this->allocateUnitsToKhasras($pid, (int)$units);

                    //Update sold Units in User Table

                    $user = $this->userModel->select('sold_units, broker_investor')->where('id', $payUserId)->first();
                    // var_dump($user);
                    // sleep(25);
                    $units = $units + $user['sold_units'];
                    $udata = [
                        'sold_units' => $units,
                        'verified' => '3'
                    ];
                    $this->userModel->update($payUserId, $udata);

                    // Buying a unit must not silently remove a Broker's ability
                    // to refer brokers. A Broker-to-Investor conversion is an
                    // explicit upgrade flow (upgradeToInvestor), handled when
                    // that upgrade payment is created/captured elsewhere.

                } 

                //Get paying User's ID. //Add Total_purchase amount for the paying user & Mark Him / Her VERIFIED
                
                $user = $this->userModel->select('total_purchase_value')->where('id', $payUserId)->first();
                $total_purchase = (float)$user['total_purchase_value'] + (float)$pay['amount_paid'];
                $tdata = [
                    'total_purchase_value' => $total_purchase,
                    'verified' => '3'
                ];
                $usrUpd = $this->userModel->update($payUserId, $tdata);

                // The payment approval is the moment a member actually becomes
                // verified. One durable in-app notification, keyed by payment
                // id so retries from the maker-checker flow stay safe. The
                // wording lives with the other lifecycle events in
                // PaymentNotifier, not inline here.
                if ($usrUpd) {
                    (new \App\Services\PaymentNotifier())->verified($pay, (int) session()->get('user_id'));
                }
                
                //If is_coupon == 1, Coupon Code Applied
                // Commission is earned on every method in PaymentModel::COMMISSION_METHODS — including the
                // manual channels (Cheque / NEFT / RTGS / IMPS) a member picks on Pay Now, which were once
                // missing, so a verified RTGS payment paid its sponsor nothing.
                // (Company EMI / 90 Days Plan / 11000 Plan earn none; Income Adjustment pays via iaMintCommission.)
                if (in_array($payment_method, \App\Models\PaymentModel::COMMISSION_METHODS, true)) {     //Change this CouponCode to OTher Payment Mode once full payment is adjusted against the Coupon payment.
                    //Get Sponsor's UserID
                    $user = $this->userModel->where('ref_code', $pay['sponsor_id'])->first();
                    // The company/master account never earns commission — skip
                    // its direct income entirely (pass-up still runs below).
                    // Configurable; defaults to user id 1.
                    $companyUserId = (int) ((new \App\Models\SettingModel())->getSetting('company_account_user_id') ?? '1');
                    // A sponsor code that matches nobody (deleted / mistyped
                    // sponsor) used to crash on $user['id'] AFTER the payment was
                    // already Approved — no commission, no company share, no team
                    // totals, no rank check. Treat it like a company-sponsored
                    // sale: no direct income to a non-existent person, and pass-up
                    // (which finds no upline) books the whole share to the company.
                    if ($user === null) {
                        log_message('warning', "Payment {$id}: sponsor code '{$pay['sponsor_id']}' matches no user — direct commission booked to the company share.");
                    }
                    // A plain investor earns nothing either: no direct income, and pass-up pays the upline in full.
                    helper('team');
                    $isCompanySponsor = ($user === null) || ((int) $user['id'] === $companyUserId) || is_plain_investor($user);
                    //Update Income Table with DIRECT INCOME for Sponsor
                    $incomedata = [
                        'id_user' => $user['id'] ?? 0,
                        'project_id' => $pid,
                        'payment_id' => $id,
                        'income_type' => 'direct',
                        // The rate actually applied, recorded so the row stays
                        // reproducible after the earner's rank changes, and so
                        // reporting need not divide amount by sale value.
                        'commission_percent' => $rank_value,
                        'rank_id'            => (int) ($user['rank_id'] ?? 0) ?: null,
                        'income_details' => json_encode([
                            'payment_id' => $id,
                            'source_user_id' => $pay['id_user'],
                            'rank_differential' => $rank_value . '%'
                        ]),
                        'income_amount' => $direct,
                        'status' => 'available'
                    ];

                    if ($isCompanySponsor || $this->incomeModel->save($incomedata)) {
                        // Company/master account earns nothing — skip its totals
                        // and lien recovery. A normal sponsor is credited as usual.
                        if (!$isCompanySponsor) {
                            //update TOTAL INCOME for the user in users table
                            $udata = [
                                'total_income' => (float)$user['total_income'] + $direct
                            ];
                            $total_user_income = $this->userModel->update($user['id'], $udata);

                            // If this sponsor has an open commission lien (from a prior
                            // refund clawback of already-withdrawn commission), recover
                            // it FIRST from this newly-earned direct income before it
                            // becomes withdrawable. No-op for members without a lien.
                            $directIncomeId = $this->incomeModel->getInsertID();
                            (new \App\Services\RefundService())
                                ->applyToLiens((int) $user['id'], (int) $directIncomeId, (float) $direct, 'direct');
                        }

                        //CAlculate and Add PassUP Bonus to all Upline Users
                        if ($this->paymentModel->calculatePassUpBonus($id)) {
                            //Generate Team Total
                            $res = $this->generateUserTeamTotal($payUserId);
                            // …and every sponsor above them, whose team volume
                            // this sale also changed.
                            $this->refreshTeamTotalsUpChain((int) $payUserId);

                            // Rank auto-upgrade, NOW — for the buyer and every sponsor
                            // above them, whose team volume this sale just raised.
                            //
                            // This line was commented out with a note that the nightly
                            // cron would do it. So a member who crossed a threshold
                            // stayed at their old rank until 00:01 — and on any box
                            // where `daily:tasks` is not installed, forever. Runs the
                            // same engine the cron runs (rank:auto-upgrade), scoped to
                            // these members, so there is one set of promotion rules.
                            $this->evaluateRanksUpChain((int) $payUserId);

                            $this->session->setFlashdata('success', 'Payment fully verified (bank receipt confirmed) and approved.');
                            return redirect()->to('payments/bankconfirm');
                        }

                    }
                } else {
                    // Company EMI / 90 Days Plan / 11000 Plan methods earn no
                    // commission (business rule — the filter above). The payment
                    // IS approved, though, so the money still counts toward team
                    // volume and rank. This branch used to fall through to the
                    // generic "Some Error…" message and skip both refreshes.
                    $this->generateUserTeamTotal($payUserId);
                    $this->refreshTeamTotalsUpChain((int) $payUserId);
                    $this->evaluateRanksUpChain((int) $payUserId);

                    $this->session->setFlashdata('success', 'Payment fully verified and approved. No commission is generated for the "' . $payment_method . '" payment method.');
                    return redirect()->to('payments/bankconfirm');
                }

            };

            $this->session->setFlashdata('error', 'Some Error while updating payment. Try again later!.');

            return redirect()->to('payments/bankconfirm');
        }
    }

    /**
     * Generate User's Team Total when a payment is verified.
     */
    /**
     * Refresh team totals for a buyer AND every sponsor above them.
     *
     * A sale changes the team volume of the buyer and of every ancestor,
     * because team volume is "sales by this member and their downline".
     * Approval previously refreshed only the buyer, leaving uplines stale until
     * the hourly cron — which matters now that rank qualification reads
     * user_project_totals.team_purchase: an upline whose volume just crossed a
     * project threshold would not be promoted until the next sweep.
     *
     * Walks up by sponsor ref_code, with a visited set and a depth cap so a
     * mis-set sponsor cannot loop forever.
     */
    /**
     * The buyer and every sponsor above them, nearest first.
     *
     * @return list<int>
     */
    private function uplineChainIds(int $buyerId): array
    {
        $ids     = [];
        $seen    = [];
        $current = $this->userModel->find($buyerId);

        for ($depth = 0; $current && $depth < 60; $depth++) {
            $id = (int) $current['id'];
            if (isset($seen[$id])) {
                break;   // sponsor cycle
            }
            $seen[$id] = true;
            $ids[]     = $id;

            $sponsorRef = trim((string) ($current['sponsor_id'] ?? ''));
            if ($sponsorRef === '') {
                break;
            }
            $current = $this->userModel->where('ref_code', $sponsorRef)->first();
        }

        return $ids;
    }

    /**
     * Run the rank engine for the buyer and their upline, right now.
     *
     * Delegates to the `rank:auto-upgrade` command scoped with --users, so the
     * real-time path and the nightly cron share one set of rules: per-project
     * ladders, upgrade-only, reward income, activity log, member notification.
     * Must run AFTER the team totals have been refreshed (they are its input).
     * Never fails the approval: a promotion that does not happen here still
     * happens at the next nightly run.
     */
    private function evaluateRanksUpChain(int $buyerId): void
    {
        try {
            $ids = $this->uplineChainIds($buyerId);
            if ($ids === []) {
                return;
            }
            $out = command('rank:auto-upgrade --users ' . implode(',', $ids));
            log_message('info', '[RankAutoUpgrade] after approval for buyer ' . $buyerId
                . ' (chain ' . implode(',', $ids) . '): ' . trim(preg_replace('/\s+/', ' ', (string) $out)));
        } catch (\Throwable $e) {
            log_message('error', 'evaluateRanksUpChain failed for buyer ' . $buyerId . ': ' . $e->getMessage());
        }
    }

    private function refreshTeamTotalsUpChain(int $buyerId): void
    {
        try {
            $service = new DownlineService();
            $seen    = [];
            $current = $this->userModel->find($buyerId);

            for ($depth = 0; $current && $depth < 60; $depth++) {
                $id = (int) $current['id'];
                if (isset($seen[$id])) {
                    log_message('warning', "refreshTeamTotalsUpChain: sponsor cycle at user {$id}");
                    break;
                }
                $seen[$id] = true;

                $service->calculateTeamData($id);

                $sponsorRef = trim((string) ($current['sponsor_id'] ?? ''));
                if ($sponsorRef === '') {
                    break;
                }
                $current = $this->userModel->where('ref_code', $sponsorRef)->first();
            }
        } catch (\Throwable $e) {
            // Never fail an approval because a totals refresh failed — the
            // hourly rebuild catches up.
            log_message('error', 'refreshTeamTotalsUpChain failed for buyer '
                . $buyerId . ': ' . $e->getMessage());
        }
    }

    public function generateUserTeamTotal($user_id = null)
    {

        // $userModel = new UserModel();
        $rankService = new RankService();

        // Get user details from the database.
        $user = $this->userModel->where('id', $user_id)->first();
        // var_dump($user);exit();
        if (empty($user)) {
            // No users to process, set a warning message.
            return false; // Redirect back to the previous page (e.g., admin dashboard).
        }
        // Generate a unique filename using microtime for higher precision. NEW FILE LOGGING LOGIC STARTS HERE
        $filename = 'team_data_' . microtime(true) . '.txt';

        // Create the full file path. WRITEPATH is a CodeIgniter constant.
        $filePath = WRITEPATH . 'logs/' . $filename;


            $downlineService = new DownlineService();
            $ret = $downlineService->calculateTeamData($user_id); 

            if ($ret['return'] == true) {
                // Format the data to be written to the file.
                $logEntry = "Total Team Members: {$ret['total_team_size']}" . PHP_EOL;
                $logEntry .= "Total Team Revenue: {$ret['total_team_purchase']}" . PHP_EOL;
                $logEntry .= "Team purchase value calculated and updated successfully for User ID: {$user_id}" . PHP_EOL;
                $logEntry .= "---------------------------------------" . PHP_EOL;
                
            } else {
                echo "Failed to calculate or update team purchase value.";
                // Format the data to be written to the file.
                $logEntry = "Failed to calculate or update team purchase value for User ID: {$user_id}" . PHP_EOL;
                $logEntry .= "---------------------------------------" . PHP_EOL;
            }
            if (file_put_contents($filePath, $logEntry) === false) {
                // Echo an error message for debugging
                echo "Error: Failed to write rank data to " . $filePath;
                // Optionally, return false to indicate failure.
                return false;
            }
        return true;
    }
    

    /**
     * Mark a payment as Part Payment
     */
    public function markPartsPayment() {

    }

    /**
     * Correct the amount actually received, before the payment is approved.
     *
     * ── WHY THIS EXISTS ─────────────────────────────────────────────────────
     * `amount_paid` is written from the purchase form, so it records what the
     * member SAID they would send — a declaration, not an observation. Only the
     * bank knows what actually arrived, and the two diverge in both directions:
     * a Full Payment declared at ₹91,000 where ₹50,000 was transferred, or the
     * same row where ₹1,00,000 arrived across two transfers.
     *
     * processReupload() deliberately refuses to touch the amount — "readonly to
     * prevent user tampering" — and it is right to, because that path is driven
     * by the member. But nothing gave the ACCOUNTS side the same ability, so a
     * verifier faced with a receipt that disagreed with the row had two bad
     * options: approve a figure they knew to be wrong, or reject a payment that
     * had genuinely been received.
     *
     * ── WHY IT MUST HAPPEN BEFORE APPROVAL ──────────────────────────────────
     * Approval adds `amount_paid` to the buyer's total_purchase_value and pays
     * the commission chain from it. Correcting afterwards would leave income
     * already distributed against a number that no longer exists, so this
     * refuses to run on anything past Stage B.
     *
     * ── WHY IT RESETS BOTH STAGES ───────────────────────────────────────────
     * Stage A verified the receipt against the OLD figure. Once the figure
     * changes, that verification refers to something that is no longer true, so
     * the row goes back to 'New' and both stages run again on the real number.
     */
    public function correctReceivedAmount()
    {
        if (!$this->request->getPost()) {
            return redirect()->to('payments/received');
        }

        // The bank-confirmation stage owns "what actually arrived". Stage A can
        // still reject; it cannot rewrite the figure.
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_B])) {
            $this->session->setFlashdata('error', 'Only Accounts (B) or an administrator may correct a received amount.');
            return redirect()->to('payments/received');
        }

        $id     = (int) $this->request->getPost('pyid');
        $amount = (float) str_replace(',', '', (string) $this->request->getPost('actual_amount'));
        $reason = trim((string) $this->request->getPost('correction_reason'));

        $pay = $this->paymentModel->find($id);
        if (!$pay) {
            $this->session->setFlashdata('error', 'That payment no longer exists.');
            return redirect()->to('payments/received');
        }

        // Past Stage B the money has already moved through the commission chain.
        if (!in_array($pay['status'], ['New', 'AVerified'], true)) {
            $this->session->setFlashdata('error',
                'This payment is "' . $pay['status'] . '" — the amount can only be corrected before final approval. '
                . 'For an approved payment, raise a separate top-up or a refund instead.');
            return redirect()->to('payments/received');
        }

        // An unexplained edit to a money field is worse than no edit at all:
        // six months later nobody can tell a correction from a mistake.
        if ($reason === '') {
            $this->session->setFlashdata('error', 'Give a reason for the correction — it is recorded against the payment.');
            return redirect()->to('payments/received');
        }

        $billed = (float) $pay['amount_billed'];
        if ($amount <= 0) {
            $this->session->setFlashdata('error', 'Enter the amount actually received.');
            return redirect()->to('payments/received');
        }
        if ($amount > $billed + 0.01) {
            $this->session->setFlashdata('error',
                'That is more than the ₹' . number_format($billed, 2) . ' billed on this row. '
                . 'Record the billed amount here and handle the excess as a separate payment or refund.');
            return redirect()->to('payments/received');
        }

        $old = (float) $pay['amount_paid'];

        // Optional replacement receipt — a single file covering both transfers.
        // Same convention as every other upload: absolute destination, path
        // stored relative to the docroot.
        $newPic = null;
        $file   = $this->request->getFile('receipt_file');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $ext = strtolower((string) $file->getExtension());
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'], true)) {
                $this->session->setFlashdata('error', 'The receipt must be an image or a PDF.');
                return redirect()->to('payments/received');
            }
            helper('upload');
            $newPic = store_private_upload($file);
        }

        $actor     = trim((string) session()->get('name')) ?: ('user ' . (int) session()->get('user_id'));
        $noteLine  = 'Amount corrected ₹' . number_format($old, 2) . ' → ₹' . number_format($amount, 2)
                   . ' by ' . $actor . ' on ' . date('Y-m-d H:i')
                   . ($newPic ? ' (receipt replaced)' : '') . ': ' . $reason;

        $update = [
            'amount_paid' => $amount,
            // balance is what is left on this row after the money that arrived.
            'balance'     => max(0, $billed - $amount),
            'notes'       => trim((string) $pay['notes']) . "\n" . $noteLine,
            // Both stages re-run: Stage A verified a figure that has changed.
            'status'        => 'New',
            'verified_a_by' => null,
            'verified_a_at' => null,
            'verified_b_by' => null,
            'verified_b_at' => null,
        ];
        if ($newPic !== null) {
            $update['payment_pic'] = $newPic;
        }

        if (!$this->paymentModel->update($id, $update)) {
            $this->session->setFlashdata('error', 'The correction could not be saved. Try again.');
            return redirect()->to('payments/received');
        }

        // The figure on record changed and both stages re-run — the member
        // should hear that from us, not discover it in their history.
        (new \App\Services\PaymentNotifier())->amountCorrected(
            $pay, $old, $amount, (string) $reason, (int) session()->get('user_id')
        );

        // Audited separately from the notes field, which anyone can later edit.
        try {
            (new \App\Models\ActivityLogModel())->logActivity(
                'Payment ' . $pay['sale_id'] . ' amount corrected ' . number_format($old, 2)
                . ' -> ' . number_format($amount, 2) . ' (' . $reason . ')',
                'payments', $id, (int) session()->get('user_id')
            );
        } catch (\Throwable $e) {
            log_message('error', '[correctReceivedAmount] audit failed: ' . $e->getMessage());
        }

        $this->session->setFlashdata('success',
            'Recorded ₹' . number_format($amount, 2) . ' as received. The payment has returned to Stage A so '
            . 'both checks run against the corrected figure.');

        return redirect()->to('payments/received');
    }

    /**
     * Mark a payment as Bogus Payment
     */
    public function markBogussPayment() {
        $data = [];
        if ($this->request->getPost()) {
            // Get form data
            $post = $this->request->getPost();
            
            $id = $post['pyid'];        //Payment ID
            $notes = $post['rejection_reason'];

            $data = [
                'notes' => $notes,
                // Keep the reason in its dedicated field as well. The member
                // ledger and a later re-submission must not have to infer it
                // from a free-form admin note.
                'rejection_reason' => $notes,
                'status'   => 'Rejected',
            ];

            // Read before the update so the notification has the row's
            // sale_id, buyer and amount to hand.
            $pay = $this->paymentModel->find($id);

            // Update the data into the database
            if ($this->paymentModel->update($id, $data)){
                // The member needs the reason to be able to put it right.
                if ($pay) {
                    (new \App\Services\PaymentNotifier())->rejected($pay, (string) $notes, (int) session()->get('user_id'));
                }
                // Said "marked Verified" on a REJECTION — the wrong outcome
                // confirmed to the person who just took the opposite action.
                $this->session->setFlashdata('success', 'Payment rejected. The member has been notified with the reason.');
                return redirect()->to('payments/received');
            } else {
                $this->session->setFlashdata('error', 'Payment Rejection Failed. Try Again Later!.');
                return redirect()->to('payments/received');
            }
        }
    }

    /**
     * SINGLE SOURCE OF TRUTH for coupon validation + discount calculation.
     *
     * Runs every gate (existence, bulk broker gate, downline gate, active,
     * expiry, usage limit, min purchase) and computes the discount for a given
     * cart total. Used by BOTH the AJAX pre-check (applyDiscount) and the
     * server-authoritative gateway submit (initiateGatewayPayment), so the
     * checkout can never be tricked by skipping the pre-check.
     *
     * @return array{ok:bool,message:string,coupon:?array,discount:float}
     */
    private function _validateCoupon(string $couponCode, float $cartTotal, ?array $user): array
    {
        $fail = static fn(string $msg, ?array $c = null): array =>
            ['ok' => false, 'message' => $msg, 'coupon' => $c, 'discount' => 0.0];

        $couponCode = strtoupper(trim($couponCode));
        if ($couponCode === '') {
            return $fail('No coupon code provided.');
        }

        $coupon = $this->couponModel->where('code', $couponCode)->first();
        if (!$coupon) {
            return $fail('The coupon code is invalid or does not exist.');
        }
        // Count uses from the payments themselves, so a note spent before
        // usage was tracked on every path cannot be spent again.
        $coupon = $this->couponModel->syncUsage($coupon);

        // ── Who may redeem this note ──────────────────────────────────────
        // Two distinct models, so the ownership gate has to branch:
        //
        //   BULK  — issued to a broker as an unallocated pool. The end user is
        //           unknown until first redemption, so the gate is the OWNER
        //           broker's team; incrementUsage() then stamps the real
        //           redeemer onto user_id/ref_code.
        //   SINGLE— a specific member is chosen at creation, so only that
        //           member may redeem it.
        //
        // Previously neither branch existed for single notes: user_id and
        // ref_code were written at creation and never checked again, so any
        // member holding the code could spend a note issued to someone else.
        $redeemerId = (int) ($user['id'] ?? 0);

        if (!empty($coupon['is_bulk'])) {
            if (strtolower((string) ($user['broker_investor'] ?? '')) !== 'broker') {
                return $fail('This credit note can only be redeemed by broker accounts.', $coupon);
            }
            if ((int) ($coupon['assigned_broker_id'] ?? 0) > 0) {
                $inDownline = $this->userModel->isDownlineOf(
                    $redeemerId,
                    (string) $coupon['assigned_ref_code']
                );
                if (!$inDownline) {
                    return $fail('This credit note is only valid for brokers in its assigned broker\'s team.', $coupon);
                }
            }
            // Already claimed by someone: only they may complete it. usage_limit
            // normally covers this, but the check is cheap and closes the gap if
            // a batch is ever issued with a limit above 1.
            $claimedBy = (int) ($coupon['user_id'] ?? 0);
            if ($claimedBy > 0 && $redeemerId !== $claimedBy) {
                return $fail('This credit note has already been claimed by another member.', $coupon);
            }
        } else {
            $assignedTo = (int) ($coupon['user_id'] ?? 0);

            // A single note with no assigned member predates the assignment
            // rule. It is not a bearer note — refuse it outright rather than
            // letting anyone spend it.
            if ($assignedTo <= 0) {
                return $fail('This credit note is not assigned to any member and cannot be used. Please contact support.', $coupon);
            }

            if ($redeemerId <= 0 || $redeemerId !== $assignedTo) {
                return $fail('This credit note was issued to a different member.', $coupon);
            }
        }

        if (!$coupon['is_active']) {
            return $fail('This coupon is currently inactive.', $coupon);
        }
        if ($coupon['expires_at'] && Time::parse($coupon['expires_at'])->isBefore(Time::now())) {
            return $fail('This coupon has expired.', $coupon);
        }
        if (\App\Models\CouponModel::isSpent($coupon)) {   // one note, one use
            return $fail('This credit note has already been used. A credit note can be used only once — please ask for a new one.', $coupon);
        }
        if ($cartTotal < (float) $coupon['min_purchase']) {
            return $fail(
                'Minimum purchase of ₹' . number_format($coupon['min_purchase'], 2)
                . ' is required to use this coupon.',
                $coupon
            );
        }

        $value = (float) $coupon['value'];
        if ($coupon['type'] === 'percent') {
            $discount = $cartTotal * min(1.00, $value / 100);
        } else { // fixed — capped at the cart total
            $discount = min($cartTotal, $value);
        }

        return ['ok' => true, 'message' => '', 'coupon' => $coupon, 'discount' => round($discount, 2)];
    }

    /**
     * Handles AJAX submission for applying a coupon code.
     */
    public function applyDiscount()
    {
        $security = \Config\Services::security();
        // Must ensure the request method is POST and is an AJAX request
        if (!$this->request->isAJAX() || !$this->request->getPost()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed or not an AJAX request.'
            ]);
        }

        $couponCode = $this->request->getPost('coupon_code');

        // 1. Validation 
        $rules = [
            // 'coupon_code' => 'required|max_length[20]',
            'coupon_code' => 'required|regex_match[/^[A-Za-z0-9\-]+$/]|max_length[20]',
        ];

        // Assume this data comes from the user's current session/cart
        // NOTE: You must securely pass the cart total here in a real app.
        $currentCartTotal = $this->request->getPost('cart_value');
        // var_dump($this->request->getPost()); exit();
        // CORRECTED METHODS:
        $csrf_data = [
            'csrf_token_name' => $security->getTokenName(), 
            'csrf_hash' => $security->getHash(), // This retrieves the NEW hash
        ];

        if (!$this->validate($rules)) {
            // Return validation errors as a single string
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Invalid code format. Please check the code.',
                'csrf' => $csrf_data // NEW: Always include the token data
            ]);
        }

        // --- Validate via the single source of truth (same gates the gateway
        //     submit enforces server-side, so the pre-check and the wire agree).
        $currentUser = $this->userModel->find(session()->get('user_id'));
        $result      = $this->_validateCoupon((string) $couponCode, (float) $currentCartTotal, $currentUser);

        if (!$result['ok']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $result['message'],
                'csrf'    => $csrf_data,
            ]);
        }

        $coupon         = $result['coupon'];
        $discountAmount = $result['discount'];
        $newTotal       = $currentCartTotal - $discountAmount;

        // Return SUCCESS. NOTE: usage is incremented only AFTER payment
        // confirmation (createPayment / gatewayCallback / gatewayWebhook).
        return $this->response->setJSON([
            'success'         => true,
            'message'         => "Coupon **" . esc($coupon['code']) . "** applied successfully! You saved.",
            'new_total'       => number_format($newTotal, 2),
            'discount_amount' => number_format($discountAmount, 2),
            'coupon_id'       => $coupon['id'],
            'csrf'            => $csrf_data,
        ]);
    }

    
     /**
     * Loads the payment model and fetches the data for a specific user.
     *
     * @param int $id_user The ID of the user.
     */
    public function getUserTotal($id_user)
    {

        // Fetch the data using the model function
        $data = $this->paymentModel->getUserTotals($id_user);

        // Optional: Load a view and pass the data to it
        // This assumes you have a view file at app/Views/payments/list.php
        return $data;
    }

    /**
     * Acknowledgement for the Sale of Units to the User
     */
    public function acknowlegdeSale(){
        $userId = (int) session()->get('user_id');

        // Pull the user's most recent payment so the acknowledge card can show
        // richer details (amount, plan, txn id) rather than just the flash text.
        $latestPayment = null;
        if ($userId > 0) {
            $latestPayment = $this->paymentModel
                ->where('id_user', $userId)
                ->where('status !=', 'Pending')   // skip in-flight gateway rows
                ->orderBy('id', 'DESC')
                ->first();
        }

        // A first payment from a member who is not yet verified must continue
        // through My Account, even when profile_upd is already 1. That state
        // means the form was saved, not that KYC/admin verification is done.
        $needsProfileUpdate = false;
        if ($userId > 0) {
            $u = $this->userModel->select('profile_upd, verified, role_id')->find($userId);
            if ($u) {
                $isStaff = in_array((int) ($u['role_id'] ?? 0), [1, 5, 6, 7, 8, 9, 10], true);
                $isVerified = in_array((int) ($u['verified'] ?? 0), [3, 4, 7, 8, 9, 10], true);
                $needsProfileUpdate = !$isStaff && (!$isVerified || (int) ($u['profile_upd'] ?? 0) !== 1);
            }
        }

        $data = [
            'title'           => 'Payment Acknowledgement',
            'latestPayment'   => $latestPayment,
            'profileComplete' => !$needsProfileUpdate,
            'needsProfileUpdate' => $needsProfileUpdate,
            'profileUrl'      => site_url('profile'),
        ];

        return view('properties/acknowledge', $data);
    }

    /** A focused member ledger — grouped by sale, not a copy of purchase history. */
    public function memberPayments()
    {
        $userId = (int) session()->get('user_id');
        if ($userId <= 0) return redirect()->to('login');
        $rows = $this->paymentModel->findAllUserPayments($userId);
        foreach ($rows as &$row) {
            $receipt = $this->receiptUrl((string) ($row['payment_pic'] ?? ''), (int) ($row['id'] ?? 0));
            $row['receipt_exists'] = $receipt['exists'];
            $row['receipt_placeholder'] = $receipt['placeholder'];
        }
        unset($row);
        $sales = [];
        foreach ($rows as $row) {
            $saleId = (string) ($row['sale_id'] ?? '');
            if ($saleId === '') continue;
            if (!isset($sales[$saleId])) $sales[$saleId] = [
                'sale_id' => $saleId, 'project_name' => (string) ($row['project_name'] ?? 'Broker Registration'),
                'billed' => 0.0, 'cleared' => 0.0, 'in_review' => 0.0, 'latest_date' => '', 'latest_status' => 'Pending', 'entries' => [],
            ];
            $sale =& $sales[$saleId];
            $sale['billed'] = max($sale['billed'], (float) ($row['amount_billed'] ?? 0));
            $status = (string) ($row['status'] ?? 'Pending');
            if (in_array($status, ['Approved', 'Part'], true)) $sale['cleared'] += (float) ($row['amount_paid'] ?? 0);
            if (in_array($status, ['Pending', 'New', 'AVerified'], true)) $sale['in_review'] += (float) ($row['amount_paid'] ?? 0);
            $when = (string) ($row['payment_date'] ?? $row['created_at'] ?? '');
            if ($when >= $sale['latest_date']) { $sale['latest_date'] = $when; $sale['latest_status'] = $status; }
            $sale['entries'][] = $row;
            unset($sale);
        }
        foreach ($sales as &$sale) {
            $sale['due'] = max(0, $sale['billed'] - $sale['cleared']);
            // A payment ledger is easier to reconcile in transaction order.
            usort($sale['entries'], static function (array $left, array $right): int {
                $leftDate = (string) ($left['payment_date'] ?? $left['created_at'] ?? '');
                $rightDate = (string) ($right['payment_date'] ?? $right['created_at'] ?? '');
                return strcmp($leftDate, $rightDate);
            });
        }
        unset($sale);
        try {
            (new \App\Models\NotificationModel())->markKindRead($userId, 'payment');
        } catch (\Throwable $e) {
            log_message('error', 'memberPayments markKindRead failed: ' . $e->getMessage());
        }
        return view('payments/member_ledger', ['title' => 'Payments', 'sales' => array_values($sales)]);
    }

    public function create($userid = null)
    {
        $user = $this->saleModel->find($userid);

        if (!$user) {
            return redirect()->to('/sales')->with('error', 'Sale not found.');
        }

        $data = [
            'title' => 'Add Payment for Sale ID: ' . $userid,
            'sale' => $user
        ];

        return view('templates/header', $data)
             . view('payments/form', $data)
             . view('templates/footer');
    }

    public function store()
    {
        $rules = [
            'sale_id' => 'required|is_natural_no_zero',
            'amount_billed' => 'required|numeric',
            'payment_date' => 'required|valid_date',
            'payment_method' => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->paymentModel->save($this->request->getPost());

        return redirect()->to('/payments/' . $this->request->getPost('sale_id'))->with('success', 'Payment added successfully.');
    }

    public function delete($id = null)
    {
        $payment = $this->paymentModel->find($id);

        if ($payment) {
            $saleId = $payment['sale_id'];
            $this->paymentModel->delete($id);
            return redirect()->to('/payments/' . $saleId)->with('success', 'Payment deleted successfully.');
        }

        return redirect()->back()->with('error', 'Payment not found.');
    }

    /***
    * View All Credit Notes 
    */
    public function creaditNotes(){
        $data = [
            'title' => 'Credit Notes Management',
        ];

        return view('payments/creditnotes', $data);
    }

    /***
    * Create New Credit Notes 
    */
    public function newCreaditNote(){

    }

    /**
     * AJAX endpoint to fetch incomes for a specific payment ID
     */
    public function getIncomes($payment_id = null)
    {
        if ($payment_id === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid Payment ID provided.']);
        }

        $db = \Config\Database::connect();
        
        // Fetch associated incomes with JOIN to get user details
        $builder = $db->table('incomes');
        $builder->select('incomes.*, users.first_name as user_name, users.ref_code');
        $builder->join('users', 'users.id = incomes.id_user', 'left');
        $builder->where('incomes.payment_id', $payment_id);
        $builder->orderBy('incomes.created_at', 'DESC');
        $incomes = $builder->get()->getResult();

        return $this->response->setJSON([
            'status' => 'success', 
            'data' => $incomes
        ]);
    }

    /***
     * MArk TDS paid for user
     */
    public function markTdsPaid()
    {
        // 1. Get the data from the POST request
        $saleId = $this->request->getPost('sale_id');
        $challanNo = $this->request->getPost('tds_challan_no');
        $paymentDate = $this->request->getPost('tds_payment_date');

        // 2. Basic Validation
        if (empty($saleId) || empty($challanNo) || empty($paymentDate)) {
            return redirect()->back()->with('error', 'All TDS fields are required.');
        }

        // 3. Load your model (Change 'PaymentModel' to whatever your actual model name is)
        $paymentModel = new \App\Models\PaymentModel(); 

        // 4. Prepare data for the update
        // Note: These column names must match the columns you added to your database table

        //get Balance and deduct the TDS paid fro mthe balance
        $existing_balance = $this->paymentModel->where('sale_id', $saleId)->first();
        $balance = $existing_balance['balance'] - $existing_balance['tds_amount'];
        $updateData = [
            'tds_status'       => 'Paid',
            'tds_challan_no'   => $challanNo,
            'tds_payment_date' => $paymentDate,
            'balance' => $balance,
        ];

        // 5. Update the database record where the sale_id matches
        $updated = $paymentModel->where('sale_id', $saleId)
                                ->set($updateData)
                                ->update();

        // 6. Return feedback to the UI
        if ($updated) {
            return redirect()->back()->with('success', 'TDS details successfully saved and marked as Paid.');
        } else {
            return redirect()->back()->with('error', 'Failed to update TDS details. Please try again.');
        }
    }

    /**
     * AJAX endpoint to send rejection reminder email to the user
     */
    public function sendRejectionReminder($payment_id = null)
    {
        // 1. Verify AJAX request
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['status' => 'error', 'message' => 'Method not allowed.']);
        }

        if ($payment_id === null) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Invalid Payment ID provided.']);
        }

        // 2. Fetch Payment Details
        $payment = $this->paymentModel->find($payment_id);
        
        if (!$payment) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Payment record not found.']);
        }

        // 3. Fetch User Details via id_user
        $user = $this->userModel->find($payment['id_user']);

        if (!$user || empty($user['email'])) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'User profile or email address not found.']);
        }

        // 4. Configure & Send Email via CodeIgniter Email class (uses your SendGrid SMTP config)
        $email = \Config\Services::email();
        $email->setTo($user['email']);
        
        $subject = 'Action Required: Your Payment (Sale ID: ' . $payment['sale_id'] . ') was Rejected';
        
        $message = "Dear " . esc($user['first_name']) . ",<br><br>";
        $message .= "This is an important reminder regarding your recent payment submission for Sale ID: <strong>" . esc($payment['sale_id']) . "</strong>.<br><br>";
        $message .= "Unfortunately, your payment has been marked as <strong>Rejected</strong> by our accounts team.<br><br>";
        $message .= "<strong>Reason for Rejection:</strong><br>";
        $message .= "<blockquote style='border-left: 4px solid #fca5a5; padding-left: 10px; color: #b91c1c;'>" . nl2br(esc($payment['notes'] ?? 'No specific reason provided.')) . "</blockquote><br>";
        $message .= "Please review your payment details. You may need to submit a new payment entry with the correct transaction details or receipt.<br><br>";
        $message .= "If you have any questions or believe this was a mistake, please contact our support team at <strong>admin@nivaragrand.com</strong>.<br><br>";
        $message .= "Thank you,<br><strong>Nivara Grand Accounts Team</strong>";

        $email->setSubject($subject);
        $email->setMessage($message);

        // Send Email and handle response
        if ($email->send()) {
            return $this->response->setJSON([
                'status' => 'success', 
                'message' => 'Reminder email sent successfully to ' . $user['email']
            ]);
        } else {
            // Optional: log the debugger output to track SendGrid/SMTP errors
            log_message('error', 'Failed to send rejection email: ' . $email->printDebugger(['headers']));
            return $this->response->setJSON([
                'status' => 'error', 
                'message' => 'Failed to send email. Please check SMTP configuration.'
            ]);
        }
    }

    /**
     * Displays the re-upload payment view for users with a rejected payment.
     */
    public function reupload()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');

        // A ledger row can target a particular rejected payment. Falling back to
        // the latest rejected payment keeps the existing navigation working.
        $paymentId = (int) $this->request->getGet('payment_id');
        $query = $this->paymentModel->where('id_user', $userId)
                                    ->where('status', 'Rejected');
        $payment = $paymentId > 0
            ? $query->where('id', $paymentId)->first()
            : $query->orderBy('id', 'DESC')->first();

        // If no rejected payment is found, redirect back to dashboard
        if (!$payment) {
            return redirect()->to('/dashboard')->with('error', 'No rejected payment found.');
        }

        $data = [
            'title' => 'Reupload Payment Details',
            'payment' => $payment
        ];

        // Ensure this view is placed in: app/Views/payment/reupload_payment.php
        return view('payments/reupload_payment', $data);
    }

    /**
     * Processes the re-uploaded payment details.
     */
    public function processReupload()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $paymentId = $this->request->getPost('payment_id');

        // Verify the payment belongs to the user and is actually rejected
        $payment = $this->paymentModel->where('id', $paymentId)
                                      ->where('id_user', $userId)
                                      ->where('status', 'Rejected')
                                      ->first();

        if (!$payment) {
            return redirect()->to('/dashboard')->with('error', 'Invalid payment record.');
        }

        // Set up validation rules based on the DB schema and view form
        // Note: 'amount_paid' is deliberately removed from validation as it's readonly
        $rules = [
            'payment_method' => 'required|in_list[UPI,Bank Transfer]',
            'transaction_id' => 'required',
            'payment_date'   => 'required|valid_date[Y-m-d]',
            'payment_pic'    => 'uploaded[payment_pic]|max_size[payment_pic,2048]|ext_in[payment_pic,png,jpg,jpeg,pdf]',
            'resubmission_note' => 'permit_empty|max_length[1000]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $existingNotes = !empty($payment['notes']) ? $payment['notes'] . "\n" : '';
        $previousReason = trim((string) ($payment['rejection_reason'] ?? $payment['notes'] ?? ''));
        $memberNote = trim((string) $this->request->getPost('resubmission_note'));
        $newNote = "[" . date('Y-m-d H:i:s') . "] Payment details re-submitted by user. Previous rejection reason: " . $previousReason;
        if ($memberNote !== '') {
            $newNote .= "\nMember message for Accounts: " . $memberNote;
        }

        // Prepare the updated data array
        // We do NOT update amount_paid here to prevent user tampering since it's readonly
        $updateData = [
            'payment_method'   => $this->request->getPost('payment_method'),
            'transaction_id'   => $this->request->getPost('transaction_id'),
            'payment_date'     => $this->request->getPost('payment_date'),
            'status'           => 'New', // Reset status to "New" so it re-enters the Stage A queue
            'rejection_reason' => null,   // Clear the previous rejection reason
            'notes'            => $existingNotes . $newNote, // Keep track of this activity
            // Re-uploaded payment must start the two-stage verification afresh.
            'verified_a_by'    => null,
            'verified_a_at'    => null,
            'verified_b_by'    => null,
            'verified_b_at'    => null,
            'bank_account_id'  => null,
        ];

        // Handle the file upload
        $file = $this->request->getFile('payment_pic');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            
            // Outside the docroot — see store_private_upload(). Previously this
            // went to FCPATH.'uploads' and was reachable by anyone with the URL.
            helper('upload');
            $updateData['payment_pic'] = store_private_upload($file, $newName);
        }

        // Update the payment record
        $this->paymentModel->update($paymentId, $updateData);

        // Real-time: it is back in Stage A's queue, and staff should not have
        // to notice that by re-reading a list they already went through.
        (new \App\Services\PaymentNotifier())->reuploaded(array_merge($payment, $updateData, [
            'id' => (int) $paymentId,
            'recheck_note' => $memberNote,
        ]));

        // Update the user's verified status back to "11" (Verification Pending)
        $this->userModel->update($userId, ['verified' => 11]);
        
        // Update the active session status so they aren't trapped in the rejection screen
        session()->set('verified', 11);

        return redirect()->to('payments/my')->with('success', 'Your receipt and recheck request have been sent to Accounts. This payment is now awaiting Stage A verification.');
    }

    // =========================================================================
    // RoI Code CRUD
    // =========================================================================

    /**
     * List all RoI Codes — GET /payments/roi-codes
     */
    public function roiCodesList()
    {
        // Project scope. Unlike coupons, every ROI code belongs to exactly one
        // project — there is no "any project" state to keep visible.
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        $roiBuilder = $this->roiCodeModel
            ->select('roi_codes.*, projects.project_name')
            ->join('projects', 'projects.id = roi_codes.project_id', 'left')
            ->orderBy('roi_codes.id', 'DESC');

        if ($projectId !== null) {
            $roiBuilder->where('roi_codes.project_id', $projectId);
        }

        $roiCodes = $roiBuilder->findAll();

        // Compute summary stats
        $now     = time();
        $total   = count($roiCodes);
        $active  = 0;
        $expired = 0;
        $totalUses = 0;
        $uniquePercents = [];

        foreach ($roiCodes as $r) {
            $isExpired = !empty($r['expires_at']) && strtotime($r['expires_at']) < $now;
            if ($r['is_active'] && !$isExpired) $active++;
            if ($isExpired || !$r['is_active'])  $expired++;
            $totalUses += (int)$r['times_used'];
            $uniquePercents[] = (float)$r['roi_percent'];
        }
        $uniquePercents = array_unique($uniquePercents);
        sort($uniquePercents);

        $data = array_merge([
            'title'          => 'RoI Codes Management',
            'roiCodes'       => $roiCodes,
            'uniquePercents' => $uniquePercents,
            'stats'          => [
                'total'      => $total,
                'active'     => $active,
                'expired'    => $expired,
                'total_uses' => $totalUses,
            ],
        ], $scope->viewData());

        return view('layouts/header', $data)
             . view('payments/roi_codes_list', $data)
             . view('layouts/footer');
    }

    /**
     * Show create form — GET /payments/roi-codes/new
     */
    public function roiCodesNew()
    {
        $data = [
            'title'    => 'New RoI Code',
            'errors'   => session()->getFlashdata('errors') ?? [],
            'projects' => $this->projectModel->orderBy('id', 'ASC')->findAll(),
            // Pre-select whatever the admin is currently scoped to.
            'selectedProjectId' => (new \App\Services\ProjectScopeService($this->projectModel))->resolve(),
        ];

        return view('layouts/header', $data)
             . view('payments/roi_codes_form', $data)
             . view('layouts/footer');
    }

    /**
     * Store new RoI code — POST /payments/roi-codes/store
     */
    public function roiCodesStore()
    {
        $rules = [
            'code'             => 'required|regex_match[/^[A-Za-z0-9\-]+$/]|max_length[30]|is_unique[roi_codes.code]',
            // ROI codes are project-specific, so a project is mandatory.
            'project_id'       => 'required|is_not_unique[projects.id]',
            'roi_percent'      => 'required|numeric|greater_than[0]|less_than_equal_to[100]',
            'multiplier_part'  => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'multiplier_90day' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'multiplier_emi'   => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'min_units'        => 'required|is_natural_no_zero',
            'usage_limit'      => 'required|is_natural',
            'expires_at'       => 'permit_empty|valid_date[Y-m-d\TH:i]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $expiresAt = $this->request->getPost('expires_at');
        if (!empty($expiresAt)) {
            // Convert datetime-local format (Y-m-dTH:i) to MySQL DATETIME
            $expiresAt = date('Y-m-d H:i:s', strtotime($expiresAt));
        } else {
            $expiresAt = null;
        }

        // Per-plan multipliers: blank → plan default; otherwise clamped to [0,1].
        $multiplierPart  = \App\Models\RoiCodeModel::normaliseMultiplier($this->request->getPost('multiplier_part'),  'part');
        $multiplier90day = \App\Models\RoiCodeModel::normaliseMultiplier($this->request->getPost('multiplier_90day'), '90day');
        $multiplierEmi   = \App\Models\RoiCodeModel::normaliseMultiplier($this->request->getPost('multiplier_emi'),   'emi');

        $this->roiCodeModel->insert([
            'code'             => strtoupper(trim($this->request->getPost('code'))),
            'project_id'       => (int)$this->request->getPost('project_id'),
            'roi_percent'      => (float)$this->request->getPost('roi_percent'),
            'multiplier_part'  => $multiplierPart,
            'multiplier_90day' => $multiplier90day,
            'multiplier_emi'   => $multiplierEmi,
            'is_active'        => $this->request->getPost('is_active') ? 1 : 0,
            'expires_at'       => $expiresAt,
            'usage_limit'      => (int)$this->request->getPost('usage_limit'),
            'times_used'       => 0,
            'min_units'        => (int)$this->request->getPost('min_units'),
            'description'      => trim($this->request->getPost('description') ?? ''),
            'created_at'       => date('Y-m-d H:i:s'),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('payments/roi-codes'))
                         ->with('success', 'RoI Code "' . strtoupper($this->request->getPost('code')) . '" created successfully.');
    }

    /**
     * Show edit form — GET /payments/roi-codes/edit/:id
     */
    public function roiCodesEdit(int $id)
    {
        $roi = $this->roiCodeModel->find($id);

        if (!$roi) {
            return redirect()->to(site_url('payments/roi-codes'))
                             ->with('error', 'RoI Code not found.');
        }

        $data = [
            'title'    => 'Edit RoI Code — ' . esc($roi['code']),
            'roi'      => $roi,
            'errors'   => session()->getFlashdata('errors') ?? [],
            'projects' => $this->projectModel->orderBy('id', 'ASC')->findAll(),
            'selectedProjectId' => (int) ($roi['project_id'] ?? 0) ?: null,
        ];

        return view('layouts/header', $data)
             . view('payments/roi_codes_form', $data)
             . view('layouts/footer');
    }

    /**
     * Update existing RoI code — POST /payments/roi-codes/update/:id
     * (accepts _method=PUT override from the form)
     */
    public function roiCodesUpdate(int $id)
    {
        $roi = $this->roiCodeModel->find($id);

        if (!$roi) {
            return redirect()->to(site_url('payments/roi-codes'))
                             ->with('error', 'RoI Code not found.');
        }

        $rules = [
            // ROI codes are project-specific, so a project is mandatory.
            'project_id'       => 'required|is_not_unique[projects.id]',
            'roi_percent'      => 'required|numeric|greater_than[0]|less_than_equal_to[100]',
            'multiplier_part'  => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'multiplier_90day' => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'multiplier_emi'   => 'permit_empty|numeric|greater_than_equal_to[0]|less_than_equal_to[1]',
            'min_units'        => 'required|is_natural_no_zero',
            'usage_limit'      => 'required|is_natural',
            'expires_at'       => 'permit_empty|valid_date[Y-m-d\TH:i]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('errors', $this->validator->getErrors());
        }

        $expiresAt = $this->request->getPost('expires_at');
        if (!empty($expiresAt)) {
            $expiresAt = date('Y-m-d H:i:s', strtotime($expiresAt));
        } else {
            $expiresAt = null;
        }

        // Per-plan multipliers: blank → plan default; otherwise clamped to [0,1].
        $multiplierPart  = \App\Models\RoiCodeModel::normaliseMultiplier($this->request->getPost('multiplier_part'),  'part');
        $multiplier90day = \App\Models\RoiCodeModel::normaliseMultiplier($this->request->getPost('multiplier_90day'), '90day');
        $multiplierEmi   = \App\Models\RoiCodeModel::normaliseMultiplier($this->request->getPost('multiplier_emi'),   'emi');

        $this->roiCodeModel->update($id, [
            'project_id'       => (int)$this->request->getPost('project_id'),
            'roi_percent'      => (float)$this->request->getPost('roi_percent'),
            'multiplier_part'  => $multiplierPart,
            'multiplier_90day' => $multiplier90day,
            'multiplier_emi'   => $multiplierEmi,
            'is_active'        => $this->request->getPost('is_active') ? 1 : 0,
            'expires_at'       => $expiresAt,
            'usage_limit'      => (int)$this->request->getPost('usage_limit'),
            'min_units'        => (int)$this->request->getPost('min_units'),
            'description'      => trim($this->request->getPost('description') ?? ''),
            'updated_at'       => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('payments/roi-codes'))
                         ->with('success', 'RoI Code "' . esc($roi['code']) . '" updated successfully.');
    }

    /**
     * Delete RoI code — POST /payments/roi-codes/delete/:id
     * (accepts _method=DELETE override from the form)
     */
    public function roiCodesDelete(int $id)
    {
        $roi = $this->roiCodeModel->find($id);

        if (!$roi) {
            return redirect()->to(site_url('payments/roi-codes'))
                             ->with('error', 'RoI Code not found.');
        }

        // Safety: refuse to delete a code that has already been used
        if ((int)$roi['times_used'] > 0) {
            return redirect()->to(site_url('payments/roi-codes'))
                             ->with('error', 'Cannot delete "' . esc($roi['code']) . '" — it has already been used ' . $roi['times_used'] . ' time(s). Deactivate it instead.');
        }

        $this->roiCodeModel->delete($id);

        return redirect()->to(site_url('payments/roi-codes'))
                         ->with('success', 'RoI Code "' . esc($roi['code']) . '" deleted.');
    }

    /**
     * Toggle active/inactive — POST /payments/roi-codes/toggle (AJAX)
     */
    public function roiCodesToggle()
    {
        $security = \Config\Services::security();

        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'AJAX only.']);
        }

        $id       = (int)$this->request->getPost('id');
        $newState = (int)$this->request->getPost('is_active');  // 0 or 1

        $csrf_data = [
            'csrf_token_name' => $security->getTokenName(),
            'csrf_hash'       => $security->getHash(),
        ];

        $roi = $this->roiCodeModel->find($id);

        if (!$roi) {
            return $this->response->setJSON(['success' => false, 'message' => 'RoI Code not found.', 'csrf' => $csrf_data]);
        }

        $this->roiCodeModel->update($id, [
            'is_active'  => $newState,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->response->setJSON([
            'success'  => true,
            'message'  => 'Status updated.',
            'new_state' => $newState,
            'csrf'     => $csrf_data,
        ]);
    }

    /**
     * Handles AJAX submission for validating and applying an RoI code.
     *
     * Expects POST: roi_code, cart_value
     * Returns JSON: { success, roi_percent, roi_display, new_total, discount_amount, csrf }
     *
     * The RoI code unlocks a percentage discount on the gross purchase amount.
     * TDS is then calculated on the discounted (post-RoI) amount — not on the original gross.
     *
     * Requires: roi_codes table with columns:
     * id, code (VARCHAR unique), roi_percent (DECIMAL), is_active (TINYINT),
     * expires_at (DATETIME nullable), usage_limit (INT, 0 = unlimited), times_used (INT),
     * min_units (INT default 5), description (VARCHAR nullable)
     */
    public function applyRoi()
    {
        $security = \Config\Services::security();

        // 1. Must be AJAX POST
        if (!$this->request->isAJAX() || !$this->request->getPost()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed or not an AJAX request.'
            ]);
        }

        $roiCode        = strtoupper(trim($this->request->getPost('roi_code')));
        $cartValue      = (float)$this->request->getPost('cart_value');
        $soldUnits      = (int)$this->request->getPost('sold_units');   // actual unit count from the form
        // The project the buyer is purchasing in. ROI codes are project-specific,
        // so the code is rejected unless it belongs to this project.
        $roiProjectId   = (int)$this->request->getPost('project_id');
        $isRegistration = (bool)$this->request->getPost('is_registration'); // broker enrolment fee — skip unit checks
        // The plan the user currently has selected: 'part' | '90day' | 'emi'.
        // Defaults to 'part' if not sent (older clients / registration flow).
        $plan           = strtolower(trim((string)$this->request->getPost('plan') ?: 'part'));
        if (!in_array($plan, ['part', '90day', 'emi'], true)) {
            $plan = 'part';
        }

        // 2. Refresh CSRF for every response
        $csrf_data = [
            'csrf_token_name' => $security->getTokenName(),
            'csrf_hash'       => $security->getHash(),
        ];

        // 3. Validate code format
        $rules = ['roi_code' => 'required|regex_match[/^[A-Za-z0-9\-]+$/]|max_length[30]'];
        if (!$this->validate($rules)) {
            return $this->response->setStatusCode(400)->setJSON([
                'success' => false,
                'message' => 'Invalid RoI Code format.',
                'csrf'    => $csrf_data,
            ]);
        }

        // 4. Database lookup
        $roi = $this->roiCodeModel->where('code', $roiCode)->first();

        if (!$roi) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'The RoI Code **' . esc($roiCode) . '** is invalid or does not exist.',
                'csrf'    => $csrf_data,
            ]);
        }

        // Audit every application attempt, not just completed sales — a code
        // tried and abandoned is still worth a trail.
        $this->_logRoiApplied($roiCode, (int) (session()->get('user_id') ?? 0), 0, 'applied');

        // 5. Business logic checks

        // 5z. Project match — an ROI code belongs to exactly one project and
        // may only be applied to a purchase in that project.
        if (($projectBlock = \App\Models\RoiCodeModel::projectBlockReason($roi, $roiProjectId ?: null)) !== null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => $projectBlock,
                'csrf'    => $csrf_data,
            ]);
        }

        // 5a. Active?
        if (!$roi['is_active']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This RoI Code is currently inactive.',
                'csrf'    => $csrf_data,
            ]);
        }

        // 5b. Expired?
        if (!empty($roi['expires_at']) && Time::parse($roi['expires_at'])->isBefore(Time::now())) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This RoI Code has expired.',
                'csrf'    => $csrf_data,
            ]);
        }

        // 5c. Usage limit?
        if ($roi['usage_limit'] > 0 && $roi['times_used'] >= $roi['usage_limit']) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'This RoI Code has reached its maximum usage limit.',
                'csrf'    => $csrf_data,
            ]);
        }

        // 5d. Minimum units guard — skipped for broker registration (no unit purchase involved).
        // The 90-day tab posts the initial instalment (₹91,000) as cart_value, not the
        // full purchase total, so a cart-value proxy would always fail for that tab.
        if (!$isRegistration) {
            $minUnits = isset($roi['min_units']) ? (int)$roi['min_units'] : 5;
            if ($soldUnits < $minUnits) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'This RoI Code requires a minimum purchase of ' . $minUnits . ' unit(s). '
                                 . 'Your purchase is ' . $soldUnits . ' unit(s).',
                    'csrf'    => $csrf_data,
                ]);
            }
        }

        // 6. Calculate discount — per-plan aware.
        //    The headline roi_percent is scaled by a per-plan multiplier so the
        //    same code can discount each plan differently. Defaults:
        //      Part Pay     → ×1.0    (full headline %)
        //      90-Day Plan  → ×1.0    (full headline %)
        //      Company Instl→ ×0.6667 (≈ 2/3 of headline %)
        $headlinePercent = (float)$roi['roi_percent'];          // e.g. 18.00
        $multipliers     = \App\Models\RoiCodeModel::multipliersFromRow($roi);
        $planMultiplier  = $multipliers[$plan] ?? 1.0;
        $effectivePercent= $headlinePercent * $planMultiplier;  // e.g. 12.00 on EMI

        $discountAmount = $cartValue * ($effectivePercent / 100);
        $newTotal       = max(0, $cartValue - $discountAmount);

        // 7. Return success. The frontend caches headline_percent + all three
        //    multipliers so it can re-derive the discount instantly when the
        //    user switches plan tabs — no extra round-trip needed.
        return $this->response->setJSON([
            'success'           => true,
            'message'           => 'RoI Code ' . esc($roi['code']) . ' applied! '
                                   . rtrim(rtrim(number_format($effectivePercent, 2), '0'), '.')
                                   . '% discount on this plan.',
            // Effective values for the plan that was sent
            'roi_percent'       => $effectivePercent,           // back-compat: this is now the *effective* %
            'effective_percent' => $effectivePercent,
            'roi_display'       => rtrim(rtrim(number_format($effectivePercent, 2), '0'), '.') . '% p.a.',
            // Headline % + per-plan multipliers for client-side recompute
            'headline_percent'  => $headlinePercent,
            'multiplier_part'   => (float)$multipliers['part'],
            'multiplier_90day'  => (float)$multipliers['90day'],
            'multiplier_emi'    => (float)$multipliers['emi'],
            'plan'              => $plan,
            'discount_amount'   => number_format($discountAmount, 2),
            'new_total'         => number_format($newTotal, 2),
            'roi_id'            => $roi['id'],
            'csrf'              => $csrf_data,
        ]);
    }

    // =========================================================================
    // Razorpay Payment Gateway
    // =========================================================================

    /**
     * AJAX endpoint — creates a Razorpay Order and returns the order_id +
     * public Key ID, so the browser can open the Razorpay Checkout modal.
     *
     * Route:  POST payments/initiate-gateway
     * Called: initiateGatewayPayment() in purchase.php JS
     *
     * Credentials are read from .env:
     *   RAZORPAY_KEY_ID
     *   RAZORPAY_KEY_SECRET
     *   RAZORPAY_API_BASE   (default: https://api.razorpay.com/v1)
     */
    public function initiateGatewayPayment()
    {
        $security = \Config\Services::security();

        // ── ENTRY POINT TRACE ─────────────────────────────────────────────────
        // Log immediately that the endpoint was hit, so we can confirm the route
        // is even being reached.
        $this->_rzpLog('=== initiateGatewayPayment ENTRY ===');

        try {
            if (!$this->request->isAJAX() || !$this->request->getPost()) {
                $this->_rzpLog('Rejected: not AJAX or empty POST. isAJAX='
                    . ($this->request->isAJAX() ? 'yes' : 'no')
                    . ' hasPost=' . (empty($this->request->getPost()) ? 'no' : 'yes'));
                return $this->response->setStatusCode(405)->setJSON([
                    'success' => false,
                    'message' => 'Method not allowed.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // ── Idempotency gate ──────────────────────────────────────────────────
            // Same one-time token as the manual path. The stale-Pending cleanup
            // further down reads existing rows and THEN inserts, so two clicks
            // landing together both saw "nothing stale" and both inserted — the
            // race that produced two payment rows for one purchase. This check
            // (plus the UNIQUE index that backs it) closes that window.
            //
            // The page rotates the token after every initiate response, so a
            // deliberate retry after an abandoned checkout still works; only
            // submissions racing on the SAME token are collapsed to one.
            $requestToken = trim((string) ($this->request->getPost('request_token') ?? ''));
            if ($requestToken !== '') {
                $already = $this->paymentModel->findByRequestToken($requestToken);
                if ($already) {
                    $this->_rzpLog('Rejected: duplicate submission — token ' . $requestToken
                        . ' already recorded as payment ' . $already['id']);
                    return $this->response->setJSON([
                        'success' => false,
                        'result'  => 'duplicate',
                        'message' => 'This purchase has already been started. Please check your payment history before trying again.',
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }
            }

            // ── Credentials ───────────────────────────────────────────────────────
            $keyId     = rzp_conf()['key_id'];
            $keySecret = rzp_conf()['key_secret'];
            $apiBase   = rzp_conf()['api_base'];

            // ── Session / POST data ───────────────────────────────────────────────
            $userid = esc(session()->get('user_id'));
            $this->_rzpLog('Step 1: session userid=' . var_export($userid, true));

            if (empty($userid)) {
                $this->_rzpLog('FATAL: Session has no user_id — user not logged in or session expired.');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Your session has expired. Please log in again.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $user = $this->userModel->find($userid);
            $this->_rzpLog('Step 2: userModel->find returned ' . ($user ? 'user_id=' . $user['id'] : 'NULL'));

            if (!$user) {
                $this->_rzpLog('FATAL: User not found for userid=' . $userid);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'User account not found. Please log in again.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $post   = $this->request->getPost();
            $this->_rzpLog('Step 3: POST keys=' . implode(',', array_keys($post)));

            $amount         = (int)($post['amount']           ?? 0);
            $soldUnits      = (int)($post['sold_units']       ?? 0);
            $projectId      = (int)($post['project_id']       ?? 0);
            $isRegistration = (bool)($post['is_registration'] ?? false);

            // ── P0-1: never silently default a unit purchase to project 1. A
            // purchase must carry a real, existing project_id. Broker registration
            // is project-independent (legacy value = 1; Phase 1 moves it to 0).
            if ($isRegistration) {
                // P1-5: registration is project-independent → store 0 (no project).
                // Commission still resolves via getSponsorValue's default-project fallback.
                $projectId = 0;
            } elseif ($projectId <= 0 || !$this->projectModel->find($projectId)) {
                $this->_rzpLog('Rejected: invalid/missing project_id=' . $projectId);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Please select a valid project before continuing.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            } elseif (($blockReason = $this->projectModel->purchaseBlockReason($projectId)) !== null) {
                // Lifecycle gate — only an ACTIVE project takes a NEW purchase.
                // Existing buyers' dues go through the top-up routes, not here.
                $this->_rzpLog('Rejected: project ' . $projectId . ' not open for purchase — ' . $blockReason);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $blockReason,
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $this->_rzpLog('Step 4: parsed amount=' . $amount . ' soldUnits=' . $soldUnits
                . ' projectId=' . $projectId . ' isReg=' . ($isRegistration ? 'yes' : 'no'));

            // ── Access gate: permitted to buy this project? ───────────────────
            // Same rule as the manual path. Registration is project-independent
            // and exempt.
            if (!$isRegistration) {
                $accessBlock = (new \App\Services\ProjectAccessService())
                    ->blockReason((int) $userid, $projectId);
                if ($accessBlock !== null) {
                    $this->_rzpLog('Rejected: project ' . $projectId . ' not permitted for user ' . $userid);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $accessBlock,
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }
            }

            // ── Gate: pending-payment block ───────────────────────────────────────
            // If `purchase_with_pending_payment` is on FOR THIS PROJECT and the
            // user already has an unpaid balance IN THIS PROJECT, refuse to start
            // a new one. Both halves are project-scoped: each project sets its
            // own rule, and dues stay confined to the project they arose in, so
            // arrears on one never block a purchase in another (owner's
            // decision, 2026-08-03). Registration is a separate flow and exempt.
            if (!$isRegistration) {
                $projSettings = new \App\Services\ProjectSettingService();
                if ($projSettings->getBool('purchase_with_pending_payment', $projectId)) {
                    $pending = $this->paymentModel->getUserPendingPurchase((int)$userid, $projectId);
                    if ($pending && (float)$pending['balance'] > 0) {
                        $this->_rzpLog('Rejected: user has pending purchase ' . $pending['sale_id']
                            . ' with balance ' . $pending['balance']);
                        return $this->response->setJSON([
                            'success'      => false,
                            'message'      => 'You have a pending payment from a previous purchase. Please clear it before starting a new purchase.',
                            'redirect'     => site_url('payments/pay-now/' . urlencode($pending['sale_id'])),
                            'pending_sale' => $pending['sale_id'],
                            'csrf'         => $this->_pgCsrfData($security),
                        ]);
                    }
                }
            }

            if ($amount <= 0) {
                $this->_rzpLog('Rejected: amount is zero or negative — ' . $amount);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Invalid payment amount.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // ── Server-side TDS + discount calculation (mirrors createPayment) ────
            // We compute everything from inputs the client cannot manipulate
            // (qty + roi_code + coupon_amount), then verify that what the
            // client sent as `amount` (the net payable) matches what we
            // computed. The gateway gets the SERVER-computed net, not the
            // client's value.
            // Never trust a client-provided classification; a crafted request
            // must not turn a Broker into an Investor or alter payment audit data.
            $boi = (string) ($user['broker_investor'] ?? 'Investor');
            if ($boi !== 'Broker' && $boi !== 'Investor') $boi = 'Investor';
            if ($isRegistration && $boi !== 'Broker') {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Only broker accounts can make a broker registration payment.',
                    'csrf'    => $this->_pgCsrfData($security),
                ], 403);
            }

            // ── SERVER-AUTHORITATIVE COUPON ───────────────────────────────────
            // We take only the coupon CODE from the client and NEVER its amount.
            // The discount is re-validated + recomputed below (once the gross is
            // known) via the same _validateCoupon() the AJAX pre-check uses — so
            // skipping the pre-check, tampering with coupon_amount, or reusing a
            // code outside the assigned broker's downline all fail here.
            $coupon_code   = strtoupper(trim((string)($post['coupon_code'] ?? '')));
            $coupon_amount = 0.0;   // set only from a server-validated code
            $coupon_row    = null;

            $roi_code            = trim($post['roi_code'] ?? '');
            $roi_percent         = 0.0;
            $roi_discount_amount = 0.0;

            // ── Tier-aware authoritative GROSS amount ─────────────────────────
            // For non-registration purchases, the gross is qty × current unit
            // cost from the live tier logic. We never trust the client's
            // amount for the gross value.
            $authoritativeGross    = $amount;   // default to client's value (registration etc.)
            $serverUnitCost        = 0.0;
            $houseQuote            = null;      // House builder: the house the buyer designed, priced by the server
            $BROKER_REG_MAX_COUPON = 0.0;       // set in the registration block below

            // ── Broker registration: server-authoritative gross ───────────────
            // Gross is the fixed broker fee. The coupon (validated below) is
            // capped so the user always pays at least ₹100; the net charge is
            // recomputed AFTER coupon validation, defeating client tampering on
            // the `amount` field.
            if ($isRegistration) {
                $BROKER_REG_FEE        = $this->getBrokerRegFee();
                $BROKER_REG_MAX_COUPON = max(0, $BROKER_REG_FEE - 100);
                $authoritativeGross    = $BROKER_REG_FEE;
            }

            if (!$isRegistration && $soldUnits > 0) {
                $projectInfo = $this->getCurrentUnitCost($projectId, (int) ($post['plot_id'] ?? 0));
                if (!$projectInfo) {
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'Project not found. Please refresh the page.',
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }

                // Sold-out / not enough inventory left
                if ((int)$projectInfo['units_left_total'] < $soldUnits) {
                    return $this->response->setJSON([
                        'success'    => false,
                        'message'    => 'Only ' . $projectInfo['units_left_total'] . ' unit(s) are available now. Please refresh the page and try again.',
                        'price_changed' => true,
                        'units_left' => (int)$projectInfo['units_left_total'],
                        'csrf'       => $this->_pgCsrfData($security),
                    ]);
                }

                $serverUnitCost     = (float)$projectInfo['current_value_raw'];
                $authoritativeGross = $serverUnitCost * $soldUnits;
                if (! empty($projectInfo['house_quote'])) {
                    $houseQuote         = $projectInfo['house_quote'];
                    $authoritativeGross = (float) $houseQuote['total'];   // exactly the designed house's price
                    // the buyer's floor plan only if they uploaded it (properties/house-floorplan), to their own folder
                    $fp = $houseQuote['selection']['floor_plan'] ?? '';
                    if ($fp !== '' && ! is_file(WRITEPATH . 'uploads/house_plans/' . (int) $userid . '/' . $fp)) {
                        $houseQuote['selection']['floor_plan'] = '';
                    }
                }

                // ── Validate the per-unit price the client SAW ─────────────
                // If the client sent a unit_cost field, compare it against the
                // server's live (tier-aware) price. If they don't match, the
                // tier rolled over since the page loaded — refuse and ask the
                // user to refresh.
                $clientUnitCost = (float)str_replace(',', '', (string)($post['unit_cost'] ?? '0'));
                if ($clientUnitCost > 0) {
                    $tolerance = 1.00;   // ₹1 per-unit tolerance for rounding
                    if (abs($serverUnitCost - $clientUnitCost) > $tolerance) {
                        $this->_rzpLog('Unit price mismatch — client=' . $clientUnitCost
                            . ' server=' . $serverUnitCost
                            . ' qty=' . $soldUnits);
                        return $this->response->setJSON([
                            'success'         => false,
                            'message'         => 'The unit price has been updated since you loaded this page. Please refresh and try again.',
                            'price_changed'   => true,
                            'new_unit_price'  => $serverUnitCost,
                            'old_unit_price'  => $clientUnitCost,
                            'csrf'            => $this->_pgCsrfData($security),
                        ]);
                    }
                }
            }

            if (!empty($roi_code)) {
                $this->_rzpLog('Step 5: validating roi_code=' . $roi_code);
                $roiRecord = $this->roiCodeModel
                    ->where('code', strtoupper($roi_code))
                    ->where('is_active', 1)
                    ->first();
                if ($roiRecord) {
                    // Per-plan ROI multipliers: effective % = headline × multiplier.
                    // For Part Pay & 90-Day default multiplier is 1.0; for
                    // Company Instl. it's 0.6667 unless overridden.
                    $planForRoi = strtolower((string)($post['plan'] ?? 'part'));
                    if (!in_array($planForRoi, ['part', '90day', 'emi'], true)) $planForRoi = 'part';
                    $headlinePct  = (float)$roiRecord['roi_percent'];
                    $effectivePct = \App\Models\RoiCodeModel::effectivePercentForPlan($roiRecord, $planForRoi);
                    $roi_percent         = $effectivePct;
                    // ROI discount = percentage of GROSS, not of net
                    $roi_discount_amount = $authoritativeGross * ($effectivePct / 100);
                    $this->_rzpLog('Step 5: roi found — headline=' . $headlinePct . ' effective=' . $effectivePct . ' plan=' . $planForRoi . ' disc=' . $roi_discount_amount);
                } else {
                    $roi_code = '';
                    $this->_rzpLog('Step 5: roi code NOT found, cleared');
                }
            }

            // The plan's own % off the total (Payment Plans › "% off"), added to any ROI code; kept in the ROI
            // discount figures so receipts, the ledger and refunds read it like any other discount.
            if (!$isRegistration) {
                $planPctOff = (new \App\Services\PlanCatalogueService())->purchasePercentOff(
                    (int) $projectId, (string) ($post['plan'] ?? ''), (int) ($post['plot_id'] ?? 0), (int) ($post['house_type_id'] ?? 0)
                );
                if ($planPctOff > 0) {
                    $roi_percent         += $planPctOff;
                    $roi_discount_amount += round($authoritativeGross * $planPctOff / 100, 2);
                    $this->_rzpLog('Step 5b: plan % off ' . $planPctOff . ' → total discount ' . $roi_discount_amount);
                }
            }

            // ── Re-validate the coupon SERVER-SIDE against the authoritative
            //    gross (mirrors applyDiscount exactly). The discount is computed
            //    here, never taken from the client. On any failure we reject the
            //    whole payment rather than silently dropping the discount, so a
            //    tampered/expired/out-of-team code can't sneak a charge through.
            if ($coupon_code !== '') {
                $couponCheck = $this->_validateCoupon($coupon_code, (float) $authoritativeGross, $user);
                if (!$couponCheck['ok']) {
                    $this->_rzpLog('Rejected: coupon "' . $coupon_code . '" failed server validation — ' . $couponCheck['message']);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $couponCheck['message'],
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }
                $coupon_row    = $couponCheck['coupon'];
                $coupon_amount = (float) $couponCheck['discount'];

                // Registration: cap the coupon so at least ₹100 stays payable,
                // then the net charge = gross − coupon (server-authoritative).
                if ($isRegistration) {
                    $coupon_amount = min($coupon_amount, (float) $BROKER_REG_MAX_COUPON);
                }
                $this->_rzpLog('Coupon "' . $coupon_code . '" validated — discount=' . $coupon_amount
                    . ' gross=' . $authoritativeGross . ' isReg=' . ($isRegistration ? 'yes' : 'no'));
            }

            // Registration net charge is derived from the SERVER coupon, not the
            // client's `amount`. (Non-registration keeps the client's plan
            // initial as today's charge; the coupon reduces the total below.)
            if ($isRegistration) {
                $expectedNet = max(100, (int) round($authoritativeGross - $coupon_amount));
                if ((int) $amount !== $expectedNet) {
                    $this->_rzpLog('Registration net recomputed — client=' . $amount
                        . ' server=' . $expectedNet . ' coupon=' . $coupon_amount);
                    $amount = $expectedNet;   // force the server's value
                }
            }

            // ── Plan initials (today's gateway charge), bracketed by qty ─────────
            //   - Part Pay      : 1–3u ₹21,000 · 4–6u ₹31,000 · 7+ units ₹91,000
            //   - Company EMI   : 1–3u ₹21,000 · 4–6u ₹33,000 · 7+ units ₹91,000
            //   - 90-day Plan   : ₹91,000 flat
            $emiDp = ($soldUnits <= 3) ? 21000
                  : (($soldUnits <= 6) ? 33000 : 91000);
            $partInit = ($soldUnits <= 3) ? 21000
                     : (($soldUnits <= 6) ? 31000 : 91000);

            // ─────────────────────────────────────────────────────────────────
            // Unified amount convention (applies to ALL plans and ALL methods):
            //
            //   amount_billed = Gross − ROI − Coupon         (Net Investment)
            //   tds_amount    = 1% × amount_billed           (informational only;
            //                                                 paid separately by user,
            //                                                 NEVER deducted)
            //   balance       = amount_billed − amount_paid
            //
            // The plan-specific "initial" (Part Pay bracket / EMI DP / 90-day ₹99k)
            // is the `amount_paid` today; `balance` is whatever is left of the Net
            // Investment after that initial.
            // ─────────────────────────────────────────────────────────────────

            $plan      = strtolower(trim((string)($post['plan'] ?? 'part')));

            // ── Purchase guard: units, a known plan, and a staged plan only where it is offered ──
            // Without these a crafted request could send sold_units=0 (the client's amount then
            // becomes the gross) or an unknown / unavailable plan (no pay-today rule applies), and
            // book a plot for a token amount.
            $gPlotId  = (int) ($post['plot_id'] ?? 0);
            $gProject = $isRegistration ? [] : ((array) ($this->projectModel->find($projectId) ?? []));
            $gPlot    = ($gPlotId > 0 && ! $isRegistration)
                ? db_connect()->table('project_plots')->select('id, house_type_id, plot_kind')->where('id', $gPlotId)->where('project_id', $projectId)->get()->getRowArray()
                : null;
            $mKind    = \App\Services\PurchaseGuard::purchaseKind($gProject, $gPlot, (int) ($post['house_type_id'] ?? 0));
            $pKind    = \App\Services\PurchaseGuard::planKind($mKind, $gPlot, (int) $projectId);   // 'rental' for a building with Rental plans
            $mStages  = ($plan === 'milestone' && ! $isRegistration)
                ? (new \App\Services\MilestonePlanService())->stagesForProject((int) $projectId, $mKind) : [];
            // A plan the admin switched off (Settings > Payment Plans, "Offered? No") or deleted is refused, not just hidden.
            // No catalogue row at all keeps the old behaviour (an unseeded project still sells).
            $planModel = new \App\Models\PaymentPlanModel();
            $planRow   = $isRegistration ? null : $planModel->currentVersion((int) $projectId, $plan, $pKind);
            // The admin's own plan (not one of the built-in five): sold when switched on, priced from its terms below.
            $customRow = ($planRow && \App\Models\PaymentPlanModel::offeredInSection($planRow, $pKind) && ! in_array($plan, \App\Services\PurchaseGuard::PURCHASE_PLANS, true)) ? $planRow : null;
            $guardErr  = \App\Services\PurchaseGuard::planError($plan, (bool) $isRegistration, (int) $soldUnits, $mStages, $customRow !== null);
            if ($guardErr === null && $customRow) {
                $el = json_decode((string) $customRow['eligibility'], true) ?: [];
                if ((int) $soldUnits < (int) ($el['min_qty'] ?? 1) || (isset($el['max_qty']) && (int) $soldUnits > (int) $el['max_qty'])) {
                    $guardErr = 'This payment plan is not offered for this quantity. Please choose another plan.';
                }
            }
            $planGone  = ! $isRegistration && $planRow === null
                && $planModel->where('project_id', (int) $projectId)->where('code', $plan)->countAllResults() > 0;
            if ($guardErr === null && ($planGone || ($planRow && !\App\Models\PaymentPlanModel::offeredInSection($planRow, $pKind)))) {
                $guardErr = 'This payment plan is not offered for this purchase. Please choose another plan.';
            }
            if ($guardErr !== null) {
                $this->_rzpLog('Rejected by purchase guard: ' . $guardErr . ' plan=' . $plan . ' units=' . $soldUnits . ' user=' . $userid);
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $guardErr,
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // ── Today's charge is the SERVER's figure, not the page's ──────────
            // Part / Company Instl. / 90-day have a fixed or quantity-bracketed
            // initial, and a credit note comes off it. The page used to send the
            // bare initial (e.g. ₹91,000 for 10 units) even when a ₹50,000 note
            // made the real figure ₹41,000, and this method trusted it, so the
            // gateway charged the wrong amount. Computed here from the plan
            // catalogue, the charge cannot drift from the plan again.
            // Part / 90-day / EMI set to "the member chooses": at least the minimum (less the credit note), at most what is owed.
            if (!$isRegistration && $soldUnits > 0 && in_array($plan, ['part', '90day', 'emi'], true)
                && ($choiceMin = (new \App\Services\PlanCatalogueService())->memberChoiceMin((int) $projectId, $plan, $pKind)) !== null) {
                $owed  = max(0, $authoritativeGross - $roi_discount_amount - $coupon_amount);
                $floor = max(0, min($choiceMin, $authoritativeGross - $roi_discount_amount) - $coupon_amount);
                if ($amount + 0.01 < $floor || $amount > $owed + 0.01) {
                    $this->_rzpLog('Rejected: member-choice first payment ' . $amount . ' outside ' . $floor . '..' . $owed . ' plan=' . $plan);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $amount + 0.01 < $floor
                            ? 'The earnest payment must be at least ₹' . number_format($floor, 0) . '.'
                            : 'That is more than the total payable of ₹' . number_format($owed, 0) . '.',
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }
            }
            if (!$isRegistration && $soldUnits > 0 && in_array($plan, ['part', '90day', 'emi'], true)) {
                $expectedToday = (new \App\Services\PlanCatalogueService())
                    ->minimumFirstPayment((int) $projectId, $plan, (int) $soldUnits, (float) $coupon_amount, $pKind);   // shop plots: the Shop plans
                if ($expectedToday !== null) {
                    $expectedToday = (int) round($expectedToday);
                    if ($expectedToday !== (int) $amount) {
                        $this->_rzpLog('Pay-today recomputed — client=' . $amount . ' server=' . $expectedToday
                            . ' plan=' . $plan . ' qty=' . $soldUnits . ' coupon=' . $coupon_amount);
                        $amount = $expectedToday;
                    }
                    if ($amount < 1) {
                        return $this->response->setJSON([
                            'success' => false,
                            'message' => 'Your credit note covers the whole of today\'s payment, so no online payment is needed. Please use the credit-note confirmation instead.',
                            'csrf'    => $this->_pgCsrfData($security),
                        ]);
                    }
                }
            }

            // ── Broker → Investor fee adjustment ───────────────────────────────
            // When a Broker buys their first units, the registration fee they
            // already paid (₹8,100 old rate or ₹5,100 new rate) is credited
            // against this purchase. We fetch the ACTUAL amount they paid
            // server-side rather than trusting the client or hardcoding a rate.
            //
            // Only applied on the upgrade purchase (upgradeToInvestor=1) and
            // never on a registration row itself. getBrokerRegistrationCredit()
            // also guards against double-crediting (returns 0 if already an
            // Investor / already upgraded).
            // Purchasing units never changes a Broker's classification. A role
            // or classification change must be an explicit admin action.
            $isUpgradePurchase = false;

            // ── Gate: only an APPROVED broker may upgrade to Investor ──────────
            // A Broker can buy a unit (upgrade) only after their registration
            // payment is Approved. If their first/registration payment was
            // abandoned/rejected/pending, this purchase must NOT be treated as
            // an upgrade (which would credit the unpaid registration fee and
            // mis-price the unit). Block it and tell them to complete
            // registration first. Checked against the DB's current role, not the
            // client-supplied flag.
            $userIsBroker = (($user['broker_investor'] ?? '') === 'Broker');
            if ($isUpgradePurchase && $userIsBroker && !$this->hasApprovedBrokerRegistration((int)$userid)) {
                $this->_rzpLog('Rejected upgrade: user=' . $userid
                    . ' has no APPROVED broker registration — cannot upgrade to Investor.');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Your broker registration payment is not approved yet. Please complete your broker registration and wait for it to be approved before purchasing a unit (Upgrade to Investor).',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $brokerCredit = $isUpgradePurchase
                ? $this->getBrokerRegistrationCredit((int)$userid)
                : 0.0;

            // Net Investment = Gross − Broker credit − ROI − Coupon.
            // Broker credit comes off first (it's money already paid to the
            // company), then promotional discounts apply. Floored at 0.
            $netBilled = max(0, $authoritativeGross - $brokerCredit - $roi_discount_amount - $coupon_amount);

            if ($brokerCredit > 0) {
                $this->_rzpLog('Broker upgrade credit applied: user=' . $userid
                    . ' credit=' . $brokerCredit
                    . ' gross=' . $authoritativeGross
                    . ' netBilled=' . $netBilled);
            }

            $isFirstTimeBroker  = ($boi === 'Broker' && $isRegistration);
            $tds_percentage     = ($isFirstTimeBroker || $isRegistration) ? 0.00 : 1.00;
            // TDS = 1% of Net Investment (Billed). Informational only.
            // The user pays this separately to the tax authority and notifies us
            // via the dashboard. NOT deducted from amount_paid or balance.
            $tds_amount         = round($netBilled * ($tds_percentage / 100), 2);

            // The client's `amount` field is the net the user agreed to pay
            // today — derived from the selected plan (Part/EMI/90-day), so
            // it's plan-aware. We trust the client's net for the gateway
            // charge and rely on the unit-cost check above to catch the only
            // attack we actually care about: stale tier price.
            //
            // Balance = Net Investment − amount paid today. Simple, plan-agnostic.
            // ── Milestone plan (built houses): the first payment is the plan's first stage,
            // a fixed share of the Net Investment — the server's figure, not the page's.
            if ($plan === 'milestone' && !$isRegistration && $netBilled > 0) {
                $mFirst = (new \App\Services\MilestonePlanService())->firstPayment((int) $projectId, (float) $netBilled, $mKind, $pKind);
                if ($mFirst > 0 && $mFirst !== (int) $amount) {
                    $this->_rzpLog('Milestone first payment recomputed — client=' . $amount . ' server=' . $mFirst);
                    $amount = $mFirst;
                }
            }
            // ── The admin's own plan: today's payment is the server's quote from the plan's terms ──
            if ($customRow && !$isRegistration && $netBilled > 0) {
                $cq = (new \App\Services\PlanScheduleEngine())->quote((array) json_decode((string) $customRow['terms'], true), [
                    'gross'           => $authoritativeGross - $brokerCredit,
                    'qty'             => (int) $soldUnits,
                    'roi_discount'    => $roi_discount_amount,
                    'coupon_discount' => $coupon_amount,
                    'member_amount'   => (float) $amount,   // only read by a plan where the member chooses today's amount
                ]);
                $cToday = (int) round(min($cq['payable_today'], $netBilled));
                if ($cToday !== (int) $amount) {
                    $this->_rzpLog('Custom-plan first payment recomputed — plan=' . $plan . ' client=' . $amount . ' server=' . $cToday);
                    $amount = $cToday;
                }
            }
            $calculated_balance = max(0, $netBilled - $amount);

            // ── Full Payment: server-side floor on the FIRST payment ──────────
            // The comment above trusts the client's net because every other plan
            // computes it from a fixed initial. Full Payment does not — the
            // member types it — so this one plan needs its own bound checked
            // here. Units are booked on first approval, so the floor is what
            // stops a token payment holding a project's inventory.
            if ($plan === 'full' && $netBilled > 0) {
                // A house reads the house Full Payment plan's minimum (Settings > Payment Plans > Houses).
                $fullKind  = $pKind;   // plot / housing / rental: that set's Full Payment plan
                // "A fixed amount": the server charges exactly the admin's first payment (never more than the
                // total); the balance is cleared later from Pay Now.
                $fullFixed = (new \App\Services\PlanCatalogueService())->fullPlanFixedFirst((int) $projectId, $fullKind);
                if ($fullFixed !== null) {
                    $fixedToday = (int) round(min($fullFixed, $netBilled));
                    if ($fixedToday !== (int) $amount) {
                        $this->_rzpLog('Full-plan fixed first payment recomputed — client=' . $amount . ' server=' . $fixedToday);
                        $amount = $fixedToday;
                    }
                    $calculated_balance = max(0, $netBilled - $amount);
                }
                $fullFloor = min((new \App\Services\PlanCatalogueService())->fullPlanMinFirst((int) $projectId, (float) self::FULL_PLAN_MIN_FIRST, $fullKind), $netBilled);
                if ($amount + 0.01 < $fullFloor) {
                    $this->_rzpLog('Rejected: full-plan first payment ' . $amount
                        . ' below floor ' . $fullFloor);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => 'The first payment on a Full Payment purchase must be at least ₹'
                                     . number_format($fullFloor, 0) . '.',
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }
            }

            // ── Build receipt ID (≤ 40 chars per Razorpay rules) ──────────────────
            $receipt = 'NG-' . $userid . '-' . time();

            // ── Pack context into Razorpay `notes` (max 15 keys, 256 chars each) ──
            $notes = [
                'user_id'           => (string)$userid,
                'sold_units'        => (string)$soldUnits,
                'project_id'        => (string)$projectId,
                'is_registration'   => $post['is_registration']   ?? '0',
                'broker_investor'   => $boi,
                'upgradeToInvestor' => '0',
                'apinv'             => $post['apinv']             ?? '0',
                'roi_code'          => $roi_code,
                'roi_discount'      => (string)$roi_discount_amount,
                'coupon_amount'     => (string)$coupon_amount,
                // The validated coupon CODE is persisted here so the success
                // handlers (gatewayCallback / gatewayWebhook) can mark it used
                // and stamp the redeemer — exactly once, on payment success.
                'coupon_code'       => (string)$coupon_code,
                'plan'              => $plan,
                // Human-readable notes — preserved through the callback so the
                // user-facing notes column reads (e.g.) "Broker Registration
                // with Applied discount of Rs. 5000" instead of "RZP_SUCCESS|…".
                'humanNotes'        => substr((string)($post['notes'] ?? ''), 0, 256),
            ];

            // ── Create order at Razorpay ──────────────────────────────────────────
            // Razorpay amounts are in PAISE (subunit), so multiply by 100.
            $orderPayload = json_encode([
                'amount'          => $amount * 100,
                'currency'        => 'INR',
                'receipt'         => $receipt,
                'payment_capture' => 1,            // auto-capture on authorisation
                'notes'           => $notes,
            ]);

            $this->_rzpLog('Step 6: payload ready, calling Razorpay /orders');

            // ── Preflight checks ──────────────────────────────────────────────────
            if (!function_exists('curl_init')) {
                $this->_rzpLog('Preflight FAIL: PHP cURL extension is not installed.');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Server is missing required cURL extension. Please contact support.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }
            if (empty($keyId) || empty($keySecret) || stripos($keyId, 'rzp_') !== 0) {
                $this->_rzpLog('Preflight FAIL: Missing/invalid RAZORPAY_KEY_ID or RAZORPAY_KEY_SECRET in .env. '
                    . 'keyId_length=' . strlen($keyId) . ' keyId_prefix=' . substr($keyId, 0, 8)
                    . ' secret_length=' . strlen($keySecret));
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Payment gateway is not configured correctly. Please contact support.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // Razorpay rejects amounts below 100 paise (₹1.00)
            if ($amount < 1) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Payment amount must be at least ₹1.00.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // ── Per-transaction ceiling ──────────────────────────────────────
            // Razorpay caps one order; over it, /orders answers 400 "Amount
            // exceeds maximum amount allowed." That is a gateway limit, not a
            // mistake by the member, so it is caught HERE and explained in a
            // sentence they can act on — rather than surfaced as a rejection
            // after they have already committed to paying.
            //
            // Reached by ordinary use: Full Payment charges the whole total by
            // default, so any basket above the cap failed every single time.
            // Every other plan's initial (₹21k–₹91k) is far below it.
            $onlineCap = rzp_max_order_amount();
            if ($amount > $onlineCap) {
                $this->_rzpLog('Rejected: amount ' . $amount . ' exceeds online cap ' . $onlineCap
                    . ' (user=' . $userid . ' plan=' . $plan . ' units=' . $soldUnits . ')');

                // Full Payment is the one plan where the member picks today's
                // figure, so it can simply be lowered. The fixed-initial plans
                // cannot reach here, and registration certainly cannot.
                $capMsg = 'Online payments are limited to ' . $this->_inr($onlineCap)
                        . ' per transaction by our payment gateway.';
                $capMsg .= ($plan === 'full')
                    ? ' Please pay ' . $this->_inr($onlineCap) . ' or less now and clear the balance in a further payment, or use Bank Transfer to pay the whole amount in one go.'
                    : ' Please use Bank Transfer for this amount.';

                return $this->response->setJSON([
                    'success'            => false,
                    'result'             => 'amount_over_cap',
                    'message'            => $capMsg,
                    'max_online_amount'  => $onlineCap,
                    'requested_amount'   => $amount,
                    'csrf'               => $this->_pgCsrfData($security),
                ]);
            }

            $ch = curl_init($apiBase . '/orders');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $orderPayload,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_CONNECTTIMEOUT => 10,
                CURLOPT_SSL_VERIFYPEER => true,    // production: keep true with proper CA
            ]);
            \App\Services\GatewayTls::configure($ch);
            $raw      = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $curlErr  = curl_error($ch);
            $errno    = curl_errno($ch);
            curl_close($ch);

            // Always log the full context so failures are debuggable from logs alone
            $this->_rzpLog('Step 7: /orders POST — http=' . $httpCode
                . ' errno=' . $errno
                . ' curlErr=' . $curlErr
                . ' body=' . substr((string)$raw, 0, 1000)
                . ' payload=' . substr($orderPayload, 0, 500));

            // ── Network / TLS / DNS failures (cURL never got an HTTP response) ────
            if ($curlErr || $httpCode === 0 || $raw === false) {
                $userMsg = 'Could not reach payment gateway. Please try again.';
                if (stripos($curlErr, 'Could not resolve host') !== false) {
                    $userMsg = 'Payment gateway is unreachable from the server (DNS issue). Please contact support.';
                } elseif (stripos($curlErr, 'SSL') !== false || stripos($curlErr, 'certificate') !== false) {
                    $userMsg = 'Secure connection to payment gateway failed (SSL/TLS issue). Please contact support.';
                } elseif (stripos($curlErr, 'Connection timed out') !== false || stripos($curlErr, 'Operation timed out') !== false) {
                    $userMsg = 'Payment gateway took too long to respond. Please try again in a moment.';
                }
                return $this->response->setJSON([
                    'success' => false,
                    'message' => $userMsg,
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // ── HTTP-level failure (Razorpay responded with an error) ─────────────
            if ($httpCode !== 200) {
                $rzpErr      = json_decode($raw, true);
                $rzpErrDesc  = $rzpErr['error']['description'] ?? '';
                $rzpErrCode  = $rzpErr['error']['code']        ?? '';
                $rzpErrField = $rzpErr['error']['field']       ?? '';

                // The buyer gets one plain sentence. The http code, Razorpay's
                // error code/field/description and the raw body are already in
                // razorpay-debug.log from the Step 7 line above, which is where
                // they belong — putting them on screen told the member nothing
                // and looked like the site had broken.
                $this->_rzpLog('Step 7b: /orders rejected — code=' . $rzpErrCode
                    . ' field=' . $rzpErrField . ' desc=' . $rzpErrDesc);

                return $this->response->setJSON([
                    'success' => false,
                    'message' => $this->_rzpFriendlyError($httpCode, (string) $rzpErrCode, (string) $rzpErrDesc),
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $rzpOrder = json_decode($raw, true);

            if (!$rzpOrder || empty($rzpOrder['id'])) {
                $this->_rzpLog('Step 8: order response decode FAILED. raw=' . substr((string)$raw, 0, 300));
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Payment gateway returned an unexpected response. Please try again.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $razorpayOrderId = $rzpOrder['id'];
            $this->_rzpLog('Step 8: order created OK — ' . $razorpayOrderId);

            // ── Create a PENDING payment record so we can reconcile on callback ───
            $nextSaleId = $this->_nextSaleId();
            $this->_rzpLog('Step 9: nextSaleId=' . $nextSaleId);

            // ── PLOT-3: claim the chosen plot for this sale (plot projects) ──
            $plotIdIn = (int) ($post['plot_id'] ?? 0);
            if ($plotIdIn > 0) {
                $hold = (new \App\Models\ProjectPlotModel())
                    ->holdForSale($projectId, $plotIdIn, (string) $nextSaleId, (int) $userid, $soldUnits, (int) ($post['house_type_id'] ?? 0));
                if (!$hold['ok']) {
                    $this->_rzpLog('Rejected: plot hold failed — ' . $hold['error']);
                    return $this->response->setJSON([
                        'success' => false,
                        'message' => $hold['error'],
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }
                $this->_rzpLog('Plot held: plot_id=' . $plotIdIn . ' sale=' . $nextSaleId);
            }

            $pendingData = [
                'sale_id'               => $nextSaleId,
                'id_user'               => $userid,
                'project_id'            => $projectId,
                'transaction_id'        => $razorpayOrderId,
                'amount_billed'         => $netBilled,             // Net Investment = Gross − ROI − Coupon
                'tds_percentage'        => $tds_percentage,
                'tds_amount'            => $tds_amount,             // 1% × Net Investment (informational only)
                'amount_paid'           => $amount,                 // What was charged via Razorpay (the plan's initial)
                'sold_units'            => $soldUnits,
                'balance'               => $calculated_balance,
                'payment_method'        => 'Payment Gateway',
                'plan'                  => $plan,                   // 'part' | '90day' | 'emi'
                'plan_id'               => $planRow ? (int) $planRow['id'] : null,   // the exact plan (and set) priced here; its terms are frozen on the sale
                'house_config'          => $houseQuote ? json_encode($houseQuote, JSON_UNESCAPED_UNICODE) : null,
                'broker_investor'       => $boi,
                'sponsor_id'            => session()->get('sponsor'),
                'payment_date'          => date('Y-m-d H:i:s'),
                'notes'                 => 'RZP_PENDING|orderId=' . $razorpayOrderId
                                            . '|receipt=' . $receipt
                                            . '|plan=' . $plan,
                'is_coupon'             => $coupon_amount > 0 ? '1' : '0',
                'coupon_applied_amount' => $coupon_amount,
                'roi_code'              => $roi_code,
                'roi_percent'           => $roi_percent,
                'roi_discount_amount'   => $roi_discount_amount,
                'status'                => 'Pending',
                'payment_pic'           => 'uploads/pg_pending.png',
                // Consumes the one-time token checked at the top of this method.
                // NULL (not '') when absent, so the UNIQUE index ignores it.
                'request_token'         => $requestToken !== '' ? $requestToken : null,
            ];

            // ── Dedup: clean up any STALE pending rows for this user+project ──────
            // If the user clicked Pay, abandoned the modal (or the QR view
            // re-initialised the flow), a previous call to this method may
            // have left an orphaned 'Pending' row with a DIFFERENT order_id
            // that will never be reconciled (its Razorpay order was never
            // paid). Those orphans are what produced the "two records, one
            // with balance 0" symptom.
            //
            // Strategy: before inserting the new pending row, mark any
            // existing un-paid Pending gateway rows for this user+project as
            // 'Abandoned' so only ONE live pending row exists at a time. We
            // do NOT delete (keep an audit trail) — just flip status so they
            // drop out of all balance/feed queries.
            //
            // We only touch rows that are still 'Pending' AND were created
            // via the gateway (payment_method = 'Payment Gateway') AND have
            // no real razorpay payment id yet (transaction_id still starts
            // with 'order_'). This guarantees we never disturb a genuinely
            // paid or partially-paid record.
            $staleRows = $this->paymentModel
                ->where('id_user', $userid)
                ->where('project_id', $projectId)
                ->where('status', 'Pending')
                ->where('payment_method', 'Payment Gateway')
                ->like('transaction_id', 'order_', 'after')
                ->findAll();
            foreach ($staleRows as $stale) {
                $this->paymentModel->update($stale['id'], [
                    'status' => 'Abandoned',
                    'notes'  => 'RZP_ABANDONED|superseded_by_order=' . $razorpayOrderId
                                . '|original=' . ($stale['notes'] ?? ''),
                ]);
                $this->_rzpLog('Step 9b: marked stale pending row ' . $stale['id']
                    . ' (order=' . $stale['transaction_id'] . ') as Abandoned');
            }

            // ── Insert the pending row ─────────────────────────────────────────────
            // NOTE: payments.status enum must include 'Pending' (run the migration
            // in migration_add_pending_status.sql). If the migration hasn't been
            // run, MySQL silently coerces 'Pending' to '' — the row still gets
            // inserted, and gatewayCallback() finds it by transaction_id alone.
            // Wrapped for the UNIQUE request_token violation: a concurrent second
            // click gets 1062 here rather than a second Pending row. The user is
            // told to check history rather than shown a failure, because the
            // first request is at that moment opening a live Razorpay modal.
            try {
                $insertOk = $this->paymentModel->insert($pendingData);
            } catch (\Throwable $e) {
                if (\App\Models\PaymentModel::isDuplicateKeyError($e)) {
                    $this->_rzpLog('Step 10: concurrent duplicate rejected by unique index. token='
                        . $requestToken . ' order=' . $razorpayOrderId);
                    if ($plotIdIn > 0) {
                        (new \App\Models\ProjectPlotModel())->releaseForSale((string) $nextSaleId);
                    }
                    return $this->response->setJSON([
                        'success' => false,
                        'result'  => 'duplicate',
                        'message' => 'This purchase is already being processed. Please complete the open payment window, or check your payment history before retrying.',
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }
                throw $e;
            }

            if ($insertOk === false) {
                // With DBDebug off, CI4 returns false instead of throwing, so the
                // catch above never fires. If the token is now present, the row
                // that beat us wrote it — same duplicate case, same answer.
                if ($requestToken !== '' && $this->paymentModel->findByRequestToken($requestToken)) {
                    $this->_rzpLog('Step 10: duplicate detected via insert=false. token=' . $requestToken);
                    if ($plotIdIn > 0) {
                        (new \App\Models\ProjectPlotModel())->releaseForSale((string) $nextSaleId);
                    }
                    return $this->response->setJSON([
                        'success' => false,
                        'result'  => 'duplicate',
                        'message' => 'This purchase is already being processed. Please complete the open payment window, or check your payment history before retrying.',
                        'csrf'    => $this->_pgCsrfData($security),
                    ]);
                }

                $errors = $this->paymentModel->errors();
                $this->_rzpLog('Step 10 FAIL: pending insert. order=' . $razorpayOrderId
                    . ' errors=' . json_encode($errors));
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Could not record the pending payment. Please contact support.',
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }
            $this->_rzpLog('Step 10: pending row created OK. sale_id=' . $nextSaleId . ' user=' . $userid);

            // ── Build the prefill data the modal will use ─────────────────────────
            $customerName  = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'Customer';
            $customerEmail = $user['email']  ?? '';
            $customerPhone = $user['mobile'] ?? '';

            $this->_rzpLog('Step 11: returning success response to JS');

            return $this->response->setJSON([
                'success'        => true,
                'key_id'         => $keyId,                  // public — safe to ship
                'order_id'       => $razorpayOrderId,
                'amount'         => $amount * 100,           // paise
                'currency'       => 'INR',
                'receipt'        => $receipt,
                'sale_id'        => $nextSaleId,
                'name'           => 'Nivara Grand',
                'description'    => $isRegistration
                                        ? 'Broker Registration'
                                        : 'Plot booking at Nivara Grand (' . $soldUnits . ' unit'
                                           . ($soldUnits === 1 ? '' : 's') . ')',
                'prefill_name'   => $customerName,
                'prefill_email'  => $customerEmail,
                'prefill_contact'=> $customerPhone,
                'callback_url'   => site_url('payments/gateway-callback'),
                'csrf'           => $this->_pgCsrfData($security),
            ]);

        } catch (\Throwable $e) {
            // Top-level catch — anything unexpected lands here so it never
            // disappears as a silent 500.
            $this->_rzpLog('!!! UNCAUGHT EXCEPTION in initiateGatewayPayment: '
                . get_class($e) . ': ' . $e->getMessage()
                . ' | file=' . $e->getFile() . ':' . $e->getLine()
                . ' | trace=' . substr($e->getTraceAsString(), 0, 1500));

            return $this->response->setJSON([
                'success' => false,
                'message' => 'Server error during payment initiation. Please try again or contact support.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }
    }

    /**
     * Mark a gateway-redeemed coupon as used + stamp the redeemer, exactly once.
     *
     * Called from BOTH success handlers (gatewayCallback / gatewayWebhook). The
     * callers gate on the Pending→New transition so normally only the first one
     * runs this; incrementUsage() additionally no-ops once the usage limit is
     * reached, so a racing second call can never double-count.
     */
    /**
     * Mark an RoI code as used, exactly once, and log who used it.
     *
     * RoiCodeModel::incrementUsage() existed but was never called from anywhere,
     * so `roi_codes.times_used` never moved off 0 and every `usage_limit` check
     * in applyRoi()/roiValidate() was unreachable — a limit could be configured
     * but never enforced. This is the missing call, placed to mirror the coupon
     * finaliser: on the transition that makes the sale real, not at preview
     * time, so an abandoned checkout does not consume the code.
     *
     * Safe to call twice — incrementUsage() no-ops once the limit is reached,
     * which matters because gatewayCallback and gatewayWebhook can both fire.
     */
    private function _finalizeRoiUsage(?string $roiCode, int $userId, int $paymentId = 0): void
    {
        $roiCode = strtoupper(trim((string) $roiCode));
        if ($roiCode === '') {
            return;
        }

        try {
            $this->roiCodeModel->incrementUsage($roiCode);
            $this->_logRoiApplied($roiCode, $userId, $paymentId, 'redeemed');
        } catch (\Throwable $e) {
            log_message('error', 'RoI usage finalize failed for ' . $roiCode . ': ' . $e->getMessage());
        }
    }

    /**
     * Audit trail for RoI codes.
     *
     * An RoI code is applied by a company broker on the buyer's behalf, so the
     * discount is granted by one person and received by another. Without a trail
     * there is no way to attribute a discount to whoever authorised it — the
     * same accountability the bulk credit notes get from assigned_broker_id.
     *
     * `$stage` is 'applied' (checkout preview) or 'redeemed' (sale confirmed);
     * both are recorded, so a code tried repeatedly and never completed is still
     * visible.
     */
    private function _logRoiApplied(string $roiCode, int $buyerId, int $paymentId, string $stage): void
    {
        try {
            $actorId = (int) (session()->get('user_id') ?? 0);
            $detail  = 'RoI code "' . $roiCode . '" ' . $stage
                     . ' | buyer user_id=' . $buyerId
                     . ($paymentId > 0 ? ' | payment_id=' . $paymentId : '')
                     . ($actorId > 0 && $actorId !== $buyerId ? ' | applied_by user_id=' . $actorId : '');

            (new \App\Models\ActivityLogModel())->logActivity($detail, 'payment', $buyerId);
        } catch (\Throwable $e) {
            // Never fail a payment because the audit write failed.
            log_message('error', 'RoI activity log failed for ' . $roiCode . ': ' . $e->getMessage());
        }
    }

    private function _finalizeGatewayCoupon(?string $couponCode, int $userId): void
    {
        $couponCode = strtoupper(trim((string) $couponCode));
        if ($couponCode === '' || $userId <= 0) {
            return;
        }
        $user = $this->userModel->find($userId);
        if (!$user) {
            return;
        }
        $redeemer = [
            'user_id'  => $userId,
            'ref_code' => $user['ref_code'] ?? '',
            'name'     => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
        ];
        try {
            $this->couponModel->incrementUsage($couponCode, $redeemer);
            $this->_rzpLog('Coupon "' . $couponCode . '" marked used by user=' . $userId);
        } catch (\Throwable $e) {
            log_message('error', 'Gateway coupon finalize failed for ' . $couponCode . ': ' . $e->getMessage());
        }
    }

    /**
     * Razorpay Callback (signature verification + record update).
     *
     * Called via SAME-SITE AJAX from the Razorpay handler in purchase.php JS,
     * NOT directly by Razorpay. This keeps the request same-site so the
     * session cookie is sent with the request and the user stays logged in.
     *
     * Receives `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`.
     * Verifies the HMAC SHA256 signature with key_secret, updates the payment
     * row, and returns JSON so the JS can redirect to the appropriate page.
     *
     * Route (POST):  payments/gateway-callback
     */
    public function gatewayCallback()
    {
        $security  = \Config\Services::security();
        $keySecret = rzp_conf()['key_secret'];

        // Accept both form-encoded and JSON bodies
        $rawBody = $this->request->getBody();
        $params  = $this->request->getPost() ?: [];
        if (empty($params) && !empty($rawBody)) {
            $decoded = json_decode($rawBody, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $params = $decoded;
            } else {
                parse_str($rawBody, $params);
            }
        }

        log_message('info', '[Razorpay Callback] ' . json_encode(array_keys($params)));

        $razorpayOrderId   = $params['razorpay_order_id']   ?? '';
        $razorpayPaymentId = $params['razorpay_payment_id'] ?? '';
        $razorpaySignature = $params['razorpay_signature']  ?? '';
        $errorCode         = $params['error_code']          ?? '';
        $errorDescription  = $params['error_description']   ?? 'Payment was not completed.';

        // ── Find the payment record by order_id (regardless of status) ─────────
        // We don't restrict to Pending here — if a webhook or earlier callback
        // retry already finalized the row, we should still acknowledge success
        // (and not report "not found" to the user).
        $payment = $this->paymentModel
            ->where('transaction_id', $razorpayOrderId)
            ->orderBy('id', 'DESC')
            ->first();

        if (!$payment) {
            // Nothing matches the order_id at all. Log everything we can so
            // the issue is debuggable, and surface a clear message.
            log_message('error', '[Razorpay Callback] No record at all for order: ' . $razorpayOrderId
                . ' | payment_id=' . $razorpayPaymentId
                . ' | session_user_id=' . session()->get('user_id'));

            return $this->response->setJSON([
                'success' => false,
                'result'  => 'notfound',
                'message' => 'Payment reference not found. If money was deducted, please contact support with your order ID: ' . $razorpayOrderId,
                'redirect'=> site_url('payments/acknowledge'),
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // If the row is already finalized (e.g. webhook beat us to it),
        // treat the verify call as success and just navigate the user forward.
        // 'AVerified' = already advanced past 'New' into Stage B — also "done"
        // from the gateway's perspective.
        if (in_array($payment['status'], ['New', 'AVerified', 'Approved'], true)) {
            session()->set('verified', '11');
            session()->setFlashdata('success',
                'Your online payment was successful! '
                . 'Payment ID: <strong>' . esc($razorpayPaymentId ?: $payment['transaction_id']) . '</strong>. '
                . 'Your payment is now under verification by our accounts team.'
            );
            return $this->response->setJSON([
                'success'    => true,
                'result'     => 'already_processed',
                'payment_id' => $razorpayPaymentId ?: $payment['transaction_id'],
                'redirect'   => site_url('payments/acknowledge'),
                'csrf'       => $this->_pgCsrfData($security),
            ]);
        }

        // If it was already rejected, don't flip it back to success.
        if ($payment['status'] === 'Rejected') {
            return $this->response->setJSON([
                'success' => false,
                'result'  => 'already_rejected',
                'message' => 'This payment was previously marked as failed. If you believe this is an error, please contact support with payment ID ' . $razorpayPaymentId,
                'redirect'=> site_url('payments/acknowledge'),
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        $paymentDbId = $payment['id'];
        $userId      = $payment['id_user'];

        // ── Failure scenario ───────────────────────────────────────────────────
        if (!empty($errorCode) || empty($razorpayPaymentId) || empty($razorpaySignature)) {
            $reason = $errorDescription ?: 'Payment was not completed.';
            $this->paymentModel->update($paymentDbId, [
                'notes'  => 'RZP_FAILED|code=' . $errorCode . '|reason=' . $reason,
                'status' => 'Rejected',
            ]);
            return $this->response->setJSON([
                'success' => false,
                'result'  => 'failed',
                'message' => 'Payment was not completed. ' . ($reason ? 'Reason: ' . $reason : ''),
                'redirect'=> site_url('properties/purchase'),
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // ── Verify the signature: HMAC_SHA256(order_id|payment_id, key_secret)
        $expected = hash_hmac(
            'sha256',
            $razorpayOrderId . '|' . $razorpayPaymentId,
            $keySecret
        );

        if (!hash_equals($expected, $razorpaySignature)) {
            log_message('error', '[Razorpay Callback] Signature mismatch for order: ' . $razorpayOrderId);
            $this->paymentModel->update($paymentDbId, [
                'notes'  => 'RZP_FAILED|reason=signature_mismatch',
                'status' => 'Rejected',
            ]);
            return $this->response->setJSON([
                'success' => false,
                'result'  => 'signature_mismatch',
                'message' => 'Payment verification failed (signature mismatch). If money was deducted, please contact support with your payment ID: ' . $razorpayPaymentId,
                'redirect'=> site_url('payments/acknowledge'),
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // ── SERVER-SIDE PAYMENT-STATUS VERIFICATION ──────────────────────────────
        // A valid signature proves the (order_id, payment_id) pair came from
        // Razorpay — but on its own it does NOT prove money actually moved.
        // To be certain, we fetch the payment object from Razorpay's API and
        // confirm its status is 'captured' or 'authorized'. If the payment
        // isn't actually captured (e.g. the checkout was abandoned at the QR
        // screen, or this is an unconfirmed test attempt), we DO NOT mark the
        // record paid. This prevents the "success without scanning the QR"
        // class of bug from ever flipping a record to paid.
        //
        // _rzpFetchPayment returns null on any API/network error. We treat
        // null conservatively: do NOT confirm; tell the user we couldn't
        // verify and to retry / contact support. Better a false-negative the
        // user can retry than a false-positive crediting an unpaid order.
        $rzpPayment = $this->_rzpFetchPayment($razorpayPaymentId);
        $rzpStatus  = is_array($rzpPayment) ? ($rzpPayment['status'] ?? '') : '';

        if (!in_array($rzpStatus, ['captured', 'authorized'], true)) {
            log_message('error', '[Razorpay Callback] Payment not captured. order=' . $razorpayOrderId
                . ' payment=' . $razorpayPaymentId . ' status=' . ($rzpStatus ?: 'unknown'));
            // Leave the row Pending (not Rejected) — a captured webhook may
            // still arrive moments later and reconcile it legitimately.
            return $this->response->setJSON([
                'success' => false,
                'result'  => 'not_captured',
                'message' => 'We could not confirm your payment as completed'
                             . ($rzpStatus ? ' (status: ' . esc($rzpStatus) . ')' : '')
                             . '. If money was deducted it will be auto-reconciled shortly, '
                             . 'or contact support with payment ID: ' . esc($razorpayPaymentId) . '.',
                'redirect'=> site_url('payments/acknowledge'),
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // ── SUCCESS ────────────────────────────────────────────────────────────
        $rzpOrder = $this->_rzpFetchOrder($razorpayOrderId);

        // Read the existing payment row so we can preserve plan-specific
        // human-readable notes (e.g. broker registration with discount).
        // The pre-payment row was inserted with notes = "RZP_PENDING|...";
        // for broker registration we want the user-facing summary to read
        // "Broker Registration with Applied discount of Rs. X" instead.
        $existingRow = $this->paymentModel->find($paymentDbId);
        $existingPlan = strtolower((string)($existingRow['plan'] ?? ''));
        if ($existingPlan === 'broker') {
            // Pull the human-readable note from the Razorpay order notes
            // (we stash it there when creating the order — see notesForRzpOrder).
            $brokerNote = (string)($rzpOrder['notes']['humanNotes'] ?? 'Broker Registration');
            $finalNotes = $brokerNote . ' | RZP=' . $razorpayPaymentId;
        } else {
            $finalNotes = 'RZP_SUCCESS|orderId=' . $razorpayOrderId
                        . '|paymentId=' . $razorpayPaymentId
                        . '|signature=' . $razorpaySignature;
        }

        // CRITICAL: do NOT touch 'balance' here. The pending row created in
        // initiateGatewayPayment() already carries the correct balance
        // (Net Investment − initial paid). For a 90-day plan the user pays
        // ₹91,000 initial against e.g. ₹803,000 billed, leaving a balance of
        // ₹712,000 that must be preserved for the remaining instalments.
        //
        // The previous code hardcoded 'balance' => 0 here, which wiped out
        // the remaining balance for every plan whose initial payment didn't
        // cover the full bill (90-day, EMI, part-pay). A full one-shot
        // payment already stored balance 0 in the pending row, so leaving
        // it untouched is correct in every case.
        // Was this row still Pending? Only the FIRST finalizer (this callback or
        // the webhook) should mark the coupon used, so we gate on the transition.
        $wasPending = strtolower((string) ($existingRow['status'] ?? '')) === 'pending';

        $this->paymentModel->update($paymentDbId, [
            'transaction_id' => $razorpayPaymentId,
            'notes'          => $finalNotes,
            'payment_method' => 'Payment Gateway',
            'status'         => 'New',
            'payment_pic'    => 'uploads/pg_auto_confirmed.png',
            // balance intentionally NOT updated — see comment above.
        ]);

        // Real-time: staff queue + member receipt. Keyed by payment id, so the
        // webhook and the reconciliation cron landing on the same row cannot
        // repeat it.
        (new \App\Services\PaymentNotifier())->submitted(
            $existingRow + ['id' => (int) $paymentDbId, 'payment_method' => 'Payment Gateway']
        );

        // Finalize coupon usage on the Pending→New transition: mark the note
        // used and stamp the redeemer, so single-use bulk notes can't be
        // reused and the broker dashboard shows them redeemed. incrementUsage()
        // is idempotent at the usage limit, so a racing webhook is harmless.
        if ($wasPending && (int) ($existingRow['is_coupon'] ?? 0) === 1) {
            $this->_finalizeGatewayCoupon($rzpOrder['notes']['coupon_code'] ?? '', (int) $userId);
        }

        // Same for the RoI code, read off the payment row (which stores it).
        if ($wasPending && !empty($existingRow['roi_code'])) {
            $this->_finalizeRoiUsage((string) $existingRow['roi_code'], (int) $userId, (int) ($existingRow['id'] ?? 0));
        }

        // Update user verified status — same-site request, so session is intact.
        // resolveVerifiedAfterPayment() keeps an already-verified (3) user at 3
        // (e.g. a broker's 2nd payment = unit purchase), and only moves a
        // pre-payment user (0/1/2) to 11 on their genuine first payment.
        $verifiedVal = $this->resolveVerifiedAfterPayment((int)$userId);
        $udata = ['verified' => $verifiedVal];
        $this->userModel->update($userId, $udata);

        // Sync the live session
        session()->set('verified', $verifiedVal);

        // Send ack email (best effort — never fail the response on email error)
        $user = $this->userModel->find($userId);
        if ($user) {
            try {
                $emailService = new \App\Services\EmailService();
                $emailService->sendPaymentAckEmail(
                    $user['email'],
                    $razorpayPaymentId,
                    $payment['amount_billed'],
                    $payment['amount_paid'],
                    'Payment Gateway (Razorpay)',
                    trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))
                );
            } catch (\Exception $e) {
                log_message('error', '[Razorpay Callback] Email failed: ' . $e->getMessage());
            }
        }

        // Set flash so the destination page shows the success banner
        session()->setFlashdata('success',
            'Your online payment was successful! '
            . 'Payment ID: <strong>' . esc($razorpayPaymentId) . '</strong>. '
            . 'Your payment is now under verification by our accounts team.'
        );

        return $this->response->setJSON([
            'success'    => true,
            'result'     => 'success',
            'payment_id' => $razorpayPaymentId,
            'redirect'   => site_url('payments/acknowledge'),
            'csrf'       => $this->_pgCsrfData($security),
        ]);
    }


    /**
     * Mark a gateway-pending payment as Abandoned.
     * Route (POST AJAX): payments/gateway-abandon
     *
     * Called from the Razorpay modal's `ondismiss` handler when the user
     * closes the checkout WITHOUT paying. Only flips rows that are still
     * 'Pending' AND belong to the current session user AND whose
     * transaction_id matches the dismissed order — so it can never abandon
     * a paid, partially-paid, or someone else's record.
     *
     * Idempotent + safe: if the row was already finalized (e.g. the
     * payment.captured webhook beat the dismiss event), this is a no-op.
     */
    public function gatewayAbandon()
    {
        $security = \Config\Services::security();

        $userId = (int) session()->get('user_id');
        if (!$userId) {
            return $this->response->setStatusCode(401)->setJSON([
                'success' => false,
                'message' => 'Not authenticated.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // Accept order_id (preferred) or sale_id as the locator.
        $orderId = trim((string) $this->request->getPost('order_id'));
        $saleId  = trim((string) $this->request->getPost('sale_id'));

        if ($orderId === '' && $saleId === '') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Missing order reference.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // Locate the row. Must be: this user's, still Pending, gateway method.
        $q = $this->paymentModel
            ->where('id_user', $userId)
            ->where('status', 'Pending')
            ->where('payment_method', 'Payment Gateway');
        if ($orderId !== '') {
            $q->where('transaction_id', $orderId);
        } else {
            $q->where('sale_id', $saleId);
        }
        $row = $q->orderBy('id', 'DESC')->first();

        if (!$row) {
            // Nothing to abandon — either already finalized or never existed.
            // Return success:true so the frontend doesn't show a scary error;
            // an abandoned-but-already-gone row is a benign race.
            return $this->response->setJSON([
                'success' => true,
                'result'  => 'noop',
                'message' => 'No pending payment to abandon.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        $this->paymentModel->update($row['id'], [
            'status' => 'Abandoned',
            'notes'  => 'RZP_ABANDONED|reason=user_dismissed_modal|original=' . ($row['notes'] ?? ''),
        ]);

        log_message('info', '[Razorpay Abandon] row=' . $row['id']
            . ' order=' . ($orderId ?: '—') . ' sale=' . ($row['sale_id'] ?? '—') . ' user=' . $userId);

        return $this->response->setJSON([
            'success' => true,
            'result'  => 'abandoned',
            'csrf'    => $this->_pgCsrfData($security),
        ]);
    }


    /**
     * Sweep stale gateway-pending rows → Abandoned.
     * Route (GET, token-auth): cron/payments/abandonStale?token=XXX
    /**
     * Sweep stale gateway-pending rows, with Razorpay reconciliation.
     * Route (GET, token-auth): cron/payments/abandonStale?token=XXX
     *
     * Catches the "user just closed the tab / lost connection" case that
     * the modal's ondismiss handler can't (no JS event fires). Any row
     * still 'Pending' via 'Payment Gateway' older than STALE_MINUTES is
     * checked against Razorpay, and routed to the correct final status:
     *
     *   Razorpay says captured/authorized → 'New'        (reconciled — admin verifies)
     *   Razorpay says failed              → 'Rejected'   (accurate failure)
     *   Razorpay says nothing (no attempt)→ 'Abandoned'  (genuine walk-away)
     *   Razorpay API unreachable          → 'Pending'    (skipped, retried next run)
     *
     * The reconciliation step is the safety net for callback-failure bugs
     * (CSRF mismatches, network drops, browser closes between Razorpay's
     * success modal and our callback POST). Without it, a captured payment
     * whose callback never reached our server would be marked Abandoned
     * 30 minutes later — losing the link to real money the user paid.
     *
     * Schedule (Hostinger cron, every 15 min is plenty):
     *   curl -s "https://.../cron/payments/abandonStale?token=YOUR_TOKEN"
     */
    public function cronAbandonStale()
    {
        $supplied = (string) $this->request->getGet('token');
        $expected = env('PAYMENT_CRON_TOKEN', env('NOTIFICATION_CRON_TOKEN', ''));

        if ($expected === '' || $supplied === '' || !hash_equals($expected, $supplied)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false,
                'message' => 'Forbidden.',
            ]);
        }

        // Rows pending longer than this are candidates for sweeping. Whether
        // they end up Abandoned, Rejected, or revived to New depends on what
        // Razorpay says about each order — checked below.
        $staleMinutes = (int) env('PAYMENT_PENDING_STALE_MINUTES', 30);
        $cutoff = date('Y-m-d H:i:s', strtotime('-' . $staleMinutes . ' minutes'));

        $staleRows = $this->paymentModel
            ->where('status', 'Pending')
            ->where('payment_method', 'Payment Gateway')
            ->where('payment_date <', $cutoff)
            ->findAll();

        // Counters for the summary response. 'skipped' = Razorpay API was
        // unreachable for that order; we leave the row Pending and try again
        // next cron run. Better to retry than to risk marking a paid row
        // Abandoned just because Razorpay was momentarily down.
        $stats = [
            'reconciled' => 0,   // Razorpay says captured/authorized → flipped to New
            'rejected'   => 0,   // Razorpay says failed              → flipped to Rejected
            'abandoned'  => 0,   // Razorpay says nothing happened    → flipped to Abandoned
            'skipped'    => 0,   // Razorpay unreachable              → left as Pending
        ];

        foreach ($staleRows as $row) {
            $orderId = (string) ($row['transaction_id'] ?? '');

            // Belt: must look like a Razorpay order id. Skip anything that
            // doesn't (defensive — every legitimate pending row from our
            // own initiateGatewayPayment/topupInitiate path stores an
            // order_ id, but data drift / manual edits could leave junk).
            if (strpos($orderId, 'order_') !== 0) {
                $this->paymentModel->update($row['id'], [
                    'status' => 'Abandoned',
                    'notes'  => 'RZP_ABANDONED|reason=stale_sweep_no_order_id|age_cutoff=' . $cutoff
                                . '|original=' . ($row['notes'] ?? ''),
                ]);
                $stats['abandoned']++;
                continue;
            }

            // Ask Razorpay what actually happened on this order.
            $payments = $this->_rzpFetchOrderPayments($orderId);

            if ($payments === null) {
                // API/network failure → don't make any irreversible decision.
                // Row stays Pending; next cron run will retry. The age_cutoff
                // window only widens with time, so eventually Razorpay will
                // be reachable and we'll resolve it correctly.
                $this->_rzpLog('cronAbandonStale: Razorpay API unreachable for ' . $orderId
                    . ' — leaving row ' . $row['id'] . ' as Pending for retry');
                $stats['skipped']++;
                continue;
            }

            // Walk the payment attempts on this order. Razorpay returns them
            // newest-first; pick the first 'captured'/'authorized' one if any.
            $captured = null;
            $latestFailed = null;
            foreach ($payments as $p) {
                $status = $p['status'] ?? '';
                if (in_array($status, ['captured', 'authorized'], true)) {
                    $captured = $p;
                    break;
                }
                if ($status === 'failed' && $latestFailed === null) {
                    $latestFailed = $p;
                }
            }

            if ($captured) {
                // Money WAS taken — the callback must have failed for some
                // reason (CSRF, network, browser closed). Reconcile to 'New'
                // so admin can verify it. Mirrors what topupCallback() would
                // have done on success.
                $this->paymentModel->update($row['id'], [
                    'transaction_id' => $captured['id'],
                    'status'         => 'New',
                    'payment_pic'    => 'uploads/pg_auto_confirmed.png',
                    'notes'          => 'RZP_RECONCILED|reason=cron_revival_captured'
                                        . '|orderId=' . $orderId
                                        . '|paymentId=' . $captured['id']
                                        . '|original=' . ($row['notes'] ?? ''),
                ]);
                // Verified status — preserve 3 for already-verified users,
                // bump pre-payment users (0/1/2) to 11.
                // Real-time — revived by cron, so nobody has been told yet.
                (new \App\Services\PaymentNotifier())->submitted($row + ['payment_method' => 'Payment Gateway']);
                $this->userModel->update($row['id_user'], [
                    'verified' => $this->resolveVerifiedAfterPayment((int)$row['id_user'])
                ]);
                $this->_rzpLog('cronAbandonStale: REVIVED row ' . $row['id']
                    . ' order=' . $orderId . ' payment=' . $captured['id']);
                $stats['reconciled']++;
                continue;
            }

            if ($latestFailed) {
                // Razorpay confirms the payment attempt failed → Rejected is
                // the accurate status (not Abandoned). The user did try.
                $this->paymentModel->update($row['id'], [
                    'transaction_id'   => $latestFailed['id'] ?? $orderId,
                    'status'           => 'Rejected',
                    'rejection_reason' => 'Razorpay payment failed: '
                                          . ($latestFailed['error_description'] ?? 'unknown'),
                    'notes'            => 'RZP_FAILED|reason=cron_detected_failure'
                                          . '|orderId=' . $orderId
                                          . '|paymentId=' . ($latestFailed['id'] ?? '—')
                                          . '|error_code=' . ($latestFailed['error_code'] ?? '—')
                                          . '|original=' . ($row['notes'] ?? ''),
                ]);
                $this->_rzpLog('cronAbandonStale: REJECTED row ' . $row['id']
                    . ' order=' . $orderId . ' (gateway reported failure)');
                $stats['rejected']++;
                continue;
            }

            // No captured, no failed payment on this order → user really
            // did just walk away. Mark Abandoned (the original behaviour).
            $this->paymentModel->update($row['id'], [
                'status' => 'Abandoned',
                'notes'  => 'RZP_ABANDONED|reason=stale_sweep|age_cutoff=' . $cutoff
                            . '|order_had_' . count($payments) . '_attempts'
                            . '|original=' . ($row['notes'] ?? ''),
            ]);
            $stats['abandoned']++;
        }

        $total = array_sum($stats);
        log_message('info', '[Payment Abandon Sweep] checked ' . $total . ' stale rows'
            . ' — reconciled=' . $stats['reconciled']
            . ' rejected='    . $stats['rejected']
            . ' abandoned='   . $stats['abandoned']
            . ' skipped='     . $stats['skipped']
            . ' (cutoff '     . $cutoff . ')');

        return $this->response->setJSON([
            'success'       => true,
            'stale_minutes' => $staleMinutes,
            'cutoff'        => $cutoff,
            'checked'       => $total,
            'reconciled'    => $stats['reconciled'],
            'rejected'      => $stats['rejected'],
            'abandoned'     => $stats['abandoned'],
            'skipped'       => $stats['skipped'],
        ]);
    }


    // =========================================================================
    // Top-Up Payment Flow
    // -------------------------------------------------------------------------
    // When a user has a pending purchase (balance > 0) they reach this flow
    // from the dashboard "Pay Now" widget. Top-up payments create a NEW row
    // in `payments` sharing the same `sale_id` as the original purchase.
    // The new row's balance = previous balance − amount paid; the latest row
    // is what drives the dashboard widget.
    //
    // Plan-aware amount rules:
    //   - Part Pay : any amount between ₹100 and balance (user-chosen)
    //   - 90-Day   : balance / remaining-instalments (fixed, no override)
    //   - EMI      : balance / remaining-instalments (fixed, no override)
    // =========================================================================

    /**
     * Resolves WHO a sale_id is actually being paid for.
     *
     * The "Pay Now" flow (page render, Razorpay top-up initiation, and the
     * manual Bank Transfer/UPI top-up) is reached both by the buyer's own
     * dashboard link AND by staff opening "Open Pay Now for this sale" from
     * the admin Upcoming Payments queue. In the second case the session user
     * is the STAFF member, not the buyer — every one of these lookups used to
     * search for the sale under the session user's own id, find nothing (the
     * sale belongs to the member), and fail with a generic "could not find an
     * open payment" / bounce to /dashboard, even though the sale is real and
     * open. Resolve the sale's actual owner from the sale itself; staff roles
     * (already gated onto this whole route group by
     * permission:payment-manage:view) may act on any member's sale this way,
     * everyone else only their own.
     *
     * @return array{0:int,1:?string} [payUserId, errorMessage|null]
     */
    private function resolveSaleOwner(string $saleId, int $sessionUserId): array
    {
        if ($saleId === '') {
            return [$sessionUserId, null];
        }

        $ownerId = (int) (\Config\Database::connect()->table('payments')
            ->select('id_user')->where('sale_id', $saleId)->limit(1)
            ->get()->getRowArray()['id_user'] ?? 0);

        if ($ownerId <= 0 || $ownerId === $sessionUserId) {
            return [$sessionUserId, null];
        }

        $isStaff = in_array((int) session()->get('role_id'), [1, 5, 6, 7, 8, 9, 10], true);
        if (!$isStaff) {
            return [$sessionUserId, 'You are not authorized to pay this sale.'];
        }

        return [$ownerId, null];
    }

    /**
     * Renders the Pay Now page for a given sale_id.
     * Route (GET): payments/pay-now/(:any)
     */
    public function payNow(string $saleId = '')
    {
        $userId = (int) session()->get('user_id');
        if (!$userId) return redirect()->to('/login');

        // Resolve the SPECIFIC sale the user is paying (a user may have several
        // pending payments, each with its own Pay Now link). Fall back to the
        // most-recent open purchase only when no sale_id is supplied.
        $saleId = trim($saleId);

        [$payUserId, $ownerError] = $this->resolveSaleOwner($saleId, $userId);
        if ($ownerError !== null) {
            return redirect()->to('/dashboard')->with('error', $ownerError);
        }

        $pending = $saleId !== ''
            ? $this->paymentModel->getUserPendingPurchaseBySale($payUserId, $saleId)
            : $this->paymentModel->getUserPendingPurchase($userId);
        if (!$pending) {
            return redirect()->to('/dashboard')->with('error', 'No pending payment found for your account.');
        }

        $user    = $this->userModel->find($payUserId);
        $db      = \Config\Database::connect();
        $project = $db->table('projects')
            ->where('id', $pending['project_id'])
            ->get()->getRowArray();

        // What the sale bought: the plot (number, block) and, for a house, its type. The live
        // plot link first, else the plot number recorded on the sale's payments.
        $plot = $db->table('project_plots')->select('plot_no, block, size_value, house_type_id')
            ->where('sale_id', $pending['sale_id'])->orderBy('id', 'ASC')->get(1)->getRowArray();
        if (!$plot && $db->fieldExists('plot_no', 'payments')) {
            $no = (string) ($db->table('payments')->select('plot_no')->where('sale_id', $pending['sale_id'])
                ->where('plot_no IS NOT NULL')->orderBy('id', 'ASC')->get(1)->getRow()->plot_no ?? '');
            if ($no !== '') {
                $plot = $db->table('project_plots')->select('plot_no, block, size_value, house_type_id')
                    ->where('project_id', (int) $pending['project_id'])->where('plot_no', $no)->get(1)->getRowArray()
                    ?: ['plot_no' => $no, 'block' => null, 'size_value' => null, 'house_type_id' => null];
            }
        }
        $kind  = \App\Services\PurchaseGuard::purchaseKind($project ?? [], $plot ?: null, 0);
        $house = ($kind === 'housing' && !empty($plot['house_type_id']))
            ? ($db->table('project_house_types')->select('name')->where('id', (int) $plot['house_type_id'])->get()->getRow()->name ?? null)
            : null;

        return view('payments/paynow', [
            'pending' => $pending,
            'user'    => $user,
            'project' => $project,
            'item'    => [
                'kind'    => $kind,
                'plot_no' => (string) ($plot['plot_no'] ?? ''),
                'block'   => (string) ($plot['block'] ?? ''),
                'size'    => (float) ($plot['size_value'] ?? 0) ?: (float) ($pending['sold_units'] ?? 0),
                'house'   => $house,
            ],
        ]);
    }

    /**
     * Due payments are never created through the online gateway. This explicit
     * endpoint keeps an old bookmarked or scripted top-up request from
     * bypassing the Pay Now screen's manual-channel rule.
     */
    public function topupGatewayDisabled()
    {
        return $this->response->setStatusCode(403)->setJSON([
            'success'   => false,
            'message'   => 'Due payments must be submitted using Cheque, NEFT, RTGS, IMPS, UPI, or Bank Transfer.',
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Legacy Razorpay top-up implementation retained solely to reconcile any
     * gateway order that was created before the due-payment policy changed.
     * It is no longer exposed by a route for new payments.
     */
    public function topupInitiate()
    {
        $this->_rzpLog('=== topupInitiate ENTRY ===');

        try {
            if (!$this->request->isAJAX() || empty($this->request->getPost())) {
                return $this->response->setStatusCode(400)
                    ->setJSON(['success' => false, 'message' => 'Invalid request', 'csrf_hash' => csrf_hash()]);
            }

            $userid = session()->get('user_id');
            if (empty($userid)) {
                return $this->response->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'Your session has expired. Please log in again.', 'csrf_hash' => csrf_hash()]);
            }

            $post   = $this->request->getPost();
            $saleId = trim((string)($post['sale_id'] ?? ''));
            $amount = (int) round((float)($post['amount'] ?? 0));

            if ($saleId === '') {
                return $this->response->setJSON(['success' => false, 'message' => 'Missing sale reference. Please reload the page.', 'csrf_hash' => csrf_hash()]);
            }

            // Staff opening this from the admin Upcoming Payments queue are not
            // the buyer — resolve who the sale actually belongs to before
            // looking anything up under $userid.
            [$userid, $ownerError] = $this->resolveSaleOwner($saleId, (int) $userid);
            if ($ownerError !== null) {
                return $this->response->setStatusCode(403)
                    ->setJSON(['success' => false, 'message' => $ownerError, 'csrf_hash' => csrf_hash()]);
            }

            $user = $this->userModel->find($userid);
            if (!$user) {
                return $this->response->setStatusCode(404)
                    ->setJSON(['success' => false, 'message' => 'User account not found. Please log in again.', 'csrf_hash' => csrf_hash()]);
            }

            // ── Idempotency gate ──────────────────────────────────────────────
            // Same one-time token as the purchase paths. A top-up instalment is
            // a payments row like any other and earns commission when approved,
            // so a double-submitted instalment produces the same duplicate-row
            // and duplicate-commission cleanup as a double-submitted purchase.
            //
            // The stale-Pending sweep below is read-then-write, so on its own it
            // only protects sequential clicks — two landing together both see
            // "nothing stale". The UNIQUE index on request_token closes that.
            $requestToken = trim((string) ($post['request_token'] ?? ''));
            if ($requestToken !== '') {
                $already = $this->paymentModel->findByRequestToken($requestToken);
                if ($already) {
                    $this->_rzpLog('topupInitiate: duplicate submission — token ' . $requestToken
                        . ' already recorded as payment ' . $already['id']);
                    return $this->response->setJSON([
                        'success'   => false,
                        'result'    => 'duplicate',
                        'message'   => 'This instalment is already being processed. Please complete the open payment window, or check your payment history before retrying.',
                        'csrf_hash' => csrf_hash(),
                    ]);
                }
            }

            $pending = $this->paymentModel->getUserPendingPurchaseBySale((int)$userid, $saleId);
            if (!$pending) {
                return $this->response->setJSON([
                    'success'   => false,
                    'message'   => 'We could not find an open payment for this sale. Please reload the page.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            // Validate amount against the plan's rules.
            $validatedAmount = $this->_validateTopupAmount($pending, $amount);
            if (is_string($validatedAmount)) {
                // Returns an error string on validation failure
                return $this->response->setJSON([
                    'success'   => false,
                    'message'   => $validatedAmount,
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            $amount = $validatedAmount;

            // ── Per-transaction ceiling ──────────────────────────────────────
            // Same gateway cap the purchase path enforces. It bites here on the
            // plans whose instalment is the member's own choice (Part Pay, Full
            // Payment) when they elect to clear a large balance in one go, and
            // on a fixed instalment that is simply bigger than the cap — those
            // two need different advice, because only the first can be lowered.
            $onlineCap = rzp_max_order_amount();
            if ($amount > $onlineCap) {
                $this->_rzpLog('topupInitiate: amount ' . $amount . ' exceeds online cap ' . $onlineCap
                    . ' (user=' . $userid . ' sale=' . $saleId . ' plan=' . ($pending['plan'] ?? '?') . ')');

                $canChoose = in_array($pending['plan'] ?? '', ['part', 'full'], true);
                $capMsg = 'Online payments are limited to ' . $this->_inr($onlineCap)
                        . ' per transaction by our payment gateway.';
                $capMsg .= $canChoose
                    ? ' Please enter ' . $this->_inr($onlineCap) . ' or less and pay the rest in a further instalment, or use Bank Transfer to clear it in one go.'
                    : ' This instalment is larger than that, so please use Bank Transfer or UPI for it.';

                return $this->response->setJSON([
                    'success'           => false,
                    'result'            => 'amount_over_cap',
                    'message'           => $capMsg,
                    'max_online_amount' => $onlineCap,
                    'requested_amount'  => $amount,
                    'csrf_hash'         => csrf_hash(),
                ]);
            }

            // Build Razorpay order
            $keyId     = rzp_conf()['key_id'];
            $keySecret = rzp_conf()['key_secret'];
            $apiBase   = rzp_conf()['api_base'];

            $receipt = 'NG-TOPUP-' . $userid . '-' . time();
            $orderData = [
                'amount'          => $amount * 100,    // paise
                'currency'        => 'INR',
                'receipt'         => $receipt,
                'payment_capture' => 1,
                'notes'           => [
                    'sale_id'  => $saleId,
                    'kind'     => 'topup',
                    'user_id'  => (string)$userid,
                    'plan'     => $pending['plan'],
                ],
            ];

            $ch = curl_init($apiBase . '/orders');
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_USERPWD, $keyId . ':' . $keySecret);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($orderData));
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            \App\Services\GatewayTls::configure($ch);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err  = curl_error($ch);
            curl_close($ch);

            if ($code !== 200) {
                $this->_rzpLog('topupInitiate: Razorpay order failed. HTTP=' . $code . ' err=' . $err . ' resp=' . $resp);
                $rzpErr = json_decode((string) $resp, true);
                return $this->response->setJSON([
                    'success'   => false,
                    'message'   => $this->_rzpFriendlyError(
                        (int) $code,
                        (string) ($rzpErr['error']['code']        ?? ''),
                        (string) ($rzpErr['error']['description'] ?? '')
                    ),
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $order = json_decode($resp, true);
            $orderId = $order['id'] ?? '';
            if ($orderId === '') {
                return $this->response->setJSON([
                    'success'   => false,
                    'message'   => 'The payment gateway returned an unexpected response. Please try again.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            // ── Dedup: mark any earlier un-paid Pending top-up rows as Abandoned ───
            // Same pattern as initiateGatewayPayment() — protects against the
            // user pressing Pay twice (which would otherwise create two Pending
            // rows for the same sale; a single payment confirmation only
            // reconciles ONE, leaving the other stuck Pending).
            //
            // Only touches rows that are this user's, for this sale_id, still
            // Pending, gateway method, and whose transaction_id is still an
            // order_ string (not a captured pay_ id). So a genuinely-paid row
            // can never be flipped.
            $staleRows = $this->paymentModel
                ->where('id_user', $userid)
                ->where('sale_id', $saleId)
                ->where('status', 'Pending')
                ->where('payment_method', 'Payment Gateway')
                ->like('transaction_id', 'order_', 'after')
                ->findAll();
            foreach ($staleRows as $stale) {
                $this->paymentModel->update($stale['id'], [
                    'status' => 'Abandoned',
                    'notes'  => 'RZP_ABANDONED|reason=topup_superseded|new_order=' . $orderId
                                . '|original=' . ($stale['notes'] ?? ''),
                ]);
                $this->_rzpLog('topupInitiate: marked stale row ' . $stale['id']
                    . ' (order=' . $stale['transaction_id'] . ') as Abandoned');
            }

            // Insert a Pending row that will get flipped to 'New' on callback
            // (admin verification still required to set Approved/Part).
            //
            // Wrapped for the UNIQUE request_token violation: a concurrent second
            // click gets 1062 here instead of a second instalment row.
            $topupRow = [
                'id_user'        => $userid,
                'project_id'     => $pending['project_id'],
                'sale_id'        => $saleId,
                'broker_investor'=> $user['boi'] ?? 'Investor',
                'sold_units'     => 0,                          // top-up — no extra units
                'payment_date'   => date('Y-m-d H:i:s'),
                'amount_billed'  => $amount,
                'tds_percentage' => 0.00,
                'tds_amount'     => 0.00,
                'amount_paid'    => $amount,
                'balance'        => max(0, $pending['balance'] - $amount),
                'payment_method' => 'Payment Gateway',
                'plan'           => $pending['plan'],           // carry plan from original purchase
                'payment_pic'    => '',
                'transaction_id' => $orderId,                   // updated to razorpay_payment_id in callback
                'sponsor_id'     => $user['sponsor_id'] ?? '',
                'status'         => 'Pending',
                'is_coupon'      => 0,
                'notes'          => 'Top-up payment for ' . $saleId . ' via Razorpay (plan=' . $pending['plan'] . ')',
                // NULL (not '') when absent, so the UNIQUE index ignores it.
                'request_token'  => $requestToken !== '' ? $requestToken : null,
            ];

            try {
                $topupOk = $this->paymentModel->insert($topupRow);
            } catch (\Throwable $e) {
                if (\App\Models\PaymentModel::isDuplicateKeyError($e)) {
                    $this->_rzpLog('topupInitiate: concurrent duplicate rejected by unique index. token='
                        . $requestToken . ' order=' . $orderId);
                    return $this->response->setJSON([
                        'success'   => false,
                        'result'    => 'duplicate',
                        'message'   => 'This instalment is already being processed. Please complete the open payment window, or check your payment history before retrying.',
                        'csrf_hash' => csrf_hash(),
                    ]);
                }
                throw $e;
            }

            // With DBDebug off CI4 returns false rather than throwing, so the
            // catch never fires. A now-present token means someone beat us.
            if ($topupOk === false && $requestToken !== ''
                && $this->paymentModel->findByRequestToken($requestToken)) {
                $this->_rzpLog('topupInitiate: duplicate detected via insert=false. token=' . $requestToken);
                return $this->response->setJSON([
                    'success'   => false,
                    'result'    => 'duplicate',
                    'message'   => 'This instalment is already being processed. Please complete the open payment window, or check your payment history before retrying.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            return $this->response->setJSON([
                'success'   => true,
                'key_id'    => $keyId,
                'order_id'  => $orderId,
                'amount'    => $amount * 100,
                'prefill_name'  => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
                'prefill_email' => $user['email']  ?? '',
                'prefill_phone' => $user['mobile'] ?? '',
                // Return the rotated CSRF hash so the topup-callback POST
                // (fired AFTER Razorpay's success modal) sends a fresh token.
                // Without this, the callback gets a 403 CSRF rejection and
                // the row stays Pending forever.
                'csrf_hash' => csrf_hash(),
            ]);
        } catch (\Throwable $e) {
            $this->_rzpLog('topupInitiate EXCEPTION: ' . $e->getMessage()
                . ' | file=' . $e->getFile() . ':' . $e->getLine());
            return $this->response->setStatusCode(500)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Something went wrong while starting this payment. Please try again, or use Bank Transfer.',
                    'csrf_hash' => csrf_hash(),
                ]);
        }
    }

    /**
     * Verifies the Razorpay payment for a top-up and finalises the row.
     * Route (POST AJAX): payments/topup-callback
     */
    public function topupCallback()
    {
        try {
            $post              = $this->request->getPost();
            $razorpayOrderId   = trim((string)($post['razorpay_order_id']   ?? ''));
            $razorpayPaymentId = trim((string)($post['razorpay_payment_id'] ?? ''));
            $razorpaySignature = trim((string)($post['razorpay_signature']  ?? ''));
            $saleId            = trim((string)($post['sale_id'] ?? ''));

            if ($razorpayOrderId === '' || $razorpayPaymentId === '' || $razorpaySignature === '') {
                return $this->response->setJSON([
                    'success'   => false,
                    'message'   => 'Missing Razorpay parameters',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            $keySecret = rzp_conf()['key_secret'];
            $payload   = $razorpayOrderId . '|' . $razorpayPaymentId;
            $expected  = hash_hmac('sha256', $payload, $keySecret);
            if (!hash_equals($expected, $razorpaySignature)) {
                $this->_rzpLog('topupCallback: signature mismatch for order ' . $razorpayOrderId);
                return $this->response->setJSON([
                    'success'   => false,
                    'message'   => 'Signature mismatch — payment not verified.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            // Find the Pending row we created in topupInitiate
            $db  = \Config\Database::connect();
            $row = $db->table('payments')
                ->where('transaction_id', $razorpayOrderId)
                ->where('status', 'Pending')
                ->orderBy('id', 'DESC')
                ->limit(1)
                ->get()->getRowArray();

            if (!$row) {
                $this->_rzpLog('topupCallback: no Pending row found for order ' . $razorpayOrderId);
                return $this->response->setJSON([
                    'success'   => false,
                    'message'   => 'Order not found.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            // Flip the row to 'New' — gateway has confirmed payment, but admin
            // verification is still required. This matches the initial-purchase
            // callback and the manual-topup flow. Admin then sets 'Approved'
            // (balance now zero) or 'Part' (balance remaining) at verification.
            //
            // Previously this set 'Approved' or 'Part' directly based on
            // balance, which hid top-up rows from the admin's "New payments"
            // verification queue — a partial payment would never reach the
            // bank-reconciliation step.
            $db->table('payments')
                ->where('id', $row['id'])
                ->update([
                    'transaction_id' => $razorpayPaymentId,
                    'status'         => 'New',
                    'payment_pic'    => 'uploads/pg_auto_confirmed.png',
                    'notes'          => 'RZP_SUCCESS|orderId=' . $razorpayOrderId
                                        . '|paymentId=' . $razorpayPaymentId
                                        . '|signature=' . $razorpaySignature,
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);

            // Real-time: staff verify it, the member gets a receipt.
            (new \App\Services\PaymentNotifier())->topupReceived($row + ['payment_method' => 'Payment Gateway']);
            $this->_sendPaymentAcknowledgement($row + [
                'transaction_id' => $razorpayPaymentId,
                'payment_method' => 'Payment Gateway (Razorpay)',
            ]);

            return $this->response->setJSON([
                'success'   => true,
                'message'   => 'Payment successful.',
                'redirect'  => site_url('payments/acknowledge?txn=' . urlencode($razorpayPaymentId)),
                'csrf_hash' => csrf_hash(),
            ]);
        } catch (\Throwable $e) {
            $this->_rzpLog('topupCallback EXCEPTION: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                ->setJSON([
                    'success'   => false,
                    'message'   => 'Server error',
                    'csrf_hash' => csrf_hash(),
                ]);
        }
    }

    /**
     * Handles manual due payments (Cheque / NEFT / RTGS / IMPS / UPI / Bank Transfer).
     * Receipt is uploaded, status starts as 'New' (admin will verify).
     * Route (POST AJAX): payments/topup-manual
     */
    public function topupManual()
    {
        try {
            $userid = session()->get('user_id');
            if (empty($userid)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Your session has expired. Please log in again.', 'csrf_hash' => csrf_hash()]);
            }

            $post   = $this->request->getPost();
            $saleId = trim((string)($post['sale_id'] ?? ''));
            $amount = (int) round((float)($post['amount'] ?? 0));
            $method = trim((string)($post['payment_method'] ?? ''));
            $txnId  = trim((string)($post['transaction_id'] ?? ''));

            if (!in_array($method, ['Cheque', 'NEFT', 'RTGS', 'IMPS', 'UPI', 'Bank Transfer'], true)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid payment method', 'csrf_hash' => csrf_hash()]);
            }

            // Staff recording a member's Bank Transfer/UPI receipt from the admin
            // Upcoming Payments queue are not the buyer — resolve who the sale
            // actually belongs to before looking anything up under $userid.
            [$userid, $ownerError] = $this->resolveSaleOwner($saleId, (int) $userid);
            if ($ownerError !== null) {
                return $this->response->setStatusCode(403)
                    ->setJSON(['success' => false, 'message' => $ownerError, 'csrf_hash' => csrf_hash()]);
            }

            // ── Idempotency gate ──────────────────────────────────────────────
            // Checked before the receipt upload so a resubmit does not also
            // leave an orphaned file on disk. This path inserts at status 'New'
            // — straight into the approval queue — so a duplicate here reaches
            // commission without any further human step.
            $requestToken = trim((string) ($post['request_token'] ?? ''));
            if ($requestToken !== '') {
                $already = $this->paymentModel->findByRequestToken($requestToken);
                if ($already) {
                    log_message('info', '[Topup] Duplicate submission blocked for user ' . $userid
                        . ' — token ' . $requestToken . ' already recorded as payment ' . $already['id']);
                    return $this->response->setJSON([
                        'success'   => true,
                        'result'    => 'duplicate',
                        'message'   => 'This instalment has already been submitted. Accounts will verify it shortly — you have not paid twice.',
                        'redirect'  => site_url('payments/acknowledge?topup=manual'),
                        'csrf_hash' => csrf_hash(),
                    ]);
                }
            }

            $pending = $this->paymentModel->getUserPendingPurchaseBySale((int)$userid, $saleId);
            if (!$pending) {
                return $this->response->setJSON(['success' => false, 'message' => 'No matching pending purchase', 'csrf_hash' => csrf_hash()]);
            }

            $validatedAmount = $this->_validateTopupAmount($pending, $amount);
            if (is_string($validatedAmount)) {
                return $this->response->setJSON(['success' => false, 'message' => $validatedAmount, 'csrf_hash' => csrf_hash()]);
            }
            $amount = $validatedAmount;

            if ($txnId === '') {
                return $this->response->setJSON(['success' => false, 'message' => 'Transaction ID is required', 'csrf_hash' => csrf_hash()]);
            }

            // Handle uploaded receipt
            $file = $this->request->getFile('payment_pic');
            if (!$file || !$file->isValid() || $file->hasMoved()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Please upload a valid receipt', 'csrf_hash' => csrf_hash()]);
            }
            if ($file->getSize() > 5 * 1024 * 1024) {
                return $this->response->setJSON(['success' => false, 'message' => 'Receipt must be under 5 MB', 'csrf_hash' => csrf_hash()]);
            }
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, $allowed, true)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Receipt must be JPG, PNG, GIF, or PDF', 'csrf_hash' => csrf_hash()]);
            }

            $newName = 'topup_' . $userid . '_' . time() . '.' . $ext;
            helper('upload');
            $relPath = store_private_upload($file, $newName);

            $user = $this->userModel->find($userid);

            $manualRow = [
                'id_user'        => $userid,
                'project_id'     => $pending['project_id'],
                'sale_id'        => $saleId,
                'broker_investor'=> $user['boi'] ?? 'Investor',
                'sold_units'     => 0,
                'payment_date'   => date('Y-m-d H:i:s'),
                'amount_billed'  => $amount,
                'tds_percentage' => 0.00,
                'tds_amount'     => 0.00,
                'amount_paid'    => $amount,
                'balance'        => max(0, $pending['balance'] - $amount),
                'payment_method' => $method,
                'plan'           => $pending['plan'],           // carry plan from original purchase
                'payment_pic'    => $relPath,
                'transaction_id' => $txnId,
                'sponsor_id'     => $user['sponsor_id'] ?? '',
                'status'         => 'New',                          // admin-verifies manual submissions
                'is_coupon'      => 0,
                'notes'          => 'Top-up payment for ' . $saleId . ' via ' . $method . ' (plan=' . $pending['plan'] . ')',
                // NULL (not '') when absent, so the UNIQUE index ignores it.
                'request_token'  => $requestToken !== '' ? $requestToken : null,
            ];

            // Concurrent resubmits collide on the UNIQUE index here rather than
            // both landing in the approval queue. The receipt this losing request
            // already uploaded is removed so it does not linger unreferenced.
            $duplicate = false;
            try {
                $manualOk = $this->paymentModel->insert($manualRow);
                // DBDebug off: CI4 returns false instead of throwing.
                if ($manualOk === false && $requestToken !== ''
                    && $this->paymentModel->findByRequestToken($requestToken)) {
                    $duplicate = true;
                }
            } catch (\Throwable $e) {
                if (!\App\Models\PaymentModel::isDuplicateKeyError($e)) {
                    throw $e;
                }
                $duplicate = true;
            }

            if ($duplicate) {
                log_message('info', '[Topup] Concurrent duplicate rejected by unique index for user '
                    . $userid . ' — token ' . $requestToken);
                $orphanPath = private_upload_path($relPath);
                if ($orphanPath !== null && is_file($orphanPath)) {
                    @unlink($orphanPath);
                }
                return $this->response->setJSON([
                    'success'   => true,
                    'result'    => 'duplicate',
                    'message'   => 'This instalment has already been submitted. Accounts will verify it shortly — you have not paid twice.',
                    'redirect'  => site_url('payments/acknowledge?topup=manual'),
                    'csrf_hash' => csrf_hash(),
                ]);
            }

            // Real-time: staff verify it, the member gets a receipt.
            (new \App\Services\PaymentNotifier())->topupReceived(
                $manualRow + ['id' => (int) $this->paymentModel->insertID()]
            );
            $this->_sendPaymentAcknowledgement($manualRow);

            return $this->response->setJSON([
                'success'   => true,
                'message'   => 'Submission received. Accounts will verify shortly.',
                'redirect'  => site_url('payments/acknowledge?topup=manual'),
                'csrf_hash' => csrf_hash(),
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)
                ->setJSON(['success' => false, 'message' => 'Something went wrong while recording this payment. Please try again.', 'csrf_hash' => csrf_hash()]);
        }
    }

    /**
     * Plan-aware validation for top-up payment amount.
     * Returns the validated integer amount on success, or an error string on failure.
     *
     * @param  array $pending  Output of PaymentModel::getUserPendingPurchase()
     * @param  int   $amount   Amount the user wants to pay
     * @return int|string      int on success, string error on failure
     */
    private function _validateTopupAmount(array $pending, int $amount)
    {
        $balance = (float) $pending['balance'];
        // Amounts are whole rupees but a balance can carry paise (e.g. ₹3,294.86).
        // The full balance is therefore payable as the next whole rupee (₹3,295);
        // comparing against the raw paise value rejected it and left the sale
        // impossible to settle. The stored balance is clamped at 0 afterwards.
        $payable = (int) ceil(round($balance, 2));
        if ($amount <= 0) return 'Amount must be greater than zero.';
        if ($amount > $payable) return 'Amount cannot exceed the pending balance of ' . $this->_inr($payable) . '.';

        $plan = $pending['plan'];

        if ($plan === 'part' || $plan === 'full') {
            // Part Pay and Full Payment: any amount within [100, balance],
            // but a partial payment must not create an unpayable tiny balance.
            //
            // Full Payment MUST be listed here. The fallback at the bottom of
            // this method treats an unrecognised plan as a single scheduled
            // instalment equal to the whole balance, so a Full Payment member
            // would be told to clear the entire remainder in one go — the exact
            // opposite of paying it off across several tranches.
            //
            // The ₹91,000 floor applies only to the FIRST payment, at purchase
            // time; once a sale is open the member may settle the rest in any
            // instalments they like, within the 7-day window.
            // The next payment screen accepts payments from ₹100.  Without
            // this guard, entering (for example) ₹8,79,999 against an
            // ₹8,80,000 balance leaves ₹1: a balance the member can never
            // settle.  Keep ₹105 as a small safety buffer for whole-rupee
            // rounding and make the full remaining balance always valid.
            $balanceInt = $payable;

            // Repair path for a historic balance that was created before the
            // small-remainder guard existed. It can only be cleared in full;
            // it must not remain stuck simply because it is below the normal
            // ₹100 top-up floor.
            if ($balanceInt > 0 && $balanceInt < 100 && $amount === $balanceInt) {
                return $amount;
            }

            if ($amount < 100) return 'Minimum top-up is ' . $this->_inr(100) . '.';

            $remaining  = $balanceInt - $amount;
            if ($remaining > 0 && $remaining < 105) {
                $maxPartial = $balanceInt - 105;
                $message = 'This payment would leave ' . $this->_inr($remaining)
                    . ' outstanding. Partial payments must leave at least '
                    . $this->_inr(105) . '.';

                if ($maxPartial >= 100) {
                    $message .= ' Please pay the full balance of ' . $this->_inr($balanceInt)
                        . ', or enter ' . $this->_inr($maxPartial) . ' or less.';
                } else {
                    $message .= ' Please pay the full balance of ' . $this->_inr($balanceInt) . '.';
                }

                return $message;
            }
            return $amount;
        }

        if ($plan === 'delayed') {
            // Bespoke admin-granted schedule: must equal the NEXT scheduled
            // instalment. Paying the exact remaining balance is also allowed so
            // the final instalment (which absorbs rounding) always clears.
            $next      = $pending['next_instalment'] ?? null;
            $scheduled = $next ? (int) round((float) $next['amount']) : (int) round($balance);
            $balInt    = (int) round($balance);
            if (abs($amount - $scheduled) <= 1) return $scheduled;
            if (abs($amount - $balInt) <= 1)    return $balInt;
            return 'Amount must equal the next scheduled instalment of ' . $this->_inr($scheduled) . '.';
        }

        // 90-Day / EMI: must match the next-scheduled instalment exactly.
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

        // Allow ±1 tolerance for paise-rounding
        if (abs($amount - $scheduled) > 1) {
            return 'Amount must equal the scheduled instalment of ' . $this->_inr($scheduled) . '.';
        }
        return $scheduled;
    }


    /**
     * Razorpay Webhook endpoint — receives server-to-server event POSTs
     * (e.g. payment.captured, payment.failed). This is the most reliable
     * way to confirm a payment, since the browser callback can be missed
     * if the user closes the tab.
     *
     * Configure the webhook URL in the Razorpay dashboard, then set:
     *   RAZORPAY_WEBHOOK_SECRET  in your .env file.
     *
     * Route (POST, CSRF-excluded):  payments/gateway-webhook
     */
    public function gatewayWebhook()
    {
        $webhookSecret = rzp_conf()['webhook_secret'];
        if (empty($webhookSecret)) {
            log_message('warning', '[Razorpay Webhook] RAZORPAY_WEBHOOK_SECRET not configured — skipping.');
            return $this->response->setStatusCode(200)->setJSON(['ok' => true]);
        }

        $rawBody    = $this->request->getBody();
        $signature  = $this->request->getHeaderLine('X-Razorpay-Signature');

        // Verify the webhook signature (HMAC SHA256 of raw body)
        $expected = hash_hmac('sha256', $rawBody, $webhookSecret);
        if (!hash_equals($expected, $signature)) {
            log_message('error', '[Razorpay Webhook] Signature mismatch.');
            return $this->response->setStatusCode(400)->setJSON(['error' => 'invalid signature']);
        }

        $event = json_decode($rawBody, true);
        if (!$event || empty($event['event'])) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'invalid payload']);
        }

        $type        = $event['event'];
        $payment     = $event['payload']['payment']['entity'] ?? null;
        $orderId     = $payment['order_id'] ?? '';
        $paymentId   = $payment['id']       ?? '';
        $statusRzp   = $payment['status']   ?? '';

        if (empty($orderId)) {
            return $this->response->setStatusCode(200)->setJSON(['ok' => true, 'note' => 'no order id']);
        }

        $row = $this->paymentModel->where('transaction_id', $orderId)->first();
        // Webhooks may also fire after we already updated via callback — only
        // act if the row is still Pending.
        if (!$row) {
            // Try fetching by paymentId as well in case the callback already overwrote it
            $row = $this->paymentModel->where('transaction_id', $paymentId)->first();
            if (!$row) {
                log_message('warning', '[Razorpay Webhook] No matching payment row for order ' . $orderId);
                return $this->response->setStatusCode(200)->setJSON(['ok' => true]);
            }
        }

        if ($row['status'] !== 'Pending') {
            return $this->response->setStatusCode(200)->setJSON(['ok' => true, 'note' => 'already processed']);
        }

        if ($type === 'payment.captured' || ($type === 'payment.authorized' && $statusRzp === 'captured')) {
            $this->paymentModel->update($row['id'], [
                'transaction_id' => $paymentId,
                'notes'          => 'RZP_WEBHOOK_SUCCESS|event=' . $type . '|orderId=' . $orderId,
                'status'         => 'New',
                'payment_pic'    => 'uploads/pg_auto_confirmed.png',
                // balance NOT reset — the pending row's balance is already
                // correct (Net − initial). See gatewayCallback() for the
                // full rationale. Resetting to 0 here would wipe the
                // remaining-instalment balance for 90-day / EMI / part-pay.
            ]);
            $this->userModel->update($row['id_user'], [
                'verified' => $this->resolveVerifiedAfterPayment((int)$row['id_user'])
            ]);

            // Real-time, same key as the browser callback — whichever lands
            // first tells everyone; the other is a no-op.
            (new \App\Services\PaymentNotifier())->submitted($row + ['payment_method' => 'Payment Gateway']);
            $this->_sendPaymentAcknowledgement($row + [
                'transaction_id' => $paymentId,
                'payment_method' => 'Payment Gateway (Razorpay)',
            ]);

            // Finalize coupon usage (row was still Pending, guarded above, so
            // this is the first finalizer). Coupon code lives in the Razorpay
            // order notes; fall back to the payment entity's notes if present.
            if ((int) ($row['is_coupon'] ?? 0) === 1) {
                $rzpOrder = $this->_rzpFetchOrder($orderId);
                $code     = $rzpOrder['notes']['coupon_code']
                    ?? ($payment['notes']['coupon_code'] ?? '');
                $this->_finalizeGatewayCoupon($code, (int) $row['id_user']);
            }

            // Same for the RoI code. Guarded by the Pending check above, and
            // incrementUsage() is idempotent, so a racing callback is harmless.
            if (!empty($row['roi_code'])) {
                $this->_finalizeRoiUsage((string) $row['roi_code'], (int) $row['id_user'], (int) $row['id']);
            }
        } elseif ($type === 'payment.failed') {
            $reason = $payment['error_description'] ?? 'Payment failed';
            $this->paymentModel->update($row['id'], [
                'notes'  => 'RZP_WEBHOOK_FAILED|event=' . $type . '|reason=' . $reason,
                'status' => 'Rejected',
            ]);
        }

        return $this->response->setStatusCode(200)->setJSON(['ok' => true]);
    }


    // =========================================================================
    // Razorpay Pending Reconciliation (admin tool)
    // =========================================================================
    //
    // When a user closes the tab during checkout, network drops, etc., the
    // Pending row is stranded. Both endpoints below let admins clean these up.

    /**
     * List Razorpay 'Pending' rows older than the given minutes window.
     * Renders the admin reconciliation view so accounts staff can decide
     * what to do with each stranded row.
     *
     * Route (GET, admin-only):  payments/gateway-pending
     */
    public function gatewayPendingList()
    {
        // Basic admin guard — adjust this to match your role-based middleware
        $roleId = (int) session()->get('role_id');
        if (!in_array($roleId, [1, 5, 6], true)) {
            return redirect()->to(site_url('dashboard'))
                ->with('error', 'You are not authorized to view this page.');
        }

        $minutesOld = (int) ($this->request->getGet('minutes') ?? 60);
        $minutesOld = max(5, min($minutesOld, 60 * 24 * 30));   // clamp 5min – 30 days

        $scope = new \App\Services\ProjectScopeService();
        $rows  = $this->paymentModel->findStalePendingGateway($minutesOld, $scope->resolve());

        return view('payments/gateway_pending', array_merge([
            'title'       => 'Pending Razorpay Payments',
            'rows'        => $rows,
            'minutes_old' => $minutesOld,
        ], $scope->viewData()));
    }

    /**
     * Reconcile a single 'Pending' row by asking Razorpay for the order's
     * real status. If captured → mark 'New' (queue for accounts verification).
     * If failed/expired → mark 'Rejected'. If still in flight → leave alone.
     *
     * Route (POST, admin-only):  payments/gateway-reconcile
     */
    public function gatewayReconcile()
    {
        $security = \Config\Services::security();

        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false, 'message' => 'Method not allowed.'
            ]);
        }
        $roleId = (int) session()->get('role_id');
        if (!in_array($roleId, [1, 5, 6], true)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false, 'message' => 'Unauthorized.'
            ]);
        }

        $paymentId = (int) ($this->request->getPost('payment_id') ?? 0);
        if (!$paymentId) {
            return $this->response->setJSON([
                'success' => false, 'message' => 'Missing payment_id.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        $payment = $this->paymentModel->find($paymentId);
        if (!$payment) {
            return $this->response->setJSON([
                'success' => false, 'message' => 'Payment row not found.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }
        if ($payment['status'] !== 'Pending') {
            return $this->response->setJSON([
                'success' => true,
                'noop'    => true,
                'message' => 'Already reconciled (status: ' . $payment['status'] . ').',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        $orderId = $payment['transaction_id'];   // we stored order_id here
        $payments = $this->_rzpFetchOrderPayments($orderId);

        if ($payments === null) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Could not reach Razorpay. Please try again later.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // Look for any captured / authorized payment under this order
        $captured = null; $failed = null;
        foreach ($payments as $p) {
            if (($p['status'] ?? '') === 'captured') { $captured = $p; break; }
            if (($p['status'] ?? '') === 'authorized') { $captured = $p; break; }
            if (($p['status'] ?? '') === 'failed' && !$failed) $failed = $p;
        }

        if ($captured) {
            $this->paymentModel->update($paymentId, [
                'transaction_id' => $captured['id'],
                'notes'          => 'RZP_RECONCILED|orderId=' . $orderId
                                    . '|paymentId=' . $captured['id']
                                    . '|via=admin',
                'status'         => 'New',
                'payment_pic'    => 'uploads/pg_auto_confirmed.png',
                // balance NOT reset — topupInitiate() already stored the
                // correct post-topup balance (max(0, prevBalance − amount))
                // on this row. Forcing 0 here would mark a partially-paid
                // instalment as fully cleared.
            ]);
            $this->userModel->update($payment['id_user'], [
                'verified' => $this->resolveVerifiedAfterPayment((int)$payment['id_user'])
            ]);
            // Real-time. A reconciled row is one whose callback and webhook were
            // both missed, so this is usually the FIRST anyone hears of it.
            (new \App\Services\PaymentNotifier())->submitted($payment + ['payment_method' => 'Payment Gateway']);
            $this->_sendPaymentAcknowledgement($payment + [
                'transaction_id' => (string) $captured['id'],
                'payment_method' => 'Payment Gateway (Razorpay)',
            ]);
            return $this->response->setJSON([
                'success' => true,
                'action'  => 'marked_new',
                'message' => 'Payment found at Razorpay and marked as New (ready for accounts verification).',
                'payment_id_external' => $captured['id'],
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        if ($failed) {
            $reason = $failed['error_description'] ?? 'Payment failed at gateway';
            $this->paymentModel->update($paymentId, [
                'notes'  => 'RZP_RECONCILED_FAILED|orderId=' . $orderId
                            . '|reason=' . $reason . '|via=admin',
                'status' => 'Rejected',
            ]);
            return $this->response->setJSON([
                'success' => true,
                'action'  => 'marked_rejected',
                'message' => 'Razorpay confirms this payment failed. Marked as Rejected.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // No payments yet → still in flight, leave alone
        return $this->response->setJSON([
            'success' => true,
            'action'  => 'still_pending',
            'message' => 'Razorpay has no completed/failed payment for this order yet. Try again later or mark as Rejected manually.',
            'csrf'    => $this->_pgCsrfData($security),
        ]);
    }

    /**
     * Manually mark a stranded 'Pending' row as 'Rejected' (admin discretion).
     * Useful when Razorpay never received a payment at all (user abandoned
     * the modal before paying).
     *
     * Route (POST, admin-only):  payments/gateway-mark-abandoned
     */
    public function gatewayMarkAbandoned()
    {
        $security = \Config\Services::security();

        $roleId = (int) session()->get('role_id');
        if (!in_array($roleId, [1, 5, 6], true)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false, 'message' => 'Unauthorized.'
            ]);
        }

        $paymentId = (int) ($this->request->getPost('payment_id') ?? 0);
        $reason    = trim($this->request->getPost('reason') ?? 'User abandoned checkout');

        if (!$paymentId) {
            return $this->response->setJSON([
                'success' => false, 'message' => 'Missing payment_id.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        $payment = $this->paymentModel->find($paymentId);
        if (!$payment || $payment['status'] !== 'Pending') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Row not found or no longer Pending.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        $this->paymentModel->update($paymentId, [
            'notes'  => 'RZP_ABANDONED|reason=' . $reason . '|via=admin',
            'status' => 'Rejected',
        ]);

        return $this->response->setJSON([
            'success' => true,
            'action'  => 'marked_rejected',
            'message' => 'Marked as Rejected (abandoned).',
            'csrf'    => $this->_pgCsrfData($security),
        ]);
    }


    // ── Razorpay helpers ──────────────────────────────────────────────────────

    /**
     * Resilient debug logger for the Razorpay flow. Writes to:
     *   1. CodeIgniter's log_message() (if it works)
     *   2. writable/logs/razorpay-debug.log (file appended directly)
     *   3. PHP's error_log() (last-resort — usually visible via cPanel)
     *
     * Use this for the gateway flow so we never silently lose diagnostic info
     * when CI's logger or filesystem permissions are misconfigured.
     */
    private function _rzpLog(string $msg): void
    {
        // Path 1: CodeIgniter's logger
        try { log_message('error', $msg); } catch (\Throwable $e) { /* swallow */ }

        // Path 2: Direct file append
        try {
            $dir = WRITEPATH . 'logs';
            if (!is_dir($dir)) { @mkdir($dir, 0755, true); }
            $line = '[' . date('Y-m-d H:i:s') . '] ' . $msg . PHP_EOL;
            @file_put_contents($dir . DIRECTORY_SEPARATOR . 'razorpay-debug.log', $line, FILE_APPEND);
        } catch (\Throwable $e) { /* swallow */ }

        // Path 3: PHP's own error_log
        try { error_log('[Razorpay] ' . $msg); } catch (\Throwable $e) { /* swallow */ }
    }


    /**
     * One-shot diagnostic endpoint for the Razorpay gateway.
     *
     * Hit this URL in your browser while logged in as admin to see:
     *   - whether the .env credentials are loaded
     *   - whether PHP cURL is installed
     *   - whether the server can reach api.razorpay.com
     *   - what Razorpay returns when you try to create a tiny ₹1.00 test order
     *   - whether writable/logs/ is writable
     *
     * Route (GET, admin-only):  payments/gateway-diag
     */
    public function gatewayDiag()
    {
        $roleId = (int) session()->get('role_id');
        if (!in_array($roleId, [1, 5, 6], true)) {
            return $this->response->setStatusCode(403)->setJSON([
                'success' => false, 'message' => 'Unauthorized. Admin login required.',
            ]);
        }

        $report = [];

        // 1. PHP environment
        $report['php_version']   = PHP_VERSION;
        $report['curl_loaded']   = function_exists('curl_init');
        $report['openssl_loaded']= extension_loaded('openssl');

        // 2. Credentials presence
        $keyId     = rzp_conf()['key_id'];
        $keySecret = rzp_conf()['key_secret'];
        $apiBase   = rzp_conf()['api_base'];

        $report['env'] = [
            'RAZORPAY_KEY_ID_set'     => !empty($keyId),
            'RAZORPAY_KEY_ID_prefix'  => substr($keyId, 0, 12),
            'RAZORPAY_KEY_ID_length'  => strlen($keyId),
            'RAZORPAY_KEY_ID_looks_valid' => !empty($keyId) && stripos($keyId, 'rzp_') === 0,
            'RAZORPAY_KEY_ID_mode'    => stripos($keyId, 'rzp_test_') === 0 ? 'test'
                                       : (stripos($keyId, 'rzp_live_') === 0 ? 'live' : 'unknown'),
            'RAZORPAY_KEY_SECRET_set'    => !empty($keySecret),
            'RAZORPAY_KEY_SECRET_length' => strlen($keySecret),
            'RAZORPAY_API_BASE'          => $apiBase,
        ];

        // 3. Filesystem writability
        $logDir  = WRITEPATH . 'logs';
        $report['filesystem'] = [
            'WRITEPATH'      => WRITEPATH,
            'logs_dir'       => $logDir,
            'logs_dir_exists'=> is_dir($logDir),
            'logs_dir_writable' => is_writable($logDir),
        ];
        // Try writing
        try {
            $testFile = $logDir . DIRECTORY_SEPARATOR . 'razorpay-diag-' . time() . '.tmp';
            @file_put_contents($testFile, 'test');
            if (file_exists($testFile)) {
                $report['filesystem']['write_test'] = 'OK';
                @unlink($testFile);
            } else {
                $report['filesystem']['write_test'] = 'FAILED — file_put_contents returned but file does not exist';
            }
        } catch (\Throwable $e) {
            $report['filesystem']['write_test'] = 'EXCEPTION: ' . $e->getMessage();
        }

        // 4. Connectivity test — try creating a ₹1.00 test order
        if (!function_exists('curl_init')) {
            $report['connectivity'] = ['skipped' => 'cURL not loaded'];
        } elseif (empty($keyId) || empty($keySecret)) {
            $report['connectivity'] = ['skipped' => 'credentials not set'];
        } else {
            $payload = json_encode([
                'amount'   => 100,        // ₹1.00 in paise
                'currency' => 'INR',
                'receipt'  => 'DIAG-' . time(),
                'notes'    => ['diag' => 'connectivity test from gatewayDiag'],
            ]);

            $ch = curl_init($apiBase . '/orders');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_POSTFIELDS     => $payload,
                CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
                CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
                CURLOPT_TIMEOUT        => 15,
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_SSL_VERIFYPEER => true,
            ]);
            \App\Services\GatewayTls::configure($ch);
            $raw     = curl_exec($ch);
            $http    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $errno   = curl_errno($ch);
            $errStr  = curl_error($ch);
            $info    = curl_getinfo($ch);
            curl_close($ch);

            $report['connectivity'] = [
                'http_code'         => $http,
                'curl_errno'        => $errno,
                'curl_error'        => $errStr,
                'connect_time_ms'   => isset($info['connect_time']) ? round($info['connect_time'] * 1000, 1) : null,
                'total_time_ms'     => isset($info['total_time'])   ? round($info['total_time'] * 1000, 1)   : null,
                'response_body'     => is_string($raw) ? substr($raw, 0, 1000) : null,
            ];

            if ($http === 200) {
                $decoded = json_decode($raw, true);
                $report['connectivity']['order_created']    = !empty($decoded['id']);
                $report['connectivity']['order_id_sample']  = $decoded['id'] ?? null;
                $report['connectivity']['verdict'] = '✅ Razorpay credentials and connectivity are working.';
            } elseif ($http === 401) {
                $report['connectivity']['verdict'] = '❌ Authentication failed (401). Check RAZORPAY_KEY_ID and RAZORPAY_KEY_SECRET in .env.';
            } elseif ($http === 0) {
                $report['connectivity']['verdict'] = '❌ Could not connect (HTTP 0). Likely DNS/firewall/SSL issue. See curl_error.';
            } else {
                $report['connectivity']['verdict'] = '⚠ Razorpay returned HTTP ' . $http . '. See response_body.';
            }
        }

        return $this->response->setJSON([
            'success' => true,
            'report'  => $report,
            'note'    => 'This is a diagnostic endpoint — remove or restrict before production launch.',
        ]);
    }


    /**
     * Fetch an Order by ID from Razorpay (used to recover `notes` after
     * the JS callback completes).
     *
     * Returns null on any error — non-fatal.
     */
    private function _rzpFetchOrder(string $orderId): ?array
    {
        $keyId     = rzp_conf()['key_id'];
        $keySecret = rzp_conf()['key_secret'];
        $apiBase   = rzp_conf()['api_base'];

        if (empty($keyId) || empty($keySecret) || empty($orderId)) {
            return null;
        }

        $ch = curl_init($apiBase . '/orders/' . urlencode($orderId));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        \App\Services\GatewayTls::configure($ch);
        $raw      = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$raw) {
            return null;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }


    /**
     * Fetch the list of payment attempts under a Razorpay Order
     * (used by the admin reconciliation tool).
     *
     * Returns an array of payment entities, or null on any error.
     * Empty array means the order exists but has no payment attempts yet.
     */
    private function _rzpFetchOrderPayments(string $orderId): ?array
    {
        $keyId     = rzp_conf()['key_id'];
        $keySecret = rzp_conf()['key_secret'];
        $apiBase   = rzp_conf()['api_base'];

        if (empty($keyId) || empty($keySecret) || empty($orderId)) {
            return null;
        }

        $ch = curl_init($apiBase . '/orders/' . urlencode($orderId) . '/payments');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        \App\Services\GatewayTls::configure($ch);
        $raw      = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$raw) {
            return null;
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded) || !isset($decoded['items'])) {
            return null;
        }
        return $decoded['items'];
    }


    /**
     * Fetch a single Razorpay Payment entity by its payment id
     * (pay_XXXXXXXX). Used by gatewayCallback() to confirm the payment is
     * actually 'captured'/'authorized' before crediting the record — a
     * valid signature alone doesn't prove money moved.
     *
     * Returns the decoded payment array, or null on any API/network error.
     * Callers MUST treat null conservatively (do not confirm payment).
     */
    private function _rzpFetchPayment(string $paymentId): ?array
    {
        $keyId     = rzp_conf()['key_id'];
        $keySecret = rzp_conf()['key_secret'];
        $apiBase   = rzp_conf()['api_base'];

        if (empty($keyId) || empty($keySecret) || empty($paymentId)) {
            return null;
        }

        $ch = curl_init($apiBase . '/payments/' . urlencode($paymentId));
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPGET        => true,
            CURLOPT_USERPWD        => $keyId . ':' . $keySecret,
            CURLOPT_TIMEOUT        => 15,
            CURLOPT_SSL_VERIFYPEER => true,
        ]);
        \App\Services\GatewayTls::configure($ch);
        $raw      = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200 || !$raw) {
            return null;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : null;
    }


    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Send the acknowledgement from gateway fallback paths (webhook,
     * reconciliation and top-ups). Browser purchase callbacks already send the
     * same mail directly, but these server-side paths can be the only signal
     * received after a successful Razorpay payment.
     */
    private function _sendPaymentAcknowledgement(array $payment): void
    {
        try {
            $userId = (int) ($payment['id_user'] ?? 0);
            $user = $userId > 0 ? $this->userModel->find($userId) : null;
            if (!$user || empty($user['email'])) {
                return;
            }

            $project = !empty($payment['project_id'])
                ? $this->projectModel->find((int) $payment['project_id'])
                : null;

            (new \App\Services\EmailService())->sendPaymentAckEmail(
                (string) $user['email'],
                (string) ($payment['transaction_id'] ?? ''),
                (string) ($payment['amount_billed'] ?? ''),
                (string) ($payment['amount_paid'] ?? ''),
                (string) ($payment['payment_method'] ?? 'Payment'),
                trim((string) (($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))),
                (string) ($project['project_name'] ?? '')
            );
        } catch (\Throwable $e) {
            // Notification failure must never affect the recorded payment.
            log_message('error', '[Payment acknowledgement] email failed: ' . $e->getMessage());
        }
    }

    /**
     * Turn a stored `payments.payment_pic` into a URL that resolves, and say
     * whether the file is actually there.
     *
     * ── WHY THIS IS NOT JUST base_url($pic) ─────────────────────────────────
     * Three conventions are in the table, from three different code paths:
     *
     *   'public/uploads/<name>'      createPayment() and processReupload()
     *   'uploads/receipts/<name>'    topupManual()
     *   'uploads/pg_*.png'           gateway placeholders
     *
     * and the first of those was written by a move() to the RELATIVE path
     * 'public/uploads/', which resolves against the working directory. Where
     * the file lands therefore depends on how PHP was invoked: with the docroot
     * as CWD it becomes public/public/uploads/, one level up it becomes
     * public/uploads/. The stored string says 'public/uploads/' either way, so
     * on one server the URL matched the file and on another it did not — which
     * is exactly the "receipt shows as a broken image" report.
     *
     * The write side is fixed (see createPayment), but rows already exist under
     * every one of these shapes, so reading has to cope with all of them. Both
     * candidate locations are tested on disk and the one that exists wins.
     *
    * @return array{url: ?string, exists: bool, placeholder: bool}
     */
    private function annotateReceipts(array $rows): array
    {
        foreach ($rows as &$row) {
            if (!isset($row['payment_pic'])) {
                continue;
            }
            $r = $this->receiptUrl((string) $row['payment_pic'], (int) ($row['id'] ?? 0));
            $row['payment_pic_url']    = $r['url'];
            $row['payment_pic_exists'] = $r['exists'];
        }
        unset($row);

        return $rows;
    }

    /**
     * @return array{url: ?string, exists: bool}
     */
    private function receiptUrl(string $pic, int $paymentId = 0): array
    {
        $pic = trim($pic);
        if ($pic === '') {
            return ['url' => null, 'exists' => false, 'placeholder' => false];
        }

        if (preg_match('#(?:^|/)pg_(?:pending|auto_confirmed)\.(?:png|jpg|jpeg)$#i', $pic)) {
            return ['url' => null, 'exists' => false, 'placeholder' => true];
        }

        // Already absolute (gateway providers occasionally store one).
        if (preg_match('#^https?://#i', $pic)) {
            return ['url' => $pic, 'exists' => true, 'placeholder' => false];
        }

        // A receipt carries bank details and the payer's name, so it is served
        // through SecureFileController after an ownership check rather than as
        // a static file anyone with the URL could fetch. The probing below still
        // runs, but only to decide the 'exists' flag the UI shows.
        $secure = $paymentId > 0 ? site_url('secure/receipt/' . $paymentId) : null;

        // Stored outside the docroot (anything uploaded since that change).
        if (strpos($pic, 'secure:') === 0) {
            helper('upload');
            $abs = private_upload_path($pic);

            return ['url' => $secure, 'exists' => $abs !== null && is_file($abs), 'placeholder' => false];
        }

        $pic = ltrim($pic, '/');

        // Candidates, in the order they are most likely to be right. The key is
        // the path RELATIVE TO THE DOCROOT, which is what base_url() needs.
        $candidates = [
            $pic,                                       // uploads/... — the correct convention
            preg_replace('#^public/#', '', $pic),       // public/uploads/... where the file is really in uploads/
        ];

        foreach (array_unique(array_filter($candidates)) as $rel) {
            if (is_file(FCPATH . $rel)) {
                return ['url' => $secure ?? base_url($rel), 'exists' => true, 'placeholder' => false];
            }
        }

        // Last resort: find it by NAME in the directories receipts have ever
        // been written to. The relative-move bug meant a file could land in a
        // sibling directory of the one recorded, and the name is a random 32
        // hex string, so matching on it is unambiguous — there is no chance of
        // returning somebody else's receipt.
        $name = basename($pic);
        if ($name !== '') {
            // Historic protected uploads were saved as a bare filename before
            // the secure: marker was introduced. Keep those receipts visible.
            $privateLegacy = rtrim(WRITEPATH, '/\\') . DIRECTORY_SEPARATOR . 'secure_uploads' . DIRECTORY_SEPARATOR . $name;
            if (is_file($privateLegacy)) {
                return ['url' => $secure, 'exists' => true, 'placeholder' => false];
            }
            foreach (['uploads', 'public/uploads', 'uploads/receipts'] as $dir) {
                if (is_file(FCPATH . $dir . '/' . $name)) {
                    return ['url' => $secure ?? base_url($dir . '/' . $name), 'exists' => true, 'placeholder' => false];
                }
            }
        }

        // Nothing on disk. Return the best-guess URL anyway so the admin can
        // see what was looked for, but flag it so the UI says "missing"
        // instead of rendering a broken image icon with no explanation.
        return ['url' => $secure ?? base_url($pic), 'exists' => false, 'placeholder' => false];
    }

    /**
     * The broker registration fee, read from the `settings` table
     * (key = 'broker_registration_fee'). This has changed over time
     * (₹8,100 → ₹5,100) and may change again, so it must never be
     * hardcoded. Admins update it from the settings screen.
     *
     * Falls back to DEFAULT_BROKER_REG_FEE if the setting row doesn't exist
     * yet (e.g. before the admin first saves it / before the seed row is
     * inserted). Cached per-request so repeated calls don't re-query.
     *
     * @return int  Fee in whole rupees.
     */
    private const DEFAULT_BROKER_REG_FEE = 5100;

    private function getBrokerRegFee(): int
    {
        if ($this->_brokerRegFeeCache !== null) {
            return $this->_brokerRegFeeCache;
        }

        $fee = self::DEFAULT_BROKER_REG_FEE;
        try {
            $db  = \Config\Database::connect();
            $row = $db->table('settings')
                      ->select('value')
                      ->where('key', 'broker_registration_fee')
                      ->get()->getRowArray();
            // Honour an explicit 0 (free registration) — only a missing or
            // non-numeric row falls back to the default.
            if ($row && is_numeric($row['value']) && (int)$row['value'] >= 0) {
                $fee = (int) $row['value'];
            }
        } catch (\Throwable $e) {
            log_message('error', 'getBrokerRegFee: ' . $e->getMessage());
            // fall through to default
        }

        $this->_brokerRegFeeCache = $fee;
        return $fee;
    }


    /**
     * Decide the correct `verified` value to set after a successful payment.
     *
     * Rule:
     *   - The very FIRST payment (user is still in a pre-payment state:
     *     0,1,2) moves them to '11' (payment under verification).
     *   - Any SUBSEQUENT payment (user already at '3' = verified investor,
     *     or already '11' = pending verification) must NOT be downgraded /
     *     re-flagged. A broker buying units is their 2nd payment, so they
     *     stay '3'.
     *
     * This prevents a broker→investor upgrade purchase (or any top-up) from
     * resetting an established user back into the first-payment verification
     * funnel.
     *
     * @param int $userId
     * @return string  The verified value to write ('11' or the existing one)
     */
    private function resolveVerifiedAfterPayment(int $userId): string
    {
        $db   = \Config\Database::connect();
        $user = $db->table('users')->select('verified')->where('id', $userId)->get()->getRowArray();
        $current = (string) ($user['verified'] ?? '');

        // Already verified ('3') or already pending first-verification ('11')
        // → leave as-is. Everything else (0/1/2 pre-payment) → first payment,
        // move to '11'.
        if (in_array($current, ['3', '11'], true)) {
            return $current;
        }
        return '11';
    }


    /**
     * Fetch the broker-registration fee a user actually paid, to be credited
     * against their first unit purchase (broker → investor upgrade).
     *
     * The registration fee has changed over time (old rate ₹8,100, new rate
     * ₹5,100), so we do NOT hardcode the amount — we look up the user's
     * actual registration payment row and return what they really paid.
     *
     * A registration payment is identified by plan='broker' (the canonical
     * marker). As a fallback for older rows created before the plan column
     * existed, we also match the known fee amounts (8100 / 5100) on rows
     * with sold_units = 0.
     *
     * Returns the credit amount (float). 0 if the user has no registration
     * payment on record, or has already been upgraded (so the credit isn't
     * applied twice).
     *
     * @param int $userId
     * @return float
     */
    /**
     * Finds a broker's APPROVED registration payment row, or null.
     *
     * A broker registration only counts toward an Investor upgrade once it is
     * 'Approved'. Brokers have no part payment — the registration is either
     * fully Approved (by gateway+admin, or via credit note) or it isn't valid.
     * 'New' / 'Pending' / 'Part' / 'Rejected' / 'Abandoned' rows must NOT
     * qualify, otherwise an abandoned/unconfirmed registration would let the
     * user upgrade and get the unit mis-priced (registration fee wrongly
     * credited). A credit-note registration is still 'Approved' but may carry
     * amount_paid = 0 — eligibility does not depend on the amount.
     *
     * @return array{amount_paid: mixed}|null
     */
    private function getApprovedBrokerRegistration(int $userId): ?array
    {
        if ($userId <= 0) return null;

        $db = \Config\Database::connect();

        // Guard against double-crediting: if the user is already an Investor
        // (i.e. previously upgraded), the registration fee was already
        // adjusted in their upgrade purchase — don't credit again.
        $user = $db->table('users')
                   ->select('broker_investor, upgraded_from_broker')
                   ->where('id', $userId)
                   ->get()->getRowArray();
        if (!$user) return null;
        if (($user['broker_investor'] ?? '') === 'Investor') return null;
        if (!empty($user['upgraded_from_broker'])) return null;

        // Primary: find the broker registration payment by plan marker.
        // Pick the EARLIEST (their actual registration), Approved only.
        $row = $db->table('payments')
                  ->select('amount_paid')
                  ->where('id_user', $userId)
                  ->where('plan', 'broker')
                  ->where('status', 'Approved')
                  ->orderBy('id', 'ASC')
                  ->get()->getRowArray();
        if ($row) return $row;

        // Fallback (rows without a 'broker' plan marker): the EARLIEST Approved
        // zero-units payment is the registration. This is reliable because the
        // method is Broker-gated above (returns null once the user is an
        // Investor), so a current Broker's only Approved zero-units row is their
        // registration. Matching on sold_units=0 alone (not on a fixed fee
        // amount) means it also covers credit-note registrations, where the
        // broker pays a reduced out-of-pocket amount (e.g. ₹100).
        $legacy = $db->table('payments')
                     ->select('amount_paid')
                     ->where('id_user', $userId)
                     ->where('sold_units', 0)
                     ->where('status', 'Approved')
                     ->orderBy('id', 'ASC')
                     ->get()->getRowArray();

        return $legacy ?: null;
    }

    /**
     * Whether the user has an APPROVED broker registration (so they're
     * eligible to upgrade to Investor). See getApprovedBrokerRegistration().
     */
    private function hasApprovedBrokerRegistration(int $userId): bool
    {
        return $this->getApprovedBrokerRegistration($userId) !== null;
    }

    private function getBrokerRegistrationCredit(int $userId): float
    {
        $row = $this->getApprovedBrokerRegistration($userId);
        return ($row && (float)$row['amount_paid'] > 0) ? (float) $row['amount_paid'] : 0.0;
    }


    /**
     * Returns a fresh CSRF token array for JSON responses.
     * Follows the same pattern used in applyRoi() / applyDiscount().
     */
    /**
     * Format rupees the way the rest of the member-facing UI does.
     *
     * Indian digit grouping — last three digits, then twos: ₹5,00,000, not
     * ₹500,000. The purchase and pay-now pages render every other figure with
     * `toLocaleString('en-IN')`, so a plain number_format() here would put two
     * different groupings of the same currency in front of one member, in the
     * same sentence as the amount they just typed. PHP's number_format has no
     * Indian mode and ext-intl is not a dependency, so it is done by hand.
     */
    private function _inr(float $amount): string
    {
        $n         = (string) (int) round(abs($amount));
        $sign      = $amount < 0 ? '-' : '';
        $lastThree = substr($n, -3);
        $rest      = substr($n, 0, -3);

        if ($rest === '') {
            return $sign . '₹' . $lastThree;
        }

        // Everything above the final three digits groups in twos.
        $rest = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $rest);

        return $sign . '₹' . $rest . ',' . $lastThree;
    }

    /**
     * Turn a Razorpay /orders failure into one sentence a member can act on.
     *
     * ── WHY NOT JUST SHOW WHAT RAZORPAY SAID ─────────────────────────────────
     * It used to concatenate the gateway's own `error.description` into the
     * message and ship the decoded error body alongside it as `debug`, so the
     * buyer saw a wall of JSON — http codes, internal error codes, the raw
     * response — for what is, to them, "the payment did not start."
     *
     * The technical detail is not lost: every failure is written in full to
     * writable/logs/razorpay-debug.log by _rzpLog() before this is called, and
     * admins have the gateway-diag endpoint. Only the BUYER's copy is trimmed.
     *
     * @param int    $httpCode HTTP status Razorpay answered with
     * @param string $rzpCode  Razorpay's `error.code`
     * @param string $rzpDesc  Razorpay's `error.description`
     */
    private function _rzpFriendlyError(int $httpCode, string $rzpCode, string $rzpDesc): string
    {
        $desc = strtolower($rzpDesc);

        // Amount ceiling — the one 400 a member can actually do something
        // about, so it keeps a specific, actionable message.
        if (str_contains($desc, 'maximum amount')) {
            return 'This amount is above the ' . $this->_inr(rzp_max_order_amount())
                 . ' limit for a single online payment. Please pay a smaller amount now, or use Bank Transfer.';
        }
        if (str_contains($desc, 'minimum amount')) {
            return 'This amount is below the minimum accepted for an online payment. Please enter a larger amount.';
        }

        if ($httpCode === 401 || $httpCode === 403) {
            return 'Online payment is temporarily unavailable. Please use Bank Transfer, or contact support.';
        }
        if ($httpCode === 429) {
            return 'Too many payment attempts. Please wait a moment and try again.';
        }
        if ($httpCode >= 500) {
            return 'The payment gateway is temporarily unavailable. Please try again in a few minutes.';
        }

        return 'We could not start this payment. Please try again, or use Bank Transfer if the problem continues.';
    }

    /**
     * Hand a page a currently-valid CSRF token.
     *
     * ── WHY A PAGE WOULD NEED THIS ───────────────────────────────────────────
     * CodeIgniter rotates the CSRF hash on every POST it accepts, so a page
     * that fires a POST and does not read the new hash out of the reply is
     * left holding a dead one. The next submit then fails with "The action you
     * requested is not allowed" — a wall the member cannot get past except by
     * reloading and starting the purchase over.
     *
     * Every payment endpoint now returns the rotated hash, which fixes the
     * ordinary case. This exists for the one it cannot: a POST whose reply
     * never arrived (dropped connection, the page unloading mid-request). The
     * token is spent regardless, so the page recovers by asking for the
     * current one instead of staying broken.
     *
     * GET, so reading it never rotates what it reports. Session-scoped: it
     * returns THIS session's token and confers nothing on anyone else.
     *
     * Route (GET): payments/csrf-token
     */
    public function csrfToken()
    {
        return $this->response->setJSON([
            'success' => true,
            'csrf'    => $this->_pgCsrfData(),
            // Same value under the flatter key the pay-now page reads, so both
            // views can share this endpoint without a shape check.
            'csrf_hash' => csrf_hash(),
        ]);
    }

    private function _pgCsrfData($security = null): array
    {
        if (!$security) {
            $security = \Config\Services::security();
        }
        return [
            'csrf_token_name' => $security->getTokenName(),
            'csrf_hash'       => $security->getHash(),
        ];
    }

    /**
     * Generates the next sequential sale_id (NG-XNNNNN).
     * Extracted so both createPayment() and initiateGatewayPayment() share
     * the same logic without duplication.
     */
    /**
     * The next unused sale id.
     *
     * ── WHY THIS IS NOT "the last row plus one" ─────────────────────────────
     * It used to read the row with the highest `id` and increment ITS sale_id.
     * But a top-up row deliberately carries its parent sale's id, so whenever
     * the newest row was an instalment rather than a new purchase, the "next"
     * id was computed from a sale_id that had been issued long ago — and handed
     * to a new buyer who then shared it with the original one.
     *
     * That is not a rare race; it happens every time someone pays an instalment
     * and the next person buys. Five sale_ids in production are shared between
     * two and four different members because of it, and the damage is not
     * cosmetic: schedules, penalties and reminders were all keyed on sale_id,
     * so a new buyer inherited an older member's due dates. One member was told
     * their payment was 15+ days overdue on the day they bought.
     *
     * So the next id comes from the highest sale_id ever ISSUED — ORDER BY
     * sale_id, not by row id. The format is fixed width (NG-XNNNNN), so a
     * lexicographic sort is a numeric sort.
     *
     * It then verifies the candidate is genuinely free and steps past anything
     * already taken, which repairs the sequence on a database that already
     * contains collisions instead of colliding again.
     *
     * NOT fully race-proof: two simultaneous purchases can still read the same
     * maximum. The window is small and the existing UNIQUE `request_token`
     * already stops a double submission from one buyer. A guaranteed answer
     * needs a dedicated sequence table or SELECT ... FOR UPDATE, which is worth
     * doing if two people ever buy in the same second.
     */
    private function _nextSaleId(): string
    {
        $row = $this->paymentModel
            ->select('sale_id')
            ->where("sale_id REGEXP '^NG-[A-Z][0-9]{5}$'", null, false)
            ->orderBy('sale_id', 'DESC')
            ->first();

        if (!$row || empty($row['sale_id'])) {
            return 'NG-A00001';
        }

        $letter  = substr($row['sale_id'], 3, 1);
        $numeric = (int) substr($row['sale_id'], 4);

        // Step forward until the candidate is unused. On a clean sequence this
        // runs once; on one that already has collisions it skips the gap.
        for ($i = 0; $i < 1000; $i++) {
            if ($numeric >= 99999) {
                $letter  = chr(ord($letter) + 1);
                $numeric = 0;
            }
            $numeric++;
            $candidate = sprintf('NG-%s%05d', $letter, $numeric);

            $taken = $this->paymentModel->where('sale_id', $candidate)->countAllResults();
            if ($taken === 0) {
                return $candidate;
            }
            log_message('warning', '[_nextSaleId] ' . $candidate . ' already exists — stepping past it.');
        }

        // 1000 consecutive taken ids means something is badly wrong; a
        // timestamped id is still unique and keeps the purchase alive.
        return 'NG-X' . substr((string) time(), -5);
    }

    /**
     * AJAX endpoint to save TDS Challan and Receipt files
     * Triggered from purchasehistory.php
     */
    public function saveTdsChallan()
    {
        if (!$this->request->isAJAX() || strtoupper($this->request->getMethod()) !== 'POST') {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Method not allowed.']);
        }
        $paymentId = (int) $this->request->getPost('payment_id');
        $payment = $this->paymentModel->find($paymentId);
        if (!$payment || ((int) $payment['id_user'] !== (int) session()->get('user_id') && !$this->iaIsAdmin())) {
            return $this->iaJson(['success' => false, 'message' => 'Payment record not found or access denied.']);
        }
        if (!in_array($payment['status'], ['Approved', 'Part'], true) || $payment['tds_status'] === 'Paid') {
            return $this->iaJson(['success' => false, 'message' => 'This payment is not eligible for TDS submission.']);
        }
        $challanNo = trim((string) $this->request->getPost('tds_challan_no'));
        $dateText = trim((string) $this->request->getPost('tds_payment_date'));
        $date = false;
        foreach (['d-m-Y', 'Y-m-d'] as $format) {
            $candidate = \DateTimeImmutable::createFromFormat('!' . $format, $dateText);
            if ($candidate && $candidate->format($format) === $dateText) { $date = $candidate; break; }
        }
        if (strlen($challanNo) < 5 || strlen($challanNo) > 100 || !$date) {
            return $this->iaJson(['success' => false, 'message' => 'Enter a challan number of 5–100 characters and a valid remittance date.']);
        }
        $files = [];
        $types = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];
        foreach (['tds_challan_file' => 'Challan scan', 'tds_receipt_file' => 'Payment proof'] as $field => $label) {
            $file = $this->request->getFile($field);
            if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                return $this->iaJson(['success' => false, 'message' => $label . ' is required.']);
            }
            if (!$file->isValid()) {
                return $this->iaJson(['success' => false, 'message' => $label . ': ' . $file->getErrorString() . ' Please select a smaller file and retry.']);
            }
            if ($file->getSize() > 5 * 1024 * 1024 || !isset($types[$file->getMimeType()])) {
                return $this->iaJson(['success' => false, 'message' => $label . ' must be a PDF, JPG or PNG no larger than 5 MB (and within the server upload limit).']);
            }
            $files[$field] = $file;
        }
        try {
            helper('upload');
            $data = ['tds_status' => 'Submitted', 'tds_challan_no' => $challanNo,
                'tds_payment_date' => $date->format('Y-m-d')];
            foreach ($files as $field => $file) {
                $data[$field] = store_private_upload($file, bin2hex(random_bytes(16)) . '.' . $types[$file->getMimeType()]);
            }
            if (!$this->paymentModel->update($paymentId, $data)) {
                throw new \RuntimeException('Unable to update the TDS record.');
            }
        } catch (\Throwable $e) {
            log_message('error', 'TDS submission failed: ' . $e->getMessage());
            return $this->iaJson(['success' => false, 'message' => 'Could not save TDS documentation. Please retry or contact support.']);
        }
        return $this->iaJson(['success' => true, 'message' => 'TDS documents submitted successfully. Awaiting verification.']);
    }

    /**
     * AJAX endpoint for administrators to verify TDS.
     * Transitions status from 'Submitted' to 'Paid' and updates the account balance.
     */
    public function verifyTds()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false]);
        }

        $paymentId = $this->request->getPost('payment_id');
        $payment   = $this->paymentModel->find($paymentId);

        if (!$payment) {
            return $this->response->setJSON(['success' => false, 'message' => 'Record not found.']);
        }

        // Calculate Balance Deduction
        $currentBalance = (float)$payment['balance'];
        $tdsAmount      = (float)$payment['tds_amount'];
        $newBalance     = max(0, $currentBalance - $tdsAmount);

        $updateData = [
            'tds_status' => 'Paid',
            'balance'    => $newBalance,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($this->paymentModel->update($paymentId, $updateData)) {
            return $this->response->setJSON(['success' => true, 'message' => 'TDS verified successfully. Account balance updated.']);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Database update failed.']);
    }

    /**
     * AJAX endpoint to fetch TDS details for a payment
     */
    public function getTdsDetails($payment_id = null)
    {
        if ($payment_id === null) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid ID.']);
        }

        $payment = $this->paymentModel->find($payment_id);
        if ($payment) {
            return $this->response->setJSON([
                'success'      => true,
                'challan_file' => $payment['tds_challan_file'],
                'receipt_file' => $payment['tds_receipt_file']
            ]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Not found.']);
    }

    /**
     * =========================================================================
     * PAYMENTS-DRIVEN SALE REVERSAL FUNCTIONALITY
     * =========================================================================
     */

    /**
     * AJAX Endpoint: Get pre-calculated reversal details (aggregating details from payments table)
     */
    public function getReversalDetails($saleId = null)
    {
        if ($saleId === null) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Sale Reference No.']);
        }

        // Retrieve the first/master record for this sale_id in the payments table
        $saleDetails = $this->db->table('payments')
            ->where('sale_id', $saleId)
            ->limit(1)
            ->get()
            ->getRowArray();

        if (!$saleDetails) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active transaction record found for this Sale ID.']);
        }

        // Fetch customer name
        $customer = $this->userModel->find($saleDetails['customer_id']);
        $customerName = $customer ? ($customer['name'] ?? 'Guest/Unknown User') : 'Guest/Unknown User';

        // Fetch project name
        $project = $this->projectModel->find($saleDetails['project_id']);
        $projectName = $project ? ($project['project_name'] ?? 'Unknown Project') : 'Unknown Project';

        // 1. Calculate total payments verified for this sale_id (excluding negative reversals)
        $paymentData = $this->db->table('payments')
            ->selectSum('payment_amount', 'total_paid')
            ->where('sale_id', $saleId)
            ->where('status', 'Verified')
            ->where('payment_amount >', 0)
            ->get()
            ->getRow();
        $totalPaid = (float)($paymentData->total_paid ?? 0);

        // 2. Calculate paid TDS to adjust/revert
        $tdsData = $this->db->table('payments')
            ->selectSum('tds_amount', 'total_tds_paid')
            ->where('sale_id', $saleId)
            ->where('tds_status', 'Paid')
            ->where('tds_amount >', 0)
            ->get()
            ->getRow();
        $totalTdsPaid = (float)($tdsData->total_tds_paid ?? 0);

        // 3. Summarize commission incomes to be set to 'Returned'
        $incomeData = $this->db->table('incomes')
            ->select('status, COUNT(*) as record_count, SUM(income_amount) as total_amount')
            ->where('sale_id', $saleId)
            ->groupBy('status')
            ->get()
            ->getResultArray();

        $incomesSummary = [];
        foreach ($incomeData as $row) {
            $incomesSummary[$row['status']] = [
                'count' => (int)$row['record_count'],
                'total' => (float)$row['total_amount']
            ];
        }

        // Verify if already reversed (if any transaction status inside this sale_id is 'Reversed')
        $isReversed = ($saleDetails['status'] === 'Reversed');

        return $this->response->setJSON([
            'success'        => true,
            'sale_id'        => $saleId,
            'customer_name'  => $customerName,
            'project_name'   => $projectName,
            'units'          => (int)($saleDetails['unit_size'] ?? 1),
            'total_paid'     => $totalPaid,
            'total_tds_paid' => $totalTdsPaid,
            'incomes'        => $incomesSummary,
            'is_reversed'    => $isReversed
        ]);
    }

    /**
     * AJAX Endpoint: Action to reverse a sale inside the payments table
     */
    public function reverseSale($saleId = null)
    {
        if (strtoupper($this->request->getMethod()) !== 'POST') {
            return $this->iaJson(['success' => false, 'message' => 'Invalid request method.']);
        }
        if (!$this->iaIsAdmin()) {
            return $this->iaJson(['success' => false, 'message' => 'Only an administrator can reverse a sale.']);
        }
        if (!$saleId || trim((string) $this->request->getPost('confirm_sale_id')) !== $saleId) {
            return $this->iaJson(['success' => false, 'message' => 'Enter the exact Sale ID to confirm reversal.']);
        }

        $db = db_connect();
        $db->transBegin();
        try {
            // Lock the original rows before checking status so retries cannot release units twice.
            $rows = $db->query('SELECT * FROM payments WHERE sale_id = ? ORDER BY id FOR UPDATE', [$saleId])->getResultArray();
            if (!$rows) {
                throw new \RuntimeException('No transaction found for this Sale ID.');
            }
            $active = [];
            foreach ($rows as $row) {
                if ($row['status'] === 'Reversed') {
                    throw new \RuntimeException('This sale has already been reversed.');
                }
                if (in_array($row['status'], ['Approved', 'Part'], true)) {
                    $active[] = $row;
                }
            }
            if (!$active) {
                throw new \RuntimeException('Only approved or partially paid sales can be reversed.');
            }
            $sale = $active[0];
            $totalPaid = array_sum(array_column($active, 'amount_paid'));
            $totalTds = array_sum(array_column($active, 'tds_amount'));
            $units = max(array_column($active, 'sold_units'));
            $now = date('Y-m-d H:i:s');

            // Offset the ledger using the current payment schema. Copy only required
            // payment identity fields; never copy request tokens or receipt references.
            $offset = array_intersect_key($sale, array_flip([
                'id_user', 'project_id', 'sale_id', 'broker_investor', 'payment_method', 'sponsor_id', 'plan'
            ]));
            $offset += [
                'sold_units' => 0, 'payment_date' => $now, 'amount_billed' => 0,
                'amount_paid' => -$totalPaid, 'tds_amount' => -$totalTds,
                'tds_status' => 'Pending', 'balance' => 0, 'payment_pic' => '',
                'transaction_id' => 'REV-' . $saleId . '-' . time(), 'status' => 'Reversed',
                'notes' => 'Sale reversal by admin ' . session()->get('user_id') . '. Original payment and TDS receipts retained on source rows.',
                'created_at' => $now, 'updated_at' => $now,
            ];
            if (!$db->table('payments')->insert($offset)) {
                throw new \RuntimeException('Unable to create the reversal entry.');
            }
            $db->table('incomes')->whereIn('payment_id', array_column($rows, 'id'))->update(['status' => 'returned', 'updated_at' => $now]);
            $db->table('payments')->where('sale_id', $saleId)->update(['status' => 'Reversed', 'updated_at' => $now]);

            if ((int) $sale['project_id'] > 0 && $units > 0) {
                $project = $db->query('SELECT * FROM projects WHERE id = ? FOR UPDATE', [$sale['project_id']])->getRowArray();
                if (!$project) {
                    throw new \RuntimeException('The sale project could not be found.');
                }
                $db->table('projects')->where('id', $sale['project_id'])->update([
                    'units_sold' => max(0, (int) $project['units_sold'] - $units), 'updated_at' => $now,
                ]);
                $this->deallocateUnitsFromKhasras($sale['project_id'], $units);
                if (in_array($project['project_type'] ?? 'unit', ['plot', 'housing', 'both'], true)) {
                    (new \App\Models\ProjectPlotModel())->releaseForSale((string) $saleId);
                }
                $this->projectModel->syncSoldOut((int) $sale['project_id']);
                $db->table('payment_default_units')->insert([
                    'sale_id' => $saleId, 'project_id' => $sale['project_id'],
                    'customer_id' => $sale['id_user'], 'units' => $units,
                    'status' => 'Reserved', 'reason' => 'Sale Reversal', 'reverted_at' => $now,
                ]);
            }
            $user = $this->userModel->find($sale['id_user']);
            if (!$user) {
                throw new \RuntimeException('The sale customer could not be found.');
            }
            $reason = trim((string) ($user['rejection_reason'] ?? ''));
            $reason .= ($reason === '' ? '' : ' | ') . 'Account blocked on ' . $now . ' due to Sale Reversal (Sale ID: ' . $saleId . ').';
            if (!$this->userModel->update($sale['id_user'], [
                'status' => 'inactive', 'is_blocked_for_cn' => 1,
                'rejection_reason' => mb_substr($reason, -250), 'updated_at' => $now,
            ])) {
                throw new \RuntimeException('Unable to update the customer account.');
            }
            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed. All operations rolled back.');
            }
            $db->transCommit();
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', 'Sale reversal failed for ' . $saleId . ': ' . $e->getMessage());
            return $this->iaJson(['success' => false, 'message' => $e instanceof \CodeIgniter\Database\Exceptions\DatabaseException
                ? 'Database reversal failed. No changes were saved. Check that database migrations are up to date.'
                : $e->getMessage()]);
        }
        return $this->iaJson(['success' => true, 'message' => 'Sale reversed successfully. Payments and TDS offset, commissions returned, units released, and the customer account blocked.']);
    }

    public function salesLedger()
    {
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        // Fetch aggregated data with JOIN on users table using correct columns.
        // project_id was already selected and grouped, but never joined through
        // to a name, so the ledger merged every project with no way to tell them
        // apart.
        $builder = $this->paymentModel
            ->select('payments.sale_id, payments.id_user, payments.project_id, 
                    MAX(payments.sold_units) as sold_units, 
                    SUM(payments.amount_paid) as total_received, 
                    GROUP_CONCAT(DISTINCT payments.tds_status) as tds_statuses, 
                    SUM(payments.tds_amount) as total_tds, 
                    MAX(payments.status) as sale_status,
                    users.first_name, users.last_name, users.email, users.mobile, users.ref_code,
                    projects.project_name')
            ->join('users', 'users.id = payments.id_user', 'left')
            ->join('projects', 'projects.id = payments.project_id', 'left')
            // Every selected non-aggregated column must appear in GROUP BY to
            // satisfy MySQL's only_full_group_by mode. All of these are
            // functionally one-per-sale, so grouping on them is safe.
            ->groupBy('payments.sale_id, payments.id_user, payments.project_id, users.first_name, users.last_name, users.email, users.mobile, users.ref_code, projects.project_name')
            // Sales ledger = real sales only. Approved (fully paid) + Part
            // (partial). New / Pending / Rejected / Abandoned are not sales.
            ->whereIn('payments.status', ['Approved', 'Part', 'Reversed']);

        if ($projectId !== null) {
            $builder->where('payments.project_id', $projectId);
        }

        $sales = $builder->findAll();

        $data = array_merge([
            'title' => 'Approved Sales Ledger',
            'sales' => $sales
        ], $scope->viewData());

        return view('payments/sales_ledger', $data);
    }

    // =====================================================================
    //  INCOME ADJUSTMENT — apply available income to a pending unit payment
    // ---------------------------------------------------------------------
    //  A buyer settles a PENDING unit payment using their withdrawable
    //  commission income instead of cash. The user requests it from their
    //  panel (their initiation is the consent); an admin approves. The admin
    //  may also create+approve in one step on behalf of the user. On approval
    //  the reserved income is consumed and a financed top-up `payments` row is
    //  created and its normal commission downstream fires (same as a bank
    //  top-up). Ledger: `income_adjustments`. See add_income_adjustment_feature.sql.
    // =====================================================================

    /** Full admin (the permission filter is disabled app-wide, so gate here). */
    private function iaIsAdmin(): bool
    {
        return (int) session()->get('verified') === 4
            || strtolower((string) session()->get('role_name')) === 'admin'
            || (bool) session()->get('isAdmin');
    }

    private function iaJson(array $payload)
    {
        $payload['csrfName'] = csrf_token();
        $payload['csrfHash'] = csrf_hash();
        return $this->response->setJSON($payload);
    }

    /**
     * Create a PENDING income-adjustment request: validate, reserve the income
     * (onhold) and record the ledger row. Shared by the user and admin paths.
     * @throws \RuntimeException on validation failure
     */
    private function iaCreateRequest(int $userId, string $saleId, array $incomeIds, string $source, int $requestedBy, ?string $notes): int
    {
        $saleId = trim($saleId);
        if ($saleId === '' || empty($incomeIds)) {
            throw new \RuntimeException('Select a pending payment and at least one income entry.');
        }

        $pending = $this->paymentModel->getUserPendingPurchaseBySale($userId, $saleId);
        if (!$pending) {
            throw new \RuntimeException('No pending balance found for this sale.');
        }
        if (!empty($pending['is_tds_residual'])) {
            throw new \RuntimeException('This balance is a TDS self-assessment and cannot be settled from income.');
        }
        $balance = (float) $pending['balance'];

        // Selected income rows must belong to the user and still be available.
        $incomeIds = array_values(array_unique(array_map('intval', $incomeIds)));
        $rows = $this->incomeModel->whereIn('id', $incomeIds)
            ->where('id_user', $userId)->where('status', 'available')->findAll();
        if (count($rows) !== count($incomeIds)) {
            throw new \RuntimeException('One or more selected income entries are no longer available.');
        }

        $amount = 0.0; $ledger = [];
        foreach ($rows as $r) {
            $r = (array) $r; // IncomeModel returns objects
            $amount   += (float) $r['income_amount'];
            $ledger[]  = ['id' => (int) $r['id'], 'amount' => (float) $r['income_amount']];
        }
        $amount = round($amount, 2);
        if ($amount <= 0) {
            throw new \RuntimeException('Selected income amount must be greater than zero.');
        }
        if ($amount - $balance > 0.01) {
            throw new \RuntimeException('Selected income (₹' . number_format($amount, 2)
                . ') exceeds the pending balance (₹' . number_format($balance, 2)
                . '). Select entries up to the balance.');
        }

        // Respect any commission lien (not available for offset).
        $lien = (float) ($this->userModel->find($userId)['commission_lien_balance'] ?? 0);
        if ($lien > 0) {
            $availAll = (float) $this->incomeModel->getUserTotalWOLTI($userId);
            if ($amount > max(0, $availAll - $lien) + 0.01) {
                throw new \RuntimeException('₹' . number_format($lien, 2)
                    . ' of your commission is locked against a refund and cannot be used.');
            }
        }

        $iaModel = new \App\Models\IncomeAdjustmentModel();
        $dup = $iaModel->where('sale_id', $saleId)->where('user_id', $userId)
            ->where('status', 'pending')->countAllResults();
        if ($dup > 0) {
            throw new \RuntimeException('An income-adjustment request for this sale is already pending approval.');
        }

        $now = date('Y-m-d H:i:s');
        $db  = $this->paymentModel->db;
        $db->transBegin();
        try {
            // Reserve the income (mirror the withdrawal request): onhold + decrement cache.
            $db->table('incomes')->whereIn('id', array_column($ledger, 'id'))
               ->update(['status' => 'onhold', 'updated_at' => $now]);
            $this->userModel->decrementTotalIncome($userId, $amount);

            $iaModel->insert([
                'user_id'      => $userId,
                'sale_id'      => $saleId,
                'project_id'   => (int) $pending['project_id'],
                'amount'       => $amount,
                'income_ids'   => json_encode($ledger),
                'status'       => 'pending',
                'source'       => $source,
                'requested_by' => $requestedBy,
                'notes'        => $notes,
                'requested_at' => $now,
            ]);
            $id = (int) $iaModel->getInsertID();

            if ($db->transStatus() === false) { $db->transRollback(); throw new \RuntimeException('Could not save the request.'); }
            $db->transCommit();
            return $id;
        } catch (\Throwable $e) { $db->transRollback(); throw $e; }
    }

    /**
     * Approve a pending request: consume the reserved income, create the
     * financed top-up payment row, and mint its commission downstream.
     * @throws \RuntimeException on failure
     */
    private function iaApprove(int $adjId, int $adminId): array
    {
        $iaModel = new \App\Models\IncomeAdjustmentModel();
        $adj = $iaModel->find($adjId);
        if (!$adj) throw new \RuntimeException('Adjustment request not found.');
        if ($adj['status'] !== 'pending') throw new \RuntimeException('This request has already been processed.');

        $userId = (int) $adj['user_id'];
        $saleId = (string) $adj['sale_id'];
        $amount = (float) $adj['amount'];
        $ledger = json_decode($adj['income_ids'] ?? '[]', true) ?: [];
        $incIds = array_map(static fn($x) => (int) $x['id'], $ledger);

        // Re-resolve the CURRENT balance (it may have moved since the request).
        $pending = $this->paymentModel->getUserPendingPurchaseBySale($userId, $saleId);
        if (!$pending || (float) $pending['balance'] <= 0) {
            $this->iaReject($adjId, $adminId, 'Auto-rejected on approval: the sale no longer has a pending balance.');
            throw new \RuntimeException('The sale no longer has a pending balance; the reserved income was returned to the user.');
        }
        $balance = (float) $pending['balance'];
        if ($amount - $balance > 0.01) {
            throw new \RuntimeException('The pending balance (₹' . number_format($balance, 2)
                . ') is now less than the reserved income (₹' . number_format($amount, 2)
                . '). Reject this request and ask the user to raise a new one.');
        }

        $user = $this->userModel->find($userId);
        $now  = date('Y-m-d H:i:s');
        $db   = $this->paymentModel->db;

        // --- Atomic: consume income + create the payment row + close ledger ---
        $newPayId = 0; $finalStatus = 'Part'; $newBalance = $balance;
        $db->transBegin();
        try {
            $stillHeld = $db->table('incomes')->whereIn('id', $incIds)
                ->where('id_user', $userId)->where('status', 'onhold')->countAllResults();
            if ($stillHeld !== count($incIds)) {
                throw new \RuntimeException('Reserved income entries changed state; cannot approve. Reject and retry.');
            }
            foreach ($ledger as $ln) {
                $db->table('incomes')->where('id', (int) $ln['id'])
                   ->update(['status' => 'withdrawn', 'amount_withdrawn' => (float) $ln['amount'], 'updated_at' => $now]);
            }

            $newBalance  = max(0, round($balance - $amount, 2));
            $finalStatus = $newBalance <= 0 ? 'Approved' : 'Part';
            $this->paymentModel->insert([
                'id_user'         => $userId,
                'project_id'      => (int) $pending['project_id'],
                'sale_id'         => $saleId,
                'broker_investor' => $user['broker_investor'] ?? 'Investor',
                'sold_units'      => 0,                      // top-up carries no units (mirror topupManual)
                'payment_date'    => $now,
                'amount_billed'   => $amount,
                'tds_percentage'  => 0.00,
                'tds_amount'      => 0.00,
                'amount_paid'     => $amount,
                'balance'         => $newBalance,
                'payment_method'  => 'Income Adjustment',
                'plan'            => $pending['plan'],
                'sponsor_id'      => $user['sponsor_id'] ?? '',
                'status'          => $finalStatus,
                'is_coupon'       => 0,
                'verified_b_by'   => $adminId,
                'verified_b_at'   => $now,
                'notes'           => 'Income adjustment: ₹' . number_format($amount, 2)
                                     . ' of commission applied to ' . $saleId . ' (adj #' . $adjId . ').',
            ]);
            $newPayId = (int) $this->paymentModel->getInsertID();

            $iaModel->update($adjId, [
                'status'     => 'approved',
                'payment_id' => $newPayId,
                'approved_by'=> $adminId,
                'processed_at' => $now,
            ]);

            if ($db->transStatus() === false) { $db->transRollback(); throw new \RuntimeException('Approval failed and was rolled back.'); }
            $db->transCommit();
        } catch (\Throwable $e) { $db->transRollback(); throw $e; }

        // --- Commission downstream (best-effort, exactly as markVerifiedPayment
        //     runs it after the payment update — NOT wrapped in a transaction). ---
        $this->iaMintCommission($newPayId);

        return ['adjustment_id' => $adjId, 'payment_id' => $newPayId, 'amount' => $amount, 'status' => $finalStatus, 'balance' => $newBalance];
    }

    /** Reject a pending request: return the reserved income to the user. */
    private function iaReject(int $adjId, int $adminId, string $reason): void
    {
        $iaModel = new \App\Models\IncomeAdjustmentModel();
        $adj = $iaModel->find($adjId);
        if (!$adj) throw new \RuntimeException('Adjustment request not found.');
        if ($adj['status'] !== 'pending') throw new \RuntimeException('This request has already been processed.');

        $userId = (int) $adj['user_id'];
        $amount = (float) $adj['amount'];
        $ledger = json_decode($adj['income_ids'] ?? '[]', true) ?: [];
        $incIds = array_map(static fn($x) => (int) $x['id'], $ledger);
        $now = date('Y-m-d H:i:s');
        $db  = $this->paymentModel->db;

        $db->transBegin();
        try {
            $db->table('incomes')->whereIn('id', $incIds)
               ->where('id_user', $userId)->where('status', 'onhold')
               ->update(['status' => 'available', 'updated_at' => $now]);
            $this->userModel->incrementTotalIncome($userId, $amount);
            $iaModel->update($adjId, [
                'status'      => 'rejected',
                'approved_by' => $adminId,
                'processed_at'=> $now,
                'notes'       => trim((($adj['notes'] ?? '') !== '' ? $adj['notes'] . "\n" : '') . $reason),
            ]);
            if ($db->transStatus() === false) { $db->transRollback(); throw new \RuntimeException('Reject failed.'); }
            $db->transCommit();
        } catch (\Throwable $e) { $db->transRollback(); throw $e; }
    }

    /**
     * Mint the commission downstream for a financed top-up payment. Mirrors the
     * commission block of markVerifiedPayment() (units skipped — top-ups carry
     * no units): buyer marked verified + purchase value, direct income to the
     * sponsor (unless company account), lien recovery, pass-up + team totals.
     */
    private function iaMintCommission(int $paymentId): void
    {
        $pay = $this->paymentModel->find($paymentId);
        if (!$pay) return;

        $pid        = (int) $pay['project_id'];
        $payUserId  = (int) $pay['id_user'];
        $sponsor_id = $pay['sponsor_id'];

        // Buyer: add purchase value + mark verified (mirror markVerifiedPayment).
        $buyer = $this->userModel->select('total_purchase_value')->where('id', $payUserId)->first();
        $this->userModel->update($payUserId, [
            'total_purchase_value' => (float) ($buyer['total_purchase_value'] ?? 0) + (float) $pay['amount_paid'],
            'verified'             => '3',
        ]);

        $rank_value = $this->getSponsorValue($sponsor_id, $pid);
        $direct     = (float) $pay['amount_paid'] * ($rank_value / 100);

        $sponsor = $this->userModel->where('ref_code', $sponsor_id)->first();
        $companyUserId    = (int) ((new \App\Models\SettingModel())->getSetting('company_account_user_id') ?? '1');
        helper('team');
        $isCompanySponsor = ((int) ($sponsor['id'] ?? 0) === $companyUserId) || ($sponsor && is_plain_investor($sponsor));

        if ($sponsor && !$isCompanySponsor) {
            $this->incomeModel->save([
                'id_user'        => $sponsor['id'],
                'project_id'     => $pid,
                'payment_id'     => $paymentId,
                'income_type'    => 'direct',
                'income_details' => json_encode([
                    'payment_id'        => $paymentId,
                    'source_user_id'    => $payUserId,
                    'rank_differential' => $rank_value . '%',
                ]),
                'income_amount'  => $direct,
                'status'         => 'available',
            ]);
            $directIncomeId = $this->incomeModel->getInsertID();
            $this->userModel->update($sponsor['id'], [
                'total_income' => (float) $sponsor['total_income'] + $direct,
            ]);
            // Recover any open commission lien from this fresh income first.
            (new \App\Services\RefundService())
                ->applyToLiens((int) $sponsor['id'], (int) $directIncomeId, (float) $direct, 'direct');
        }

        // Pass-up bonus + team totals — the same methods the verification uses.
        $this->paymentModel->calculatePassUpBonus($paymentId);
        $this->generateUserTeamTotal($payUserId);
        // An instalment raises the sponsors' team volume as much as a first
        // payment does, but only the buyer's totals were refreshed here, and no
        // rank check ran at all — so a member whose downline paid off in
        // instalments was never promoted for it until the nightly cron.
        $this->refreshTeamTotalsUpChain((int) $payUserId);
        $this->evaluateRanksUpChain((int) $payUserId);
    }

    /** GET (user): available income + balance for a sale, for the request modal. */
    /** GET (user): whether an admin has enabled Pay with Income — polled by the dashboard so the button appears without a reload. */
    public function incomeAdjustStatus()
    {
        $userId = (int) session()->get('user_id');
        if (!$userId) return $this->response->setStatusCode(401)->setJSON(['status' => 'error']);

        return $this->response->setHeader('Cache-Control', 'no-store')->setJSON([
            'status'  => 'success',
            'enabled' => (int) ($this->userModel->find($userId)['can_pay_with_income'] ?? 0) === 1,
        ]);
    }

    public function incomeAdjustAvailable($saleId = null)
    {
        $userId = (int) session()->get('user_id');
        if (!$userId) return $this->response->setStatusCode(401)->setJSON(['status' => 'error', 'message' => 'Not logged in.']);

        if ((int) ($this->userModel->find($userId)['can_pay_with_income'] ?? 0) !== 1) {
            return $this->iaJson(['status' => 'error', 'message' => 'Pay with Income is not enabled for your account.']);
        }

        $saleId  = trim((string) $saleId);
        $pending = $this->paymentModel->getUserPendingPurchaseBySale($userId, $saleId);
        if (!$pending || !empty($pending['is_tds_residual'])) {
            return $this->iaJson(['status' => 'error', 'message' => 'No eligible pending balance for this sale.']);
        }
        $rows = $this->incomeModel->where('id_user', $userId)->where('status', 'available')
            ->orderBy('created_at', 'ASC')->findAll();
        $items = array_map(static function ($r) {
            $r = (array) $r; // IncomeModel returns objects
            return ['id' => (int) $r['id'], 'amount' => (float) $r['income_amount'], 'type' => $r['income_type'], 'date' => $r['created_at']];
        }, $rows);
        $lien = (float) ($this->userModel->find($userId)['commission_lien_balance'] ?? 0);

        return $this->iaJson([
            'status'          => 'success',
            'sale_id'         => $saleId,
            'balance'         => (float) $pending['balance'],
            'lien'            => $lien,
            'available_total' => array_sum(array_column($items, 'amount')),
            'incomes'         => $items,
        ]);
    }

    /** POST (user): create an income-adjustment request. */
    public function incomeAdjustRequest()
    {
        if (!$this->request->is('post')) return redirect()->to('/dashboard');
        $userId    = (int) session()->get('user_id');

        // Admin must enable "Pay with Income" per user.
        if ((int) ($this->userModel->find($userId)['can_pay_with_income'] ?? 0) !== 1) {
            $m = 'Pay with Income is not enabled for your account.';
            if ($this->request->isAJAX()) return $this->iaJson(['status' => 'error', 'message' => $m]);
            return redirect()->to('/dashboard')->with('error', $m);
        }

        // KYC gate: settling a purchase from income is a use of funds, so it's
        // blocked until identity KYC is verified (same lock as withdrawals).
        if (!\App\Services\KycService::isVerified($this->userModel->find($userId))) {
            $m = \App\Services\KycService::GATE_MESSAGE;
            if ($this->request->isAJAX()) return $this->iaJson(['status' => 'error', 'message' => $m]);
            return redirect()->to('/dashboard')->with('error', $m);
        }

        $saleId    = (string) $this->request->getPost('sale_id');
        $incomeIds = (array) $this->request->getPost('income_ids');
        try {
            $id = $this->iaCreateRequest($userId, $saleId, $incomeIds, 'user', $userId, null);
        } catch (\Throwable $e) {
            if ($this->request->isAJAX()) return $this->iaJson(['status' => 'error', 'message' => $e->getMessage()]);
            return redirect()->to('/dashboard')->with('error', $e->getMessage());
        }
        $msg = 'Your request to settle this payment from your income has been submitted for approval.';
        if ($this->request->isAJAX()) return $this->iaJson(['status' => 'success', 'id' => $id, 'message' => $msg]);
        return redirect()->to('/dashboard')->with('success', $msg);
    }

    /** POST (admin): approve a pending request. */
    public function incomeAdjustApprove()
    {
        if (!$this->iaIsAdmin()) return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Not authorised.']);
        try {
            $r = $this->iaApprove((int) $this->request->getPost('id'), (int) session()->get('user_id'));
        } catch (\Throwable $e) {
            return $this->iaJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        return $this->iaJson([
            'status'  => 'success',
            'message' => 'Approved. ₹' . number_format($r['amount'], 2) . ' of income applied — payment marked ' . $r['status'] . '.',
            'data'    => $r,
        ]);
    }

    /** POST (admin): reject a pending request (returns income to the user). */
    public function incomeAdjustReject()
    {
        if (!$this->iaIsAdmin()) return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Not authorised.']);
        $reason = trim((string) $this->request->getPost('reason'));
        try {
            $this->iaReject((int) $this->request->getPost('id'), (int) session()->get('user_id'), $reason !== '' ? $reason : 'Rejected by admin.');
        } catch (\Throwable $e) {
            return $this->iaJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        return $this->iaJson(['status' => 'success', 'message' => 'Request rejected; income returned to the user.']);
    }

    /** POST (admin): create + approve in one step on behalf of a user. */
    public function incomeAdjustAdminCreate()
    {
        if (!$this->iaIsAdmin()) return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Not authorised.']);
        $targetUserId = (int) $this->request->getPost('user_id');
        $saleId       = (string) $this->request->getPost('sale_id');
        $incomeIds    = (array) $this->request->getPost('income_ids');
        try {
            $adjId = $this->iaCreateRequest($targetUserId, $saleId, $incomeIds, 'admin', (int) session()->get('user_id'), 'Admin-initiated adjustment.');
            $r     = $this->iaApprove($adjId, (int) session()->get('user_id'));
        } catch (\Throwable $e) {
            return $this->iaJson(['status' => 'error', 'message' => $e->getMessage()]);
        }
        return $this->iaJson([
            'status'  => 'success',
            'message' => 'Adjustment applied: ₹' . number_format($r['amount'], 2) . ' of income — payment marked ' . $r['status'] . '.',
            'data'    => $r,
        ]);
    }

    /** GET (admin): a user's pending sales + available income (for the admin modal). */
    public function incomeAdjustUserData($userId = null)
    {
        if (!$this->iaIsAdmin()) return $this->response->setStatusCode(403)->setJSON(['status' => 'error', 'message' => 'Not authorised.']);
        $userId   = (int) $userId;
        $pendings = $this->paymentModel->getUserPendingPurchases($userId);
        $pendings = array_values(array_filter($pendings, static fn($p) => empty($p['is_tds_residual']) && (float) ($p['balance'] ?? 0) > 0));
        $sales    = array_map(static fn($p) => ['sale_id' => $p['sale_id'], 'balance' => (float) $p['balance'], 'plan' => $p['plan']], $pendings);
        $rows = $this->incomeModel->where('id_user', $userId)->where('status', 'available')
            ->orderBy('created_at', 'ASC')->findAll();
        $items = array_map(static function ($r) {
            $r = (array) $r; // IncomeModel returns objects
            return ['id' => (int) $r['id'], 'amount' => (float) $r['income_amount'], 'type' => $r['income_type'], 'date' => $r['created_at']];
        }, $rows);
        $lien = (float) ($this->userModel->find($userId)['commission_lien_balance'] ?? 0);

        return $this->iaJson([
            'status'          => 'success',
            'pendings'        => $sales,
            'incomes'         => $items,
            'lien'            => $lien,
            'available_total' => array_sum(array_column($items, 'amount')),
        ]);
    }

    /** GET (admin): the income-adjustment requests console. */
    public function incomeAdjustRequests()
    {
        if (!$this->iaIsAdmin()) return redirect()->to('/dashboard')->with('error', 'You are not authorised to view this page.');
        $scope     = new \App\Services\ProjectScopeService();
        $projectId = $scope->resolve();

        // income_adjustments carries project_id, but the query joined only
        // `users`, so the list merged every project with nothing to tell them
        // apart.
        $iaModel = new \App\Models\IncomeAdjustmentModel();
        $builder = $iaModel
            ->select('income_adjustments.*, u.first_name, u.last_name, u.email, u.ref_code, p.project_name')
            ->join('users u', 'u.id = income_adjustments.user_id', 'left')
            ->join('projects p', 'p.id = income_adjustments.project_id', 'left')
            ->orderBy('income_adjustments.id', 'DESC');

        if ($projectId !== null) {
            $builder->where('income_adjustments.project_id', $projectId);
        }

        return view('payments/income_adjustments', array_merge(
            ['title' => 'Income Adjustment Requests', 'rows' => $builder->findAll()],
            $scope->viewData()
        ));
    }

    // =========================================================================
    //  Late-payment penalties
    // =========================================================================
    //
    // Penalties are a SEPARATE PAYABLE — see PenaltyService for why they never
    // touch payments.balance (chiefly: a sponsor must not earn commission on a
    // downline's late fee).

    /**
     * Admin list of outstanding penalties, newest first.
     * Route (GET, admin/accounts):  payments/penalties
     */
    /**
     * Upcoming payments — the next slot of every open sale, most urgent first.
     *
     * Reads UpcomingPaymentService, the same source as the mobile API and
     * the daily reminder cron, so what staff see here is exactly what members
     * are shown and exactly what the cron will act on. Filters mirror the
     * API's: window, member type, plan, status.
     *
     * Route (GET): payments/upcoming
     */
    public function upcomingList()
    {
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A, self::ROLE_ACCOUNTS_B])) {
            return redirect()->to('/dashboard')->with('error', 'You are not authorised to view upcoming payments.');
        }

        $scope   = new \App\Services\ProjectScopeService();
        $project = $scope->resolve();

        $g = fn (string $k, $d = '') => trim((string) ($this->request->getGet($k) ?? $d));

        $days   = (int) $g('days', '30');
        if (!in_array($days, [7, 15, 30, 60, 90, 180, 365], true)) $days = 30;
        $type   = in_array(strtolower($g('type')), ['investor', 'broker'], true) ? strtolower($g('type')) : '';
        $plan   = in_array($g('plan'), ['part', 'full', '90day', 'emi', 'delayed'], true) ? $g('plan') : '';
        $status = in_array($g('status'), ['overdue', 'due_today', 'upcoming'], true) ? $g('status') : '';

        $svc  = new \App\Services\UpcomingPaymentService($this->paymentModel);
        $rows = $svc->slots([
            'days'       => $days,
            'project_id' => $project,
            'type'       => $type,
            'plan'       => $plan,
            'status'     => $status,
        ]);

        // Summary over the WINDOW (not the plan/status/type filter), so the
        // cards keep telling the whole story while the table is narrowed.
        $windowRows = ($type === '' && $plan === '' && $status === '')
            ? $rows
            : $svc->slots(['days' => $days, 'project_id' => $project]);

        return view('payments/upcoming', array_merge([
            'title'   => 'Upcoming payments',
            'rows'    => $rows,
            'summary' => $svc->summary($windowRows),
            'filters' => ['days' => $days, 'type' => $type, 'plan' => $plan, 'status' => $status],
        ], $scope->viewData()));
    }

    /**
     * Send one member a reminder for one slot, now.
     * Route (POST, AJAX): payments/upcoming/remind  { sale_id, user_id }
     */
    public function upcomingRemind()
    {
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A, self::ROLE_ACCOUNTS_B])) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Not authorised.', 'csrf' => $this->_pgCsrfData()]);
        }

        $saleId = trim((string) $this->request->getPost('sale_id'));
        $userId = (int) $this->request->getPost('user_id');
        if ($saleId === '' || $userId <= 0) {
            return $this->response->setJSON(['success' => false, 'message' => 'Missing sale or member.', 'csrf' => $this->_pgCsrfData()]);
        }

        // Re-derive the slot rather than trusting anything posted about it:
        // the amount and date in the reminder must be what is owed NOW.
        $slot = (new \App\Services\UpcomingPaymentService($this->paymentModel))->slotFor($userId, $saleId);
        if ($slot === null) {
            return $this->response->setJSON(['success' => false, 'message' => 'Nothing is due on this sale any more.', 'csrf' => $this->_pgCsrfData()]);
        }

        $r = (new \App\Services\PaymentNotifier())->reminder($slot, (int) session()->get('user_id'));

        // Say exactly which channels worked. "Sent" when the email did not go
        // would have the admin believing a member was told who was not.
        if (!$r['notified']) {
            $message = 'A reminder for this slot was already sent today.';
        } elseif ($r['emailed']) {
            $message = 'Reminder sent to ' . $slot['user_name'] . ' — in-app and by email to ' . $r['email'] . '.';
        } elseif ($r['email'] === '') {
            $message = 'In-app reminder sent to ' . $slot['user_name'] . '. No email address on file, so no email was sent.';
        } else {
            $message = 'In-app reminder sent to ' . $slot['user_name'] . ', but the email to ' . $r['email']
                     . ' was not delivered. See the activity log for the mail server\'s reason.';
        }

        return $this->response->setJSON([
            'success'  => true,
            'sent'     => $r['notified'],
            'notified' => $r['notified'],
            'emailed'  => $r['emailed'],
            'email'    => $r['email'],
            'message'  => $message,
            'csrf'     => $this->_pgCsrfData(),
        ]);
    }

    public function penaltiesList()
    {
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A, self::ROLE_ACCOUNTS_B])) {
            return redirect()->to('/dashboard')->with('error', 'You are not authorised to view penalties.');
        }

        $scope   = new \App\Services\ProjectScopeService();
        $project = $scope->resolve();

        $db = \Config\Database::connect();
        $q  = $db->table('payment_penalties pp')
            ->select("pp.sale_id, pp.id_user, pp.project_id, pp.plan,
                      MIN(pp.accrual_date) AS first_charge,
                      MAX(pp.accrual_date) AS last_charge,
                      MAX(pp.days_overdue) AS days_overdue,
                      MAX(pp.base_amount)  AS base_amount,
                      COUNT(*)             AS days_charged,
                      SUM(pp.penalty_amount) AS charged,
                      SUM(pp.waived_amount)  AS waived,
                      SUM(pp.paid_amount)    AS paid,
                      SUM(pp.penalty_amount - pp.waived_amount - pp.paid_amount) AS outstanding,
                      TRIM(CONCAT(COALESCE(u.first_name,''),' ',COALESCE(u.last_name,''))) AS member,
                      u.ref_code, pr.project_name")
            ->join('users u', 'u.id = pp.id_user', 'left')
            ->join('projects pr', 'pr.id = pp.project_id', 'left')
            ->groupBy('pp.sale_id');

        if ($project) {
            $q->where('pp.project_id', $project);
        }

        $rows = $q->orderBy('outstanding', 'DESC')->get()->getResultArray();

        return view('payments/penalties', array_merge([
            'title'   => 'Late-payment penalties',
            'rows'    => $rows,
            'svc'     => new \App\Services\PenaltyService(),
        ], $scope->viewData()));
    }

    /**
     * Every accrual row for one sale — the audit trail behind a waiver.
     * Route (GET, AJAX):  payments/penalties/ledger/(:segment)
     */
    public function penaltyLedger(string $saleId = '')
    {
        if (!$this->roleAllowed([self::ROLE_ADMIN, self::ROLE_ACCOUNTS_A, self::ROLE_ACCOUNTS_B])) {
            return $this->response->setStatusCode(403)->setJSON(['success' => false, 'message' => 'Unauthorized.']);
        }
        $saleId = trim(urldecode($saleId));
        if ($saleId === '') {
            return $this->response->setJSON(['success' => false, 'message' => 'Missing sale id.']);
        }

        $svc = new \App\Services\PenaltyService();
        return $this->response->setJSON([
            'success'     => true,
            'sale_id'     => $saleId,
            'outstanding' => $svc->outstandingFor($saleId),
            'rows'        => $svc->ledgerFor($saleId),
        ]);
    }

    /**
     * Waive a sale's penalties, in part or in full.
     *
     * The owner's rule: the admin may forgive some or all of it when the member
     * settles. FULL ADMIN ONLY — accounts staff can see penalties but writing
     * off money owed is not theirs to do.
     *
     * Nothing is deleted. Each row keeps who waived it, when and why, so the
     * charge and its forgiveness remain separate facts.
     *
     * Route (POST, admin):  payments/penalties/waive
     */
    public function penaltyWaive()
    {
        if (!$this->request->is('post')) {
            return redirect()->back()->with('error', 'Invalid request method.');
        }
        if (!$this->roleAllowed([self::ROLE_ADMIN])) {
            return redirect()->back()->with('error', 'Only a full administrator can waive a penalty.');
        }

        $saleId = trim((string) $this->request->getPost('sale_id'));
        $reason = trim((string) $this->request->getPost('reason'));
        $mode   = (string) $this->request->getPost('mode');           // 'full' | 'partial'
        $amount = $this->request->getPost('amount');

        if ($saleId === '') {
            return redirect()->back()->with('error', 'Missing sale id.');
        }
        if ($reason === '') {
            // A write-off with no stated reason is not auditable.
            return redirect()->back()->with('error', 'Please give a reason for the waiver.');
        }

        $svc         = new \App\Services\PenaltyService();
        $outstanding = $svc->outstandingFor($saleId);
        if ($outstanding <= 0) {
            return redirect()->back()->with('error', 'There is no outstanding penalty on ' . esc($saleId) . '.');
        }

        $waiveAmount = null;                                          // null = everything
        if ($mode === 'partial') {
            $waiveAmount = (float) $amount;
            if ($waiveAmount <= 0) {
                return redirect()->back()->with('error', 'Enter an amount greater than zero to waive.');
            }
            if ($waiveAmount > $outstanding + 0.01) {
                return redirect()->back()->with('error',
                    'You cannot waive more than the ₹' . number_format($outstanding, 2) . ' outstanding.');
            }
        }

        $res = $svc->waive($saleId, (int) session()->get('user_id'), $waiveAmount, $reason);

        log_message('info', '[Penalty] ' . session()->get('user_id') . ' waived ₹'
            . $res['waived'] . ' on ' . $saleId . ' across ' . $res['rows'] . ' row(s): ' . $reason);

        return redirect()->back()->with('success',
            'Waived ₹' . number_format($res['waived'], 2) . ' of penalty on ' . esc($saleId)
            . ' (' . $res['rows'] . ' day' . ($res['rows'] === 1 ? '' : 's') . '). '
            . 'Remaining: ₹' . number_format($svc->outstandingFor($saleId), 2) . '.');
    }

}
