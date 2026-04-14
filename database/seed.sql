INSERT INTO platform_users (id, external_id, email, full_name, password_hash, role, created_at, updated_at) VALUES
(1, 'seed-admin-jefferson', 'jeffersonsoares280895@gmail.com', 'Jefferson Soares', '$2y$10$ykLGHzXCVO1mK3hG6IT5feL2dncq1lXxKxg69/egp/f57KiDZJzcW', 'admin', NOW(), NOW()),
(2, 'seed-vendor-joedna', 'joednaoliveira@hotmail.com', 'Joedna Oliveira', '$2y$10$VNIBLAchey08R5WpyYZgieTduUxP8WVlr3fTuKwFUk7wPW5S3KBd.', 'vendor', NOW(), NOW());

INSERT INTO plans (id, name, price, duration_days, description, is_active, created_at, updated_at) VALUES
(1, 'Plano Profissional', 129.90, 30, 'Plano ativo para acesso completo.', 1, NOW(), NOW());

INSERT INTO vendors (
    id, user_id, plan_id, business_name, slug, category, phone, bio, address, button_color,
    public_rating, rating_count, interval_between_appointments, status, plan_started_at, plan_expires_at, created_at, updated_at
) VALUES
(1, 2, 1, 'Studio Joedna Oliveira', 'studio-joedna-oliveira', 'Estetica', '5511999999999', NULL, NULL, '#d9a7a7', 5.0, 0, 15, 'active', CURDATE(), DATE_ADD(CURDATE(), INTERVAL 30 DAY), NOW(), NOW());

INSERT INTO vendor_users (vendor_id, user_id, role, created_at, updated_at) VALUES
(1, 2, 'owner', NOW(), NOW());

INSERT INTO vendor_hours (vendor_id, weekday, is_enabled, start_time, end_time, created_at, updated_at) VALUES
(1, 0, 0, '08:00:00', '18:00:00', NOW(), NOW()),
(1, 1, 1, '08:00:00', '18:00:00', NOW(), NOW()),
(1, 2, 1, '08:00:00', '18:00:00', NOW(), NOW()),
(1, 3, 1, '08:00:00', '18:00:00', NOW(), NOW()),
(1, 4, 1, '08:00:00', '18:00:00', NOW(), NOW()),
(1, 5, 1, '08:00:00', '18:00:00', NOW(), NOW()),
(1, 6, 0, '08:00:00', '13:00:00', NOW(), NOW());
