-- =============================================================================
--  Provisional "locked" lien status
-- =============================================================================
--  When a user submits a refund request, the uplines' matching commission is
--  LOCKED immediately (a provisional lien) so it cannot be withdrawn while the
--  request is under review. On admin initiation the lock is released and the
--  real clawback runs; on rejection the lock is simply released.
--
--    locked    = provisional hold placed at request time (gate only, reversible)
--    open      = real future-earnings lien after a refund is executed
--    cleared   = lien fully recovered from future commission
--    cancelled = lock released (request rejected) / superseded by execution
-- =============================================================================

ALTER TABLE `commission_liens`
  MODIFY COLUMN `status` ENUM('locked','open','cleared','cancelled') NOT NULL DEFAULT 'open';
