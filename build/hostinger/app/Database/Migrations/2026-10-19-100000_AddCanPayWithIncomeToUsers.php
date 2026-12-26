<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Per-user switch (set by an admin) for the "Pay with Income" action. Off by default. */
class AddCanPayWithIncomeToUsers extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('users', false) && ! $this->db->fieldExists('can_pay_with_income', 'users')) {
            $this->db->query('ALTER TABLE `users` ADD COLUMN `can_pay_with_income` TINYINT(1) NOT NULL DEFAULT 0');
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('can_pay_with_income', 'users')) {
            $this->db->query('ALTER TABLE `users` DROP COLUMN `can_pay_with_income`');
        }
    }
}
