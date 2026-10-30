<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use RuntimeException;

class CompleteNivaraGrandSchema extends Migration
{
    public function up()
    {
        $this->db->resetDataCache(); // see each change made by the migrations before this one (cached table / column lists go stale)
        $columns = [
            'users' => [
                'commission_reassign_to' => 'INT NULL',
                'is_ledger_account' => 'TINYINT(1) NOT NULL DEFAULT 0',
                'online_kyc_enabled' => 'TINYINT(1) NOT NULL DEFAULT 1',
                'mobile_otp_expires_at' => 'DATETIME NULL',
                'payment_status' => 'VARCHAR(30) NULL',
            ],
            'projects' => ['token_amount' => 'DECIMAL(15,2) NULL'],
            'payments' => ['plan_id' => 'INT UNSIGNED NULL', 'plan_terms' => 'LONGTEXT NULL'],
            'withdrawals' => ['bank_id' => 'INT NULL'],
        ];
        foreach ($columns as $table => $fields) {
            foreach ($fields as $name => $definition) {
                if (! $this->db->fieldExists($name, $table)) {
                    $this->db->query("ALTER TABLE `{$table}` ADD COLUMN `{$name}` {$definition}");
                }
            }
        }
        $this->db->query(<<<'SQL'
CREATE TABLE IF NOT EXISTS payment_plans (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    code VARCHAR(16) NOT NULL,
    version INT UNSIGNED NOT NULL DEFAULT 1,
    label VARCHAR(150) NOT NULL,
    subtitle VARCHAR(255) NULL,
    terms LONGTEXT NOT NULL,
    eligibility LONGTEXT NULL,
    display_order INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 0,
    superseded_by INT UNSIGNED NULL,
    created_by INT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    UNIQUE KEY uq_payment_plan_version (project_id, code, version),
    KEY idx_payment_plan_active (project_id, is_active),
    CONSTRAINT fk_payment_plan_project FOREIGN KEY (project_id) REFERENCES projects(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
        $this->db->query(<<<'SQL'
CREATE TABLE IF NOT EXISTS project_rank_values (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED NOT NULL,
    rank_id INT NOT NULL,
    rank_value DECIMAL(5,2) NOT NULL DEFAULT 0,
    UNIQUE KEY uq_project_rank_value (project_id, rank_id),
    CONSTRAINT fk_project_rank_value_project FOREIGN KEY (project_id) REFERENCES projects(id),
    CONSTRAINT fk_project_rank_value_rank FOREIGN KEY (rank_id) REFERENCES ranks(rank_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
        $this->db->query(<<<'SQL'
CREATE TABLE IF NOT EXISTS user_project_rank (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    project_id INT UNSIGNED NOT NULL,
    rank_id INT NOT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    UNIQUE KEY uq_user_project_rank (user_id, project_id),
    CONSTRAINT fk_user_project_rank_user FOREIGN KEY (user_id) REFERENCES users(id),
    CONSTRAINT fk_user_project_rank_project FOREIGN KEY (project_id) REFERENCES projects(id),
    CONSTRAINT fk_user_project_rank_rank FOREIGN KEY (rank_id) REFERENCES ranks(rank_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
SQL);
    }

    public function down()
    {
        throw new RuntimeException('This additive schema repair preserves existing data; restore a backup to reverse it.');
    }
}
