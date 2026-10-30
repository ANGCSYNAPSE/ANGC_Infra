<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Marks a house type that a purchase put on a plot (a project selling plots and houses
 * from one inventory), so releasing that sale removes it again without touching a house
 * type the admin assigned to the plot.
 */
class AddHouseTypeBySale extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('project_plots', false) && ! $this->db->fieldExists('house_type_by_sale', 'project_plots')) {
            $this->db->query("ALTER TABLE `project_plots` ADD COLUMN `house_type_by_sale` tinyint(1) NOT NULL DEFAULT 0 AFTER `house_type_id`");
        }
    }

    public function down()
    {
        if ($this->db->tableExists('project_plots', false) && $this->db->fieldExists('house_type_by_sale', 'project_plots')) {
            $this->db->query('ALTER TABLE `project_plots` DROP COLUMN `house_type_by_sale`');
        }
    }
}
