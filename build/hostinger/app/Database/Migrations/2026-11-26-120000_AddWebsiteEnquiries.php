<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Website enquiry forms and "Buy a plot" sign-ups, listed for the admin under Website Enquiries. */
class AddWebsiteEnquiries extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `website_enquiries` (
              `id` int unsigned NOT NULL AUTO_INCREMENT,
              `kind` varchar(20) NOT NULL DEFAULT '',
              `project` varchar(80) NOT NULL DEFAULT '',
              `name` varchar(120) NOT NULL DEFAULT '',
              `phone` varchar(40) NOT NULL DEFAULT '',
              `email` varchar(160) NOT NULL DEFAULT '',
              `interest` varchar(60) NOT NULL DEFAULT '',
              `size` varchar(10) NOT NULL DEFAULT '',
              `visit_date` varchar(12) NOT NULL DEFAULT '',
              `visit_window` varchar(20) NOT NULL DEFAULT '',
              `timeline` varchar(60) NOT NULL DEFAULT '',
              `heard` varchar(60) NOT NULL DEFAULT '',
              `message` text,
              `page` varchar(200) NOT NULL DEFAULT '',
              `source` varchar(60) NOT NULL DEFAULT '',
              `landing` varchar(240) NOT NULL DEFAULT '',
              `referrer` varchar(240) NOT NULL DEFAULT '',
              `ref` varchar(80) NOT NULL DEFAULT '',
              `utm_source` varchar(80) NOT NULL DEFAULT '',
              `utm_medium` varchar(80) NOT NULL DEFAULT '',
              `utm_campaign` varchar(80) NOT NULL DEFAULT '',
              `device` varchar(20) NOT NULL DEFAULT '',
              `lang` varchar(10) NOT NULL DEFAULT '',
              `status` varchar(20) NOT NULL DEFAULT 'new',
              `crm_status` varchar(10) NOT NULL DEFAULT 'pending',
              `crm_reply` varchar(255) NOT NULL DEFAULT '',
              `emailed` tinyint(1) NOT NULL DEFAULT 0,
              `created_at` datetime DEFAULT NULL,
              `updated_at` datetime DEFAULT NULL,
              PRIMARY KEY (`id`),
              KEY `idx_enquiry_created` (`created_at`),
              KEY `idx_enquiry_phone` (`phone`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL);
    }

    public function down()
    {
        $this->forge->dropTable('website_enquiries', true);
    }
}
