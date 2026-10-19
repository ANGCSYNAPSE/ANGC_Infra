-- ===========================================================================
--  Per-project settings, with fall-back to the company value
-- ===========================================================================
--  Every setting used to be a single global row, which meant one number had to
--  serve projects with nothing in common. The clearest damage was
--  refund_admin_cost_per_unit = 10000: that is 9.1% of a HYBRID FARMIN unit
--  (base 1,10,000) but 66.7% of a Nova Grid plot (base 15,000). A refund on a
--  plot confiscated roughly half its value as "admin cost". Nobody chose that —
--  the setting simply had nowhere else to live.
--
--  Resolution order, implemented in ProjectSettingService::get():
--
--      project_settings[projectId][key]   the project's own override
--   -> settings[key]                      the company value
--   -> hardcoded default                  last resort
--
--  A project with no row here behaves EXACTLY as it does today, so applying
--  this file changes no behaviour on its own. Overrides are opt-in per project
--  and per key, and "inherits the company default" stays a real, visible state
--  rather than a number duplicated into every project.
--
--  Why a table and not more columns on `projects`:
--  `projects.min_withdrawal_value` and `projects.project_base_percent` set the
--  column precedent, but each new per-project setting would then need its own
--  migration, and a column cannot distinguish "deliberately set to the same
--  value" from "never configured". A key/value row can simply be absent.
--
--  Keys that are per-project as of this file (owner's decision, 2026-08-03):
--    refund_admin_cost_per_unit         a rupee AMOUNT, not a rate
--    commission_refundable_cap_percent  typed deliberately below the ceiling,
--                                       NOT derived from the rank ladder
--    purchase_with_pending_payment      dues block within their own project only
--
--  Deliberately NOT per-project: refund_document_upload_days (company policy),
--  broker_registration_fee (registration is project-independent), and every
--  statutory rate.
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_project_settings.sql
-- ===========================================================================

SET @c := (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'project_settings');
SET @s := IF(@c = 0,
  'CREATE TABLE `project_settings` (
     `id`         INT NOT NULL AUTO_INCREMENT,
     `project_id` INT NOT NULL,
     `key`        VARCHAR(255) NOT NULL,
     `value`      VARCHAR(255) NOT NULL,
     `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
     PRIMARY KEY (`id`),
     UNIQUE KEY `uniq_project_setting` (`project_id`, `key`),
     KEY `idx_project_settings_project` (`project_id`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
     COMMENT=''per-project overrides; absent row = inherit the company value''',
  'SELECT ''project_settings already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------------------
--  Persist the three settings the admin screen displays but never stored.
--  Until now the page rendered a hardcoded fallback that looked identical to a
--  saved value, so editing the constant in code silently changed what the admin
--  saw, with no audit trail. company_account_user_id is the one that mattered:
--  it defaults to user 1 and is consulted throughout the commission chain.
--
--  Values inserted here are exactly the fallbacks the code already used, so
--  nothing changes — it only becomes visible and auditable.
-- ---------------------------------------------------------------------------
INSERT INTO `settings` (`key`, `value`)
SELECT * FROM (
  SELECT 'company_account_user_id'           AS k, '1'    AS v UNION ALL
  SELECT 'commission_refundable_cap_percent',       '14.5'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `settings` s WHERE s.`key` = seed.k);

-- ---------------------------------------------------------------------------
--  Retire dead settings.
--
--  plot_areas_test_mode_2  zero references anywhere in the codebase — a
--                          development leftover sitting in production config.
--  lifetime_income_rate    lifetime income distribution is permanently
--                          disabled and its endpoint neutered; the row would
--                          imply a lever that does nothing. (It has no row
--                          today either — this is belt-and-braces in case a
--                          deployment created one.)
-- ---------------------------------------------------------------------------
DELETE FROM `settings` WHERE `key` IN ('plot_areas_test_mode_2', 'lifetime_income_rate');

-- ---------------------------------------------------------------------------
--  Verify
-- ---------------------------------------------------------------------------
SELECT COUNT(*) AS project_settings_table_present
  FROM information_schema.tables
 WHERE table_schema = DATABASE() AND table_name = 'project_settings';

SELECT `key`, `value` FROM `settings`
 WHERE `key` IN ('company_account_user_id', 'commission_refundable_cap_percent',
                 'plot_areas_test_mode_2', 'lifetime_income_rate')
 ORDER BY `key`;
