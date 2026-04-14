-- Migration: Create professional availability table
-- Date: 2026-04-13

CREATE TABLE IF NOT EXISTS `professional_availability` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `professional_id` bigint(20) UNSIGNED NOT NULL,
  `day_of_week` tinyint(4) NOT NULL COMMENT '0=Sunday, 1=Monday, ..., 6=Saturday',
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_professional_day` (`professional_id`, `day_of_week`),
  KEY `fk_professional_availability_professional` (`professional_id`),
  CONSTRAINT `fk_professional_availability_professional` FOREIGN KEY (`professional_id`) REFERENCES `professionals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
