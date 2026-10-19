-- Two-stage payment verification (maker-checker / dual control).
--
-- Splits the single "verify payment" step into two independent sign-offs:
--   Stage A (AccountsA, role_id 5) — verifies the payment DETAILS supplied by
--            the user / payment gateway (receipt, transaction id, amount).
--            Moves the row from 'New' -> 'AVerified'. No money/units move yet.
--   Stage B (AccountsB, role_id 6) — confirms the money actually landed in the
--            company bank account, then gives FINAL approval. Moves the row from
--            'AVerified' -> 'Approved'/'Part' and triggers units/income.
--
-- 'AVerified' is deliberately NOT part of PaymentModel::VERIFIED_STATUSES, so no
-- dashboard tally counts an A-verified-but-not-bank-confirmed row as money-in.

-- 1) New intermediate status. Preserve every existing enum value (incl.
--    'Reversed' added by add_reversed_to_payments_status.sql) and add 'AVerified'.
ALTER TABLE `payments`
    MODIFY COLUMN `status`
    ENUM('New','AVerified','Approved','Part','Rejected','Pending','Abandoned','Reversed') NOT NULL;

-- 2) Per-stage audit trail + the bank account the money was reconciled against.
ALTER TABLE `payments`
    ADD COLUMN `verified_a_by`  INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id of the AccountsA staff who verified payment details (Stage A)' AFTER `rejection_reason`,
    ADD COLUMN `verified_a_at`  DATETIME     NULL DEFAULT NULL COMMENT 'When Stage A (details) verification happened' AFTER `verified_a_by`,
    ADD COLUMN `verified_b_by`  INT UNSIGNED NULL DEFAULT NULL COMMENT 'users.id of the AccountsB staff who confirmed bank receipt (Stage B)' AFTER `verified_a_at`,
    ADD COLUMN `verified_b_at`  DATETIME     NULL DEFAULT NULL COMMENT 'When Stage B (bank receipt) final approval happened' AFTER `verified_b_by`,
    ADD COLUMN `bank_account_id` INT UNSIGNED NULL DEFAULT NULL COMMENT 'company_bank_accounts.id the payment was reconciled against at Stage B' AFTER `verified_b_at`;
