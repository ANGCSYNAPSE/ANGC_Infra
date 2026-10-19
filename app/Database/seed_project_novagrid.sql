-- =============================================================================
--  Project 2 = "Nova Grid" — Premium Plotted Development, Kotputli.
--  PLOT-type project: 500 discrete plots, 95-185 sq. yards.
--  Pricing: list ₹21,000/sq.yd − launch ₹6,000/sq.yd = effective ₹15,000/sq.yd.
--
--  Requires: add_project_types_and_plots.sql applied FIRST (project_type,
--  list/discount columns, and the project_plots table).
--  Idempotent + collision-safe. Apply: mysql -u <user> -p <db> < this file.
-- =============================================================================

SET @p2 := (SELECT `id` FROM `projects`
            WHERE `project_name` IN ('GREEN MEADOWS AGRO','Nova Grid')
            ORDER BY `id` LIMIT 1);

-- Create Nova Grid only if no such 2nd project exists yet.
INSERT INTO `projects`
  (`is_processing_payment`,`project_name`,`khasra_number`,`project_size_unit`,`project_size`,
   `total_units`,`units_sold`,`resale_units`,`unit_base_price`,`min_withdrawal_value`,`project_base_percent`,
   `price_increase_unit`,`price_increase_value`,`price_increase_threshold`,
   `project_type`,`list_unit_price`,`launch_discount_per_unit`,
   `project_address`,`city`,`state`,`pin_code`,`country`,`description`,`location`,`map`,`project_images`)
SELECT
  0,'Nova Grid',NULL,'Sq. Yards',69805.00,
  69805,0,0,15000.00,500,0.00,
  'amount',0.00,500,
  'plot',21000.00,6000.00,
  'Nova Grid, Village Keshwana Rajput, Tehsil Kotputli, District Kotputli-Behror',
  'KOTPUTLI','RAJASTHAN','303108','IN',
  '<h6>Nova Grid — Premium Plotted Development, Kotputli</h6><p>500 plots · 95–185 sq. yards. List ₹21,000/sq.yd · Launch discount ₹6,000/sq.yd · Effective ₹15,000/sq.yd.</p>',
  '','','[]'
WHERE @p2 IS NULL;

SET @p2 := (SELECT `id` FROM `projects`
            WHERE `project_name` IN ('GREEN MEADOWS AGRO','Nova Grid')
            ORDER BY `id` LIMIT 1);

-- Set Nova Grid values (also renames the old dummy row + sets plot-type pricing).
UPDATE `projects` SET
  `project_name`='Nova Grid',
  `project_type`='plot',
  `project_size_unit`='Sq. Yards',
  `units_sold`=0, `resale_units`=0,
  `unit_base_price`=15000.00,            -- effective (what buyers pay)
  `list_unit_price`=21000.00,            -- struck-through list
  `launch_discount_per_unit`=6000.00,    -- launch discount per sq.yd
  `min_withdrawal_value`=500,
  `project_base_percent`=0.00,
  `price_increase_unit`='amount', `price_increase_value`=0.00, `price_increase_threshold`=500,
  `khasra_number`=NULL,
  `project_address`='Nova Grid, Village Keshwana Rajput, Tehsil Kotputli, District Kotputli-Behror',
  `city`='KOTPUTLI', `state`='RAJASTHAN', `pin_code`='303108', `country`='IN',
  `description`='<h6>Nova Grid — Premium Plotted Development, Kotputli</h6><p>500 plots · 95–185 sq. yards. List ₹21,000/sq.yd · Launch discount ₹6,000/sq.yd · Effective ₹15,000/sq.yd.</p>',
  `location`='', `map`='', `project_images`='[]'
WHERE `id`=@p2;

-- Flat launch pricing tier (₹15,000 holds across the launch).
DELETE FROM `project_pricing_tiers` WHERE `project_id`=@p2;
INSERT INTO `project_pricing_tiers` (`project_id`,`tier_name`,`start_unit`,`end_unit`,`increase_value`,`increase_type`,`increase_step`)
VALUES (@p2,'Launch',1,70000,0.0000,'amount',1000);

-- ── 500 plots: 5 blocks (A-E) × 100, 5 FIXED sizes (95/120/150/170/185) ────────
--    Each block cycles the five sizes → 100 plots of each size across the project.
DELETE FROM `project_plots` WHERE `project_id`=@p2;
INSERT INTO `project_plots` (`project_id`,`plot_no`,`block`,`size_value`,`status`)
WITH RECURSIVE seq(n) AS (SELECT 1 UNION ALL SELECT n+1 FROM seq WHERE n < 500)
SELECT @p2,
       CONCAT(CHAR(65 + FLOOR((n-1)/100)), '-', LPAD(((n-1) % 100) + 1, 3, '0')),
       CHAR(65 + FLOOR((n-1)/100)),
       ELT(1 + ((n-1) % 5), 95, 120, 150, 170, 185),
       'available'
FROM seq;

-- Reconcile project + khasra totals to the actual plotted area (sum of plots).
SET @area := (SELECT COALESCE(SUM(`size_value`),0) FROM `project_plots` WHERE `project_id`=@p2);
UPDATE `projects` SET `project_size`=@area, `total_units`=@area WHERE `id`=@p2;

DELETE FROM `project_khasra_details` WHERE `project_id`=@p2;
INSERT INTO `project_khasra_details` (`project_id`,`khasra_no`,`total_units`,`units_sold`)
VALUES (@p2,'NG-1',@area,0);

-- Rank ladder for Nova Grid (fresh global rank_ids), if not already present.
INSERT INTO `ranks` (`project_id`,`rank_name`,`rank_value`,`rank_inr_value`,`award_in_inr`,`weekleg_min_value`,`rewards`,`reward_pic`)
SELECT @p2,`rank_name`,`rank_value`,`rank_inr_value`,`award_in_inr`,`weekleg_min_value`,`rewards`,`reward_pic`
FROM `ranks` WHERE `project_id`=1
  AND NOT EXISTS (SELECT 1 FROM `ranks` r2 WHERE r2.`project_id`=@p2);
