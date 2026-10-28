<?php

namespace App\Models;

use CodeIgniter\Model;

class SaleModel extends Model
{
    protected $table = 'sales';
    protected $primaryKey = 'id';
    protected $allowedFields = ['property_id', 'customer_name', 'customer_contact', 'total_sale_price', 'sale_date', 'payment_status'];
    protected $useTimestamps = true;
}