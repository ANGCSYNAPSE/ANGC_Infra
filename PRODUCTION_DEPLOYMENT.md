# Production Deployment Guide

CodeIgniter 4 (v4.6.x) web app — real-estate MLM platform (payments, MLM
network/income, KYC, registry, withdrawals, credit notes).

This guide complements the consolidated DB migrations in `app/Database/`. It is a
checklist you can run top-to-bottom for a new production deploy, and a reference
for routine redeploys.

---

## 1. Prerequisites

| Component | Requirement |
|---|---|
| PHP | **8.1+** (`^8.1`), with extensions: `intl`, `mbstring`, `json`, `mysqlnd`, `curl`, `gd`, `fileinfo`, `openssl` |
| Database | MySQL 8.0+ (or MariaDB 10.4+) |
| Web server | Nginx or Apache with URL rewriting |
| Composer | 2.x (for installing PHP dependencies) |
| Outbound HTTPS | Required for Razorpay API + SMTP |

---

## 2. Code deployment

```bash
# On the production server, in the app directory:
git fetch origin
git checkout main            # or the release tag/branch you are deploying
git pull

# Install PHP dependencies WITHOUT dev packages, optimized autoloader:
composer install --no-dev --optimize-autoloader
```

**Document root must be `public/`** — never expose the project root. The app's
front controller is `public/index.php`.

Nginx (illustrative):
```nginx
server {
    server_name your-domain.com;
    root /var/www/task/public;
    index index.php;

    location / { try_files $uri $uri/ /index.php?$query_string; }
    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
    }
}
```

---

## 3. Environment configuration (`.env`)

Copy/create `.env` in the project root and set at minimum:

```ini
CI_ENVIRONMENT = production
app.baseURL = 'https://your-domain.com/'

# Encryption — REQUIRED. Generate once and keep stable (rotating it invalidates
# existing encrypted data / sessions):
#   php spark key:generate
encryption.key    = hex2bin:<generated>
encryption.cipher = AES-256-CTR

# Database
database.default.hostname = 127.0.0.1
database.default.database = <prod_db_name>
database.default.username = <prod_db_user>
database.default.password = <prod_db_password>
database.default.DBDriver = MySQLi
database.default.port     = 3306

# Payment gateway (Razorpay) — LIVE keys
RAZORPAY_KEY_ID        = <live_key_id>
RAZORPAY_KEY_SECRET    = <live_key_secret>
RAZORPAY_WEBHOOK_SECRET= <webhook_secret>
RAZORPAY_API_BASE      = https://api.razorpay.com/v1

# Email (SMTP) — fallback when no DB (Settings → Email) value is set.
# Precedence: DB settings > .env > Config/Email.php defaults. The code no longer
# ships an SMTP password, so email needs creds from EITHER the DB settings page
# OR these .env keys, or it will not send.
email.protocol   = smtp
email.SMTPHost   = smtp.sendgrid.net      # or smtp.zeptomail.in
email.SMTPUser   = apikey
email.SMTPPass   = <smtp_password_or_api_token>
email.SMTPPort   = 587
email.SMTPCrypto = tls
email.fromEmail  = accounts@yourdomain.com
email.fromName   = 'Your Company'

# Cron authentication tokens (long random secrets) — used by HTTP cron endpoints
PAYMENT_CRON_TOKEN         = <long_random_secret>
NOTIFICATION_CRON_TOKEN    = <long_random_secret>
# Minutes a gateway "Pending" row may sit before the stale sweep reconciles it
PAYMENT_PENDING_STALE_MINUTES = 30
```

Notes:
- Set `CI_ENVIRONMENT = production` so detailed errors are hidden.
- SMTP / sender email are managed from **Admin → Settings → Email Settings**
  (stored in the DB). Confirm they are set for the production mailbox.
- Company bank accounts (used by the two-stage payment verification) are managed
  from **Admin → Settings → Company Settings**.

---

## 4. Database setup

`app/db.sql` is the **base snapshot** and is intentionally behind the latest
schema; the dated files in `app/Database/` bring it current. Apply the right
path for your situation:

### 4a. Fresh database
```bash
mysql -u <user> -p <db> < app/db.sql
# then apply ALL consolidated migrations, in date order (each is idempotent):
mysql -u <user> -p <db> < app/Database/migration_production_2026-06-23.sql
mysql -u <user> -p <db> < app/Database/migration_production_2026-07-02.sql
mysql -u <user> -p <db> < app/Database/migration_production_2026-07-03_full_sync.sql
mysql -u <user> -p <db> < app/Database/migration_production_2026-07-10.sql
```

### 4b. Existing DB already migrated earlier
Apply whatever is **newer than your last run**, in date order. The current head is
`migration_production_2026-07-10.sql`:
```bash
mysql -u <user> -p <db> < app/Database/migration_production_2026-07-10.sql
```

All migration files are **idempotent** (guarded by `information_schema`,
`MODIFY` no-ops, `INSERT … WHERE NOT EXISTS` / `ON DUPLICATE KEY UPDATE`) — safe
to re-run, so running the full 4a list on any DB brings it fully current.

**What the latest (`migration_production_2026-07-10.sql`) adds:**
- Company Broker (users `entity_type` + `converted_at`, GST company fields, settings).
- Company Teams (`users.parent_company_id`, `sourced_by_member`, `payments.sourced_by`).
- `incomes.income_type` gains `company`; `payment_schedules` (delayed-payment plans).
- RBAC: `modules` reconciliation + `permission_audit_log`; `referral_share_enabled` setting.
- Refund cancellation pack archive (`refund_pack_documents`) + `refund_document_upload_days` setting.
- Multi-channel refund payout ledger (`refund_payments`).
- Shared bank-name list (`banks`) for the Add-Bank dropdown.
- Income-adjustment ledger (`income_adjustments`).

**Earlier batches** (`2026-06-23`, `2026-07-02`) added two-stage/maker-checker
payment verification (`payments.status` `AVerified`, `verified_a/b_*`,
`bank_account_id`), `users.user_kind`, and roles 8 `WithdrawalA` / 9 `WithdrawalB`
/ 10 `Registry`. `2026-07-03_full_sync` is a consolidated catch-up snapshot.

---

## 5. Filesystem permissions

```bash
# Writable dir must be writable by the web/php-fpm user:
chown -R www-data:www-data writable
chmod -R 775 writable
```

Ensure user-upload targets (e.g. `public/uploads`) exist and are writable.

---

## 6. Cron jobs

The app relies on scheduled work. Add these to the deploy user's crontab
(`crontab -e`). Replace the path/domain. CLI (Spark) jobs are preferred; the
gateway stale-sweep is HTTP-only.

```cron
# --- MLM totals & ranks ---
0  *  * * *  cd /var/www/task && php spark teamtotal:run          >> writable/logs/cron_teamtotal.log 2>&1
1  0  * * *  cd /var/www/task && php spark daily:tasks            >> writable/logs/cron_dailytasks.log 2>&1

# --- Notifications, registry, credit notes ---
30 6  * * *  cd /var/www/task && php spark notifications:remind   >> writable/logs/cron_notify.log 2>&1
15 0  * * *  cd /var/www/task && php spark registry:mark-missed   >> writable/logs/cron_registry.log 2>&1
20 0  * * *  cd /var/www/task && php spark notes:expire           >> writable/logs/cron_notes.log 2>&1

# --- Optional: only if Settings.lifetime_income_rate > 0 ---
#10 0 * * *  cd /var/www/task && php spark income:distribute-lifetime >> writable/logs/cron_lifetime.log 2>&1

# --- Gateway stale-pending sweep (HTTP, token-authed) — every 15 min ---
*/15 * * * * curl -fsS "https://your-domain.com/cron/payments/abandonStale?token=${PAYMENT_CRON_TOKEN}" >/dev/null 2>&1
```

### Concrete example — shared hosting (Hostinger: `gsiplgroup.com`)

Absolute paths, no `cd` (Spark bootstraps from its own location). Copy-paste and
replace only the `token=` value with your real `PAYMENT_CRON_TOKEN`:

```cron
# --- MLM totals & ranks ---
0  *  * * *  /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark teamtotal:run        >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_teamtotal.log 2>&1
1  0  * * *  /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark daily:tasks          >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_dailytasks.log 2>&1

# --- Notifications, registry, credit notes ---
0  9  * * *  /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark notifications:remind >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_notify.log 2>&1
15 0  * * *  /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark registry:mark-missed >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_registry.log 2>&1
20 0  * * *  /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark notes:expire         >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_notes.log 2>&1

# --- Optional: ONLY if Settings.lifetime_income_rate > 0 ---
#10 0 * * * /usr/bin/php /home/u342814685/domains/gsiplgroup.com/public_html/spark income:distribute-lifetime >> /home/u342814685/domains/gsiplgroup.com/public_html/writable/logs/cron_lifetime.log 2>&1

# --- Gateway stale-pending sweep (HTTP, token-authed) — every 15 min ---
*/15 * * * * /usr/bin/wget -q -O /dev/null "https://gsiplgroup.com/cron/payments/abandonStale?token=YOUR_PAYMENT_CRON_TOKEN" >/dev/null 2>&1
```

### Reconciling the current live crontab

Segregated by the action needed (the live server currently runs six jobs):

**✅ A. Already created — keep unchanged**

| Schedule | Job |
|---|---|
| `0 * * * *` | `teamtotal:run` — hourly team volumes |
| `0 0,12 * * *` | `daily:tasks` — bundles `teamtotal:run` + `rank:auto-upgrade` (twice-daily is fine; once is enough) |
| `0 9 * * *` | `notifications:remind` |
| `*/15 * * * *` | `…/cron/payments/abandonStale?token=…` |

**🔧 B. Already created — MODIFY**

| Job | Problem → Fix |
|---|---|
| `registry:mark-missed` | Path contains a stray markdown link → **currently failing**. Replace with a clean absolute path + log redirect (see the concrete example above). |

**❌ C. Already created — REMOVE**

| Job | Why |
|---|---|
| `rank:auto-upgrade` (standalone) | Redundant — `daily:tasks` already runs it internally, so ranks upgrade twice. |

**➕ D. Need to CREATE**

| Schedule | Job | Note |
|---|---|---|
| `20 0 * * *` | `notes:expire` | **Missing.** Expires overdue credit notes + blocks the broker. |
| `#10 0 * * *` | `income:distribute-lifetime` | **Optional** — only if `Settings.lifetime_income_rate > 0`; leave commented otherwise. |

**Net after changes:** 5 active Spark jobs (`teamtotal:run`, `daily:tasks`,
`notifications:remind`, `registry:mark-missed` fixed, `notes:expire` new) + the
`abandonStale` HTTP sweep.

Job reference:

| Job | Cadence | Purpose |
|---|---|---|
| `teamtotal:run` | hourly | Recalculate MLM team volumes |
| `daily:tasks` | daily 00:01 | Team total **+** `rank:auto-upgrade` (bundled) |
| `notifications:remind` | daily | Payment-reminder notifications (idempotent) |
| `registry:mark-missed` | daily | Mark past-due registry bookings as *Missed*. Now also auto-marked lazily whenever the dashboard / registry calendar / Missed-Overdue grid is opened, so this cron is a **backstop** (keeps flagging on days nobody logs in). |
| `notes:expire` | daily | Expire overdue credit notes + block brokers |
| `income:distribute-lifetime` | daily *(optional)* | Lifetime/royalty income — only if enabled in Settings |
| `cron/payments/abandonStale` | every 15 min | Reconcile/abandon stale gateway-`Pending` payments |

Do **not** schedule these (deprecated / not cron):
- `app:auto-rank-upgrade`, `rank:update` — deprecated duplicates of
  `rank:auto-upgrade` (they refuse to run without `--force`).
- `khasra:backfill` — one-off maintenance command.
- `cron/notifications/dailyReminders` (HTTP) — same as `notifications:remind`;
  use one, not both.

---

## 7. Razorpay webhook

In the Razorpay dashboard, point the webhook to your production callback and set
the secret to match `RAZORPAY_WEBHOOK_SECRET`. Verify test events are received.

---

## 8. Go-live checklist

- [ ] `composer install --no-dev` completed without errors
- [ ] `.env` set: `CI_ENVIRONMENT=production`, `app.baseURL`, `encryption.key`, DB, Razorpay LIVE keys, cron tokens
- [ ] DB imported/migrated per §4; verify: `payments.status` has `AVerified`, `users.user_kind` exists, roles 8–10 present
- [ ] `writable/` writable by php-fpm user
- [ ] Web root points to `public/`; HTTPS + valid certificate
- [ ] Crontab installed (§6); confirm first `teamtotal:run` / `daily:tasks` logs appear
- [ ] `php spark notes:expire --dry-run` runs clean
- [ ] Razorpay webhook connected; test payment end-to-end
- [ ] Email Settings + Company Settings (bank accounts) configured in admin
- [ ] Admin login works; create a test company user (Settings → Create Company User)
- [ ] Two-stage payment verification: a payment flows New → AVerified (Accounts A) → Approved (Accounts B)

---

## 9. Routine redeploys

```bash
git pull
composer install --no-dev --optimize-autoloader
# If a new dated migration file is present, apply it (idempotent):
# mysql -u <user> -p <prod_db> < app/Database/migration_production_<date>.sql
```

Clear caches if used, and confirm cron logs continue to update.

---

## 10. Test / Staging environment

A staging/demo box is a **fully isolated clone** of production. Same code, but its
own domain, database, `.env`, uploads, secrets, and crons. **Never** point it at
the production DB or reuse production's keys / live payment credentials.

### 10.1 Provision
- A **separate subdomain/domain**, e.g. `test.your-domain.com` (docroot → `…/public`).
- PHP 8.x + a **separate MySQL database** (new DB name + user).

### 10.2 Code + database
```bash
git clone <repo> .            # into the staging docroot
composer install             # dev deps are fine on staging
```
Database — choose one:
- **Clean schema + minimal seed (recommended):** run §4a against the staging DB,
  then load the seed:
  ```bash
  mysql -u <user> -p <staging_db> < app/Database/test_seed.sql
  ```
  It resets the reference tables (roles, RBAC modules + grants, ranks, settings,
  company identity + a placeholder company bank) and creates one admin login —
  **`admin@grandsapphiregroup.com` / `GsiplTest@2026`** (change the password after
  first login). No production PII. *(It's destructive — DELETEs those tables — so
  use it only on a fresh staging DB.)*
- **Realistic demo data:** import a copy of production, **but sanitize the PII first**
  (scramble emails / phones / PAN / passwords). Do **not** expose real member data
  on a box others can reach.

### 10.3 `.env` — what MUST differ from production

| Key | Staging value |
|---|---|
| `app.baseURL` | `'https://test.your-domain.com/'` |
| `CI_ENVIRONMENT` | `production` for clean demos; `development` while debugging (shows errors) |
| `encryption.key` | **fresh** — `php spark key:generate` (never reuse prod's) |
| `database.default.*` | the **staging** DB creds |
| `RAZORPAY_KEY_ID` / `_SECRET` / `_WEBHOOK_SECRET` | Razorpay **TEST** keys (`rzp_test_…`) — so no real charges |
| `PAYMENT_CRON_TOKEN`, `NOTIFICATION_CRON_TOKEN` | **new** random tokens (different from prod) |
| `app.maintenance` | `false` |

### 10.4 Staging safety catches (the ones that bite)
- **Payment gateway → TEST mode only.** Live keys on staging = real money taken during demos.
- **Sandbox email — critical if you imported production data.** Real addresses in the DB
  mean `notifications:remind` / registry approvals can email **real customers from staging**.
  Point SMTP at a catch-all/test mailbox, use a throwaway test SMTP key, or leave SMTP
  unset so nothing sends. Consider **disabling `notifications:remind`** on staging.
- **Keep it off the open web** — password-protect the subdomain (`.htpasswd`) and/or add
  `noindex` so it isn't crawled.

### 10.5 Crons on staging
Same set as §6, but with the **staging paths, staging domain, and the staging cron
token**. Safe internal jobs (`teamtotal:run`, `daily:tasks`, `registry:mark-missed`,
`notes:expire`) are fine; be cautious with anything that sends outbound mail if you're
on a production-data copy.

### 10.6 Verify
- Home + `/admin/login` load; `CI_ENVIRONMENT` is what you intend.
- A **test-card** payment completes with no real charge.
- A cron log appears under `writable/logs/`.
- Confirm **no email actually reached a real address**.
