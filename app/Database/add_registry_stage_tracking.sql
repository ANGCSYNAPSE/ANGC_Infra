-- =====================================================================
--  REGISTRY STAGE TRACKING  —  registry_bookings pipeline
-- ---------------------------------------------------------------------
--  The admin dashboard "Registry Overview — Distribution" tracks each
--  registry booking through a linear fulfilment pipeline:
--
--     Pending -> Confirmed -> Processed -> Received -> Scanned
--             -> Uploaded  -> Delivered            (+ Cancelled / Missed)
--
--  `registry_bookings.status` already holds the CURRENT stage. To chart
--  throughput over time (and audit when each stage happened) we add one
--  nullable timestamp per post-confirmation stage. Each is stamped by
--  RegistryController::updateStatus() when the booking advances.
--
--  SAFE TO RUN / RE-RUN: every column is guarded via information_schema.
--
--  Apply on production (CLI):
--      mysql -u <user> -p <db> < add_registry_stage_tracking.sql
-- =====================================================================

DROP PROCEDURE IF EXISTS `_mig_add_col`;
DELIMITER $$
CREATE PROCEDURE `_mig_add_col`(IN p_tbl VARCHAR(64), IN p_col VARCHAR(64), IN p_ddl TEXT)
BEGIN
  IF NOT EXISTS (
        SELECT 1 FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl AND COLUMN_NAME = p_col
  ) THEN
    SET @ddl = CONCAT('ALTER TABLE `', p_tbl, '` ADD COLUMN ', p_ddl);
    PREPARE st FROM @ddl; EXECUTE st; DEALLOCATE PREPARE st;
  END IF;
END$$
DELIMITER ;

CALL `_mig_add_col`('registry_bookings', 'processed_at',
  "`processed_at` DATETIME NULL DEFAULT NULL COMMENT 'When the booking moved to Processed' AFTER `status`");
CALL `_mig_add_col`('registry_bookings', 'received_at',
  "`received_at` DATETIME NULL DEFAULT NULL COMMENT 'When the registry document was Received' AFTER `processed_at`");
CALL `_mig_add_col`('registry_bookings', 'scanned_at',
  "`scanned_at` DATETIME NULL DEFAULT NULL COMMENT 'When the registry document was Scanned' AFTER `received_at`");
CALL `_mig_add_col`('registry_bookings', 'uploaded_at',
  "`uploaded_at` DATETIME NULL DEFAULT NULL COMMENT 'When the registry document was Uploaded' AFTER `scanned_at`");
CALL `_mig_add_col`('registry_bookings', 'delivered_at',
  "`delivered_at` DATETIME NULL DEFAULT NULL COMMENT 'When the registry was Delivered' AFTER `uploaded_at`");

DROP PROCEDURE IF EXISTS `_mig_add_col`;
