-- =============================================================================
--  Refund + Resale-units schema
-- =============================================================================
--  Adds the structures needed for the refund / unit-cancellation process:
--    1. projects.resale_units  — running count of units freed for resale
--    2. refunds                — one row per refund payment record
--    3. resale_units           — record of unit batches released for resale,
--                                each linked to the refund that released them
--
--  Charset/collation = utf8mb4_general_ci to match `payments` so sale_id joins
--  cleanly. No hard FKs (consistent with the rest of the schema); relationships
--  are documented in comments and supported by indexes.
--
--  Apply on production:  mysql -u <user> -p <db> < add_refund_and_resale_units.sql
-- =============================================================================

-- 1. projects.resale_units ----------------------------------------------------
ALTER TABLE `projects`
  ADD COLUMN `resale_units` INT NOT NULL DEFAULT 0
  COMMENT 'Units returned to inventory via refund or admin cancellation (non-payment), available for resale'
  AFTER `units_sold`;

-- 2. refunds : refund payment records -----------------------------------------
CREATE TABLE IF NOT EXISTS `refunds` (
  `id`                   INT UNSIGNED      NOT NULL AUTO_INCREMENT,
  `refund_code`          VARCHAR(20)       NOT NULL                COMMENT 'Human-readable id, e.g. GSIPL-RF-00001',
  `sale_id`              VARCHAR(15)       NOT NULL                COMMENT 'Original sale being refunded',
  `user_id`             INT               NOT NULL                COMMENT 'Original owner being refunded',
  `project_id`          INT               NOT NULL,
  `units`               INT               NOT NULL DEFAULT 0      COMMENT 'Units being refunded / cancelled',
  `source`              ENUM('refund','cancellation') NOT NULL DEFAULT 'refund'
                                                                  COMMENT 'refund = user requested; cancellation = admin cancelled for non-payment',
  `amount_paid`         DECIMAL(12,2)     NOT NULL DEFAULT 0.00   COMMENT 'Total verified amount the user paid for this sale',
  `commission_recovered` DECIMAL(12,2)    NOT NULL DEFAULT 0.00   COMMENT 'Commission clawed back from the network',
  `admin_charges`       DECIMAL(12,2)     NOT NULL DEFAULT 0.00   COMMENT 'units * refund_admin_cost_per_unit',
  `tds_amount`          DECIMAL(12,2)     NOT NULL DEFAULT 0.00   COMMENT 'TDS already deducted/deposited for the sale',
  `amount_refundable`   DECIMAL(12,2)     NOT NULL DEFAULT 0.00   COMMENT 'Computed amount due back to the user',
  `amount_refunded`     DECIMAL(12,2)     NOT NULL DEFAULT 0.00   COMMENT 'Amount actually paid back to the user',
  `user_dues`           DECIMAL(12,2)     NOT NULL DEFAULT 0.00   COMMENT 'Net amount still owed TO the user',
  `company_dues`        DECIMAL(12,2)     NOT NULL DEFAULT 0.00   COMMENT 'Net amount still recoverable BY the company',
  `status`              ENUM('pending','processing','completed','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `payment_method`      VARCHAR(50)       NULL,
  `transaction_id`      VARCHAR(100)      NULL,
  `proof`               VARCHAR(255)      NULL                    COMMENT 'Refund payment receipt / screenshot path',
  `notes`               TEXT              NULL,
  `initiated_by`        INT               NULL                    COMMENT 'Admin user id who initiated the refund',
  `processed_by`        INT               NULL                    COMMENT 'Admin user id who completed the refund',
  `requested_at`        DATETIME          NULL,
  `processed_at`        DATETIME          NULL,
  `created_at`          TIMESTAMP         NULL DEFAULT NULL,
  `updated_at`          TIMESTAMP         NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_refund_code` (`refund_code`),
  KEY `idx_refunds_sale`   (`sale_id`),
  KEY `idx_refunds_user`   (`user_id`),
  KEY `idx_refunds_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. resale_units : units freed for resale, linked to a refund ----------------
CREATE TABLE IF NOT EXISTS `resale_units` (
  `id`                INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `refund_id`         INT UNSIGNED   NULL                      COMMENT 'FK -> refunds.id (the refund that released these units)',
  `sale_id`           VARCHAR(15)    NOT NULL                  COMMENT 'Original sale these units came from',
  `project_id`        INT            NOT NULL,
  `original_owner_id` INT            NOT NULL                  COMMENT 'User who originally owned the units',
  `units`             INT            NOT NULL DEFAULT 0        COMMENT 'Number of units freed for resale',
  `amount_paid`       DECIMAL(12,2)  NOT NULL DEFAULT 0.00     COMMENT 'Amount originally paid for these units',
  `amount_refunded`   DECIMAL(12,2)  NOT NULL DEFAULT 0.00     COMMENT 'Amount refunded to the original owner',
  `user_dues`         DECIMAL(12,2)  NOT NULL DEFAULT 0.00     COMMENT 'Net amount still owed TO the original owner',
  `company_dues`      DECIMAL(12,2)  NOT NULL DEFAULT 0.00     COMMENT 'Net amount still recoverable BY the company',
  `source`            ENUM('refund','cancellation') NOT NULL DEFAULT 'refund',
  `status`            ENUM('available','reserved','resold') NOT NULL DEFAULT 'available'
                                                              COMMENT 'Resale lifecycle of these units',
  `resold_to`         INT            NULL                      COMMENT 'New owner user id once resold',
  `resold_sale_id`    VARCHAR(15)    NULL                      COMMENT 'New sale_id once resold',
  `released_date`     DATETIME       NULL                      COMMENT 'When the units were freed for resale',
  `notes`             TEXT           NULL,
  `created_at`        TIMESTAMP      NULL DEFAULT NULL,
  `updated_at`        TIMESTAMP      NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_resale_refund` (`refund_id`),
  KEY `idx_resale_sale`   (`sale_id`),
  KEY `idx_resale_owner`  (`original_owner_id`),
  KEY `idx_resale_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
