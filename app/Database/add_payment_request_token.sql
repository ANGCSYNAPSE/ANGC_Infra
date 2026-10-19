-- ===========================================================================
--  Stop duplicate payment rows at the source (idempotency key)
-- ===========================================================================
--  A single purchase was sometimes recorded as TWO payments rows. Each of
--  those rows then earned its own commission set, so the duplicate had to be
--  cleaned up by hand afterwards — the payment marked 'Abandoned' and every
--  income row it generated marked 'duplicate'.
--
--  The purchase paths had no server-side protection against being run twice
--  for the same submission:
--
--    * createPayment()          (Bank Transfer / UPI / CouponCode) inserted
--                               unconditionally. A refresh-resubmit, a
--                               back-button re-POST, a second tab, or a
--                               network retry each produced another full row.
--    * initiateGatewayPayment() cleaned up stale Pending rows by reading them
--                               and THEN inserting — two concurrent clicks
--                               both read "nothing stale" and both inserted.
--
--  The client-side double-click flags that exist today do not survive a page
--  refresh, a back-button resubmit, or two tabs, so the guard has to be in the
--  database where concurrency is actually resolved.
--
--  request_token is a one-time key minted when the purchase page renders and
--  sent with the submission. The UNIQUE index makes the second insert carrying
--  the same token fail at the database — there is no read-then-write window
--  for a race to slip through, which a SELECT-before-INSERT check could never
--  guarantee.
--
--  NULL is deliberately allowed and is NOT constrained: MySQL permits many
--  NULLs in a UNIQUE index. Every existing row, and every row created by a
--  path that does not mint a token (admin top-ups, reversals, TDS rows),
--  stays NULL and is completely unaffected by this index.
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_payment_request_token.sql
-- ===========================================================================

SET @c := (SELECT COUNT(*) FROM information_schema.columns
            WHERE table_schema = DATABASE() AND table_name = 'payments'
              AND column_name = 'request_token');
SET @s := IF(@c = 0,
  'ALTER TABLE `payments` ADD COLUMN `request_token` VARCHAR(64) NULL COMMENT ''one-time idempotency key from the purchase form; NULL for paths that do not mint one'' AFTER `sale_id`',
  'SELECT ''payments.request_token already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- The UNIQUE index is the actual guard. Without it this column is decoration:
-- a PHP-side "does this token already exist?" check still leaves a window
-- between the SELECT and the INSERT, which is exactly the race that produced
-- the duplicates in the first place.
SET @c := (SELECT COUNT(*) FROM information_schema.statistics
            WHERE table_schema = DATABASE() AND table_name = 'payments'
              AND index_name = 'uniq_payments_request_token');
SET @s := IF(@c = 0,
  'ALTER TABLE `payments` ADD UNIQUE INDEX `uniq_payments_request_token` (`request_token`)',
  'SELECT ''uniq_payments_request_token already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------------------
--  Verify
-- ---------------------------------------------------------------------------
SELECT COUNT(*) AS request_token_column_present
  FROM information_schema.columns
 WHERE table_schema = DATABASE() AND table_name = 'payments'
   AND column_name = 'request_token';

SELECT COUNT(*) AS unique_index_present
  FROM information_schema.statistics
 WHERE table_schema = DATABASE() AND table_name = 'payments'
   AND index_name = 'uniq_payments_request_token';
