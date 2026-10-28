<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** House types: the GST % the admin adds on the construction cost (rate x sq.ft + GST). */
class AddHouseConstructionGst extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('project_house_types') && ! $this->db->fieldExists('construction_gst_percent', 'project_house_types')) {
            $this->db->query("ALTER TABLE `project_house_types` ADD COLUMN `construction_gst_percent` decimal(5,2) DEFAULT NULL");
        }
    }

    public function down()
    {
        if ($this->db->tableExists('project_house_types') && $this->db->fieldExists('construction_gst_percent', 'project_house_types')) {
            $this->db->query("ALTER TABLE `project_house_types` DROP COLUMN `construction_gst_percent`");
        }
    }
}
