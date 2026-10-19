<?php

namespace App\Controllers;
use CodeIgniter\I18n\Time;

use App\Models\PropertyModel;
use App\Models\PropertyDataTableModel;
use App\Models\SaleModel;
use App\Models\ProjectModel;
use App\Models\UserModel;
use App\Models\PaymentModel;
use App\Models\RegistryDateModel;

class PropertyController extends BaseController
{
    protected $propertyModel;
    protected $propertyDataModel;
    protected $saleModel;
    protected $projectModel;
    protected $userModel;
    protected $paymentModel;
    protected $registryDateModel;

    public function __construct()
    {
        $this->propertyModel = new PropertyModel();
        $this->propertyDataModel = new PropertyDataTableModel();
        $this->saleModel = new SaleModel();
        $this->projectModel = new ProjectModel();
        $this->userModel = new UserModel();
        $this->paymentModel = new PaymentModel();
        $this->registryDateModel = new RegistryDateModel();
    }

    /**
     * Display all properties with final calculated prices
     */
    public function index()
    {
        $properties = $this->propertyModel->findAll();
        
        foreach ($properties as &$property) {
            $property['final_price'] = $this->propertyModel->getFinalPrice($property['id']);
        }

        $data = [
            'title' => 'Manage Properties',
            'properties' => $properties
        ];

        return view('templates/header', $data)
             . view('properties/index', $data)
             . view('templates/footer');
    }

    /**
     * Purchase Property Page with corrected tiered pricing and availability.
     * Handles the logic for Broker registration status and initial payments.
     */
    public function purchaseProperty()
    {
        $userid = esc(session()->get('user_id'));
        $user = $this->userModel->find($userid);
        if (!$user){
            session()->setFlashdata('error', 'ERROR P01: User Profile Error.');
            return redirect()->to('/dashboard');
        }

        if (!$user['ref_code'] || !$user['sponsor_id']){
            session()->setFlashdata('error', 'ERROR P02: Registration Incomplete.');
            return redirect()->to('/dashboard');
        }

        // Logic for first payment: Check if user has any recorded payments
        // This determines if a Broker has paid their 8100 registration fee.
        $history = $this->paymentModel->where('id_user', $userid)->first();
        $previous = $history ? 'YES' : 'NO';

        // Get All Projects
        $projects = $this->projectModel->findAll();
        $db = \Config\Database::connect();
        
        foreach($projects as &$project){
            $this->_calculateProjectPricing($project, $db);
        }

        $data = [
            'title'               => 'Purchase Units',
            'projects'            => $projects,
            'brokerinvestor'      => $user['broker_investor'], // 'Broker' or 'Investor'
            'previousPurchase'    => $previous,                // 'YES' or 'NO'
            'userId'              => $userid,
            'sponsor'             => session()->get('sponsor'),
            'isPartialPayAllowed' => (int)($user['set_partial_payment'] ?? 0), // 1 = Part Payment tile visible
        ];

        return view('properties/purchase', $data);
    }

    /**
     * AJAX Helper for individual project data with Step-based Tiers
     */
    public function getProject($id = null)
    {
        if ($id === null) {
            $id = $this->request->getUri()->getSegment(3);
        }

        if (empty($id)) {
            return $this->response->setJSON(['error' => 'Project ID is missing'])->setStatusCode(400);
        }

        $project = $this->projectModel->find($id);
        if (!$project) return $this->response->setJSON(['error' => 'Project not found'])->setStatusCode(404);

        $db = \Config\Database::connect();
        $this->_calculateProjectPricing($project, $db);
        
        if (isset($project['project_images']) && is_string($project['project_images'])) {
            $project['project_images'] = json_decode($project['project_images'], true);
        }

        return $this->response->setJSON($project);
    }

    /**
     * PRIVATE: Tier-aware pricing for the project, counting both Approved
     * AND New (in-queue) payments toward the effective sold count, so
     * pricing reacts the moment a buyer's payment lands in the queue —
     * not only after admin verification.
     *
     * Rules:
     *   - Effective sold = projects.units_sold (Approved) + sum of sold_units
     *     from payments where status='New' (paid but pending verification).
     *     Pending and Rejected rows are excluded.
     *   - Price walks every completed step within each tier the project has
     *     traversed so far. Each step bumps the price by the tier's
     *     increase_value (percentage or amount). Step size comes from the
     *     tier row's increase_step column (falls back to 500 if missing).
     *   - When a transaction crosses a step boundary the front-end will
     *     warn the user; the per-unit price returned here is what the
     *     *next* committed unit costs.
     *
     * Returns enriched fields on the project row:
     *   - current_value             : per-unit price formatted ("110,550.00")
     *   - current_value_raw         : per-unit price as float (110550.00)
     *   - effective_units_sold      : units_sold + sum(New payments)
     *   - units_left_total          : total inventory left
     *   - units_left_at_current_step / price_available_units : per-step inventory
     *   - current_tier_id / current_tier_label : active tier metadata
     *   - khasra_no                 : first available khasra (existing behaviour)
     *   - current_status            : 'Available' | 'SoldOut'
     */
    private function _calculateProjectPricing(&$project, $db) {
        $approvedSold = (int)$project['units_sold'];
        $basePrice    = (float)$project['unit_base_price'];
        $totalUnits   = (int)$project['total_units'];
        $defaultStep  = 500;

        // ── 1. Effective sold count (Approved + New) ──────────────────────────
        // `projects.units_sold` is updated only when a payment is marked
        // Approved by accounts. Payments in 'New' status are paid but not
        // yet verified — they should still count toward pricing.
        $newRow = $db->table('payments')
            ->selectSum('sold_units', 'newSold')
            ->where('project_id', $project['id'])
            ->where('status', 'New')
            ->get()
            ->getRowArray();
        $newSold = (int)($newRow['newSold'] ?? 0);

        $effectiveSold = $approvedSold + $newSold;
        if ($effectiveSold > $totalUnits) $effectiveSold = $totalUnits;

        // ── 2. Load all tiers for this project ────────────────────────────────
        $tiers = $db->table('project_pricing_tiers')
            ->where('project_id', $project['id'])
            ->orderBy('start_unit', 'ASC')
            ->get()
            ->getResultArray();

        $currentPrice = $basePrice;
        $activeTier   = null;
        $stepsTakenInActiveTier = 0;
        $activeTierStart = 1;
        $activeTierEnd   = $totalUnits;
        $activeStep      = $defaultStep;

        // The "next unit number" is what we look up in the tier table —
        // it's the unit number the next buyer will be allotted.
        $nextUnitNumber = $effectiveSold + 1;

        if (!empty($tiers)) {
            foreach ($tiers as $t) {
                $tStart = (int)$t['start_unit'];
                $tEnd   = (int)$t['end_unit'];
                $tStep  = max(1, (int)($t['increase_step'] ?? $defaultStep));
                $tValue = (float)$t['increase_value'];
                $tType  = $t['increase_type'];

                // How many units have crossed into this tier so far?
                //  - If effectiveSold >= tEnd → entire tier traversed.
                //  - Else if effectiveSold >= tStart - 1 → partially in this tier.
                //  - Else → tier untouched.
                $unitsCounted = ($effectiveSold >= $tEnd)
                    ? ($tEnd - $tStart + 1)
                    : max(0, $effectiveSold - ($tStart - 1));

                $stepsCompleted = intdiv($unitsCounted, $tStep);

                for ($i = 0; $i < $stepsCompleted; $i++) {
                    if ($tType === 'percentage') {
                        $currentPrice += $currentPrice * ($tValue / 100);
                    } else {
                        $currentPrice += $tValue;
                    }
                }

                // Identify the active tier (where the next unit lives)
                if ($nextUnitNumber >= $tStart && $nextUnitNumber <= $tEnd) {
                    $activeTier             = $t;
                    $activeTierStart        = $tStart;
                    $activeTierEnd          = $tEnd;
                    $activeStep             = $tStep;
                    $stepsTakenInActiveTier = $stepsCompleted;
                }
            }
        } else {
            // ── Legacy fallback when no tier rows exist for this project ──
            // Use a simple step-based increase off the project columns.
            $stepsCompleted = intdiv($effectiveSold, $defaultStep);
            $legacyType  = $project['price_increase_unit'] ?? 'percentage';
            $legacyValue = (float)($project['price_increase_value'] ?? 0);

            for ($i = 0; $i < $stepsCompleted; $i++) {
                if ($legacyType === 'percentage') {
                    $currentPrice += $currentPrice * ($legacyValue / 100);
                } else {
                    $currentPrice += $legacyValue;
                }
            }
            $stepsTakenInActiveTier = $stepsCompleted;
        }

        // ── 3. Per-step headroom: how many units left at this exact price ─────
        // Within the active tier, units between (start + steps*step) and
        // (start + (steps+1)*step - 1) are all at the current price.
        $unitsBeforeNextStep = ($stepsTakenInActiveTier + 1) * $activeStep;
        $stepLeft = max(0, ($activeTierStart - 1) + $unitsBeforeNextStep - $effectiveSold);

        // Don't exceed the active tier's end or the total project headroom
        $unitsLeftInTier   = max(0, $activeTierEnd - $effectiveSold);
        $unitsLeftTotal    = max(0, $totalUnits     - $effectiveSold);
        $stepLeft          = min($stepLeft, $unitsLeftInTier, $unitsLeftTotal);

        // Fetch first Khasra with available units (unchanged from legacy)
        $khasra = $db->table('project_khasra_details')
                     ->where('project_id', $project['id'])
                     ->where('total_units > units_sold')
                     ->orderBy('id', 'ASC')
                     ->limit(1)
                     ->get()->getRowArray();

        // ── Populate response fields ──────────────────────────────────────────
        $project['current_value']                = number_format($currentPrice, 2, '.', '');
        $project['current_value_raw']            = round($currentPrice, 2);
        $project['effective_units_sold']         = $effectiveSold;
        $project['units_left_total']             = $unitsLeftTotal;
        $project['units_left_at_current_step']   = $stepLeft;
        $project['price_available_units']        = $stepLeft;       // legacy alias
        $project['khasra_no']                    = $khasra ? $khasra['khasra_no'] : 'N/A';
        $project['current_status']               = ($unitsLeftTotal > 0) ? 'Available' : 'SoldOut';
        $project['current_tier_id']              = $activeTier ? (int)$activeTier['id'] : 0;
        $project['current_tier_label']           = $activeTier
            ? ('Tier ' . $activeTier['id'] . ' (' . $activeTierStart . '-' . $activeTierEnd . ')')
            : 'Default (legacy)';
    }
    // /**
    //  * PRIVATE: Tier-aware pricing for the project.
    //  * Updated to include next_tier_cost for management forecasting.
    //  */
    // private function _calculateProjectPricing(&$project, $db) {
    //     $approvedSold = (int)$project['units_sold'];
    //     $basePrice    = (float)$project['unit_base_price'];
    //     $totalUnits   = (int)$project['total_units'];
    //     $defaultStep  = 500;

    //     // ── 1. Effective sold count (Approved + New) ──────────────────────────
    //     $newRow = $db->table('payments')
    //         ->selectSum('sold_units', 'newSold')
    //         ->where('project_id', $project['id'])
    //         ->where('status', 'New')
    //         ->get()
    //         ->getRowArray();
    //     $newSold = (int)($newRow['newSold'] ?? 0);

    //     $effectiveSold = $approvedSold + $newSold;
    //     if ($effectiveSold > $totalUnits) $effectiveSold = $totalUnits;

    //     // ── 2. Load all tiers for this project ────────────────────────────────
    //     $tiers = $db->table('project_pricing_tiers')
    //         ->where('project_id', $project['id'])
    //         ->orderBy('start_unit', 'ASC')
    //         ->get()
    //         ->getResultArray();

    //     $currentPrice = $basePrice;
    //     $activeTier   = null;
    //     $stepsTakenInActiveTier = 0;
    //     $activeTierStart = 1;
    //     $activeTierEnd   = $totalUnits;
    //     $activeStep      = $defaultStep;

    //     $nextUnitNumber = $effectiveSold + 1;

    //     if (!empty($tiers)) {
    //         foreach ($tiers as $t) {
    //             $tStart = (int)$t['start_unit'];
    //             $tEnd   = (int)$t['end_unit'];
    //             $tStep  = max(1, (int)($t['increase_step'] ?? $defaultStep));
    //             $tValue = (float)$t['increase_value'];
    //             $tType  = $t['increase_type'];

    //             $unitsCounted = ($effectiveSold >= $tEnd)
    //                 ? ($tEnd - $tStart + 1)
    //                 : max(0, $effectiveSold - ($tStart - 1));

    //             $stepsCompleted = intdiv($unitsCounted, $tStep);

    //             for ($i = 0; $i < $stepsCompleted; $i++) {
    //                 if ($tType === 'percentage') {
    //                     $currentPrice += $currentPrice * ($tValue / 100);
    //                 } else {
    //                     $currentPrice += $tValue;
    //                 }
    //             }

    //             if ($nextUnitNumber >= $tStart && $nextUnitNumber <= $tEnd) {
    //                 $activeTier             = $t;
    //                 $activeTierStart        = $tStart;
    //                 $activeTierEnd          = $tEnd;
    //                 $activeStep             = $tStep;
    //                 $stepsTakenInActiveTier = $stepsCompleted;
    //             }
    //         }
    //     } else {
    //         // Legacy fallback
    //         $stepsCompleted = intdiv($effectiveSold, $defaultStep);
    //         $legacyType  = $project['price_increase_unit'] ?? 'percentage';
    //         $legacyValue = (float)($project['price_increase_value'] ?? 0);

    //         for ($i = 0; $i < $stepsCompleted; $i++) {
    //             if ($legacyType === 'percentage') {
    //                 $currentPrice += $currentPrice * ($legacyValue / 100);
    //             } else {
    //                 $currentPrice += $legacyValue;
    //             }
    //         }
    //         $stepsTakenInActiveTier = $stepsCompleted;
    //         $activeTier = ['increase_type' => $legacyType, 'increase_value' => $legacyValue];
    //     }

    //     // ── 3. Calculate Next Tier Cost ───────────────────────────────────────
    //     // We look at the "activeTier" (or legacy settings) to see what the price 
    //     // will become once the current step is exhausted.
    //     $nextTierPrice = $currentPrice;
    //     if ($activeTier) {
    //         $nValue = (float)($activeTier['increase_value'] ?? 0);
    //         $nType  = $activeTier['increase_type'] ?? 'percentage';

    //         if ($nType === 'percentage') {
    //             $nextTierPrice += $nextTierPrice * ($nValue / 100);
    //         } else {
    //             $nextTierPrice += $nValue;
    //         }
    //     }

    //     // ── 4. Per-step headroom ─────────────────────────────────────────────
    //     $unitsBeforeNextStep = ($stepsTakenInActiveTier + 1) * $activeStep;
    //     $stepLeft = max(0, ($activeTierStart - 1) + $unitsBeforeNextStep - $effectiveSold);

    //     $unitsLeftInTier   = max(0, $activeTierEnd - $effectiveSold);
    //     $unitsLeftTotal    = max(0, $totalUnits     - $effectiveSold);
    //     $stepLeft          = min($stepLeft, $unitsLeftInTier, $unitsLeftTotal);

    //     $khasra = $db->table('project_khasra_details')
    //                  ->where('project_id', $project['id'])
    //                  ->where('total_units > units_sold')
    //                  ->orderBy('id', 'ASC')
    //                  ->limit(1)
    //                  ->get()->getRowArray();

    //     // ── Populate response fields ──────────────────────────────────────────
    //     $project['current_value']                = number_format($currentPrice, 2, '.', '');
    //     $project['current_value_raw']            = round($currentPrice, 2);
        
    //     // New fields for management
    //     $project['next_tier_price']               = number_format($nextTierPrice, 2, '.', '');
    //     $project['next_tier_price_raw']           = round($nextTierPrice, 2);

    //     $project['effective_units_sold']         = $effectiveSold;
    //     $project['units_left_total']             = $unitsLeftTotal;
    //     $project['units_left_at_current_step']   = $stepLeft;
    //     $project['price_available_units']        = $stepLeft;
    //     $project['khasra_no']                    = $khasra ? $khasra['khasra_no'] : 'N/A';
    //     $project['current_status']               = ($unitsLeftTotal > 0) ? 'Available' : 'SoldOut';
    //     $project['current_tier_id']              = $activeTier && isset($activeTier['id']) ? (int)$activeTier['id'] : 0;
    //     $project['current_tier_label']           = $activeTier && isset($activeTier['id'])
    //         ? ('Tier ' . $activeTier['id'] . ' (' . $activeTierStart . '-' . $activeTierEnd . ')')
    //         : 'Default (legacy)';
    // }

    public function purchaseHistory() {
        $user_id = esc(session()->get('user_id'));
        $history = $this->paymentModel->findAllUserPayments($user_id);
        $data = [
            'title' => 'Purchase History',
            'payments' => $history
        ];
        return view('properties/purchasehistory', $data);
    }

    public function SoldPropertyList() {
        $history = $this->paymentModel->findAllSoldProperties();
        $data = [
            'title' => 'Sold Properties',
            'payments' => $history
        ];
        return view('properties/soldproperties', $data);
    }

    public function userPurchaseHistory($id = null) {
        $data = ['title' => 'User Purchase History'];
        return view('properties/userpurchasehistory', $data);
    }

    public function registryProcess($year = null, $month = null) {
        if ($this->request->getMethod() === 'POST') {
            $selectedDate = $this->request->getPost('selected_date');
            $selectedSlot = $this->request->getPost('selected_slot');
            $cancelPrevious = $this->request->getPost('cancel_previous');
            $userId = esc(session()->get('user_id'));
            // var_dump($selectedDate);exit();
            if (empty($selectedDate) || empty($selectedSlot)) {
                return redirect()->back()->with('error', 'Please select both a date and a time slot.');
            }

            $db = \Config\Database::connect();
            $builder = $db->table('registry_bookings');

            $existing = $builder->where('booking_date', $selectedDate)
                                ->where('booking_time', $selectedSlot)
                                ->whereIn('status', ['Pending', 'Confirmed', 'Processed'])
                                ->get()->getRow();

            if ($existing) {
                 return redirect()->back()->with('error', 'Sorry, this slot is already booked.');
            }
            
            $today = Time::now('Asia/Kolkata')->toDateString();
            $futureBooking = $builder->where('user_id', $userId)
                                     ->where('booking_date >=', $today)
                                     ->whereIn('status', ['Pending', 'Confirmed'])
                                     ->get()->getRow();
                                     
            if ($futureBooking && $cancelPrevious != '1') {
                return redirect()->back()->withInput()->with('confirm_rebook', true);
            }
            
            if ($futureBooking && $cancelPrevious == '1') {
                $builder->where('id', $futureBooking->id)->update(['status' => 'Cancelled', 'updated_at' => date('Y-m-d H:i:s')]);
            }

            $builder->insert([
                'user_id'      => $userId,
                'booking_date' => $selectedDate,
                'booking_time' => $selectedSlot,
                'status'       => 'Pending',
                'created_at'   => date('Y-m-d H:i:s')
            ]);

            return redirect()->to('/properties/registryprocess')->with('success', 'Registry slot booked!');
        }

        if ($year === null || $month === null) {
            $displayDate = Time::now();
        } else {
            try { $displayDate = Time::createFromDate($year, $month, 1); } catch (\Exception $e) { $displayDate = Time::now(); }
        }
        
        $startDate = $displayDate->toDateString(); 
        $endDate = (clone $displayDate)->addMonths(1)->subDays(1)->toDateString();

        $availableDates = $this->registryDateModel->getMonthlyAvailability($startDate, $endDate);
        
        $db = \Config\Database::connect();
        $existingBookings = $db->table('registry_bookings')
                               ->where('booking_date >=', $startDate)
                               ->where('booking_date <=', $endDate)
                               ->whereIn('status', ['Pending', 'Confirmed', 'Processed'])
                               ->get()->getResultArray();
                               
        $bookedLookup = [];
        foreach ($existingBookings as $booking) {
            $bookedLookup[$booking['booking_date']][$booking['booking_time']] = true;
        }

        $availableDatesFiltered = [];
        foreach ($availableDates as $dateString => $record) {
            if (isset($record['is_available']) && $record['is_available'] == 1) {
                $slots = [];
                if (!empty($record['time_slots'])) {
                    $rawSlots = json_decode($record['time_slots'], true);
                    if (is_array($rawSlots)) {
                        foreach ($rawSlots as $time) {
                            $slots[] = ['time' => $time, 'booked' => isset($bookedLookup[$dateString][$time])];
                        }
                    }
                }
                if (!empty($slots)) $availableDatesFiltered[$dateString] = $slots; 
            }
        }
        
        $now = Time::now();
        $minSelectableDate = $now->addDays(7)->toDateString(); 

        $data = [
            'availableDates' => $availableDatesFiltered, 
            'displayYear' => $displayDate->getYear(),
            'displayMonth' => $displayDate->getMonth(),
            'currentMonthTime' => $now, 
            'minSelectableDate' => $minSelectableDate,
        ];

        return view('properties/registryprocess', $data);
    }

    /**
     * POST  payments/savetdschallan
     * Saves TDS challan number, payment date, and uploads challan + receipt files.
     * Marks tds_status = 'Paid' on the payments row.
     */
    public function saveTdsChallan()
    {
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid request.'])->setStatusCode(400);
        }

        $paymentId  = (int) $this->request->getPost('payment_id');
        $challanNo  = trim($this->request->getPost('tds_challan_no'));
        $payDate    = trim($this->request->getPost('tds_payment_date'));

        // Basic validation
        if (!$paymentId || !$challanNo || !$payDate) {
            return $this->response->setJSON(['success' => false, 'message' => 'All fields are required.']);
        }

        // Validate date format (YYYY-MM-DD or DD-MM-YYYY accepted)
        $parsedDate = date_create_from_format('d-m-Y', $payDate);
        if (!$parsedDate) {
            $parsedDate = date_create_from_format('Y-m-d', $payDate);
        }
        if (!$parsedDate) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid date format. Use DD-MM-YYYY.']);
        }
        $formattedDate = $parsedDate->format('Y-m-d');

        // Verify the payment record belongs to the logged-in user
        $userId  = esc(session()->get('user_id'));
        $payment = $this->paymentModel->find($paymentId);
        if (!$payment || (int)$payment['id_user'] !== (int)$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Payment not found.']);
        }

        if ($payment['tds_status'] === 'Paid') {
            return $this->response->setJSON(['success' => false, 'message' => 'TDS already marked as paid.']);
        }

        // ---- Handle file uploads ----
        $uploadPath = FCPATH . 'public/uploads/tds/';
        if (!is_dir($uploadPath)) {
            mkdir($uploadPath, 0755, true);
        }

        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $maxSize      = 5 * 1024 * 1024; // 5 MB

        $challanFile  = $this->request->getFile('tds_challan_file');
        $receiptFile  = $this->request->getFile('tds_receipt_file');

        foreach (['tds_challan_file' => $challanFile, 'tds_receipt_file' => $receiptFile] as $fieldName => $file) {
            if (!$file || !$file->isValid() || $file->hasMoved()) {
                return $this->response->setJSON(['success' => false, 'message' => 'File upload error for ' . $fieldName . '.']);
            }
            if (!in_array($file->getMimeType(), $allowedTypes)) {
                return $this->response->setJSON(['success' => false, 'message' => 'Only PDF, JPG and PNG files are allowed.']);
            }
            if ($file->getSize() > $maxSize) {
                return $this->response->setJSON(['success' => false, 'message' => 'File size must not exceed 5 MB.']);
            }
        }

        // Generate unique file names
        $prefix       = 'tds_' . $paymentId . '_' . time();
        $challanExt   = $challanFile->getClientExtension();
        $receiptExt   = $receiptFile->getClientExtension();
        $challanName  = $prefix . '_challan.' . $challanExt;
        $receiptName  = $prefix . '_receipt.' . $receiptExt;

        $challanFile->move($uploadPath, $challanName);
        $receiptFile->move($uploadPath, $receiptName);

        $challanStorePath = 'public/uploads/tds/' . $challanName;
        $receiptStorePath = 'public/uploads/tds/' . $receiptName;

        // ---- Update the payments record ----
        $db = \Config\Database::connect();
        $db->table('payments')->update([
            'tds_challan_no'    => $challanNo,
            'tds_payment_date'  => $formattedDate,
            'tds_status'        => 'Paid',
            'tds_challan_file'  => $challanStorePath,   // store path; add column if missing (see note)
            'tds_receipt_file'  => $receiptStorePath,
        ], ['id' => $paymentId]);

        return $this->response->setJSON(['success' => true, 'message' => 'TDS details saved successfully.']);
    }

    /**
     * GET  payments/gettdsdetails/{id}
     * Returns TDS file paths for the view-only modal (Paid status).
     */
    public function getTdsDetails($id = null)
    {
        if ($id === null) {
            $id = $this->request->getUri()->getSegment(3);
        }

        $userId  = esc(session()->get('user_id'));
        $payment = $this->paymentModel->find((int)$id);

        if (!$payment || (int)$payment['id_user'] !== (int)$userId) {
            return $this->response->setJSON(['success' => false, 'message' => 'Not found.'])->setStatusCode(404);
        }

        return $this->response->setJSON([
            'success'      => true,
            'challan_file' => $payment['tds_challan_file'] ?? '',
            'receipt_file' => $payment['tds_receipt_file'] ?? '',
            'challan_no'   => $payment['tds_challan_no']   ?? '',
            'tds_date'     => $payment['tds_payment_date'] ?? '',
        ]);
    }

    public function AgreementProcess() {
        $data = ['title' => 'Agreement Process'];
        return view('properties/agreementprocess', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Add New Property',
            'validation' => \Config\Services::validation(),
            'property' => null,
            'create' => '0',
        ];
        return view('properties/form', $data);
    }

    public function store()
    {
        $rules = ['name' => 'required', 'location' => 'required', 'area_sq_ft' => 'required|numeric', 'base_price_per_sq_ft' => 'required|numeric'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->propertyModel->save($this->request->getPost());
        return redirect()->to('/properties/list')->with('success', 'Property created successfully.');
    }

    public function edit($id = null)
    {
        $property = $this->propertyModel->find($id);
        if (!$property) return redirect()->to('/properties')->with('error', 'Property not found.');

        $data = ['title' => 'Edit Property', 'property' => $property];
        return view('templates/header', $data) . view('properties/form', $data) . view('templates/footer');
    }

    public function update($id = null)
    {
        $rules = ['name' => 'required', 'location' => 'required', 'area_sq_ft' => 'required|numeric', 'base_price_per_sq_ft' => 'required|numeric', 'status' => 'required'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $this->propertyModel->update($id, $this->request->getPost());
        return redirect()->to('/properties/list')->with('success', 'Property updated successfully.');
    }

    public function delete($id = null)
    {
        $this->propertyModel->delete($id);
        return redirect()->to('/properties')->with('success', 'Property deleted successfully.');
    }

    public function list(){
        return view('properties/list', ['csrf_token' => csrf_token(), 'csrf_hash'  => csrf_hash()]);
    }

    public function soldlist(){
        return view('properties/soldlist', ['csrf_token' => csrf_token(), 'csrf_hash'  => csrf_hash()]);
    }

    public function getRecords()
    {
        $propertyDataModel = new PropertyDataTableModel();
        $recordsTotal = $propertyDataModel->count_all();
        $recordsFiltered = $propertyDataModel->count_filtered();
        $records = $propertyDataModel->get_datatables();
        
        $data = [];
        foreach ($records as $record) {
            $row = [esc($record->id), esc($record->name), esc($record->location), esc($record->area_per_unit).' Mt.', '&#8377; '.esc($record->unit_base_price).'/-', esc($record->status)];
            $data[] = $row;
        }

        return $this->response->setJSON(["draw" => $this->request->getPost('draw'), "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsFiltered, "data" => $data]);
    }

    public function getSoldRecords()
    {
        $propertyDataModel = new PropertyDataTableModel();
        $recordsTotal = $propertyDataModel->count_soldall();
        $recordsFiltered = $propertyDataModel->count_soldfiltered();
        $records = $propertyDataModel->get_solddatatables();
        
        $data = [];
        foreach ($records as $record) {
            $row = [esc($record->id), esc($record->name), esc($record->location), esc($record->area), esc($record->status)];
            $data[] = $row;
        }

        return $this->response->setJSON(["draw" => $this->request->getPost('draw'), "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsFiltered, "data" => $data]);
    }

    public function uploadRegistryForm(){
        return view('registry/uploadregistry', []);
    }

    public function setRegistrySlot(){
        return view('registry/registryslot', []);
    }

    public function registryBookingsList(){
        $data = ['title' => 'Registry Bookings List', 'csrf_token' => csrf_token(), 'csrf_hash' => csrf_hash()];
        return view('registry/bookings_list', $data);
    }

    public function getRegistryBookingsRecords()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('registry_bookings');
        $builder->select('registry_bookings.*, users.name as user_name, users.email as user_email');
        $builder->join('users', 'users.id = registry_bookings.user_id', 'left');
        
        $recordsTotal = $builder->countAllResults(false);
        $records = $builder->orderBy('booking_date', 'DESC')->orderBy('booking_time', 'ASC')->get()->getResult();
        
        $data = [];
        foreach ($records as $record) {
            $badgeClass = 'bg-secondary';
            if ($record->status == 'Pending') $badgeClass = 'bg-warning text-dark';
            if ($record->status == 'Confirmed') $badgeClass = 'bg-success';
            if ($record->status == 'Cancelled') $badgeClass = 'bg-danger';
            if ($record->status == 'Processed') $badgeClass = 'bg-primary';
            if ($record->status == 'Missed') $badgeClass = 'bg-dark';

            $data[] = [
                esc($record->id),
                esc($record->user_name) . '<br><small>' . esc($record->user_email) . '</small>',
                date('d M Y', strtotime($record->booking_date)),
                esc($record->booking_time),
                '<span class="badge ' . $badgeClass . '\">' . esc($record->status) . '</span>',
                date('d M Y h:i A', strtotime($record->created_at))
            ];
        }

        return $this->response->setJSON(["draw" => intval($this->request->getPost('draw')), "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsTotal, "data" => $data]);
    }
}