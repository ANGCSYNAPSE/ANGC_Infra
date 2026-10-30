<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Which khasra each plot belongs to (matches project_khasra_details.khasra_no). */
class AddKhasraToProjectPlots extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('project_plots', false) && ! $this->db->fieldExists('khasra_no', 'project_plots')) {
            $this->db->query('ALTER TABLE `project_plots` ADD COLUMN `khasra_no` VARCHAR(100) NULL DEFAULT NULL AFTER `block`');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('khasra_no', 'project_plots')) {
            $this->db->query('ALTER TABLE `project_plots` DROP COLUMN `khasra_no`');
        }
    }
}
