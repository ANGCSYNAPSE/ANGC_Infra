-- ─────────────────────────────────────────────────────────────────────────────
-- Plot side attributes — what each of a plot's four sides abuts.
--
-- Sides are named from the buyer's point of view, standing on the approach road
-- looking INTO the plot:
--
--                     rear
--              ┌──────────────┐
--         left │     PLOT     │ right
--              └──────────────┘
--                    front          <- the road you arrive on
--
-- Each side records WHAT it abuts (another plot, a road, a park, a boundary
-- wall …), a reference (the neighbour's plot number, or a name like "Central
-- Park"), and — for roads — the width in feet.
--
-- `front`/`rear` are the two depth edges and `left`/`right` the two frontage
-- edges; which is which is derived from the traced geometry by
-- `php spark plots:derive-sides`, so neighbours never have to be typed in.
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

-- Front road width is asked about often enough to deserve its own home, but it
-- is simply side_front_width_ft; no separate column.
CALL `_mig_add_col`('project_plots','side_front_type',
  "`side_front_type` ENUM('plot','road','park','boundary_wall','open_space','other') NULL AFTER `facing`");
CALL `_mig_add_col`('project_plots','side_front_ref',
  "`side_front_ref` VARCHAR(100) NULL COMMENT 'neighbour plot_no, or a label' AFTER `side_front_type`");
CALL `_mig_add_col`('project_plots','side_front_width_ft',
  "`side_front_width_ft` DECIMAL(6,2) NULL COMMENT 'road width in feet' AFTER `side_front_ref`");

CALL `_mig_add_col`('project_plots','side_rear_type',
  "`side_rear_type` ENUM('plot','road','park','boundary_wall','open_space','other') NULL AFTER `side_front_width_ft`");
CALL `_mig_add_col`('project_plots','side_rear_ref',
  "`side_rear_ref` VARCHAR(100) NULL AFTER `side_rear_type`");
CALL `_mig_add_col`('project_plots','side_rear_width_ft',
  "`side_rear_width_ft` DECIMAL(6,2) NULL AFTER `side_rear_ref`");

CALL `_mig_add_col`('project_plots','side_left_type',
  "`side_left_type` ENUM('plot','road','park','boundary_wall','open_space','other') NULL AFTER `side_rear_width_ft`");
CALL `_mig_add_col`('project_plots','side_left_ref',
  "`side_left_ref` VARCHAR(100) NULL AFTER `side_left_type`");
CALL `_mig_add_col`('project_plots','side_left_width_ft',
  "`side_left_width_ft` DECIMAL(6,2) NULL AFTER `side_left_ref`");

CALL `_mig_add_col`('project_plots','side_right_type',
  "`side_right_type` ENUM('plot','road','park','boundary_wall','open_space','other') NULL AFTER `side_left_width_ft`");
CALL `_mig_add_col`('project_plots','side_right_ref',
  "`side_right_ref` VARCHAR(100) NULL AFTER `side_right_type`");
CALL `_mig_add_col`('project_plots','side_right_width_ft',
  "`side_right_width_ft` DECIMAL(6,2) NULL AFTER `side_right_ref`");

-- How the sides were established, so a later re-derivation knows what a human
-- has since corrected.
CALL `_mig_add_col`('project_plots','sides_source',
  "`sides_source` ENUM('derived','manual','mixed') NULL COMMENT 'derived = from traced geometry' AFTER `side_right_width_ft`");

DROP PROCEDURE IF EXISTS `_mig_add_col`;

-- Filtering on frontage is a real sales question ("what is park-facing?").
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
CALL `_mig_add_index`('project_plots','idx_plots_front_type',
  "INDEX `idx_plots_front_type` (`project_id`,`side_front_type`)");
DROP PROCEDURE IF EXISTS `_mig_add_index`;

SELECT COUNT(*) AS side_columns_added FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='project_plots' AND COLUMN_NAME LIKE 'side\_%';
