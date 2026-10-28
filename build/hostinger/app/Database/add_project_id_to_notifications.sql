-- ===========================================================================
--  Project reference on notifications
-- ===========================================================================
--  A member may hold property in more than one project, so "your instalment is
--  due" or "your registry is approved" is ambiguous without naming the project.
--
--  NULL is meaningful and correct for a large share of notifications:
--
--    project_id SET   the notice concerns ONE project — payment reminders,
--                     penalties, TDS on a sale, registry, commission.
--    project_id NULL  the notice is COMPANY-WIDE and naming a project would be
--                     wrong — KYC, withdrawals, rank changes, profile prompts,
--                     admin broadcasts. Withdrawals in particular draw on one
--                     pooled balance across projects, so attaching a project
--                     would misrepresent them.
--
--  This mirrors the split already used on the dashboard: per-project figures
--  follow the scope, pooled ones deliberately do not.
--
--  SAFE TO RE-RUN — guarded against information_schema, since MySQL 8 has no
--  ADD COLUMN IF NOT EXISTS.
--
--  Existing rows are left NULL rather than backfilled. They predate the column
--  and their project is not reliably recoverable: the sale id lives inside the
--  body text, not in a column. Backfilling by parsing prose would invent data.
--  Old notifications simply show no project chip, which is honest.
--
--  Run: mysql -u USER -p DBNAME < add_project_id_to_notifications.sql
-- ===========================================================================

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'notifications'
              AND column_name = 'project_id');
SET @s := IF(@c = 0,
  'ALTER TABLE `notifications` ADD COLUMN `project_id` INT NULL COMMENT ''project this notice concerns; NULL = company-wide'' AFTER `user_id`',
  'SELECT ''notifications.project_id already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @i := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'notifications'
              AND index_name = 'idx_notifications_project');
SET @s := IF(@i = 0,
  'ALTER TABLE `notifications` ADD KEY `idx_notifications_project` (`project_id`)',
  'SELECT ''idx_notifications_project already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ── Verify ────────────────────────────────────────────────────────────────
SELECT `kind`,
       SUM(`project_id` IS NOT NULL) AS with_project,
       SUM(`project_id` IS NULL)     AS company_wide,
       COUNT(*)                      AS total
  FROM `notifications`
 GROUP BY `kind`
 ORDER BY total DESC;

-- ===========================================================================
--  ROLLBACK (uncomment to reverse)
-- ===========================================================================
-- ALTER TABLE `notifications`
--   DROP KEY `idx_notifications_project`, DROP COLUMN `project_id`;
