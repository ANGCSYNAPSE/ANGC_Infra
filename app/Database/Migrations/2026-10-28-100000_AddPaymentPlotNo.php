<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * The plot number a sale bought, kept on the sale's payment rows. The plot table's sale_id
 * link is the live one, but it is lost if the inventory is ever rebuilt, and then every
 * invoice of the sale showed "Plot: —". Filled for existing sales from the current links.
 */
class AddPaymentPlotNo extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if (! $this->db->fieldExists('plot_no', 'payments')) {
            $this->db->query("ALTER TABLE `payments` ADD COLUMN `plot_no` varchar(120) NULL DEFAULT NULL AFTER `sold_units`");
        }
        if ($this->db->tableExists('project_plots', false)) {
            $this->db->query("UPDATE `payments` p
                JOIN (SELECT sale_id, GROUP_CONCAT(plot_no ORDER BY id SEPARATOR ', ') AS nos
                      FROM `project_plots` WHERE sale_id IS NOT NULL AND sale_id <> '' GROUP BY sale_id) pp
                  ON pp.sale_id = p.sale_id
                SET p.plot_no = pp.nos
                WHERE p.plot_no IS NULL");
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('plot_no', 'payments')) {
            $this->db->query('ALTER TABLE `payments` DROP COLUMN `plot_no`');
        }
    }
}
