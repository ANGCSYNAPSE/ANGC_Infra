<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;
use Config\Database;

class UserSeeder extends Seeder
{
    protected $userModel;
    protected $userCounter = 0;
    protected $cities = ['Delhi', 'Mumbai', 'Bangalore', 'Kolkata', 'Chennai', 'Hyderabad', 'Pune', 'Ahmedabad', 'Surat'];
    protected $states = ['Delhi', 'Maharashtra', 'Karnataka', 'West Bengal', 'Tamil Nadu', 'Telangana', 'Gujarat'];
    protected $startMobile = 9000000000;
    protected $startAadhar = 100000000000;

    /**
     * Correctly handles the constructor by accepting the database config
     * and passing it to the parent seeder.
     */
    public function __construct(Database $db)
    {
        // This is the crucial fix. It passes the database config
        // object to the parent, which correctly initializes the connection.
        parent::__construct($db);

        $this->userModel = new UserModel();
    }

    public function run()
    {
        // Define the hierarchy structure: [Level1, Level2, Level3, Level4]
        // 4 direct users under admin
        // each of them has 5 users
        // each of those 5 has 3 users
        // each of those 3 has 5 users
        $structure = [4, 5, 3, 5];

        // Create the Admin User
        $adminData = [
            'email' => 'admin@gspil.com',
            'password' => 'Abc@12300', // This will be hashed by the UserModel
            'first_name' => 'Admin',
            'last_name' => 'User',
            'role_id' => 1, // Role for Admin
            'status' => 'active',
            'mobile' => '9311161111',
            'ref_code' => '4563168757758501',
            'sponsor_id' => null,
            'verified' => 4,
            'city' => 'Gurgaon',
            'state' => 'Haryana',
            'aadhar' => '100000000001',
            'pancard' => 'ABCDE1111F',
            'picture' => 'https://placehold.co/150x150/ef4444/ffffff?text=User',
            'aadharfimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=AadharFront',
            'aadharbimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=AadharBack',
            'panimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=Pancard',
            'address' => 'Dummy Address',
            'country' => 'IN',
            'pincode' => '122001',
            'last_ip' => '127.0.0.1',
            'broker_investor' => 'Broker',
            'rank_id' => '1',
            'date_birth' => '1980-05-15',
            'profile_upd' => '1'
        ];
        $this->userModel->insert($adminData);
        $adminId = $this->userModel->getInsertID();

        $babajiData = [
            'email' => 'babaji@gspil.com',
            'password' => 'Abc@12300', // This will be hashed
            'first_name' => 'Baba',
            'last_name' => 'Ji',
            'role_id' => 3, // Role for a standard user
            'status' => 'active',
            'date_birth' => '1901-01-01',
            'mobile' => '1000000001',
            'ref_code' => '9999999999999999',
            'sponsor_id' => '4563168757758501',
            'verified' => 1,
            'city' => 'Gurgaon',
            'state' => 'Haryana',
            'aadhar' => '111111111111',
            'pancard' => 'ABCDE1111F',
            'picture' => 'https://placehold.co/150x150/ef4444/ffffff?text=User',
            'aadharfimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=AadharFront',
            'aadharbimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=AadharBack',
            'panimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=Pancard',
            'address' => 'Dummy Address',
            'country' => 'IN',
            'pincode' => '122001',
            'last_ip' => '127.0.0.1',
            'broker_investor' => 'Broker',
            'rank_id' => '1',
            'profile_upd' => '1'
        ];
        $this->userModel->insert($babajiData);
        $adminId = $this->userModel->getInsertID();

        // Start the recursive user generation from the admin user
        $this->generateDownline($adminData['ref_code'], 0, $structure, 'ajay');

        echo "Database seeding complete. Created a total of {$this->userCounter} users.\n";
    }

    /**
     * Recursively generates a downline of users.
     *
     * @param string $parentRefCode The ref_code of the parent user.
     * @param int $currentDepth The current level in the hierarchy (0-indexed).
     * @param array $structure An array defining the number of users at each level.
     * @param string $emailPrefix The prefix for the email address.
     */
    protected function generateDownline(string $parentRefCode, int $currentDepth, array $structure, string $emailPrefix)
    {
        // Base case: Stop if we've reached the final depth
        if ($currentDepth >= count($structure)) {
            return;
        }

        $numUsersToCreate = $structure[$currentDepth];

        for ($i = 1; $i <= $numUsersToCreate; $i++) {
            $this->userCounter++;

            // Generate unique data
            $newEmailPrefix = $emailPrefix . str_pad($i, ($currentDepth == 0 ? 2 : 1), '0', STR_PAD_LEFT);
            $email = $newEmailPrefix . '@gmail.com';
            $mobile = (string)($this->startMobile + $this->userCounter);
            $aadhar = (string)($this->startAadhar + $this->userCounter);
            $pancard = 'PAN' . str_pad($this->userCounter, 7, '0', STR_PAD_LEFT);
            $refCode = $this->generateUniqueRefCode();
            $dateOfBirth = $this->generateDateOfBirth();
            $pincode = $this->generatePincode();

            $city = $this->cities[array_rand($this->cities)];
            $state = $this->states[array_rand($this->states)];

            $userData = [
                'email' => $email,
                'password' => 'Abc@12300', // This will be hashed
                'first_name' => ucfirst($newEmailPrefix),
                'last_name' => 'User',
                'role_id' => 3, // Role for a standard user
                'status' => 'active',
                'date_birth' => $dateOfBirth,
                'mobile' => $mobile,
                'ref_code' => $refCode,
                'sponsor_id' => $parentRefCode,
                'profile_upd' => 1,
                'verified' => 1,
                'city' => $city,
                'state' => $state,
                'aadhar' => $aadhar,
                'pancard' => $pancard,
                'picture' => 'https://placehold.co/150x150/ef4444/ffffff?text=User',
                'aadharfimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=AadharFront',
                'aadharbimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=AadharBack',
                'panimage' => 'https://placehold.co/250x150/22c55e/ffffff?text=Pancard',
                'address' => 'Dummy Address, ' . $city,
                'country' => 'IN',
                'pincode' => $pincode,
                'last_ip' => '127.0.0.1',
                'rank_id' => '1',
                'broker_investor' => ['Broker', 'Investor'][array_rand(['Broker', 'Investor'])]
            ];

            // Insert the new user
            $this->userModel->insert($userData);

            // Recursively call the function for the next level
            $this->generateDownline($refCode, $currentDepth + 1, $structure, $newEmailPrefix);
        }
    }

    /**
     * Generates a unique 16-digit numeric reference code.
     *
     * @return string
     */
    private function generateUniqueRefCode()
    {
        do {
            $refCode = '';
            for ($j = 0; $j < 16; $j++) {
                $refCode .= mt_rand(0, 9);
            }
        } while ($this->db->table('users')->where('ref_code', $refCode)->countAllResults() > 0);

        return $refCode;
    }

    /**
     * Generates a random date of birth between 1960 and 2005.
     *
     * @return string
     */
    private function generateDateOfBirth()
    {
        $year = mt_rand(1960, 2005);
        $month = mt_rand(1, 12);
        $day = mt_rand(1, 28); // To avoid issues with months having fewer days
        return sprintf('%04d-%02d-%02d', $year, $month, $day);
    }

    /**
     * Generates a random 6-digit pincode.
     *
     * @return string
     */
    private function generatePincode()
    {
        return (string)mt_rand(100000, 999999);
    }
}
