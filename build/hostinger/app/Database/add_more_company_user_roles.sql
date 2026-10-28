-- More company/staff roles for the Create Company User feature.
--   8  WithdrawalA — Withdrawal Verification (1st level)
--   9  WithdrawalB — Withdrawal 2nd Verification (final)
--   10 Registry    — Registry Management (slot bookings + registry documents)
--
-- These are operational staff roles (user_kind='staff'): no referral code, no
-- sponsor, no downline, never earn income. Their menus are gated by role_id.
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
('8',  'WithdrawalA', 'Company User with Withdrawal Access. First-level verification of member withdrawal requests.',        '2026-07-02 00:00:00', '2026-07-02 00:00:00'),
('9',  'WithdrawalB', 'Company User with Withdrawal Access. Second-level (final) verification of member withdrawal requests.', '2026-07-02 00:00:00', '2026-07-02 00:00:00'),
('10', 'Registry',    'Company User with Registry Management access. Manage registry slot bookings and registry documents.',     '2026-07-02 00:00:00', '2026-07-02 00:00:00');
