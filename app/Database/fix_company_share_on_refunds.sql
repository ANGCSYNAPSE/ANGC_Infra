-- ─────────────────────────────────────────────────────────────────────────────
-- Company share (incomes.income_type = 'company') on refunded sales
-- ─────────────────────────────────────────────────────────────────────────────
-- Until RefundService::executeRefund() was fixed, a refund reversed member
-- commission (direct / pass-up) but never the company's own share, so the
-- company income figure kept counting money that was refunded.
--
-- A company row is always  payment.amount_paid × incomes.commission_percent / 100
-- (verified against every un-refunded sale), and a refund shrinks amount_paid
-- in place. So the correct value can be recomputed from the row itself.
--
-- Idempotent: rows already correct are untouched; running twice changes nothing.

-- 1. Sale fully refunded (payment Reversed, nothing left): the share is returned.
UPDATE incomes i
JOIN payments p ON p.id = i.payment_id
SET i.status = 'returned', i.updated_at = NOW()
WHERE i.income_type = 'company'
  AND i.status = 'available'
  AND p.status = 'Reversed'
  AND p.amount_paid <= 0;

-- 2. Sale partly refunded (still Approved/Part): share = what is left × rate.
UPDATE incomes i
JOIN payments p ON p.id = i.payment_id
SET i.income_amount = ROUND(p.amount_paid * i.commission_percent / 100, 2),
    i.updated_at = NOW()
WHERE i.income_type = 'company'
  AND i.status = 'available'
  AND p.status IN ('Approved', 'Part')
  AND i.commission_percent > 0
  AND p.sale_id IN (SELECT sale_id FROM refunds WHERE status IN ('processing', 'completed'))
  AND ABS(i.income_amount - ROUND(p.amount_paid * i.commission_percent / 100, 2)) > 0.01;
