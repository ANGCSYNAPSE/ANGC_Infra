<?php

namespace App\Models;

use CodeIgniter\Model;

class WebsiteEnquiryModel extends Model
{
    protected $table         = 'website_enquiries';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kind', 'project', 'name', 'phone', 'email', 'interest', 'size', 'visit_date', 'visit_window', 'timeline', 'heard',
        'message', 'page', 'source', 'landing', 'referrer', 'ref', 'utm_source', 'utm_medium', 'utm_campaign', 'device',
        'lang', 'status', 'crm_status', 'crm_reply', 'emailed',
    ];
}
