<?php // app/Models/BankModel.php

namespace App\Models;

use CodeIgniter\Model;

/**
 * The shared list of bank names shown in the "Add Bank Account" dropdown.
 * Users pick from this list; whatever they add as "Other" is remembered here
 * so it becomes available to every other user.
 */
class BankModel extends Model
{
    protected $table         = 'banks';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['name', 'is_active', 'created_at'];
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    /** Active bank names, alphabetical — for the Add Bank dropdown. */
    public function activeNames(): array
    {
        // A partially restored local database may be missing this reference
        // table. A dropdown with no choices is recoverable; a fatal error on
        // every dashboard is not. The migration creates/seeds it on normal
        // installs, and this guard keeps every role's panel available until it
        // has been applied.
        if (! $this->db->tableExists($this->table)) {
            log_message('warning', 'Bank reference table is missing; returning an empty bank list. Run migrations.');
            return [];
        }

        return array_column(
            $this->select('name')->where('is_active', 1)->orderBy('name', 'ASC')->findAll(),
            'name'
        );
    }

    /**
     * Add a user-supplied bank to the shared list. No-op when it already exists
     * (case-insensitive, via the DB's default collation), so typos in casing
     * don't create duplicates.
     */
    public function remember(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            return;
        }
        if ($this->where('name', $name)->countAllResults() === 0) {
            $this->insert(['name' => $name, 'is_active' => 1, 'created_at' => date('Y-m-d H:i:s')]);
        }
    }
}
