<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * A sub-broker's rank starts when he is promoted: his team volume per project at that moment is kept here
 * (JSON: project id => volume) and rank:auto-upgrade counts only what comes after it.
 */
class AddRankBaseVolumes extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('users', false) && ! $this->db->fieldExists('rank_base_volumes', 'users')) {
            $this->db->query('ALTER TABLE `users` ADD COLUMN `rank_base_volumes` TEXT NULL');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('rank_base_volumes', 'users')) {
            $this->db->query('ALTER TABLE `users` DROP COLUMN `rank_base_volumes`');
        }
    }
}
