-- Run once on the existing database before deploying the application.
ALTER TABLE `companies`
    ADD COLUMN `account_executive_name` VARCHAR(255) NULL AFTER `pic_position`;
