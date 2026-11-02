<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * The admin's own additional charges per project (paid at registry), e.g. "Club membership": a JSON list of
 * {name, basis: fixed | per_sqyd | percent, amount}.
 */
class AddProjectExtraCharges extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('projects', false) && ! $this->db->fieldExists('extra_charges', 'projects')) {
            $this->forge->addColumn('projects', ['extra_charges' => ['type' => 'TEXT', 'null' => true, 'after' => 'east_facing_percent']]);
        }
    }

    public function down()
    {
        if ($this->db->fieldExists('extra_charges', 'projects')) {
            $this->forge->dropColumn('projects', 'extra_charges');
        }
    }
}
