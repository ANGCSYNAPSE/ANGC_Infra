<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Short-lived fingerprints of state-changing requests, used to refuse double clicks (DuplicateSubmitFilter). */
class AddRequestDedup extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        $this->db->query("CREATE TABLE IF NOT EXISTS `request_dedup` (
            `k` char(64) NOT NULL,
            `created_at` datetime NOT NULL,
            PRIMARY KEY (`k`),
            KEY `idx_rd_created` (`created_at`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `request_dedup`');
    }
}
