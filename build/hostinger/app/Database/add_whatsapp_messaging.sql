-- ===========================================================================
--  WhatsApp messaging — send log + provider settings
-- ===========================================================================
--  Until now the WhatsApp settings screen wrote configuration that NOTHING
--  read: no send helper, no provider client, no call site anywhere. This adds
--  the storage the messaging layer needs.
--
--  ── WHY A SEND LOG ────────────────────────────────────────────────────────
--  Every message costs money and any of them can be disputed. Without a row
--  per attempt there is no way to answer "did we send it, when, to whom, and
--  what did the provider say" — the same reasoning as the penalty ledger.
--
--  It also stores the provider that sent each message. With two providers
--  behind a switch, a message id only means something alongside the provider
--  that issued it, and status webhooks arrive keyed on that id.
--
--  ── PROVIDER SWITCH ───────────────────────────────────────────────────────
--  `whatsapp_provider` already exists as a settings key; it just never had a
--  consumer. It now selects between:
--     ttbs  Tata Tele Business Services (Smartflo Omni)   [verified live]
--     meta  Meta WhatsApp Cloud API, direct               [not yet verified]
--
--  SAFE TO RE-RUN — guarded against information_schema.
--
--  Run: mysql -u USER -p DBNAME < add_whatsapp_messaging.sql
-- ===========================================================================

SET @c := (SELECT COUNT(*) FROM information_schema.tables
            WHERE table_schema = DATABASE() AND table_name = 'whatsapp_messages');
SET @s := IF(@c = 0,
  'CREATE TABLE `whatsapp_messages` (
     `id`             INT NOT NULL AUTO_INCREMENT,
     `provider`       VARCHAR(16)  NOT NULL COMMENT ''ttbs | meta — a message id only means something with this'',
     `id_user`        INT          NULL     COMMENT ''recipient member, when known'',
     `project_id`     INT          NULL     COMMENT ''project this message is about'',
     `to_number`      VARCHAR(20)  NOT NULL COMMENT ''international format, digits only'',
     `template_name`  VARCHAR(128) NOT NULL,
     `language_code`  VARCHAR(12)  NOT NULL DEFAULT ''en'',
     `payload`        LONGTEXT     NULL     COMMENT ''request body actually sent'',
     `status`         ENUM(''queued'',''sent'',''delivered'',''read'',''failed'') NOT NULL DEFAULT ''queued'',
     `provider_msg_id` VARCHAR(128) NULL    COMMENT ''what status webhooks key on'',
     `http_code`      INT          NULL,
     `error`          VARCHAR(500) NULL,
     `response`       LONGTEXT     NULL,
     `callback_data`  VARCHAR(128) NULL     COMMENT ''round-trips through the provider back to us'',
     `sent_by`        INT          NULL     COMMENT ''admin who triggered it, NULL for automated'',
     `sent_at`        DATETIME     NULL,
     `delivered_at`   DATETIME     NULL,
     `read_at`        DATETIME     NULL,
     `created_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
     `updated_at`     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
     PRIMARY KEY (`id`),
     KEY `idx_wam_user`     (`id_user`),
     KEY `idx_wam_status`   (`status`),
     KEY `idx_wam_created`  (`created_at`),
     KEY `idx_wam_provider_msg` (`provider`, `provider_msg_id`),
     KEY `idx_wam_callback` (`callback_data`)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
     COMMENT=''one row per outbound WhatsApp message attempt''',
  'SELECT ''whatsapp_messages already exists — skipped'' AS note');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- (provider, provider_msg_id) rather than provider_msg_id alone: the two
-- providers issue ids from different namespaces and could collide.

-- ---------------------------------------------------------------------------
--  Settings. Inserted only when absent so a re-run never resets a live value.
--  Defaults keep messaging OFF — this is not a feature that should start
--  sending because a migration ran.
-- ---------------------------------------------------------------------------
INSERT INTO `settings` (`key`, `value`)
SELECT * FROM (
  SELECT 'whatsapp_enabled'          AS k, '0'    AS v UNION ALL
  SELECT 'whatsapp_provider',              'ttbs'        UNION ALL
  SELECT 'whatsapp_api_url',               'https://wb.omni.tatatelebusiness.com' UNION ALL
  SELECT 'whatsapp_api_token',             ''            UNION ALL
  SELECT 'whatsapp_phone_number_id',       ''            UNION ALL
  SELECT 'whatsapp_business_account_id',   ''            UNION ALL
  SELECT 'whatsapp_timeout_seconds',       '15'
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `settings` s WHERE s.`key` = seed.k);

-- ---------------------------------------------------------------------------
--  Verify
-- ---------------------------------------------------------------------------
SELECT COUNT(*) AS whatsapp_messages_present FROM information_schema.tables
 WHERE table_schema = DATABASE() AND table_name = 'whatsapp_messages';

SELECT `key`, IF(`key` LIKE '%token%' AND `value` <> '', '(set)', `value`) AS value
  FROM `settings` WHERE `key` LIKE 'whatsapp%' ORDER BY `key`;
