# GSIPL hosting package

## Upload and configure
1. Use PHP 8.2 or newer (PHP 8.3 recommended). Enable intl, mbstring, mysqli/mysqlnd, curl, fileinfo, openssl, dom/xml and GD. Use a MySQL-compatible database.
2. Upload the contents of this folder to a private application directory, for example `/home/ACCOUNT/gsipl`.
3. Set the domain document root to `/home/ACCOUNT/gsipl/public`. Keep app, vendor, writable, deployment and .env outside the public document root. On shared hosting, select a domain/subdomain that allows this document root; this package is not a flat public_html upload.
4. Copy `.env.example` to `.env` and replace every placeholder with the hosting values. Set the correct HTTPS domain and a random encryption secret. The local .env is intentionally excluded. Preserve an existing application's encryption key when upgrading.
5. Make writable/ and public/uploads/ writable by the PHP process. Retain existing uploads and private documents when updating a running site; do not delete them or replace them with empty directories from this package.
6. Configure Apache mod_rewrite with public/.htaccess, or Nginx `try_files $uri $uri/ /index.php?$query_string`. Nginx PHP-FPM settings depend on the host. Root .htaccess blocks accidental exposure of the private package.
7. Set PHP upload_max_filesize to 5M and post_max_size to 16M or greater. public/.user.ini supplies these values where PHP-FPM/CGI supports it; confirm them in the hosting panel.

## Database
No database records, local database dump, credentials, sessions or member documents are included. Connect to the intended existing database, or prepare a separately reviewed schema for a fresh installation.
Back up the destination database before applying schema changes. deployment/database contains source SQL changes for review, not a script to execute wholesale. Determine which changes are already present. In particular, TDS submission requires payments.tds_status to support Submitted; sale reversal uses string sale references in payment_default_units. PHP migrations remain in app/Database/Migrations. Run `php spark migrate --all` only after reviewing pending migrations against the destination schema.

## Important before live use
KYC currently resolves to the mock provider. Deploying files or setting an environment variable does not implement live verification. Configure and test a real KYC provider before allowing real identity/bank verification or related payouts.
Production email can reach real recipients. Configure the verified sender/SMTP settings and confirm delivery intentionally. Local Norton/Windows certificates are not portable and are excluded; use the host's trusted CA configuration.
Configure payment gateway credentials, webhook/return URLs and any scheduled jobs for the destination domain. Confirm existing database Settings values, which can override environment mail configuration.

## Checks after configuration
Run `php vendor/composer/platform_check.php` and `php spark --version`. Check login, assets, document uploads and TDS review. Test payment and withdrawal flows with approved test data before enabling real transactions. No hosting deployment, live transaction or email was performed while creating this package.
Production dependencies are included, with development packages removed. Source changes are included as present at build time. A SHA-256 file inventory is in deployment/manifest.json. Rebuild from the workspace using `pwsh -File scripts/build_hosting.ps1 -OutputName build-next`; existing builds are never overwritten.

## Build observations
Production dependencies installed successfully and the local PHP 8.3 platform checks passed. Composer could not refresh remote advisory/filter information in this environment, so this is not a completed dependency-security audit.
Composer reported pre-existing PSR-4 namespace mismatches for app/Controllers/CreditNoteController.php, PaymentController-phi.php, PaymentController-withoutPG.php, ProjectController-2old.php and app/Services/CreditNoteService.php. These were skipped by optimized autoload generation. Review the active credit-note implementation and any route/class discovery errors before live use; this build does not certify all application features.
