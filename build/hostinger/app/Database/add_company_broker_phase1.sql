-- =====================================================================
--  COMPANY BROKER — Phase 1 (entity + capture foundation)
-- ---------------------------------------------------------------------
--  Lets a broker be a COMPANY (business entity) rather than only an
--  individual. This migration adds the identity/tax scaffolding only —
--  NO money/behaviour change. The whole capability is gated by the
--  `company_broker_enabled` setting (default 'false'); see COMPANY_BROKER_DESIGN.md.
--
--    users        + entity_type ('Individual'|'Company'), converted_at
--    user_gst     + legal_name, cin_no, registered_address, state_code
--    company_settings + state_code   (GSIPL home state, for place-of-supply)
--    settings     seed feature flag + GST/TDS config defaults (non-destructive)
--
--  SAFE TO RUN / RE-RUN: columns guarded via information_schema; settings
--  seeded only when absent (INSERT ... WHERE NOT EXISTS).
--
--  Apply:  mysql -u <user> -p <db> < add_company_broker_phase1.sql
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

-- 1) users: the entity-type master switch + conversion timestamp -------
CALL `_mig_add_col`('users', 'entity_type',
  "`entity_type` ENUM('Individual','Company') NOT NULL DEFAULT 'Individual' COMMENT 'Broker/member legal entity type' AFTER `broker_investor`");
CALL `_mig_add_col`('users', 'converted_at',
  "`converted_at` DATETIME NULL DEFAULT NULL COMMENT 'When an Individual was converted to a Company' AFTER `entity_type`");

-- 2) user_gst: company identity beyond GSTIN --------------------------
CALL `_mig_add_col`('user_gst', 'legal_name',
  "`legal_name` VARCHAR(255) NULL DEFAULT NULL COMMENT 'Registered legal/business name' AFTER `user_id`");
CALL `_mig_add_col`('user_gst', 'cin_no',
  "`cin_no` VARCHAR(30) NULL DEFAULT NULL COMMENT 'Company CIN (LLP/Pvt/Public)' AFTER `company_pan`");
CALL `_mig_add_col`('user_gst', 'registered_address',
  "`registered_address` TEXT NULL DEFAULT NULL COMMENT 'Registered office address' AFTER `cin_no`");
CALL `_mig_add_col`('user_gst', 'state_code',
  "`state_code` VARCHAR(2) NULL DEFAULT NULL COMMENT 'GST state code (first 2 digits of GSTIN); drives CGST+SGST vs IGST' AFTER `registered_address`");

-- 3) company_settings: GSIPL home state (place-of-supply reference) ----
CALL `_mig_add_col`('company_settings', 'state_code',
  "`state_code` VARCHAR(2) NULL DEFAULT NULL COMMENT 'GSIPL home GST state code (place of supply reference)'");

DROP PROCEDURE IF EXISTS `_mig_add_col`;

-- 4) Seed the feature flag + non-rate GST/TDS config (only when absent) --
--    NOTE: the GST rate and commission TDS rate are NOT seeded here — they are
--    the EXISTING, admin-managed, effective-dated Tax settings:
--        GST rate            = settings.gst_deductable   (e.g. 18)
--        commission TDS rate = settings.tds_payable      (TDS deducted on payouts)
--    The Phase 2 tax engine reads those directly. Only mode/edge/label config
--    (not present in the Tax menu) is seeded below.
INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`)
  SELECT 'company_broker_enabled', 'false', NOW(), NOW()
  WHERE NOT EXISTS (SELECT 1 FROM `settings` WHERE `key` = 'company_broker_enabled');

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`)
  SELECT 'commission_gst_mode', 'inclusive', NOW(), NOW()
  WHERE NOT EXISTS (SELECT 1 FROM `settings` WHERE `key` = 'commission_gst_mode');

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`)
  SELECT 'tds_commission_section', '194H', NOW(), NOW()
  WHERE NOT EXISTS (SELECT 1 FROM `settings` WHERE `key` = 'tds_commission_section');

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`)
  SELECT 'tds_no_pan_rate', '20', NOW(), NOW()
  WHERE NOT EXISTS (SELECT 1 FROM `settings` WHERE `key` = 'tds_no_pan_rate');
