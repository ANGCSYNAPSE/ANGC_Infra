<?php // app/Models/ModuleModel.php

namespace App\Models;

use CodeIgniter\Model;

class ModuleModel extends Model
{
    protected $table = 'modules';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = ['name', 'display_name', 'description'];
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Validation rules for modules
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[100]|is_unique[modules.name,id,{id}]',
        'display_name' => 'required|min_length[3]|max_length[100]',
    ];
    protected $validationMessages = [
        'name' => [
            'is_unique' => 'The module name already exists.',
        ],
    ];
}