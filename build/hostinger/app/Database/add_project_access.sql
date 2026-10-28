-- ===========================================================================
--  Per-project access control
-- ===========================================================================
--  Until now there was NO access control. `purchasableProjects()` filtered on
--  `status = 'active'` and took no user at all, so every member saw every
--  active project and could buy any of them. The only lever was the project's
--  own status — all-or-nothing, and turning it off also stopped existing buyers
--  mid-instalment.
--
--  Two modes, set per project:
--
--    selected  only members with a row in project_user_access  (the default)
--    all       every member may see and buy it
--
--  ── PRIVATE FIRST, AND OPENING IS ONE-WAY ─────────────────────────────────
--  Every project starts private. The column defaults to 'selected', and
--  access_mode is deliberately NOT in ProjectModel::$allowedFields, so neither
--  the create form nor a crafted POST can make a project public at birth. The
--  admin opens it later, as a separate decision.
--
--  That decision cannot be reversed: 'selected' -> 'all' is allowed, 'all' ->
--  'selected' is refused by ProjectAccessService::setMode(). Opening a project
--  is a public act — every member has seen it on their purchase page and some
--  will have planned around it, so withdrawing it is not a settings change.
--  To stop new purchases on an open project, set its STATUS to disabled;
--  existing buyers keep their records and can still pay off any balance.
--
--  Existing projects are explicitly set to 'all' by this script, because both
--  are currently open to everyone and silently closing them would strand
--  members mid-purchase.
--
--  ── ACCESS IS NOT THE SAME AS RECORDS ─────────────────────────────────────
--  Revoking access blocks NEW purchases only. A member who already bought must
--  keep their purchase history, dues, Pay Now, registry booking and income
--  rows — and with penalties now accruing at 1%/day, a revoked member who still
--  owes money must still be able to pay. Enforcement lives in the purchase
--  paths, never in the record-reading paths.
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_project_access.sql
-- ===========================================================================

-- ---------------------------------------------------------------------------
--  1. The mode flag
-- ---------------------------------------------------------------------------
SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'projects'
              AND column_name = 'access_mode');
SET @s := IF(@c = 0,
  'ALTER TABLE `projects`
     ADD COLUMN `access_mode` ENUM(''all'',''selected'') NOT NULL DEFAULT ''selected''
     COMMENT ''all = open to every member; selected = only project_user_access rows''
     AFTER `status_note`',
  'SELECT ''projects.access_mode already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- Existing projects keep today's behaviour. Only run this the first time the
-- column is created, so a later re-run cannot reopen a project someone closed.
SET @s := IF(@c = 0,
  'UPDATE `projects` SET `access_mode` = ''all''',
  'SELECT ''existing projects already initialised — not touched'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------------------
--  2. Who may see a 'selected' project
--
--  Revocation is a soft delete (`revoked_at`), not a DELETE. Who granted access
--  to which project, when, and who took it away is exactly the sort of thing
--  that gets asked about six months later.
-- ---------------------------------------------------------------------------
SET @c := (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'project_user_access');
SET @s := IF(@c = 0,
  'CREATE TABLE `project_user_access` (
     `id`          INT NOT NULL AUTO_INCREMENT,
     `project_id`  INT NOT NULL,
     `user_id`     INT NOT NULL,
     `granted_by`  INT NULL      COMMENT ''admin/company user who granted it'',
     `granted_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `revoked_by`  INT NULL,
     `revoked_at`  DATETIME NULL COMMENT ''NULL = access is live'',
     `note`        VARCHAR(255) NULL,
     `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
     PRIMARY KEY (`id`),
     UNIQUE KEY `uniq_project_user` (`project_id`, `user_id`),
     KEY `idx_pua_user`    (`user_id`),
     KEY `idx_pua_project` (`project_id`),
     KEY `idx_pua_live`    (`project_id`, `revoked_at`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
     COMMENT=''per-member access to projects whose access_mode = selected''',
  'SELECT ''project_user_access already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- UNIQUE(project_id, user_id) means re-granting revoked access updates the same
-- row rather than stacking duplicates — the service clears revoked_at.

-- ---------------------------------------------------------------------------
--  3. Its own permission module
--
--  Deliberately separate from `project-manage`. A company user whose job is to
--  admit members to a project should not thereby be able to edit unit prices,
--  khasra details or the rank ladder. Different job, different key.
-- ---------------------------------------------------------------------------
INSERT INTO `modules` (`name`, `display_name`, `description`)
SELECT 'project-access', 'Project Access', 'Grant or revoke member access to individual projects.'
 WHERE NOT EXISTS (SELECT 1 FROM `modules` WHERE `name` = 'project-access');

-- Admin (1) and Company (4) get it. Company is the GSIPL employee role that
-- does this day to day; Admin keeps everything as always.
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`)
SELECT r.id, m.id, 1, 1, 1, 1
  FROM `roles` r
  JOIN `modules` m ON m.name = 'project-access'
 WHERE r.id IN (1, 4)
   AND NOT EXISTS (
        SELECT 1 FROM `role_permissions` rp
         WHERE rp.role_id = r.id AND rp.module_id = m.id);

-- ---------------------------------------------------------------------------
--  Verify
-- ---------------------------------------------------------------------------
SELECT id, project_name, status, access_mode FROM `projects` ORDER BY id;

SELECT r.name AS role, m.name AS module, rp.can_view, rp.can_edit
  FROM `role_permissions` rp
  JOIN `roles` r   ON r.id = rp.role_id
  JOIN `modules` m ON m.id = rp.module_id
 WHERE m.name = 'project-access'
 ORDER BY r.id;
