<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Registered agreements for sale (RERA section 13), and the RERA numbers of agents and projects. */
class AddSaleAgreements extends Migration
{
    public function up()
    {
        $this->db->query(<<<'SQL'
            CREATE TABLE IF NOT EXISTS `sale_agreements` (
              `id` int unsigned NOT NULL AUTO_INCREMENT,
              `sale_id` varchar(50) NOT NULL,
              `id_user` int NOT NULL,
              `agreement_no` varchar(100) NOT NULL,
              `registered_on` date NOT NULL,
              `file` varchar(255) NOT NULL DEFAULT '',
              `recorded_by` int NOT NULL DEFAULT 0,
              `created_at` datetime NOT NULL,
              PRIMARY KEY (`id`),
              UNIQUE KEY `uq_agreement_sale` (`sale_id`, `id_user`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL);

        // sale_id is joined to payments.sale_id, so it must compare the same way: copy that column's collation.
        $col = $this->db->query("SELECT CHARACTER_SET_NAME AS cs, COLLATION_NAME AS co FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'payments' AND COLUMN_NAME = 'sale_id'")->getRow();
        if ($col && $col->co) {
            $this->db->query("ALTER TABLE `sale_agreements` MODIFY `sale_id` varchar(50) CHARACTER SET {$col->cs} COLLATE {$col->co} NOT NULL");
        }

        foreach (['users' => ['rera_agent_no', 60], 'projects' => ['rera_numbers', 255]] as $table => [$column, $length]) {
            if (! $this->db->fieldExists($column, $table)) {
                $this->db->query("ALTER TABLE `{$table}` ADD COLUMN `{$column}` varchar({$length}) NOT NULL DEFAULT ''");
            }
        }
    }

    public function down()
    {
        $this->forge->dropTable('sale_agreements', true);
    }
}
