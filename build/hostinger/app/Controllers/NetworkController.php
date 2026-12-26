<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class NetworkController extends ResourceController
{
    protected $format = 'json';

    /**
     * Load the visual UI (HTML View) for the tree
     * Route: /network/view/(:segment)
     *
     * @param string|int|null $userId
     * @return string
     */
    public function viewTree($userId = null)
    {
        if (empty($userId)) {
            return "User ID is required.";
        }

        // Pass the userId to the 'network_tree.php' view file so it knows which API endpoint to fetch
        return view('network/treeview', ['userId' => $userId]);
    }

    /**
     * Get the JSON tree of a specific user based on their user ID
     * Route: /api/network/tree/(:segment)
     *
     * @param string|int|null $userId
     * @return \CodeIgniter\HTTP\ResponseInterface
     */
    public function getTree($userId = null)
    {
        if (empty($userId)) {
            return $this->failValidationError('User ID is required.');
        }

        $userModel = new UserModel();

        // 1. Fetch only the necessary fields to keep the API payload lightweight
        //
        // withDeleted(): an archived member's node used to simply vanish from
        // the tree the moment they were archived (the model's default
        // findAll() excludes soft-deleted rows) — no trace they had ever been
        // there, and no way to see where their commission was redirected.
        // Included here so the node stays visible (styled by the frontend
        // using is_archived below) instead of leaving a silent gap.
        $users = $userModel->withDeleted()->select('
                id,
                first_name,
                last_name,
                email,
                mobile,
                city,
                state,
                created_at,
                ref_code,
                sponsor_id,
                picture,
                status,
                total_team_size,
                total_purchase_value,
                total_team_purchase,
                total_income,
                IF(broker_investor = "Investor" AND is_sub_broker = 1, "Sub-Broker", broker_investor) AS broker_investor,
                deleted_at,
                commission_reassign_to
            ', false)   // unescaped: the IF() labels sub-brokers
            // Ledger-only "shadow" accounts (see add_is_ledger_account_users.sql)
            // are a valid commission destination but must never appear as a
            // node in anyone's tree — that's the whole point of them.
            ->where('is_ledger_account', 0)
            ->orderBy('id', 'ASC')
            ->findAll();

        if (empty($users)) {
            return $this->failNotFound('No users found in the database.');
        }

        // Resolve archived members' commission-reassignment target names in
        // one pass, so the tree can show "commission → <name>" on the node.
        $reassignIds = array_values(array_unique(array_filter(
            array_map(static fn($u) => (int) ($u['commission_reassign_to'] ?? 0), $users)
        )));
        $reassignNames = [];
        if (!empty($reassignIds)) {
            foreach ($userModel->withDeleted()->select('id, first_name, last_name')
                        ->whereIn('id', $reassignIds)->findAll() as $r) {
                $reassignNames[(int) $r['id']] = trim($r['first_name'] . ' ' . $r['last_name']);
            }
        }

        // 2. Initialize the user map indexed by ref_code
        $userMap = [];
        $rootRefCode = null;

        foreach ($users as $u) {
            // Check if this is the user we are looking for based on ID
            if ($u['id'] == $userId) {
                $rootRefCode = $u['ref_code'];
            }

            // Add a combined name property and an empty children array
            // the three tree screens paste these into their HTML (text, attributes and an onerror handler)
            foreach (['first_name', 'last_name', 'email', 'mobile', 'city', 'state', 'picture'] as $field) {
                $u[$field] = esc((string) ($u[$field] ?? ''));
            }
            $u['name'] = trim($u['first_name'] . ' ' . $u['last_name']);
            $u['children'] = [];
            $u['is_archived'] = !empty($u['deleted_at']);
            $u['commission_reassign_to_name'] = $u['is_archived'] && !empty($u['commission_reassign_to'])
                ? esc($reassignNames[(int) $u['commission_reassign_to']] ?? null)
                : null;

            // Store by ref_code because sponsor_id maps to ref_code
            $userMap[$u['ref_code']] = $u;
        }

        // 3. Build the hierarchical tree using PHP references
        foreach ($userMap as $key => &$user) {
            $sponsorId = $user['sponsor_id'];

            // Get the sponsor's name directly from the user table map
            $user['sponsor_name'] = (!empty($sponsorId) && isset($userMap[$sponsorId])) 
                                    ? $userMap[$sponsorId]['name'] 
                                    : 'Unknown';

            // If the user has a sponsor, and that sponsor exists in our active map
            if (!empty($sponsorId) && isset($userMap[$sponsorId])) {
                // Attach this user by reference to the sponsor's children array
                $userMap[$sponsorId]['children'][] = &$user;
            }
        }

        // 4. Verify if the requested root user exists
        if (!$rootRefCode || !isset($userMap[$rootRefCode])) {
            return $this->failNotFound('User with the provided ID not found.');
        }

        // 5. Return the JSON structure starting strictly from the requested node
        return $this->respond([
            'status'  => 'success',
            'message' => 'Team tree generated successfully.',
            'data'    => $userMap[$rootRefCode] // This automatically includes all nested children
        ]);
    }
}