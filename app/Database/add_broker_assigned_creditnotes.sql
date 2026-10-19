-- =====================================================================
-- Broker-assigned Bulk Credit Notes : schema change
-- ---------------------------------------------------------------------
-- Extends the bulk broker-pool credit notes so a batch can be GENERATED
-- FOR a specific broker (the owner) instead of an anonymous pool.
--
--   assigned_broker_id = 0   -> legacy anonymous pool (existing behaviour)
--   assigned_broker_id > 0   -> batch owned by that broker (user id)
--   assigned_ref_code        -> the owner broker's ref_code. Redemption is
--                               gated to registrants whose sponsor_id equals
--                               this (i.e. that broker's own recruits).
--   assigned_at              -> when the batch was assigned.
--
-- The redeemer is still stamped onto user_id / ref_code / description at
-- redemption time (see CouponModel::incrementUsage) — owner and redeemer
-- are tracked in SEPARATE columns, so neither clobbers the other.
--
-- Additive + idempotent. DEFAULT 0 / '' means every existing row and the
-- current single/bulk flows stay exactly as they are. Safe to run once,
-- or repeatedly.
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

DROP PROCEDURE IF EXISTS `_mig_add_index`;
DELIMITER $$
CREATE PROCEDURE `_mig_add_index`(IN p_tbl VARCHAR(64), IN p_idx VARCHAR(64), IN p_cols VARCHAR(255))
BEGIN
  IF EXISTS (SELECT 1 FROM information_schema.TABLES
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl)
     AND NOT EXISTS (SELECT 1 FROM information_schema.STATISTICS
             WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl AND INDEX_NAME = p_idx) THEN
    SET @ddl = CONCAT('CREATE INDEX `', p_idx, '` ON `', p_tbl, '` (', p_cols, ')');
    PREPARE st FROM @ddl; EXECUTE st; DEALLOCATE PREPARE st;
  END IF;
END$$
DELIMITER ;

CALL `_mig_add_col`('coupons', 'assigned_broker_id',
  "`assigned_broker_id` INT(11) NOT NULL DEFAULT 0 COMMENT 'Broker (users.id) this bulk batch is issued to; 0 = anonymous pool' AFTER `is_bulk`");

CALL `_mig_add_col`('coupons', 'assigned_ref_code',
  "`assigned_ref_code` VARCHAR(20) NOT NULL DEFAULT '' COMMENT 'Owner broker ref_code; redemption gated to registrants whose sponsor_id matches' AFTER `assigned_broker_id`");

CALL `_mig_add_col`('coupons', 'assigned_at',
  "`assigned_at` DATETIME NULL DEFAULT NULL COMMENT 'When the batch was assigned to the broker' AFTER `assigned_ref_code`");

-- Broker dashboard filters the whole table by owner — index it.
CALL `_mig_add_index`('coupons', 'idx_assigned_broker_id', '`assigned_broker_id`');

DROP PROCEDURE IF EXISTS `_mig_add_col`;
DROP PROCEDURE IF EXISTS `_mig_add_index`;
