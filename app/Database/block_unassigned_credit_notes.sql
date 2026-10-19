-- ===========================================================================
--  Block legacy credit notes that were never assigned to a member
-- ===========================================================================
--  A single (non-bulk) credit note is issued TO a specific member: a user is
--  selected at creation and the note is theirs alone. That rule is enforced at
--  redemption in PaymentController::_validateCoupon().
--
--  Notes that predate the rule carry user_id = 0 with an empty ref_code. They
--  are NOT bearer notes — nobody is entitled to them — so they are deactivated
--  rather than left redeemable by whoever happens to hold the code.
--
--  Bulk notes are UNTOUCHED: those legitimately carry user_id = 0 until first
--  redemption, and are gated on the owner broker's team instead.
--
--  The intended recipient is usually recorded in `description`. Anything
--  genuinely owed should be REISSUED against a real user_id, not reactivated —
--  reactivating leaves a note with nobody to check the redeemer against.
--
--  Targets by RULE, not by id: the affected rows differ per environment.
--  SAFE TO RE-RUN — the second run matches nothing, because the rows it would
--  match are no longer active.
--
--  Run this AFTER add_project_id_to_roi_coupons_registry.sql.
--  Run: mysql -u USER -p DBNAME < block_unassigned_credit_notes.sql
-- ===========================================================================

-- ── Preview: exactly what will be blocked ─────────────────────────────────
SELECT `id`, `code`, `user_id`, `ref_code`, `description`, `usage_limit`, `times_used`
  FROM `coupons`
 WHERE `is_bulk` = 0
   AND (`user_id` IS NULL OR `user_id` = 0)
   AND `is_active` = 1
 ORDER BY `id`;

-- ── Block them ────────────────────────────────────────────────────────────
--  The description marker makes the change auditable and precisely reversible.
UPDATE `coupons`
   SET `is_active`   = 0,
       `description` = CONCAT(COALESCE(NULLIF(`description`, ''), 'Credit note'),
                              ' [blocked: no assigned member]'),
       `updated_at`  = NOW()
 WHERE `is_bulk` = 0
   AND (`user_id` IS NULL OR `user_id` = 0)
   AND `is_active` = 1;

SELECT ROW_COUNT() AS notes_blocked;

-- ── Verify: expect 0 ──────────────────────────────────────────────────────
SELECT COUNT(*) AS still_open_unassigned
  FROM `coupons`
 WHERE `is_bulk` = 0
   AND (`user_id` IS NULL OR `user_id` = 0)
   AND `is_active` = 1;

-- ===========================================================================
--  ROLLBACK (uncomment to reverse)
-- ===========================================================================
--  Reactivates ONLY the notes this script blocked, identified by the marker,
--  so notes deactivated for any other reason stay deactivated.
--
-- UPDATE `coupons`
--    SET `is_active`   = 1,
--        `description` = TRIM(REPLACE(`description`, ' [blocked: no assigned member]', '')),
--        `updated_at`  = NOW()
--  WHERE `description` LIKE '%[blocked: no assigned member]%';
