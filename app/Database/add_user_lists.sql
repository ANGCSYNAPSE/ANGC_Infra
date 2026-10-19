-- ===========================================================================
--  Member lists — reusable, named sets of members
-- ===========================================================================
--  An admin keeps the same handful of groups in their head: the twelve people
--  who get early access, the brokers in Jaipur, the members who asked about
--  plots. Today those exist only as a mental note, re-assembled by hand every
--  time they are needed — once to grant project access, again to send an
--  email, again for an offer.
--
--  This makes the list itself the thing. Build it once, use it wherever a set
--  of members is needed.
--
--  ── A LIST IS A REFERENCE, NOT A PERMISSION ───────────────────────────────
--  Being on a list grants nothing by itself. It is a saved selection. Applying
--  it to project access writes ordinary rows into project_user_access, so the
--  grant is auditable per member exactly as if each had been picked by hand,
--  and removing someone from the list afterwards does NOT silently revoke
--  their access.
--
--  That is deliberate. A list that quietly rewrote permissions whenever it was
--  edited would mean nobody could ever tell why a member could see a project.
--  Applying a list is an action with a moment and an actor, not a live link.
--
--  First consumer is project access. WhatsApp does not exist yet (see
--  DEFERRED_WORK §1.4 — the settings are there, nothing reads them); email and
--  offers can use the same lists when those flows are built.
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_user_lists.sql
-- ===========================================================================

SET @c := (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'user_lists');
SET @s := IF(@c = 0,
  'CREATE TABLE `user_lists` (
     `id`          INT NOT NULL AUTO_INCREMENT,
     `name`        VARCHAR(120) NOT NULL,
     `description` VARCHAR(255) NULL,
     `created_by`  INT NULL,
     `is_archived` TINYINT(1) NOT NULL DEFAULT 0
                   COMMENT ''hidden from pickers; kept so past uses stay explicable'',
     `created_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `updated_at`  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
     PRIMARY KEY (`id`),
     UNIQUE KEY `uniq_list_name` (`name`),
     KEY `idx_list_archived` (`is_archived`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
     COMMENT=''named, reusable sets of members''',
  'SELECT ''user_lists already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- UNIQUE(name): two lists called "Early access" is a mistake every time, and
-- the whole point is that a human can pick the right one from a dropdown.

SET @c := (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'user_list_members');
SET @s := IF(@c = 0,
  'CREATE TABLE `user_list_members` (
     `id`       INT NOT NULL AUTO_INCREMENT,
     `list_id`  INT NOT NULL,
     `user_id`  INT NOT NULL,
     `added_by` INT NULL,
     `added_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `note`     VARCHAR(255) NULL,
     PRIMARY KEY (`id`),
     UNIQUE KEY `uniq_list_member` (`list_id`, `user_id`),
     KEY `idx_ulm_user` (`user_id`),
     KEY `idx_ulm_list` (`list_id`),
     CONSTRAINT `fk_ulm_list` FOREIGN KEY (`list_id`)
       REFERENCES `user_lists` (`id`) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
     COMMENT=''membership of user_lists''',
  'SELECT ''user_list_members already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ON DELETE CASCADE: membership has no meaning without its list. Deleting a
-- list is allowed precisely because it grants nothing — anything the list was
-- used FOR (project access rows, for instance) was written separately and
-- survives.

-- ---------------------------------------------------------------------------
--  Permission module
--
--  Separate from project-access: keeping reference lists is a different job
--  from admitting members to a project, and the person who curates lists is
--  not necessarily the person who decides who may buy.
-- ---------------------------------------------------------------------------
INSERT INTO `modules` (`name`, `display_name`, `description`)
SELECT 'user-lists', 'Member Lists', 'Create and maintain reusable lists of members.'
 WHERE NOT EXISTS (SELECT 1 FROM `modules` WHERE `name` = 'user-lists');

INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`)
SELECT r.id, m.id, 1, 1, 1, 1
  FROM `roles` r
  JOIN `modules` m ON m.name = 'user-lists'
 WHERE r.id IN (1, 4)
   AND NOT EXISTS (
        SELECT 1 FROM `role_permissions` rp
         WHERE rp.role_id = r.id AND rp.module_id = m.id);

-- ---------------------------------------------------------------------------
--  Verify
-- ---------------------------------------------------------------------------
SELECT COUNT(*) AS user_lists_present        FROM information_schema.tables
 WHERE table_schema = DATABASE() AND table_name = 'user_lists';
SELECT COUNT(*) AS user_list_members_present FROM information_schema.tables
 WHERE table_schema = DATABASE() AND table_name = 'user_list_members';

SELECT r.name AS role, m.name AS module, rp.can_view, rp.can_edit
  FROM `role_permissions` rp
  JOIN `roles` r   ON r.id = rp.role_id
  JOIN `modules` m ON m.id = rp.module_id
 WHERE m.name = 'user-lists'
 ORDER BY r.id;
