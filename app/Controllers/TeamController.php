<?php // app/Controllers/UserController.php

namespace App\Controllers;
use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;
use App\Models\UserDataTableModel;
use App\Models\RoleModel;
use App\Models\PaymentModel;

class TeamController extends BaseController
{

    use ResponseTrait;
    protected $userModel;
    protected $userDataModel;
    protected $roleModel;
    protected $paymentModel;


    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->userDataModel = new UserDataTableModel();
        $this->roleModel = new RoleModel();
        $this->paymentModel = new PaymentModel();
    }

    /**
     * Lists all Direct Team Members.
     */
    public function index()
    {
        $user_id = esc(session()->get('user_id'));
        $usr = $this->userModel->find($user_id);
        // var_dump($user);exit();
        $users = $this->userModel->getUsersWithsponsor($usr['ref_code']);
        $i = 0;
        foreach ($users as $user){
            $id_user = $user['id'];
            $total = $this->getUserTotal($id_user);
            $users[$i]['total'] = $total;
            if ($user['total_purchase_value'] > 0){
                $users[$i]['status'] = '<span class="badge bg-success">Paid</span>';
            } else {
                $users[$i]['status'] = '<span class="badge bg-danger">UnPaid</span>';
            }
            $i++;
        }

        $data = [
            'title' => 'My Direct Team',
            'users' => $users,
        ];
        // var_dump($users);exit();
        return view('team/myteam', $data);
    }

    /**
     * A broker turns an investor he invited himself into a sub-broker. Only when an
     * admin has given him that power (can_promote_sub_broker). Undo is admin-only.
     */
    public function makeSubBroker()
    {
        $me       = $this->userModel->find((int) session()->get('user_id'));
        $investor = $this->userModel->find((int) $this->request->getPost('user_id'));

        if (!$me || ($me['broker_investor'] ?? '') !== 'Broker' || (int) ($me['can_promote_sub_broker'] ?? 0) !== 1) {
            return redirect()->to('/team/direct')->with('error', 'You are not allowed to make sub-brokers. Please ask the admin.');
        }
        if (!$investor || (string) $investor['sponsor_id'] !== (string) $me['ref_code'] || ($investor['broker_investor'] ?? '') !== 'Investor') {
            return redirect()->to('/team/direct')->with('error', 'You can only promote investors you invited yourself.');
        }
        if ((int) ($investor['is_sub_broker'] ?? 0) !== 1) {
            $this->userModel->update($investor['id'], ['is_sub_broker' => 1]);
            (new \App\Models\ActivityLogModel())->logActivity('Made user #' . $investor['id'] . ' a sub-broker', 'team', (int) $investor['id']);
        }
        return redirect()->to('/team/direct')->with('success', esc($investor['first_name'] . ' ' . $investor['last_name']) . ' is now a sub-broker.');
    }

    /**
     * Lists all Direct Team Members.
     */
    public function myUnPaid()
    {
        $user_id = esc(session()->get('user_id'));
        $usr = $this->userModel->find($user_id);
        // var_dump($user);exit();
        $users = $this->userModel->getUnPaidUsersWithsponsor($usr['ref_code']);
        $i = 0;
        foreach ($users as $user){
            $id_user = $user['id'];
            $total = $this->getUserTotal($id_user);
            $users[$i]['total'] = $total;
            if ($user['total_purchase_value'] > 0){
                $users[$i]['status'] = '<span class="badge bg-success">Paid</span>';
            } else {
                $users[$i]['status'] = '<span class="badge bg-danger">UnPaid</span>';
            }
            $i++;
        }

        $data = [
            'title' => 'My UnPaid Members',
            'users' => $users,
        ];
        // var_dump($users);exit();
        return view('team/myunpaid', $data);
    }

    /**
     * Lists the Leader Board.
     */
    public function myLeaderBoard()
    {
        $user_id = esc(session()->get('user_id'));
        $user = $this->userModel->find($user_id);
        $data = [
            'title' => 'My Leader Board',
            'users' => $this->userModel->getUserDownlineReport($user['id']),
        ];
        // var_dump($data);exit();
        
        return view('team/leaderboard', $data);
    }

    /**
     * Loads the payment model and fetches the data for a specific user.
     *
     * @param int $id_user The ID of the user.
     */
    public function getUserTotal($id_user)
    {
        
        // Fetch the data using the model function
        $data = $this->paymentModel->getUserTotal($id_user);

        // Optional: Load a view and pass the data to it
        // This assumes you have a view file at app/Views/payments/list.php
        return $data['grand_total'];
    }

    /**
     * Calculates and returns the total earnings for each direct downline team
     * and provides a summary of the highest team and the rest. It then saves
     * the results to the current user's database record.
     *
     * @param int $currentUserId The ID of the user for whom to perform the calculation.
     * @return mixed JSON response with the team earnings breakdown.
     */
    public function getTeamEarnings(int $currentUserId)
    {
        // Fetch the user's ref_code to find direct downlines
        $currentUser = $this->userModel->find($currentUserId);
        if (!$currentUser) {
            return $this->failNotFound('User not found.');
        }

        // Get all direct downlines for the current user
        $directDownlines = $this->userModel->getDirectDownlines($currentUser['ref_code']);

        $teamTotals = [];
        $teamBreakdown = [];

        // Loop through each direct downline to build and calculate their team's total.
        foreach ($directDownlines as $downlineUser) {
            $downlineUserId = $downlineUser['id'];

            // Recursively get all members of the downline's team (including the downline themselves)
            $teamMembers = $this->userModel->getTeamMembers($downlineUserId);

            // Calculate the total amount paid by the entire team
            $totalPaid = $this->paymentModel->getTotalPaidByUsers($teamMembers);

            // Store the results
            $teamTotals[$downlineUserId] = $totalPaid;
            $teamBreakdown[] = [
                'team_leader_id' => $downlineUserId,
                'team_size' => count($teamMembers),
                'total_paid' => $totalPaid,
                'members' => $teamMembers
            ];
        }
        var_dump($teamBreakdown);exit();

        // Now, perform the analysis on the calculated totals.
        $highestTeamTotal = 0.00;
        $highestTeamId = null;

        if (!empty($teamTotals)) {
            $highestTeamTotal = max($teamTotals);
            $highestTeamId = (string)array_search($highestTeamTotal, $teamTotals);
        }

        // Calculate the sum of the rest of the teams.
        $sumOfRest = array_sum($teamTotals) - $highestTeamTotal;

        // Prepare the data to be saved
        $updateData = [
            'todays_powerleg' => $highestTeamTotal,
            'todays_weaklegs' => $sumOfRest,
            'powerleg_id' => $highestTeamId // This field must exist in your users table
        ];
        
        // Save the results to the current user's record
        $this->userModel->update($currentUserId, $updateData);

        // Prepare the final JSON response
        $response = [
            'status' => 'success',
            'analysis' => [
                'highest_team_total' => number_format($highestTeamTotal, 2),
                'highest_team_leader_id' => $highestTeamId,
                'sum_of_rest_of_teams' => number_format($sumOfRest, 2),
            ],
            'teams_breakdown' => $teamBreakdown
        ];

        return $this->respond($response);
    }

    public function viewTree()
    {
        
        $userId = esc(session()->get('user_id'));

        return view('team/teamtree', ['userId' => $userId]);
    }

    public function userTreeView($userId = null)
    {
        
        if (empty($userId)) {
            return "User ID is required.";
        }

        return view('team/usertreeview', ['userId' => $userId]);
    }


}