-- =====================================================================
-- Users : DB-level UNIQUE constraints on identity fields
-- ---------------------------------------------------------------------
-- Adds real UNIQUE indexes on email / mobile / pancard / aadhar so the
-- database itself guarantees uniqueness (the app-level is_unique checks
-- have a race window and can be bypassed). This is the authoritative
-- backstop under those checks.
--
-- PREREQUISITES (run the diagnostic FIRST, per environment):
--   1. No duplicate values in any of the four columns, else the ALTER
--      fails. (Check with the dedupe query.)
--   2. Optional fields (pancard / aadhar) must hold NULL, not '', for
--      blanks — MySQL UNIQUE allows many NULLs but rejects repeated ''.
--      This migration normalises '' -> NULL for those two below.
--   3. mobile is NOT NULL: it cannot be normalised to NULL, so there must
--      be no duplicate '' (empty) mobiles either. Check:
--        SELECT mobile, COUNT(*) c FROM users
--        WHERE mobile = '' GROUP BY mobile HAVING c > 1;
--
-- Idempotent: re-running skips indexes that already exist. If a dataset
-- still has duplicates, the matching ALTER fails loudly — clean the dupes
-- and re-run; already-added indexes are left untouched.
-- =====================================================================

-- 1) Normalise empty optional IDs to NULL so the nullable unique indexes
--    don't collapse multiple '' into a conflict. (No-op if already clean.)
UPDATE `users` SET `pancard` = NULL WHERE `pancard` = '';
UPDATE `users` SET `aadhar`  = NULL WHERE `aadhar`  = '';

-- 2) Idempotent UNIQUE-index helper.
DROP PROCEDURE IF EXISTS `_mig_add_unique`;
DELIMITER $$
CREATE PROCEDURE `_mig_add_unique`(IN p_tbl VARCHAR(64), IN p_idx VARCHAR(64), IN p_cols VARCHAR(255))
BEGIN
  IF EXISTS (SELECT 1 FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl)
     AND NOT EXISTS (SELECT 1 FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl AND INDEX_NAME = p_idx) THEN
    SET @ddl = CONCAT('ALTER TABLE `', p_tbl, '` ADD UNIQUE INDEX `', p_idx, '` (', p_cols, ')');
    PREPARE st FROM @ddl; EXECUTE st; DEALLOCATE PREPARE st;
  END IF;
END$$
DELIMITER ;

CALL `_mig_add_unique`('users', 'uq_users_email',   '`email`');
CALL `_mig_add_unique`('users', 'uq_users_mobile',  '`mobile`');
CALL `_mig_add_unique`('users', 'uq_users_pancard', '`pancard`');
CALL `_mig_add_unique`('users', 'uq_users_aadhar',  '`aadhar`');

DROP PROCEDURE IF EXISTS `_mig_add_unique`;
