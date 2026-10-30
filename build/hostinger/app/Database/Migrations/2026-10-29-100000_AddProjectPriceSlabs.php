<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Price steps by area sold: once more than `after_sqyd` sq. yd of a project are sold (counting the plot being
 * bought), its rate per sq. yd moves by `change_per_sqyd` (negative = a decrease). Steps add up.
 * See ProjectPricingService::slabRate().
 */
class AddProjectPriceSlabs extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('project_price_slabs', false)) {
            return;
        }
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'project_id'      => ['type' => 'INT', 'unsigned' => true],
            'after_sqyd'      => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'change_per_sqyd' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('project_id');
        $this->forge->createTable('project_price_slabs');
    }

    public function down()
    {
        $this->forge->dropTable('project_price_slabs', true);
    }
}
