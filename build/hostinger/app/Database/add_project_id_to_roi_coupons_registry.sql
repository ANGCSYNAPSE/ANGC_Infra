-- ===========================================================================
--  Per-project scope for ROI codes, coupons and registry bookings
-- ===========================================================================
--  These three tables were the last on the reporting path with no project
--  linkage at all, so their screens silently spanned every project.
--
--  NULL semantics differ by table, deliberately:
--
--    roi_codes.project_id   REQUIRED. An ROI code is project-specific and may
--                           only be applied to a purchase in that project, so
--                           the column is tightened to NOT NULL at the end.
--    coupons.project_id     NULL = redeemable against ANY project. Credit notes
--                           are deliberately project-independent; project_id is
--                           attribution and filtering only.
--    registry_bookings      NULL = legacy row of unknown project. Every new
--                           booking carries the project of its sale.
--
--  SAFE TO RE-RUN. Every step is guarded against information_schema, because
--  MySQL 8 has no ADD COLUMN IF NOT EXISTS. Re-running prints a note per step
--  instead of erroring, so it can be applied to an environment where part of
--  this was already done by hand.
--
--  Existing rows backfill to the LOWEST project id, not a hardcoded 1 —
--  production and local are not in sync, so "the original project" is resolved
--  at run time rather than assumed.
--
--  The column is deliberately NOT `DEFAULT 1`. A default is exactly how the app
--  became single-project in the first place: a missing value lands on project 1
--  silently instead of being rejected or asked for.
--
--  Run:      mysql -u USER -p DBNAME < add_project_id_to_roi_coupons_registry.sql
--  Rollback: see the commented block at the foot of this file.
-- ===========================================================================

-- Which project existing rows belong to. Resolved, never assumed.
SET @proj := (SELECT MIN(id) FROM `projects`);
SELECT IFNULL(CONCAT('Backfilling existing rows to project id ', @proj),
              'WARNING: no rows in `projects` — backfill will be skipped') AS `plan`;

-- ── roi_codes.project_id ───────────────────────────────────────────────────
SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'roi_codes' AND column_name = 'project_id');
SET @s := IF(@c = 0,
  'ALTER TABLE `roi_codes` ADD COLUMN `project_id` INT NULL COMMENT ''project this code applies to'' AFTER `code`',
  'SELECT ''roi_codes.project_id already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @i := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'roi_codes' AND index_name = 'idx_roi_codes_project');
SET @s := IF(@i = 0,
  'ALTER TABLE `roi_codes` ADD KEY `idx_roi_codes_project` (`project_id`)',
  'SELECT ''idx_roi_codes_project already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

UPDATE `roi_codes` SET `project_id` = @proj WHERE `project_id` IS NULL AND @proj IS NOT NULL;

-- ── coupons.project_id ─────────────────────────────────────────────────────
SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'coupons' AND column_name = 'project_id');
SET @s := IF(@c = 0,
  'ALTER TABLE `coupons` ADD COLUMN `project_id` INT NULL COMMENT ''NULL = redeemable against any project'' AFTER `code`',
  'SELECT ''coupons.project_id already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @i := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'coupons' AND index_name = 'idx_coupons_project');
SET @s := IF(@i = 0,
  'ALTER TABLE `coupons` ADD KEY `idx_coupons_project` (`project_id`)',
  'SELECT ''idx_coupons_project already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

UPDATE `coupons` SET `project_id` = @proj WHERE `project_id` IS NULL AND @proj IS NOT NULL;

-- ── registry_bookings.project_id ───────────────────────────────────────────
SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'registry_bookings' AND column_name = 'project_id');
SET @s := IF(@c = 0,
  'ALTER TABLE `registry_bookings` ADD COLUMN `project_id` INT NULL COMMENT ''project of the sale being registered'' AFTER `user_id`',
  'SELECT ''registry_bookings.project_id already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @i := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'registry_bookings' AND index_name = 'idx_registry_bookings_project');
SET @s := IF(@i = 0,
  'ALTER TABLE `registry_bookings` ADD KEY `idx_registry_bookings_project` (`project_id`)',
  'SELECT ''idx_registry_bookings_project already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

UPDATE `registry_bookings` SET `project_id` = @proj WHERE `project_id` IS NULL AND @proj IS NOT NULL;

-- ── ROI codes are project-specific → tighten to NOT NULL ───────────────────
--  Only applied once every row carries a project. If any row is still NULL the
--  ALTER is skipped with a warning rather than failing the whole script —
--  assign those codes a project and re-run.
SET @orphans := (SELECT COUNT(*) FROM `roi_codes` WHERE `project_id` IS NULL);
SET @s := IF(@orphans = 0,
  'ALTER TABLE `roi_codes` MODIFY COLUMN `project_id` INT NOT NULL COMMENT ''ROI codes are project-specific; redeemable only on this project''',
  'SELECT CONCAT(''SKIPPED NOT NULL: '', @orphans, '' roi_codes row(s) still have no project. Assign them and re-run.'') AS warning');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ── Verify ────────────────────────────────────────────────────────────────
SELECT table_name, column_name, is_nullable
  FROM information_schema.columns
 WHERE table_schema = DATABASE() AND column_name = 'project_id'
   AND table_name IN ('roi_codes', 'coupons', 'registry_bookings')
 ORDER BY table_name;

SELECT 'roi_codes' AS `table`, COUNT(*) AS rows_total, COUNT(`project_id`) AS with_project FROM `roi_codes`
UNION ALL SELECT 'coupons', COUNT(*), COUNT(`project_id`) FROM `coupons`
UNION ALL SELECT 'registry_bookings', COUNT(*), COUNT(`project_id`) FROM `registry_bookings`;

-- ===========================================================================
--  ROLLBACK (uncomment to reverse)
-- ===========================================================================
-- ALTER TABLE `roi_codes`         DROP KEY `idx_roi_codes_project`,         DROP COLUMN `project_id`;
-- ALTER TABLE `coupons`           DROP KEY `idx_coupons_project`,           DROP COLUMN `project_id`;
-- ALTER TABLE `registry_bookings` DROP KEY `idx_registry_bookings_project`, DROP COLUMN `project_id`;
