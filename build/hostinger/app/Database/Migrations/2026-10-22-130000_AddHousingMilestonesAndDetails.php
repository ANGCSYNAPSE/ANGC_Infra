<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Housing: a staged (milestone) payment plan per project, plus the extra facts a
 * house is sold on (unit configuration, built-up area, rent and ROI).
 */
class AddHousingMilestonesAndDetails extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('project_milestones', false)) {
            $this->db->query("CREATE TABLE `project_milestones` (
                `id` int unsigned NOT NULL AUTO_INCREMENT,
                `project_id` int unsigned NOT NULL,
                `stage_no` int unsigned NOT NULL,
                `label` varchar(160) NOT NULL,
                `percent` decimal(6,3) NOT NULL,
                `due_days` int unsigned NOT NULL DEFAULT 0,
                `timeline_label` varchar(60) DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_pm_project` (`project_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
        }

        if ($this->db->tableExists('project_house_types', false)) {
            $add = [
                'unit_config'       => "varchar(255) DEFAULT NULL",
                'construction_area' => "varchar(255) DEFAULT NULL",
                'plot_dimensions'   => "varchar(60) DEFAULT NULL",
                'rental_units'      => "int unsigned DEFAULT NULL",
                'rent_min'          => "decimal(12,2) DEFAULT NULL",
                'rent_max'          => "decimal(12,2) DEFAULT NULL",
                'roi_note'          => "varchar(255) DEFAULT NULL",
            ];
            foreach ($add as $col => $def) {
                if (! $this->db->fieldExists($col, 'project_house_types')) {
                    $this->db->query("ALTER TABLE `project_house_types` ADD COLUMN `{$col}` {$def}");
                }
            }
        }
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `project_milestones`');
        foreach (['unit_config', 'construction_area', 'plot_dimensions', 'rental_units', 'rent_min', 'rent_max', 'roi_note'] as $col) {
            if ($this->db->tableExists('project_house_types', false) && $this->db->fieldExists($col, 'project_house_types')) {
                $this->db->query("ALTER TABLE `project_house_types` DROP COLUMN `{$col}`");
            }
        }
    }
}
