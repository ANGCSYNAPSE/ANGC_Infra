-- =====================================================================
-- User-issued Credit Notes : schema change
-- ---------------------------------------------------------------------
-- Two additive columns that let a VERIFIED user issue a single credit
-- note (coupon) to one of their own team members, capped at their pure
-- withdrawal balance. Nothing here changes how any existing row behaves.
--
-- 1) users.can_create_creditnote
--    Admin-granted permission flag (toggled from the Admin Actions tab on
--    profile/viewuser). 0 = cannot issue (default); 1 = may issue.
--
-- 2) coupons.created_by_user_id
--    Audit trail of WHO created the credit note.
--      0  -> created by an admin (the existing single/bulk flows)
--      >0 -> created by that user (the new user-issued flow)
--    Lets the admin list & verify user-created notes later.
--
-- Both DEFAULT to a value that preserves current behaviour, so this is
-- safe to run once on an existing database.
-- =====================================================================

ALTER TABLE `users`
  ADD COLUMN `can_create_creditnote` TINYINT(1) NOT NULL DEFAULT 0
  COMMENT '1 = admin allowed this verified user to issue credit notes to team members; 0 = not allowed (default)'
  AFTER `broker_url_enabled`;

ALTER TABLE `coupons`
  ADD COLUMN `created_by_user_id` INT NOT NULL DEFAULT 0
  COMMENT 'User id who issued this credit note; 0 = admin-created, >0 = user-created'
  AFTER `is_bulk`;

-- Helps the admin tracking list that filters user-created notes.
ALTER TABLE `coupons`
  ADD INDEX `idx_created_by_user_id` (`created_by_user_id`);
