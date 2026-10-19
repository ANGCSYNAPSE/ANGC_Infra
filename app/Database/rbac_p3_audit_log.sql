-- RBAC reactivation — Phase 3: permission audit log.
-- While the PermissionFilter runs in AUDIT mode it records, for every
-- permission-gated request, which (role, module, action) was exercised and
-- whether it WOULD have been allowed under real enforcement. One row per
-- distinct combination (upserted with a hit counter) keeps the table tiny.
-- Phase 4 seeds role_permissions straight from this table.

CREATE TABLE IF NOT EXISTS `permission_audit_log` (
  `id`           INT AUTO_INCREMENT PRIMARY KEY,
  `role_id`      INT          NOT NULL DEFAULT 0,          -- 0 = no role / not logged in
  `module`       VARCHAR(64)  NOT NULL,
  `action`       VARCHAR(32)  NOT NULL,                    -- view | create | edit | delete | …
  `decision`     VARCHAR(16)  NOT NULL,                    -- 'allow' | 'would_deny'
  `hits`         INT          NOT NULL DEFAULT 1,
  `last_route`   VARCHAR(255) DEFAULT NULL,
  `last_user_id` INT          DEFAULT NULL,
  `first_seen`   DATETIME     DEFAULT NULL,
  `last_seen`    DATETIME     DEFAULT NULL,
  UNIQUE KEY `uq_combo` (`role_id`, `module`, `action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
