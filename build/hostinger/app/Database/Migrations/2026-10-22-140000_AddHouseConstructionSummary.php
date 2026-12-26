<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** House types: the construction-rate / GST / "includes" lines of the plot construction summary. */
class AddHouseConstructionSummary extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('project_house_types', false)) {
            return;
        }
        $add = [
            'construction_rate' => 'decimal(10,2) DEFAULT NULL',          // rupees per sq.ft
            'gst_extra'         => 'tinyint(1) NOT NULL DEFAULT 0',       // price is quoted + GST
            'includes_text'     => 'varchar(160) DEFAULT NULL',           // e.g. "Plot + House Construction"
        ];
        foreach ($add as $col => $def) {
            if (! $this->db->fieldExists($col, 'project_house_types')) {
                $this->db->query("ALTER TABLE `project_house_types` ADD COLUMN `{$col}` {$def}");
            }
        }
    }

    public function down()
    {
        foreach (['construction_rate', 'gst_extra', 'includes_text'] as $col) {
            if ($this->db->tableExists('project_house_types', false) && $this->db->fieldExists($col, 'project_house_types')) {
                $this->db->query("ALTER TABLE `project_house_types` DROP COLUMN `{$col}`");
            }
        }
    }
}
