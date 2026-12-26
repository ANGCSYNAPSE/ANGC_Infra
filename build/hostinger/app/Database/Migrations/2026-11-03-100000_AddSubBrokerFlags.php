<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Plain investors can no longer recruit. A broker (when an admin allows it, off by
 * default) can turn one of his direct investors into a sub-broker, who recruits again.
 * Investors who already have a team or income are promoted here so nothing they
 * have disappears from their menu.
 */
class AddSubBrokerFlags extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('users', false)) {
            return;
        }
        if (! $this->db->fieldExists('is_sub_broker', 'users')) {
            $this->db->query('ALTER TABLE `users` ADD COLUMN `is_sub_broker` TINYINT(1) NOT NULL DEFAULT 0');
        }
        if (! $this->db->fieldExists('can_promote_sub_broker', 'users')) {
            $this->db->query('ALTER TABLE `users` ADD COLUMN `can_promote_sub_broker` TINYINT(1) NOT NULL DEFAULT 0');
        }

        $incomes = $this->db->tableExists('incomes', false)
            ? ' OR EXISTS (SELECT 1 FROM `incomes` i WHERE i.`id_user` = u.`id` AND i.`income_amount` <> 0)'
            : '';
        $this->db->query("UPDATE `users` u SET u.`is_sub_broker` = 1
            WHERE u.`broker_investor` = 'Investor' AND u.`is_sub_broker` = 0
              AND (u.`ref_code` IN (SELECT `sponsor_id` FROM (SELECT DISTINCT `sponsor_id` FROM `users` WHERE `sponsor_id` IS NOT NULL) s){$incomes})");
    }

    public function down()
    {
        foreach (['is_sub_broker', 'can_promote_sub_broker'] as $col) {
            if ($this->db->fieldExists($col, 'users')) {
                $this->db->query("ALTER TABLE `users` DROP COLUMN `{$col}`");
            }
        }
    }
}
