-- =====================================================================
--  Add 'company' to incomes.income_type
-- ---------------------------------------------------------------------
--  The income-ledger rebuild (Settings → Recalculate Commissions) makes
--  every payment total exactly the top rank % (18%). When a payment's
--  sponsor chain tops out below 18% — or the sponsor cannot be resolved —
--  the shortfall is recorded as COMPANY income (id_user = 0), shown as
--  "available income for distribution" and disbursed later. It is NOT any
--  member's (or the admin's) earning.
--
--  Additive/idempotent: re-asserting the same ENUM is a no-op. Existing
--  direct/passup/lifetime/reward rows are unaffected.
--
--  Apply on production:  mysql -u <user> -p <db> < add_company_income_type.sql
-- =====================================================================

ALTER TABLE `incomes`
  MODIFY COLUMN `income_type`
  ENUM('direct','passup','lifetime','reward','company') NOT NULL;
