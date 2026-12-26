<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

/**
 * Moves documents saved by older code inside the web folder (ID cards, receipts, refund papers, payout proofs)
 * into writable/secure_uploads, and points their records there. Safe to run more than once.
 */
class PrivateFileMover
{
    /** table => [primary key, columns holding private documents] */
    private const COLUMNS = [
        'users'       => ['id', ['aadharfimage', 'aadharbimage', 'panimage']],
        'addon_users' => ['id', ['aadharfimage', 'aadharbimage', 'panimage']],
        'payments'    => ['id', ['payment_pic', 'tds_challan_file', 'tds_receipt_file']],
        'refunds'     => ['id', ['request_document']],
        'withdrawals' => ['id', ['screenshot']],
        'user_gst'    => ['id', ['company_pan_image']],
    ];

    /** Pictures every such row shares; they hold nothing private. */
    private const PLACEHOLDERS = '#(^|/)(pg_pending|pg_auto_confirmed|receipt_123)\.[a-z]+$#i';

    private BaseConnection $db;
    private string $web;
    private string $private;

    public function __construct(?BaseConnection $db = null, ?string $web = null, ?string $private = null)
    {
        $this->db      = $db ?? db_connect();
        $this->web     = rtrim($web ?? FCPATH, '/\\') . '/';
        $this->private = rtrim($private ?? WRITEPATH . 'secure_uploads', '/\\') . '/';
    }

    /** @return array{moved:int, missing:int} records re-pointed, and records whose file was not found */
    public function run(): array
    {
        if (! is_dir($this->private) && ! mkdir($this->private, 0775, true) && ! is_dir($this->private)) {
            throw new \RuntimeException('Cannot create the private upload folder.');
        }
        $moved = $missing = 0;
        $done  = [];   // old file => new name, so a file two records share is copied once

        foreach (self::COLUMNS as $table => [$key, $columns]) {
            if (! $this->db->tableExists($table)) {
                continue;
            }
            foreach ($columns as $column) {
                if (! $this->db->fieldExists($column, $table)) {
                    continue;
                }
                $rows = $this->db->table($table)->select("{$key} AS k, {$column} AS f")
                    ->where("{$column} IS NOT NULL", null, false)->where("{$column} !=", '')
                    ->get()->getResultArray();
                foreach ($rows as $row) {
                    $stored = str_replace('\\', '/', (string) $row['f']);
                    if (str_starts_with($stored, 'secure:') || preg_match('#^https?://#i', $stored) || preg_match(self::PLACEHOLDERS, $stored)) {
                        continue;
                    }
                    $source = $this->locate($stored);
                    if ($source === null) {
                        $missing++;
                        continue;
                    }
                    if (! isset($done[$source])) {
                        $name = basename($source);
                        if (is_file($this->private . $name) && md5_file($this->private . $name) !== md5_file($source)) {
                            $name = bin2hex(random_bytes(6)) . '_' . $name;
                        }
                        if (! is_file($this->private . $name) && ! copy($source, $this->private . $name)) {
                            $missing++;
                            continue;
                        }
                        $done[$source] = $name;
                    }
                    $this->db->table($table)->where($key, $row['k'])->update([$column => 'secure:' . $done[$source]]);
                    $moved++;
                }
            }
        }

        // The public copies go only after every record points at the private one.
        foreach (array_keys($done) as $source) {
            @unlink($source);
        }

        return ['moved' => $moved, 'missing' => $missing];
    }

    /** The file inside the web folder that an old record means, if it is there. */
    private function locate(string $stored): ?string
    {
        $path = ltrim($stored, '/');
        $name = basename($path);
        if (str_contains($path, '..') || $name === '' || $name === 'index.html') {
            return null;
        }
        $candidates = [$path, preg_replace('#^public/#', '', $path), 'public/' . $path];
        if ($path === $name) {   // some old records hold only the file name
            foreach (['uploads/', 'uploads/receipts/', 'uploads/withdrawals/', 'uploads/tds/', 'uploads/refunds/', 'public/uploads/', 'public/uploads/receipts/'] as $folder) {
                $candidates[] = $folder . $name;
            }
        }
        foreach ($candidates as $candidate) {
            // only ever touch files under an uploads folder
            if (preg_match('#(^|/)uploads/#', $candidate) && is_file($this->web . $candidate)) {
                return $this->web . $candidate;
            }
        }

        return null;
    }
}
