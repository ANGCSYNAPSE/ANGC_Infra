-- ─────────────────────────────────────────────────────────────────────────────
-- payments: restore the full status / payment_method value lists
-- ─────────────────────────────────────────────────────────────────────────────
-- 1. status: add_reversed_to_payments_status.sql rewrites the ENUM WITHOUT
--    'AVerified'. Run after add_two_stage_payment_verification.sql (both are
--    dated the same day) it silently drops the Stage-A status the two-stage
--    approval depends on. This puts the complete list back.
-- 2. payment_method: 'Income Adjustment' (written by Pay-with-Income approval,
--    PaymentController::iaApprove) was never added. On a non-strict server the
--    insert stored '' instead, so those payments show "Not recorded".
--
-- Idempotent: MODIFY to the same full list is a no-op the second time.

ALTER TABLE `payments`
    MODIFY `status`
    ENUM('New','AVerified','Approved','Part','Rejected','Pending','Abandoned','Reversed') NOT NULL;

ALTER TABLE `payments`
    MODIFY `payment_method`
    VARCHAR(50) NOT NULL;

-- Backfill: payments created by an approved income adjustment that lost their
-- method to the missing enum value.
UPDATE `payments` p
JOIN `income_adjustments` ia ON ia.payment_id = p.id AND ia.status = 'approved'
SET p.payment_method = 'Income Adjustment'
WHERE p.payment_method = '' OR p.payment_method IS NULL;
