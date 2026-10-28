-- =====================================================================
--  COMPANY TEAMS  (Phase 5 of the Company-Broker feature)
-- ---------------------------------------------------------------------
--  A company broker can operate through TEAM MEMBERS (agents). The company
--  is the single earning MLM node; team members are non-earning operators
--  bound to it. Sales they source are sponsored by the COMPANY (so all
--  commission accrues to the company), while we still record WHICH member
--  performed the sale for the company's internal reporting.
--
--  Model = "performed-by vs credited-to" split:
--    users.parent_company_id  — an agent's owning company (users.id). NULL for
--                               everyone else. An agent never earns.
--    users.sourced_by_member  — on a CUSTOMER: the agent whose tagged referral
--                               link brought them in (carries attribution from
--                               signup through to their payments).
--    payments.sourced_by      — the agent who sourced this sale (copied from the
--                               buyer's sourced_by_member at purchase time).
--
--  Gated by the existing `company_broker_enabled` setting. SAFE TO RUN / RE-RUN.
--
--  Apply:  mysql -u <user> -p <db> < add_company_teams.sql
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

CALL `_mig_add_col`('users', 'parent_company_id',
  "`parent_company_id` INT NULL DEFAULT NULL COMMENT 'Team agent: the owning company users.id (agent never earns)' AFTER `entity_type`");
CALL `_mig_add_col`('users', 'sourced_by_member',
  "`sourced_by_member` INT NULL DEFAULT NULL COMMENT 'Customer: the team agent whose referral link brought them in' AFTER `parent_company_id`");
CALL `_mig_add_col`('payments', 'sourced_by',
  "`sourced_by` INT NULL DEFAULT NULL COMMENT 'Team agent who sourced this sale (company still earns)' AFTER `sponsor_id`");

DROP PROCEDURE IF EXISTS `_mig_add_col`;

-- Helpful indexes for team lookups / per-member reporting (guarded).
DROP PROCEDURE IF EXISTS `_mig_add_index`;
DELIMITER $$
CREATE PROCEDURE `_mig_add_index`(IN p_tbl VARCHAR(64), IN p_idx VARCHAR(64), IN p_cols VARCHAR(255))
BEGIN
  IF NOT EXISTS (
        SELECT 1 FROM information_schema.STATISTICS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = p_tbl AND INDEX_NAME = p_idx
  ) THEN
    SET @ddl = CONCAT('CREATE INDEX `', p_idx, '` ON `', p_tbl, '` (', p_cols, ')');
    PREPARE st FROM @ddl; EXECUTE st; DEALLOCATE PREPARE st;
  END IF;
END$$
DELIMITER ;

CALL `_mig_add_index`('users', 'idx_users_parent_company', '`parent_company_id`');
CALL `_mig_add_index`('payments', 'idx_payments_sourced_by', '`sourced_by`');

DROP PROCEDURE IF EXISTS `_mig_add_index`;
