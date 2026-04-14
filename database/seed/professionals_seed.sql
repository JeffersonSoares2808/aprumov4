-- Seed data for professionals table
-- Date: 2026-04-13

-- Insert sample professionals for the existing vendor
INSERT INTO `professionals` (`id`, `vendor_id`, `user_id`, `name`, `email`, `phone`, `color`, `commission_rate`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'Joedna Oliveira', 'joednaoliveira@hotmail.com', '(11) 98765-4321', '#d9a7a7', 0.00, 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(2, 1, 2, 'Ana Silva', 'ana.silva@email.com', '(11) 91234-5678', '#4a90e2', 10.00, 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(3, 1, 2, 'Carlos Santos', 'carlos.santos@email.com', '(11) 92345-6789', '#7ed321', 15.00, 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Insert availability for each professional
-- Joedna Oliveira (ID: 1) - Full week availability
INSERT INTO `professional_availability` (`id`, `professional_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(2, 1, 2, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(3, 1, 3, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(4, 1, 4, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(5, 1, 5, '08:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(6, 1, 6, '08:00:00', '13:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Ana Silva (ID: 2) - Weekdays only, shorter hours
INSERT INTO `professional_availability` (`id`, `professional_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(7, 2, 1, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(8, 2, 2, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(9, 2, 3, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(10, 2, 4, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(11, 2, 5, '09:00:00', '17:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Carlos Santos (ID: 3) - Weekdays + Saturday, evening hours
INSERT INTO `professional_availability` (`id`, `professional_id`, `day_of_week`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES
(12, 3, 1, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(13, 3, 2, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(14, 3, 3, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(15, 3, 4, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(16, 3, 5, '14:00:00', '22:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(17, 3, 6, '10:00:00', '18:00:00', 1, '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Insert some exceptions for testing
-- Joedna will be unavailable on a holiday
INSERT INTO `professional_exceptions` (`id`, `professional_id`, `exception_date`, `is_available`, `start_time`, `end_time`, `reason`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-04-21', 0, NULL, NULL, 'Tiradentes - Feriado', '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Ana will have special hours on a specific day
INSERT INTO `professional_exceptions` (`id`, `professional_id`, `exception_date`, `is_available`, `start_time`, `end_time`, `reason`, `created_at`, `updated_at`) VALUES
(2, 2, '2026-04-15', 1, '08:00:00', '20:00:00', 'Horário especial - evento', '2026-04-13 10:00:00', '2026-04-13 10:00:00');

-- Carlos will be unavailable for vacation
INSERT INTO `professional_exceptions` (`id`, `professional_id`, `exception_date`, `is_available`, `start_time`, `end_time`, `reason`, `created_at`, `updated_at`) VALUES
(3, 3, '2026-04-20', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(4, 3, '2026-04-21', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(5, 3, '2026-04-22', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(6, 3, '2026-04-23', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00'),
(7, 3, '2026-04-24', 0, NULL, NULL, 'Férias', '2026-04-13 10:00:00', '2026-04-13 10:00:00');
