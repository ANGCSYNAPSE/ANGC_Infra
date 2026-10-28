-- =====================================================================
-- addon_users : DB-level UNIQUE constraints on identity fields
-- ---------------------------------------------------------------------
-- Add-on users are real people, so their email / mobile / PAN / Aadhaar
-- must be unique. This adds UNIQUE indexes WITHIN addon_users as the DB
-- backstop. Cross-table uniqueness (a value must also not exist in the
-- main `users` table) can't be a single-table constraint — that is
-- enforced in the app (AddonUserController::identityConflicts).
--
-- PREREQUISITE — no duplicates WITHIN addon_users, else the ALTER fails:
--   SELECT email,COUNT(*) c FROM addon_users GROUP BY email   HAVING c>1;
--   SELECT mobile,COUNT(*) c FROM addon_users GROUP BY mobile  HAVING c>1;
--   SELECT pancard,COUNT(*) c FROM addon_users GROUP BY pancard HAVING c>1;
--   SELECT aadhar,COUNT(*) c FROM addon_users GROUP BY aadhar  HAVING c>1;
-- (These columns are NOT NULL/required, so there are no blanks to reconcile.)
--
-- Idempotent: re-running skips indexes that already exist.
-- =====================================================================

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

CALL `_mig_add_unique`('addon_users', 'uq_addon_email',   '`email`');
CALL `_mig_add_unique`('addon_users', 'uq_addon_mobile',  '`mobile`');
CALL `_mig_add_unique`('addon_users', 'uq_addon_pancard', '`pancard`');
CALL `_mig_add_unique`('addon_users', 'uq_addon_aadhar',  '`aadhar`');

DROP PROCEDURE IF EXISTS `_mig_add_unique`;
