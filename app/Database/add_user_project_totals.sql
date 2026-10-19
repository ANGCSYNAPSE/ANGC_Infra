-- ===========================================================================
--  Per-project totals per member
-- ===========================================================================
--  The totals on `users` are single-project by construction:
--
--    * sold_units and total_team_properties SUM units across projects. HYBRID
--      FARMIN sells UNITS out of a 90,000 pool; Nova Grid sells PLOTS. Adding
--      them produces a number that means nothing — it is not a scoping bug but
--      a category error.
--    * total_team_purchase is pooled ₹. Legitimate to add, but rank upgrades
--      now qualify on a project's OWN team volume against that project's OWN
--      threshold, so a pooled figure cannot answer the question being asked.
--
--  This table is the per-project source of truth. Everything in it is derived
--  from `payments`, so it is always reproducible — `spark totals:rebuild`
--  recomputes it from scratch, which is also how the backfill is verified.
--
--  The pooled columns on `users` are left in place and still written. Too much
--  reads them to remove safely; they are retired later, once nothing does.
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_user_project_totals.sql
--  Then: php spark totals:rebuild
-- ===========================================================================

SET @t := (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'user_project_totals');
SET @s := IF(@t = 0, "
CREATE TABLE `user_project_totals` (
  `user_id`        INT NOT NULL,
  `project_id`     INT NOT NULL,
  -- Sales by this member AND their whole downline, in this project.
  -- The rank qualification input.
  `team_purchase`  DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  -- Members in this member's downline who have bought in this project,
  -- counting the member themselves when they have.
  `team_size`      INT NOT NULL DEFAULT 0,
  -- Units/plots bought by this member AND their downline in this project.
  -- Separate from sold_units (the member's own).
  `team_units`     INT NOT NULL DEFAULT 0,
  -- Units/plots this member bought in this project. NEVER add across
  -- projects: units and plots are different things.
  `sold_units`     INT NOT NULL DEFAULT 0,
  -- This member's own spend in this project.
  `purchase_value` DECIMAL(14,2) NOT NULL DEFAULT 0.00,
  `updated_at`     DATETIME NULL,
  PRIMARY KEY (`user_id`, `project_id`),
  KEY `idx_upt_project` (`project_id`),
  KEY `idx_upt_volume` (`project_id`, `team_purchase`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
", 'SELECT ''user_project_totals already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ── Verify ────────────────────────────────────────────────────────────────
SELECT COUNT(*) AS rows_now FROM `user_project_totals`;

-- After `php spark totals:rebuild`, per-project team volume must reconcile to
-- the pooled column for every member — that is the check that the split is
-- faithful:
--
--   SELECT u.id, u.total_team_purchase AS pooled,
--          COALESCE(SUM(t.team_purchase), 0) AS split
--     FROM users u
--     LEFT JOIN user_project_totals t ON t.user_id = u.id
--    GROUP BY u.id, u.total_team_purchase
--   HAVING ABS(pooled - split) > 0.01;

-- ===========================================================================
--  ROLLBACK (uncomment to reverse)
-- ===========================================================================
-- DROP TABLE IF EXISTS `user_project_totals`;
