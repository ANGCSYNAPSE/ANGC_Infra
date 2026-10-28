-- ===========================================================================
--  Late-payment penalties — a real charge, not just a notification
-- ===========================================================================
--  Until now "penalty" existed only as words. NotificationController tells a
--  member "a penalty of 1% per day (currently ₹X) is accruing" and "if unpaid
--  by day 15 your account will be deactivated and amounts paid forfeited" —
--  and none of it happened. No penalty column existed anywhere in the schema,
--  nothing accrued, nothing was deactivated. The figure in the message was
--  computed for display and thrown away.
--
--  This makes it real, for every plan, at 1% per day of overdue.
--
--  ── A SEPARATE PAYABLE ────────────────────────────────────────────────────
--  Penalties deliberately do NOT touch payments.balance. Three reasons:
--
--   1. Commission. calculatePassUpBonus() pays the upline a percentage of
--      amount_paid. If penalty money flowed through a payments row, sponsors
--      would earn commission on their downline's late fees. A penalty is a
--      charge for lateness, not sale value, and must never enter that base.
--
--   2. Refunds. RefundService returns what was paid for units. A penalty is
--      not part of the consideration and is not refundable with it.
--
--   3. Reporting. "Total received" means money for property. Mixing a penalty
--      into it overstates sales.
--
--  So a penalty is owed alongside the balance, tracked here, with its own tax
--  treatment (it is a service charge to the company, not part of the sale
--  consideration, so its GST/TDS position differs from the unit price).
--
--  ── THE ACCRUAL BASE EXCLUDES TDS ─────────────────────────────────────────
--  TDS is paid by the member directly to the government, never to the company.
--  Until they pay it the unit cannot be registered through the land-registry
--  process, and withdrawals can be held back to the extent of the TDS — those
--  are the levers. It is NOT a debt to the company and accrues NO penalty.
--
--  This matters immediately: 11 sales in the live data carry a balance exactly
--  equal to their TDS amount (₹18,630 in total) and are all status 'Approved'.
--  Charging them would mean penalising members for money they do not owe the
--  company — on an ₹810 "balance", 1%/day would have exceeded the debt itself
--  within four months. PenaltyService::baseFor() nets those to zero.
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_payment_penalties.sql
-- ===========================================================================

-- ---------------------------------------------------------------------------
--  One row per sale per day of accrual. A ledger, not a running total: the
--  history has to survive a waiver, so the charge and its forgiveness are
--  separate facts rather than one mutable number.
-- ---------------------------------------------------------------------------
SET @c := (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'payment_penalties');
SET @s := IF(@c = 0,
  'CREATE TABLE `payment_penalties` (
     `id`             INT NOT NULL AUTO_INCREMENT,
     `sale_id`        VARCHAR(64)  NOT NULL,
     `id_user`        INT          NOT NULL,
     `project_id`     INT          NULL,
     `plan`           VARCHAR(16)  NULL       COMMENT ''plan at the time of accrual'',
     `accrual_date`   DATE         NOT NULL   COMMENT ''the day this charge is for'',
     `base_amount`    DECIMAL(14,2) NOT NULL  COMMENT ''overdue principal, TDS excluded'',
     `rate_percent`   DECIMAL(5,2) NOT NULL DEFAULT 1.00,
     `penalty_amount` DECIMAL(14,2) NOT NULL  COMMENT ''base * rate for this one day'',
     `days_overdue`   INT          NOT NULL   COMMENT ''days past the plan window on this date'',
     `status`         ENUM(''outstanding'',''waived'',''paid'') NOT NULL DEFAULT ''outstanding'',
     `waived_amount`  DECIMAL(14,2) NOT NULL DEFAULT 0.00,
     `waived_by`      INT          NULL,
     `waived_at`      DATETIME     NULL,
     `waive_reason`   VARCHAR(255) NULL,
     `paid_amount`    DECIMAL(14,2) NOT NULL DEFAULT 0.00,
     `paid_at`        DATETIME     NULL,
     `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
     PRIMARY KEY (`id`),
     UNIQUE KEY `uniq_sale_day` (`sale_id`, `accrual_date`),
     KEY `idx_pen_user`   (`id_user`),
     KEY `idx_pen_status` (`status`),
     KEY `idx_pen_sale`   (`sale_id`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
     COMMENT=''late-payment penalty ledger; one row per sale per overdue day''',
  'SELECT ''payment_penalties already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- UNIQUE(sale_id, accrual_date) is what makes the daily job idempotent: running
-- it twice, or catching up after an outage, can never double-charge a day.

-- ---------------------------------------------------------------------------
--  Settings. Rates are company-wide (a penalty rate is policy, not a project
--  term), and inserted only if absent so re-running never resets a changed rate.
-- ---------------------------------------------------------------------------
INSERT INTO `settings` (`key`, `value`)
SELECT * FROM (
  SELECT 'penalty_enabled'        AS k, '1'    AS v UNION ALL
  SELECT 'penalty_rate_percent',        '1.00' UNION ALL
  SELECT 'penalty_gst_percent',         '18.00' UNION ALL
  SELECT 'penalty_grace_days',          '0'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `settings` s WHERE s.`key` = seed.k);

-- penalty_enabled      master switch; 0 stops accrual without a code change
-- penalty_rate_percent 1.00 = 1% per day, as the existing notifications promise
-- penalty_gst_percent  a penalty is a service charge to the company, taxed
--                      separately from the sale consideration. Set to 0 if the
--                      company's position is that no GST applies.
-- penalty_grace_days   extra days after the plan window before accrual starts.
--                      0 keeps it exactly as the plan states.

-- ---------------------------------------------------------------------------
--  Verify
-- ---------------------------------------------------------------------------
SELECT COUNT(*) AS penalty_table_present
  FROM information_schema.tables
 WHERE table_schema = DATABASE() AND table_name = 'payment_penalties';

SELECT `key`, `value` FROM `settings` WHERE `key` LIKE 'penalty_%' ORDER BY `key`;
