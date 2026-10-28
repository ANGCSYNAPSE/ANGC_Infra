-- Company / staff users live in the SAME `users` table for now (a dedicated
-- company_users table may come later once the model settles). This discriminator
-- cleanly separates operational staff from earning members WITHOUT relying on the
-- overloaded `verified` / `role_id` codes:
--   'member' — normal earning member (referral code, sponsor, downline, income)
--   'staff'  — company user (Accounts A/B, User Verifier, Company). No ref_code,
--              no sponsor, no rank, never earns income; behaves like admin.
--
-- Future migration to a separate table becomes a simple `WHERE user_kind='staff'`.
ALTER TABLE `users`
    ADD COLUMN `user_kind` ENUM('member','staff') NOT NULL DEFAULT 'member'
    COMMENT 'member = earning member; staff = company/operational user (no referral/income)'
    AFTER `verified`;

-- Backfill: tag the users the app UNAMBIGUOUSLY treats as back-office staff —
-- the ones already forced onto the admin login (verified 4/8/9/10).
--   verified 4 = Admin, 8 = Accounts, 9 = Verifier, 10 = reserved.
-- NOTE: verified 7 ('Company') is intentionally EXCLUDED. Historically that code
-- was a member-like company user who could still purchase; auto-tagging them
-- 'staff' would reroute them to the admin login. New Company Account staff created
-- via Settings → Create Company User are tagged 'staff' explicitly at creation.
UPDATE `users` SET `user_kind` = 'staff' WHERE `verified` IN (4, 8, 9, 10);
