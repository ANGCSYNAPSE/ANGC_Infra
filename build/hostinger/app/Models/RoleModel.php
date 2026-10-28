<?php // app/Models/RoleModel.php

namespace App\Models;

use CodeIgniter\Model;

class RoleModel extends Model
{
    protected $table = 'roles';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['name', 'description'];
    protected $returnType = 'array';
    protected $useTimestamps = true; // Use created_at and updated_at
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation rules for roles
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[50]|is_unique[roles.name,id,{id}]',
    ];
    protected $validationMessages = [
        'name' => [
            'is_unique' => 'The role name already exists.',
        ],
    ];
}