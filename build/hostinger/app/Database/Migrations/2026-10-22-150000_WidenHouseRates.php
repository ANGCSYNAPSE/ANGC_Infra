<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** House cost rates keep four decimals, so a rate worked out from a saved price reproduces that price exactly. */
class WidenHouseRates extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('project_house_types', false)) {
            foreach (['plot_rate', 'construction_rate'] as $c) {
                if ($this->db->fieldExists($c, 'project_house_types')) {
                    $this->db->query("ALTER TABLE `project_house_types` MODIFY `{$c}` decimal(14,4) DEFAULT NULL");
                }
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('project_house_types', false)) {
            foreach (['plot_rate', 'construction_rate'] as $c) {
                if ($this->db->fieldExists($c, 'project_house_types')) {
                    $this->db->query("ALTER TABLE `project_house_types` MODIFY `{$c}` decimal(12,2) DEFAULT NULL");
                }
            }
        }
    }
}
