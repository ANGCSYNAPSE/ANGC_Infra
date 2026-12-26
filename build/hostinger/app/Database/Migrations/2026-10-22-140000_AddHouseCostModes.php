<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * House types: how the plot cost and the construction cost are worked out.
 * Plot cost = plot size x a per-sq.yd rate, or a fixed figure. Construction cost =
 * built-up sq.ft x a per-sq.ft rate (so it grows with the size), or a fixed figure.
 * Existing house types stay fixed; the stored plot_cost / building_cost remain the
 * figures every price check uses.
 */
class AddHouseCostModes extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('project_house_types', false)) {
            return;
        }
        $add = [
            'plot_cost_mode'     => "varchar(10) NOT NULL DEFAULT 'fixed'",
            'plot_rate'          => "decimal(12,2) DEFAULT NULL",
            'building_cost_mode' => "varchar(10) NOT NULL DEFAULT 'fixed'",
            'construction_rate'  => "decimal(12,2) DEFAULT NULL",
            'construction_sqft'  => "decimal(12,2) DEFAULT NULL",
            'cost_note'          => "varchar(120) DEFAULT NULL",
        ];
        foreach ($add as $col => $def) {
            if (! $this->db->fieldExists($col, 'project_house_types')) {
                $this->db->query("ALTER TABLE `project_house_types` ADD COLUMN `{$col}` {$def}");
            }
        }
    }

    public function down()
    {
        foreach (['plot_cost_mode', 'plot_rate', 'building_cost_mode', 'construction_rate', 'construction_sqft', 'cost_note'] as $col) {
            if ($this->db->tableExists('project_house_types', false) && $this->db->fieldExists($col, 'project_house_types')) {
                $this->db->query("ALTER TABLE `project_house_types` DROP COLUMN `{$col}`");
            }
        }
    }
}
