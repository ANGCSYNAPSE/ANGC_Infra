-- ===========================================================================
--  STAGING — FRESH INSTALL
--  Generated 2026-08-15 from the current schema
--  (production structure + every migration through migration_production_2026-08-05.sql)
-- ===========================================================================
--
--  Builds a complete, working database from nothing. This is NOT the
--  production migration — it is the other way of arriving at the same schema:
--
--     production   restore the live dump, then run the migration
--     staging      run this one file into an empty database
--
--  Why a fresh build rather than a restored copy of production:
--
--    * No member PII. A production restore carries 91 real members with their
--      names, emails, mobiles, PAN, Aadhaar and bank details onto a server that
--      is reachable from the internet. Nothing here identifies anybody.
--    * It proves the schema stands on its own, rather than only being reachable
--      by patching one particular older database.
--    * Testing starts from a known state instead of a year of accumulated
--      history whose oddities are indistinguishable from new bugs.
--
--  ── WHAT YOU GET ──────────────────────────────────────────────────────────
--    * All 60 tables at their current structure
--    * Reference data: banks, roles, modules, permissions, ranks, settings,
--      the HYBRID FARMIN project with its pricing tiers, and the ROI codes
--    * Two accounts: an admin, and the root broker that starts the
--      referral chain
--    * No members, no payments, no incomes, no commissions, no logs
--
--  ── THE TWO ACCOUNTS ──────────────────────────────────────────────────────
--
--    ADMIN — back office
--      url       /admin/login          <- NOT /login
--      email     admin@staging.local
--      password  StagingAdmin@2026!
--
--    BROKER — the root member, and the one that starts the referral chain
--      url       /login
--      email     broker@staging.local
--      password  StagingBroker@2026!
--
--  Staff sign in through the admin portal; the member login at /login bounces
--  staff accounts straight back to /admin/login by design, and vice versa.
--
--  CHANGE BOTH PASSWORDS AT FIRST LOGIN. This file is in the repository, so
--  everybody with repository access knows them, and test.gsiplgroup.com answers
--  to the public internet. They are a way in to a working environment, not
--  secrets.
--
--  ── WHY A SECOND ACCOUNT EXISTS ───────────────────────────────────────────
--  Registration is referral-only. AuthController::register() refuses a request
--  with no ?ref= ("Direct Registration not allowed!"), so an admin on its own
--  cannot get the first member into the system — somebody has to sponsor them.
--
--  This mirrors production exactly, where user 1 is the admin and user 2 is the
--  root broker it sponsors; every other member descends from that one row.
--
--  ── THE REFERRAL LINK ─────────────────────────────────────────────────────
--  ?ref= is EIGHTEEN characters: a 16-digit code plus a two-letter suffix that
--  chooses what the person signing up becomes. The suffix is not decoration —
--  registerref() reads it with substr($s, -2) and writes broker_investor from
--  it. Omit it and the new member gets an empty type.
--
--      register?ref=2000000000000002br     -> signs up as a Broker
--      register?ref=2000000000000002in     -> signs up as an Investor
--
--  Anything that is not exactly 18 characters is refused with "This
--  Registration Link is Invalid!" before the form is even shown.
--
--  ── HOW TO RUN ────────────────────────────────────────────────────────────
--
--      mysql -u USER -p -e "CREATE DATABASE stdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
--      mysql -u USER -p stdb < staging_fresh_install.sql
--
--  The database must be EMPTY. §1 refuses to run otherwise, so that pointing
--  this at production by accident cannot overwrite reference data.
--
--  Re-installing means dropping the database and running this again. Unlike the
--  production migration, this file is not idempotent and is not meant to be —
--  a fresh install is a fresh install.
--
--  ── COLLATION ─────────────────────────────────────────────────────────────
--  utf8mb4_general_ci throughout. Production is MariaDB 11.8 whose default is
--  utf8mb4_uca1400_ai_ci, which MySQL cannot read; general_ci is understood by
--  both, so the same file works against either server.
-- ===========================================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';
SET @OLD_TIME_ZONE = @@TIME_ZONE;
SET TIME_ZONE = '+00:00';

SELECT CONCAT('Fresh staging install into ', DATABASE(), ' at ', NOW()) AS install_start;


-- ═══ 1. REFUSE TO RUN ON A DATABASE THAT ALREADY HAS TABLES ══════════════════
--
--  The seed section below writes reference rows unconditionally. Against a
--  populated database that would duplicate settings and permissions, so the
--  install stops here instead.
--
--  The abort works by selecting from a table that does not exist: the mysql
--  client halts on the error, and the invented table name says why. Plain SQL
--  has no other way to stop a script mid-file.
--
--  Keep that name at 64 characters or fewer. Longer and the server rejects it
--  as an over-long identifier BEFORE deciding the table is missing — which
--  still aborts, but reports a naming error instead of explaining itself.

SET @existing := (SELECT COUNT(*) FROM information_schema.tables
                   WHERE table_schema = DATABASE());
SET @s := IF(@existing > 0,
  'SELECT 1 FROM `ABORTED_DATABASE_IS_NOT_EMPTY_DROP_IT_FIRST`',
  'SELECT ''database is empty — proceeding'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;


-- ═══ 2. SCHEMA ═══════════════════════════════════════════════════════════════
--
--  Dumped from a database that had the production migration applied and
--  verified, so this is the same structure production will be on — not a
--  hand-maintained guess that drifts.
--
--  Foreign key checks are off for the whole file, so table order does not
--  matter here.

DROP TABLE IF EXISTS `activity_logs`;

CREATE TABLE `activity_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `error_msg` text COLLATE utf8mb4_unicode_ci,
  `module` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `record_id` int DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `addon_users`;

CREATE TABLE `addon_users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `main_user_id` int unsigned NOT NULL COMMENT 'FK → users.id (primary account holder)',
  `sponsor_id` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '' COMMENT 'Copied from main user sponsor_id (ref_code of sponsor)',
  `relation` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'e.g. Spouse, Son, Daughter, Father, Mother, Brother, Sister, Other',
  `first_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `last_name` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `email` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `mobile` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `date_birth` date DEFAULT NULL,
  `gender` enum('Male','Female','Other','') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `city` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `state` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pincode` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `country` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IN',
  `aadhar` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `pancard` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `picture` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `aadharfimage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `aadharbimage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `panimage` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
  `verified` tinyint(1) NOT NULL DEFAULT '0',
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `notes` text COLLATE utf8mb4_unicode_ci COMMENT 'Internal admin notes',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `kyc_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_started',
  `aadhaar_verified` tinyint(1) NOT NULL DEFAULT '0',
  `pan_verified` tinyint(1) NOT NULL DEFAULT '0',
  `bank_verified` tinyint(1) NOT NULL DEFAULT '0',
  `kyc_verified_at` datetime DEFAULT NULL,
  `kyc_data` longtext COLLATE utf8mb4_unicode_ci,
  `kyc_ref` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_addon_aadhar` (`aadhar`),
  UNIQUE KEY `uq_addon_email` (`email`),
  UNIQUE KEY `uq_addon_mobile` (`mobile`),
  UNIQUE KEY `uq_addon_pancard` (`pancard`),
  KEY `idx_main_user` (`main_user_id`),
  KEY `idx_sponsor` (`sponsor_id`),
  KEY `idx_verified` (`verified`),
  KEY `idx_aadhar` (`aadhar`),
  KEY `idx_pancard` (`pancard`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `addresses`;

CREATE TABLE `addresses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `address_line1` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line2` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IN',
  `pincode` int DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_user` (`id_user`),
  CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `api_clients`;

CREATE TABLE `api_clients` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `client_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `api_key` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_key` (`api_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `banks`;

CREATE TABLE `banks` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_banks_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `banners`;

CREATE TABLE `banners` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `heading` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_general_ci,
  `link_url` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1=Active, 0=Inactive',
  `display_order` int NOT NULL DEFAULT '0' COMMENT 'For ordering banners',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `cn_adjustments`;

CREATE TABLE `cn_adjustments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `credit_note_id` int NOT NULL COMMENT 'FK to credit_notes.id',
  `payment_id` int NOT NULL COMMENT 'FK to payments.id (the payment it was used against)',
  `adjusted_amount` decimal(15,2) NOT NULL COMMENT 'Amount of the credit note used for this specific payment',
  `adjusted_date` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_cn_adj_cn` (`credit_note_id`),
  KEY `fk_cn_adj_pay` (`payment_id`),
  CONSTRAINT `fk_cn_adj_cn` FOREIGN KEY (`credit_note_id`) REFERENCES `credit_notes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cn_adj_pay` FOREIGN KEY (`payment_id`) REFERENCES `payments` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `commission_liens`;

CREATE TABLE `commission_liens` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Upline member under lien',
  `refund_id` int unsigned DEFAULT NULL COMMENT 'FK -> refunds.id',
  `reversal_id` int unsigned DEFAULT NULL COMMENT 'FK -> commission_reversals.id',
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `income_type` enum('direct','passup','lifetime','reward') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lien_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount the member owes back',
  `recovered_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Recovered so far from future commission',
  `status` enum('locked','open','cleared','cancelled') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'open',
  `placed_date` datetime DEFAULT NULL,
  `cleared_date` datetime DEFAULT NULL,
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cl_user` (`user_id`),
  KEY `idx_cl_status` (`status`),
  KEY `idx_cl_refund` (`refund_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `commission_reversals`;

CREATE TABLE `commission_reversals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `refund_id` int unsigned DEFAULT NULL COMMENT 'FK -> refunds.id',
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Sale whose commission is being reversed',
  `income_id` int unsigned DEFAULT NULL COMMENT 'Original incomes.id that was reversed',
  `payment_id` int DEFAULT NULL COMMENT 'Source payment (0/NULL for lifetime)',
  `upline_user_id` int NOT NULL COMMENT 'Member who had received the commission',
  `source_user_id` int DEFAULT NULL COMMENT 'Buyer whose sale generated the commission',
  `income_type` enum('direct','passup','lifetime','reward') COLLATE utf8mb4_general_ci NOT NULL,
  `original_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Original commission amount',
  `recovered_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Clawed back from available (un-withdrawn) balance',
  `lien_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Already-withdrawn portion placed under lien',
  `status` enum('reversed','partial','lien') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'reversed' COMMENT 'reversed = fully recovered; partial = some lien; lien = fully under lien',
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_cr_refund` (`refund_id`),
  KEY `idx_cr_sale` (`sale_id`),
  KEY `idx_cr_user` (`upline_user_id`),
  KEY `idx_cr_income` (`income_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `company_addresses`;

CREATE TABLE `company_addresses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_id` int unsigned NOT NULL DEFAULT '1',
  `branch_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Main Branch',
  `address_type` enum('Corporate Address','Registered Address','Sales Office') COLLATE utf8mb4_general_ci NOT NULL,
  `address` text COLLATE utf8mb4_general_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `state` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `zip_code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `company_id` (`company_id`),
  CONSTRAINT `company_addresses_ibfk_1` FOREIGN KEY (`company_id`) REFERENCES `company_settings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `company_bank_accounts`;

CREATE TABLE `company_bank_accounts` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `bank_name` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `branch_address` text COLLATE utf8mb4_general_ci NOT NULL,
  `account_no` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `ifsc_code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `company_settings`;

CREATE TABLE `company_settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `company_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `cin_no` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gst_no` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `state_code` varchar(2) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'GSIPL home GST state code (place of supply reference)',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `coupons`;

CREATE TABLE `coupons` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `user_id` int NOT NULL,
  `ref_code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` enum('fixed','percent') COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Fixed amount or percentage discount',
  `value` decimal(10,2) NOT NULL COMMENT 'Discount amount or percentage',
  `min_purchase` decimal(10,2) NOT NULL DEFAULT '0.00' COMMENT 'Minimum cart total required to use coupon',
  `usage_limit` int NOT NULL DEFAULT '0' COMMENT 'Max number of times this coupon can be used (0 for unlimited)',
  `times_used` int NOT NULL DEFAULT '0',
  `expires_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1' COMMENT '1=Active, 0=Inactive',
  `is_bulk` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = pre-generated broker pool coupon, unassigned until redeemed',
  `created_by_user_id` int NOT NULL DEFAULT '0' COMMENT 'User id who issued this credit note; 0 = admin-created, >0 = user-created',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `project_id` int DEFAULT NULL COMMENT 'NULL = redeemable against any project',
  `assigned_broker_id` int NOT NULL DEFAULT '0' COMMENT 'Broker (users.id) this bulk batch is issued to; 0 = anonymous pool',
  `assigned_ref_code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '' COMMENT 'Owner broker ref_code; redemption gated to registrants whose sponsor_id matches',
  `assigned_at` datetime DEFAULT NULL COMMENT 'When the batch was assigned to the broker',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_is_bulk` (`is_bulk`),
  KEY `idx_created_by_user_id` (`created_by_user_id`),
  KEY `idx_assigned_broker_id` (`assigned_broker_id`),
  KEY `idx_coupons_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `credit_notes`;

CREATE TABLE `credit_notes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `note_number` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Unique identifier for the credit note',
  `broker_id` int NOT NULL COMMENT 'FK to users.id (the broker receiving the credit)',
  `admin_id` int NOT NULL COMMENT 'FK to users.id (the admin who issued the note)',
  `amount` decimal(15,2) NOT NULL,
  `issue_date` datetime NOT NULL,
  `validity_days` int NOT NULL DEFAULT '30',
  `expiry_date` datetime GENERATED ALWAYS AS ((`issue_date` + interval `validity_days` day)) STORED,
  `status` enum('unadjusted','partially_adjusted','fully_adjusted','expired','invalid') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'unadjusted',
  `adjusted_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `adjustment_details` text COLLATE utf8mb4_general_ci COMMENT 'JSON or text recording payments adjusted against',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `note_number` (`note_number`),
  KEY `fk_cn_broker_id` (`broker_id`),
  KEY `fk_cn_admin_id` (`admin_id`),
  CONSTRAINT `fk_cn_admin` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`),
  CONSTRAINT `fk_cn_broker` FOREIGN KEY (`broker_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `device_tokens`;

CREATE TABLE `device_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `device_token` varchar(512) COLLATE utf8mb4_general_ci NOT NULL,
  `platform` enum('android','ios','web') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'android',
  `device_name` varchar(120) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `app_version` varchar(40) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_seen_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_dt_token` (`device_token`(191)),
  KEY `idx_dt_user` (`user_id`),
  KEY `idx_dt_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `income_adjustments`;

CREATE TABLE `income_adjustments` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'Buyer whose income settles the payment',
  `sale_id` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Pending sale being settled',
  `project_id` int NOT NULL DEFAULT '0',
  `payment_id` int DEFAULT NULL COMMENT 'The financed top-up payments.id created on approval',
  `amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Income amount applied to the payment',
  `income_ids` text COLLATE utf8mb4_unicode_ci COMMENT 'JSON: [{id, amount}] of the income rows consumed',
  `status` enum('pending','approved','rejected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `source` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user' COMMENT 'user = self-requested; admin = admin-initiated',
  `requested_by` int DEFAULT NULL COMMENT 'users.id who created the request',
  `approved_by` int DEFAULT NULL COMMENT 'admin users.id who approved/rejected',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `requested_at` datetime DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ia_user` (`user_id`),
  KEY `idx_ia_sale` (`sale_id`),
  KEY `idx_ia_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `incomes`;

CREATE TABLE `incomes` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_user` int unsigned NOT NULL COMMENT 'The ID of the user who received the income',
  `payment_id` int NOT NULL,
  `project_id` int unsigned DEFAULT NULL COMMENT 'The ID of the project related to the income (optional)',
  `income_type` enum('direct','passup','lifetime','reward','company') COLLATE utf8mb3_unicode_ci DEFAULT NULL,
  `income_details` text COLLATE utf8mb3_unicode_ci COMMENT 'Details for specific income types, e.g., for "reward" income',
  `income_amount` decimal(10,2) NOT NULL COMMENT 'The amount of income earned, using DECIMAL for precision',
  `amount_withdrawn` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('available','onhold','withdrawn','part_payment','duplicate','returned') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'available' COMMENT 'The status of the income for withdrawal',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp of record creation',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Timestamp of last update',
  `commission_percent` decimal(5,2) DEFAULT NULL COMMENT 'effective rate applied to this row; NULL for reward/lifetime',
  `rank_id` int DEFAULT NULL COMMENT 'earner rank at the time this was earned',
  PRIMARY KEY (`id`),
  KEY `idx_incomes_rate` (`income_type`,`commission_percent`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;

DROP TABLE IF EXISTS `kyc_verifications`;

CREATE TABLE `kyc_verifications` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `entity_type` varchar(20) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'user | addon | userbank',
  `entity_id` int NOT NULL,
  `check_type` varchar(20) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'aadhaar | pan | bank | gst',
  `status` varchar(20) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending' COMMENT 'pending | success | failed',
  `driver` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'mock | <provider>',
  `request_ref` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'provider request/txn id',
  `message` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `response_json` longtext COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL DEFAULT '0' COMMENT 'user id who triggered',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_kyc_entity` (`entity_type`,`entity_id`),
  KEY `idx_kyc_check` (`check_type`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `modules`;

CREATE TABLE `modules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `notification_sends`;

CREATE TABLE `notification_sends` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_type` enum('single','group','all') COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_param` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `severity` enum('info','success','warning','danger') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `link` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `send_email` tinyint(1) NOT NULL DEFAULT '1',
  `recipient_count` int NOT NULL DEFAULT '0',
  `email_count` int NOT NULL DEFAULT '0',
  `created_by` int NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `notifications`;

CREATE TABLE `notifications` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `kind` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'manual_admin',
  `severity` enum('info','success','warning','danger') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'info',
  `link` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dedup_key` varchar(160) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_by` int NOT NULL DEFAULT '0',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `project_id` int DEFAULT NULL COMMENT 'project this notice concerns; NULL = company-wide',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_dedup` (`user_id`,`dedup_key`),
  KEY `idx_user_unread` (`user_id`,`read_at`),
  KEY `idx_kind` (`kind`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_notifications_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `payment_default_units`;

CREATE TABLE `payment_default_units` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sale_id` varchar(15) NOT NULL,
  `project_id` int NOT NULL,
  `customer_id` int NOT NULL,
  `units` int NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'Reserved',
  `reason` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Sale Reversal',
  `reverted_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_pdu_sale_id` (`sale_id`),
  KEY `idx_pdu_project_id` (`project_id`),
  KEY `idx_pdu_customer_id` (`customer_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `payment_penalties`;

CREATE TABLE `payment_penalties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `sale_id` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `id_user` int NOT NULL,
  `project_id` int DEFAULT NULL,
  `plan` varchar(16) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'plan at the time of accrual',
  `accrual_date` date NOT NULL COMMENT 'the day this charge is for',
  `base_amount` decimal(14,2) NOT NULL COMMENT 'overdue principal, TDS excluded',
  `rate_percent` decimal(5,2) NOT NULL DEFAULT '1.00',
  `penalty_amount` decimal(14,2) NOT NULL COMMENT 'base * rate for this one day',
  `days_overdue` int NOT NULL COMMENT 'days past the plan window on this date',
  `status` enum('outstanding','waived','paid') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'outstanding',
  `waived_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `waived_by` int DEFAULT NULL,
  `waived_at` datetime DEFAULT NULL,
  `waive_reason` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `paid_amount` decimal(14,2) NOT NULL DEFAULT '0.00',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_sale_day` (`sale_id`,`accrual_date`),
  KEY `idx_pen_user` (`id_user`),
  KEY `idx_pen_status` (`status`),
  KEY `idx_pen_sale` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='late-payment penalty ledger; one row per sale per overdue day';

DROP TABLE IF EXISTS `payment_schedules`;

CREATE TABLE `payment_schedules` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `instalment_no` int NOT NULL,
  `due_date` date NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `granted_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ps_user_sale` (`user_id`,`sale_id`),
  KEY `idx_ps_sale` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `payments`;

CREATE TABLE `payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `project_id` int NOT NULL DEFAULT '0',
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `broker_investor` enum('Broker','Investor') COLLATE utf8mb4_general_ci NOT NULL,
  `sold_units` int NOT NULL DEFAULT '0',
  `payment_date` datetime NOT NULL,
  `amount_billed` decimal(12,2) NOT NULL,
  `tds_percentage` decimal(5,2) NOT NULL DEFAULT '0.00',
  `tds_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `amount_paid` decimal(12,2) NOT NULL,
  `balance` decimal(12,2) NOT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `plan` varchar(16) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Payment plan key: part | 90day | emi',
  `payment_pic` varchar(100) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Uploaded payment receipt from bank or UPI App',
  `transaction_id` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sponsor_id` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('New','AVerified','Approved','Part','Rejected','Pending','Abandoned','Reversed') COLLATE utf8mb4_general_ci NOT NULL,
  `registry_status` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 = registry not done, 1 = done. Same across all rows of a sale_id.',
  `is_coupon` tinyint NOT NULL DEFAULT '0' COMMENT '0 = No Coupon | 1 = Coupon Applied',
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `coupon_applied_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Total amount adjusted using credit notes for this payment',
  `coupon_adjusted_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `tds_status` enum('Pending','Submitted','Paid') COLLATE utf8mb4_general_ci DEFAULT 'Pending',
  `tds_challan_no` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tds_challan_file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tds_receipt_file` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tds_payment_date` date DEFAULT NULL,
  `rejection_reason` text COLLATE utf8mb4_general_ci,
  `roi_code` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `roi_percent` decimal(5,2) NOT NULL DEFAULT '0.00',
  `roi_discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `verified_a_by` int unsigned DEFAULT NULL COMMENT 'users.id of the AccountsA staff who verified payment details (Stage A)',
  `verified_a_at` datetime DEFAULT NULL COMMENT 'When Stage A (details) verification happened',
  `verified_b_by` int unsigned DEFAULT NULL COMMENT 'users.id of the AccountsB staff who confirmed bank receipt (Stage B)',
  `verified_b_at` datetime DEFAULT NULL COMMENT 'When Stage B (bank receipt) final approval happened',
  `bank_account_id` int unsigned DEFAULT NULL COMMENT 'company_bank_accounts.id the payment was reconciled against at Stage B',
  `invoice_sent_at` datetime DEFAULT NULL COMMENT 'When the official payment invoice/receipt email was sent',
  `sourced_by` int DEFAULT NULL COMMENT 'Team agent who sourced this sale (company still earns)',
  `request_token` varchar(64) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'one-time idempotency key from the purchase form; NULL for paths that do not mint one',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_payments_request_token` (`request_token`),
  KEY `idx_sale_id` (`sale_id`),
  KEY `idx_user_balance` (`id_user`,`balance`),
  KEY `idx_plan` (`plan`),
  KEY `idx_payments_sourced_by` (`sourced_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `permission_audit_log`;

CREATE TABLE `permission_audit_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL DEFAULT '0',
  `module` varchar(64) COLLATE utf8mb4_general_ci NOT NULL,
  `action` varchar(32) COLLATE utf8mb4_general_ci NOT NULL,
  `decision` varchar(16) COLLATE utf8mb4_general_ci NOT NULL,
  `hits` int NOT NULL DEFAULT '1',
  `last_route` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_user_id` int DEFAULT NULL,
  `first_seen` datetime DEFAULT NULL,
  `last_seen` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_combo` (`role_id`,`module`,`action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `personal_access_tokens`;

CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `name` varchar(120) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'mobile',
  `abilities` varchar(500) COLLATE utf8mb4_general_ci NOT NULL DEFAULT '*',
  `access_token` char(64) COLLATE utf8mb4_general_ci NOT NULL,
  `refresh_token` char(64) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `access_expires_at` datetime DEFAULT NULL,
  `refresh_expires_at` datetime DEFAULT NULL,
  `last_used_at` datetime DEFAULT NULL,
  `last_ip` varchar(45) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `revoked` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_pat_access` (`access_token`),
  UNIQUE KEY `uq_pat_refresh` (`refresh_token`),
  KEY `idx_pat_user` (`user_id`),
  KEY `idx_pat_revoked` (`revoked`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `price_tiers`;

CREATE TABLE `price_tiers` (
  `id` int NOT NULL,
  `project_id` int NOT NULL,
  `tier_start_unit` int NOT NULL,
  `tier_end_unit` int NOT NULL,
  `cost_per_unit` decimal(15,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `project_khasra_details`;

CREATE TABLE `project_khasra_details` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `khasra_no` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `total_units` int NOT NULL,
  `units_sold` int DEFAULT '0',
  `units_available` int GENERATED ALWAYS AS ((`total_units` - `units_sold`)) STORED,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_project_khasra` (`project_id`),
  CONSTRAINT `fk_project_khasra` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `project_maps`;

CREATE TABLE `project_maps` (
  `project_id` int unsigned NOT NULL,
  `view_x` decimal(10,2) NOT NULL DEFAULT '0.00',
  `view_y` decimal(10,2) NOT NULL DEFAULT '0.00',
  `view_w` decimal(10,2) NOT NULL,
  `view_h` decimal(10,2) NOT NULL,
  `ft_per_unit` decimal(10,6) NOT NULL DEFAULT '1.000000' COMMENT 'drawing scale: feet per map unit',
  `base_svg` longtext COLLATE utf8mb4_general_ci COMMENT 'roads + site boundary linework (SVG path data)',
  `source_note` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `project_plots`;

CREATE TABLE `project_plots` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `plot_no` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `plot_kind` enum('plot','shop') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'plot',
  `block` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `size_value` decimal(10,2) NOT NULL COMMENT 'Plot size in the project unit (e.g. sq. yards)',
  `size_is_provisional` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = size derived from the drawing, not an official schedule',
  `facing` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_front_type` enum('plot','road','park','boundary_wall','open_space','other') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_front_ref` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'neighbour plot_no, or a label',
  `side_front_width_ft` decimal(6,2) DEFAULT NULL COMMENT 'road width in feet',
  `side_rear_type` enum('plot','road','park','boundary_wall','open_space','other') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_rear_ref` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_rear_width_ft` decimal(6,2) DEFAULT NULL,
  `side_left_type` enum('plot','road','park','boundary_wall','open_space','other') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_left_ref` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_left_width_ft` decimal(6,2) DEFAULT NULL,
  `side_right_type` enum('plot','road','park','boundary_wall','open_space','other') COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_right_ref` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `side_right_width_ft` decimal(6,2) DEFAULT NULL,
  `sides_source` enum('derived','manual','mixed') COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'derived = from traced geometry',
  `is_corner` tinyint(1) NOT NULL DEFAULT '0',
  `map_poly` text COLLATE utf8mb4_general_ci COMMENT 'SVG polygon points in map units',
  `map_label_x` decimal(10,2) DEFAULT NULL,
  `map_label_y` decimal(10,2) DEFAULT NULL,
  `status` enum('available','held','booked','sold') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'available',
  `release_phase_id` int unsigned DEFAULT NULL COMMENT 'NULL = withheld from sale',
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Sale that booked/sold this plot',
  `user_id` int DEFAULT NULL COMMENT 'Owner once sold',
  `held_until` datetime DEFAULT NULL COMMENT 'Soft-hold expiry during checkout',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_project_plot` (`project_id`,`plot_no`),
  KEY `idx_plots_project_status` (`project_id`,`status`),
  KEY `idx_plots_phase` (`release_phase_id`),
  KEY `idx_plots_front_type` (`project_id`,`side_front_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `project_pricing_tiers`;

CREATE TABLE `project_pricing_tiers` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `tier_name` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start_unit` int unsigned NOT NULL,
  `end_unit` int unsigned NOT NULL,
  `increase_value` decimal(7,4) NOT NULL,
  `increase_type` enum('percentage','amount') COLLATE utf8mb4_general_ci DEFAULT 'percentage',
  `increase_step` int unsigned DEFAULT '500',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `project_release_phases`;

CREATE TABLE `project_release_phases` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int unsigned NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `is_open` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = plots in this phase are on sale',
  `notes` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `opened_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_phase_name` (`project_id`,`name`),
  KEY `idx_phase_project` (`project_id`,`is_open`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `project_settings`;

CREATE TABLE `project_settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_project_setting` (`project_id`,`key`),
  KEY `idx_project_settings_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='per-project overrides; absent row = inherit the company value';

DROP TABLE IF EXISTS `project_user_access`;

CREATE TABLE `project_user_access` (
  `id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `user_id` int NOT NULL,
  `granted_by` int DEFAULT NULL COMMENT 'admin/company user who granted it',
  `granted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `revoked_by` int DEFAULT NULL,
  `revoked_at` datetime DEFAULT NULL COMMENT 'NULL = access is live',
  `note` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_project_user` (`project_id`,`user_id`),
  KEY `idx_pua_user` (`user_id`),
  KEY `idx_pua_project` (`project_id`),
  KEY `idx_pua_live` (`project_id`,`revoked_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='per-member access to projects whose access_mode = selected';

DROP TABLE IF EXISTS `projects`;

CREATE TABLE `projects` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `is_processing_payment` tinyint(1) NOT NULL DEFAULT '0',
  `project_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `khasra_number` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `project_size_unit` varchar(50) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'e.g., Sq. Meters',
  `project_size` decimal(15,2) NOT NULL COMMENT 'Total project size in Sq. Meters',
  `total_units` int unsigned NOT NULL,
  `units_sold` int unsigned NOT NULL DEFAULT '0',
  `resale_units` int NOT NULL DEFAULT '0' COMMENT 'Units returned to inventory via refund or admin cancellation (non-payment), available for resale',
  `unit_base_price` decimal(15,2) NOT NULL,
  `min_withdrawal_value` int NOT NULL,
  `project_base_percent` float(4,2) NOT NULL,
  `price_increase_unit` enum('percentage','amount') COLLATE utf8mb4_general_ci NOT NULL,
  `price_increase_value` decimal(7,2) DEFAULT NULL,
  `price_increase_threshold` int unsigned NOT NULL COMMENT 'Increase after how many units are sold',
  `project_address` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `state` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pin_code` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_general_ci COMMENT 'HTML description of the project',
  `location` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Google Maps URL or coordinates',
  `map` text COLLATE utf8mb4_general_ci COMMENT '3D map URL or embed code',
  `project_images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin COMMENT 'Array of image URLs for the project',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `project_type` enum('unit','plot') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'unit' COMMENT 'unit = quantity of units (farming); plot = discrete plots (development)',
  `status` enum('active','disabled','sold_out','completed') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'active' COMMENT 'only active allows new purchases',
  `status_locked` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin set status by hand; auto sold-out sync must not change it',
  `status_note` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'optional reason, shown to admins',
  `status_changed_at` datetime DEFAULT NULL,
  `list_unit_price` decimal(15,2) DEFAULT NULL COMMENT 'Pre-discount list price per unit/sq.yd; NULL = same as unit_base_price',
  `launch_discount_per_unit` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'Per-unit launch discount; effective = list - discount = unit_base_price',
  `access_mode` enum('all','selected') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'selected' COMMENT 'all = open to every member; selected = only project_user_access rows',
  PRIMARY KEY (`id`),
  KEY `idx_projects_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `properties`;

CREATE TABLE `properties` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `area_per_unit` decimal(10,2) NOT NULL,
  `unit_base_price` decimal(10,2) NOT NULL,
  `status` enum('available','on_hold','sold') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `rank_upgrades`;

CREATE TABLE `rank_upgrades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'The ID of the user who received the rank upgrade.',
  `previous_rank_id` int DEFAULT NULL COMMENT 'The ID of the user''s previous rank.',
  `new_rank_id` int NOT NULL COMMENT 'The ID of the new rank achieved.',
  `rewards` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `reward_pic` varchar(255) COLLATE utf8mb4_general_ci DEFAULT '	 public/uploads/dummy-image-gray.png',
  `upgraded_by` int NOT NULL COMMENT 'User Id upgrading the user Rank. 1 (ADMIN) for all new regisrtations. Put NEW in comments column.\r\nUSER_ID for all other upgrades. If Auto Upgrade - put AUTO in comments.',
  `upgrade_mode` enum('Auto','Manual') COLLATE utf8mb4_general_ci NOT NULL,
  `comments` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `upgraded_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'The timestamp when the rank upgrade occurred.',
  PRIMARY KEY (`id`),
  KEY `fk_rank_upgrades_user_id` (`user_id`),
  KEY `fk_rank_upgrades_new_rank` (`new_rank_id`),
  KEY `fk_rank_upgrades_previous_rank` (`previous_rank_id`),
  CONSTRAINT `fk_rank_upgrades_new_rank` FOREIGN KEY (`new_rank_id`) REFERENCES `ranks` (`rank_id`),
  CONSTRAINT `fk_rank_upgrades_previous_rank` FOREIGN KEY (`previous_rank_id`) REFERENCES `ranks` (`rank_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Stores a historical record of user rank upgrades, with a link to rank details.';

DROP TABLE IF EXISTS `ranks`;

CREATE TABLE `ranks` (
  `rank_id` int NOT NULL AUTO_INCREMENT,
  `project_id` int NOT NULL,
  `rank_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `rank_value` float(4,2) NOT NULL,
  `rank_inr_value` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `award_in_inr` float DEFAULT '0',
  `weekleg_min_value` float DEFAULT '0',
  `rewards` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `reward_pic` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`rank_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `refund_pack_documents`;

CREATE TABLE `refund_pack_documents` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci NOT NULL,
  `refund_code` varchar(30) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_general_ci NOT NULL,
  `amount_paid` decimal(12,2) DEFAULT NULL,
  `admin_charges` decimal(12,2) DEFAULT NULL,
  `commission_lien` decimal(12,2) DEFAULT NULL,
  `amount_refundable` decimal(12,2) DEFAULT NULL,
  `generated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rpd_user_sale` (`user_id`,`sale_id`),
  KEY `idx_rpd_sale` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `refund_payments`;

CREATE TABLE `refund_payments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `refund_id` int NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `method` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `reference` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bank_name` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instrument_date` date DEFAULT NULL,
  `notes` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `recorded_by` int DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_rp_refund` (`refund_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `refunds`;

CREATE TABLE `refunds` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `refund_code` varchar(20) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Human-readable id, e.g. GSIPL-RF-00001',
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Original sale being refunded',
  `user_id` int NOT NULL COMMENT 'Original owner being refunded',
  `project_id` int NOT NULL,
  `units` int NOT NULL DEFAULT '0' COMMENT 'Units being refunded / cancelled',
  `source` enum('refund','cancellation') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'refund' COMMENT 'refund = user requested; cancellation = admin cancelled for non-payment',
  `amount_paid` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Total verified amount the user paid for this sale',
  `commission_recovered` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Commission clawed back from the network',
  `admin_charges` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'units * refund_admin_cost_per_unit',
  `tds_amount` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'TDS already deducted/deposited for the sale',
  `amount_refundable` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Computed amount due back to the user',
  `amount_refunded` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount actually paid back to the user',
  `user_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still owed TO the user',
  `company_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still recoverable BY the company',
  `status` enum('pending','processing','completed','rejected','cancelled') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `proof` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'Refund payment receipt / screenshot path',
  `notes` text COLLATE utf8mb4_general_ci,
  `request_document` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'User-uploaded single PDF of supporting documents for the refund request',
  `courier_acknowledged` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = user acknowledged couriering hard copies to head office',
  `initiated_by` int DEFAULT NULL COMMENT 'Admin user id who initiated the refund',
  `processed_by` int DEFAULT NULL COMMENT 'Admin user id who completed the refund',
  `requested_at` datetime DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_refund_code` (`refund_code`),
  KEY `idx_refunds_sale` (`sale_id`),
  KEY `idx_refunds_user` (`user_id`),
  KEY `idx_refunds_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `registry_available_dates`;

CREATE TABLE `registry_available_dates` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `available_date` date NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT '1',
  `process_name` varchar(100) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Land Registry',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `time_slots` text COLLATE utf8mb4_general_ci,
  `project_id` int DEFAULT NULL COMMENT 'project whose registry calendar this slot belongs to',
  PRIMARY KEY (`id`),
  UNIQUE KEY `available_date` (`available_date`),
  UNIQUE KEY `uq_registry_dates_project_date` (`project_id`,`available_date`),
  KEY `idx_registry_dates_project` (`project_id`,`available_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `registry_bookings`;

CREATE TABLE `registry_bookings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` varchar(20) COLLATE utf8mb4_general_ci NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Pending' COMMENT 'Pending, Confirmed, Cancelled, Processed, Missed	',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `project_id` int DEFAULT NULL COMMENT 'project of the sale being registered',
  `processed_at` datetime DEFAULT NULL,
  `received_at` datetime DEFAULT NULL,
  `scanned_at` datetime DEFAULT NULL,
  `uploaded_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_user_id` (`user_id`),
  KEY `idx_registry_bookings_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `resale_units`;

CREATE TABLE `resale_units` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `refund_id` int unsigned DEFAULT NULL COMMENT 'FK -> refunds.id (the refund that released these units)',
  `sale_id` varchar(15) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Original sale these units came from',
  `project_id` int NOT NULL,
  `original_owner_id` int NOT NULL COMMENT 'User who originally owned the units',
  `units` int NOT NULL DEFAULT '0' COMMENT 'Number of units freed for resale',
  `amount_paid` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount originally paid for these units',
  `amount_refunded` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Amount refunded to the original owner',
  `user_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still owed TO the original owner',
  `company_dues` decimal(12,2) NOT NULL DEFAULT '0.00' COMMENT 'Net amount still recoverable BY the company',
  `source` enum('refund','cancellation') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'refund',
  `status` enum('available','reserved','resold') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'available' COMMENT 'Resale lifecycle of these units',
  `resold_to` int DEFAULT NULL COMMENT 'New owner user id once resold',
  `resold_sale_id` varchar(15) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'New sale_id once resold',
  `released_date` datetime DEFAULT NULL COMMENT 'When the units were freed for resale',
  `notes` text COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_resale_refund` (`refund_id`),
  KEY `idx_resale_sale` (`sale_id`),
  KEY `idx_resale_owner` (`original_owner_id`),
  KEY `idx_resale_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `roi_codes`;

CREATE TABLE `roi_codes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roi_percent` decimal(5,2) NOT NULL,
  `multiplier_part` decimal(5,4) NOT NULL DEFAULT '1.0000' COMMENT 'Multiplier for Part Pay plan (1.0 = full headline %)',
  `multiplier_90day` decimal(5,4) NOT NULL DEFAULT '1.0000' COMMENT 'Multiplier for 90-Day plan (1.0 = full headline %)',
  `multiplier_emi` decimal(5,4) NOT NULL DEFAULT '0.6667' COMMENT 'Multiplier for Company Instl. plan (2/3 of headline % by default)',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `expires_at` datetime DEFAULT NULL,
  `usage_limit` int NOT NULL DEFAULT '0',
  `times_used` int NOT NULL DEFAULT '0',
  `min_units` int NOT NULL DEFAULT '5',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `project_id` int NOT NULL COMMENT 'ROI codes are project-specific; redeemable only on this project',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_roi_codes_project` (`project_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `role_permissions`;

CREATE TABLE `role_permissions` (
  `role_id` int NOT NULL,
  `module_id` int NOT NULL,
  `can_view` tinyint(1) NOT NULL DEFAULT '0',
  `can_create` tinyint(1) NOT NULL DEFAULT '0',
  `can_edit` tinyint(1) NOT NULL DEFAULT '0',
  `can_delete` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`role_id`,`module_id`),
  KEY `module_id` (`module_id`),
  CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`module_id`) REFERENCES `modules` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `roles`;

CREATE TABLE `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `sales`;

CREATE TABLE `sales` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `property_id` int NOT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `customer_contact` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_sale_price` decimal(12,2) NOT NULL,
  `sale_date` date NOT NULL,
  `payment_status` enum('pending','partial','paid') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `property_id` (`property_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `settings`;

CREATE TABLE `settings` (
  `id` int NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `key` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `short_urls`;

CREATE TABLE `short_urls` (
  `id` int NOT NULL AUTO_INCREMENT,
  `long_url` text COLLATE utf8mb4_general_ci NOT NULL,
  `short_code` varchar(10) COLLATE utf8mb4_general_ci NOT NULL,
  `custom_name` varchar(250) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hits` int DEFAULT '0',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `short_code` (`short_code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `tax_rates_history`;

CREATE TABLE `tax_rates_history` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tds_receivable` decimal(10,2) NOT NULL DEFAULT '0.00',
  `tds_payable` decimal(10,2) NOT NULL DEFAULT '0.00',
  `gst_deductable` decimal(10,2) NOT NULL DEFAULT '0.00',
  `effective_date` date NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `user_gst`;

CREATE TABLE `user_gst` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'FK → users.id',
  `company_type` enum('Proprietorship','LLC','Private Limited','Public Limited') COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Legal structure of the GST-registered entity',
  `gst_number` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT '15-character GSTIN',
  `company_pan` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Company PAN — required for LLC / Pvt Ltd / Public Ltd; NULL for Proprietorship (user personal PAN applies)',
  `company_pan_image` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Path to uploaded company PAN card image/PDF — NULL for Proprietorship',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `legal_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Registered legal/business name',
  `cin_no` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Company CIN (LLP/Pvt/Public)',
  `registered_address` text COLLATE utf8mb4_unicode_ci COMMENT 'Registered office address',
  `state_code` varchar(2) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'GST state code (first 2 digits of GSTIN); drives CGST+SGST vs IGST',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_user_gst` (`user_id`),
  CONSTRAINT `fk_user_gst_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='GST registration details for users who are GST registered';

DROP TABLE IF EXISTS `user_list_members`;

CREATE TABLE `user_list_members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `list_id` int NOT NULL,
  `user_id` int NOT NULL,
  `added_by` int DEFAULT NULL,
  `added_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `note` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_list_member` (`list_id`,`user_id`),
  KEY `idx_ulm_user` (`user_id`),
  KEY `idx_ulm_list` (`list_id`),
  CONSTRAINT `fk_ulm_list` FOREIGN KEY (`list_id`) REFERENCES `user_lists` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='membership of user_lists';

DROP TABLE IF EXISTS `user_lists`;

CREATE TABLE `user_lists` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'hidden from pickers; kept so past uses stay explicable',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_list_name` (`name`),
  KEY `idx_list_archived` (`is_archived`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='named, reusable sets of members';

DROP TABLE IF EXISTS `user_project_totals`;

CREATE TABLE `user_project_totals` (
  `user_id` int NOT NULL,
  `project_id` int NOT NULL,
  `team_purchase` decimal(14,2) NOT NULL DEFAULT '0.00',
  `team_size` int NOT NULL DEFAULT '0',
  `team_units` int NOT NULL DEFAULT '0' COMMENT 'units/plots bought by this member and their downline in this project',
  `sold_units` int NOT NULL DEFAULT '0',
  `purchase_value` decimal(14,2) NOT NULL DEFAULT '0.00',
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`user_id`,`project_id`),
  KEY `idx_upt_project` (`project_id`),
  KEY `idx_upt_volume` (`project_id`,`team_purchase`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

DROP TABLE IF EXISTS `userbank`;

CREATE TABLE `userbank` (
  `id_bank` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `default` tinyint NOT NULL DEFAULT '1' COMMENT '0=DEFAULT | 1=OTHERS',
  `bankname` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bankbranch` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bankifsc` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `accountname` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `accountnumber` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(35) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `verified_holder_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_bank`),
  KEY `id_user` (`id_user`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` int NOT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `date_birth` date DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(2) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'IN',
  `pincode` int DEFAULT NULL,
  `mobile` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aadhar` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pancard` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadharfimage` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadharbimage` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `panimage` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_ip` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `picture` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '/assets/img/default-user.png',
  `email_conf` tinyint NOT NULL DEFAULT '0' COMMENT '0=NOT CONFIRMED | 1=CONFIRMED',
  `sms_conf` tinyint NOT NULL DEFAULT '0' COMMENT '0=Not Conf | 1=Conf',
  `email_code` char(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Email Verification Code',
  `sms_code` char(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'SMS Verification Code',
  `email_otp_expires_at` datetime DEFAULT NULL,
  `sms_otp_expires_at` datetime DEFAULT NULL,
  `whatsapp_allow` tinyint NOT NULL DEFAULT '0' COMMENT '0=Not Allowed | 1=Allowed',
  `ref_code` varchar(36) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_id` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'ID of upper Sponsor in Team',
  `token` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token_expires_at` datetime DEFAULT NULL,
  `profile_upd` int NOT NULL DEFAULT '0' COMMENT '0= Not Updated | 1=Updated',
  `verified` tinyint NOT NULL DEFAULT '0' COMMENT '0=Not Verified| 1=Submit for Verification |2= Verified | 4=ADMIN | 5=Rejected | 6=Pending KYC | 7=Company User | 8=Accounts | 9=User Verifies',
  `rank_id` int DEFAULT NULL,
  `rejection_reason` varchar(250) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `broker_investor` enum('Broker','Investor','NA') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NA',
  `total_income` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_purchase_value` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_withdrawal_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_withdrawal_done` decimal(15,2) NOT NULL DEFAULT '0.00',
  `withdrawal_new_request_count` int NOT NULL DEFAULT '0',
  `withdrawal_request_processed` int NOT NULL DEFAULT '0',
  `total_direct_income` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_passup_income` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_team_purchase` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_team_size` int unsigned NOT NULL DEFAULT '0',
  `todays_team_volume` decimal(15,2) NOT NULL DEFAULT '0.00',
  `todays_powerleg` decimal(15,2) NOT NULL DEFAULT '0.00',
  `todays_weaklegs` decimal(15,2) NOT NULL DEFAULT '0.00',
  `powerleg_id` int DEFAULT NULL,
  `sold_units` int NOT NULL DEFAULT '0',
  `total_team_properties` int NOT NULL DEFAULT '0',
  `is_blocked_for_cn` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 if blocked due to expired credit note non-payment, 0 otherwise',
  `active_credit_note` tinyint NOT NULL DEFAULT '2' COMMENT '0=available | 1=Used | 2=Not Issued | 3= Full Paid',
  `is_gst_registered` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 = Not GST registered | 1 = GST Registered',
  `upgraded_from_broker` tinyint(1) NOT NULL DEFAULT '0',
  `is_partial_pay_allowed` tinyint(1) NOT NULL DEFAULT '0' COMMENT '0 = Not Allowed | 1 = Allowed',
  `set_partial_payment` tinyint(1) DEFAULT '0' COMMENT '0 = Not Allowed | 1 = Allowed',
  `broker_url_enabled` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin granted this Investor the Broker referral URL; 0 = hidden (default). Brokers always see it.',
  `can_create_creditnote` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin allowed this verified user to issue credit notes to team members; 0 = not allowed (default)',
  `commission_lien_balance` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'Sum of open commission liens; cleared by future commission before payout',
  `user_kind` enum('member','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member' COMMENT 'member = earning member; staff = company/operational user (no referral/income)',
  `refund_request_enabled` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin allows this user to request refunds from their Purchase History; 0 = hidden (default)',
  `entity_type` enum('Individual','Company') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Individual' COMMENT 'Broker/member legal entity type',
  `converted_at` datetime DEFAULT NULL COMMENT 'When an Individual was converted to a Company',
  `parent_company_id` int DEFAULT NULL COMMENT 'Team agent: the owning company users.id (agent never earns)',
  `sourced_by_member` int DEFAULT NULL COMMENT 'Customer: the team agent whose referral link brought them in',
  `can_upgrade_rank` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = admin-granted: may upgrade downline ranks up to one below own rank',
  `kyc_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'not_started' COMMENT 'not_started|pending|verified|failed',
  `aadhaar_verified` tinyint(1) NOT NULL DEFAULT '0',
  `pan_verified` tinyint(1) NOT NULL DEFAULT '0',
  `bank_verified` tinyint(1) NOT NULL DEFAULT '0',
  `gst_verified` tinyint(1) NOT NULL DEFAULT '0',
  `kyc_verified_at` datetime DEFAULT NULL,
  `kyc_data` longtext COLLATE utf8mb4_unicode_ci COMMENT 'JSON of provider-verified fields',
  `kyc_ref` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `uq_users_email` (`email`),
  UNIQUE KEY `uq_users_mobile` (`mobile`),
  UNIQUE KEY `uq_users_aadhar` (`aadhar`),
  UNIQUE KEY `uq_users_pancard` (`pancard`),
  KEY `role_id` (`role_id`),
  KEY `idx_users_parent_company` (`parent_company_id`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `whatsapp_messages`;

CREATE TABLE `whatsapp_messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `provider` varchar(16) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'ttbs | meta — a message id only means something with this',
  `id_user` int DEFAULT NULL COMMENT 'recipient member, when known',
  `project_id` int DEFAULT NULL COMMENT 'project this message is about',
  `to_number` varchar(20) COLLATE utf8mb4_general_ci NOT NULL COMMENT 'international format, digits only',
  `template_name` varchar(128) COLLATE utf8mb4_general_ci NOT NULL,
  `language_code` varchar(12) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'en',
  `payload` longtext COLLATE utf8mb4_general_ci COMMENT 'request body actually sent',
  `status` enum('queued','sent','delivered','read','failed') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'queued',
  `provider_msg_id` varchar(128) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'what status webhooks key on',
  `http_code` int DEFAULT NULL,
  `error` varchar(500) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `response` longtext COLLATE utf8mb4_general_ci,
  `callback_data` varchar(128) COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'round-trips through the provider back to us',
  `sent_by` int DEFAULT NULL COMMENT 'admin who triggered it, NULL for automated',
  `sent_at` datetime DEFAULT NULL,
  `delivered_at` datetime DEFAULT NULL,
  `read_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_wam_user` (`id_user`),
  KEY `idx_wam_status` (`status`),
  KEY `idx_wam_created` (`created_at`),
  KEY `idx_wam_provider_msg` (`provider`,`provider_msg_id`),
  KEY `idx_wam_callback` (`callback_data`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='one row per outbound WhatsApp message attempt';

DROP TABLE IF EXISTS `withdrawals`;

CREATE TABLE `withdrawals` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int unsigned NOT NULL COMMENT 'The ID of the user requesting the withdrawal',
  `amount_requested` decimal(15,2) NOT NULL DEFAULT '0.00' COMMENT 'The amount of money requested for withdrawal',
  `amount_available` float(15,2) NOT NULL DEFAULT '0.00',
  `amount_released` decimal(15,2) NOT NULL DEFAULT '0.00',
  `payment_method` enum('Bank Transfer','IMPS','NEFT','Cheque','CC EMI') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'Bank Transfer' COMMENT 'The method and type of payment for withdrawal',
  `transaction_id` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Transaction ID or UTR number',
  `screenshot` varchar(255) COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Filename of the uploaded payment screenshot',
  `bankname` varchar(150) COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Bank Name transferred to',
  `bankaccount` varchar(20) COLLATE utf8mb3_unicode_ci DEFAULT NULL COMMENT 'Bank Account transferred to',
  `status` enum('pending','processing','completed','rejected') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'pending' COMMENT 'The current status of the withdrawal request',
  `income_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin COMMENT 'JSON array of income IDs used for this withdrawal',
  `comments` text COLLATE utf8mb3_unicode_ci COMMENT 'Reason for rejection, only if status is "rejected"',
  `adjusted_against_creditnote` decimal(12,2) NOT NULL DEFAULT '0.00',
  `requested_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT 'Timestamp when the withdrawal request was made',
  `serviced_by` int NOT NULL COMMENT 'user_id who approved/rejected',
  `serviced_at` timestamp NULL DEFAULT NULL COMMENT 'Timestamp when the withdrawal request was processed/completed',
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT 'Timestamp of last update',
  PRIMARY KEY (`id`),
  CONSTRAINT `withdrawals_chk_1` CHECK (json_valid(`income_ids`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;


-- ═══ 3. REFERENCE DATA ═══════════════════════════════════════════════════════
--
--  Lookup and configuration rows only — the things the application
--  cannot run without. No members, no payments, no history.
--
--  Deliberately NOT seeded: users (bar the admin below), addon_users,
--  payments, incomes, coupons, credit_notes, notifications, sales,
--  withdrawals, refunds, rank_upgrades, userbank, user_gst,
--  activity_logs. Those are what testing is supposed to create.

/*!40000 ALTER TABLE `banks` DISABLE KEYS */;
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (1,'State Bank of India',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (2,'Bank of Baroda',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (3,'Bank of India',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (4,'Bank of Maharashtra',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (5,'Canara Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (6,'Central Bank of India',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (7,'Indian Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (8,'Indian Overseas Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (9,'Punjab & Sind Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (10,'Punjab National Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (11,'UCO Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (12,'Union Bank of India',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (13,'Axis Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (14,'Bandhan Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (15,'CSB Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (16,'City Union Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (17,'DCB Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (18,'Dhanlaxmi Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (19,'Federal Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (20,'HDFC Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (21,'ICICI Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (22,'IDBI Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (23,'IDFC FIRST Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (24,'IndusInd Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (25,'Jammu & Kashmir Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (26,'Karnataka Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (27,'Karur Vysya Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (28,'Kotak Mahindra Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (29,'Nainital Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (30,'RBL Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (31,'South Indian Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (32,'Tamilnad Mercantile Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (33,'YES Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (34,'AU Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (35,'Capital Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (36,'ESAF Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (37,'Equitas Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (38,'Fincare Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (39,'Jana Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (40,'North East Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (41,'Shivalik Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (42,'Suryoday Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (43,'Ujjivan Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (44,'Unity Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (45,'Utkarsh Small Finance Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (46,'Airtel Payments Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (47,'Fino Payments Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (48,'India Post Payments Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (49,'Jio Payments Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (50,'NSDL Payments Bank',1,'2026-07-10 15:56:05');
INSERT INTO `banks` (`id`, `name`, `is_active`, `created_at`) VALUES (51,'Paytm Payments Bank',1,'2026-07-10 15:56:05');
/*!40000 ALTER TABLE `banks` ENABLE KEYS */;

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
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (10,'payment-manage','Manage Payments','Manage Payments - Verify User purchse payemts, verify and release user bonus','2025-07-28 10:21:04','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (11,'user_ranks','User Rank Management','Manage User Rank - Create / Upgrade user Rank','2025-07-28 10:21:04','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (12,'withdrawal','Withdrawal Management','Manage User Withdrawals','2025-07-28 10:21:04','2025-07-28 10:21:04');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (13,'admin','Admin Tools',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (14,'banner-manage','Banner Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (15,'coupon-manage','Coupons & Credit Notes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (16,'credit_note','Credit Notes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (17,'income-manage','Income Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (18,'project-manage','Project Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (19,'project_ranks','Project Ranks',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (20,'ranks','Ranks & Rewards',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (21,'registry','Registry Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (22,'roi-manage','RoI Codes',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (23,'sale-manage','Sales Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (24,'team-manage','Team Management',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (25,'network','Network Tree',NULL,'2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (26,'project-access','Project Access','Grant or revoke member access to individual projects.','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `modules` (`id`, `name`, `display_name`, `description`, `created_at`, `updated_at`) VALUES (27,'user-lists','Member Lists','Create and maintain reusable lists of members.','2026-08-14 12:15:31','2026-08-14 12:15:31');
/*!40000 ALTER TABLE `modules` ENABLE KEYS */;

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
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,26,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (1,27,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31');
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
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,26,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (4,27,1,1,1,1,'2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (5,8,1,0,0,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (5,10,1,1,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
INSERT INTO `role_permissions` (`role_id`, `module_id`, `can_view`, `can_create`, `can_edit`, `can_delete`, `created_at`, `updated_at`) VALUES (6,2,1,0,1,0,'2025-07-27 16:07:35','2025-08-08 00:11:01');
/*!40000 ALTER TABLE `role_permissions` ENABLE KEYS */;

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

/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (1,'maintenance_mode','false','2025-11-18 22:55:13','2026-01-15 16:14:48');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (2,'app_status','false','2025-11-18 22:55:13','2025-11-18 23:30:51');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (3,'tds_receivable','0.00','2026-03-17 10:27:49','2026-03-17 10:27:49');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (4,'tds_payable','0.00','2026-03-17 10:27:49','2026-03-17 10:27:49');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (5,'gst_deductable','0.00','2026-03-17 10:27:49','2026-03-17 10:27:49');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (6,'purchase_with_pending_payment','0','2026-05-16 15:56:59','2026-05-16 15:56:59');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (7,'broker_registration_fee','5100','2026-05-28 14:58:28','2026-05-28 14:58:28');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (9,'company_broker_enabled','false','2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (10,'commission_gst_mode','inclusive','2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (11,'tds_commission_section','194H','2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (12,'tds_no_pan_rate','20','2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (13,'referral_share_enabled','true','2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (14,'refund_document_upload_days','30','2026-07-10 15:56:05','2026-07-10 15:56:05');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (15,'registry_chart_enabled','true','2026-07-10 21:33:06','2026-07-10 21:33:06');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (16,'company_account_user_id','1','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (17,'commission_refundable_cap_percent','14.5','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (18,'penalty_enabled','1','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (19,'penalty_rate_percent','1.00','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (20,'penalty_gst_percent','18.00','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (21,'penalty_grace_days','0','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (23,'whatsapp_enabled','0','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (24,'whatsapp_provider','ttbs','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (25,'whatsapp_api_url','https://wb.omni.tatatelebusiness.com','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (26,'whatsapp_api_token','','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (27,'whatsapp_phone_number_id','','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (28,'whatsapp_business_account_id','','2026-08-14 12:15:31','2026-08-14 12:15:31');
INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES (29,'whatsapp_timeout_seconds','15','2026-08-14 12:15:31','2026-08-14 12:15:31');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;

/*!40000 ALTER TABLE `projects` DISABLE KEYS */;
INSERT INTO `projects` (`id`, `is_processing_payment`, `project_name`, `khasra_number`, `project_size_unit`, `project_size`, `total_units`, `units_sold`, `resale_units`, `unit_base_price`, `min_withdrawal_value`, `project_base_percent`, `price_increase_unit`, `price_increase_value`, `price_increase_threshold`, `project_address`, `city`, `state`, `pin_code`, `country`, `description`, `location`, `map`, `project_images`, `created_at`, `updated_at`, `project_type`, `status`, `status_locked`, `status_note`, `status_changed_at`, `list_unit_price`, `launch_discount_per_unit`, `access_mode`) VALUES (1,0,'HYBRID FARMING',NULL,'Sq. Meters',90000.00,90000,44,0,110000.00,500,18.50,'amount',0.50,500,'GSIPL, Village Jainpuwas, NH-8 highway','BEHROR','RAJASTHAN','301701','IN','HYBRID FARMING - HYBRID MUSHROOM FARMING','https://maps.app.goo.gl/H2CEu3rBfBZEmrDt7','<iframe src=\"https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3132.3717167375057!2d76.25768059066448!3d27.82278564503875!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x396d4fc4983fa90d%3A0x9790f61bffdfcf98!2sNikunj%20Residency%20II%2C%20Nikunj%20City%2C%20Sotanala%20Industrial%20Area%2C%20NH8!5e1!3m2!1sen!2sin!4v1772645132878!5m2!1sen!2sin\" width=\"600\" height=\"450\" style=\"border:0;\" allowfullscreen=\"\" loading=\"lazy\" referrerpolicy=\"no-referrer-when-downgrade\"></iframe>','[\"https:\\/\\/gsiplgroup.com\\/uploads\\/projects\\/1772948182_0d0fe304b475cd13e9fe.jpg\",\"https:\\/\\/gsiplgroup.com\\/uploads\\/projects\\/1772948182_19c38156d3938e435fcc.jpg\"]','2025-08-23 13:20:57','2026-08-14 12:15:30','unit','active',0,NULL,NULL,NULL,0.00,'all');
/*!40000 ALTER TABLE `projects` ENABLE KEYS */;

/*!40000 ALTER TABLE `project_pricing_tiers` DISABLE KEYS */;
INSERT INTO `project_pricing_tiers` (`id`, `project_id`, `tier_name`, `start_unit`, `end_unit`, `increase_value`, `increase_type`, `increase_step`, `created_at`) VALUES (19,1,NULL,1,1000,0.0000,'percentage',1000,'2026-06-16 17:46:28');
INSERT INTO `project_pricing_tiers` (`id`, `project_id`, `tier_name`, `start_unit`, `end_unit`, `increase_value`, `increase_type`, `increase_step`, `created_at`) VALUES (20,1,NULL,1001,2000,0.4550,'percentage',1000,'2026-06-16 17:46:28');
INSERT INTO `project_pricing_tiers` (`id`, `project_id`, `tier_name`, `start_unit`, `end_unit`, `increase_value`, `increase_type`, `increase_step`, `created_at`) VALUES (21,1,NULL,2001,90000,0.7500,'percentage',1000,'2026-06-16 17:46:28');
/*!40000 ALTER TABLE `project_pricing_tiers` ENABLE KEYS */;

/*!40000 ALTER TABLE `project_khasra_details` DISABLE KEYS */;
INSERT INTO `project_khasra_details` (`id`, `project_id`, `khasra_no`, `total_units`, `units_sold`, `created_at`) VALUES (3,1,'748',2593,42,'2026-06-16 17:46:28');
/*!40000 ALTER TABLE `project_khasra_details` ENABLE KEYS */;

/*!40000 ALTER TABLE `registry_available_dates` DISABLE KEYS */;
INSERT INTO `registry_available_dates` (`id`, `available_date`, `is_available`, `process_name`, `created_at`, `updated_at`, `time_slots`, `project_id`) VALUES (2,'2026-02-19',1,'Land Registry','2026-02-10 20:11:41','2026-08-14 12:15:31',NULL,1);
INSERT INTO `registry_available_dates` (`id`, `available_date`, `is_available`, `process_name`, `created_at`, `updated_at`, `time_slots`, `project_id`) VALUES (3,'2026-03-03',1,'Land Registry','2026-02-28 23:16:11','2026-08-14 12:15:31','[\"10:00\"]',1);
INSERT INTO `registry_available_dates` (`id`, `available_date`, `is_available`, `process_name`, `created_at`, `updated_at`, `time_slots`, `project_id`) VALUES (4,'2026-03-13',1,'Land Registry','2026-02-28 23:16:27','2026-08-14 12:15:31','[\"10:00\",\"12:00\"]',1);
/*!40000 ALTER TABLE `registry_available_dates` ENABLE KEYS */;

/*!40000 ALTER TABLE `company_settings` DISABLE KEYS */;
INSERT INTO `company_settings` (`id`, `company_name`, `cin_no`, `gst_no`, `updated_at`, `state_code`) VALUES (1,'GRAND SAPPHIRE INFRATECH PVT LTD','U70200DL2009PTC192882','06AADCG5133A1Z9','2026-05-31 13:19:59',NULL);
/*!40000 ALTER TABLE `company_settings` ENABLE KEYS */;

/*!40000 ALTER TABLE `company_addresses` DISABLE KEYS */;
INSERT INTO `company_addresses` (`id`, `company_id`, `branch_name`, `address_type`, `address`, `city`, `state`, `zip_code`, `created_at`, `updated_at`) VALUES (1,1,'Headquarters','Registered Address','Plot No 70, 1st Floor, SEctor 37, Phase VI','Gurgaon','HR','122002','2026-05-19 23:04:34','2026-05-19 23:05:45');
/*!40000 ALTER TABLE `company_addresses` ENABLE KEYS */;

/*!40000 ALTER TABLE `roi_codes` DISABLE KEYS */;
INSERT INTO `roi_codes` (`id`, `code`, `roi_percent`, `multiplier_part`, `multiplier_90day`, `multiplier_emi`, `is_active`, `expires_at`, `usage_limit`, `times_used`, `min_units`, `description`, `created_at`, `updated_at`, `project_id`) VALUES (1,'ROI12',12.00,1.0000,1.0000,0.6667,0,NULL,0,0,5,'Premium Investor Tier - 12% RoI','2026-04-16 16:29:43','2026-08-03 15:47:15',1);
INSERT INTO `roi_codes` (`id`, `code`, `roi_percent`, `multiplier_part`, `multiplier_90day`, `multiplier_emi`, `is_active`, `expires_at`, `usage_limit`, `times_used`, `min_units`, `description`, `created_at`, `updated_at`, `project_id`) VALUES (2,'ROI18',18.00,1.0000,1.0000,0.6667,0,NULL,0,0,5,'Premium Investor Tier - 18% RoI','2026-05-13 16:09:54','2026-08-03 15:47:13',1);
INSERT INTO `roi_codes` (`id`, `code`, `roi_percent`, `multiplier_part`, `multiplier_90day`, `multiplier_emi`, `is_active`, `expires_at`, `usage_limit`, `times_used`, `min_units`, `description`, `created_at`, `updated_at`, `project_id`) VALUES (3,'ROI27',27.00,1.0000,1.0000,0.6667,1,'2027-03-31 16:47:00',0,0,10,'10 Unit','2026-05-13 16:47:02','2026-05-14 16:48:27',1);
INSERT INTO `roi_codes` (`id`, `code`, `roi_percent`, `multiplier_part`, `multiplier_90day`, `multiplier_emi`, `is_active`, `expires_at`, `usage_limit`, `times_used`, `min_units`, `description`, `created_at`, `updated_at`, `project_id`) VALUES (4,'SPD',20.00,1.0000,1.0000,0.6667,0,NULL,0,0,1,'Single Unit','2026-05-29 14:31:25','2026-08-03 15:47:04',1);
INSERT INTO `roi_codes` (`id`, `code`, `roi_percent`, `multiplier_part`, `multiplier_90day`, `multiplier_emi`, `is_active`, `expires_at`, `usage_limit`, `times_used`, `min_units`, `description`, `created_at`, `updated_at`, `project_id`) VALUES (5,'ROI21',21.00,1.0000,1.0000,0.6667,1,'2027-07-31 15:47:00',0,0,5,'Discount','2026-08-03 15:48:45','2026-08-03 15:48:45',1);
/*!40000 ALTER TABLE `roi_codes` ENABLE KEYS */;


-- ═══ 4. ADMIN ACCOUNT ════════════════════════════════════════════════════════
--
--  id 1 specifically: settings.company_account_user_id is '1' and the
--  commission chain credits the company's own account by that id. A staging
--  database whose admin is id 7 would behave differently from production for
--  reasons nobody would think to look for.
--
--  bcrypt of 'StagingAdmin@2026!' at cost 12, matching
--  UserModel::hashPassword() (password_hash with PASSWORD_DEFAULT). Change the
--  password from the UI after first login; do not edit the hash here.
--
--  ── EVERY COLUMN BELOW IS LOAD-BEARING FOR LOGIN ──────────────────────────
--  The column defaults produce an account that cannot sign in ANYWHERE, and
--  neither portal says why in a way that points at the database:
--
--    user_kind   Must be 'staff'. AuthController::adminAuthenticate() computes
--                $isStaff from user_kind='staff' OR verified IN (4,8,9,10) and
--                rejects everyone else with "This login is for administrators
--                only." The column defaults to 'member'.
--    email_conf  Must be 1. Both authenticate() and adminAuthenticate() check
--                it before anything else; the default 0 bounces the member
--                login to /verification/required and the admin login to
--                "Please verify your email address first." There is no
--                verification mail to click on a fresh database.
--    verified    4 — the legacy back-office code, matching production's admin.
--                Belt and braces alongside user_kind, since $isStaff accepts
--                either.
--    role_id     1 (Admin), which is what the RBAC checks resolve against.
--    rank_id     21, as in production. authenticate() will assign a rank to an
--                Admin that has none, but starting correct beats relying on a
--                repair path.
--
--  Log in at /admin/login — NOT /login. The two portals are deliberately
--  separate and the member login bounces staff accounts to the admin one.

--  ref_code is a 16-DIGIT NUMERIC string, not a readable label. Sponsor codes
--  are sliced positionally (substr($s, 0, -2)) and matched against ref_code, so
--  the shape has to be the real one even though nothing parses the digits.

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`,
                     `role_id`, `mobile`, `last_ip`, `ref_code`, `sponsor_id`,
                     `status`, `kyc_status`, `user_kind`, `verified`,
                     `email_conf`, `profile_upd`, `rank_id`, `broker_investor`,
                     `entity_type`)
VALUES (1, 'Staging', 'Admin', 'admin@staging.local',
        '$2y$12$Zsu2Ao5r6tYc3ZoaHKMD2ump1L9N/cEftJ9Uqz6/RSlAqmHkbDFom',
        1, '9000000000', '127.0.0.1', '1000000000000001', NULL,
        'active', 'not_started', 'staff', 4,
        1, 1, 21, 'Broker',
        'Individual');


-- ═══ 4b. ROOT BROKER — THE ACCOUNT THAT STARTS THE CHAIN ═════════════════════
--
--  Registration is referral-only: register() rejects a request with no ?ref=
--  outright, so without this row there is no way to create a member at all. The
--  admin cannot fill the gap — it is a staff account on the other portal, and a
--  chain rooted at the admin is not the shape production has.
--
--  Production's user 2 is exactly this: a Broker at verified=3, sponsored by
--  the admin, with every other member descending from it. Same structure here.
--
--  ── WHY verified = 3 ──────────────────────────────────────────────────────
--  3 is the established-member state. It is what 37 of production's brokers
--  carry, and it is the threshold the code tests against, twice:
--
--    * authenticate() builds the referral URL only when verified > 2 and != 5.
--      At 0 or 2 this account would log in but have NO referral link to share,
--      which is the entire reason it exists.
--    * CheckoutController treats verified < 3 as 'provisional' and gates the
--      purchase path on it.
--
--  The column comment in the schema lists 0,1,2,4,5,6,7,8,9 and omits 3 — the
--  comment is stale, not the data. Trust the 53 production rows sitting at 3.
--
--  ── THE REST ──────────────────────────────────────────────────────────────
--  role_id 3 is 'User', the role every registration assigns. user_kind stays
--  'member' so the member portal admits it and the admin portal refuses it.
--  rank_id 21 is what RankModel::getLowestRank() returns (lowest rank_value,
--  3.00) — the same rank a real registration would hand out.
--
--  aadhar and pancard are left NULL deliberately: the migration puts UNIQUE
--  indexes on both, and UNIQUE permits many NULLs but only one empty string, so
--  seeding '' here would make the NEXT member impossible to create.

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`,
                     `role_id`, `mobile`, `last_ip`, `ref_code`, `sponsor_id`,
                     `status`, `kyc_status`, `user_kind`, `verified`,
                     `email_conf`, `profile_upd`, `rank_id`, `broker_investor`,
                     `entity_type`, `whatsapp_allow`)
VALUES (2, 'Staging', 'Broker', 'broker@staging.local',
        '$2y$12$Dq.jxGUOQpxJ8nJ0i0EGg.M/MFb9pIAO0KY9sc46azwC3pymnnaVe',
        3, '9000000001', '127.0.0.1', '2000000000000002', '1000000000000001',
        'active', 'not_started', 'member', 3,
        1, 1, 21, 'Broker',
        'Individual', 1);


-- ═══ 5. COUNTER CONSISTENCY ══════════════════════════════════════════════════
--
--  projects.units_sold came across as 44 — the real figure from production —
--  but a fresh database has no payments and no sales behind it. Left alone, the
--  project page would report 44 units sold against zero records, and the first
--  person to reconcile the two would be chasing a discrepancy that was seeded
--  deliberately.
--
--  The same reasoning applies to resale_units and to the ROI code usage
--  counters: a count is only meaningful next to the rows it counts.

UPDATE `projects` SET `units_sold` = 0, `resale_units` = 0;
UPDATE `roi_codes` SET `times_used` = 0;

--  Messaging stays off in a fresh install for the same reason it does in the
--  production migration: nothing should start sending because a script ran.
UPDATE `settings` SET `value` = '0' WHERE `key` = 'whatsapp_enabled';
--  Any token that came along with the reference dump is not wanted here. The
--  live one belongs in .env — settings.value is VARCHAR(255) and the TTBS JWT
--  is 847 characters, so storing it here truncates it and every send 401s.
UPDATE `settings` SET `value` = '' WHERE `key` = 'whatsapp_api_token';


-- ═══ 6. VERIFY ═══════════════════════════════════════════════════════════════

SET FOREIGN_KEY_CHECKS = 1;
SET TIME_ZONE = @OLD_TIME_ZONE;

SELECT 'tables' AS check_, COUNT(*) AS found, 60 AS expected
  FROM information_schema.tables WHERE table_schema = DATABASE();

SELECT 'reference data' AS check_,
       (SELECT COUNT(*) FROM `roles`)            AS roles,
       (SELECT COUNT(*) FROM `modules`)          AS modules,
       (SELECT COUNT(*) FROM `role_permissions`) AS perms,
       (SELECT COUNT(*) FROM `ranks`)            AS ranks,
       (SELECT COUNT(*) FROM `banks`)            AS banks,
       (SELECT COUNT(*) FROM `settings`)         AS settings;

-- Reproduces the actual gates in AuthController::adminAuthenticate(), so a
-- broken admin row is caught here rather than at a login screen that only says
-- "This login is for administrators only."
SELECT 'admin can sign in' AS check_, `email`,
       CONCAT_WS(' | ',
         IF(`role_id` = 1, 'role ok', 'WRONG ROLE'),
         IF(`user_kind` = 'staff' OR `verified` IN (4,8,9,10), 'staff ok', 'NOT STAFF — admin login will refuse'),
         IF(`email_conf` = 1, 'email ok', 'email_conf=0 — both logins will refuse'),
         IF(`status` = 'active', 'active', 'INACTIVE')
       ) AS result,
       '/admin/login' AS use_this_url
  FROM `users` WHERE `id` = 1;

-- Reproduces authenticate()'s gates for the member portal, plus the two
-- conditions that decide whether this account has a referral link at all.
SELECT 'broker can sign in' AS check_, `email`,
       CONCAT_WS(' | ',
         IF(`role_id` = 3, 'role ok', 'WRONG ROLE'),
         IF(`user_kind` = 'member' AND `verified` NOT IN (4,8,9,10), 'member ok', 'NOT A MEMBER — member login will bounce it'),
         IF(`email_conf` = 1, 'email ok', 'email_conf=0 — login will refuse'),
         IF(`verified` > 2 AND `verified` <> 5, 'has referral link', 'NO REFERRAL LINK — verified must be > 2'),
         IF(`ref_code` IS NOT NULL AND `sponsor_id` IS NOT NULL, 'chain ok', 'ERROR A01 at login — ref_code/sponsor_id missing')
       ) AS result
  FROM `users` WHERE `id` = 2;

-- The link to actually paste into a browser. 18 characters: 16-digit code + the
-- two-letter type suffix.
SELECT 'referral links' AS check_,
       CONCAT('register?ref=', `ref_code`, 'br') AS sign_up_a_broker,
       CONCAT('register?ref=', `ref_code`, 'in') AS sign_up_an_investor,
       IF(LENGTH(`ref_code`) = 16, 'length ok', 'REF CODE MUST BE 16 CHARS') AS check_length
  FROM `users` WHERE `id` = 2;

-- The sponsor chain has to resolve: registerref() stores sponsor_id, and the
-- commission engine walks upline by matching it against ref_code.
SELECT 'sponsor chain' AS check_,
       (SELECT COUNT(*) FROM `users` s WHERE s.`ref_code` = u.`sponsor_id`) AS sponsor_resolves,
       IF((SELECT COUNT(*) FROM `users` s WHERE s.`ref_code` = u.`sponsor_id`) = 1,
          'broker -> admin, ok', 'BROKEN — sponsor_id matches no ref_code') AS result
  FROM `users` u WHERE u.`id` = 2;

-- Must all be zero. A non-zero count here means member or transactional data
-- came along with the reference dump. The 2 seeded accounts are excluded.
SELECT 'no member data' AS check_,
       (SELECT COUNT(*) FROM `users`) - 2        AS members,
       (SELECT COUNT(*) FROM `payments`)         AS payments,
       (SELECT COUNT(*) FROM `incomes`)          AS incomes,
       (SELECT COUNT(*) FROM `coupons`)          AS coupons,
       (SELECT COUNT(*) FROM `notifications`)    AS notifications,
       (SELECT COUNT(*) FROM `activity_logs`)    AS activity_logs;

SELECT 'project' AS check_, `project_name`, `total_units`, `units_sold`,
       `access_mode`, `status` FROM `projects`;

SELECT 'whatsapp' AS check_,
       IFNULL((SELECT `value` FROM `settings` WHERE `key`='whatsapp_enabled'),'?') AS enabled,
       IF(IFNULL((SELECT `value` FROM `settings` WHERE `key`='whatsapp_api_token'),'')='',
          'no token — correct, it belongs in .env', 'TOKEN PRESENT — remove it') AS token;

SELECT CONCAT('Fresh staging install finished at ', NOW()) AS install_end,
       'Log in as admin@staging.local and CHANGE THE PASSWORD' AS next_step;
