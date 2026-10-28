-- Delayed Payment Schedule
-- Lets an admin grant a specific user a bespoke instalment schedule to clear an
-- existing outstanding balance on a purchase (sale_id). Each row is one
-- instalment (due date + amount). The paid/due state of an instalment is NOT
-- stored here — it is derived from the live "total paid so far" for the sale
-- (PaymentModel::buildPendingPurchaseForSale), exactly like the 90-day / EMI
-- schedules. One active schedule per sale_id: re-granting replaces the rows.

CREATE TABLE IF NOT EXISTS `payment_schedules` (
  `id`            INT AUTO_INCREMENT PRIMARY KEY,
  `user_id`       INT           NOT NULL,               -- users.id (the payer)
  `sale_id`       VARCHAR(15)   NOT NULL,               -- payments.sale_id being cleared
  `instalment_no` INT           NOT NULL,               -- 1-based sequence
  `due_date`      DATE          NOT NULL,               -- when this instalment is due
  `amount`        DECIMAL(12,2) NOT NULL,               -- instalment amount
  `note`          VARCHAR(255)  DEFAULT NULL,           -- optional admin note
  `granted_by`    INT           DEFAULT NULL,           -- admin users.id who granted it
  `created_at`    DATETIME      DEFAULT NULL,
  `updated_at`    DATETIME      DEFAULT NULL,
  KEY `idx_ps_user_sale` (`user_id`, `sale_id`),
  KEY `idx_ps_sale` (`sale_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
