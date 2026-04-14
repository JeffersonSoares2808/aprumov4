-- Apprumo 2.0 - Todas as Migrações
-- Execute este arquivo completo no MySQL para criar todas as tabelas necessárias

-- =====================================================
-- 1. Tabela de Profissionais
-- =====================================================

CREATE TABLE IF NOT EXISTS `professionals` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(40) DEFAULT NULL,
  `color` varchar(7) NOT NULL DEFAULT '#0e2b47',
  `commission_rate` decimal(5,2) NOT NULL DEFAULT 0.00,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_professionals_vendor` (`vendor_id`),
  KEY `fk_professionals_user` (`user_id`),
  CONSTRAINT `fk_professionals_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_professionals_user` FOREIGN KEY (`user_id`) REFERENCES `platform_users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- 2. Tabela de Disponibilidade dos Profissionais
-- =====================================================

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

-- =====================================================
-- 3. Tabela de Exceções dos Profissionais
-- =====================================================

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

-- =====================================================
-- 4. Atualizar Tabela de Agendamentos
-- =====================================================

-- Adicionar coluna professional_id se não existir
SET @sql = (SELECT IF(
    (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS 
     WHERE TABLE_SCHEMA = DATABASE() 
     AND TABLE_NAME = 'appointments' 
     AND COLUMN_NAME = 'professional_id') > 0,
    'SELECT "Column professional_id already exists" as message;',
    'ALTER TABLE `appointments` ADD COLUMN `professional_id` bigint(20) UNSIGNED DEFAULT NULL AFTER `vendor_id`,
     ADD INDEX `fk_appointments_professional` (`professional_id`),
     ADD CONSTRAINT `fk_appointments_professional` FOREIGN KEY (`professional_id`) REFERENCES `professionals` (`id`) ON DELETE SET NULL;'
));

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- =====================================================
-- 5. Inserir Dados de Teste
-- =====================================================

-- Inserir profissionais de exemplo
INSERT IGNORE INTO `professionals` (`id`, `vendor_id`, `user_id`, `name`, `email`, `phone`, `color`, `commission_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Joedna Oliveira', 'joednaoliveira@hotmail.com', '(11) 98765-4321', '#d9a7a7', 0.00, 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(2, 1, 2, 'Ana Silva', 'ana.silva@email.com', '(11) 91234-5678', '#4a90e2', 10.00, 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(3, 1, 2, 'Carlos Santos', 'carlos.santos@email.com', '(11) 92345-6789', '#7ed321', 15.00, 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Inserir disponibilidade para Joedna Oliveira (ID: 1) - Full week availability
INSERT IGNORE INTO `professional_availability` (`id`, `professional_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(2, 1, 2, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(3, 1, 3, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(4, 1, 4, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(5, 1, 5, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(6, 1, 6, '08:00:00', '13:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Inserir disponibilidade para Ana Silva (ID: 2) - Weekdays only, shorter hours
INSERT IGNORE INTO `professional_availability` (`id`, `professional_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(7, 2, 1, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(8, 2, 2, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(9, 2, 3, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(10, 2, 4, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(11, 2, 5, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Inserir disponibilidade para Carlos Santos (ID: 3) - Weekdays + Saturday, evening hours
INSERT IGNORE INTO `professional_availability` (`id`, `professional_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(12, 3, 1, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(13, 3, 2, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(14, 3, 3, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(15, 3, 4, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(16, 3, 5, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(17, 3, 6, '10:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Inserir exceções para teste
INSERT IGNORE INTO `professional_exceptions` (`id`, `professional_id`, `exception_date`, `is_available`, `start_time`, `end_time`, `reason`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-04-21', 0, NULL, NULL, 'Tiradentes - Feriado', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(2, 2, '2026-04-15', 1, '08:00:00', '20:00:00', 'Horário especial - evento', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(3, 3, '2026-04-20', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(4, 3, '2026-04-21', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(5, 3, '2026-04-22', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(6, 3, '2026-04-23', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(7, 3, '2026-04-24', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- =====================================================
-- CONCLUSÃO
-- =====================================================

SELECT 'Apprumo 2.0 - Migrações concluídas com sucesso!' as message;
SELECT 'Tabelas criadas: professionals, professional_availability, professional_exceptions' as info;
SELECT 'Tabela atualizada: appointments (professional_id)' as info;
SELECT 'Dados de teste inseridos: 3 profissionais com disponibilidade e exceções' as info;
SELECT 'Acesse a nova agenda em: /vendor/advanced-agenda' as next_step;
