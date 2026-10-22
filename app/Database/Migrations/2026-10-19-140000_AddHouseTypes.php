<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Housing projects: built houses sold at plot cost + building cost, each with a
 * floor plan (no layout map). A house type defines size, costs and floor plan;
 * the houses themselves are rows in project_plots pointing at a house type.
 */
class AddHouseTypes extends Migration
{
    public function up()
    {
        $this->db->query("CREATE TABLE IF NOT EXISTS `project_house_types` (
            `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
            `project_id` INT UNSIGNED NOT NULL,
            `name` VARCHAR(120) NOT NULL,
            `size_value` DECIMAL(10,2) NOT NULL,
            `plot_cost` DECIMAL(15,2) NOT NULL DEFAULT 0,
            `building_cost` DECIMAL(15,2) NOT NULL DEFAULT 0,
            `floor_plan` VARCHAR(255) NULL DEFAULT NULL,
            `description` TEXT NULL,
            `created_at` DATETIME NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (`id`),
            KEY `idx_pht_project` (`project_id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        if ($this->db->tableExists('project_plots') && ! $this->db->fieldExists('house_type_id', 'project_plots')) {
            $this->db->query('ALTER TABLE `project_plots` ADD COLUMN `house_type_id` INT UNSIGNED NULL DEFAULT NULL AFTER `khasra_no`');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('house_type_id', 'project_plots')) {
            $this->db->query('ALTER TABLE `project_plots` DROP COLUMN `house_type_id`');
        }
        $this->db->query('DROP TABLE IF EXISTS `project_house_types`');
    }
}
