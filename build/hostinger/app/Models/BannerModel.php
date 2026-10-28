<?php namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table      = 'banners';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType     = 'array';
    protected $useSoftDeletes = false; // We won't use soft deletes for simplicity

    protected $allowedFields = [
        'title', 
        'image_path', 
        'heading', 
        'content', 
        'link_url', 
        'is_active', 
        'display_order'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules    = [
        'title'      => 'required|max_length[255]',
        'heading'    => 'permit_empty|max_length[50]', // Updated to 50 characters
        'content'    => 'permit_empty|max_length[150]', // Updated to 150 characters
        'link_url'   => 'permit_empty|valid_url|max_length[255]',
        'is_active'  => 'required|in_list[0,1]',
    ];

    protected $validationMessages = [];
    protected $skipValidation     = false;

    /**
     * Finds all active banners, ordered by display_order.
     * @return array
     */
    public function getActiveBanners()
    {
        return $this->where('is_active', 1)
                    ->orderBy('display_order', 'ASC')
                    ->findAll();
    }
}