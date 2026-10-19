-- Retain every bank account but prevent members from using a disabled one.
-- Safe to run repeatedly on an existing database.
SET @has_column := (
    SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'userbank' AND COLUMN_NAME = 'is_disabled'
);
SET @statement := IF(
    @has_column = 0,
    'ALTER TABLE `userbank` ADD COLUMN `is_disabled` TINYINT(1) NOT NULL DEFAULT 0',
    'SELECT ''skip: userbank.is_disabled already exists'' AS note'
);
PREPARE userbank_disable_statement FROM @statement;
EXECUTE userbank_disable_statement;
DEALLOCATE PREPARE userbank_disable_statement;
