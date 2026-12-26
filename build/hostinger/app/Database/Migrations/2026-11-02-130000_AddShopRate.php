<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Shop plots (commercial land, plot_kind 'shop') can sell at their own rate per sq. yd; 0 = the project's BSP.
 */
class AddShopRate extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('projects', false) && ! $this->db->fieldExists('shop_rate_per_sqyd', 'projects')) {
            $this->forge->addColumn('projects', ['shop_rate_per_sqyd' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0]]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('shop_rate_per_sqyd', 'projects')) {
            $this->forge->dropColumn('projects', 'shop_rate_per_sqyd');
        }
    }
}
