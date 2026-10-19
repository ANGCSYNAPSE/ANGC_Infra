-- ===========================================================================
--  Record the commission rate on every income row
-- ===========================================================================
--  Commission is a percentage of a sale, resolved from the earner's rank IN
--  THE SALE'S PROJECT at the moment the payment is created. That rate was
--  never stored — only the resulting rupee amount — so it could not be
--  reported on, and it could not be reproduced once the earner's rank changed.
--
--  This matters more now that rank upgrades are routine: a member promoted from
--  Consultant to Leader keeps every past commission at the rate they actually
--  earned, and the rate is visible in reporting rather than inferred by
--  dividing amount by sale value.
--
--  Two columns, both nullable:
--
--    commission_percent  the EFFECTIVE rate applied to this row, e.g. 7.00.
--                        NULL for income that is not a percentage of a sale —
--                        reward (rank awards) and lifetime pool distributions.
--    rank_id             the earner's rank at the time, for context. NULL for
--                        the same non-percentage types, and for company income
--                        (the retained remainder, which belongs to no rank).
--
--  Existing rows are left NULL rather than backfilled. The rate is partially
--  recoverable from income_details.rank_differential (a string like "7%") on
--  some rows, but not all, and the earner's rank may have changed since —
--  reconstructing it would be guessing. NULL honestly means "not recorded".
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_commission_percent_to_incomes.sql
-- ===========================================================================

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'incomes'
              AND column_name = 'commission_percent');
SET @s := IF(@c = 0,
  'ALTER TABLE `incomes` ADD COLUMN `commission_percent` DECIMAL(5,2) NULL COMMENT ''effective rate applied to this row; NULL for reward/lifetime'' AFTER `income_type`',
  'SELECT ''incomes.commission_percent already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'incomes'
              AND column_name = 'rank_id');
SET @s := IF(@c = 0,
  'ALTER TABLE `incomes` ADD COLUMN `rank_id` INT NULL COMMENT ''earner rank at the time this was earned'' AFTER `commission_percent`',
  'SELECT ''incomes.rank_id already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @i := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'incomes'
              AND index_name = 'idx_incomes_rate');
SET @s := IF(@i = 0,
  'ALTER TABLE `incomes` ADD KEY `idx_incomes_rate` (`income_type`, `commission_percent`)',
  'SELECT ''idx_incomes_rate already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ── Verify ────────────────────────────────────────────────────────────────
SELECT `income_type`,
       COUNT(*)                             AS rows_total,
       SUM(`commission_percent` IS NOT NULL) AS with_rate
  FROM `incomes`
 GROUP BY `income_type`;

-- ===========================================================================
--  ROLLBACK (uncomment to reverse)
-- ===========================================================================
-- ALTER TABLE `incomes`
--   DROP KEY `idx_incomes_rate`,
--   DROP COLUMN `rank_id`,
--   DROP COLUMN `commission_percent`;
