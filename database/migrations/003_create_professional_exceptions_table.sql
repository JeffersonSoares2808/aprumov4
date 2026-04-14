-- Migration: Create professional exceptions table
-- Date: 2026-04-13

CREATE TABLE IF NOT EXISTS `professional_exceptions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `professional_id` bigint(20) UNSIGNED NOT NULL,
  `exception_date` date NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `reason` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_professional_date` (`professional_id`, `exception_date`),
  KEY `fk_professional_exceptions_professional` (`professional_id`),
  KEY `idx_exception_date` (`exception_date`),
  CONSTRAINT `fk_professional_exceptions_professional` FOREIGN KEY (`professional_id`) REFERENCES `professionals` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
