<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProjectModel;
use App\Models\PriceTierModel;
use App\Models\ActivityLogModel;
;

class ProjectController extends BaseController
{
    protected $projectModel;
    protected $activityLogModel;
    protected $priceTierModel;


    public function __construct()
    {
        $this->projectModel = new ProjectModel();
        $this->activityLogModel = new ActivityLogModel();
        $this->priceTierModel = new PriceTierModel();
        
        helper(['form', 'url']);
    }

    /**
     * Renders a list of all projects.
     */
    public function index()
    {
        // $model = new ProjectModel();
        $data['projects'] = $this->projectModel->findAll();
        
        // Load a view to display all projects (this is not requested but useful for context)
        return view('projects/index', $data);
    }

    /**
     * Renders a list of all projects.
     */
    public function list()
    {
        // $model = new ProjectModel();
        $data['projects'] = $this->projectModel->findAll();
        
        // Load a view to display all projects
        return view('projects/list', $data);
    }

    
    /**
     * Displays the form for creating a new project or processes the form submission.
     */
    public function create()
    {
        // $projectModel = new ProjectModel();
        
        // Check if the request method is a POST (form submission)
        // if ($this->request->getMethod() === 'post') {
        if ($this->request->getPost()) {
            // Get form data
            $post = $this->request->getPost();
            $projectName = $post['project_name'];
            $totalUnits = $post['total_units'];
            $basePrice = $post['unit_base_price'];
            
            // Prepare data for the model
            $projectData = [
                'project_name'              => $projectName,
                'project_size_unit'         => $post['project_size_unit'],
                'project_size'              => $post['project_size'],
                'total_units'               => $post['total_units'],
                'unit_base_price'           => $post['unit_base_price'],
                'project_base_percent'      => $post['project_base_percent'],
                'price_increase_value'      => $post['price_increase_value'],
                'price_increase_unit'       => $post['price_increase_unit'],
                'price_increase_threshold'  => $post['price_increase_threshold'],
                'min_withdrawal_value'      => $post['min_withdrawal_value'],
                'project_address'           => $post['project_address'],
                'city'                      => $post['city'],
                'state'                     => $post['state'],
                'pin_code'                  => $post['pin_code'],
                'country'                   => $post['country'],
                'description'               => $post['description'],
                'location'                  => $post['location'],
                'map'                       => $post['map'],
            ];

            // Handle the JSON array fields
            if (!empty($post['khasra_number'])) {
                $khasra_numbers_array = explode(',', $post['khasra_number']);
                $projectData['khasra_number'] = json_encode($khasra_numbers_array);
            } else {
                $projectData['khasra_number'] = '[]';
            }

            if (!empty($post['project_images'])) {
                $project_images_array = explode(',', $post['project_images']);
                $projectData['project_images'] = json_encode($project_images_array);
            } else {
                $projectData['project_images'] = '[]';
            }
            
            // Insert the data into the database
            $this->projectModel->insert($projectData);
            $projectId = $this->projectModel->insertID();

            // 2. Generate and save the price tiers based on your logic
            // $tierSize = 500;
            // $currentPrice = $basePrice;

            // for ($startUnit = 1; $startUnit <= $totalUnits; $startUnit += $tierSize) {
            //     $endUnit = $startUnit + $tierSize - 1;
            //     // Ensure the last tier doesn't exceed the total units
            //     if ($endUnit > $totalUnits) {
            //         $endUnit = $totalUnits;
            //     }

            //     // Insert the tier record
            //     $tierData = [
            //         'project_id' => $projectId,
            //         'tier_start_unit' => $startUnit,
            //         'tier_end_unit' => $endUnit,
            //         'unit_price' => $currentPrice,
            //     ];
            //     $this->priceTierModel->insert($tierData);

            //     // Calculate the next tier's price (1% increase on the current price)
            //     // Note: This implements a compounding increase as per your example.
            //     $currentPrice = $currentPrice * 1.01;
            // }
            
            // Redirect to a success page or project list
            return redirect()->to('/projects/list');
        }
        
        // If the request method is GET, show the empty form
        return view('projects/create');
    }
    
    /**
     * Displays the form for updating an existing project or processes the form submission.
     * * @param int $id The project ID
     */
    public function update($id = null)
    {
        $model = new ProjectModel();
        
        // Check if the request method is a POST (form submission)
        if ($this->request->getPost()) {
            // Get form data
            $post = $this->request->getPost();
            
            $data = [
                'id'                        => $post['id'],
                'project_name'              => $post['project_name'],
                'project_size_unit'         => $post['project_size_unit'],
                'project_size'              => $post['project_size'],
                'total_units'               => $post['total_units'],
                'unit_base_price'           => $post['unit_base_price'],
                'project_base_percent'      => $post['project_base_percent'],
                'price_increase_unit'       => $post['price_increase_unit'],
                'price_increase_threshold'  => $post['price_increase_threshold'],
                'min_withdrawal_value'      => $post['min_withdrawal_value'],
                'project_address'           => $post['project_address'],
                'city'                      => $post['city'],
                'state'                     => $post['state'],
                'pin_code'                  => $post['pin_code'],
                'country'                   => $post['country'],
                'description'               => $post['description'],
                'location'                  => $post['location'],
                'map'                       => $post['map'],
            ];

            // Handle the JSON array fields
            if (!empty($post['khasra_number'])) {
                $khasra_numbers_array = explode(',', $post['khasra_number']);
                $data['khasra_number'] = json_encode($khasra_numbers_array);
            } else {
                $data['khasra_number'] = '[]';
            }

            if (!empty($post['project_images'])) {
                $project_images_array = explode(',', $post['project_images']);
                $data['project_images'] = json_encode($project_images_array);
            } else {
                $data['project_images'] = '[]';
            }
            
            // Update the record
            $model->update($id, $data);
            
            // Redirect to the updated project's details page
            return redirect()->to('/projects/show/' . $id);
        }
        
        // If the request method is GET, fetch the existing project data and show the form
        $data['project'] = $model->find($id);
        
        // You can add error handling here if the project is not found
        
        return view('projects/update', $data);
    }

    /**
     * Displays a single project.
     * * @param int $id The project ID
     */
    public function show($id = null)
    {
        $model = new ProjectModel();
        
        // Fetch the project data
        $data['project'] = $model->find($id);

        // You can add error handling here if the project is not found
        
        return view('projects/show', $data);
    }

    /**
     * Calculates the property cost with a progressive price increase.
     * This logic assumes a base price and a 1% increase for every 500 units sold.
     */
    public function getPropertyCost($id = null)
    {
        // --- 1. Define the parameters for the price calculation ---
        $model = new ProjectModel();
        $project = $model->find($id);
        

        //IMPORTANT : Get Selected Project, User ID, Base Price, Increase Threshold and Increase Percentage from User Input and Database

        //IMPORTANT : This same function can be used to show current unit price

        // The initial base price of the property.
        $basePrice = $project['unit_base_price'];

        // The number of units sold after which the price increases.
        $increaseThreshold = $project['price_increase_threshold'];

        // The type of price increase: 'percentage' or 'amount'.
        $priceIncreaseUnit = $project['price_increase_unit']; 
        // To test with a fixed amount, you would change this to:
        // $priceIncreaseUnit = 'amount';

        // The value of the increase. This is 1% if the unit is 'percentage', or a fixed amount if it's 'amount'.
        $increaseValue = (float)$project['price_increase_value'];      //1
        // Check the price increase unit to apply the correct calculation.
            if ($priceIncreaseUnit === 'percentage') {
                $increaseValue = (float)((($increaseValue / 100) * $increaseValue));
            } 
        
        // To test with a fixed amount, you would change this to (e.g., $500 increase):
        // $increaseValue = 500;

        // --- 2. Get the number of units already sold ---
        $unitsSold = $project['units_sold']; //1250;  

        // --- 3. Calculate the new price based on the units sold and increase type ---
        $priceIncreases = (float)($unitsSold / $increaseThreshold);
        $currentPrice = (float)$basePrice;

        for ($i = 0; $i < $priceIncreases; $i++) {
            $increaseAmount = 0;

            // Check the price increase unit to apply the correct calculation.
            if ($priceIncreaseUnit === 'percentage') {
                $increaseAmount = $currentPrice * $increaseValue;
            } elseif ($priceIncreaseUnit === 'amount') {
                $increaseAmount = $increaseValue;
            }

            $currentPrice += $increaseAmount;
        }
        // var_dump($currentPrice); exit();
        // --- 4. Return or display the final calculated price ---

        $roundedPrice = round($currentPrice, 2);
        
        // Format the rounded price for display with 2 decimal places.
        $formattedPrice = number_format($roundedPrice, 2);
        $project['current_value'] = $formattedPrice;
        $data = [
            'project' => $project,
        ];

        // // You can return the value to a view or as a JSON response.
        // return $this->response->setJSON([
        //     'basePrice' => $basePrice,
        //     'unitsSold' => $unitsSold,
        //     'priceIncreases' => $priceIncreases,
        //     'finalPrice' => $currentPrice,
        //     'formattedPrice' => '$' . $formattedPrice
        // ]);
        return view('projects/show', $data);
    }

    /**
     * Calculates the property cost with a progressive price increase.
     * This logic assumes a base price and a 1% increase for every 500 units sold.
     */
    public function getUpdatedPropertyCost($id = null)
    {
        // --- 1. Define the parameters for the price calculation ---
        $model = new ProjectModel();
        $project = $model->find($id);

        // The initial base price of the property.
        $basePrice = $project['unit_base_price'];

        // The number of units sold after which the price increases.
        $increaseThreshold = $project['price_increase_threshold'];

        // The type of price increase: 'percentage' or 'amount'.
        $priceIncreaseUnit = $project['price_increase_unit']; 
        // To test with a fixed amount, you would change this to:
        // $priceIncreaseUnit = 'amount';

        // The value of the increase. This is 1% if the unit is 'percentage', or a fixed amount if it's 'amount'.
        $increaseValue = $project['price_increase_value']; 
        // Check the price increase unit to apply the correct calculation.
            if (  strtolower($priceIncreaseUnit) === 'percentage') {
                $increaseValue = (float)((($increaseValue / 100) * $increaseValue));
            } 

        // To test with a fixed amount, you would change this to (e.g., $500 increase):
        // $increaseValue = 500;

        // --- 2. Get the number of units already sold ---
        $unitsSold = $project['units_sold']; //1250;  

        // --- 3. Calculate the new price based on the units sold and increase type ---
        $priceIncreases = (float)($unitsSold / $increaseThreshold);
        $currentPrice = (float)$basePrice;

        for ($i = 0; $i < $priceIncreases; $i++) {
            $increaseAmount = 0;

            // Check the price increase unit to apply the correct calculation.
            if ($priceIncreaseUnit === 'percentage') {
                $increaseAmount = $currentPrice * $increaseValue;
            } elseif ($priceIncreaseUnit === 'amount') {
                $increaseAmount = $increaseValue;
            }

            $currentPrice += $increaseAmount;
        }

        // --- 4. Return or display the final calculated price ---

        $roundedPrice = round($currentPrice,2);

        // Format the rounded price for display with 2 decimal places.
        $formattedPrice = number_format($roundedPrice, 2);
        $project['current_value'] = $formattedPrice;
        $data = [
            'project' => $project,
        ];

        return view('projects/show', $data);
    }

    /**
     * Get Project Details for Selected Project
     */
    public function getProjectDetails($id = null) {
        
        $model = new ProjectModel();
        $project = $model->find($id);

        // The initial base price of the property.
        $basePrice = $project['unit_base_price'];

        // The number of units sold after which the price increases.
        $increaseThreshold = $project['price_increase_threshold'];

        // The type of price increase: 'percentage' or 'amount'.
        $priceIncreaseUnit = $project['price_increase_unit']; 
        // To test with a fixed amount, you would change this to:
        // $priceIncreaseUnit = 'amount';

        // The value of the increase. This is 1% if the unit is 'percentage', or a fixed amount if it's 'amount'.
        $increaseValue = $project['price_increase_value']; 
        // printf('Increase VAlue : '.$increaseValue);
        // Check the price increase unit to apply the correct calculation.
            if ($priceIncreaseUnit === 'percentage') {
                $increaseValue = (float)((($increaseValue / 50) * $increaseValue));
            } 
        
        // To test with a fixed amount, you would change this to (e.g., $500 increase):
        // $increaseValue = 500;

        // --- 2. Get the number of units already sold ---
        $unitsSold = (int)$project['units_sold'];  
        $totalUnits = (int)$project['total_units'];
        if ($unitsSold < $totalUnits){
            $project['current_status'] = 'Available';
        } else {
            $project['current_status'] = 'SoldOut';
        }  
 
        // $unitsSold = 1100;  

        // --- 3. Calculate the new price based on the units sold and increase type ---
        $priceIncreases = ((float)$unitsSold / (float)$increaseThreshold);     //for 1000 = 2
        

       
        // printf('PriceIncrease Value : '.$priceIncreases);
        $currentPrice = (float)$basePrice;
        //  printf('Current Price : '.$currentPrice);
         if ($unitsSold < 500){
            // $priceIncreases = $priceIncreases - 1;
            $currentPrice = (float)$basePrice;

        } else{
            for ($i = 1; $i <= $priceIncreases; $i++) {      
                $increaseAmount = 0;

                // Check the price increase unit to apply the correct calculation.
                if ($priceIncreaseUnit === 'percentage') {
                    $increaseAmount = $currentPrice * $increaseValue;
                } elseif ($priceIncreaseUnit === 'amount') {
                    $increaseAmount = $increaseValue;
                }

                $currentPrice += $increaseAmount;
            
            }
        }

        
        // printf('Price Current : '.$currentPrice);

        // --- 4. Return or display the final calculated price ---

        $roundedPrice = round($currentPrice,2);

        // printf('Price Round : '.$roundedPrice);

        // Format the rounded price for display with 2 decimal places.
        $formattedPrice = number_format($roundedPrice, 2);
        $project['current_value'] = $formattedPrice;

        // --- 5. Get Available Properties on the currect rate
        $divide =  (float)($unitsSold/$increaseThreshold);
        
        $unitsAvailable = 0;
        if ($divide == 1){
            $unitsAvailable = (int)$increaseThreshold;
        } else if ($divide > 1){
            $remainder = $unitsSold % $increaseThreshold;       // Returns 1
            $unitsAvailable = (int)$increaseThreshold - (int)$remainder;
        } else {
            $quotient = (float)(1 - $divide);
            $unitsAvailable = (int)$increaseThreshold * $quotient;
        }
        // var_dump($unitsAvailable);exit();
        $project['available_units'] = $unitsAvailable;
        $data = [
            'project' => $project,
        ];
        // printf('<br>');
        // var_dump($data);exit();

        return json_encode($project);
        
    }
}