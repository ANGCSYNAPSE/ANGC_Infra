<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Payment plans per KIND of purchase. Plots keep the plans they have ('plot', the default for every
 * existing row); houses get their own Full Payment and Milestone plans ('housing'), so an admin can set
 * a house's first payment without touching the plot plans.
 *
 * A plan's identity becomes (project, kind, code, version): a house 'full' plan sits beside the plot one.
 */
class AddPaymentPlanKind extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->tableExists('payment_plans', false)) {
            return;
        }
        if (! $this->db->fieldExists('kind', 'payment_plans')) {
            $this->db->query("ALTER TABLE `payment_plans` ADD COLUMN `kind` varchar(10) NOT NULL DEFAULT 'plot' AFTER `code`");
        }
        $keys = array_column($this->db->query('SHOW INDEX FROM `payment_plans`')->getResultArray(), 'Key_name');
        if (in_array('idx_plan_project_kind', $keys, true)) {
            $this->db->query('ALTER TABLE `payment_plans` DROP KEY `idx_plan_project_kind`');
        }
        if (in_array('uq_payment_plan_version', $keys, true)) {
            $this->db->query('ALTER TABLE `payment_plans` DROP KEY `uq_payment_plan_version`');
        }
        $this->db->query('ALTER TABLE `payment_plans` ADD UNIQUE KEY `uq_payment_plan_version` (`project_id`, `kind`, `code`, `version`)');
    }

    public function down()
    {
        if (! $this->db->tableExists('payment_plans', false) || ! $this->db->fieldExists('kind', 'payment_plans')) {
            return;
        }
        // House plans have no place in the old shape.
        $this->db->query("DELETE FROM `payment_plans` WHERE `kind` <> 'plot'");
        $this->db->query('ALTER TABLE `payment_plans` DROP KEY `uq_payment_plan_version`');
        $this->db->query('ALTER TABLE `payment_plans` ADD UNIQUE KEY `uq_payment_plan_version` (`project_id`, `code`, `version`)');
        $this->db->query('ALTER TABLE `payment_plans` DROP COLUMN `kind`');
    }
}
