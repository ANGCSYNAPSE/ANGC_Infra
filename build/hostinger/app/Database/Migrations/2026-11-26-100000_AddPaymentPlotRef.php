<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Which plot a sale chose, so a payment captured after the checkout hold lapsed can claim that plot again. */
class AddPaymentPlotRef extends Migration
{
    public function up()
    {
        $this->db->resetDataCache();
        foreach (['plot_id', 'plot_house_type_id'] as $column) {
            if (! $this->db->fieldExists($column, 'payments')) {
                $this->db->query("ALTER TABLE `payments` ADD COLUMN `{$column}` int unsigned NULL DEFAULT NULL");
            }
        }
    }

    public function down()
    {
        foreach (['plot_id', 'plot_house_type_id'] as $column) {
            if ($this->db->fieldExists($column, 'payments')) {
                $this->db->query("ALTER TABLE `payments` DROP COLUMN `{$column}`");
            }
        }
    }
}
