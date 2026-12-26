#!/usr/bin/env python3
"""
Assemble app/Database/staging_fresh_install.sql from a database that is already
at the current schema (production + every migration).

Usage:  python3 build_staging_install.py <source-db> <output-path>
"""
import re
import subprocess
import sys
from datetime import date

SRC = sys.argv[1] if len(sys.argv) > 1 else "stagetest"
OUT = sys.argv[2] if len(sys.argv) > 2 else "app/Database/staging_fresh_install.sql"

# Production cruft that must not follow us into a fresh database.
SKIP_TABLES = [
    "activity_logs_archive_20260805",
    "incomes_bkp_20260703_233359",
    "users_ti_bkp_20260703_233359",
]

# Reference data the application needs in order to function at all. Everything
# else is member or transactional data and is deliberately left empty.
SEED_TABLES = [
    "banks", "modules", "roles", "role_permissions", "ranks", "settings",
    "projects", "project_pricing_tiers", "project_khasra_details",
    "registry_available_dates", "company_settings", "company_addresses",
    "roi_codes",
]

# Documented staging accounts. Plaintext lives in the file header on purpose —
# see the warning there.
ADMIN_HASH = "$2y$12$Zsu2Ao5r6tYc3ZoaHKMD2ump1L9N/cEftJ9Uqz6/RSlAqmHkbDFom"
BROKER_HASH = "$2y$12$Dq.jxGUOQpxJ8nJ0i0EGg.M/MFb9pIAO0KY9sc46azwC3pymnnaVe"

# Referral codes: 16 numeric digits, matching what
# AuthController::generateUniqueRandomNumericString(16) produces. The length is
# load-bearing — the registration form slices the sponsor field with
# substr($s, 0, -2) and register() rejects anything that is not 18 characters.
ADMIN_REF = "1000000000000001"
BROKER_REF = "2000000000000002"


def mysqldump(*args):
    return subprocess.run(
        ["mysqldump", "-u", "root", *args],
        capture_output=True, text=True, check=True,
    ).stdout


def schema() -> str:
    args = ["--no-data", "--skip-comments", "--skip-set-charset"]
    args += [f"--ignore-table={SRC}.{t}" for t in SKIP_TABLES]
    sql = mysqldump(*args, SRC)

    # Session wrappers are re-declared once at the top of our file instead.
    sql = re.sub(r"^/\*!\d{5} SET.*?\*/;\s*$", "", sql, flags=re.M)
    # A fresh database starts every sequence at 1.
    sql = re.sub(r"\s*AUTO_INCREMENT=\d+", "", sql)
    # Collapse the blank runs the substitutions leave behind.
    sql = re.sub(r"\n{3,}", "\n\n", sql)
    return sql.strip()


def seed() -> str:
    sql = mysqldump("--no-create-info", "--skip-comments", "--skip-set-charset",
                    "--complete-insert", "--skip-extended-insert",
                    SRC, *SEED_TABLES)
    sql = re.sub(r"^/\*!\d{5} SET.*?\*/;\s*$", "", sql, flags=re.M)
    sql = re.sub(r"^LOCK TABLES.*$|^UNLOCK TABLES;$", "", sql, flags=re.M)
    sql = re.sub(r"\n{3,}", "\n\n", sql)
    return sql.strip()


HEADER = f"""-- ===========================================================================
--  STAGING — FRESH INSTALL
--  Generated {date.today().isoformat()} from the current schema
--  (production structure + every migration through migration_production_CURRENT.sql)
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
--    * All {{TABLE_COUNT}} tables at their current structure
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
--      register?ref={BROKER_REF}br     -> signs up as a Broker
--      register?ref={BROKER_REF}in     -> signs up as an Investor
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
"""

FOOTER_SEED = """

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
        '{ADMIN_HASH}',
        1, '9000000000', '127.0.0.1', '{ADMIN_REF}', NULL,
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
        '{BROKER_HASH}',
        3, '9000000001', '127.0.0.1', '{BROKER_REF}', '{ADMIN_REF}',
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

SELECT 'tables' AS check_, COUNT(*) AS found, {TABLE_COUNT} AS expected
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
       'CHANGE BOTH PASSWORDS, then register the first member with the broker link above' AS next_step;
"""


def main():
    sch = schema()
    table_count = sch.count("CREATE TABLE")

    parts = [
        HEADER.replace("{TABLE_COUNT}", str(table_count))
              .replace("{BROKER_REF}", BROKER_REF),
        sch,
        "\n\n-- ═══ 3. REFERENCE DATA ═══════════════════════════════════════"
        "════════════════\n"
        "--\n"
        "--  Lookup and configuration rows only — the things the application\n"
        "--  cannot run without. No members, no payments, no history.\n"
        "--\n"
        "--  Deliberately NOT seeded: users (bar the admin below), addon_users,\n"
        "--  payments, incomes, coupons, credit_notes, notifications, sales,\n"
        "--  withdrawals, refunds, rank_upgrades, userbank, user_gst,\n"
        "--  activity_logs. Those are what testing is supposed to create.\n",
        seed(),
        FOOTER_SEED.replace("{ADMIN_HASH}", ADMIN_HASH)
                   .replace("{BROKER_HASH}", BROKER_HASH)
                   .replace("{ADMIN_REF}", ADMIN_REF)
                   .replace("{BROKER_REF}", BROKER_REF)
                   .replace("{TABLE_COUNT}", str(table_count)),
    ]

    with open(OUT, "w") as fh:
        fh.write("\n".join(parts).rstrip() + "\n")

    print(f"wrote {OUT}  ({table_count} tables)")


if __name__ == "__main__":
    main()
