-- Stored Procedure to calculate and distribute the pass-up bonus based on a payment
-- This version assumes the `id` column in the `users` table is also a VARCHAR(20)
-- to match the sponsor_id data type.
DELIMITER $$

CREATE PROCEDURE `CalculatePassUpBonus`(IN `p_payment_id` INT)
BEGIN
    DECLARE v_payment_amount DECIMAL(12, 2);
    DECLARE v_payer_id VARCHAR(20); -- Changed to VARCHAR
    DECLARE v_current_user_id VARCHAR(20); -- Changed to VARCHAR
    DECLARE v_sponsor_id VARCHAR(20);
    DECLARE v_rank_value FLOAT(4, 2);
    DECLARE v_bonus_amount DECIMAL(10, 2);

    -- Get payment details
    -- Note: The `id_user` in the `payments` table should be a VARCHAR(20)
    SELECT `amount_paid`, `id_user` INTO v_payment_amount, v_payer_id
    FROM `payments`
    WHERE `id` = p_payment_id AND `status` = 'Approved';

    -- If payment is not found or not approved, exit the procedure
    IF v_payer_id IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Approved payment not found.';
    END IF;

    -- Start with the user who made the purchase
    SET v_current_user_id = v_payer_id;

    -- Loop to traverse up the sponsor chain
    WHILE v_current_user_id IS NOT NULL DO
        -- Get the current user's sponsor_id
        SELECT `sponsor_id` INTO v_sponsor_id FROM `users` WHERE `id` = v_current_user_id;

        -- Check if a sponsor exists
        IF v_sponsor_id IS NOT NULL THEN
            -- Get the sponsor's ID and rank value
            -- Note: We assume the users.id is also VARCHAR(20) to match the sponsor_id
            SELECT u.`id`, r.`rank_value` INTO v_current_user_id, v_rank_value
            FROM `users` AS u
            JOIN `ranks` AS r ON u.rank_id = r.rank_id
            WHERE u.id = v_sponsor_id;

            -- Calculate the bonus amount
            SET v_bonus_amount = (v_payment_amount * v_rank_value) / 100;

            -- Insert the commission record into the incomes table
            INSERT INTO `incomes` (`id_user`, `income_type`, `income_amount`)
            VALUES (v_sponsor_id, 'passup', v_bonus_amount);
        ELSE
            -- No more sponsors, exit the loop
            SET v_current_user_id = NULL;
        END IF;
    END WHILE;
END$$

DELIMITER ;

-- ----------------------------------------------------------------------------------------------------------------
-- Stored Procedure to count all direct and indirect team members for a sponsor
DELIMITER $$

CREATE PROCEDURE `CountTeamMembers`(IN `p_sponsor_id` VARCHAR(20), OUT `o_team_count` INT)
BEGIN
    -- Temporary table to hold the downline users
    DROP TEMPORARY TABLE IF EXISTS `downline_users`;
    -- Changed id column to VARCHAR(20)
    CREATE TEMPORARY TABLE `downline_users` (`id` VARCHAR(20));

    -- Insert all direct team members
    INSERT INTO `downline_users` (`id`)
    SELECT `id` FROM `users` WHERE `sponsor_id` = p_sponsor_id;

    -- Loop to find indirect team members (downline of downline)
    WHILE ROW_COUNT() > 0 DO
        INSERT IGNORE INTO `downline_users` (`id`)
        SELECT u.`id`
        FROM `users` AS u
        JOIN `downline_users` AS d ON u.`sponsor_id` = d.`id`;
    END WHILE;

    -- Count the total number of unique downline users
    SELECT COUNT(DISTINCT `id`) INTO o_team_count FROM `downline_users`;

    -- Clean up temporary table
    DROP TEMPORARY TABLE IF EXISTS `downline_users`;
END$$

DELIMITER ;
