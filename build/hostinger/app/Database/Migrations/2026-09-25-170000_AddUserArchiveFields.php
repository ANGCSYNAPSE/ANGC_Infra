<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddUserArchiveFields extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        $columns = [
            'deleted_at' => ['type' => 'DATETIME', 'null' => true, 'after' => 'updated_at'],
            'deleted_by' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'deleted_at'],
        ];
        foreach ($columns as $name => $definition) {
            if (! $this->db->fieldExists($name, 'users')) {
                $this->forge->addColumn('users', [$name => $definition]);
            }
        }
        if (! isset($this->db->getIndexData('users')['idx_users_deleted_at'])) {
            $this->db->query('CREATE INDEX idx_users_deleted_at ON users (deleted_at)');
        }
    }

    public function down()
    {
        $this->forge->dropColumn('users', ['deleted_by', 'deleted_at']);
    }
}
