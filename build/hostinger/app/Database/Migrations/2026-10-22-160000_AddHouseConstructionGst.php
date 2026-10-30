<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** House types: the GST % the admin adds on the construction cost (rate x sq.ft + GST). */
class AddHouseConstructionGst extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('project_house_types', false) && ! $this->db->fieldExists('construction_gst_percent', 'project_house_types')) {
            $this->db->query("ALTER TABLE `project_house_types` ADD COLUMN `construction_gst_percent` decimal(5,2) DEFAULT NULL");
        }
    }

    public function down()
    {
        if ($this->db->tableExists('project_house_types', false) && $this->db->fieldExists('construction_gst_percent', 'project_house_types')) {
            $this->db->query("ALTER TABLE `project_house_types` DROP COLUMN `construction_gst_percent`");
        }
    }
}
