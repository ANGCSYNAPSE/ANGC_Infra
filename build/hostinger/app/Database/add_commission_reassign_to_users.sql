-- ─────────────────────────────────────────────────────────────────────────────
-- Users: record WHERE an archived member's future commission was redirected
-- ─────────────────────────────────────────────────────────────────────────────
-- Archiving a member with an active downline has always re-attached that
-- downline to the archived member's own sponsor (a one-level splice in
-- UserController::archive()) — that part is unchanged. What was missing was
-- any durable, admin-chosen record of WHERE the archived member's commission
-- now flows, for tracing later from the network tree.
--
-- commission_reassign_to is the user id the admin chose at archive time
-- (either the configured company/main account, or a specific upline member
-- found by walking the sponsor chain). NULL for every user who has never been
-- archived, or who was archived with no downline to redirect.
--
-- Idempotent: safe to run more than once.

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'commission_reassign_to');
SET @s := IF(@c = 0,
             'ALTER TABLE `users` ADD COLUMN `commission_reassign_to` int DEFAULT NULL COMMENT ''users.id chosen at archive time to receive this member''''s future commission'' AFTER `deleted_by`',
             'SELECT ''skip: users.commission_reassign_to'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @c := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'users' AND index_name = 'idx_users_commission_reassign_to');
SET @s := IF(@c = 0,
             'ALTER TABLE `users` ADD INDEX `idx_users_commission_reassign_to` (`commission_reassign_to`)',
             'SELECT ''skip: idx_users_commission_reassign_to'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
