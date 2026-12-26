<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/** Retains disabled member bank accounts instead of deleting their records. */
class AddUserBankDisableStatus extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('userbank', false) && ! $this->db->fieldExists('is_disabled', 'userbank')) {
            $this->forge->addColumn('userbank', [
                'is_disabled' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 0,
                    'null'       => false,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('userbank', false) && $this->db->fieldExists('is_disabled', 'userbank')) {
            $this->forge->dropColumn('userbank', 'is_disabled');
        }
    }
}
