-- ─────────────────────────────────────────────────────────────────────────────
-- Registry calendar: drop the legacy global UNIQUE on available_date
-- ─────────────────────────────────────────────────────────────────────────────
-- Registry slots became per project when project_id was added, with
-- uniqueness on (project_id, available_date) — see uq_registry_dates_project_date.
-- The older UNIQUE on available_date ALONE was never removed, so two projects
-- still could not open the same date, and — now that "All Projects" edits a
-- SHARED calendar stored as project_id = NULL — a project could not override a
-- shared date with a slot of its own either. The composite key is the one that
-- expresses the rule; this one only contradicts it.
--
-- Idempotent: safe to run more than once.

SET @c := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE()
              AND table_name   = 'registry_available_dates'
              AND index_name   = 'available_date');
SET @s := IF(@c > 0,
             'ALTER TABLE `registry_available_dates` DROP INDEX `available_date`',
             'SELECT ''skip: registry_available_dates.available_date unique already gone'' AS note');
PREPARE stmt FROM @s; EXECUTE stmt; DEALLOCATE PREPARE stmt;
