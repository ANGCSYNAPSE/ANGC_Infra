<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Shared bank-name reference data used by the dashboard's Add Bank form.
 *
 * Older staging restores can contain `userbank` but not this newer lookup
 * table. Creating it here keeps Member, Broker, Investor and Admin dashboards
 * from failing when the common bank form is rendered.
 */
class AddBanksReferenceTable extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->tableExists('banks', false)) {
            return;
        }

        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => 150,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('name', 'uq_banks_name');
        $this->forge->createTable('banks', true);

        $now = date('Y-m-d H:i:s');
        $names = [
            'State Bank of India', 'HDFC Bank', 'ICICI Bank', 'Axis Bank',
            'Kotak Mahindra Bank', 'Punjab National Bank', 'Bank of Baroda',
            'Canara Bank', 'Union Bank of India', 'IDFC FIRST Bank',
            'IndusInd Bank', 'Yes Bank', 'Federal Bank', 'IDBI Bank',
            'Bank of India', 'Indian Bank', 'UCO Bank', 'RBL Bank',
        ];
        $rows = array_map(static fn (string $name): array => [
            'name'       => $name,
            'is_active'  => 1,
            'created_at' => $now,
        ], $names);
        $this->db->table('banks')->insertBatch($rows);
    }

    public function down()
    {
        if ($this->db->tableExists('banks', false)) {
            $this->forge->dropTable('banks', true);
        }
    }
}
