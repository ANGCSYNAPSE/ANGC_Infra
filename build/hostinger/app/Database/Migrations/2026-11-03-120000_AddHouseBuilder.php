<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * House builder: a housing project's own build settings (floors, balcony, mumty, build rate, taxes, option groups
 * and extras) instead of fixed house types, and on each house sale the configuration the buyer chose with its price.
 */
class AddHouseBuilder extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('projects', false) && ! $this->db->fieldExists('house_builder', 'projects')) {
            $this->db->query('ALTER TABLE `projects` ADD COLUMN `house_builder` TEXT NULL');
        }
        if ($this->db->tableExists('payments', false) && ! $this->db->fieldExists('house_config', 'payments')) {
            $this->db->query('ALTER TABLE `payments` ADD COLUMN `house_config` TEXT NULL');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('house_builder', 'projects')) {
            $this->db->query('ALTER TABLE `projects` DROP COLUMN `house_builder`');
        }
        if ($this->db->fieldExists('house_config', 'payments')) {
            $this->db->query('ALTER TABLE `payments` DROP COLUMN `house_config`');
        }
    }
}
