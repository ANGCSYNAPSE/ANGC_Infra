-- ============================================================================
-- Mobile API — token authentication tables (ADDITIVE ONLY)
-- These tables back the isolated api/v1 Bearer-token auth. Nothing in the
-- existing web/session flow reads or writes them.
-- ============================================================================

-- Per-user personal access tokens (access + refresh pair per device/session).
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`             INT(11) NOT NULL,
  `name`                VARCHAR(120) NOT NULL DEFAULT 'mobile',      -- device / client label
  `abilities`           VARCHAR(500) NOT NULL DEFAULT '*',           -- scope (reserved; '*' = full)
  `access_token`        CHAR(64) NOT NULL,                           -- sha256 hash of plaintext access token
  `refresh_token`       CHAR(64) DEFAULT NULL,                       -- sha256 hash of plaintext refresh token
  `access_expires_at`   DATETIME DEFAULT NULL,
  `refresh_expires_at`  DATETIME DEFAULT NULL,
  `last_used_at`        DATETIME DEFAULT NULL,
  `last_ip`             VARCHAR(45) DEFAULT NULL,
  `user_agent`          VARCHAR(255) DEFAULT NULL,
  `revoked`             TINYINT(1) NOT NULL DEFAULT 0,
  `created_at`          DATETIME DEFAULT NULL,
  `updated_at`          DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pat_access`  (`access_token`),
  UNIQUE KEY `uq_pat_refresh` (`refresh_token`),
  KEY `idx_pat_user`    (`user_id`),
  KEY `idx_pat_revoked` (`revoked`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- FCM/APNs device push tokens (one row per installed device per user).
CREATE TABLE IF NOT EXISTS `device_tokens` (
  `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id`       INT(11) NOT NULL,
  `device_token`  VARCHAR(512) NOT NULL,                             -- FCM registration token
  `platform`      ENUM('android','ios','web') NOT NULL DEFAULT 'android',
  `device_name`   VARCHAR(120) DEFAULT NULL,
  `app_version`   VARCHAR(40) DEFAULT NULL,
  `is_active`     TINYINT(1) NOT NULL DEFAULT 1,
  `last_seen_at`  DATETIME DEFAULT NULL,
  `created_at`    DATETIME DEFAULT NULL,
  `updated_at`    DATETIME DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dt_token` (`device_token`(191)),
  KEY `idx_dt_user`   (`user_id`),
  KEY `idx_dt_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
