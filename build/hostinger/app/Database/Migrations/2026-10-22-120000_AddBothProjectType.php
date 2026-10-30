<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Adds the 'both' project type: one project that sells plots AND built houses. */
class AddBothProjectType extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('projects', false) && $this->db->fieldExists('project_type', 'projects')) {
            $this->db->query("ALTER TABLE `projects` MODIFY `project_type` ENUM('unit','plot','housing','both') NOT NULL DEFAULT 'unit'");
        }
    }

    public function down()
    {
        if ($this->db->tableExists('projects', false) && $this->db->fieldExists('project_type', 'projects')) {
            $this->db->query("UPDATE `projects` SET `project_type` = 'plot' WHERE `project_type` = 'both'");
            $this->db->query("ALTER TABLE `projects` MODIFY `project_type` ENUM('unit','plot','housing') NOT NULL DEFAULT 'unit'");
        }
    }
}
