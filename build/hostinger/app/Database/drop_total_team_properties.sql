-- ===========================================================================
--  Retire users.total_team_properties
-- ===========================================================================
--  This column summed UNITS across projects. HYBRID FARMIN sells units out of
--  a 90,000 pool; Nova Grid sells plots. Adding them gives an integer that
--  answers no question — a category error, not a scoping bug.
--
--  Team units are now held per project in user_project_totals.team_units,
--  written by DownlineService and derived from the ledger, so they are both
--  correct and reproducible (`php spark teamtotal:run` rebuilds them).
--
--  Nothing reads this column any more: the web dashboard and the mobile API
--  both take team units from user_project_totals, and the only writer
--  (DashboardController::getTeamEarnings) has stopped setting it.
--
--  users.sold_units is deliberately KEPT. Its remaining use is the boolean
--  "owns anything, anywhere" test that decides Investor vs Broker, which is a
--  legitimately pooled question. It is no longer read as a quantity.
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run AFTER add_user_project_totals.sql and `php spark teamtotal:run`.
--  Run: mysql -u USER -p DBNAME < drop_total_team_properties.sql
-- ===========================================================================

-- Sanity check before dropping: per-project team units must be populated.
SELECT COUNT(*) AS rows_in_user_project_totals FROM `user_project_totals`;

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'users'
              AND column_name = 'total_team_properties');
SET @s := IF(@c > 0,
  'ALTER TABLE `users` DROP COLUMN `total_team_properties`',
  'SELECT ''users.total_team_properties already dropped — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ===========================================================================
--  ROLLBACK (uncomment to reverse)
-- ===========================================================================
--  The values are NOT recoverable — they were a cross-project sum. Restoring
--  the column gives zeros; repopulating it would mean re-creating the same
--  meaningless figure.
--
-- ALTER TABLE `users` ADD COLUMN `total_team_properties` INT DEFAULT 0;
