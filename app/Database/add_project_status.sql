-- ─────────────────────────────────────────────────────────────────────────────
-- Project lifecycle status (multi-project)
--
-- A project moves through exactly one state at a time:
--
--   active     — open for new purchases (the only sellable state)
--   disabled   — admin closed it; hidden from the purchase chooser
--   sold_out   — no sellable inventory left (set automatically, admin can override)
--   completed  — project finished / delivered
--
-- In EVERY non-active state:
--   • no NEW purchase is allowed (guarded server-side, not just in the UI);
--   • existing buyers keep full access — their property, payment history,
--     outstanding dues/instalments and refund/registry processes all continue.
--     Due payments run through the separate `topup` routes, which are NOT gated.
--
-- `status_locked` = 1 means an admin set the status by hand, so the automatic
-- sold-out sync must leave it alone (this is the "admin can override" rule).
--
-- Idempotent: safe to re-run.
-- ─────────────────────────────────────────────────────────────────────────────

DROP PROCEDURE IF EXISTS `_mig_add_col`;
DELIMITER //
CREATE PROCEDURE `_mig_add_col`(IN tbl VARCHAR(64), IN col VARCHAR(64), IN ddl TEXT)
BEGIN
  IF NOT EXISTS (SELECT 1 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=tbl AND COLUMN_NAME=col) THEN
    SET @s = CONCAT('ALTER TABLE `', tbl, '` ADD COLUMN ', ddl);
    PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
  END IF;
END //
DELIMITER ;

CALL `_mig_add_col`('projects','status',
  "`status` ENUM('active','disabled','sold_out','completed') NOT NULL DEFAULT 'active'
   COMMENT 'only active allows new purchases' AFTER `project_type`");

CALL `_mig_add_col`('projects','status_locked',
  "`status_locked` TINYINT(1) NOT NULL DEFAULT 0
   COMMENT '1 = admin set status by hand; auto sold-out sync must not change it' AFTER `status`");

CALL `_mig_add_col`('projects','status_note',
  "`status_note` VARCHAR(255) NULL COMMENT 'optional reason, shown to admins' AFTER `status_locked`");

CALL `_mig_add_col`('projects','status_changed_at',
  "`status_changed_at` DATETIME NULL AFTER `status_note`");

DROP PROCEDURE IF EXISTS `_mig_add_col`;

DROP PROCEDURE IF EXISTS `_mig_add_index`;
DELIMITER //
CREATE PROCEDURE `_mig_add_index`(IN tbl VARCHAR(64), IN idx VARCHAR(64), IN ddl TEXT)
BEGIN
  IF NOT EXISTS (SELECT 1 FROM information_schema.STATISTICS
                 WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=tbl AND INDEX_NAME=idx) THEN
    SET @s = CONCAT('ALTER TABLE `', tbl, '` ADD ', ddl);
    PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;
  END IF;
END //
DELIMITER ;
CALL `_mig_add_index`('projects','idx_projects_status', "INDEX `idx_projects_status` (`status`)");
DROP PROCEDURE IF EXISTS `_mig_add_index`;

-- Existing projects stay open for business.
UPDATE `projects` SET `status` = 'active' WHERE `status` IS NULL;

SELECT `id`, `project_name`, `project_type`, `status`, `status_locked` FROM `projects` ORDER BY `id`;
