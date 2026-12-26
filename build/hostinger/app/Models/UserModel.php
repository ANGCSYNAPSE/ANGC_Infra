<?php // app/Models/UserModel.php

namespace App\Models;
 
use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $useSoftDeletes = true;
    protected $deletedField = 'deleted_at';
    protected $allowedFields = ['rera_agent_no', 'email', 'password', 'first_name', 'last_name', 'role_id', 'status', 'payment_status', 
                                'whatsapp_allow', 'last_ip', 'ref_code', 'email_code', 'sms_code', 'email_conf', 'sms_conf', 'email_otp_expires_at', 'mobile_otp_expires_at', 
                                'address', 'city', 'state', 'country', 'pincode', 'date_birth', 'mobile', 'aadhar', 'pancard',
                                 'aadharfimage', 'aadharbimage', 'panimage', 'picture', 'token', 'profile_upd', 'sponsor_id', 'token_expires_at', 
                                 'verified', 'rank_id', 'rejection_reason', 'broker_investor', 'total_income', 'total_purchase_value', 
                                 'total_withdrawal_amount', 'total_withdrawal_done', 'withdrawal_new_request_count', 'withdrawal_request_processed', 'todays_team_volume', 
                                 'total_direct_income', 'total_passup_income', 'total_team_purchase', 'total_team_size',
                                'todays_powerleg', 'todays_weaklegs', 'powerleg_id','sold_units', 'is_blocked_for_cn',
                                'active_credit_note', 'is_gst_registered', 'upgraded_from_broker', 'upgraded_from_broker', 'is_partial_pay_allowed', 'set_partial_payment', 'broker_url_enabled', 'can_create_creditnote', 'can_upgrade_rank', 'can_pay_with_income', 'is_sub_broker', 'can_promote_sub_broker', 'rank_base_volumes', 'refund_request_enabled', 'online_kyc_enabled', 'commission_lien_balance', 'user_kind', 'entity_type', 'converted_at', 'parent_company_id', 'sourced_by_member', 'deleted_by', 'commission_reassign_to', 'is_ledger_account'];
    protected $returnType = 'array';
    protected $useTimestamps = true; // Use created_at and updated_at
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';
    /**
     * The account status after a member saves their own profile (website and app). Saving never approves
     * anything that is waiting on staff: under review (1), payment under review (11) and payment rejected (12)
     * stay as they are, and a rejected profile (5) goes back to review. Null means "unchanged".
     */
    public static function statusAfterProfileSave(int $current, bool $freeBroker): ?int
    {
        return match ($current) {
            0, 2, 6 => $freeBroker ? 3 : 2,
            5       => 1,
            default => null,
        };
    }

    /** A member's Broker / Investor type is set at sign-up; a profile save can only fill it in when it is empty. */
    public static function profileTypeChange(?string $current, ?string $posted): ?string
    {
        $types = ['Broker', 'Investor'];

        return ! in_array($current, $types, true) && in_array($posted, $types, true) ? $posted : null;
    }

    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];
    protected $afterUpdate  = ['endOtherSignIns'];
    protected $afterInsert = ['notifyRegistration'];

    protected function notifyRegistration(array $event): array
    {
        if (!empty($event['result']) && !empty($event['id'])) {
            try {
                (new \App\Services\RegistrationNotifier())->registered(
                    ['id' => $event['id']] + $event['data']
                );
            } catch (\Throwable $e) {
                log_message('error', 'Registration notification setup failed: ' . $e->getMessage());
            }
        }
        return $event;
    }

    // Validation rules for users
    protected $validationRules = [
        // `id` is only here so the {id} placeholder below is legal (CI 4.3.5+
        // refuses a placeholder whose field has no rule). Pass 'id' => $id in
        // the data on update() to exclude the row itself from is_unique — it is
        // not in allowedFields, so it is never written.
        'id'    => 'permit_empty|is_natural_no_zero',
        'email' => 'required|valid_email|is_unique[users.email,id,{id}]',
        'password' => 'permit_empty|min_length[6]', // Password can be empty on update if not changed
        'first_name' => 'required|min_length[2]|max_length[100]',
        'last_name' => 'permit_empty|max_length[100]',
        'role_id' => 'required|integer|is_not_unique[roles.id]',
        'status' => 'required|in_list[active,inactive]',
    ];
    protected $validationMessages = [
        'email' => [
            'is_unique' => 'The email address is already registered.',
        ],
        'role_id' => [
            'is_not_unique' => 'The selected role does not exist.',
        ],
    ];

    /** Reset and sign-in links: only a hash of the emailed value is stored, so a copy of the database opens nothing. */
    public static function linkHash(string $token): string
    {
        return hash('sha256', $token);
    }

    /** The member an unexpired emailed link belongs to. */
    public function findByLinkToken($token): ?array
    {
        if (! is_string($token) || $token === '') {
            return null;
        }
        $user = $this->where('token', self::linkHash($token))->first();

        return $user && strtotime((string) $user['token_expires_at']) >= time() ? $user : null;
    }

    /**
     * A new password ends every other sign-in, wherever it was changed from: app tokens at once, website
     * sessions on their next page (SessionSyncFilter). The browser that made the change stays signed in.
     */
    protected function endOtherSignIns(array $data)
    {
        $ids = array_map('intval', (array) ($data['id'] ?? []));
        if (empty($data['data']['password']) || empty($data['result']) || $ids === []) {
            return $data;
        }
        try {
            $this->db->table('personal_access_tokens')->whereIn('user_id', $ids)->update(['revoked' => 1]);
        } catch (\Throwable $e) {
            log_message('error', 'Could not end app sign-ins after a password change: ' . $e->getMessage());
        }
        if (isset($_SESSION['user_id']) && in_array((int) $_SESSION['user_id'], $ids, true)) {
            unset($_SESSION['password_mark']);
        }

        return $data;
    }

    /**
     * Hashes the password before saving to the database.
     * Only hashes if password is provided and not empty.
     */
    protected function hashPassword(array $data)
    {
        if (isset($data['data']['password']) && !empty($data['data']['password'])) {
            $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
        } else {
            // If password is empty on update, remove it from data to prevent hashing empty string
            unset($data['data']['password']);
        }
        return $data;
    }

    /**
     * Fetches users with their associated role names.
     * @return array
     */
    public function getUsersWithRoles()
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->findAll();
    }

    /**
     * Fetches users with their associated role names.
     * @return array
     */
    public function getUsersWithsponsor($sponsor_id = null)     //Pass Project ID as well to match the percentage for multiple projects
    {
        return $this->select('users.id, users.ref_code, users.first_name, users.last_name, users.email, users.mobile, users.status, users.total_purchase_value, users.broker_investor, users.is_sub_broker, CAST(users.created_at AS DATE) as created_at, ranks.rank_value as rankvalue, ranks.rank_name as rankname, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->join('ranks', 'ranks.rank_id = users.rank_id')
                    ->where('users.sponsor_id', $sponsor_id)
                    ->Where('users.verified', '3')
                    ->where('users.status', 'active')
                    ->findAll();
    }

    /**
     * Fetches users with their associated role names.
     * @return array
     */
    public function getUnPaidUsersWithsponsor($sponsor_id = null)     //Pass Project ID as well to match the percentage for multiple projects
    {
        return $this->select('users.id, users.ref_code, users.first_name, users.last_name, users.email, users.mobile, users.status, users.total_purchase_value, users.broker_investor, users.is_sub_broker, CAST(users.created_at AS DATE) as created_at, ranks.rank_value as rankvalue, ranks.rank_name as rankname, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->join('ranks', 'ranks.rank_id = users.rank_id')
                    ->where('users.sponsor_id', $sponsor_id)
                    ->where('users.total_purchase_value', 0)
                    ->Where('users.verified', '2')
                    ->where('users.status', 'active')
                    ->findAll();
    }




    /**
     * Retrieves a detailed report of a specific user and all users in their downline.
     * The report includes user and sponsor details, rank information, and
     * total downline payments.
     *
     * @param int $userId The ID of the top-level user to start the report from.
     * @return array An array of objects, where each object represents a row in the report.
     * Returns an empty array on failure.
     */
    public function getUserDownlineReport(int $userId): array
    {
        try {
            // Get the user's ref_code to find their downline.
            $mainUser = $this->db->table('users')->where('id', $userId)->get()->getRow();
            if (!$mainUser) {
                log_message('error', "User with ID {$userId} not found.");
                return [];
            }
            
            // Get the IDs of all users in the downline, starting from the main user's ref_code.
            // This function handles the recursive search down the sponsorship chain.
            $downlineUserIds = $this->getDownlineUserIds($mainUser->ref_code);
            
            // Add the main user's ID to the list to include them in the report.
            array_unshift($downlineUserIds, $userId);
            
            // Use the Query Builder to construct the complex query for the specified users.
            $builder = $this->db->table('users AS u');

            // Select all required fields with clear aliases for the final output.
            $builder->select('
                u.id AS user_id,
                u.ref_code AS user_refcode,
                u.first_name AS user_fname,
                u.last_name AS user_sname,
                u.email AS user_email,
                u.mobile AS user_mobile,
                u.total_team_purchase AS team_volume,
                u.total_team_size AS team_size,
                u.total_purchase_value as purchase_value,
                u.sponsor_id,
                s.first_name AS sponsor_fname,
                s.last_name AS sponsor_lname,
                s.mobile AS sponsor_mobile,
                r.rank_name,
                r.rank_value,
                (sr.rank_value - r.rank_value) AS rank_value_difference,
                (SELECT COALESCE(SUM(amount_paid), 0) FROM payments WHERE id_user IN (SELECT id FROM users WHERE sponsor_id = u.ref_code)) AS total_downline_payments,
                u.status,
                u.created_at AS join_date
            ');

            // Left join to get the sponsor's details.
            $builder->join('users AS s', 'u.sponsor_id = s.ref_code', 'left');

            // Join to get the user\'s rank name and rank value.
            $builder->join('ranks AS r', 'u.rank_id = r.rank_id', 'left');

            // Left join to get the sponsor\'s rank value.
            $builder->join('ranks AS sr', 's.rank_id = sr.rank_id', 'left');

            // Filter the results to only include the main user and their entire downline.
            $builder->whereIn('u.id', $downlineUserIds);

            // Group the results by the main user's ID to aggregate the sum of payments.
            $builder->groupBy('u.id, s.id, r.rank_id, sr.rank_id'); // joined keys too: MySQL's only_full_group_by refuses u.id alone

            // Execute the query and return the result as an array of objects.
            $query = $builder->get();
            return $query->getResultArray();
            
        } catch (\Exception $e) {
            // Log the error and return an empty array on failure.
            log_message('error', 'Failed to generate user downline report: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Retrieves a detailed report of a specific user and all users in their downline.
     * The report includes user and sponsor details, rank information, and
     * total downline payments.
     *
     * @param int $userId The ID of the top-level user to start the report from.
     * @return array An array of objects, where each object represents a row in the report.
     * Returns an empty array on failure.
     */
    public function getUserDownlineTotal(int $userId): array
    {
        try {
            // Get the user's ref_code to find their downline.
            $mainUser = $this->db->table('users')->where('id', $userId)->get()->getRow();
            if (!$mainUser) {
                log_message('error', "User with ID {$userId} not found.");
                return [];
            }
            
            // Get the IDs of all users in the downline, starting from the main user's ref_code.
            // This function handles the recursive search down the sponsorship chain.
            $downlineUserIds = $this->getDownlineUserIds($mainUser->ref_code);
            
            // Add the main user's ID to the list to include them in the report.
            array_unshift($downlineUserIds, $userId);
            
            // Use the Query Builder to construct the complex query for the specified users.
            $builder = $this->db->table('users AS u');

            // Select all required fields with clear aliases for the final output.
            $builder->select('
                u.id AS user_id,
                u.ref_code AS user_refcode,
                u.first_name AS user_fname,
                u.last_name AS user_sname,
                u.sponsor_id,
                r.rank_name,
                r.rank_value,
                (SELECT COALESCE(SUM(amount_paid), 0) FROM payments WHERE id_user IN (SELECT id FROM users WHERE sponsor_id = u.ref_code)) AS total_downline_payments,
                u.status,
            ');

            // Where user id = $userId
            $builder->where('u.id', $userId);
            // Join to get the user\'s rank name and rank value.
            $builder->join('ranks AS r', 'u.rank_id = r.rank_id', 'left');

            // Filter the results to only include the main user and their entire downline.
            $builder->whereIn('u.id', $downlineUserIds);

            // Group the results by the main user's ID to aggregate the sum of payments.
            $builder->groupBy('u.id');

            // Execute the query and return the result as an array of objects.
            $query = $builder->get();
            return $query->getResultArray();
            
        } catch (\Exception $e) {
            // Log the error and return an empty array on failure.
            log_message('error', 'Failed to generate user downline report: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Recursively calculates the total business volume for a user's entire downline.
     * The business volume is the sum of all approved payments from all users in the downline.
     *
     * @param int $userId The ID of the user whose downline total needs to be calculated.
     * @return float The total business volume in the downline.
     */
    public function getDownlineTeamTotal(int $userId): float
    {
        // Find the user's `ref_code` to identify their downline.
        $user = $this->find($userId);
        if (!$user || empty($user->ref_code)) {
            // If the user doesn't exist or has no reference code, no downline exists.
            return 0.00;
        }
        
        $userRefCode = $user->ref_code;
        $totalVolume = 0.00;

        // 1. Get the direct downline members for the current user.
        // The `sponsor_id` in the `users` table links to the `ref_code` of their direct sponsor.
        $directDownlines = $this->where('sponsor_id', $userRefCode)->findAll();

        // 2. Sum up payments from the direct downline members.
        // We'll need to join the `payments` table to get the total amount paid.
        // The `payments.sponsor_id` links to the `ref_code` of the sponsoring user.
        $paymentsModel = new \App\Models\PaymentModel(); // Assuming you have a PaymentsModel

        $directPayments = $paymentsModel
            ->where('sponsor_id', $userRefCode)
            ->where('status', 'Approved') // Only count approved payments
            ->selectSum('amount_paid')
            ->first();

        // Add the sum of approved payments to the total volume.
        if ($directPayments && $directPayments->amount_paid) {
            $totalVolume += (float)$directPayments->amount_paid;
        }

        // 3. Recursively calculate the volume for each direct downline's network.
        // This ensures we traverse the entire downline tree.
        foreach ($directDownlines as $downlineUser) {
            $totalVolume += $this->getDownlineTeamTotal($downlineUser->id);
        }

        return $totalVolume;
    }

    /**
     * Recursively retrieves all user IDs in a downline based on a sponsor's ref_code.
     *
     * @param string $sponsorRefCode The ref_code of the user to find the downline for.
     * @return array An array containing the IDs of all users in the downline.
     */
    protected function getDownlineUserIds(string $sponsorRefCode): array
    {
        $downlineIds = [];
        
        // Find all direct downlines for the current sponsor.
        $directDownlines = $this->db->table('users')
                                    ->where('sponsor_id', $sponsorRefCode)
                                    ->select('id, ref_code')
                                    ->get()
                                    ->getResult();
        
        foreach ($directDownlines as $downlineUser) {
            // Add the direct downline's ID to the list.
            $downlineIds[] = $downlineUser->id;

            // Recursively find the downlines of this user.
            $nestedDownlines = $this->getDownlineUserIds($downlineUser->ref_code);
            
            // Merge the results.
            $downlineIds = array_merge($downlineIds, $nestedDownlines);
        }

        return $downlineIds;
    }

    /**
     * Fetches users with their associated role names.
     * @return array
     */
    public function getPendingUsersWithsponsor($sponsor_id = null)     //Pass Project ID as well to match the percentage for multiple projects
    {
        return $this->select('users.id, users.ref_code, users.first_name, users.last_name, users.email, users.mobile, users.status, CAST(users.created_at AS DATE) as created_at, ranks.rank_value as rankvalue, ranks.rank_name as rankname, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->join('ranks', 'ranks.rank_id = users.rank_id')
                    ->where('users.sponsor_id', $sponsor_id)
                    ->Where('users.verified', '0')
                    ->where('users.status', 'active')
                    ->findAll();
    }

    /**
     * Fetches a single user with their associated role name.
     * @param int $id User ID
     * @return array|null
     */
    public function getUserWithRole(int $id)
    {
        return $this->select('users.*, roles.name as role_name')
                    ->join('roles', 'roles.id = users.role_id')
                    ->find($id);
    }

    /**
     * Count All User minus Admin
     */
    public function countAllUsers()
    {
        return $this->where('verified !=', '4')->countAllResults();
    }

    /**
     * Count All User minus Admin
     */
    public function countAllVerifiedUsers()
    {
        return $this->where('verified >', '2')
                    ->where('verified !=', '4')
                    ->where('verified !=', '5')
                    ->countAllResults();
    }

    /**
     * Count All User minus Admin for a Sponsor / User
     */
    public function countAllSponsoredVerifiedUsers($sponsor_id)
    {
        return $this->where('verified !=', '5')->where('sponsor_id', $sponsor_id)->where('verified', '3')->where('status', 'active')->countAllResults();
    }

    /**
     * Count All User minus Admin for a Sponsor / User
     */
    public function countAllSponsoredUsers($sponsor_id)
    {
        return $this->where('verified !=', '5')
                    ->where('sponsor_id', $sponsor_id)
                    ->where('verified >=', '3')
                    ->where('total_purchase_value > ', '0')
                    ->where('status', 'active')->countAllResults();
    }

    /**
     * Approved member accounts (not staff, not rejected, not deleted): the admin dashboard's "Approved Members".
     */
    public function countApprovedMembers(): int
    {
        $b = $this->db->table('users')
            ->where('verified >=', 3)
            ->whereNotIn('verified', [4, 5, 8, 9, 10])
            ->where('status', 'active')
            ->where('deleted_at', null);
        if ($this->db->fieldExists('user_kind', 'users')) {
            $b->where("(user_kind IS NULL OR user_kind <> 'staff')", null, false);
        }

        return $b->countAllResults();
    }

    /**
     * Count All Active User minus Admin
     */
    public function countActiveUsers()
    {
        return $this->where('verified !=', '4')->where('verified !=', '5')->where('status', 'active')->countAllResults();
    }

    /**
     * Count All Verified User minus Admin & Rejected User
     */
    public function countVerifiedUsers()
    {
        return $this->where('verified ==', '3')->where('verified !=', '5')->where('status', 'active')->countAllResults();
    }

    /**
     * Count All Rejected User minus Admin & Rejected User
     */
    public function countRejectedUsers()
    {
        return $this->where('verified ==', '5')->where('status', 'active')->countAllResults();
    }

    /**
     * Count All Rejected User minus Admin & Rejected User
     */
    public function countNewUsers()
    {
        return $this->where('verified ==', '0')->where('status', 'active')->countAllResults();
    }

    /**
     * Count All Rejected User minus Admin & Rejected User
     */
    public function countSubmitVerificationUsers()
    {
        return $this->where('verified ==', '1')->where('status', 'active')->countAllResults();
    }

    /**
     * Count All Members Joined Today
     */
    public function countTodaysRecords()
    {
        $today = date('Y-m-d');

        return $this->where('DATE(created_at)', $today) // Assuming 'created_at' is your date/datetime column
                    ->where('status', 'active')
                    ->where('verified >=', '0')
                    ->where('verified !=', '4')
                    ->where('verified !=', '5')
                    ->countAllResults();
    }

    /**
     * Count All Members Joined Today
     */
    public function countTodaysSponsoredRecords($sponsor_id)
    {
        $today = date('Y-m-d');

        return $this->where('DATE(created_at)', $today) // Assuming 'created_at' is your date/datetime column
                    ->where('status', 'active')
                    ->where('verified >=', '0')
                    ->where('verified !=', '4')
                    ->where('verified !=', '5')
                    ->where('sponsor_id', $sponsor_id)
                    ->countAllResults();
    }

    public function countTotalPendingRecords() {
        return $this->where('status', 'active')
                    ->where('verified = 0 OR verified = 1')
                    // ->orWhere('verified', '1')
                    ->countAllResults();
    }


    public function countTotalSponsoredPendingRecords($sponsor_id) {
        return $this->where('status', 'active')
                    ->where('verified', '0')
                    ->orWhere('verified', '1')
                    ->where('sponsor_id', $sponsor_id)
                    ->countAllResults();
    }

    public function countTotalUnVerifiedRecords() {
        $result =  $this->where('status', 'active')
                    ->Where('verified', '1')
                    ->countAllResults();
        // Get the last executed query
        // $lastQuery = $this->db->getLastQuery();
        // // You can cast it to string to get the SQL
        // echo (string) $lastQuery;
        // Or use the getQuery() method
        // echo $lastQuery->getQuery();
        // exit();
        return $result;
    }

    public function countTotalSponsoredUnVerifiedRecords($sponsor_id) {
        return $this->where('status', 'active')
                    ->Where('verified', '1')
                    ->where('sponsor_id', $sponsor_id)
                    ->countAllResults();
    }

    /**
     * Counts all direct and indirect team members for a given sponsor ID.
     * This method avoids a stored procedure and handles the logic in PHP.
     * @param string $sponsorRefCode The ref_code of the sponsor.
     * @return int Returns the total count of unique team members.
     */
    public function countPaidTeamMembers(string $sponsorRefCode): int
    {
        $downlineMembers = [];
        $newlyFoundMembers = [trim($sponsorRefCode)]; // Start with the sponsor's ref_code

        // Keep looping as long as we find new members in the previous iteration
        while (!empty($newlyFoundMembers)) {
            $currentSearchMembers = $newlyFoundMembers;
            $newlyFoundMembers = []; // Reset for the new loop

            // Find all users whose `sponsor_id` is in the list of members we just found
            $builder = $this->db->table('users');
            $builder->select('ref_code');
            $builder->where('role_id !=', '1');     //NOT Admin
            $builder->where('verified !=', '5');    //NOT Rejected or Blocked
            $builder->where('total_purchase_value >=', '8100');     //Paid minimum Amount Rs. 8100/- for Broker
            
            // The `whereIn` clause will look for all members sponsored by the ones
            // in our current search list.
            $builder->whereIn('sponsor_id', $currentSearchMembers);

            // Fetch the results
            $results = $builder->get()->getResultArray();
            
            // If we found any new members, process them
            if (!empty($results)) {
                foreach ($results as $member) {
                    $newRefCode = trim($member['ref_code']);
                    // Add the member to our total list and our new list
                    // if they haven't been counted yet.
                    if (!in_array($newRefCode, $downlineMembers)) {
                        $downlineMembers[] = $newRefCode;
                        $newlyFoundMembers[] = $newRefCode;
                    }
                }
            }
        }

        // Return the total count of unique downline members.
        return count($downlineMembers);
    }
    /**
     * Counts all direct and indirect team members for a given sponsor ID.
     * This method avoids a stored procedure and handles the logic in PHP.
     * @param string $sponsorRefCode The ref_code of the sponsor.
     * @return int Returns the total count of unique team members.
     */
    public function countTeamMembers(string $sponsorRefCode, string $utype): int
    {
        $downlineMembers = [];
        $newlyFoundMembers = [trim($sponsorRefCode)]; // Start with the sponsor's ref_code

        // Keep looping as long as we find new members in the previous iteration
        while (!empty($newlyFoundMembers)) {
            $currentSearchMembers = $newlyFoundMembers;
            $newlyFoundMembers = []; // Reset for the new loop

            // Find all users whose `sponsor_id` is in the list of members we just found
            // Approved members of the team, bought yet or not. The count used to need a purchase for members
            // ('User'), so a team of approved members read 0 until someone bought (and again after a reset).
            $builder = $this->db->table('users');
            $builder->select('ref_code');
            $builder->where('verified >=', '3');        //ALL Other USers except Admin
            $builder->where('verified !=', '5');        //REJECTED USers
            $builder->where('deleted_at', null);
            
            
            // The `whereIn` clause will look for all members sponsored by the ones
            // in our current search list.
            $builder->whereIn('sponsor_id', $currentSearchMembers);

            // Fetch the results
            $results = $builder->get()->getResultArray();
            
            // If we found any new members, process them
            if (!empty($results)) {
                foreach ($results as $member) {
                    $newRefCode = trim($member['ref_code']);
                    // Add the member to our total list and our new list
                    // if they haven't been counted yet.
                    if (!in_array($newRefCode, $downlineMembers)) {
                        $downlineMembers[] = $newRefCode;
                        $newlyFoundMembers[] = $newRefCode;
                    }
                }
            }
        }

        // Return the total count of unique downline members.
        return count($downlineMembers);
    }

    /**
     * Finds a user by their ID and returns their data.
     *
     * @param int $userId The ID of the user.
     * @return object|null The user object or null if not found.
     */
    public function findUserWithIncome($userId)
    {
        return $this->select('id, total_income, rank_id')
                    ->where('id', $userId)
                    ->first();
    }

    /**
     * Updates a user's rank ID in the database.
     *
     * @param int $userId The ID of the user to update.
     * @param int $newRankId The new rank ID to set.
     * @return bool True on success, false on failure.
     */
    public function updateRank($userId, $newRankId)
    {
        return $this->update($userId, ['rank_id' => $newRankId]);
    }

    /**
     * Finds a user by their ID.
     *
     * @param int $userId The ID of the user.
     * @return object|null The user object or null if not found.
     */
    public function getUserById(int $userId)
    {
        return $this->where('id', $userId)->first();
    }

    /**
     * Finds a user by their sponsor code.
     * This is useful for moving up the upline chain.
     *
     * @param string $sponsorCode The sponsor code of the user.
     * @return object|null The user object or null if not found.
     */
    public function getUserBySponsorCode(string $sponsorCode)
    {
        return $this->where('ref_code', $sponsorCode)->first();
    }

    /**
     * Increments a user's total income atomically.
     *
     * @param int $userId The ID of the user.
     * @param float $amount The amount to add.
     * @return bool
     */
    public function addIncome(int $userId, float $amount)
    {
        return $this->where('id', $userId)
                    ->set('total_income', 'total_income + ' . $amount, false)
                    ->update();
    }

    /**
     * Gets a user's current rank details.
     *
     * @param int $userId The ID of the user.
     * @return array|null The user's rank data or null if not found.
     */
    public function getUserRank(int $userId): ?array
    {
        $builder = $this->db->table('users AS u');
        $builder->select('u.rank_id, r.rank_value');
        $builder->join('ranks AS r', 'u.rank_id = r.rank_id');
        $builder->where('u.id', $userId);
        $query = $builder->get();

        return $query->getRowArray();
    }
    
    /**
     * Fetches the direct downline members for a given user.
     * This method uses the existing `ref_code` and `sponsor_id` relationships.
     *
     * @param int $userId The ID of the upline user.
     * @return array An array of downline user IDs.
     */
    public function getDirectDownlineMembers(int $userId): array
    {
        $user = $this->find($userId);
        // var_dump($user['ref_code']);exit();
        if (!$user || empty($user['ref_code'])) {
            return [];
        }

        $builder = $this->db->table('users');
        $builder->select('id');
        $builder->where('sponsor_id', $user['ref_code']);
        $query = $builder->get();
        var_dump($query->getResultArray());
        return $query->getResultArray();
    }


    /**
     * Gets all users who have the given sponsor ID.
     * This is used to find a user's direct downlines.
     *
     * @param string $sponsorId The ref_code of the sponsor user.
     * @return array An array of user data arrays.
     */
    public function getDirectDownlines(string $sponsorId): array
    {
        return $this->where('sponsor_id', $sponsorId)->findAll();
    }

    /**
     * Recursively gets all downline users for a given user ID.
     *
     * @param int $userId The ID of the user.
     * @return array An array containing all downline user IDs (including the user's ID).
     */
    public function getTeamMembers(int $userId): array
    {
        $team = [$userId];
        $currentUser = $this->find($userId);
        if (!$currentUser || empty($currentUser['ref_code'])) {
            return $team;
        }

        $directDownlines = $this->where('sponsor_id', $currentUser['ref_code'])->findAll();

        foreach ($directDownlines as $downline) {
            $team = array_merge($team, $this->getTeamMembers($downline['id']));
        }
        // var_dump($team); exit();
        return array_unique($team);
    }

    /**
     * Is $userId anywhere in the downline of the sponsor whose ref_code is
     * $ancestorRefCode? Walks UP the sponsor_id chain (each user's sponsor_id
     * holds their direct sponsor's ref_code), so cost is O(tree depth), not
     * O(subtree size). A DIRECT recruit (sponsor_id === ancestorRefCode)
     * matches on the first hop; deeper descendants match further up. The
     * broker themselves is NOT in their own downline. $maxDepth guards against
     * any accidental cycle in the sponsor graph.
     */
    public function isDownlineOf(int $userId, string $ancestorRefCode, int $maxDepth = 100): bool
    {
        $ancestorRefCode = trim((string) $ancestorRefCode);
        if ($userId <= 0 || $ancestorRefCode === '') {
            return false;
        }

        $row = $this->select('sponsor_id')->find($userId);
        $ref = trim((string) ($row['sponsor_id'] ?? ''));

        $depth = 0;
        while ($ref !== '' && $depth < $maxDepth) {
            if ($ref === $ancestorRefCode) {
                return true;   // found the broker in this user's upline
            }
            $parent = $this->select('sponsor_id')->where('ref_code', $ref)->first();
            if (!$parent) {
                return false;  // reached the top of the tree without a match
            }
            $ref = trim((string) ($parent['sponsor_id'] ?? ''));
            $depth++;
        }

        return false;
    }

    

    /**
     * Calculates the total amount paid by a list of users for today's data with 'Approved' status.
     *
     * @param array $userIds An array of user IDs.
     * @return float The total amount paid today by all users in the array.
     */
    public function getTotalPropertyByUser(array $userIds): int
    {
        if (empty($userIds)) {
            return 0;
        }

        $total = $this->builder()
                      ->selectSum('sold_units')
                      ->whereIn('id', $userIds)
                      ->where('verified >= ', 3)
                      ->where('verified != ', 5)
                      ->get() 
                      ->getRowArray();
        // $lastQuery = $this->db->getLastQuery();
        // echo (string) $lastQuery;
        // exit();
        return (int)($total['sold_units'] ?? 0);
    }

    /**
     * Find a user by their email address.
     *
     * @param string $email
     * @return array|null
     */
    public function findByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }


    /**
     * Decreases the 'total_income' for a specific user.
     *
     * @param int $userId The ID of the user.
     * @param float $amountToDecrease The amount to subtract from the total income.
     * @return bool|array Returns true on success, false on failure, or an array if update events are used.
     */
    public function decrementTotalIncome(int $userId, float $amountToDecrease): bool
    {
        // Ensure the amount is not negative to prevent adding to income accidentally
        if ($amountToDecrease <= 0) {
            // You can log this for debugging or return an error
            log_message('error', 'Attempted to decrease total_income with a non-positive amount for user_id: ' . $userId);
            return false;
        }

        // Use the query builder's `set()` method to perform a mathematical operation
        // This is safer and more efficient than fetching the value, calculating, and then saving.
        $this->builder()
             ->where('id', $userId)
             ->set('total_income', 'total_income - ' . $amountToDecrease, false)
             ->update();

        // Check if the update was successful (i.e., if a row was affected)
        return $this->db->affectedRows() > 0;
    }

    /**
     * Restore total_income (inverse of decrementTotalIncome) — used when a
     * reserved-income action (withdrawal request / income adjustment) is
     * rejected and the funds are returned to the user.
     */
    public function incrementTotalIncome(int $userId, float $amountToIncrease): bool
    {
        if ($amountToIncrease <= 0) {
            log_message('error', 'Attempted to increase total_income with a non-positive amount for user_id: ' . $userId);
            return false;
        }
        $this->builder()
             ->where('id', $userId)
             ->set('total_income', 'total_income + ' . $amountToIncrease, false)
             ->update();
        return $this->db->affectedRows() > 0;
    }

    /**
     * Generates a unique token and sets the unconfirmed status and expiration.
     */
    public function setVerificationCode(int $userId): string
    {
        // Generate a 32-character hex token
        $code = bin2hex(random_bytes(16));

        // Keep token creation and expiry on the database clock. This prevents
        // PHP/MySQL timezone differences from invalidating a fresh link and,
        // unlike Model::update(), makes the persistence result explicit before
        // the caller sends an email containing the token.
        $updated = $this->builder()
            ->where($this->primaryKey, $userId)
            ->set('email_code', $code)
            ->set('email_otp_expires_at', 'DATE_ADD(NOW(), INTERVAL 1 HOUR)', false)
            ->set('email_conf', 0)
            ->set('status', 'inactive')
            ->set($this->updatedField, 'NOW()', false)
            ->update();

        if (! $updated) {
            throw new \RuntimeException('Unable to save the email verification token.');
        }

        return $code;
    }

    /**
     * Finds a user by the verification code, checks for confirmation status (0), and checks expiration.
     */
    public function getUserByVerificationCode(string $code)
    {
        return $this->where('email_code', $code)
                    ->where('email_conf', 0)
                    // Compare against MySQL's clock. The app and database can be
                    // in different time zones, which otherwise makes a newly
                    // generated link look expired immediately.
                    ->where('email_otp_expires_at > NOW()', null, false)
                    ->first();
    }

    /**
     * Finds a user by the verification code, checks for confirmation status (0), and checks expiration.
     */
    public function getUserByEmail(string $email)
    {
        return $this->where('email', $email)
                    ->first();
    }
    
    // /**
    //  * Marks a user's email as confirmed and clears the token fields.
    //  * THe User is marked Active, and is asked to complete the Profile before making payment.
    //  */
    // public function markEmailAsConfirmed(int $userId): bool
    // {
    //     return $this->update($userId, [
    //         'email_conf' => 1,
    //         'email_code' => null,
    //         'email_otp_expires_at' => null,
    //         'status' => 'active', // Activate the user
    //     ]);
    // }

    /**
     * Marks a user's email as confirmed and clears the token fields.
     * The User is Marked Active and ready for payment. 
     * User can complete Profile after making the payment
     */
    public function markEmailAsConfirmed(int $userId): bool
    {
        $data = [
            'email_conf' => 1,
            'email_code' => null,
            'email_otp_expires_at' => null,
            'status' => 'active', // Activate the user
            'verified' => 2,    // User Ready for payment
        ];

        // A ledger account (see add_is_ledger_account_users.sql) isn't a
        // member going through registration — it's already fully "verified"
        // (verified = 3, no KYC/payment gate) and must stay that way once its
        // email is confirmed. Only the normal member downgrade-to-2 is
        // skipped; email_conf/status still flip exactly as for anyone else.
        $current = $this->find($userId);
        if (!empty($current['is_ledger_account'])) {
            unset($data['verified']);
        }

        return $this->update($userId, $data);
    }

    /**
     * Get list of users eligible for lifetime income (verified == 11).
     * * @return array
     */
    public function getVerifiedLifetimeUsers()
    {
        return $this->select('id')
                    ->where('rank_id', 11)
                    ->where('status', 'active') // Optional: Good practice to check if user is active
                    ->findAll();
    }

    

    
    /**
     * Make an investor a sub-broker. His rank starts here: the lowest rank, and only team volume from now on
     * counts toward the next one (rank_base_volumes, read by rank:auto-upgrade).
     */
    public function startSubBroker(array $user): bool
    {
        $db   = \Config\Database::connect();
        $base = array_column($db->table('user_project_totals')->select('project_id, team_purchase')
            ->where('user_id', (int) $user['id'])->get()->getResultArray(), 'team_purchase', 'project_id');
        // Older accounts have only the aggregate; rank:auto-upgrade reads it as the first project's volume.
        if ($base === [] && (float) ($user['total_team_purchase'] ?? 0) > 0) {
            $base[(int) ($db->table('projects')->orderBy('id', 'ASC')->get(1)->getRow()->id ?? 0)] = (float) $user['total_team_purchase'];
        }
        $lowest = (new RankModel())->getLowestRank();

        return (bool) $this->update((int) $user['id'], [
            'is_sub_broker'     => 1,
            'rank_id'           => $lowest ? $lowest->rank_id : $user['rank_id'],
            'rank_base_volumes' => json_encode($base),
        ]);
    }
}
