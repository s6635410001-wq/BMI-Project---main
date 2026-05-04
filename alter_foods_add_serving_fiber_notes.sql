-- Run this in phpMyAdmin / MySQL to add new fields to foods table
-- Database: bmi_project

ALTER TABLE `foods`
  ADD COLUMN `serving_size` DECIMAL(10,2) NOT NULL AFTER `name`,
  ADD COLUMN `fiber` DECIMAL(10,2) NULL DEFAULT NULL AFTER `fat`,
  ADD COLUMN `notes` TEXT NULL DEFAULT NULL AFTER `category`;

