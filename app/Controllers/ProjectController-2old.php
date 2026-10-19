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
     * UPDATED: Purchase Property Page with corrected availability logic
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

        $history = $this->paymentModel->where('id_user', $userid)->first();
        $previous = $history ? 'YES' : 'NO';

        // Get All Projects
        $projects = $this->projectModel->findAll();
        
        foreach($projects as &$project){
            // FIX: Explicitly calculate available units
            $unitsSold = (int)$project['units_sold']; 
            $totalUnits = (int)$project['total_units'];
            $availableUnits = $totalUnits - $unitsSold;
            
            $project['available_units'] = $availableUnits;
            $project['current_status'] = ($availableUnits > 0) ? 'Available' : 'SoldOut';
            
            // Pricing Calculation
            $basePrice = (float)$project['unit_base_price'];
            $threshold = (int)$project['price_increase_threshold'];
            $incUnit = $project['price_increase_unit']; 
            $incVal = (float)$project['price_increase_value'];

            $priceIncreases = floor($unitsSold / ($threshold ?: 1));
            $currentPrice = $basePrice;
            
            for ($i = 0; $i < $priceIncreases; $i++) {
                if ($incUnit === 'percentage') {
                    $currentPrice += ($currentPrice * ($incVal / 100));
                } else {
                    $currentPrice += $incVal;
                }
            }
            $project['current_value'] = number_format($currentPrice, 2, '.', '');
        }

        $data = [
            'title' => 'Purchase Units', 
            'projects' => $projects,
            'brokerinvestor' => $user['broker_investor'],
            'previousPurchase' => $previous,
            'userId' => $userid,
            'sponsor' => session()->get('sponsor')
        ];

        return view('properties/purchase', $data);
    }

    /**
     * NEW: AJAX Helper for individual project data (Used by purchase.php)
     */
    public function getProject($id)
    {
        $project = $this->projectModel->find($id);
        if (!$project) return $this->response->setJSON(['error' => 'Not found']);

        $unitsSold = (int)$project['units_sold'];
        $totalUnits = (int)$project['total_units'];
        $availableUnits = $totalUnits - $unitsSold;

        $project['available_units'] = $availableUnits;
        $project['current_status'] = ($availableUnits > 0) ? 'Available' : 'SoldOut';

        // Pricing logic
        $basePrice = (float)$project['unit_base_price'];
        $threshold = (int)$project['price_increase_threshold'];
        $incUnit = $project['price_increase_unit'];
        $incVal = (float)$project['price_increase_value'];

        $priceIncreases = floor($unitsSold / ($threshold ?: 1));
        $currentPrice = $basePrice;
        for ($i = 0; $i < $priceIncreases; $i++) {
            if ($incUnit === 'percentage') {
                $currentPrice += ($currentPrice * ($incVal / 100));
            } else {
                $currentPrice += $incVal;
            }
        }

        $project['current_value'] = number_format($currentPrice, 2, '.', '');
        
        if (isset($project['project_images'])) {
            $project['project_images'] = json_decode($project['project_images'], true);
        }

        return $this->response->setJSON($project);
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
        if ($this->request->getMethod() === 'post') {
            $selectedDate = $this->request->getPost('selected_date');
            $selectedSlot = $this->request->getPost('selected_slot');
            $cancelPrevious = $this->request->getPost('cancel_previous');
            $userId = esc(session()->get('user_id'));
            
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
                '<span class="badge ' . $badgeClass . '">' . esc($record->status) . '</span>',
                date('d M Y h:i A', strtotime($record->created_at))
            ];
        }

        return $this->response->setJSON(["draw" => intval($this->request->getPost('draw')), "recordsTotal" => $recordsTotal, "recordsFiltered" => $recordsTotal, "data" => $data]);
    }
}