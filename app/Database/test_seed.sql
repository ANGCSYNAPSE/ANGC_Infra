-- =====================================================================
--  TEST / STAGING SEED  —  minimum data to run the app on a test box
-- ---------------------------------------------------------------------
--  Provides: roles, RBAC modules + permission grants, the rank ladder,
--  app settings (feature flags), company identity + a PLACEHOLDER company
--  bank account, and ONE admin login. Contains NO production customer PII.
--
--  RUN ORDER (see PRODUCTION_DEPLOYMENT.md §4a / §10):
--    1) app/db.sql                      (schema + base)
--    2) all app/Database/migration_production_*.sql, in date order
--    3) THIS FILE                       (resets reference data + admin)
--
--  ⚠️  DESTRUCTIVE: it DELETEs the tables below first. Use ONLY on a fresh
--      test/staging database — never on one with data you want to keep.
--
--  ADMIN LOGIN (change the password after first login):
--      email:    admin@grandsapphiregroup.com
--      password: GsiplTest@2026
--
--  DEMO SPONSOR (so you can register users — admin has no referral link):
--      email:    sponsor@grandsapphiregroup.com   password: GsiplTest@2026
--      referral link (short code + type suffix br=Broker / in=Investor):
--          Broker:   https://<your-staging-domain>/XnCQiLbr
--          Investor: https://<your-staging-domain>/XnCQiLin
--      (both redirect to register?ref=9999999999999999)
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- clean slate for the seeded + demo tables
DELETE FROM `role_permissions`;
DELETE FROM `modules`;
DELETE FROM `roles`;
DELETE FROM `ranks`;
DELETE FROM `settings`;
DELETE FROM `company_settings`;
DELETE FROM `company_bank_accounts`;
DELETE FROM `users`;
DELETE FROM `short_urls`;
DELETE FROM `payments`;
DELETE FROM `incomes`;
DELETE FROM `registry_bookings`;
DELETE FROM `project_khasra_details`;
DELETE FROM `projects`;

-- ── Reference data (roles, modules, RBAC grants, ranks, settings, company) ──

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (1,'Admin','Full administrative access to the system.','2025-07-27 16:07:33','2025-07-27 16:07:33');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (2,'Editor','Can manage content and some user data.','2025-07-27 16:07:33','2025-07-27 16:07:33');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (3,'User','Standard user with basic access.','2025-07-27 16:07:33','2025-07-27 16:07:33');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (4,'Company','Company User with User Access with Purchase of Property or Broker','2025-07-27 16:07:33','2025-07-27 16:07:33');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (5,'AccountsA','Company User with Accounts Access. Verify Payment / Mark Payment as Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (6,'AccountsB','Company User with Accounts Access. Verify Payment / Mark Payment as Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (7,'Verification','Company User to Verify Registered Users (Other than comapny Users). Verify User / Mark Useras Verified or Rejected / Check User Details Only','2025-07-27 16:07:33','2025-08-08 00:07:07');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (8,'WithdrawalA','Company User with Withdrawal Access. First-level verification of member withdrawal requests.','2026-07-02 00:00:00','2026-07-02 00:00:00');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (9,'WithdrawalB','Company User with Withdrawal Access. Second-level (final) verification of member withdrawal requests.','2026-07-02 00:00:00','2026-07-02 00:00:00');
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES (10,'Registry','Company User with Registry Management access. Manage registry slot bookings and registry documents.','2026-07-02 00:00:00','2026-07-02 00:00:00');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `modules` WRITE;
/*!40000 ALTER TABLE `modules` DISABLE KEYS */;
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (1,'dashboard','Dashboard','Access to the main dashboard.','2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (2,'users','User Management','Manage user accounts and details.','2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (3,'roles','Role Management','Manage system roles.','2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (4,'permissions','Permissions Management','Manage role-based module permissions.','2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (5,'activity_logs','Activity Logs','View system activity logs.','2025-07-27 17:12:05','2025-07-27 17:12:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (6,'profile','My Profile','Manage personal user profile.','2025-07-27 17:12:05','2025-07-27 17:12:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (7,'userbank','My Bank Accounts','Manage user bank account details.','2025-07-28 10:21:04','2025-07-28 10:21:04');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (8,'property-manage','Manage Property','Manage Property details.','2025-07-28 10:21:04','2025-07-28 10:21:04');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (9,'settings','Set System Settings','Set System Settings like Maintenance Mode, Email Server, SMS settings etc.','2025-07-28 10:21:04','2025-07-28 10:21:04');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (10,'payment-manage','Manage Payments','Manage Payments - Verify User purchse payemts, verify and release user bonus','2025-07-28 10:21:04','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (11,'user_ranks','User Rank Management','Manage User Rank - Create / Upgrade user Rank','2025-07-28 10:21:04','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (12,'withdrawal','Withdrawal Management','Manage User Withdrawals','2025-07-28 10:21:04','2025-07-28 10:21:04');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (13,'admin','Admin Tools',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (14,'banner-manage','Banner Management',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (15,'coupon-manage','Coupons & Credit Notes',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (16,'credit_note','Credit Notes',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (17,'income-manage','Income Management',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (18,'project-manage','Project Management',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (19,'project_ranks','Project Ranks',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (20,'ranks','Ranks & Rewards',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (21,'registry','Registry Management',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (22,'roi-manage','RoI Codes',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (23,'sale-manage','Sales Management',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (24,'team-manage','Team Management',NULL,'2026-07-07 16:01:12','2026-07-07 16:01:12');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (25,'network','Network Tree',NULL,'2026-07-07 16:02:23','2026-07-07 16:02:23');
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `role_permissions` WRITE;
/*!40000 ALTER TABLE `role_permissions` DISABLE KEYS */;
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,1,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,2,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,3,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,4,1,1,1,1,'2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,5,1,0,0,0,'2025-07-27 17:12:05','2025-07-27 17:12:05');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,6,1,0,1,0,'2025-07-27 17:12:05','2025-07-28 11:17:25');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,7,1,1,1,1,'2025-07-28 10:21:04','2025-07-28 11:17:28');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,8,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,9,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,10,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,11,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,12,1,1,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:28');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,1,1,0,0,0,'2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,2,1,0,1,0,'2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,3,1,0,0,0,'2025-07-27 16:07:34','2025-07-27 16:07:34');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,6,1,0,1,0,'2025-07-27 17:12:05','2025-07-28 11:17:32');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,7,1,0,1,0,'2025-07-28 10:21:04','2025-07-28 11:17:37');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,8,1,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,9,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,10,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,11,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (2,12,0,0,0,0,'2025-07-28 10:21:04','2025-07-28 11:17:37');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,1,1,0,0,0,'2025-07-27 16:07:35','2025-07-27 16:07:35');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,6,1,1,0,0,'2025-07-27 17:12:05','2025-07-28 11:18:13');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,7,1,1,1,0,'2025-07-28 10:21:04','2025-07-29 16:03:14');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,8,1,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,9,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,10,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,11,0,0,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (3,12,1,1,0,0,'2025-07-28 10:21:04','2025-07-29 16:03:14');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,1,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,6,1,1,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,7,1,1,1,0,'2025-07-27 16:07:35','2025-08-08 00:12:29');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,8,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,9,0,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:12:29');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,10,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (5,8,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (5,10,1,1,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (6,2,1,0,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `ranks` WRITE;
/*!40000 ALTER TABLE `ranks` DISABLE KEYS */;
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (1,1,'User',5.00,'0',0,0,'---','public/public/uploads/1776507265_b96cef9f4d1579fe1de7.png');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (2,1,'Consultant',6.00,'1100000',0,330000,'NA','public/public/uploads/1757156532_9880ba71f469ff8c27a0.png');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (3,1,'Leader',7.00,'5500000',0,1650000,'NA','public/public/uploads/1757926759_3dbcead9c2e30e9f3766.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (4,1,'Team Leader',8.00,'11000000',0,3300000,'NA','public/public/uploads/1757926299_68585c449eaa08a1e0fd.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (5,1,'Asst. Manager',9.00,'110000000',0,33000000,'NA','public/public/uploads/1757156505_c9930b23a77b46110cd0.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (6,1,'Manager',10.00,'275000000',0,82500000,'NA','public/public/uploads/1757926837_efdd08ec85575c1049d9.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (7,1,'General Manager',11.00,'550000000',0,165000000,'NA','public/public/uploads/1757156753_1aa7c63e2c403654c8c3.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (8,1,'Sr. General Manager',11.50,'1000000000',0,300000000,'NA','public/public/uploads/1757156213_51d836d221e8a10bbec2.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (9,1,'Vice President',12.00,'2500000000',0,750000000,'NA','public/public/uploads/1757926903_9118c967458cde48b7e2.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (10,1,'Sr. Vice President',12.50,'5000000000',0,1500000000,'NA','public/public/uploads/1757156181_4df7a159899a012e0645.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (11,1,'Ass. Executive Director Sales',13.00,'7500000000',0,2250000000,'NA','public/public/uploads/1757156168_7ce0a74a27db59a8b718.jpg');
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (12,1,'Excutive Director Sales',14.00,'10000000000',0,3000000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (13,1,'Sr. Excutive Director Sales',14.50,'15000000000',0,4500000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (14,1,'Chief Executive Director Sales',15.00,'20000000000',0,6000000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (15,1,'The Brokrs | Gold',15.50,'30000000000',0,9000000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (16,1,'The Brokrs | Platinum',16.00,'40000000000',0,12000000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (17,1,'The Brokrs | Diamond',16.50,'50000000000',0,15000000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (18,1,'The Brokrs | Sapphire',17.00,'60000000000',0,18000000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (19,1,'The Brokrs | Emerald',17.50,'75000000000',0,22500000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (20,1,'The Brokrs | Crown',18.00,'100000000000',0,30000000000,'NA',NULL);
INSERT INTO `ranks` (`rank_id`, `project_id`, `rank_name`, `rank_value`, `rank_inr_value`, `award_in_inr`, `weekleg_min_value`, `rewards`, `reward_pic`) VALUES (21,1,'starter',3.00,'0',0,0,'NA',NULL);
/*!40000 ALTER TABLE `ranks` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (1,'maintenance_mode','false','2025-11-18 22:55:13','2026-01-15 16:14:48');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (2,'app_status','false','2025-11-18 22:55:13','2025-11-18 23:30:51');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (3,'tds_receivable','0.00','2026-03-17 10:27:49','2026-03-17 10:27:49');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (4,'tds_payable','0.00','2026-03-17 10:27:49','2026-03-17 10:27:49');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (5,'gst_deductable','0.00','2026-03-17 10:27:49','2026-03-17 10:27:49');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (6,'purchase_with_pending_payment','0','2026-05-16 15:56:59','2026-05-16 15:56:59');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (7,'broker_registration_fee','5100','2026-05-28 14:58:28','2026-05-28 14:58:28');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (10,'registry_chart_enabled','true','2026-07-04 13:31:32','2026-07-04 13:31:32');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (15,'company_broker_enabled','false','2026-07-04 22:54:27','2026-07-04 22:54:27');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (16,'commission_gst_mode','inclusive','2026-07-04 22:54:27','2026-07-04 22:54:27');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (18,'tds_commission_section','194H','2026-07-04 22:54:27','2026-07-04 22:54:27');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (20,'tds_no_pan_rate','20','2026-07-04 22:54:27','2026-07-04 22:54:27');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (22,'refund_admin_cost_per_unit','10000','2026-07-10 11:17:03','2026-07-10 11:17:03');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (23,'referral_share_enabled','true','2026-07-10 13:59:34','2026-07-10 13:59:34');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (24,'refund_document_upload_days','30','2026-07-10 16:29:55','2026-07-10 16:29:55');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

LOCK TABLES `company_settings` WRITE;
/*!40000 ALTER TABLE `company_settings` DISABLE KEYS */;
INSERT INTO `company_settings` (`id`, `company_name`, `cin_no`, `gst_no`, `updated_at`, `state_code`) VALUES (1,'GRAND SAPPHIRE INFRATECH PVT LTD','U70200DL2009PTC192882','06AADCG5133A1Z9','2026-07-05 20:58:48','06');
/*!40000 ALTER TABLE `company_settings` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


-- ── Placeholder company receiving bank (edit in Admin -> Company Settings) ──
INSERT INTO `company_bank_accounts` (`bank_name`,`branch_address`,`account_no`,`ifsc_code`,`is_active`,`created_at`)
VALUES ('Test Bank — REPLACE in Company Settings','Test Branch','000000000000','TEST0000000',1,NOW());

-- ── Admin login (role_id 1 = Admin, verified 4, staff) ──
INSERT INTO `users`
  (`first_name`,`last_name`,`email`,`mobile`,`password`,`role_id`,`verified`,`user_kind`,`entity_type`,`status`,`ref_code`,`rank_id`,`last_ip`,`created_at`)
VALUES
  ('Admin','User','admin@grandsapphiregroup.com','9999999999','$2y$12$8S6pwTMKjWaHFwePnhp8Iu1q4gD.0iEQZK38r0AJuemrHijIuTsly',1,4,'staff','Individual','active','1000000000000001',NULL,'127.0.0.1',NOW());

-- ── Demo SPONSOR (referral source) — ref_code 9999999999999999, starter (3%) ──
-- Lets you register new users via its referral link (admin has no referral URL).
-- Login: sponsor@grandsapphiregroup.com / GsiplTest@2026
-- NOTE: sponsor_id must be non-empty or the login guard (ERROR A01) bounces
-- this verified (3) member back to /login. Point it at the admin's ref_code
-- so the demo sponsor sits directly under the admin account.
INSERT INTO `users`
  (`first_name`,`last_name`,`email`,`mobile`,`password`,`role_id`,`verified`,`broker_investor`,`user_kind`,`entity_type`,`status`,`ref_code`,`sponsor_id`,`rank_id`,`last_ip`,`created_at`)
VALUES
  ('Demo','Sponsor','sponsor@grandsapphiregroup.com','9000000002','$2y$12$6r1RW6Sm.wHatfXrhSgad.Nunzq3o7ABPD79YoNF3XTVOGWDBFHV6',3,3,'Broker','member','Individual','active','9999999999999999','1000000000000001',21,'127.0.0.1',NOW());

-- ── Its referral short URL:  https://<domain>/XnCQiL  ->  register?ref=9999999999999999 ──
INSERT INTO `short_urls` (`short_code`,`long_url`,`custom_name`,`hits`,`created_at`)
VALUES ('XnCQiL','register?ref=9999999999999999',NULL,0,NOW());

-- ── Production project 'HYBRID FARMIN' (config identical to production;
--    units_sold/resale reset to 0 for a fresh staging inventory) ──
INSERT INTO `projects` (`id`, `is_processing_payment`, `project_name`, `khasra_number`, `project_size_unit`, `project_size`, `total_units`, `units_sold`, `resale_units`, `unit_base_price`, `min_withdrawal_value`, `project_base_percent`, `price_increase_unit`, `price_increase_value`, `price_increase_threshold`, `project_address`, `city`, `state`, `pin_code`, `country`, `description`, `location`, `map`, `project_images`, `created_at`, `updated_at`) VALUES
(1, 0, 'HYBRID FARMING', NULL, 'Sq. Meters', 90000.00, 90000, 0, 0, 110000.00, 500, 18.50, 'amount', 0.50, 500, 'GSIPL, Village Jainpuwas, NH-8 highway', 'BEHROR', 'RAJASTHAN', '301701', 'IN', 'HYBRID FARMING - HYBRID MUSHROOM FARMING', 'https://maps.app.goo.gl/H2CEu3rBfBZEmrDt7', '<iframe src=\"https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3132.3717167375057!2d76.25768059066448!3d27.82278564503875!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396d4fc4983fa90d%3A0x9790f61bffdfcf98!2sNikunj%20Residency%20II%2C%20Nikunj%20City%2C%20Sotanala%20Industrial%20Area%2C%20NH8!5e1!3m2!1sen!2sin!4v1772645132878!5m2!1sen!2sin\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>', '[\"https:\\/\\/gsiplgroup.com\\/uploads\\/projects\\/1772948182_0d0fe304b475cd13e9fe.jpg\",\"https:\\/\\/gsiplgroup.com\\/uploads\\/projects\\/1772948182_19c38156d3938e435fcc.jpg\"]', '2025-08-23 13:20:57', '2026-07-09 17:23:22');

INSERT INTO `project_khasra_details` (`id`, `project_id`, `khasra_no`, `total_units`, `units_sold`, `created_at`) VALUES
(3, 1, '748', 2593, 0, '2026-06-16 17:46:28');

SET FOREIGN_KEY_CHECKS = 1;
