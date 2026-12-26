<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserRankModel;
use App\Models\UserModel;
use App\Models\RankModel;

class UserRanksController extends BaseController
{
    /**
     * Display a list of all users and their assigned ranks.
     */
    public function index()
    {
        $userRankModel = new UserRankModel();
        $rankModel = new RankModel();

        // This method will fetch all user ranks with user and rank names
        $data['userRanks'] = $userRankModel->getAllUserRanks();
        $data['ranks'] = $rankModel->findAll(); // Fetch all ranks for the modal dropdown

        return view('userrank/user_ranks_list', $data);
    }

    /**
     * Show the form for assigning a new rank to a user.
     */
    public function create()
    {
        $userModel = new UserModel();
        $rankModel = new RankModel();

        $data['users'] = $userModel->findAll(); // Get all users
        $data['ranks'] = $rankModel->findAll(); // Get all ranks

        return view('userrank/assign_rank', $data);
    }

    /**
     * Handle the form submission to save a new user rank.
     */
    public function store()
    {
        $validation = \Config\Services::validation();
        $rules = [
            'user_id' => 'required|is_not_unique[users.id]|is_unique[user_project_rank.user_id]',
            'rank_id' => 'required|is_not_unique[ranks.rank_id]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // $userRankModel = new UserRankModel();
        $userModel = new UserModel();
        $id = $this->request->getPost('user_id');

        $userData = [
            'rank_id' => $this->request->getPost('rank_id')
        ];
        // printf('User ID :'.$id);
        // var_dump($data); exit();

        //Update Rank in User Table
       $userModel->update($id, $userData);

        $this->session->setFlashdata('success', 'User Rank Updated Successfully.');
        return redirect()->to('/users/vlist');

        // return redirect()->to('/userranks')->with('success', 'User rank assigned successfully.');
    }

    /**
     * Show the form for editing an existing user rank.
     * @param int $id The user_project_rank ID
     */
    public function edit($id)
    {
        $userRankModel = new UserRankModel();
        $userModel = new UserModel();
        $rankModel = new RankModel();

        $data['userRank'] = $userRankModel->find($id);
        $data['users'] = $userModel->findAll();
        $data['ranks'] = $rankModel->findAll();

        if (empty($data['userRank'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Cannot find the user rank entry: ' . $id);
        }

        return view('userrank/edit_rank', $data);
    }

    /**
     * Handle the form submission to update an existing user rank.
     * @param int $id The user_project_rank ID
     */
    public function update($id)
    {
        $validation = \Config\Services::validation();
        $rules = [
            'user_id' => 'required|is_not_unique[users.id]',
            'rank_id' => 'required|is_not_unique[ranks.rank_id]',
        ];

        // Custom validation to allow the same user_id for the current record
        $currentRecord = model(UserRankModel::class)->find($id);
        if (!$currentRecord) {
            return redirect()->back()->with('error', 'That record no longer exists.');
        }
        if ($currentRecord->user_id != $this->request->getPost('user_id')) {
            $rules['user_id'] = 'required|is_not_unique[users.id]|is_unique[user_project_rank.user_id]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userRankModel = new UserRankModel();
        $data = [
            'user_id' => $this->request->getPost('user_id'),
            'rank_id' => $this->request->getPost('rank_id'),
        ];
        $userRankModel->update($id, $data);

        return redirect()->to('/userranks')->with('success', 'User rank updated successfully.');
    }

    /**
     * Delete a user rank entry.
     * @param int $id The user_project_rank ID
     */
    public function delete($id)
    {
        $userRankModel = new UserRankModel();
        $userRankModel->delete($id);

        return redirect()->to('/userranks')->with('success', 'User rank deleted successfully.');
    }

    /**
     * Handle the form submission to update a user's rank from the modal.
     */
    public function updateRank()
    {
        $userRankModel = new UserRankModel();
        $userId = $this->request->getPost('user_id');
        $newRankId = $this->request->getPost('rank_id');

        // Find the user's current rank entry
        $userRank = $userRankModel->where('user_id', $userId)->first();

        if (!$userRank) {
            return redirect()->to('/userranks')->with('error', 'User rank entry not found.');
        }

        $data = ['rank_id' => $newRankId];
        $userRankModel->update($userRank['id'], $data);

        return redirect()->to('/userranks')->with('success', 'User rank upgraded successfully!');
    }
}