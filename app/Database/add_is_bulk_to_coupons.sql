-- =====================================================================
-- Bulk Broker Coupons : schema change
-- ---------------------------------------------------------------------
-- Adds a single, additive flag to the `coupons` table so that
-- pre-generated broker-pool coupons can be told apart from the regular
-- per-user credit notes WITHOUT changing how any existing row behaves.
--
--   is_bulk = 0  -> normal per-user credit note (the existing flow)
--   is_bulk = 1  -> pre-generated broker pool coupon, unassigned until
--                   a broker redeems it on a payment.
--
-- DEFAULT 0 means every existing row and every coupon created by the
-- current single-coupon flow stays exactly as it is. Safe to run once.
-- =====================================================================

ALTER TABLE `coupons`
  ADD COLUMN `is_bulk` TINYINT(1) NOT NULL DEFAULT 0
  COMMENT '1 = pre-generated broker pool coupon, unassigned until redeemed'
  AFTER `is_active`;

-- Helps the (rare) lookups that filter the broker pool.
ALTER TABLE `coupons`
  ADD INDEX `idx_is_bulk` (`is_bulk`);
