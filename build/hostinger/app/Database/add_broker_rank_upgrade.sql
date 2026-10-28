-- =====================================================================
-- Broker-delegated Rank Upgrade : schema change
-- ---------------------------------------------------------------------
-- Adds a per-user capability flag. When an admin sets can_upgrade_rank = 1
-- for a (broker) user, that user may upgrade the rank of members in THEIR
-- OWN DOWNLINE — upward only, and capped at one rank below their own rank
-- (any rank whose rank_value is strictly less than the grantee's). The
-- authorization is enforced server-side in BrokerRankController.
--
--   can_upgrade_rank = 0  -> normal user (default; no change to existing rows)
--   can_upgrade_rank = 1  -> admin-granted rank-upgrade capability
--
-- Additive + idempotent. DEFAULT 0 leaves every existing row untouched.
-- Safe to run once or repeatedly.
-- =====================================================================

DROP PROCEDURE IF EXISTS `_mig_add_col`;
DELIMITER $$
CREATE PROCEDURE `_mig_add_col`(IN p_tbl VARCHAR(64), IN p_col VARCHAR(64), IN p_ddl TEXT)
BEGIN
  IF EXISTS (SELECT 1 FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl)
     AND NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl AND COLUMN_NAME = p_col) THEN
    SET @ddl = CONCAT('ALTER TABLE `', p_tbl, '` ADD COLUMN ', p_ddl);
    PREPARE st FROM @ddl; EXECUTE st; DEALLOCATE PREPARE st;
  END IF;
END$$
DELIMITER ;

CALL `_mig_add_col`('users', 'can_upgrade_rank',
  "`can_upgrade_rank` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = admin-granted: may upgrade downline ranks up to one below own rank' AFTER `can_create_creditnote`");

DROP PROCEDURE IF EXISTS `_mig_add_col`;
