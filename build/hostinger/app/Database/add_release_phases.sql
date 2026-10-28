-- ─────────────────────────────────────────────────────────────────────────────
-- MAP step 3 · Release phases
--
-- A plotting project is not sold all at once. The admin opens a named phase
-- ("Launch — Block A", "Phase 2") covering a set of plots; only plots in an
-- OPEN phase can be bought. Everything else stays in inventory, visible on the
-- map but not selectable.
--
-- Sellability is therefore:
--     status = 'available'
--     AND release_phase_id IS NOT NULL
--     AND that phase is_open = 1
--     AND size_is_provisional = 0      (an unconfirmed area must not be priced)
--
-- Idempotent: safe to re-run.
-- ─────────────────────────────────────────────────────────────────────────────

CREATE TABLE IF NOT EXISTS `project_release_phases` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `name`       VARCHAR(100) NOT NULL,
  `is_open`    TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = plots in this phase are on sale',
  `notes`      VARCHAR(255) NULL,
  `opened_at`  DATETIME NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_phase_name` (`project_id`,`name`),
  KEY `idx_phase_project` (`project_id`,`is_open`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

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

CALL `_mig_add_col`('project_plots','release_phase_id',
  "`release_phase_id` INT UNSIGNED NULL COMMENT 'NULL = withheld from sale' AFTER `status`");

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

CALL `_mig_add_index`('project_plots','idx_plots_phase',
  "INDEX `idx_plots_phase` (`release_phase_id`)");

DROP PROCEDURE IF EXISTS `_mig_add_index`;

SELECT (SELECT COUNT(*) FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='project_plots'
          AND COLUMN_NAME='release_phase_id') AS release_phase_col,
       (SELECT COUNT(*) FROM information_schema.TABLES
        WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='project_release_phases') AS phases_table;
