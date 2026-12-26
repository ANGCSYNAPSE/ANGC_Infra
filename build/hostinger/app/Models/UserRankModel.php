<?php

namespace App\Models;

use CodeIgniter\Model;

class UserRankModel extends Model
{
    // Define the table and primary key
    protected $table = 'user_project_rank'; 
    protected $primaryKey = 'id';

    // Specify which fields can be mass assigned
    protected $allowedFields = ['user_id', 'project_id', 'rank_id'];

    // Use timestamps
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    /**
     * Fetches all user ranks, joining with users and ranks tables
     * to get names instead of just IDs.
     */
    public function getAllUserRanks()
    {
        return $this->select('user_project_rank.*, users.first_name, users.last_name, users.email, ranks.rank_name')
                    ->join('users', 'users.id = user_project_rank.user_id')
                    ->join('ranks', 'ranks.rank_id = user_project_rank.rank_id')
                    ->findAll();
    }
}
