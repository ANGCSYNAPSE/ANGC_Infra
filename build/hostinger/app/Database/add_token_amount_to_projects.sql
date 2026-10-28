-- ─────────────────────────────────────────────────────────────────────────────
-- Projects: admin-configurable token/initial-payment amount, per project
-- ─────────────────────────────────────────────────────────────────────────────
-- The minimum first/booking payment ("token amount") a buyer must pay was a
-- flat ₹91,000 hard-coded in three places (PaymentController's
-- FULL_PLAN_MIN_FIRST + its bracket fallback, and purchase.php's
-- PLAN90_INITIAL/FULL_MIN_FIRST/bracket arrays) — the same figure for every
-- project regardless of its actual unit price or terms. token_amount lets an
-- admin set this per project from the Edit Project screen; NULL means "no
-- override", so every existing project keeps behaving exactly as before
-- until someone deliberately sets one.
--
-- Idempotent: safe to run more than once.

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'projects' AND column_name = 'token_amount');
SET @s := IF(@c = 0,
             'ALTER TABLE `projects` ADD COLUMN `token_amount` decimal(15,2) DEFAULT NULL COMMENT ''Minimum first/booking payment for this project; NULL = use the app default'' AFTER `unit_base_price`',
             'SELECT ''skip: projects.token_amount'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
