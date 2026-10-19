-- =============================================================================
--  Refund request supporting document + courier acknowledgement
-- =============================================================================
--  Before a user can submit a refund request they must upload all supporting
--  documents as a single PDF (for verification) and acknowledge that they will
--  courier physical copies to the GSIPL Group head office.
-- =============================================================================

ALTER TABLE `refunds`
  ADD COLUMN `request_document` VARCHAR(255) NULL
    COMMENT 'User-uploaded single PDF of supporting documents for the refund request'
    AFTER `notes`,
  ADD COLUMN `courier_acknowledged` TINYINT(1) NOT NULL DEFAULT 0
    COMMENT '1 = user acknowledged couriering hard copies to head office'
    AFTER `request_document`;
