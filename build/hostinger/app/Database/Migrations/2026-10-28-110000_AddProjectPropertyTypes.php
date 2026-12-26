<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * The kinds of property a project sells, as chosen in the Project Type dropdown
 * (res_plot, com_plot, res_house, com_building, comma-separated). project_type
 * (plot / housing / both) is still derived from it and drives the purchase flow.
 */
class AddProjectPropertyTypes extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->fieldExists('property_types', 'projects')) {
            $this->db->query("ALTER TABLE `projects` ADD COLUMN `property_types` varchar(100) NULL DEFAULT NULL AFTER `project_type`");
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('property_types', 'projects')) {
            $this->db->query('ALTER TABLE `projects` DROP COLUMN `property_types`');
        }
    }
}
