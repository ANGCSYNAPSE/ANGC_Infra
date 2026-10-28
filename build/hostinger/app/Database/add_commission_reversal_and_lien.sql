-- =============================================================================
--  Commission reversal (clawback) + lien schema
-- =============================================================================
--  When a sale is refunded / cancelled, the Direct, Pass-up and Lifetime income
--  it generated must be clawed back from the upline members.
--
--    • commission_reversals — one row per reversed commission income, recording
--      how much was recovered from the member's available balance and how much
--      had to be placed under lien (because it was already withdrawn).
--    • commission_liens     — per-member open liens for already-withdrawn
--      commission that must be recovered from their FUTURE earnings before any
--      further payout. A lien stays open until fully recovered.
--    • users.commission_lien_balance — running sum of a member's open liens,
--      for quick gating of withdrawals and recovery against future commission.
--
--  Charset/collation = utf8mb4_general_ci to match `payments`/`refunds`.
--  Apply on production:  source add_commission_reversal_and_lien.sql
-- =============================================================================

-- 1. users.commission_lien_balance -------------------------------------------
ALTER TABLE `users`
  ADD COLUMN `commission_lien_balance` DECIMAL(15,2) NOT NULL DEFAULT 0.00
  COMMENT 'Sum of open commission liens; cleared by future commission before payout'
  AFTER `can_create_creditnote`;

-- 2. commission_reversals -----------------------------------------------------
CREATE TABLE IF NOT EXISTS `commission_reversals` (
  `id`               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `refund_id`        INT UNSIGNED  NULL                    COMMENT 'FK -> refunds.id',
  `sale_id`          VARCHAR(15)   NOT NULL                COMMENT 'Sale whose commission is being reversed',
  `income_id`        INT UNSIGNED  NULL                    COMMENT 'Original incomes.id that was reversed',
  `payment_id`       INT           NULL                    COMMENT 'Source payment (0/NULL for lifetime)',
  `upline_user_id`   INT           NOT NULL                COMMENT 'Member who had received the commission',
  `source_user_id`   INT           NULL                    COMMENT 'Buyer whose sale generated the commission',
  `income_type`      ENUM('direct','passup','lifetime','reward') NOT NULL,
  `original_amount`  DECIMAL(12,2) NOT NULL DEFAULT 0.00   COMMENT 'Original commission amount',
  `recovered_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00   COMMENT 'Clawed back from available (un-withdrawn) balance',
  `lien_amount`      DECIMAL(12,2) NOT NULL DEFAULT 0.00   COMMENT 'Already-withdrawn portion placed under lien',
  `status`           ENUM('reversed','partial','lien') NOT NULL DEFAULT 'reversed'
                                                           COMMENT 'reversed = fully recovered; partial = some lien; lien = fully under lien',
  `notes`            TEXT          NULL,
  `created_at`       TIMESTAMP     NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP     NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cr_refund` (`refund_id`),
  KEY `idx_cr_sale`   (`sale_id`),
  KEY `idx_cr_user`   (`upline_user_id`),
  KEY `idx_cr_income` (`income_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 3. commission_liens ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS `commission_liens` (
  `id`               INT UNSIGNED  NOT NULL AUTO_INCREMENT,
  `user_id`          INT           NOT NULL                COMMENT 'Upline member under lien',
  `refund_id`        INT UNSIGNED  NULL                    COMMENT 'FK -> refunds.id',
  `reversal_id`      INT UNSIGNED  NULL                    COMMENT 'FK -> commission_reversals.id',
  `sale_id`          VARCHAR(15)   NULL,
  `income_type`      ENUM('direct','passup','lifetime','reward') NULL,
  `lien_amount`      DECIMAL(12,2) NOT NULL DEFAULT 0.00   COMMENT 'Amount the member owes back',
  `recovered_amount` DECIMAL(12,2) NOT NULL DEFAULT 0.00   COMMENT 'Recovered so far from future commission',
  `status`           ENUM('open','cleared','cancelled') NOT NULL DEFAULT 'open',
  `placed_date`      DATETIME      NULL,
  `cleared_date`     DATETIME      NULL,
  `notes`            TEXT          NULL,
  `created_at`       TIMESTAMP     NULL DEFAULT NULL,
  `updated_at`       TIMESTAMP     NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cl_user`   (`user_id`),
  KEY `idx_cl_status` (`status`),
  KEY `idx_cl_refund` (`refund_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
