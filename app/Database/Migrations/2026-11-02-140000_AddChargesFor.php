<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Which purchases carry the additional charges (paid at registry): any of plot, house, shop. Default: all three.
 */
class AddChargesFor extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('projects', false) && ! $this->db->fieldExists('charges_for', 'projects')) {
            $this->forge->addColumn('projects', ['charges_for' => ['type' => 'VARCHAR', 'constraint' => 40, 'default' => 'plot,house,shop']]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('charges_for', 'projects')) {
            $this->forge->dropColumn('projects', 'charges_for');
        }
    }
}
