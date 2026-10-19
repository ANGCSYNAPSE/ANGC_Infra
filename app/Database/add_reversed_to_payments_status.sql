-- Add 'Reversed' to payments.status ENUM.
-- Used by the payment return / reversal flow: a previously verified payment
-- that has been returned to the customer is marked 'Reversed' (distinct from
-- 'Rejected', which is a payment that never succeeded).
ALTER TABLE `payments`
    MODIFY COLUMN `status`
    ENUM('New','Approved','Part','Rejected','Pending','Abandoned','Reversed') NOT NULL;
