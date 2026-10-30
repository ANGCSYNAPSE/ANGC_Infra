<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Plot payment plan (company sheet): project-level EDC, maintenance and PLC charges, a
 * per-plot PLC type, and a staged instalment plan for plots next to the one for houses.
 */
class AddPlotChargesAndStages extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('projects', false)) {
            $add = [
                'edc_per_sqyd'       => "decimal(12,2) NOT NULL DEFAULT 0.00",
                'maintenance_amount' => "decimal(14,2) NOT NULL DEFAULT 0.00",
                'maintenance_label'  => "varchar(60) DEFAULT NULL",
                'plc_single_percent' => "decimal(5,2) NOT NULL DEFAULT 0.00",
                'plc_double_percent' => "decimal(5,2) NOT NULL DEFAULT 0.00",
            ];
            foreach ($add as $col => $def) {
                if (! $this->db->fieldExists($col, 'projects')) {
                    $this->db->query("ALTER TABLE `projects` ADD COLUMN `{$col}` {$def}");
                }
            }
        }
        if ($this->db->tableExists('project_plots', false) && ! $this->db->fieldExists('plc_type', 'project_plots')) {
            $this->db->query("ALTER TABLE `project_plots` ADD COLUMN `plc_type` varchar(8) NOT NULL DEFAULT 'none'");
        }
        if ($this->db->tableExists('project_milestones', false) && ! $this->db->fieldExists('kind', 'project_milestones')) {
            $this->db->query("ALTER TABLE `project_milestones` ADD COLUMN `kind` varchar(10) NOT NULL DEFAULT 'housing' AFTER `project_id`");
        }
    }

    public function down()
    {
        foreach (['edc_per_sqyd', 'maintenance_amount', 'maintenance_label', 'plc_single_percent', 'plc_double_percent'] as $c) {
            if ($this->db->tableExists('projects', false) && $this->db->fieldExists($c, 'projects')) {
                $this->db->query("ALTER TABLE `projects` DROP COLUMN `{$c}`");
            }
        }
        if ($this->db->tableExists('project_plots', false) && $this->db->fieldExists('plc_type', 'project_plots')) {
            $this->db->query('ALTER TABLE `project_plots` DROP COLUMN `plc_type`');
        }
        if ($this->db->tableExists('project_milestones', false) && $this->db->fieldExists('kind', 'project_milestones')) {
            $this->db->query('ALTER TABLE `project_milestones` DROP COLUMN `kind`');
        }
    }
}
