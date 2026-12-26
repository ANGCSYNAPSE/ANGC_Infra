<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Rental plans are the admin's own: drop the Full Payment / Milestone rows the Rental tab used to create by itself
 * (created_by NULL) that no payment was made under. Removed rows are written to writable/backups first.
 */
class RemoveSeededRentalPlans extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('payment_plans', false) || ! $this->db->fieldExists('kind', 'payment_plans')) {
            return;
        }
        $used = $this->db->fieldExists('plan_id', 'payments') ? ' AND id NOT IN (SELECT plan_id FROM payments WHERE plan_id IS NOT NULL)' : '';
        $rows = $this->db->query("SELECT * FROM payment_plans WHERE kind = 'rental' AND created_by IS NULL" . $used)->getResultArray();
        if ($rows === []) {
            return;
        }
        @mkdir(WRITEPATH . 'backups', 0775, true);
        file_put_contents(WRITEPATH . 'backups/payment_plans_rental_' . date('Ymd_His') . '.json', json_encode($rows, JSON_PRETTY_PRINT));
        $this->db->table('payment_plans')->whereIn('id', array_column($rows, 'id'))->delete();
    }

    public function down()
    {
        // The removed rows are in writable/backups; nothing to restore automatically.
    }
}
