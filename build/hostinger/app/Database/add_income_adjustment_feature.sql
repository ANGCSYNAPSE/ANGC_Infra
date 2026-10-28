-- =====================================================================
--  INCOME ADJUSTMENT AGAINST PENDING UNIT PAYMENT
-- ---------------------------------------------------------------------
--  Lets a buyer apply their available (withdrawable) commission income to
--  settle a PENDING unit payment instead of withdrawing cash. Flow:
--
--    User requests (from their withdrawal panel) -> income is reserved
--    ('onhold') -> Admin approves -> the reserved income is consumed
--    ('withdrawn'), a financed top-up `payments` row is created for the
--    sale, and the normal commission downstream (direct + pass-up + team
--    total + lien recovery) fires exactly like a bank top-up. Admin can
--    also create+approve in one step on behalf of the user.
--
--  Consent = the user initiating the request from their own panel (admin
--  may also act with authority). No standing users flag is required.
--
--  This table is the request/approval ledger + the audit trail linking the
--  consumed income rows to the payment they financed.
--
--  SAFE TO RUN / RE-RUN: CREATE TABLE IF NOT EXISTS.
--
--  Apply on production:  mysql -u <user> -p <db> < add_income_adjustment_feature.sql
-- =====================================================================

CREATE TABLE IF NOT EXISTS `income_adjustments` (
  `id`            INT UNSIGNED   NOT NULL AUTO_INCREMENT,
  `user_id`       INT            NOT NULL                COMMENT 'Buyer whose income settles the payment',
  `sale_id`       VARCHAR(15)    NOT NULL                COMMENT 'Pending sale being settled',
  `project_id`    INT            NOT NULL DEFAULT 0,
  `payment_id`    INT            NULL     DEFAULT NULL   COMMENT 'The financed top-up payments.id created on approval',
  `amount`        DECIMAL(12,2)  NOT NULL DEFAULT 0.00   COMMENT 'Income amount applied to the payment',
  `income_ids`    TEXT           NULL                    COMMENT 'JSON: [{id, amount}] of the income rows consumed',
  `status`        ENUM('pending','approved','rejected','cancelled') NOT NULL DEFAULT 'pending',
  `source`        ENUM('user','admin') NOT NULL DEFAULT 'user'
                                                         COMMENT 'user = self-requested; admin = admin-initiated',
  `requested_by`  INT            NULL                    COMMENT 'users.id who created the request',
  `approved_by`   INT            NULL                    COMMENT 'admin users.id who approved/rejected',
  `notes`         TEXT           NULL,
  `requested_at`  DATETIME       NULL,
  `processed_at`  DATETIME       NULL,
  `created_at`    TIMESTAMP      NULL DEFAULT NULL,
  `updated_at`    TIMESTAMP      NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ia_user`   (`user_id`),
  KEY `idx_ia_sale`   (`sale_id`),
  KEY `idx_ia_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
