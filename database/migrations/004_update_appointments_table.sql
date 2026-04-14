-- Migration: Update appointments table to support professionals
-- Date: 2026-04-13

ALTER TABLE `appointments` 
ADD COLUMN `professional_id` bigint(20) UNSIGNED DEFAULT NULL AFTER `vendor_id`,
ADD INDEX `fk_appointments_professional` (`professional_id`),
ADD CONSTRAINT `fk_appointments_professional` FOREIGN KEY (`professional_id`) REFERENCES `professionals` (`id`) ON DELETE SET NULL;
