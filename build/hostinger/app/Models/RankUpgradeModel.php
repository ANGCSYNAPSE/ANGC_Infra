<?php

namespace App\Models;

use CodeIgniter\Model;

class RankUpgradeModel extends Model
{
    // The name of the database table
    protected $table = 'rank_upgrades';

    // The primary key of the table
    protected $primaryKey = 'id';

    // Specify that this table uses auto-incrementing primary keys
    protected $useAutoIncrement = true;

    // NOTE: 'id' and 'upgraded_at' are handled by the database itself,
    // so you do not need to list them here.
    protected $allowedFields = [
        'user_id',
        'previous_rank_id',
        'new_rank_id',
        'rewards',
        'reward_pic',
        'upgraded_by',
        'upgrade_mode',
        'comments'
    ];

    // Specify the return type for query results
    protected $returnType = 'array';

    // You can set up timestamping if you want CodeIgniter to
    // automatically manage `created_at` and `updated_at` columns,
    // but your table already handles `upgraded_at` with a default value.
    // protected $useTimestamps = false;
    // protected $createdField  = 'created_at';
    // protected $updatedField  = 'updated_at';

    /**
     * Inserts a record into the `rank_upgrades` table.
     *
     * @param array $data The data to insert.
     * @return bool True on success, false on failure.
     */
    public function insertRankUpgrade(array $data): bool
    {
        return $this->insert($data);
    }

    public function getLatestReward(int $userid): string {
        $result = $this->where('user_id', $userid)->where('upgrade_mode', 'Auto')->orderBy('id', 'DESC')->first();
        if ($result){
            return $result['rewards'];
        } else {
            return 'Rewards Upcoming!';
        }
        
    }
}
