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
    public function payNow(){
        $data = [
            'title' => 'Make Payment For Your Purchase',
            'users' => $this->userModel->getUsersWithRoles(),
        ];
        return view('payments/paynow', $data);
    }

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
                }
                
                // --- ADDED TDS SECURE SERVER-SIDE LOGIC ---
                // RoI discount (if a valid RoI code was applied on the frontend)
                $roi_code            = isset($post['roi_code'])            ? trim($post['roi_code'])            : '';
                $roi_percent         = isset($post['roi_percent'])         ? (float)$post['roi_percent']        : 0.0;
                $roi_discount_amount = isset($post['roi_discount_amount']) ? (float)$post['roi_discount_amount'] : 0.0;

                // Server-side guard: recalculate the RoI discount from DB if a code was provided
                if (!empty($roi_code)) {
                    $roiRecord = $this->roiCodeModel->where('code', strtoupper($roi_code))
                                                    ->where('is_active', 1)
                                                    ->first();
                    if ($roiRecord) {
                        $roi_percent         = (float)$roiRecord['roi_percent'];
                        $roi_discount_amount = $bamt * ($roi_percent / 100);
                    } else {
                        // Code invalid — ignore any frontend-supplied values
                        $roi_code            = '';
                        $roi_percent         = 0.0;
                        $roi_discount_amount = 0.0;
                    }
                }

                // TDS is calculated on the RoI-discounted amount (not on the original gross)
                $isFirstTimeBroker = ($boi === 'Broker' && $bamt == 8100);
                $tds_percentage    = $isFirstTimeBroker ? 0.00 : 1.00;
                $tds_base          = max(0, $bamt - $roi_discount_amount);
                $tds_amount        = $tds_base * ($tds_percentage / 100);
                // ------------------------------------------
                // var_dump($perUnitCost); exit();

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
                
                // --- CALCULATE PROPER BALANCE ---
                // Factor in all the credits and non-principal fees
                $brokerCredit = (isset($post['upgradeToInvestor']) && $post['upgradeToInvestor'] == '1') ? 8100 : 0;
                // $couponAmt already set above
                
                // If EMI, amount_paid includes a 3000/unit proc fee that doesn't reduce the principal balance
                $emiProcFee = (isset($post['paymentMethod']) && $post['paymentMethod'] === 'Company EMI') ? (3000 * $soldUnits) : 0;
                
                $principal_paid = $pamt - $emiProcFee;
                $calculated_balance = $bamt - $principal_paid - $tds_amount - $brokerCredit - $couponAmt - $roi_discount_amount;
                
                // Prevent negative balance due to floating point math
                $calculated_balance = max(0, $calculated_balance);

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

                // Prepare data for the model
                $data = [
                    'id_user'                   => $userid,
                    'project_id'                => $post['project_id'],
                    'transaction_id'            => $post['transid'],
                    'amount_billed'             => $bamt,
                    'tds_percentage'            => $tds_percentage,
                    'tds_amount'                => $tds_amount,
                    'amount_paid'               => $pamt,
                    'sold_units'                => $post['sold_units'],
                    'balance'                   => $calculated_balance,
                    'payment_method'            => $paymentmethod,
                    'broker_investor'           => $post['brokerorinvestor'],
                    'sponsor_id'                => $post['sponsor'],
                    'payment_date'              => $datetime,
                    'notes'                     => '',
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
                        $udata = [
                        'broker_investor' => 'Investor',
                        'verified' => '11'              //Set Payment under Verification    
                        ];
                        $this->userModel->update($userid, $udata);
                        $this->session->set('verified', '11');
                    }else if ( $post['apinv'] == '0') {
                        $udata = [
                        'verified' => '11'              //Set Payment under Verification
                        ];
                        $this->userModel->update($userid, $udata);
                        $this->session->set('verified', '11');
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

    public function getCurrentUnitCost($project_id){
        //Get All Projects
        $project = $this->projectModel->where('id', $project_id)->first();
        //Get the updated Unit rate
    
        $unitsSold = (int)$project['units_sold']; 
        $totalUnits = (int)$project['total_units'];
        if ($unitsSold < $totalUnits){
            $project['current_status'] = 'Available';
        } else {
            $project['current_status'] = 'SoldOut';
        }
        $basePrice = (float)$project['unit_base_price'];

        // The number of units sold after which the price increases.
        $increaseThreshold = (int)$project['price_increase_threshold'];

        // The type of price increase: 'percentage' or 'amount'.
        $priceIncreaseUnit = $project['price_increase_unit']; 
        // To test with a fixed amount, you would change this to:
        // $priceIncreaseUnit = 'amount';

        // The value of the increase. This is 1% if the unit is 'percentage', or a fixed amount if it's 'amount'.
        $increaseValue = $project['price_increase_value'];      //1
        // Check the price increase unit to apply the correct calculation.
            if ($priceIncreaseUnit === 'percentage') {
                $increaseValue = (float)((($increaseValue / 100) * $increaseValue));
            } 
        // var_dump($increaseValue); exit();
        // To test with a fixed amount, you would change this to (e.g., $500 increase):
        // $increaseValue = 500;

        // --- 2. Get the number of units already sold ---
        $unitsSold = (int)$project['units_sold']; 

        // --- 3. Calculate the new price based on the units sold and increase type ---
        $priceIncreases = (float)($unitsSold / $increaseThreshold);
        $currentPrice = $basePrice;
        
        for ($i = 0; $i < $priceIncreases; $i++) {
            $increaseAmount = 0;

            // Check the price increase unit to apply the correct calculation.
            if ($priceIncreaseUnit === 'percentage') {
                $increaseAmount = (float)$currentPrice * (float)$increaseValue;
            } elseif ($priceIncreaseUnit === 'amount') {
                $increaseAmount = $increaseValue;
            }

            $currentPrice += (float)$increaseAmount;
        }
        // var_dump($currentPrice); exit();
        // --- 4. Return or display the final calculated price ---

        $roundedPrice = (float)($currentPrice);
        
        // Format the rounded price for display with 2 decimal places.
        $formattedPrice = number_format($roundedPrice, 2);
        $project['current_value'] = $formattedPrice;
        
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
     * Loads the payment model and fetches the data for a specific Sale.
     *
     * @param int $sale_id The ID of the Sale.
     * @param string $bi for Broker or Investor
     */
    public function getPaymentDetails($sale_id)
    {
        $data = [];
        //Check if Investor or Broker
        // Fetch the data using the model function
        $bi = $this->paymentModel->getBrokerInvestor($sale_id);
        if ($bi['bi'] == 'Investor') {
            $data = $this->paymentModel->getInvestorSalesData($sale_id); 
        } else {
            $data = $this->paymentModel->getBrokerSalesData($sale_id);
        }
        
        // --- ADDED: Fetch initial 8100 payment for broker upgrades ---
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
            $initialPayment = $db->table('payments')
                ->select('payment_date as reg_payment_date, payment_method as reg_payment_method, transaction_id as reg_transaction_id')
                ->where('id_user', $userId)
                ->where('amount_paid', 8100)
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
        $data = [
            'title' => 'Payment Acknowledgement',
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
            'code'        => 'required|regex_match[/^[A-Za-z0-9\-]+$/]|max_length[30]|is_unique[roi_codes.code]',
            'roi_percent' => 'required|numeric|greater_than[0]|less_than_equal_to[100]',
            'min_units'   => 'required|is_natural_no_zero',
            'usage_limit' => 'required|is_natural',
            'expires_at'  => 'permit_empty|valid_date[Y-m-d\TH:i]',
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

        $this->roiCodeModel->insert([
            'code'        => strtoupper(trim($this->request->getPost('code'))),
            'roi_percent' => (float)$this->request->getPost('roi_percent'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'expires_at'  => $expiresAt,
            'usage_limit' => (int)$this->request->getPost('usage_limit'),
            'times_used'  => 0,
            'min_units'   => (int)$this->request->getPost('min_units'),
            'description' => trim($this->request->getPost('description') ?? ''),
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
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
            'roi_percent' => 'required|numeric|greater_than[0]|less_than_equal_to[100]',
            'min_units'   => 'required|is_natural_no_zero',
            'usage_limit' => 'required|is_natural',
            'expires_at'  => 'permit_empty|valid_date[Y-m-d\TH:i]',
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

        $this->roiCodeModel->update($id, [
            'roi_percent' => (float)$this->request->getPost('roi_percent'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
            'expires_at'  => $expiresAt,
            'usage_limit' => (int)$this->request->getPost('usage_limit'),
            'min_units'   => (int)$this->request->getPost('min_units'),
            'description' => trim($this->request->getPost('description') ?? ''),
            'updated_at'  => date('Y-m-d H:i:s'),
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
        // The 90-day tab posts the initial instalment (₹99,000) as cart_value, not the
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

        // 6. Calculate discount
        $roiPercent     = (float)$roi['roi_percent'];       // e.g. 18.00 or 24.00
        $discountAmount = $cartValue * ($roiPercent / 100);
        $newTotal       = max(0, $cartValue - $discountAmount);

        // 7. Return success — frontend uses roi_percent to recompute TDS on discounted amount
        return $this->response->setJSON([
            'success'         => true,
            'message'         => 'RoI Code ' . esc($roi['code']) . ' applied! ' . $roiPercent . '% discount unlocked.',
            'roi_percent'     => $roiPercent,
            'roi_display'     => $roiPercent . '% p.a.',
            'discount_amount' => number_format($discountAmount, 2),
            'new_total'       => number_format($newTotal, 2),
            'roi_id'          => $roi['id'],
            'csrf'            => $csrf_data,
        ]);
    }

    // =========================================================================
    // PhiCommerce Payment Gateway
    // =========================================================================

    /**
     * AJAX endpoint — initiates a PhiCommerce sale and returns the
     * authRedirect URL for the browser to follow.
     *
     * Route:  POST payments/initiate-gateway
     * Called: initiateGatewayPayment() in purchase.php JS
     *
     * Credentials are read from .env:
     *   PG_MERCHANT_ID, PG_SECRET_KEY, PG_INITIATE_URL, PG_REDIRECT_BASE
     */
    public function initiateGatewayPayment()
    {
        $security = \Config\Services::security();

        if (!$this->request->isAJAX() || !$this->request->getPost()) {
            return $this->response->setStatusCode(405)->setJSON([
                'success' => false,
                'message' => 'Method not allowed.',
            ]);
        }

        // ── Credentials ───────────────────────────────────────────────────────
        $merchantId   = env('PG_MERCHANT_ID',   'T_70037');
        $secretKey    = env('PG_SECRET_KEY',    'abc');
        $initiateUrl  = env('PG_INITIATE_URL',  'https://qa.phicommerce.com/pg/api/v2/initiateSale');
        $redirectBase = env('PG_REDIRECT_BASE', 'https://qa.phicommerce.com/pg/api/v2/authRedirect');

        // ── Session / POST data ───────────────────────────────────────────────
        $userid = esc(session()->get('user_id'));
        $user   = $this->userModel->find($userid);
        $post   = $this->request->getPost();

        $amount        = (int)($post['amount']          ?? 0);
        $soldUnits     = (int)($post['sold_units']      ?? 0);
        $projectId     = (int)($post['project_id']      ?? 1);
        $isRegistration = (bool)($post['is_registration'] ?? false);

        if ($amount <= 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid payment amount.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // ── Build unique merchant transaction number ───────────────────────────
        // Format: PG-{userid}-{timestamp}
        $merchantTxnNo = 'PG-' . $userid . '-' . time();

        // ── Endpoints ─────────────────────────────────────────────────────────
        $returnURL = site_url('payments/gateway-callback');

        // ── Pack extra context into addlParam2 (pipe-separated) ───────────────
        // Recovered by gatewayCallback() to reconstruct the payment record.
        $addlParam1 = (string)$userid;
        $addlParam2 = implode('|', [
            $soldUnits,
            $projectId,
            $post['is_registration']    ?? '0',
            $post['brokerorinvestor']   ?? 'Investor',
            $post['upgradeToInvestor']  ?? '0',
            $post['apinv']              ?? '0',
            $post['roi_code']           ?? '',
            $post['roi_discount']       ?? '0',
            $post['coupon_amount']      ?? '0',
        ]);

        // ── Other required fields ──────────────────────────────────────────────
        $currencyCode    = '356';   // INR
        $payType         = '0';
        $transactionType = 'SALE';
        $customerEmail   = $user['email']  ?? 'noreply@gsiplgroup.com';
        $customerMobile  = $user['mobile'] ?? '9999999999';
        $customerName    = trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: 'Customer';
        $txnDate         = date('YmdHis');  // YYYYMMDDHHmmss
        $amountStr       = (string)$amount;

        // ── Build secure hash ─────────────────────────────────────────────────
        // Key order (alphabetical by parameter name per PhiCommerce docs):
        // addlParam1 · addlParam2 · amount · currencyCode · customerEmailID
        // · customerMobileNo · customerName · merchantId · merchantTxnNo
        // · payType · returnURL · transactionType · txnDate
        $hashText =
            $addlParam1 .
            $addlParam2 .
            $amountStr  .
            $currencyCode .
            $customerEmail .
            $customerMobile .
            $customerName .
            $merchantId .
            $merchantTxnNo .
            $payType .
            $returnURL .
            $transactionType .
            $txnDate;

        $secureHash = hash_hmac('sha256', $hashText, $secretKey);

        // ── POST to PhiCommerce initiateSale endpoint ─────────────────────────
        $payload = json_encode([
            'merchantId'       => $merchantId,
            'merchantTxnNo'    => $merchantTxnNo,
            'addlParam1'       => $addlParam1,
            'addlParam2'       => $addlParam2,
            'amount'           => $amountStr,
            'currencyCode'     => $currencyCode,
            'payType'          => $payType,
            'customerEmailID'  => $customerEmail,
            'transactionType'  => $transactionType,
            'returnURL'        => $returnURL,
            'txnDate'          => $txnDate,
            'customerMobileNo' => $customerMobile,
            'customerName'     => $customerName,
            'secureHash'       => $secureHash,
        ]);

        $ch = curl_init($initiateUrl);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $payload,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_SSL_VERIFYPEER => false,   // set true in production with a proper CA bundle
        ]);
        $raw      = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlErr  = curl_error($ch);
        curl_close($ch);

        if ($curlErr || $httpCode !== 200) {
            log_message('error', '[PG] cURL error: ' . $curlErr . ' HTTP: ' . $httpCode);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Could not reach payment gateway. Please try again.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        $pgResponse = json_decode($raw, true);

        if (!$pgResponse || ($pgResponse['responseCode'] ?? '') !== 'R1000') {
            log_message('error', '[PG] Unexpected response: ' . $raw);
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Payment gateway returned an unexpected response. Please try again.',
                'csrf'    => $this->_pgCsrfData($security),
            ]);
        }

        // ── Server-side TDS + discount calculation (mirrors createPayment logic) ─
        $boi            = $post['brokerorinvestor'] ?? 'Investor';
        $isRegistration = (bool)($post['is_registration'] ?? false);

        // RoI discount — validate from DB (same guard as createPayment)
        $roi_code            = trim($post['roi_code']    ?? '');
        $roi_percent         = 0.0;
        $roi_discount_amount = 0.0;

        if (!empty($roi_code)) {
            $roiRecord = $this->roiCodeModel
                ->where('code', strtoupper($roi_code))
                ->where('is_active', 1)
                ->first();
            if ($roiRecord) {
                $roi_percent         = (float)$roiRecord['roi_percent'];
                $roi_discount_amount = $amount * ($roi_percent / 100);
            } else {
                $roi_code = '';   // invalid — discard
            }
        }

        $coupon_amount = (float)($post['coupon_amount'] ?? 0);

        // TDS: 0% for first-time broker registration, 1% for everyone else
        $isFirstTimeBroker = ($boi === 'Broker' && $isRegistration);
        $tds_percentage    = ($isFirstTimeBroker || $isRegistration) ? 0.00 : 1.00;
        $tds_base          = max(0, $amount - $roi_discount_amount);
        $tds_amount        = round($tds_base * ($tds_percentage / 100), 2);

        // Balance = gross − amount_paid − TDS − roi discount − coupon
        // amount_paid (net sent by frontend) already has TDS deducted,
        // so balance = billed − paid − tds − roi − coupon, floored at 0
        $brokerCredit       = ($post['upgradeToInvestor'] ?? '0') === '1' ? 5100 : 0;
        $calculated_balance = max(0, $amount - $amount - $tds_amount - $roi_discount_amount - $coupon_amount - $brokerCredit);
        // Note: for a full Gateway payment amount_paid == amount so principal balance
        // after deducting TDS, discounts and broker credit is stored here.
        $calculated_balance = max(0, $amount - $tds_amount - $roi_discount_amount - $coupon_amount - $brokerCredit);

        // ── Create a PENDING payment record so we can reconcile on callback ───
        $nextSaleId = $this->_nextSaleId();

        $pendingData = [
            'sale_id'               => $nextSaleId,
            'id_user'               => $userid,
            'project_id'            => $projectId,
            'transaction_id'        => $merchantTxnNo,
            'amount_billed'         => $amount,
            'tds_percentage'        => $tds_percentage,
            'tds_amount'            => $tds_amount,
            'amount_paid'           => $amount,
            'sold_units'            => $soldUnits,
            'balance'               => $calculated_balance,
            'payment_method'        => 'Payment Gateway',
            'broker_investor'       => $boi,
            'sponsor_id'            => session()->get('sponsor'),
            'payment_date'          => date('Y-m-d H:i:s'),
            'notes'                 => 'PG_PENDING|tranCtx=' . ($pgResponse['tranCtx'] ?? ''),
            'is_coupon'             => $coupon_amount > 0 ? '1' : '0',
            'coupon_applied_amount' => $coupon_amount,
            'roi_code'              => $roi_code,
            'roi_percent'           => $roi_percent,
            'roi_discount_amount'   => $roi_discount_amount,
            'status'                => 'Pending',
            'payment_pic'           => 'uploads/pg_pending.png',
        ];

        $this->paymentModel->insert($pendingData);

        // ── Build the final browser redirect URL ──────────────────────────────
        $tranCtx     = $pgResponse['tranCtx'];
        $redirectUrl = $redirectBase . '?tranCtx=' . urlencode($tranCtx);

        return $this->response->setJSON([
            'success'      => true,
            'redirect_url' => $redirectUrl,
            'sale_id'      => $nextSaleId,
            'csrf'         => $this->_pgCsrfData($security),
        ]);
    }


    /**
     * Gateway Callback / Return URL — PhiCommerce POSTs the result here after
     * the user completes (or abandons) payment on the gateway page.
     *
     * Route:  POST payments/gateway-callback
     * Maps to: returnURL sent in initiateGatewayPayment()
     */
    /**
     * Gateway Callback — receives the browser POST from PhiCommerce after payment.
     *
     * PhiCommerce redirects the USER'S BROWSER back here via a cross-site POST.
     * Because it is cross-site, the session cookie is blocked by SameSite policy,
     * so we NEVER touch the session here. Instead we:
     *   1. Parse and validate the result
     *   2. Update the payment record in the DB (status, txn ID, notes)
     *   3. Send the ack email (user data comes from DB, not session)
     *   4. Redirect to gatewayReturn() via GET — that runs in the normal browser
     *      session and is where flash messages / session updates happen.
     *
     * Route (POST, CSRF-excluded):  payments/gateway-callback
     */
    /**
     * Gateway Callback — receives the browser POST from PhiCommerce.
     *
     * HOW PhiCommerce works:
     *   1. PhiCommerce POSTs payment result to this returnURL from their server.
     *   2. They then render YOUR response page in the user's browser.
     *
     * So a PHP redirect() header here is followed by PhiCommerce's SERVER,
     * not the user's browser — the browser never gets it, session is lost.
     *
     * FIX: Return a plain HTML page with window.location.replace() so the
     * BROWSER performs a GET navigation to gatewayReturn(). That GET request
     * is same-site, the session cookie is sent, and the user stays logged in.
     *
     * Route (POST, CSRF-excluded):  payments/gateway-callback
     */
    public function gatewayCallback()
    {
        // ── Parse PhiCommerce POST (JSON body or URL-encoded) ─────────────────
        $rawBody = $this->request->getBody();
        $params  = [];

        if (!empty($rawBody)) {
            $decoded = json_decode($rawBody, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                $params = array_merge($decoded, $decoded['responseParams'] ?? []);
            } else {
                parse_str($rawBody, $params);
            }
        }
        foreach ($this->request->getPost() as $k => $v) {
            $params[$k] = $v;
        }

        log_message('info', '[PG Callback] ' . json_encode($params));

        // ── Extract key fields ─────────────────────────────────────────────────
        $status        = $params['status']          ?? ($params['txnStatus']       ?? '');
        $responseCode  = $params['responseCode']    ?? ($params['txnResponseCode'] ?? '');
        $merchantTxnNo = $params['merchantTxnNo']   ?? '';
        $paymentId     = $params['paymentID']       ?? ($params['txnAuthID']       ?? '');
        $txnId         = $params['txnID']           ?? '';
        $paymentMode   = $params['paymentMode']     ?? 'Payment Gateway';
        $addlParam2    = $params['addlParam2']      ?? '';
        $failReason    = $params['respDescription'] ?? ($params['txnRespDescription'] ?? 'Payment was not completed.');

        // ── Find the pending record ────────────────────────────────────────────
        $payment = $this->paymentModel
            ->where('transaction_id', $merchantTxnNo)
            ->where('status', 'Pending')
            ->first();

        if (!$payment) {
            log_message('error', '[PG Callback] No pending record for txnNo: ' . $merchantTxnNo);
            return $this->_pgBrowserRedirect(
                site_url('payments/gateway-return?pg_result=notfound&txn=' . urlencode($merchantTxnNo))
            );
        }

        $paymentDbId = $payment['id'];
        $userId      = $payment['id_user'];

        // ── Unpack addlParam2 ─────────────────────────────────────────────────
        $extras          = explode('|', $addlParam2);
        $upgradeToBroker = $extras[4] ?? '0';

        // ── Determine outcome ──────────────────────────────────────────────────
        $isSuccess = (
            strtoupper($status) === 'SUC' ||
            $responseCode === '0000'       ||
            $responseCode === '000'
        );

        if ($isSuccess) {
            // ── SUCCESS ────────────────────────────────────────────────────────
            $finalTxnId = $paymentId ?: $merchantTxnNo;

            $this->paymentModel->update($paymentDbId, [
                'transaction_id' => $finalTxnId,
                'notes'          => 'PG_SUCCESS|pgTxnId=' . $txnId . '|pgPayId=' . $paymentId . '|mode=' . $paymentMode,
                'payment_method' => 'Payment Gateway',
                'status'         => 'New',
                'payment_pic'    => 'uploads/pg_auto_confirmed.png',
                'balance'        => 0,
            ]);

            // Update user verified status in DB only — no session touch here
            $udata = ['verified' => '11'];
            if ($upgradeToBroker === '1') {
                $udata['broker_investor'] = 'Investor';
            }
            $this->userModel->update($userId, $udata);

            // Send ack email — fetch user from DB (session not available here)
            $user = $this->userModel->find($userId);
            if ($user) {
                try {
                    $emailService = new \App\Services\EmailService();
                    $emailService->sendPaymentAckEmail(
                        $user['email'],
                        $finalTxnId,
                        $payment['amount_billed'],
                        $payment['amount_paid'],
                        'Payment Gateway (' . $paymentMode . ')',
                        trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? ''))
                    );
                } catch (\Exception $e) {
                    log_message('error', '[PG Callback] Email failed: ' . $e->getMessage());
                }
            }

            // Return HTML page that makes the BROWSER do a GET to gatewayReturn()
            // This preserves the session cookie (same-site GET, SameSite=Lax is fine)
            return $this->_pgBrowserRedirect(
                site_url('payments/gateway-return?pg_result=success&txn=' . urlencode($finalTxnId))
            );

        } else {
            // ── FAILURE / CANCELLED ────────────────────────────────────────────
            $this->paymentModel->update($paymentDbId, [
                'notes'  => 'PG_FAILED|code=' . $responseCode . '|reason=' . $failReason,
                'status' => 'Rejected',
            ]);

            return $this->_pgBrowserRedirect(
                site_url('payments/gateway-return?pg_result=failed&reason=' . urlencode($failReason))
            );
        }
    }


    /**
     * Gateway Return — GET endpoint the browser hits after gatewayCallback()
     * redirects it here.
     *
     * At this point the browser is making a normal same-site GET request,
     * so the session cookie is present and the user is still logged in.
     * We read the result from the query string, set flash/session data,
     * and redirect to the appropriate page.
     *
     * Route (GET):  payments/gateway-return
     */
    public function gatewayReturn()
    {
        $result = $this->request->getGet('pg_result');   // success | failed | notfound
        $txnId  = $this->request->getGet('txn');
        $reason = $this->request->getGet('reason');

        switch ($result) {
            case 'success':
                // Sync session verified flag so the user doesn't see stale UI
                session()->set('verified', '11');
                session()->setFlashdata('success',
                    'Your online payment was successful! ' .
                    'Payment ID: <strong>' . esc($txnId) . '</strong>. ' .
                    'Your payment is now under verification by our accounts team.'
                );
                return redirect()->to(site_url('payments/acknowledge'));

            case 'failed':
                session()->setFlashdata('error',
                    'Payment was not completed. ' .
                    ($reason ? 'Reason: ' . esc($reason) . '. ' : '') .
                    'Please try again or choose a different payment method.'
                );
                return redirect()->to(site_url('properties/purchase'));

            case 'notfound':
            default:
                session()->setFlashdata('error',
                    'Payment reference not found. If money was deducted, please contact support with your transaction ID: ' . esc($txnId)
                );
                return redirect()->to(site_url('payments/acknowledge'));
        }
    }


    // ── Private helpers ───────────────────────────────────────────────────────

    /**
     * Returns a fresh CSRF token array for JSON responses.
     * Follows the same pattern used in applyRoi() / applyDiscount().
     */
    /**
     * Returns a minimal HTML page that redirects the BROWSER via window.location.
     *
     * Use this instead of redirect() inside gatewayCallback() because
     * PhiCommerce renders our response HTML in the user's browser — a PHP
     * Location header would be consumed by PhiCommerce's server, not the browser.
     */
    private function _pgBrowserRedirect(string $url): string
    {
        // Escape URL for safe embedding in HTML/JS
        $safeUrl = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
        return <<<HTML
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0;url={$safeUrl}">
    <title>Redirecting…</title>
</head>
<body>
    <p>Processing your payment, please wait…</p>
    <script>window.location.replace("{$safeUrl}");</script>
</body>
</html>
HTML;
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
    
}