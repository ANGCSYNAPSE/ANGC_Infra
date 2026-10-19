-- ─────────────────────────────────────────────────────────────────────────────
-- Users: mark an account as a ledger-only "shadow" account
-- ─────────────────────────────────────────────────────────────────────────────
-- When an archived member's commission is redirected (see
-- add_commission_reassign_to_users.sql), the admin may want to send it
-- somewhere that isn't a real member — a second company-style bucket, for
-- example — without inventing a fake person who then shows up in everyone's
-- referral tree. is_ledger_account marks exactly that: a normal `users` row
-- (so all the existing income/commission/withdrawal code keeps working on it
-- unmodified) that NetworkController::getTree() excludes on purpose. It is
-- never anyone's sponsor in the visible tree and never appears as a node —
-- only in accounting/ledger contexts.
--
-- Idempotent: safe to run more than once.

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'is_ledger_account');
SET @s := IF(@c = 0,
             'ALTER TABLE `users` ADD COLUMN `is_ledger_account` tinyint(1) NOT NULL DEFAULT 0 COMMENT ''accounting-only shadow account, hidden from the network tree'' AFTER `commission_reassign_to`',
             'SELECT ''skip: users.is_ledger_account'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @c := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'users' AND index_name = 'idx_users_is_ledger_account');
SET @s := IF(@c = 0,
             'ALTER TABLE `users` ADD INDEX `idx_users_is_ledger_account` (`is_ledger_account`)',
             'SELECT ''skip: idx_users_is_ledger_account'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
