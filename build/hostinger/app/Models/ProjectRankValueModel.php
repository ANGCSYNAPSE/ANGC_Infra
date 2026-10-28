<?php

namespace App\Models;

use CodeIgniter\Model;

class ProjectRankValueModel extends Model
{
    // The table name we are working with
    protected $table = 'project_rank_values';

    // The primary key of the table (assuming a composite key, but for simplicity, we'll use a single key if it exists)
    protected $primaryKey = 'id';

    // The fields that can be set during inserts and updates
    protected $allowedFields = ['project_id', 'rank_id', 'rank_value'];

    // Define the return type as objects
    protected $returnType = 'object';

    // Specify whether timestamps are used (optional)
    protected $useTimestamps = false;
}