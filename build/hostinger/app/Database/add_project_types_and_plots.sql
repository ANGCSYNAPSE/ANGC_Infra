-- =============================================================================
--  Project types + plot inventory (for plotted developments like Nova Grid)
--  -------------------------------------------------------------------------
--  Adds a project TYPE (unit = quantity-of-units farming; plot = discrete plots),
--  a list-price + launch-discount pair (so "₹21,000 list − ₹6,000 = ₹15,000"
--  can be shown), and a `project_plots` inventory table for plot-based projects.
--
--  Idempotent (safe to re-run), matching the repo's _mig_add_col idiom.
--  Apply BEFORE seed_project_novagrid.sql.
--  Apply: mysql -u <user> -p <db> < app/Database/add_project_types_and_plots.sql
-- =============================================================================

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

-- 1. projects: type + list/launch-discount pricing --------------------------
CALL `_mig_add_col`('projects', 'project_type',
  "`project_type` ENUM('unit','plot') NOT NULL DEFAULT 'unit' COMMENT 'unit = quantity of units (farming); plot = discrete plots (development)'");
CALL `_mig_add_col`('projects', 'list_unit_price',
  "`list_unit_price` DECIMAL(15,2) NULL DEFAULT NULL COMMENT 'Pre-discount list price per unit/sq.yd; NULL = same as unit_base_price'");
CALL `_mig_add_col`('projects', 'launch_discount_per_unit',
  "`launch_discount_per_unit` DECIMAL(15,2) NOT NULL DEFAULT 0.00 COMMENT 'Per-unit launch discount; effective = list - discount = unit_base_price'");

-- 2. plot inventory (one row per sellable plot) -----------------------------
CREATE TABLE IF NOT EXISTS `project_plots` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` INT UNSIGNED NOT NULL,
  `plot_no`    VARCHAR(50)  NOT NULL,
  `block`      VARCHAR(20)  DEFAULT NULL,
  `size_value` DECIMAL(10,2) NOT NULL COMMENT 'Plot size in the project unit (e.g. sq. yards)',
  `facing`     VARCHAR(30)  DEFAULT NULL,
  `is_corner`  TINYINT(1)   NOT NULL DEFAULT 0,
  `status`     ENUM('available','held','booked','sold') NOT NULL DEFAULT 'available',
  `sale_id`    VARCHAR(15)  DEFAULT NULL COMMENT 'Sale that booked/sold this plot',
  `user_id`    INT          DEFAULT NULL COMMENT 'Owner once sold',
  `held_until` DATETIME     DEFAULT NULL COMMENT 'Soft-hold expiry during checkout',
  `created_at` DATETIME     DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_project_plot` (`project_id`,`plot_no`),
  KEY `idx_plots_project_status` (`project_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP PROCEDURE IF EXISTS `_mig_add_col`;
