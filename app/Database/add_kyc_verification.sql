-- =====================================================================
-- Online KYC verification : schema
-- ---------------------------------------------------------------------
-- Adds KYC status/result columns to users, addon_users and userbank, plus
-- a kyc_verifications audit table recording every provider call. Provider-
-- agnostic: the app writes these columns regardless of which KYC driver
-- (mock on staging, real provider in prod) produced the result.
--
-- Per-check flags:
--   aadhaar_verified / pan_verified / bank_verified / gst_verified (0/1)
-- Roll-up:
--   kyc_status : not_started | pending | verified | failed
--   kyc_data   : JSON of provider-returned verified fields (name/address/DOB…)
--   kyc_ref    : provider reference id for the successful eKYC
--
-- Additive + idempotent. Safe to run once or repeatedly.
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

-- ── users + addon_users : identical KYC columns ─────────────────────────────
-- (gst_verified is used only by company-entity KYC; harmless 0 for individuals)
CALL `_mig_add_col`('users','kyc_status',      "`kyc_status` VARCHAR(20) NOT NULL DEFAULT 'not_started' COMMENT 'not_started|pending|verified|failed'");
CALL `_mig_add_col`('users','aadhaar_verified',"`aadhaar_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('users','pan_verified',    "`pan_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('users','bank_verified',   "`bank_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('users','gst_verified',    "`gst_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('users','kyc_verified_at', "`kyc_verified_at` DATETIME NULL DEFAULT NULL");
CALL `_mig_add_col`('users','kyc_data',        "`kyc_data` LONGTEXT NULL DEFAULT NULL COMMENT 'JSON of provider-verified fields'");
CALL `_mig_add_col`('users','kyc_ref',         "`kyc_ref` VARCHAR(100) NULL DEFAULT NULL");

CALL `_mig_add_col`('addon_users','kyc_status',      "`kyc_status` VARCHAR(20) NOT NULL DEFAULT 'not_started'");
CALL `_mig_add_col`('addon_users','aadhaar_verified',"`aadhaar_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('addon_users','pan_verified',    "`pan_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('addon_users','bank_verified',   "`bank_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('addon_users','kyc_verified_at', "`kyc_verified_at` DATETIME NULL DEFAULT NULL");
CALL `_mig_add_col`('addon_users','kyc_data',        "`kyc_data` LONGTEXT NULL DEFAULT NULL");
CALL `_mig_add_col`('addon_users','kyc_ref',         "`kyc_ref` VARCHAR(100) NULL DEFAULT NULL");

-- ── userbank : penny-drop verification result ───────────────────────────────
CALL `_mig_add_col`('userbank','is_verified',          "`is_verified` TINYINT(1) NOT NULL DEFAULT 0");
CALL `_mig_add_col`('userbank','verified_holder_name', "`verified_holder_name` VARCHAR(255) NULL DEFAULT NULL");
CALL `_mig_add_col`('userbank','verified_at',          "`verified_at` DATETIME NULL DEFAULT NULL");

DROP PROCEDURE IF EXISTS `_mig_add_col`;

-- ── kyc_verifications : full audit trail of every provider call ─────────────
CREATE TABLE IF NOT EXISTS `kyc_verifications` (
  `id`            INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `entity_type`   VARCHAR(20)  NOT NULL COMMENT 'user | addon | userbank',
  `entity_id`     INT(11)      NOT NULL,
  `check_type`    VARCHAR(20)  NOT NULL COMMENT 'aadhaar | pan | bank | gst',
  `status`        VARCHAR(20)  NOT NULL DEFAULT 'pending' COMMENT 'pending | success | failed',
  `driver`        VARCHAR(30)  NULL DEFAULT NULL COMMENT 'mock | <provider>',
  `request_ref`   VARCHAR(100) NULL DEFAULT NULL COMMENT 'provider request/txn id',
  `message`       VARCHAR(255) NULL DEFAULT NULL,
  `response_json` LONGTEXT     NULL DEFAULT NULL,
  `created_by`    INT(11)      NOT NULL DEFAULT 0 COMMENT 'user id who triggered',
  `created_at`    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kyc_entity` (`entity_type`, `entity_id`),
  KEY `idx_kyc_check`  (`check_type`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
