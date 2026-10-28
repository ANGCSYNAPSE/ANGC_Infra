-- Seed: transcribe the fallback plan terms (PlanTermsService) into real payment_plans rows
-- for every project that has none yet. This does NOT change any current price or term --
-- it is a byte-for-byte transcription of the hardcoded fallback, so purchase.php and
-- PaymentController behave identically before and after. It exists so the admin 's
-- existing Settings -> Payment Plans screen has real, editable rows instead of the
-- "no plans yet" empty state -- from there an admin can edit the amount (e.g. the
-- Full Payment plan's minimum first payment / token amount) per project.
-- Idempotent: only inserts a (project_id, code) pair that does not already exist.

INSERT INTO payment_plans (project_id, code, version, label, subtitle, terms, eligibility, display_order, is_active, superseded_by, created_by, created_at, updated_at)
SELECT p.id, 'full', 1, 'Full Payment', NULL, '{\"code\":\"full\",\"label\":\"Full Payment\",\"down_payment\":{\"type\":\"member_choice\",\"min\":91000,\"max\":\"total_payable\"},\"instalments\":{\"type\":\"none\"},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_today\",\"roi_multiplier\":null,\"overdue_window_days\":7}', '{\"min_qty\":1,\"max_qty\":null}', 0, 1, NULL, NULL, NOW(), NOW()
FROM projects p
WHERE NOT EXISTS (SELECT 1 FROM payment_plans pp WHERE pp.project_id = p.id AND pp.code = 'full');

INSERT INTO payment_plans (project_id, code, version, label, subtitle, terms, eligibility, display_order, is_active, superseded_by, created_by, created_at, updated_at)
SELECT p.id, 'part', 1, 'Part Payment', NULL, '{\"code\":\"part\",\"label\":\"Part Payment\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":30,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":30}', '{\"min_qty\":1,\"max_qty\":null}', 1, 1, NULL, NULL, NOW(), NOW()
FROM projects p
WHERE NOT EXISTS (SELECT 1 FROM payment_plans pp WHERE pp.project_id = p.id AND pp.code = 'part');

INSERT INTO payment_plans (project_id, code, version, label, subtitle, terms, eligibility, display_order, is_active, superseded_by, created_by, created_at, updated_at)
SELECT p.id, 'emi', 1, 'Company Instalments', NULL, '{\"code\":\"emi\",\"label\":\"Company Instalments\",\"down_payment\":{\"type\":\"bracket\",\"by\":\"qty\",\"brackets\":[[3,21000],[6,31000],[null,91000]]},\"instalments\":{\"type\":\"series\",\"count\":12,\"every\":\"month\",\"first_offset_days\":30},\"interest\":{\"type\":\"flat_annual\",\"rate\":0.12},\"admin_fee\":{\"type\":\"bracket_or_percent\",\"per_unit_upto\":{\"qty\":3,\"amount\":3000},\"percent_above\":0.02},\"discount_rule\":\"on_balance\",\"roi_multiplier\":0.6667,\"overdue_window_days\":365}', '{\"min_qty\":1,\"max_qty\":null}', 2, 1, NULL, NULL, NOW(), NOW()
FROM projects p
WHERE NOT EXISTS (SELECT 1 FROM payment_plans pp WHERE pp.project_id = p.id AND pp.code = 'emi');

INSERT INTO payment_plans (project_id, code, version, label, subtitle, terms, eligibility, display_order, is_active, superseded_by, created_by, created_at, updated_at)
SELECT p.id, '90day', 1, '90 Days Plan', NULL, '{\"code\":\"90day\",\"label\":\"90 Days Plan\",\"down_payment\":{\"type\":\"fixed\",\"amount\":91000},\"instalments\":{\"type\":\"explicit\",\"items\":[{\"offset_days\":45,\"share\":0.5},{\"offset_days\":90,\"share\":1}]},\"interest\":{\"type\":\"none\"},\"admin_fee\":{\"type\":\"none\"},\"discount_rule\":\"on_balance\",\"roi_multiplier\":1,\"overdue_window_days\":90}', '{\"min_qty\":10,\"max_qty\":null}', 3, 1, NULL, NULL, NOW(), NOW()
FROM projects p
WHERE NOT EXISTS (SELECT 1 FROM payment_plans pp WHERE pp.project_id = p.id AND pp.code = '90day');

