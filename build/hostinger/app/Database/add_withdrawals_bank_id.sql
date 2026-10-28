-- ─────────────────────────────────────────────────────────────────────────────
-- Withdrawals: record WHICH bank account the member asked to be paid into
-- ─────────────────────────────────────────────────────────────────────────────
-- A withdrawal request never recorded an account. Every payout-side screen
-- looked up "the member's default account" at the moment the admin processed
-- it — so if the member changed their default between requesting and payout,
-- the money went to the wrong account, and the member had no way to choose a
-- different one for a particular request at all.
--
-- bank_id points at userbank.id_bank and is captured at request time. The
-- existing bankname / bankaccount columns keep the snapshot text, so a later
-- edit or deletion of the account does not change what an old request says.
--
-- Idempotent: safe to run more than once.

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'withdrawals' AND column_name = 'bank_id');
SET @s := IF(@c = 0,
             'ALTER TABLE `withdrawals` ADD COLUMN `bank_id` int DEFAULT NULL COMMENT ''userbank.id_bank the member chose for this request'' AFTER `user_id`',
             'SELECT ''skip: withdrawals.bank_id'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @c := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'withdrawals' AND index_name = 'idx_withdrawals_bank');
SET @s := IF(@c = 0,
             'ALTER TABLE `withdrawals` ADD INDEX `idx_withdrawals_bank` (`bank_id`)',
             'SELECT ''skip: idx_withdrawals_bank'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
