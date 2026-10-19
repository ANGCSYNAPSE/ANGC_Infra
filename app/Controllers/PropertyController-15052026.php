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

        // Diagnostic trace — exposed in the response as `_pricing_debug` so
        // we can verify the tier walk is doing what we expect.
        $debug = [
            'base_price'      => $basePrice,
            'units_sold_db'   => $approvedSold,
            'new_sold_added'  => $newSold,
            'effective_sold'  => $effectiveSold,
            'total_units'     => $totalUnits,
            'tier_count'      => 0,
            'tier_walk'       => [],
            'next_unit_number'=> 0,
        ];

        // ── 2. Load all tiers for this project ────────────────────────────────
        $tiers = $db->table('project_pricing_tiers')
            ->where('project_id', $project['id'])
            ->orderBy('start_unit', 'ASC')
            ->get()
            ->getResultArray();

        $debug['tier_count'] = count($tiers);

        $currentPrice = $basePrice;
        $activeTier   = null;
        $stepsTakenInActiveTier = 0;
        $activeTierStart = 1;
        $activeTierEnd   = $totalUnits;
        $activeStep      = $defaultStep;

        // The "next unit number" is what we look up in the tier table —
        // it's the unit number the next buyer will be allotted.
        $nextUnitNumber = $effectiveSold + 1;
        $debug['next_unit_number'] = $nextUnitNumber;

        if (!empty($tiers)) {
            foreach ($tiers as $t) {
                $tStart = (int)$t['start_unit'];
                $tEnd   = (int)$t['end_unit'];
                $tStep  = max(1, (int)($t['increase_step'] ?? $defaultStep));
                $tValue = (float)$t['increase_value'];
                $tType  = $t['increase_type'];

                $priceBefore = $currentPrice;

                // ── Boundary-based bump counting ──────────────────────────
                // Each tier defines step-boundaries at:
                //     tStart, tStart + tStep, tStart + 2*tStep, ...
                //     up to (but not exceeding) tEnd.
                // The price for any unit N >= a boundary B uses the bumped
                // price (the increase is applied as soon as a buyer is allotted
                // unit B). So:
                //
                //   - If the next-to-be-sold unit hasn't reached tStart yet,
                //     no boundary in this tier has been crossed.
                //   - Otherwise, count boundaries in [tStart, min(nextUnit, tEnd)].
                $bumps = 0;
                if ($nextUnitNumber >= $tStart) {
                    // The "highest unit considered" is bounded by both nextUnit
                    // (we don't apply future bumps) and tEnd (don't go past
                    // this tier into the next one's territory).
                    $highestConsidered = min($nextUnitNumber, $tEnd);
                    // boundaries are at tStart + i*tStep for i = 0,1,2,...
                    // count of i such that tStart + i*tStep <= highestConsidered
                    //   <=> i <= (highestConsidered - tStart) / tStep
                    //   count = floor((highestConsidered - tStart) / tStep) + 1
                    $bumps = intdiv($highestConsidered - $tStart, $tStep) + 1;
                }

                for ($i = 0; $i < $bumps; $i++) {
                    if ($tType === 'percentage') {
                        $currentPrice += $currentPrice * ($tValue / 100);
                    } else {
                        $currentPrice += $tValue;
                    }
                }

                $isActive = ($nextUnitNumber >= $tStart && $nextUnitNumber <= $tEnd);
                $debug['tier_walk'][] = [
                    'tier_id'         => (int)$t['id'],
                    'range'           => "$tStart-$tEnd",
                    'step'            => $tStep,
                    'increase'        => $tValue . ($tType === 'percentage' ? '%' : ' flat'),
                    'bumps_applied'   => $bumps,
                    'price_before'    => $priceBefore,
                    'price_after'     => $currentPrice,
                    'is_active'       => $isActive,
                ];

                // Identify the active tier (where the next unit lives)
                if ($isActive) {
                    $activeTier             = $t;
                    $activeTierStart        = $tStart;
                    $activeTierEnd          = $tEnd;
                    $activeStep             = $tStep;
                    // For "step left" math we need: how many step-bumps have
                    // we already taken in this tier? = bumps for this tier - 0.
                    // But we want the next-bump boundary, which is at
                    // tStart + bumps * tStep.
                    $stepsTakenInActiveTier = $bumps;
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
        // With boundary-based counting, the most recent boundary in the active
        // tier was crossed at:    activeTierStart + (bumps - 1) * activeStep
        // The next boundary is at: activeTierStart + bumps * activeStep
        // Units between the next-unit-number (effectiveSold + 1) and the next
        // boundary − 1 share the current price.
        if ($stepsTakenInActiveTier > 0) {
            $nextBoundary = $activeTierStart + $stepsTakenInActiveTier * $activeStep;
            $stepLeft = max(0, $nextBoundary - ($effectiveSold + 1));
        } else {
            // Active tier hasn't been entered yet (shouldn't happen unless
            // tier ranges don't cover unit 1). Use a defensive value.
            $stepLeft = max(0, $activeTierStart - ($effectiveSold + 1));
        }

        // Don't exceed the active tier's end or the total project headroom
        $unitsLeftInTier   = max(0, $activeTierEnd - $effectiveSold);
        $unitsLeftTotal    = max(0, $totalUnits     - $effectiveSold);
        $stepLeft          = min($stepLeft, $unitsLeftInTier, $unitsLeftTotal);

        // ── 4. PRICE PROMOTION ────────────────────────────────────────────────
        // Per business rule: the user always sees a fixed lot of MAX_LOT (10)
        // units at the displayed price. If the current step has fewer than
        // MAX_LOT units left, advance the displayed price to the *next* step
        // (or next tier, if we're crossing a tier boundary) so the entire
        // 10-unit lot is quoted at the higher rate. The residual units in the
        // current step + balance units from the next step all transact at the
        // promoted price.
        //
        // No promotion when:
        //   - the current step already has MAX_LOT or more left, OR
        //   - total project headroom < MAX_LOT (project nearing sold-out — the
        //     user will buy the leftover at whatever the current price is)
        $MAX_LOT         = 10;     // mirrors PaymentController::MAX_UNITS_PER_TXN_DEFAULT
        $displayPrice    = $currentPrice;
        $displayStepLeft = $stepLeft;
        $promoted        = false;
        $nextTierPrice   = null;
        $nextTierLabel   = null;

        if ($stepLeft > 0
            && $stepLeft < $MAX_LOT
            && $unitsLeftTotal >= $MAX_LOT) {

            // Determine the next tier — usually the same one (next step uses
            // same rule), but if crossing into a new tier, use that tier's rule.
            $afterResidualSold = $effectiveSold + $stepLeft;
            $nextTier          = $activeTier;
            if ($activeTier && $afterResidualSold >= $activeTierEnd && !empty($tiers)) {
                foreach ($tiers as $t) {
                    if ($afterResidualSold + 1 >= (int)$t['start_unit']
                        && $afterResidualSold + 1 <= (int)$t['end_unit']) {
                        $nextTier = $t;
                        break;
                    }
                }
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
                $nextTierPrice = (int) round($displayPrice);
            }

            // The displayed lot at the promoted price = MAX_LOT (or fewer if
            // total project headroom is the binding limit).
            $displayStepLeft = min($MAX_LOT, $unitsLeftTotal);
            $promoted        = true;
        }

        // Fetch first Khasra with available units (unchanged from legacy)
        $khasra = $db->table('project_khasra_details')
                     ->where('project_id', $project['id'])
                     ->where('total_units > units_sold')
                     ->orderBy('id', 'ASC')
                     ->limit(1)
                     ->get()->getRowArray();

        // ── Populate response fields ──────────────────────────────────────────
        // When promoted: current_value is the next tier's price, the user can
        // buy a full MAX_LOT at that price, and the residual + balance all sell
        // at the promoted rate.
        // When NOT promoted: current_value is the current lot's price, and
        // units_left_at_current_step shows units left in this 500-unit lot.
        // Per-unit cost is rounded to the nearest rupee — we don't want
        // floating-point cents on the customer-facing display or in the
        // amount that ultimately reaches the payment gateway.
        $displayPriceInt = (int) round($displayPrice);
        $project['current_value']                = number_format($displayPriceInt, 0, '.', '');
        $project['current_value_raw']            = $displayPriceInt;
        $project['effective_units_sold']         = $effectiveSold;
        $project['units_left_total']             = $unitsLeftTotal;
        $project['units_left_at_current_step']   = $displayStepLeft;
        $project['price_available_units']        = $displayStepLeft;     // legacy alias
        $project['khasra_no']                    = $khasra ? $khasra['khasra_no'] : 'N/A';
        $project['current_status']               = ($unitsLeftTotal > 0) ? 'Available' : 'SoldOut';
        $project['price_promoted']               = $promoted;
        $project['next_tier_price']              = $nextTierPrice;
        if ($promoted && $nextTierLabel) {
            $project['current_tier_id']    = 0;
            $project['current_tier_label'] = $nextTierLabel;
        } else {
            $project['current_tier_id']    = $activeTier ? (int)$activeTier['id'] : 0;
            $project['current_tier_label'] = $activeTier
                ? 'Tier ' . $activeTier['id'] . ' (' . $activeTierStart . '-' . $activeTierEnd . ')'
                : 'Default (legacy)';
        }

        // Diagnostic — inspect this in the AJAX response or browser DevTools
        // to verify the tier walk read all rows from project_pricing_tiers.
        // If `tier_count = 0` here, the table query returned no rows for this
        // project_id (mismatched id, table empty, or DB connection issue).
        $debug['final_price']      = $currentPrice;
        $debug['displayed_price']  = $displayPrice;
        $debug['promoted']         = $promoted;
        $debug['active_tier']      = $activeTier ? (int)$activeTier['id'] : null;
        $debug['step_left_raw']    = $stepLeft;
        $debug['step_left_shown']  = $displayStepLeft;
        $project['_pricing_debug'] = $debug;
    }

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