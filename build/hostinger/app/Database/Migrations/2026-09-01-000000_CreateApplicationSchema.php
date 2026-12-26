<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

/** Schema only: no legacy customers, credentials, projects or transactions. */
class CreateApplicationSchema extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        if ($this->db->DBDriver !== 'MySQLi' || $this->db->DBPrefix !== '') {
            throw new RuntimeException('The application schema requires MySQL/MariaDB with an empty DBPrefix.');
        }
        $schema = json_decode(file_get_contents(APPPATH . 'Database/Schema/base_schema.json'), true, 512, JSON_THROW_ON_ERROR);
        // The snapshot is ordered by foreign-key dependencies. Keep FK checks on.
        foreach ($schema as $table => $ddl) {
            if (! $this->db->tableExists($table, false)) {
                $this->db->query($ddl);
            }
        }
        // The tables above were made with plain SQL, which the connection's cached table list does not see:
        // without this, the next migrations' tableExists() guards would think they are missing and fail.
        $this->db->resetDataCache();
    }

    public function down()
    {
        // Some tables may have existed before this migration. Never drop those
        // (or subsequently entered customer data) during a rollback.
        throw new RuntimeException('Base schema rollback is intentionally blocked. Restore a database backup instead.');
    }
}
