-- ===========================================================================
--  Per-project registry calendars
-- ===========================================================================
--  Registry appointments are project-specific: each project has its own
--  available dates and time slots, set by the back office, because different
--  projects register at different sub-registrar offices.
--
--  Consequences of this column, all implemented alongside it:
--
--    * A slot is unique per (project, date, time), not globally. Two projects
--      may legitimately hold 12 Aug 10:00 at the same time, at different
--      offices. Before this, one project taking a slot blocked every other.
--    * A member may hold one open booking PER PROJECT, not one overall. A
--      member who buys into two projects needs two registries; the old rule
--      made the second impossible to book.
--    * A member with one pending registry is shown that project's dates
--      directly; with more than one they choose the project first.
--
--  SAFE TO RE-RUN — guarded against information_schema, since MySQL 8 has no
--  ADD COLUMN IF NOT EXISTS.
--
--  Existing rows backfill to the LOWEST project id: every slot defined so far
--  belongs to the original project. Resolved at run time, not hardcoded, because
--  production and local are not in sync.
--
--  Run AFTER add_project_id_to_roi_coupons_registry.sql (which adds
--  registry_bookings.project_id).
--  Run: mysql -u USER -p DBNAME < add_project_id_to_registry_dates.sql
-- ===========================================================================

SET @proj := (SELECT MIN(id) FROM `projects`);
SELECT IFNULL(CONCAT('Backfilling existing registry dates to project id ', @proj),
              'WARNING: no rows in `projects` — backfill will be skipped') AS `plan`;

-- ── registry_available_dates.project_id ────────────────────────────────────
SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'registry_available_dates'
              AND column_name = 'project_id');
SET @s := IF(@c = 0,
  'ALTER TABLE `registry_available_dates` ADD COLUMN `project_id` INT NULL COMMENT ''project whose registry calendar this slot belongs to'' AFTER `id`',
  'SELECT ''registry_available_dates.project_id already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @i := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'registry_available_dates'
              AND index_name = 'idx_registry_dates_project');
SET @s := IF(@i = 0,
  'ALTER TABLE `registry_available_dates` ADD KEY `idx_registry_dates_project` (`project_id`, `available_date`)',
  'SELECT ''idx_registry_dates_project already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

UPDATE `registry_available_dates`
   SET `project_id` = @proj
 WHERE `project_id` IS NULL AND @proj IS NOT NULL;

-- ── Uniqueness becomes (project, date) ────────────────────────────────────
--  The table carried a UNIQUE index on `available_date` alone, so a date could
--  exist only once across the whole system. That makes per-project calendars
--  impossible: the moment one project offers 16 Sep, no other project can.
--  Replaced with a composite unique on (project_id, available_date).
--
--  Run the SELECT below first if you are unsure — it lists any dates that
--  already appear more than once per project, which would block the new index:
--
--    SELECT project_id, available_date, COUNT(*) c
--      FROM registry_available_dates
--     GROUP BY project_id, available_date HAVING c > 1;

SET @u := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'registry_available_dates'
              AND index_name = 'available_date');
SET @s := IF(@u > 0,
  'ALTER TABLE `registry_available_dates` DROP INDEX `available_date`',
  'SELECT ''old unique index on available_date already dropped — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @u := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'registry_available_dates'
              AND index_name = 'uq_registry_dates_project_date');
SET @s := IF(@u = 0,
  'ALTER TABLE `registry_available_dates` ADD UNIQUE KEY `uq_registry_dates_project_date` (`project_id`, `available_date`)',
  'SELECT ''uq_registry_dates_project_date already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ── Verify ────────────────────────────────────────────────────────────────
SELECT `project_id`, COUNT(*) AS slot_dates
  FROM `registry_available_dates`
 GROUP BY `project_id`;

SELECT index_name, GROUP_CONCAT(column_name ORDER BY seq_in_index) AS cols, non_unique
  FROM information_schema.statistics
 WHERE table_schema = DATABASE() AND table_name = 'registry_available_dates'
 GROUP BY index_name, non_unique;

-- ===========================================================================
--  ROLLBACK (uncomment to reverse)
-- ===========================================================================
-- ALTER TABLE `registry_available_dates`
--   DROP INDEX `uq_registry_dates_project_date`,
--   ADD UNIQUE KEY `available_date` (`available_date`),
--   DROP KEY `idx_registry_dates_project`,
--   DROP COLUMN `project_id`;
