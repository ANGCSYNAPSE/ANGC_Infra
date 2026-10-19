-- RBAC reactivation — Phase 1 & 2: reconcile module names.
-- Goal: every `permission:<module>:<action>` referenced in Routes.php must
-- resolve to a real row in `modules`, so RolePermissionModel::hasPermission()
-- can find it. This changes NO access behaviour on its own (the filter is in
-- audit mode) — it only fixes the data the filter reads.
--
-- Idempotent: safe to run more than once.

-- 1) Rename existing modules to match the names the routes actually use.
--    Renaming (not re-inserting) preserves the module_id, so every existing
--    role_permissions grant stays correctly linked.
UPDATE modules SET name = 'payment-manage' WHERE name = 'payments';
UPDATE modules SET name = 'user_ranks'     WHERE name = 'userrank';

-- 2) Add every module the routes reference that doesn't exist yet.
--    (coupon / coupons / coupon-manage are consolidated to `coupon-manage`;
--    the route strings are normalised to match in Routes.php.)
INSERT IGNORE INTO modules (name, display_name) VALUES
 ('admin',         'Admin Tools'),
 ('banner-manage', 'Banner Management'),
 ('coupon-manage', 'Coupons & Credit Notes'),
 ('credit_note',   'Credit Notes'),
 ('income-manage', 'Income Management'),
 ('project-manage','Project Management'),
 ('project_ranks', 'Project Ranks'),
 ('ranks',         'Ranks & Rewards'),
 ('registry',      'Registry Management'),
 ('roi-manage',    'RoI Codes'),
 ('sale-manage',   'Sales Management'),
 ('team-manage',   'Team Management');
