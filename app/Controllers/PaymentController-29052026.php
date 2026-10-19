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
     * Creates a new payment record with an auto-incrementing sale_id.
     * * This method contains the core logic for generating the unique ID.
     */
    public function createPayment() 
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
            
            //Check if Broker or Investor
            //In case it is Investor or Upgrade to Investor
            $boi = $post['brokerorinvestor'];
            $project_id = (int)$post['project_id'];

            // ── Gate: pending-payment block ───────────────────────────────────
            // Same rule as initiateGatewayPayment: if the user has unpaid
            // balance from a previous purchase and setting=1, block this new
            // purchase. Broker registration payments are exempt.
            // No flash data — dashboard's pending-payment widget already shows
            // the prominent Pay Now message. Flash data leaks into other UIs
            // (e.g. the Withdrawal modal) that render session flashes globally.
            $isRegistrationPayment = ($boi === 'Broker' && !empty($post['is_registration']));
            if (!$isRegistrationPayment) {
                $blockRow = \Config\Database::connect()->table('settings')
                    ->where('key', 'purchase_with_pending_payment')
                    ->get()->getRowArray();
                if ($blockRow && (string)$blockRow['value'] === '1') {
                    $pending = $this->paymentModel->getUserPendingPurchase((int)$userid);
                    if ($pending && (float)$pending['balance'] > 0) {
                        return redirect()->to(site_url('dashboard?pending=1'));
                    }
                }
            }

            //check if 'is_processing_payment' in project table is 0. Proceed for payment, other wise wait for it to reset to zero
            $ipp = $this->projectModel->getIsProcessingPayment($project_id);
            
            // if ($ipp['is_processing_payment'] == '0'){
                //Set is_processing_payment to 1 and Process payment
                $prdata = [
                    'is_processing_payment' => '1'
                ];
                $set_processing_payment = $this->projectModel->update($project_id, $prdata);
                
                if ($boi == 'Investor'){
                    //Get Latest Project unit cose
                    $projectData = $this->getCurrentUnitCost($project_id);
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
                        $projectInfo = $this->getCurrentUnitCost($project_id);
                        if ($projectInfo) {
                            // Sold-out / not enough inventory left
                            if ((int)$projectInfo['units_left_total'] < $soldUnits) {
                                // Reset is_processing_payment before bailing
                                $this->projectModel->update($project_id, ['is_processing_payment' => '0']);
                                $this->session->setFlashdata('error',
                                    'Only ' . $projectInfo['units_left_total'] . ' unit(s) are available now. Your payment was not recorded — please refresh the purchase page and try again.'
                                );
                                return redirect()->to('payments/acknowledge');
                            }

                            $serverUnitCost = (float)$projectInfo['current_value_raw'];
                            $tolerance      = 1.00;   // ₹1 per-unit tolerance

                            if (abs($serverUnitCost - $perUnitCost) > $tolerance) {
                                // Reset is_processing_payment before bailing
                                $this->projectModel->update($project_id, ['is_processing_payment' => '0']);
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
                $roi_percent         = isset($post['roi_percent'])         ? (float)$post['roi_percent']        : 0.0;
                $roi_discount_amount = isset($post['roi_discount_amount']) ? (float)$post['roi_discount_amount'] : 0.0;

                // Server-side guard: recalculate the RoI discount from DB if a code was provided.
                // Per-plan ROI multipliers are honoured: the effective % is
                //   headline % × multiplier_for_plan
                // (e.g. 18% ROI on Company Instl. with multiplier 0.6667 = 12%).
                if (!empty($roi_code)) {
                    $roiRecord = $this->roiCodeModel->where('code', strtoupper($roi_code))
                                                    ->where('is_active', 1)
                                                    ->first();
                    if ($roiRecord) {
                        // Derive plan from POST. Manual Bank/UPI path doesn't
                        // always send `plan` explicitly; fall back via payment_method.
                        $planForRoi = strtolower((string)($post['plan'] ?? ''));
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

                $is_coupon   = $post['is_coupon'];
                $coupon      = $post['transid'];
                $couponAmt   = (float)($post['coupon_applied_amount'] ?? 0);

                // CouponCode is only the payment method when the Credit Note
                // fully covers the amount paid — partial coupon keeps the real method.
                if ($is_coupon == '1' && $couponAmt >= $pamt) {
                    $paymentmethod = 'CouponCode';
                } else {
                    $paymentmethod = $post['paymentMethod'];
                }

                // Net (billed) = Gross − ROI − Coupon. Clamp non-negative.
                $netBilled = max(0, $bamt - $roi_discount_amount - $couponAmt);

                // TDS = 1% of Net Billed. Informational only — NOT deducted from
                // balance or amount_paid. The user pays this separately to the
                // tax authority and informs the company via the dashboard.
                $isFirstTimeBroker = ($boi === 'Broker' && $bamt == 8100);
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
                if (!in_array($planForRow, ['part', '90day', 'emi', 'broker'], true)) {
                    $pmLow = strtolower((string)$paymentmethod);
                    if (str_contains($pmLow, '90 days plan'))                                       $planForRow = '90day';
                    else if (str_contains($pmLow, 'company emi') || str_contains($pmLow, 'company instl')) $planForRow = 'emi';
                    else                                                                            $planForRow = 'part';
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
                    'broker' => (string)($post['notes'] ?? 'Broker Registration'),
                ];
                $planNote = $planNoteMap[$planForRow] ?? ('Initial payment via ' . $paymentmethod);
                 
                // Prepare data for the model.
                //   amount_billed → $netBilled (= Gross − ROI − Coupon, the "Net Investment")
                //   roi_discount_amount / coupon_applied_amount → audit references
                //   plan         → primary source of truth for the user's chosen plan
                //   notes        → secondary (human-readable + back-compat detection)
                $data = [
                    'id_user'                   => $userid,
                    'project_id'                => $post['project_id'],
                    'transaction_id'            => $post['transid'],
                    'amount_billed'             => $netBilled,
                    'tds_percentage'            => $tds_percentage,
                    'tds_amount'                => $tds_amount,
                    'amount_paid'               => $pamt,
                    'sold_units'                => $post['sold_units'],
                    'balance'                   => $calculated_balance,
                    'payment_method'            => $paymentmethod,
                    'plan'                      => $planName,                           //$planForRow,
                    'broker_investor'           => $post['brokerorinvestor'],
                    'sponsor_id'                => $post['sponsor'],
                    'payment_date'              => $datetime,
                    'notes'                     => $planNote,
                    'is_coupon'                 => $is_coupon,
                    'coupon_applied_amount'     => $post['coupon_applied_amount'],
                    'roi_code'                  => $roi_code,
                    'roi_percent'               => $roi_percent,
                    'roi_discount_amount'       => $roi_discount_amount,
                ];

                // Fetch the last record to determine the next sale_id
                $lastRecord = $this->paymentModel
                    ->orderBy('id', 'DESC')
                    ->first();

                $nextSaleId = 'GSIPL-A00001'; // Default starting value

                if ($lastRecord) {
                    // Get the last generated sale_id
                    $lastSaleId = $lastRecord['sale_id'];

                    // Extract the letter and numeric parts
                    // Assumes the format is always 'GSIPL-XNNNNN'
                    $parts = explode('-', $lastSaleId);
                    $letterPart = substr($parts[1], 0, 1);
                    $numericPart = intval(substr($parts[1], 1));

                    // Check if the numeric part needs to be incremented or reset
                    if ($numericPart >= 99999) {
                        // If max numeric value is reached, increment the letter
                        $nextLetter = chr(ord($letterPart) + 1);
                        $nextNumericPart = 1;
                        $nextSaleId = sprintf('GSIPL-%s%05d', $nextLetter, $nextNumericPart);
                    } else {
                        // Otherwise, just increment the numeric part
                        $nextNumericPart = $numericPart + 1;
                        $nextSaleId = sprintf('GSIPL-%s%05d', $letterPart, $nextNumericPart);
                    }
                }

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

                if ($is_coupon == '1'){                 //If Coupon is Applied, No Transaction receipt Image is uploaded.
                    if (! $this->validate($validRules)) {
                        // If validation fails, redirect back with input and errors
                        return redirect()->back()->withInput()->with('validation', $this->validator);
                    } else {
                        $data['payment_pic'] = 'uploads/receipt_123.jpg';
                    }
                    
                }else {
                    if (! $this->validate($validationRules)) {
                        // If validation fails, redirect back with input and errors
                        return redirect()->back()->withInput()->with('validation', $this->validator);
                    } else {
                        $path = 'public/uploads/';
                        $pathRet = ''; $pathServer = '';
                        if(strtolower(PHP_OS) == 'linux'){
                            $pathServer = $path;
                        }else{
                            $pathServer = str_replace('/','\\',$path);
                        }
                        // --- Step 2: Image Upload ---
                        // Check if the file is valid and has not been moved
                        if ($file->isValid() && ! $file->hasMoved()) {
                            
                            // Generate a random name for the file to prevent conflicts
                            $newName = $file->getRandomName();
                            
                            // Move the file to the public/uploads directory
                            // Note: The 'public/uploads' directory must exist and be writable!
                            // $file->move(ROOTPATH . 'public/uploads', $newName);  
                            $file->move($pathServer, $newName);  

                            // Storing with 'public/uploads/...' ensures compatibility with the Live environment.
                            // The frontend handles Local environment URL resolution dynamically.
                            $data['payment_pic'] = 'public/uploads/' . $newName;
                        }
                    }
                }

                

                // Add the generated sale_id to the payment data
                $data['sale_id'] = $nextSaleId;
                
                // Insert the data into the database
                if ($this->paymentModel->insert($data)){                                //INSET Payment Data to Payment Table
                    //MArk user as Investor if $post['upgradeToInvestor'] == '1'
                    if ( $post['upgradeToInvestor'] == '1') {
                        // Broker → Investor upgrade purchase. This is NOT the
                        // user's first payment (they already paid the broker
                        // registration fee), so DON'T reset verified to '11'.
                        // resolveVerifiedAfterPayment keeps an already-verified
                        // (3) user at 3; only a pre-payment user would move to 11.
                        $verifiedVal = $this->resolveVerifiedAfterPayment((int)$userid);
                        $udata = [
                        'broker_investor'     => 'Investor',
                        'upgraded_from_broker'=> 1,
                        'verified'            => $verifiedVal
                        ];
                        $this->userModel->update($userid, $udata);
                        $this->session->set('verified', $verifiedVal);
                        $this->session->set('broker_investor', 'Investor');
                    }else if ( $post['apinv'] == '0') {
                        $verifiedVal = $this->resolveVerifiedAfterPayment((int)$userid);
                        $udata = [
                        'verified' => $verifiedVal       //First payment → 11; later → unchanged
                        ];
                        $this->userModel->update($userid, $udata);
                        $this->session->set('verified', $verifiedVal);
                    }
                    
                    //Update Coupon Usage
                    if ($is_coupon == '1'){
                        $updateSuccess = $this->couponModel->incrementUsage($coupon);     //Update using Coupon Code
                    }
                    //Set is_processing_payment back to 0
                    $prdata = [
                        'is_processing_payment' => '0'
                    ];
                    $set_processing_payment = $this->projectModel->update($project_id, $prdata);   

                    //Send payment under verification acknowledgement to the user
                    // 2. Send the verification email
                    $emailService = new \App\Services\EmailService();
                    $emailService->sendPaymentAckEmail(
                        $user['email'], 
                        $coupon,                   //Basically Transaction ID
                        $bamt,
                        $pamt,
                        $paymentmethod,
                        $user['first_name'].' '.$user['last_name']
                    ); 
                    
                    //Show Success message in FlastData. redirect to payment acknowledgement screen.
                    $this->session->setFlashdata('success', 'Congratulations for becoming a member of our growing community. Your Payment is under verification.<br>An acknowledgement will be sent via email once the payment is verified by our accounts team. <br> Once Verified, you are required to <b>complete your Profile and KYC Document Upload to proceed with Registry Process</b>.');
                    // Redirect to a success page or project list
                    return redirect()->to('payments/acknowledge');
                }else{
                    //Its BROKER - Show Success message in FlastData. redirect to payment acknowledgement screen.
                    $this->session->setFlashdata('success', 'Congratulations for becoming a Member of our growing community. Your Payment is under verification.<br>An acknowledgement will be sent via email once the payment is verified by our accounts team');
                    // Redirect to a success page or project list
                    return redirect()->to('payments/acknowledge');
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
            $this->session->setFlashdata('error', 'ERROR P02: Some Error while uploading payment.<br/>Kindly try again after some time.<br/>In case of repeated failure, contact at <b>support@gsiplgroup.com</b> with your user details, payment data and screenshots.');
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
    public function getCurrentUnitCost($project_id)
    {
        $project = $this->projectModel->where('id', $project_id)->first();
        if (!$project) {
            return null;
        }

        $totalUnits = (int) $project['total_units'];
        $basePrice  = (float) $project['unit_base_price'];

        // ── 1. Effective sold count (Approved + New) ──────────────────────────
        // `units_sold` already represents Approved payments. Add the in-queue
        // (status='New') payments so pricing reflects committed inventory.
        $approvedSold = (int) $project['units_sold'];

        $db = \Config\Database::connect();
        $newRow = $db->table('payments')
            ->selectSum('sold_units', 'newSold')
            ->where('project_id', $project_id)
            ->where('status', 'New')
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

    public function paymentReceived() {

        $payments = $this->paymentModel->findAllNewPayments();
        // var_dump($payments);exit();

        $data = [
            'title' => 'User Wise Received Payments Details',
            'payments' => $payments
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

        $payments = $this->paymentModel->findAllPayments();
        // var_dump($payments);exit();

        $data = [
            'title' => 'User Wise Received Payments Details',
            'payments' => $payments
        ];

        return view('payments/receivedhistory', $data);
    }

    public function paymentRejectHistory() {

        $payments = $this->paymentModel->findAllRejectPayments();
        // var_dump($payments);exit();

        $data = [
            'title' => 'User Wise Reject Payments Details',
            'payments' => $payments
        ];

        return view('payments/rejecthistory', $data);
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

        $utype = esc(session()->get('role_name'));
        if ($utype == 'Admin'){
            $getAllPayDetails = $this->paymentModel->findAllPayments();
        } else if ($utype == 'User'){
            $userid = esc(session()->get('role_name'));
            $getAllPayDetails = $this->paymentModel->findAllUserPayments($userid);
        }

        $data = [
            'title' => 'User Wise Payments History',
            'payments' => $getAllPayDetails
        ];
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
     * @param string $key Numeric id (e.g. "55") or sale_id (e.g. "GSIPL-A00039")
     */
    public function getPaymentDetails($key)
    {
        $data = [];
        $bi   = ['bi' => ''];

        // Branch on key type. ctype_digit catches the row-id case without
        // catching sale_ids like "GSIPL-A00039" (those contain letters/dash).
        if (ctype_digit((string)$key)) {
            // ── ID-based lookup: fetch the exact row the grid clicked on ──
            $db  = \Config\Database::connect();
            $row = $db->table('payments')
                      ->select('payments.*, users.first_name, users.last_name, users.broker_investor as broinv, projects.project_name, projects.id as pid')
                      ->join('users',    'payments.id_user = users.id')
                      ->join('projects', 'payments.project_id = projects.id')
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

        $rdata = [
            'response' => $data,
            'bi' => $bi
        ];

        // return data as json
        return json_encode($rdata);
    }

    /**
     * Get sponsor's rank value so the direct income can be added to his account
     * Check if Admin, then value is 13.5%
     */
    public function getSponsorValue($sponsor_id = null, $project_id=null) 
    {
        $retValue = '0';
        $user = $this->userModel->where('ref_code', $sponsor_id)->first();
        

        if ($user['role_id'] == "1") {  //if the sponsor is Admin
            //get projectId for the 1st created project AS THE PERCENTAGE WILL REMAIN HE SAME
            $proj = $this->projectModel->orderBy('id', 'ASC')->first();
            $project_id = $proj['id'];
        }

        $rank = $user['rank_id'];
        $value = $this->rankModel->where('rank_id', $rank)->where('project_id', $project_id)->first();
       
        $retValue = $value->rank_value;
        
        return $retValue;
    }

    /**
     * Mark a payment as Verified
     * Get sponsor's rank value so the direct income can be added to his account
     */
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
            $payUserId = $pay['id_user'];
            $sponsor_id = $pay['sponsor_id'];
            $is_coupon = $pay['is_coupon'];
            $payment_method = $pay['payment_method'];


            $rank_value = $this->getSponsorValue($sponsor_id,  $pid);      //Get Rank_Value of the Sponsor at the time of payment verification
            $direct = (float)$pay['amount_paid'] * ($rank_value / 100);
            $data = [
                'status'   => 'Approved',
            ];

            // Update the data into the database
            if ($this->paymentModel->update($id, $data)){
                if ($units != '0'){     //IF The Payment is for Unit Purchase, Increment Sold Unit Count
                    $proj = $this->projectModel->where('id', $pid)->first();
                    $curr_units = $units + $proj['units_sold'];
                    $pdata = ['units_sold' => $curr_units];
                    $this->projectModel->update($proj['id'], $pdata);
                    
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

                    // If the user is a Broker and has purchased units, upgrade them to Investor. Also change in the payment record.
                    if ($user['broker_investor'] == 'Broker') {
                        $pudata['broker_investor'] = 'Investor';
                        $this->paymentModel->update($id, $pudata);
                        
                        //If Broker User, Update User From Broker to Investor 
                        $uudata['broker_investor'] = 'Investor';
                        $this->userModel->update($payUserId, $uudata);
                    }

                } 

                //Get paying User's ID. //Add Total_purchase amount for the paying user & Mark Him / Her VERIFIED
                
                $user = $this->userModel->select('total_purchase_value')->where('id', $payUserId)->first();
                $total_purchase = (float)$user['total_purchase_value'] + (float)$pay['amount_paid'];
                $tdata = [
                    'total_purchase_value' => $total_purchase,
                    'verified' => '3'
                ];
                $usrUpd = $this->userModel->update($payUserId, $tdata);
                
                //If is_coupon == 1, Coupon Code Applied
                if (($payment_method == "Bank Transfer") || ($payment_method == "UPI") || ($payment_method == "CouponCode") || ($payment_method == "Payment Gateway")) {     //Change this CouponCode to OTher Payment Mode once full payment is adjusted against the Coupon payment.
                    //Get Sponsor's UserID 
                    $user = $this->userModel->where('ref_code', $pay['sponsor_id'])->first();        
                    //Update Income Table with DIRECT INCOME for Sponsor
                    $incomedata = [
                        'id_user' => $user['id'],
                        'project_id' => $pid,
                        'payment_id' => $id,
                        'income_type' => 'direct',
                        'income_details' => json_encode([
                            'payment_id' => $id,
                            'source_user_id' => $pay['id_user'],
                            'rank_differential' => $rank_value . '%'
                        ]),
                        'income_amount' => $direct,
                        'status' => 'available'
                    ];

                    if ($this->incomeModel->save($incomedata)) {
                        //update TOTAL INCOME for the user in users table
                        $udata = [
                            'total_income' => (float)$user['total_income'] + $direct
                        ];
                        $total_user_income = $this->userModel->update($user['id'], $udata);

                        //CAlculate and Add PassUP Bonus to all Upline Users
                        if ($this->paymentModel->calculatePassUpBonus($id)) {
                            //Generate Team Total
                            $res = $this->generateUserTeamTotal($payUserId);

                            //RANK Upgrade process to run every night at 0000 hours via cUrl
                            //$this->rankService->checkAndUpgradeUserRank($user['id']); //ACTIVATE for auto rank upgrade if income conditions are satisfied.

                            $this->session->setFlashdata('success', 'Payment marked Verified.');
                            return redirect()->to('payments/received');
                        }
                        
                    }
                }
                
            };

            $this->session->setFlashdata('error', 'Some Error while updating payment. Try again later!.');

            return redirect()->to('payments/received');
        }
    }

    /**
     * Generate User's Team Total when a payment is verified.
     */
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
                'status'   => 'Rejected',
                'verified' => '12'
            ];            
            
            // Update the data into the database
            if ($this->paymentModel->update($id, $data)){
                $this->session->setFlashdata('success', 'Payment marked Verified.');
                return redirect()->to('payments/received');
            } else {
                $this->session->setFlashdata('error', 'Payment Rejection Failed. Try Again Later!.');
                return redirect()->to('payments/received');
            }
        }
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

        // 3. Database Lookup (Find the coupon)
        $coupon = $this->couponModel->where('code', strtoupper($couponCode))->first();

        if (!$coupon) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'The coupon code **' . esc($couponCode) . '** is invalid or does not exist.',
                'csrf' => $csrf_data // NEW: Always include the token data
            ]);
        }

        // --- 4. Business Logic Checks ---

        // Check 4a: Is Active?
        if (!$coupon['is_active']) {
            return $this->response->setJSON(['success' => false, 'message' => 'This coupon is currently inactive.', 'csrf' => $csrf_data]);
        }

        // Check 4b: Has Expired?
        if ($coupon['expires_at'] && Time::parse($coupon['expires_at'])->isBefore(Time::now())) {
            return $this->response->setJSON(['success' => false, 'message' => 'This coupon has expired.', 'csrf' => $csrf_data]);
        }

        // Check 4c: Usage Limit Met?
        if ($coupon['usage_limit'] > 0 && $coupon['times_used'] >= $coupon['usage_limit']) {
            return $this->response->setJSON(['success' => false, 'message' => 'This coupon has reached its maximum usage limit.', 'csrf' => $csrf_data]);
        }

        // Check 4d: Minimum Purchase Met?
        if ($currentCartTotal < $coupon['min_purchase']) {
            return $this->response->setJSON([
                'success' => false, 
                'message' => "Minimum purchase of **₹" . number_format($coupon['min_purchase'], 2) . "** is required to use this coupon. Your current total is ₹" . number_format($currentCartTotal, 2) . ".", 
                'csrf' => $csrf_data
            ]);
        }


        // --- 5. Calculate Discount ---
        $discountAmount = 0.00;
        $couponValue = (float)$coupon['value'];
        
        if ($coupon['type'] === 'percent') {
            // Apply percentage discount (cap at 100%)
            $discountRate = min(1.00, $couponValue / 100);
            $discountAmount = $currentCartTotal * $discountRate;
        } else { // 'fixed'
            // Apply fixed amount (cap discount at the cart total)
            $discountAmount = min($currentCartTotal, $couponValue);
        }

        $newTotal = $currentCartTotal - $discountAmount;


        // --- 6. Return Success Response ---
        
        // NOTE: In a production environment, you would log this application 
        // in the session and update the database (increment times_used) only AFTER payment confirmation.
        // --- Add CSRF Token update ---
        

        // // CORRECTED METHODS:
        // $csrf_data = [
        //     // Use the correct method to get the token name (usually csrf_test_name)
        //     'csrf_token_name' => $security->getTokenName(), 
        //     // Use the correct method to get the new hash
        //     'csrf_hash' => $security->getHash(),
        // ];
        // --- End CSRF Token update ---

        // Return SUCCESS
        return $this->response->setJSON([
            'success' => true,
            'message' => "Coupon **" . esc($coupon['code']) . "** applied successfully! You saved.",
            'new_total' => number_format($newTotal, 2),
            'discount_amount' => number_format($discountAmount, 2),
            'coupon_id' => $coupon['id'], 
            // NEW: Include the updated CSRF data in the response
            'csrf' => $csrf_data 
        ]);
        // return $this->response->setJSON([
        //     'success' => true,
        //     'message' => "Coupon **" . esc($coupon['code']) . "** applied successfully! You saved.",
        //     'new_total' => number_format($newTotal, 2),
        //     'discount_amount' => number_format($discountAmount, 2),
        //     'coupon_id' => $coupon['id'], // Helpful for backend tracking
        // ]);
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

        // Fetch the user's profile completion flag — drives the auto-redirect.
        $profileComplete = true;
        if ($userId > 0) {
            $u = $this->userModel->select('profile_upd, first_name, last_name')->find($userId);
            if ($u) {
                $profileComplete = (int)($u['profile_upd'] ?? 0) === 1;
            }
        }

        $data = [
            'title'           => 'Payment Acknowledgement',
            'latestPayment'   => $latestPayment,
            'profileComplete' => $profileComplete,
            'profileUrl'      => site_url('profile'),
        ];

        return view('properties/acknowledge', $data);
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
        $message .= "If you have any questions or believe this was a mistake, please contact our support team at <strong>support@gsiplgroup.com</strong>.<br><br>";
        $message .= "Thank you,<br><strong>GSIPL Accounts Team</strong>";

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

        // Fetch the most recent rejected payment for the logged-in user
        $payment = $this->paymentModel->where('id_user', $userId)
                                      ->where('status', 'Rejected')
                                      ->orderBy('id', 'DESC')
                                      ->first();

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
            'payment_pic'    => 'uploaded[payment_pic]|max_size[payment_pic,2048]|ext_in[payment_pic,png,jpg,jpeg,pdf]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $existingNotes = !empty($payment['notes']) ? $payment['notes'] . "\n" : '';
        $newNote = "[" . date('Y-m-d H:i:s') . "] Payment details re-submitted by user. Previous rejection reason: " . $payment['rejection_reason'];

        // Prepare the updated data array
        // We do NOT update amount_paid here to prevent user tampering since it's readonly
        $updateData = [
            'payment_method'   => $this->request->getPost('payment_method'),
            'transaction_id'   => $this->request->getPost('transaction_id'),
            'payment_date'     => $this->request->getPost('payment_date'),
            'status'           => 'New', // Reset status to "New" so it shows up in Admin's queue
            'rejection_reason' => null,   // Clear the previous rejection reason
            'notes'            => $existingNotes . $newNote // Keep track of this activity
        ];

        // Handle the file upload
        $file = $this->request->getFile('payment_pic');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            
            // Adjust the move path according to your existing structure.
            // Based on your DB, you may have it saving to 'public/uploads'
            $file->move(FCPATH . 'uploads', $newName);
            
            $updateData['payment_pic'] = 'public/uploads/' . $newName;
        }

        // Update the payment record
        $this->paymentModel->update($paymentId, $updateData);

        // Update the user's verified status back to "11" (Verification Pending)
        $this->userModel->update($userId, ['verified' => 11]);
        
        // Update the active session status so they aren't trapped in the rejection screen
        session()->set('verified', 11);

        return redirect()->to('/dashboard')->with('success', 'Your payment details have been re-submitted and are pending verification.');
    }

    // =========================================================================
    // RoI Code CRUD
    // =========================================================================

    /**
     * List all RoI Codes — GET /payments/roi-codes
     */
    public function roiCodesList()
    {
        $roiCodes = $this->roiCodeModel->orderBy('id', 'DESC')->findAll();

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

        $data = [
            'title'          => 'RoI Codes Management',
            'roiCodes'       => $roiCodes,
            'uniquePercents' => $uniquePercents,
            'stats'          => [
                'total'      => $total,
                'active'     => $active,
                'expired'    => $expired,
                'total_uses' => $totalUses,
            ],
        ];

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
            'title'  => 'New RoI Code',
            'errors' => session()->getFlashdata('errors') ?? [],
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
            'title'  => 'Edit RoI Code — ' . esc($roi['code']),
            'roi'    => $roi,
            'errors' => session()->getFlashdata('errors') ?? [],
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

        // 5. Business logic checks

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
                ]);
            }

            // ── Credentials ───────────────────────────────────────────────────────
            $keyId     = env('RAZORPAY_KEY_ID',     'rzp_test_XXXXXXXXXXXXXX');
            $keySecret = env('RAZORPAY_KEY_SECRET', 'YOUR_TEST_SECRET');
            $apiBase   = env('RAZORPAY_API_BASE',   'https://api.razorpay.com/v1');

            // ── Session / POST data ───────────────────────────────────────────────
            $userid = esc(session()->get('user_id'));
            $this->_rzpLog('Step 1: session userid=' . var_export($userid, true));

            if (empty($userid)) {
                $this->_rzpLog('FATAL: Session has no user_id — user not logged in or session expired.');
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Your session has expired. Please log in again.',
                    'debug'   => 'Session has no user_id',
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
                    'debug'   => 'userModel->find returned null for userid=' . $userid,
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $post   = $this->request->getPost();
            $this->_rzpLog('Step 3: POST keys=' . implode(',', array_keys($post)));

            $amount         = (int)($post['amount']           ?? 0);
            $soldUnits      = (int)($post['sold_units']       ?? 0);
            $projectId      = (int)($post['project_id']       ?? 1);
            $isRegistration = (bool)($post['is_registration'] ?? false);

            $this->_rzpLog('Step 4: parsed amount=' . $amount . ' soldUnits=' . $soldUnits
                . ' projectId=' . $projectId . ' isReg=' . ($isRegistration ? 'yes' : 'no'));

            // ── Gate: pending-payment block ───────────────────────────────────────
            // If `purchase_with_pending_payment` setting is '1' and this user
            // already has an unpaid balance from a previous purchase, refuse to
            // start a new one. (Registration payments are a separate flow and
            // not subject to this rule.)
            if (!$isRegistration) {
                $blockRow = \Config\Database::connect()->table('settings')
                    ->where('key', 'purchase_with_pending_payment')
                    ->get()->getRowArray();
                if ($blockRow && (string)$blockRow['value'] === '1') {
                    $pending = $this->paymentModel->getUserPendingPurchase((int)$userid);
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
                    'debug'   => 'Server received amount=' . $amount,
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // ── Server-side TDS + discount calculation (mirrors createPayment) ────
            // We compute everything from inputs the client cannot manipulate
            // (qty + roi_code + coupon_amount), then verify that what the
            // client sent as `amount` (the net payable) matches what we
            // computed. The gateway gets the SERVER-computed net, not the
            // client's value.
            $boi = $post['brokerorinvestor'] ?? 'Investor';

            $roi_code            = trim($post['roi_code'] ?? '');
            $roi_percent         = 0.0;
            $roi_discount_amount = 0.0;

            // ── Tier-aware authoritative GROSS amount ─────────────────────────
            // For non-registration purchases, the gross is qty × current unit
            // cost from the live tier logic. We never trust the client's
            // amount for the gross value.
            $authoritativeGross = $amount;   // default to client's value (registration etc.)
            $serverUnitCost     = 0.0;

            // ── Broker registration: server-authoritative net amount ──────────
            // For registration, gross is the fixed ₹5,100 broker fee. Coupon
            // is capped at ₹5,000 (so user always pays at least ₹100). Recompute
            // the net here to defeat client tampering on the `amount` field.
            if ($isRegistration) {
                $BROKER_REG_FEE        = $this->getBrokerRegFee();
                // Coupon is capped so the user always pays at least ₹100.
                // Derived from the fee rather than hardcoded, so it tracks
                // any future fee change automatically.
                $BROKER_REG_MAX_COUPON = max(0, $BROKER_REG_FEE - 100);
                $authoritativeGross    = $BROKER_REG_FEE;
                $cappedCoupon          = min((float)$coupon_amount, (float)$BROKER_REG_MAX_COUPON);
                $coupon_amount         = $cappedCoupon;   // overwrite for downstream calc
                $expectedNet           = max(100, $BROKER_REG_FEE - (int)$cappedCoupon);
                if ((int)$amount !== (int)$expectedNet) {
                    $this->_rzpLog('Broker registration amount mismatch — client='
                        . $amount . ' expected=' . $expectedNet . ' coupon=' . $cappedCoupon
                        . ' fee=' . $BROKER_REG_FEE);
                    $amount = $expectedNet;   // force server's value
                }
            }

            if (!$isRegistration && $soldUnits > 0) {
                $projectInfo = $this->getCurrentUnitCost($projectId);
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

            $coupon_amount = (float)($post['coupon_amount'] ?? 0);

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

            $plan      = strtolower((string)($post['plan'] ?? 'part'));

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
            $isUpgradePurchase = (($post['upgradeToInvestor'] ?? '0') === '1')
                                 && !$isRegistration
                                 && $soldUnits > 0;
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
            $calculated_balance = max(0, $netBilled - $amount);

            // ── Build receipt ID (≤ 40 chars per Razorpay rules) ──────────────────
            $receipt = 'GSIPL-' . $userid . '-' . time();

            // ── Pack context into Razorpay `notes` (max 15 keys, 256 chars each) ──
            $notes = [
                'user_id'           => (string)$userid,
                'sold_units'        => (string)$soldUnits,
                'project_id'        => (string)$projectId,
                'is_registration'   => $post['is_registration']   ?? '0',
                'broker_investor'   => $boi,
                'upgradeToInvestor' => $post['upgradeToInvestor'] ?? '0',
                'apinv'             => $post['apinv']             ?? '0',
                'roi_code'          => $roi_code,
                'roi_discount'      => (string)$roi_discount_amount,
                'coupon_amount'     => (string)$coupon_amount,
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
                    'debug'   => 'cURL extension missing',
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
                    'debug'   => 'env vars: key_id starts with "' . substr($keyId, 0, 8)
                                    . '" (len ' . strlen($keyId) . '), secret len ' . strlen($keySecret),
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
                    'debug'   => 'cURL[' . $errno . ']: ' . ($curlErr ?: 'no response') . ' | http=' . $httpCode,
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            // ── HTTP-level failure (Razorpay responded with an error) ─────────────
            if ($httpCode !== 200) {
                $rzpErr      = json_decode($raw, true);
                $rzpErrDesc  = $rzpErr['error']['description'] ?? '';
                $rzpErrCode  = $rzpErr['error']['code']        ?? '';
                $rzpErrField = $rzpErr['error']['field']       ?? '';

                $userMsg = 'Payment gateway rejected the request.';
                if ($httpCode === 401) {
                    $userMsg = 'Payment gateway authentication failed. Please contact support — credentials may be incorrect.';
                } elseif ($httpCode === 400 && $rzpErrDesc) {
                    $userMsg = 'Payment gateway error: ' . $rzpErrDesc
                             . ($rzpErrField ? ' (field: ' . $rzpErrField . ')' : '');
                } elseif ($httpCode === 429) {
                    $userMsg = 'Too many payment attempts. Please wait a moment and try again.';
                } elseif ($httpCode >= 500) {
                    $userMsg = 'Payment gateway is temporarily unavailable. Please try again in a few minutes.';
                }

                return $this->response->setJSON([
                    'success' => false,
                    'message' => $userMsg,
                    'debug'   => [
                        'http_code' => $httpCode,
                        'rzp_code'  => $rzpErrCode,
                        'rzp_field' => $rzpErrField,
                        'rzp_desc'  => $rzpErrDesc,
                        'raw_body'  => is_string($raw) ? substr($raw, 0, 400) : null,
                    ],
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $rzpOrder = json_decode($raw, true);

            if (!$rzpOrder || empty($rzpOrder['id'])) {
                $this->_rzpLog('Step 8: order response decode FAILED. raw=' . substr((string)$raw, 0, 300));
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Payment gateway returned an unexpected response. Please try again.',
                    'debug'   => 'response_body: ' . substr((string)$raw, 0, 200),
                    'csrf'    => $this->_pgCsrfData($security),
                ]);
            }

            $razorpayOrderId = $rzpOrder['id'];
            $this->_rzpLog('Step 8: order created OK — ' . $razorpayOrderId);

            // ── Create a PENDING payment record so we can reconcile on callback ───
            $nextSaleId = $this->_nextSaleId();
            $this->_rzpLog('Step 9: nextSaleId=' . $nextSaleId);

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
            $insertOk = $this->paymentModel->insert($pendingData);

            if ($insertOk === false) {
                $errors = $this->paymentModel->errors();
                $this->_rzpLog('Step 10 FAIL: pending insert. order=' . $razorpayOrderId
                    . ' errors=' . json_encode($errors));
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Could not record the pending payment. Please contact support.',
                    'debug'   => 'paymentModel->insert errors: ' . json_encode($errors),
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
                'name'           => 'Grand Sapphire Infratech Pvt Ltd',
                'description'    => $isRegistration
                                        ? 'Broker Registration'
                                        : 'Investment in Hybrid Farming (' . $soldUnits . ' unit'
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
                'debug'   => [
                    'exception' => get_class($e),
                    'message'   => $e->getMessage(),
                    'where'     => basename($e->getFile()) . ':' . $e->getLine(),
                ],
                'csrf'    => $this->_pgCsrfData($security),
            ]);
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
        $keySecret = env('RAZORPAY_KEY_SECRET', 'YOUR_TEST_SECRET');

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
        if (in_array($payment['status'], ['New', 'Approved'], true)) {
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
        $upgradeToInvestor = '0';
        $rzpOrder = $this->_rzpFetchOrder($razorpayOrderId);
        if ($rzpOrder && isset($rzpOrder['notes']['upgradeToInvestor'])) {
            $upgradeToInvestor = $rzpOrder['notes']['upgradeToInvestor'];
        }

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
        $this->paymentModel->update($paymentDbId, [
            'transaction_id' => $razorpayPaymentId,
            'notes'          => $finalNotes,
            'payment_method' => 'Payment Gateway',
            'status'         => 'New',
            'payment_pic'    => 'uploads/pg_auto_confirmed.png',
            // balance intentionally NOT updated — see comment above.
        ]);

        // Update user verified status — same-site request, so session is intact.
        // resolveVerifiedAfterPayment() keeps an already-verified (3) user at 3
        // (e.g. a broker's 2nd payment = unit purchase), and only moves a
        // pre-payment user (0/1/2) to 11 on their genuine first payment.
        $verifiedVal = $this->resolveVerifiedAfterPayment((int)$userId);
        $udata = ['verified' => $verifiedVal];
        if ($upgradeToInvestor === '1') {
            $udata['broker_investor']     = 'Investor';
            $udata['upgraded_from_broker'] = 1;
        }
        $this->userModel->update($userId, $udata);

        // Sync the live session
        session()->set('verified', $verifiedVal);
        if ($upgradeToInvestor === '1') {
            session()->set('broker_investor', 'Investor');
        }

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
     *
     * Catches the "user just closed the tab / lost connection" case that
     * the modal's ondismiss handler can't (no JS event fires). Any row
     * still 'Pending' via 'Payment Gateway' older than STALE_MINUTES is
     * marked Abandoned.
     *
     * Razorpay orders left unpaid expire on their side anyway; this just
     * keeps OUR records tidy so abandoned rows don't masquerade as live
     * pending payments in reports/grids.
     *
     * Schedule (Hostinger cron, every 15 min is plenty):
     *   curl -s "https://.../cron/payments/abandonStale?token=YOUR_TOKEN"
     * or via spark if you add a command later.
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

        // Rows pending longer than this are considered abandoned.
        $staleMinutes = (int) env('PAYMENT_PENDING_STALE_MINUTES', 30);
        $cutoff = date('Y-m-d H:i:s', strtotime('-' . $staleMinutes . ' minutes'));

        $staleRows = $this->paymentModel
            ->where('status', 'Pending')
            ->where('payment_method', 'Payment Gateway')
            ->where('payment_date <', $cutoff)
            ->findAll();

        $count = 0;
        foreach ($staleRows as $row) {
            $this->paymentModel->update($row['id'], [
                'status' => 'Abandoned',
                'notes'  => 'RZP_ABANDONED|reason=stale_sweep|age_cutoff=' . $cutoff
                            . '|original=' . ($row['notes'] ?? ''),
            ]);
            $count++;
        }

        log_message('info', '[Payment Abandon Sweep] marked ' . $count . ' stale rows (cutoff ' . $cutoff . ')');

        return $this->response->setJSON([
            'success'         => true,
            'stale_minutes'   => $staleMinutes,
            'cutoff'          => $cutoff,
            'abandoned_count' => $count,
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
     * Renders the Pay Now page for a given sale_id.
     * Route (GET): payments/pay-now/(:any)
     */
    public function payNow(string $saleId = '')
    {
        $userId = (int) session()->get('user_id');
        if (!$userId) return redirect()->to('/login');

        $pending = $this->paymentModel->getUserPendingPurchase($userId);
        if (!$pending) {
            return redirect()->to('/dashboard')->with('error', 'No pending payment found for your account.');
        }

        // Defence: the URL sale_id must match what we found for this user
        if ($saleId !== '' && $saleId !== $pending['sale_id']) {
            return redirect()->to('/dashboard')->with('error', 'Sale ID mismatch.');
        }

        $user    = $this->userModel->find($userId);
        $db      = \Config\Database::connect();
        $project = $db->table('projects')
            ->where('id', $pending['project_id'])
            ->get()->getRowArray();

        return view('payments/paynow', [
            'pending' => $pending,
            'user'    => $user,
            'project' => $project,
        ]);
    }

    /**
     * Creates a Razorpay order for a top-up payment.
     * Route (POST AJAX): payments/topup-initiate
     */
    public function topupInitiate()
    {
        $this->_rzpLog('=== topupInitiate ENTRY ===');

        try {
            if (!$this->request->isAJAX() || empty($this->request->getPost())) {
                return $this->response->setStatusCode(400)
                    ->setJSON(['success' => false, 'message' => 'Invalid request']);
            }

            $userid = session()->get('user_id');
            if (empty($userid)) {
                return $this->response->setStatusCode(401)
                    ->setJSON(['success' => false, 'message' => 'Not logged in']);
            }
            $user = $this->userModel->find($userid);
            if (!$user) {
                return $this->response->setStatusCode(404)
                    ->setJSON(['success' => false, 'message' => 'User not found']);
            }

            $post   = $this->request->getPost();
            $saleId = trim((string)($post['sale_id'] ?? ''));
            $amount = (int) round((float)($post['amount'] ?? 0));

            if ($saleId === '') {
                return $this->response->setJSON(['success' => false, 'message' => 'Missing sale_id']);
            }

            $pending = $this->paymentModel->getUserPendingPurchase((int)$userid);
            if (!$pending || $pending['sale_id'] !== $saleId) {
                return $this->response->setJSON(['success' => false, 'message' => 'No matching pending purchase']);
            }

            // Validate amount against the plan's rules.
            $validatedAmount = $this->_validateTopupAmount($pending, $amount);
            if (is_string($validatedAmount)) {
                // Returns an error string on validation failure
                return $this->response->setJSON(['success' => false, 'message' => $validatedAmount]);
            }
            $amount = $validatedAmount;

            // Build Razorpay order
            $keyId     = env('RAZORPAY_KEY_ID',     'rzp_test_XXXXXXXXXXXXXX');
            $keySecret = env('RAZORPAY_KEY_SECRET', 'YOUR_TEST_SECRET');
            $apiBase   = env('RAZORPAY_API_BASE',   'https://api.razorpay.com/v1');

            $receipt = 'GSIPL-TOPUP-' . $userid . '-' . time();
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
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $err  = curl_error($ch);
            curl_close($ch);

            if ($code !== 200) {
                $this->_rzpLog('topupInitiate: Razorpay order failed. HTTP=' . $code . ' err=' . $err . ' resp=' . $resp);
                return $this->response->setJSON(['success' => false, 'message' => 'Gateway error — please try again.']);
            }

            $order = json_decode($resp, true);
            $orderId = $order['id'] ?? '';
            if ($orderId === '') {
                return $this->response->setJSON(['success' => false, 'message' => 'Could not create order']);
            }

            // Insert a Pending row that will get flipped to Approved/Part on callback
            $this->paymentModel->insert([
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
            ]);

            return $this->response->setJSON([
                'success'  => true,
                'key_id'   => $keyId,
                'order_id' => $orderId,
                'amount'   => $amount * 100,
                'prefill_name'  => trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')),
                'prefill_email' => $user['email']  ?? '',
                'prefill_phone' => $user['mobile'] ?? '',
            ]);
        } catch (\Throwable $e) {
            $this->_rzpLog('topupInitiate EXCEPTION: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                ->setJSON(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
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
                return $this->response->setJSON(['success' => false, 'message' => 'Missing Razorpay parameters']);
            }

            $keySecret = env('RAZORPAY_KEY_SECRET', 'YOUR_TEST_SECRET');
            $payload   = $razorpayOrderId . '|' . $razorpayPaymentId;
            $expected  = hash_hmac('sha256', $payload, $keySecret);
            if (!hash_equals($expected, $razorpaySignature)) {
                $this->_rzpLog('topupCallback: signature mismatch for order ' . $razorpayOrderId);
                return $this->response->setJSON(['success' => false, 'message' => 'Signature mismatch — payment not verified.']);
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
                return $this->response->setJSON(['success' => false, 'message' => 'Order not found.']);
            }

            // Flip the row to Approved/Part. If this top-up clears the balance,
            // the purchase is fully paid → 'Approved'. Otherwise 'Part'.
            $newStatus = ((float)$row['balance'] <= 0) ? 'Approved' : 'Part';

            $db->table('payments')
                ->where('id', $row['id'])
                ->update([
                    'transaction_id' => $razorpayPaymentId,
                    'status'         => $newStatus,
                    'updated_at'     => date('Y-m-d H:i:s'),
                ]);

            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'Payment successful.',
                'redirect' => site_url('payments/acknowledge?txn=' . urlencode($razorpayPaymentId)),
            ]);
        } catch (\Throwable $e) {
            $this->_rzpLog('topupCallback EXCEPTION: ' . $e->getMessage());
            return $this->response->setStatusCode(500)
                ->setJSON(['success' => false, 'message' => 'Server error']);
        }
    }

    /**
     * Handles manual top-up payments (Bank Transfer / UPI).
     * Receipt is uploaded, status starts as 'New' (admin will verify).
     * Route (POST AJAX): payments/topup-manual
     */
    public function topupManual()
    {
        try {
            $userid = session()->get('user_id');
            if (empty($userid)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Not logged in']);
            }

            $post   = $this->request->getPost();
            $saleId = trim((string)($post['sale_id'] ?? ''));
            $amount = (int) round((float)($post['amount'] ?? 0));
            $method = trim((string)($post['payment_method'] ?? ''));
            $txnId  = trim((string)($post['transaction_id'] ?? ''));

            if (!in_array($method, ['Bank Transfer', 'UPI'], true)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Invalid payment method']);
            }

            $pending = $this->paymentModel->getUserPendingPurchase((int)$userid);
            if (!$pending || $pending['sale_id'] !== $saleId) {
                return $this->response->setJSON(['success' => false, 'message' => 'No matching pending purchase']);
            }

            $validatedAmount = $this->_validateTopupAmount($pending, $amount);
            if (is_string($validatedAmount)) {
                return $this->response->setJSON(['success' => false, 'message' => $validatedAmount]);
            }
            $amount = $validatedAmount;

            if ($txnId === '') {
                return $this->response->setJSON(['success' => false, 'message' => 'Transaction ID is required']);
            }

            // Handle uploaded receipt
            $file = $this->request->getFile('payment_pic');
            if (!$file || !$file->isValid() || $file->hasMoved()) {
                return $this->response->setJSON(['success' => false, 'message' => 'Please upload a valid receipt']);
            }
            if ($file->getSize() > 5 * 1024 * 1024) {
                return $this->response->setJSON(['success' => false, 'message' => 'Receipt must be under 5 MB']);
            }
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'pdf'];
            $ext = strtolower($file->getExtension());
            if (!in_array($ext, $allowed, true)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Receipt must be JPG, PNG, GIF, or PDF']);
            }

            $uploadDir = FCPATH . 'uploads/receipts';
            if (!is_dir($uploadDir)) @mkdir($uploadDir, 0775, true);
            $newName = 'topup_' . $userid . '_' . time() . '.' . $ext;
            $file->move($uploadDir, $newName);
            $relPath = 'uploads/receipts/' . $newName;

            $user = $this->userModel->find($userid);

            $this->paymentModel->insert([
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
            ]);

            return $this->response->setJSON([
                'success'  => true,
                'message'  => 'Submission received. Accounts will verify shortly.',
                'redirect' => site_url('payments/acknowledge?topup=manual'),
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)
                ->setJSON(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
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
        if ($amount <= 0) return 'Amount must be greater than zero.';
        if ($amount > $balance) return 'Amount cannot exceed the pending balance.';

        $plan = $pending['plan'];

        if ($plan === 'part') {
            // Part Pay: any amount within [100, balance]
            if ($amount < 100) return 'Minimum top-up is ₹100.';
            return $amount;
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
            return 'Amount must equal the scheduled instalment of ₹' . number_format($scheduled, 0, '.', ',') . '.';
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
        $webhookSecret = env('RAZORPAY_WEBHOOK_SECRET', '');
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

        $rows = $this->paymentModel->findStalePendingGateway($minutesOld);

        return view('payments/gateway_pending', [
            'title'       => 'Pending Razorpay Payments',
            'rows'        => $rows,
            'minutes_old' => $minutesOld,
        ]);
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
        $keyId     = env('RAZORPAY_KEY_ID',     '');
        $keySecret = env('RAZORPAY_KEY_SECRET', '');
        $apiBase   = env('RAZORPAY_API_BASE',   'https://api.razorpay.com/v1');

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
        $keyId     = env('RAZORPAY_KEY_ID',     '');
        $keySecret = env('RAZORPAY_KEY_SECRET', '');
        $apiBase   = env('RAZORPAY_API_BASE',   'https://api.razorpay.com/v1');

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
        $keyId     = env('RAZORPAY_KEY_ID',     '');
        $keySecret = env('RAZORPAY_KEY_SECRET', '');
        $apiBase   = env('RAZORPAY_API_BASE',   'https://api.razorpay.com/v1');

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
        $keyId     = env('RAZORPAY_KEY_ID',     '');
        $keySecret = env('RAZORPAY_KEY_SECRET', '');
        $apiBase   = env('RAZORPAY_API_BASE',   'https://api.razorpay.com/v1');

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
            if ($row && is_numeric($row['value']) && (int)$row['value'] > 0) {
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
    private function getBrokerRegistrationCredit(int $userId): float
    {
        if ($userId <= 0) return 0.0;

        $db = \Config\Database::connect();

        // Guard against double-crediting: if the user is already an Investor
        // (i.e. previously upgraded), the registration fee was already
        // adjusted in their upgrade purchase — don't credit again.
        $user = $db->table('users')
                   ->select('broker_investor, upgraded_from_broker')
                   ->where('id', $userId)
                   ->get()->getRowArray();
        if (!$user) return 0.0;
        if (($user['broker_investor'] ?? '') === 'Investor') return 0.0;
        if (!empty($user['upgraded_from_broker'])) return 0.0;

        // Primary: find the broker registration payment by plan marker.
        // Pick the EARLIEST (their actual registration), and only count
        // approved/verified-ish statuses so an abandoned/rejected reg row
        // doesn't grant a phantom credit.
        $row = $db->table('payments')
                  ->select('amount_paid')
                  ->where('id_user', $userId)
                  ->where('plan', 'broker')
                  ->whereIn('status', ['New', 'Approved', 'Part'])
                  ->orderBy('id', 'ASC')
                  ->get()->getRowArray();

        if ($row && (float)$row['amount_paid'] > 0) {
            return (float) $row['amount_paid'];
        }

        // Fallback for legacy rows (no plan column / plan not set): match the
        // known registration fee amounts on a zero-units row. The list
        // includes the CURRENT configured fee plus historical rates so it
        // stays correct across future fee changes.
        $regFeeAmounts = array_values(array_unique([$this->getBrokerRegFee(), 8100, 5100]));
        $legacy = $db->table('payments')
                     ->select('amount_paid')
                     ->where('id_user', $userId)
                     ->where('sold_units', 0)
                     ->whereIn('amount_paid', $regFeeAmounts)
                     ->whereIn('status', ['New', 'Approved', 'Part'])
                     ->orderBy('id', 'ASC')
                     ->get()->getRowArray();

        return $legacy ? (float) $legacy['amount_paid'] : 0.0;
    }


    /**
     * Returns a fresh CSRF token array for JSON responses.
     * Follows the same pattern used in applyRoi() / applyDiscount().
     */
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
     * Generates the next sequential sale_id (GSIPL-XNNNNN).
     * Extracted so both createPayment() and initiateGatewayPayment() share
     * the same logic without duplication.
     */
    private function _nextSaleId(): string
    {
        $lastRecord = $this->paymentModel->orderBy('id', 'DESC')->first();

        if (!$lastRecord) {
            return 'GSIPL-A00001';
        }

        $parts       = explode('-', $lastRecord['sale_id']);
        $letterPart  = substr($parts[1], 0, 1);
        $numericPart = intval(substr($parts[1], 1));

        if ($numericPart >= 99999) {
            return sprintf('GSIPL-%s%05d', chr(ord($letterPart) + 1), 1);
        }

        return sprintf('GSIPL-%s%05d', $letterPart, $numericPart + 1);
    }

    /**
     * AJAX endpoint to save TDS Challan and Receipt files
     * Triggered from purchasehistory.php
     */
    public function saveTdsChallan()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setStatusCode(405)->setJSON(['success' => false, 'message' => 'Method not allowed.']);
        }

        $paymentId      = $this->request->getPost('payment_id');
        $challanNo      = trim($this->request->getPost('tds_challan_no'));
        $paymentDateStr = trim($this->request->getPost('tds_payment_date'));

        // FIX: Format Date for MySQL (d-m-Y -> Y-m-d)
        $paymentDate = date('Y-m-d', strtotime($paymentDateStr));

        // 1. Validation
        $rules = [
            'payment_id'       => 'required|is_natural_no_zero',
            'tds_challan_no'   => 'required|min_length[5]',
            'tds_payment_date' => 'required',
            'tds_challan_file' => 'uploaded[tds_challan_file]|max_size[tds_challan_file,5120]|ext_in[tds_challan_file,pdf,jpg,jpeg,png]',
            'tds_receipt_file' => 'uploaded[tds_receipt_file]|max_size[tds_receipt_file,5120]|ext_in[tds_receipt_file,pdf,jpg,jpeg,png]',
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => implode(' ', $this->validator->getErrors())
            ]);
        }

        // 2. Fetch Payment
        $payment = $this->paymentModel->find($paymentId);
        if (!$payment) {
            return $this->response->setJSON(['success' => false, 'message' => 'Payment record not found.']);
        }

        // 3. Handle File Uploads
        $uploadPath = 'public/uploads/tds/';
        $serverPath = (strtolower(PHP_OS) == 'linux') ? $uploadPath : str_replace('/', '\\', $uploadPath);
        
        if (!is_dir($serverPath)) {
            mkdir($serverPath, 0777, true);
        }

        $challanFile = $this->request->getFile('tds_challan_file');
        $receiptFile = $this->request->getFile('tds_receipt_file');

        $challanName = $challanFile->getRandomName();
        $receiptName = $receiptFile->getRandomName();

        $challanFile->move($serverPath, $challanName);
        $receiptFile->move($serverPath, $receiptName);

        // 4. Update Database to 'Submitted'
        $updateData = [
            'tds_status'       => 'Submitted', 
            'tds_challan_no'   => $challanNo,
            'tds_payment_date' => $paymentDate, 
            'tds_challan_file' => $uploadPath . $challanName,
            'tds_receipt_file' => $uploadPath . $receiptName,
            'updated_at'       => date('Y-m-d H:i:s')
        ];

        if ($this->paymentModel->update($paymentId, $updateData)) {
            return $this->response->setJSON([
                'success' => true,
                'message' => 'TDS details submitted successfully. Awaiting verification.'
            ]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Failed to update database record.']);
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
        if ($this->request->getMethod() !== 'post') {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request method.']);
        }

        if ($saleId === null) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid Sale Reference No.']);
        }

        // Get details from the master payment row
        $saleDetails = $this->db->table('payments')
            ->where('sale_id', $saleId)
            ->limit(1)
            ->get()
            ->getRowArray();

        if (!$saleDetails) {
            return $this->response->setJSON(['success' => false, 'message' => 'No active transaction record found for this Sale ID.']);
        }

        if ($saleDetails['status'] === 'Reversed') {
            return $this->response->setJSON(['success' => false, 'message' => 'This sale has already been reversed.']);
        }

        // Start Transaction
        $this->db->transStart();

        $adminUserId = session()->get('user_id') ?? 1;
        $currentTimestamp = date('Y-m-d H:i:s');

        // ---------------------------------------------------------------------
        // 1. REVERT PAYMENTS
        // Fetch total positive verified payments and append a negative offset entry
        // ---------------------------------------------------------------------
        $paymentData = $this->db->table('payments')
            ->selectSum('payment_amount', 'total_paid')
            ->where('sale_id', $saleId)
            ->where('status', 'Verified')
            ->where('payment_amount >', 0)
            ->get()
            ->getRow();
        $totalPaid = (float)($paymentData->total_paid ?? 0);

        if ($totalPaid > 0) {
            $reversalPayment = [
                'sale_id'        => $saleId,
                'customer_id'    => $saleDetails['customer_id'],
                'project_id'     => $saleDetails['project_id'],
                'unit_size'      => $saleDetails['unit_size'],
                'unit_price'     => $saleDetails['unit_price'],
                'total_cost'     => $saleDetails['total_cost'],
                'booking_amount' => $saleDetails['booking_amount'],
                'balance_amount' => $saleDetails['balance_amount'],
                'payment_amount' => -$totalPaid,
                'payment_date'   => date('Y-m-d'),
                'payment_mode'   => 'Reversal',
                'utr_no'         => 'REV-' . $saleId . '-' . time(),
                'bank_name'      => 'Internal Reversal',
                'status'         => 'Reversed',
                'verified_by'    => $adminUserId,
                'verified_date'  => $currentTimestamp,
                'remarks'        => 'System Automatic Reversal: Reverted total verified amount paid of ₹ ' . number_format($totalPaid, 2),
                'tds_amount'     => 0.00,
                'tds_status'     => 'Pending',
                'balance'        => 0.00,
                'created_at'     => $currentTimestamp,
                'updated_at'     => $currentTimestamp
            ];
            $this->paymentModel->insert($reversalPayment);
        }

        // ---------------------------------------------------------------------
        // 2. REVERT TDS (For Year-end reconciliation)
        // If TDS was paid, append a negative offset entry
        // ---------------------------------------------------------------------
        $tdsData = $this->db->table('payments')
            ->selectSum('tds_amount', 'total_tds_paid')
            ->where('sale_id', $saleId)
            ->where('tds_status', 'Paid')
            ->where('tds_amount >', 0)
            ->get()
            ->getRow();
        $totalTdsPaid = (float)($tdsData->total_tds_paid ?? 0);

        if ($totalTdsPaid > 0) {
            $reversalTds = [
                'sale_id'        => $saleId,
                'customer_id'    => $saleDetails['customer_id'],
                'project_id'     => $saleDetails['project_id'],
                'unit_size'      => $saleDetails['unit_size'],
                'unit_price'     => $saleDetails['unit_price'],
                'total_cost'     => $saleDetails['total_cost'],
                'booking_amount' => $saleDetails['booking_amount'],
                'balance_amount' => $saleDetails['balance_amount'],
                'payment_amount' => 0.00,
                'payment_date'   => date('Y-m-d'),
                'payment_mode'   => 'TDS Reversal',
                'utr_no'         => 'TDS-REV-' . $saleId,
                'bank_name'      => 'Internal Reversal',
                'status'         => 'Reversed',
                'verified_by'    => $adminUserId,
                'verified_date'  => $currentTimestamp,
                'remarks'        => 'System Automatic Reversal: Reverted paid TDS amount of ₹ ' . number_format($totalTdsPaid, 2),
                'tds_amount'     => -$totalTdsPaid,
                'tds_status'     => 'Reverted',
                'balance'        => 0.00,
                'created_at'     => $currentTimestamp,
                'updated_at'     => $currentTimestamp
            ];
            $this->paymentModel->insert($reversalTds);
        }

        // ---------------------------------------------------------------------
        // 3. REVERT DIRECT & PASSIVE INCOMES
        // Set all matching income rows to 'Returned'
        // ---------------------------------------------------------------------
        $this->db->table('incomes')
            ->where('sale_id', $saleId)
            ->update([
                'status'     => 'Returned',
                'updated_at' => $currentTimestamp
            ]);

        // ---------------------------------------------------------------------
        // 4. UPDATE ALL EXISTING TRANSACTION ENTRIES TO REVERSED
        // Mark all payments under this sale_id as 'Reversed' so the group-by status matches
        // ---------------------------------------------------------------------
        $this->db->table('payments')
            ->where('sale_id', $saleId)
            ->update([
                'status'     => 'Reversed',
                'updated_at' => $currentTimestamp
            ]);

        // ---------------------------------------------------------------------
        // 5. PROJECT UNITS ADJUSTMENTS & RESERVE TRACKING
        // Decrement units_sold in projects table and record inside payment_default_units
        // ---------------------------------------------------------------------
        $project = $this->projectModel->find($saleDetails['project_id']);
        if ($project) {
            $unitsToAdjust = (int)($saleDetails['unit_size'] ?? 1);
            $newUnitsSold = max(0, (int)($project['units_sold'] ?? 0) - $unitsToAdjust);

            $this->projectModel->update($saleDetails['project_id'], [
                'units_sold' => $newUnitsSold,
                'updated_at' => $currentTimestamp
            ]);

            // Save details to reserve log
            $this->db->table('payment_default_units')->insert([
                'sale_id'     => $saleId,
                'project_id'  => $saleDetails['project_id'],
                'customer_id' => $saleDetails['customer_id'],
                'units'       => $unitsToAdjust,
                'status'      => 'Reserved',
                'reason'      => 'Sale Reversal',
                'reverted_at' => $currentTimestamp
            ]);
        }

        // ---------------------------------------------------------------------
        // 6. BLOCK THE USER WHOSE SALE WAS REVERSED
        // Mark the user inactive + raise the credit-note block flag so every
        // existing `where('status','active')` guard immediately excludes them.
        // The reason is recorded in `rejection_reason` for admin traceability.
        // ---------------------------------------------------------------------
        // Pull the user id from the sale row. `customer_id` on payments maps to users.id
        // (same value used as `id_user` on other payment rows).
        $blockedUserId = $saleDetails['id_user'] ?? $saleDetails['customer_id'] ?? null;

        if (!empty($blockedUserId)) {
            $user = $this->userModel->find($blockedUserId);
            if ($user) {
                // Preserve any prior rejection_reason by appending, so we don't
                // overwrite earlier KYC/admin notes.
                $blockNote = 'Account blocked on ' . $currentTimestamp
                           . ' due to Sale Reversal (Sale ID: ' . $saleId
                           . ', Reversed Amount: ₹' . number_format($totalPaid, 2) . ').';
                $existingReason = trim((string)($user['rejection_reason'] ?? ''));
                $newReason = $existingReason === ''
                    ? $blockNote
                    : ($existingReason . ' | ' . $blockNote);

                // Cap to the schema width (varchar(250))
                if (strlen($newReason) > 250) {
                    $newReason = substr($newReason, -250);
                }

                $this->userModel->update($blockedUserId, [
                    'status'            => 'inactive',
                    'is_blocked_for_cn' => 1,
                    'rejection_reason'  => $newReason,
                    'updated_at'        => $currentTimestamp,
                ]);
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return $this->response->setJSON(['success' => false, 'message' => 'Database transaction failed. All operations rolled back.']);
        }

        return $this->response->setJSON([
            'success' => true,
            'message' => 'Sale Reversal executed successfully. Reversed payments total: ₹ ' . number_format($totalPaid, 2) . ', TDS: ₹ ' . number_format($totalTdsPaid, 2) . ', commissions flagged as Returned, units returned to reserve, and the customer account has been blocked.'
        ]);
    }

    public function salesLedger()
    {
        // Fetch aggregated data with JOIN on users table using correct columns
        $sales = $this->paymentModel
            ->select('payments.sale_id, payments.id_user, payments.project_id, 
                    MAX(payments.sold_units) as sold_units, 
                    SUM(payments.amount_paid) as total_received, 
                    GROUP_CONCAT(DISTINCT payments.tds_status) as tds_statuses, 
                    SUM(payments.tds_amount) as total_tds, 
                    MAX(payments.status) as sale_status,
                    users.first_name, users.last_name, users.email, users.mobile, users.ref_code')
            ->join('users', 'users.id = payments.id_user', 'left')
            ->groupBy('payments.sale_id')
            ->where('payments.status !=', 'Pending')
            ->findAll();

        $data = [
            'title' => 'Approved Sales Ledger',
            'sales' => $sales
        ];

        return view('payments/sales_ledger', $data);
    }
    
}