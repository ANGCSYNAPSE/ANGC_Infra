# Production Deployment — 2026-08-05

Everything needed to take the current branch to production, in order, with the
checks that matter at each step.

**Migration file:** `app/Database/migration_production_CURRENT.sql`

**Re-verified 2026-08-22** against a fresh production dump (94 users, 106
payments, **327,925** activity-log rows). Run three times: first applies, second
and third change nothing (66 `skip:` lines each). Afterwards the schema is
**identical to what the code expects** — 801 columns, 214 indexes, 14 foreign
keys and all 60 tables match the reference build, compared item by item.

No further migration is needed: production has not drifted since the file was
written, so this one file still takes it all the way.

> **Testing on staging first?** Don't restore production there. Use
> `app/Database/staging_fresh_install.sql` — see [§11](#11-staging).

---

## 0. What is being deployed

| Area | Change |
|---|---|
| **Duplicate payments** | `payments.request_token` + UNIQUE index. A resubmitted purchase or top-up can no longer create a second row, and therefore no longer a second commission set. |
| **Full Payment plan** | Fourth plan: pay in one go or across tranches, within 7 days. ₹91,000 minimum first payment, enforced on all three server paths. |
| **Late-payment penalties** | 1%/day on overdue principal, charged for real. Separate payable — never touches `payments.balance`, so it cannot reach the commission chain. TDS excluded from the base. Admin can waive in part or full. |
| **Per-project settings** | Refund admin cost, refundable cap and the dues block resolve per project with a company-wide fallback. |
| **Project access** | Projects can be private, with named members admitted. Existing projects stay open. |
| **Member lists** | Reusable named sets of members; project access is the first consumer. |
| **Password reset** | Admin generates and emails a password without ever seeing it. |
| **WhatsApp** | Provider layer for TTBS and Meta behind a settings switch, with a per-message send log. Ships **disabled** — see §5.1. |
| **Activity log** | Rotated: 327,925 rows archived, fresh table for new writes. |

---

## 1. Preflight — run these BEFORE touching anything

### 1.1 PHP version

CodeIgniter 4.6 requires **PHP 8.1 or newer** (`composer.json`: `"php": "^8.1"`),
and the code uses `str_contains()` and named arguments, both PHP 8.0+.

```bash
php -v
```

**Stop if this is below 8.1.** The application will not boot, and you will find
out after the database has already been migrated.

### 1.2 The UNIQUE index risk

The migration adds UNIQUE indexes to `users(email)`, `users(mobile)`,
`users(aadhar)`, `users(pancard)` and the four `addon_users` equivalents.

**If any duplicates exist, those statements fail.** They were clean in the
2026-08-22 dump — zero duplicate groups on all eight — but that was a snapshot.
Re-check against live data immediately before deploying:

```sql
SELECT 'users.email' AS col, COUNT(*) AS dup_groups FROM (SELECT email FROM users WHERE email IS NOT NULL AND email <> '' GROUP BY email HAVING COUNT(*)>1) x
UNION ALL SELECT 'users.mobile',  COUNT(*) FROM (SELECT mobile  FROM users WHERE mobile  IS NOT NULL AND mobile  <> '' GROUP BY mobile  HAVING COUNT(*)>1) x
UNION ALL SELECT 'users.aadhar',  COUNT(*) FROM (SELECT aadhar  FROM users WHERE aadhar  IS NOT NULL AND aadhar  <> '' GROUP BY aadhar  HAVING COUNT(*)>1) x
UNION ALL SELECT 'users.pancard', COUNT(*) FROM (SELECT pancard FROM users WHERE pancard IS NOT NULL AND pancard <> '' GROUP BY pancard HAVING COUNT(*)>1) x
UNION ALL SELECT 'addon.email',   COUNT(*) FROM (SELECT email   FROM addon_users WHERE email   IS NOT NULL AND email   <> '' GROUP BY email   HAVING COUNT(*)>1) x
UNION ALL SELECT 'addon.mobile',  COUNT(*) FROM (SELECT mobile  FROM addon_users WHERE mobile  IS NOT NULL AND mobile  <> '' GROUP BY mobile  HAVING COUNT(*)>1) x
UNION ALL SELECT 'addon.aadhar',  COUNT(*) FROM (SELECT aadhar  FROM addon_users WHERE aadhar  IS NOT NULL AND aadhar  <> '' GROUP BY aadhar  HAVING COUNT(*)>1) x
UNION ALL SELECT 'addon.pancard', COUNT(*) FROM (SELECT pancard FROM addon_users WHERE pancard IS NOT NULL AND pancard <> '' GROUP BY pancard HAVING COUNT(*)>1) x;
```

Every row must read `0`. If any does not, resolve the duplicates first — the
migration cannot decide which record is real.

### 1.3 Disk space

`activity_logs` is archived by **renaming**, not copying, so no extra space is
needed for that. But take the backup first and confirm there is room for it.

```bash
df -h
du -sh /path/to/mysql/data
```

### 1.4 Confirm the mailer works

The password-reset feature emails the password and **abandons the reset if the
send fails** (deliberately — see §7). Verify SMTP settings are live, or the
first admin to use it will get a confusing refusal.

Note that "the send succeeded" is not the same as "a message was transmitted" —
see §5.0. `php spark email:diagnose` distinguishes the two.

---

## 2. Backup — not optional

```bash
mysqldump -u USER -p --single-transaction --routines --triggers DBNAME \
  > backup_pre_migration_$(date +%Y%m%d_%H%M%S).sql

ls -lh backup_pre_migration_*.sql       # confirm it is not 0 bytes
tail -5 backup_pre_migration_*.sql      # must end with "Dump completed"
```

A truncated dump looks exactly like a good one until you need it. Check both.

**Keep this file off the repo.** `.gitignore` now excludes `prod_*.sql` and
`*_prod_*.sql`; a backup carries member PII — names, emails, mobiles, PAN,
Aadhaar and bank details — and git history is not something you can quietly
clean up later.

---

## 3. Maintenance mode

Either flip **Settings → System → Maintenance mode**, or, if the app is already
down, skip it.

The migration itself is fast (the only large table is renamed, not rewritten),
but the code and the schema must not be mismatched while members are using the
site.

---

## 4. Run the migration

```bash
mysql -u USER -p DBNAME < app/Database/migration_production_CURRENT.sql
```

**Read the output.** It is designed to be read:

- `skip: …` lines are expected on a re-run and mean the guard worked.
- The last block prints eight verification rows. All must match:

```
tables created                     11   expected 11
key columns                         6   expected 6
roi_codes.project_id is NOT NULL   yes — correct
activity_logs                       0 fresh   327925 archived
new permission modules              2   expected 2
penalty settings                    4   expected 4
whatsapp settings                   7   expected 7
whatsapp messaging                 off — correct for a fresh deploy
```

If anything reports `ERROR`, **stop**. Fix the cause and run the whole file
again — it is safe to re-run and will skip what already applied. Do not try to
run "just the rest".

### What the migration does

| § | Action |
|---|---|
| 1 | 11 new tables, created in dependency order (`user_lists` before `user_list_members`) |
| 2 | 42 new columns, each guarded against already existing |
| 3 | `roi_codes.project_id` — added nullable, backfilled to project 1, then tightened to NOT NULL |
| 3b | `projects.access_mode` — added, and **existing projects set to `all`** (see §7) |
| 4 | 18 new indexes, including the eight UNIQUE ones from §1.2 |
| 5 | Backfills: `registry_bookings` and `registry_available_dates` to project 1 |
| 6 | Settings: penalty rates, company account, refundable cap. Removes two dead settings |
| 7 | Permission modules `project-access` and `user-lists`, granted to Admin and Company |
| 8 | `activity_logs` → `activity_logs_archive_20260805`, fresh table created |
| 8b | `whatsapp_messages` send log + seven `whatsapp_*` settings, **messaging off** |
| 9 | Verification queries |

---

## 5. Deploy the code

```bash
git pull            # or upload the files
composer install --no-dev --optimize-autoloader
```

Then clear caches:

```bash
php spark cache:clear
rm -rf writable/cache/*
```

Confirm `.env` has `CI_ENVIRONMENT = production`. In any other setting,
CodeIgniter renders full stack traces on error — which, on the password-reset
path, would print the generated password to the screen.

### 5.0 The mail guard — get this wrong and NO member email is sent

`App\Libraries\GuardedEmail` replaces the mailer whenever `CI_ENVIRONMENT` is
**not** `production`. Off production it discards every message and **returns
success**:

```php
log_message('warning', '[MailGuard] SUPPRESSED email to ' . ...);
return true;
```

That is deliberate — staging holds real member addresses beside live SMTP
credentials, so an unguarded password-reset reaches a real person. But it means
a production box deployed with the wrong `CI_ENVIRONMENT` silently drops
**every** verification link, password reset and payment acknowledgement, while
logging each one as "Email Sent". Nothing appears at the provider, because
nothing is transmitted.

This is not hypothetical: it cost a full debugging session on staging, where the
configuration read perfectly and the SMTP login succeeded the whole time.

```bash
php spark email:diagnose
```

The first panel must read **"Production — guard inert, mail goes to real
recipients."** Anything else and member mail is being thrown away. The same
report is at **Settings → Email → Run Diagnostics** for hosts with no shell,
along with a **Send test message** button that reports whether a message was
actually transmitted, and the provider's queued id if it was.

On staging there are three ways to let mail out, in increasing order of reach:

```dotenv
email.testAllowlist  = you@example.com          # only these are delivered
email.testRedirectTo = devinbox@example.com     # everything, to one inbox
email.guardDisabled  = true                     # guard off: real recipients
```

`testRedirectTo` is usually the best choice: any address can be registered and
the mail still arrives, subject-prefixed with the intended recipient, and it
cannot reach a real member no matter what is in the database.

`guardDisabled` turns the guard off entirely. Safe on a database of synthetic
accounts — which is what `staging_fresh_install.sql` produces. **Not safe on a
restored copy of production**, where one registration sweep or password reset
would mail 91 real members from a test box. If you restore a production dump to
staging, unset it first.

None of these have any effect on production, where the guard is inert already.

### 5.0.1 The lockout this caused, and why it cannot recur

The guard used to return `true` for mail it discarded, so callers believed a
send had happened. `PasswordResetService` emails the new password **before**
saving it, precisely so a mail failure leaves the old one working — a password
nobody can be told is a permanent lockout, the admin included, by design. The
false success walked it straight into that: password changed, email binned,
account unreachable.

`GuardedEmail` now returns `false` when it suppresses. A reset to a blocked
address changes nothing and tells the admin *"the password was NOT changed and
the member can still sign in as before."*

### 5.1 WhatsApp — the token goes in `.env`, not the database

Messaging arrives **disabled** and should stay that way until a test send is
confirmed on the target environment. To enable it:

```dotenv
# .env — NOT the settings table
whatsapp.ttbs.token = <the JWT from TTBS>
```

**Do not paste the token into Settings → Integrations.** `settings.value` is
`VARCHAR(255)` and the TTBS JWT is **847 characters**: MySQL truncates it
without complaint, and every send then fails with a `401` that reads like a
revoked credential rather than a mangled one. This cost real debugging time
once already. The provider reads `.env` first and deliberately ignores any
stored value long enough to be a truncated token.

Then flip **Settings → Integrations → Enable WhatsApp integration** and pick the
provider. TTBS is verified live; the Meta path is written but **has never been
run against a real account** — treat it as untested.

The current TTBS token **expires 3 November 2026.** Nothing warns about this; it
will simply start returning 401 on that date.

---

## 6. Cron

Production currently runs six jobs. **One needs changing, one needs adding, the
other five are correct as they are.**

### 6.1 The change — a collision at 00:00 and 12:00

```
0 * * * *      spark teamtotal:run    ->  00:00, 01:00 ... 23:00
0 0,12 * * *   spark daily:tasks      ->  00:00, 12:00
```

`daily:tasks` **calls `teamtotal:run` itself**, then `rank:auto-upgrade`. So at
00:00 and 12:00 two team-total runs execute concurrently, both `REPLACE`-ing
into `user_project_totals` — and `rank:auto-upgrade` then reads that same table
to decide promotions, potentially while the other process is still rewriting it.

Rank drives commission percentages, so a wrong read there is a money error
rather than a display glitch. It is also 26 full downline traversals a day where
24 would do.

**Fix: make the hourly job skip the two hours `daily:tasks` already covers.**

Change the time field of the `teamtotal:run` job from:

```
0 * * * *
```

to:

```
0 1-11,13-23 * * *
```

Command and log path stay exactly as they are. No code change. `daily:tasks`
keeps handling 00:00 and 12:00 with the correct ordering built in.

### 6.2 The addition — penalty accrual

Late-payment penalties are new in this release and nothing charges them until
this job exists.

```cron
30 1 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark penalty:accrue >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_penalty.log 2>&1
```

01:30 puts it after the midnight jobs and well before the 09:00 reminder, so a
member sees the accrued figure on their dashboard before being chased about it.

**Run it by hand first.** These are real charges from the first run:

```bash
cd /home/u342814685/domains/gsiplgroup.com/public_html
php spark penalty:accrue --dry-run
```

It prints each sale it would charge and the amount, and writes nothing. Sales
whose entire balance is unpaid TDS are skipped and say so — TDS is owed to the
government, not the company, and accrues nothing.

The job is idempotent: `UNIQUE(sale_id, accrual_date)` means re-running it, or
backfilling a missed day with `--date 2026-08-06`, cannot double-charge.

To stop penalties without touching cron or code, set `penalty_enabled` to `0`
in `settings`.

### 6.3 The full crontab after tonight

Seven jobs. Only the first line changes and the last is new.

```cron
# Team totals — hourly, EXCEPT 00:00 and 12:00 which daily:tasks covers.
0 1-11,13-23 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark teamtotal:run >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_teamtotal.log 2>&1

# Team totals THEN rank auto-upgrade, in that order. Rank needs fresh totals.
0 0,12 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark daily:tasks >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_dailytasks.log 2>&1

# Clears stranded gateway 'Pending' rows. HTTP-only — there is no spark equivalent.
*/15 * * * * wget -q -O /dev/null "https://gsiplgroup.com/cron/payments/abandonStale?token=YOUR_PAYMENT_CRON_TOKEN" >/dev/null 2>&1

# Past-dated pending registry bookings -> Missed.
15 0 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark registry:mark-missed >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_registry.log 2>&1

# Expires overdue credit notes and blocks the responsible brokers.
20 0 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark notes:expire >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_notes.log 2>&1

# Daily payment-reminder notifications.
0 9 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark notifications:remind >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_notify.log 2>&1

# NEW — late-payment penalties, 1%/day on overdue principal.
30 1 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark penalty:accrue >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_penalty.log 2>&1
```

Keep the existing token in the `abandonStale` line — it is shown here as a
placeholder so this file can be shared without leaking it.

### 6.4 Leave alone

`daily:tasks`, `abandonStale`, `registry:mark-missed`, `notes:expire` and
`notifications:remind` are all correct and all idempotent, so an overlap or a
retry is harmless. No changes to any of them.

**Do NOT schedule `income:distribute-lifetime`.** Lifetime income is permanently
discontinued and the command is disabled — if a stale entry for it exists,
delete it.

## 7. Things that will surprise you

**Existing projects stay open to everyone.** `projects.access_mode` defaults to
`selected` (private) so that *new* projects are closed until opened. But
`ADD COLUMN` fills existing rows with that default too — which would have hidden
HYBRID FARMIN from all 91 members. Section 3b explicitly sets existing projects
to `all`, and only on the run that creates the column, so a project created
later and left private is not flung open by a re-run.

**Opening a project is one-way.** `selected → all` is allowed; `all → selected`
is refused by the application. To stop sales on an open project, set its
**status** to disabled — existing buyers keep their records and can still pay off
balances.

**Password resets email first, then save.** If the mail fails the password is
NOT changed. This looks like the wrong order and is deliberate: saving first and
failing to send locks the member out of an account whose password nobody —
including the admin — can recover.

**Penalties never touch `payments.balance`.** They are a separate payable
specifically so they cannot reach `calculatePassUpBonus()`, which pays the upline
a percentage of `amount_paid`. A sponsor must not earn commission on a
downline's late fee.

**Credit notes stay project-independent.** `coupons.project_id` is added but
deliberately left NULL. A note is restricted to a member, not a project. Do not
"fix" this by backfilling it.

**MariaDB vs MySQL.** Production is MariaDB 11.8; staging and development are
MySQL 8.4. A dump taken from production **will not restore** onto MySQL without
rewriting the collation:

```bash
sed 's/utf8mb4_uca1400_ai_ci/utf8mb4_general_ci/g' prod_dump.sql > prod_local.sql
```

The migration itself is written to run on both.

---

## 8. Post-deploy verification

Work through these in the browser as an admin.

- [ ] Site loads; sign in as admin
- [ ] **Settings → Application** renders. Toggles show as switches; flipping
      Maintenance mode prompts with the app's dialog, not a browser popup
- [ ] **Settings → Money & purchase rules** shows a project selector; switching
      project updates in place without jumping to the top of the page
- [ ] **Projects → Project Access** lists projects; HYBRID FARMIN reads
      **Open to all**
- [ ] **Users → Member Lists** loads; create a list, add a member by typing a
      partial name (results appear as you type), delete the list
- [ ] **Payments → Penalties** loads (empty until the first accrual)
- [ ] A member dashboard shows the pending-payment widget correctly
- [ ] Purchase page lists HYBRID FARMIN and the plan tabs include **Full Payment**
- [ ] Activity log is short and readable — old rows are in the archive

Then from the shell:

```bash
php spark penalty:accrue --dry-run     # reports, writes nothing
php spark teamtotal:run                # then confirm exactly ONE new log row
```

Then confirm the cron change took, by listing the jobs again:

- The `teamtotal:run` line reads `0 1-11,13-23 * * *`, not `0 * * * *`
- A `penalty:accrue` line exists at `30 1 * * *`
- There is no `income:distribute-lifetime` line

At the next 00:00 or 12:00, check that only `daily:tasks` ran:

```bash
tail -20 writable/logs/cron_teamtotal.log    # should have no 00:00 entry
tail -40 writable/logs/cron_dailytasks.log   # should show both steps
```

```sql
SELECT COUNT(*) FROM activity_logs;    -- small
SELECT COUNT(*) FROM activity_logs_archive_20260805;   -- 327925
```

---

## 9. Rollback

**Code:** `git checkout <previous-tag>` and `composer install`.

**Database:** restore the backup from §2.

```bash
mysql -u USER -p DBNAME < backup_pre_migration_TIMESTAMP.sql
```

There is no partial rollback. The migration adds tables and columns without
dropping anything, so the *old code* runs fine against the *new schema* — the
extra columns are simply unused. **If you need to roll back the code only, you
can usually leave the database migrated.** The exceptions:

- `roi_codes.project_id` is NOT NULL. Old code inserting an ROI code without it
  will fail. If you roll the code back and need to create ROI codes, either give
  the column a default of 1 or restore the backup.
- `activity_logs` has been rotated. Old code writes to the fresh table happily;
  the history is in the archive.

To undo the log rotation specifically:

```sql
DROP TABLE `activity_logs`;
RENAME TABLE `activity_logs_archive_20260805` TO `activity_logs`;
```

---

## 10. After a settled week

- [ ] Confirm `activity_logs` is growing slowly (single-digit rows per hour)
- [ ] Review the first penalty accruals for anything unexpected
- [ ] Once satisfied, `DROP TABLE activity_logs_archive_20260805` — or keep it,
      it costs only disk
- [ ] Consider `zend.exception_ignore_args=1` in php.ini. PHP records function
      arguments in stack traces; this keeps secrets out of them everywhere, not
      just where the code defends against it

---

## 11. Staging

Staging gets a **fresh database**, not a copy of production.

**File:** `app/Database/staging_fresh_install.sql`

```bash
mysql -u USER -p -e "CREATE DATABASE stdb CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci"
mysql -u USER -p stdb < app/Database/staging_fresh_install.sql
```

The database must be empty; the script refuses to run otherwise, so pointing it
at production by accident cannot overwrite anything.

### Why not restore production onto staging

A production restore puts 91 real members — names, emails, mobiles, PAN,
Aadhaar, bank details — onto a server that answers to the public internet. The
fresh install contains no personal data at all, and it starts testing from a
known state instead of a year of accumulated history whose oddities are
indistinguishable from new bugs.

It also proves the schema stands on its own rather than only being reachable by
patching one particular older database. Verified: the fresh build produces
**identical structure** to the migration path — 801 columns, 214 indexes and
every foreign key match, compared column by column.

### What you get

| | |
|---|---|
| Tables | All 60, current structure |
| Reference data | banks, roles, modules, permissions, ranks, settings, HYBRID FARMIN with pricing tiers, ROI codes |
| Accounts | An admin, and the root broker that starts the referral chain |
| History | None — no payments, incomes, commissions or logs |

### Signing in

```
ADMIN — back office
  url       /admin/login          <- NOT /login
  email     admin@staging.local
  password  StagingAdmin@2026!

BROKER — root member, sponsors everybody else
  url       /login
  email     broker@staging.local
  password  StagingBroker@2026!
```

**Change both passwords at first login.** They are in the repository, so they
are not secrets — they are a way in to a working environment.

The two portals are separate: `/login` bounces staff to `/admin/login`, and
`/admin/login` refuses members. Each seeded account carries the columns that
gate its own portal — on column defaults alone neither could sign in *anywhere*,
and none of the error messages point at the database.

### Registering the first member

Registration is referral-only. `register()` refuses any request without a
`?ref=`, with *"Direct Registration not allowed!"* — so the admin alone cannot
get a member into the system. That is what the broker is for.

```
register?ref=2000000000000002br     -> signs up as a Broker
register?ref=2000000000000002in     -> signs up as an Investor
```

The parameter is **exactly 18 characters**: a 16-digit referral code plus a
two-letter suffix. The suffix is not decoration — `registerref()` reads it with
`substr($s, -2)` and writes `broker_investor` from it. Anything that is not 18
characters is refused with *"This Registration Link is Invalid!"* before the
form is even shown, which includes the bare 16-digit code on its own.

The broker is seeded at `verified = 3`, the established-member state — 37 of
production's brokers sit there. Below 3 the account still logs in but gets **no
referral link at all** (`authenticate()` builds it only for `verified > 2`), and
`CheckoutController` treats `verified < 3` as provisional.

This mirrors production, where user 1 is the admin, user 2 is the root broker it
sponsors, and every other member descends from that one row.

### Regenerating it

The schema will drift as new migrations land. Rebuild from a database that is
already current:

```bash
python3 app/Database/_staging_install_generator.py <source-db> app/Database/staging_fresh_install.sql
```

The source database should be production-restored-plus-migrated, which is what
makes the output authoritative rather than a hand-maintained guess.

### Before testing on staging

- [ ] Delete `public/diag.php` and `public/diag2.php`. Both are labelled "DELETE
      after use". `diag2.php` forces `CI_ENVIRONMENT=development` and boots the
      real app, so anyone who visits it gets full stack traces
- [ ] `staging.env` currently has `CI_ENVIRONMENT = development` — expected for
      testing, but it means errors render traces. Keep real data off this box

---

## Checklist

Tick as you go. Anything unticked at the end is something to go back for.

### Preflight

- [ ] PHP >= 8.1 confirmed (`php -v`)
- [ ] Duplicate check from §1.2 returns 0 on all eight columns
- [ ] Disk space checked
- [ ] Mailer confirmed working

### Backup

- [ ] `mysqldump` taken; size checked and tail reads "Dump completed"
- [ ] Backup stored outside the repository

### Deploy

- [ ] Maintenance mode ON
- [ ] Migration run; no `ERROR` lines
- [ ] All eight verification rows correct (11 tables, 6 columns, NOT NULL yes, 0/327925, 2 modules, 4 penalty settings, 7 whatsapp settings, messaging off)
- [ ] Code deployed; `composer install --no-dev --optimize-autoloader` run
- [ ] Caches cleared
- [ ] `CI_ENVIRONMENT = production` confirmed in `.env`
- [ ] `php spark email:diagnose` reports **"Production — guard inert"**. Any other
      reading means every member email is being silently discarded (§5.0)
- [ ] Test message sent and received (Settings → Email → Run Diagnostics)
- [ ] WhatsApp token in `.env` (**not** the settings table) if messaging is being enabled

### Cron

- [ ] `teamtotal:run` time changed from `0 * * * *` to `0 1-11,13-23 * * *`
- [ ] `penalty:accrue` added at `30 1 * * *`
- [ ] `income:distribute-lifetime` removed if present
- [ ] `penalty:accrue --dry-run` reviewed before the first live run

### Verify

- [ ] Maintenance mode OFF
- [ ] All §8 browser checks pass
- [ ] `teamtotal:run` writes exactly ONE activity-log row
- [ ] `activity_logs` small; archive holds 327,925
- [ ] After the next 00:00: only `daily:tasks` ran, not both team-total jobs
