-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Tempo de geração: 12/04/2026 às 01:31
-- Versão do servidor: 11.8.6-MariaDB-log
-- Versão do PHP: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `u223253452_apprumo`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `appointments`
--

CREATE TABLE `appointments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(190) NOT NULL,
  `customer_email` varchar(190) DEFAULT NULL,
  `customer_phone` varchar(40) NOT NULL,
  `appointment_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `duration_minutes` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('confirmed','completed','cancelled','no_show') NOT NULL DEFAULT 'confirmed',
  `source` enum('manual','public_booking') NOT NULL DEFAULT 'manual',
  `lgpd_consent` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `email` varchar(190) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `financial_transactions`
--

CREATE TABLE `financial_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_sale_id` bigint(20) UNSIGNED DEFAULT NULL,
  `kind` enum('income','expense','loss') NOT NULL DEFAULT 'income',
  `source` enum('appointment','product_sale','manual') NOT NULL DEFAULT 'appointment',
  `title` varchar(190) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` enum('open','paid','cancelled') NOT NULL DEFAULT 'open',
  `transaction_date` date NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `notification_log`
--

CREATE TABLE `notification_log` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `appointment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `channel` enum('email','sms') NOT NULL,
  `recipient` varchar(190) NOT NULL,
  `event_type` varchar(60) NOT NULL,
  `success` tinyint(1) NOT NULL DEFAULT 0,
  `error_message` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `notification_settings`
--

CREATE TABLE `notification_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `email_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `sms_enabled` tinyint(1) NOT NULL DEFAULT 1,
  `notify_on_booking` tinyint(1) NOT NULL DEFAULT 1,
  `notify_on_status_change` tinyint(1) NOT NULL DEFAULT 1,
  `notify_on_payment` tinyint(1) NOT NULL DEFAULT 1,
  `notify_on_low_stock` tinyint(1) NOT NULL DEFAULT 1,
  `send_reminders` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `plans`
--

CREATE TABLE `plans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(120) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `duration_days` int(11) NOT NULL DEFAULT 30,
  `description` text DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `plans`
--

INSERT INTO `plans` (`id`, `name`, `price`, `duration_days`, `description`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Plano Profissional', 129.90, 30, 'Plano ativo para acesso completo.', 1, '2026-04-11 20:57:16', '2026-04-11 20:57:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `platform_users`
--

CREATE TABLE `platform_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `external_id` varchar(120) DEFAULT NULL,
  `google_sub` varchar(190) DEFAULT NULL,
  `email` varchar(190) NOT NULL,
  `full_name` varchar(190) NOT NULL,
  `password_hash` varchar(255) DEFAULT NULL,
  `role` enum('admin','vendor') NOT NULL DEFAULT 'vendor',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `platform_users`
--

INSERT INTO `platform_users` (`id`, `external_id`, `google_sub`, `email`, `full_name`, `password_hash`, `role`, `created_at`, `updated_at`) VALUES
(1, 'seed-admin-jefferson', NULL, 'jeffersonsoares280895@gmail.com', 'Jefferson Soares', '$2y$10$ykLGHzXCVO1mK3hG6IT5feL2dncq1lXxKxg69/egp/f57KiDZJzcW', 'admin', '2026-04-11 20:57:16', '2026-04-11 20:57:16'),
(2, 'seed-vendor-joedna', NULL, 'joednaoliveira@hotmail.com', 'Joedna Oliveira', '$2y$10$VNIBLAchey08R5WpyYZgieTduUxP8WVlr3fTuKwFUk7wPW5S3KBd.', 'vendor', '2026-04-11 20:57:16', '2026-04-11 20:57:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `sale_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cost_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `min_stock_quantity` int(11) NOT NULL DEFAULT 0,
  `category` varchar(120) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `product_sales`
--

CREATE TABLE `product_sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `customer_name` varchar(190) DEFAULT NULL,
  `sold_at` datetime NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `role_permissions`
--

CREATE TABLE `role_permissions` (
  `id` int(11) NOT NULL,
  `role` varchar(50) NOT NULL,
  `permission` varchar(100) NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `role_permissions`
--

INSERT INTO `role_permissions` (`id`, `role`, `permission`, `created_at`) VALUES
(1, 'seller', 'clients.view', '2026-04-12 01:29:53'),
(2, 'seller', 'clients.create', '2026-04-12 01:29:53'),
(3, 'seller', 'clients.edit', '2026-04-12 01:29:53'),
(4, 'seller', 'agenda.view', '2026-04-12 01:29:53'),
(5, 'seller', 'agenda.create', '2026-04-12 01:29:53'),
(6, 'seller', 'agenda.edit', '2026-04-12 01:29:53');

-- --------------------------------------------------------

--
-- Estrutura para tabela `services`
--

CREATE TABLE `services` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(190) NOT NULL,
  `description` text DEFAULT NULL,
  `duration_minutes` int(11) NOT NULL DEFAULT 30,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `image_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  `has_return` tinyint(1) NOT NULL DEFAULT 0 COMMENT '1 = possui retorno gratuito',
  `return_quantity` smallint(6) NOT NULL DEFAULT 1 COMMENT 'Quantidade de retornos incluídos',
  `return_days` smallint(6) NOT NULL DEFAULT 30 COMMENT 'Prazo em dias para uso do retorno'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `services`
--

INSERT INTO `services` (`id`, `vendor_id`, `title`, `description`, `duration_minutes`, `price`, `image_path`, `is_active`, `created_at`, `updated_at`, `has_return`, `return_quantity`, `return_days`) VALUES
(5, 1, 'Depilação a laser', '', 30, 150.00, NULL, 1, '2026-04-11 23:44:07', '2026-04-11 23:44:21', 0, 1, 30);

-- --------------------------------------------------------

--
-- Estrutura para tabela `service_returns`
--

CREATE TABLE `service_returns` (
  `id` int(10) UNSIGNED NOT NULL,
  `vendor_id` int(10) UNSIGNED NOT NULL,
  `appointment_id` int(10) UNSIGNED NOT NULL COMMENT 'Atendimento original que gerou o retorno',
  `service_id` int(10) UNSIGNED NOT NULL,
  `customer_name` varchar(160) NOT NULL DEFAULT '',
  `customer_phone` varchar(40) NOT NULL DEFAULT '',
  `quantity_total` smallint(6) NOT NULL DEFAULT 1,
  `quantity_used` smallint(6) NOT NULL DEFAULT 0,
  `expires_at` date NOT NULL,
  `return_appointment_id` int(10) UNSIGNED DEFAULT NULL COMMENT 'Agendamento do retorno',
  `status` enum('available','scheduled','used','expired') NOT NULL DEFAULT 'available',
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendors`
--

CREATE TABLE `vendors` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `plan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `business_name` varchar(190) NOT NULL,
  `slug` varchar(190) NOT NULL,
  `category` varchar(120) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `bio` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `cover_image` varchar(255) DEFAULT NULL,
  `button_color` varchar(20) NOT NULL DEFAULT '#ddb76a',
  `public_rating` decimal(2,1) NOT NULL DEFAULT 5.0,
  `rating_count` int(11) NOT NULL DEFAULT 0,
  `interval_between_appointments` int(11) NOT NULL DEFAULT 0,
  `status` enum('pending','active','suspended','expired') NOT NULL DEFAULT 'pending',
  `plan_started_at` date DEFAULT NULL,
  `plan_expires_at` date DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `vendors`
--

INSERT INTO `vendors` (`id`, `user_id`, `plan_id`, `business_name`, `slug`, `category`, `phone`, `bio`, `address`, `profile_image`, `cover_image`, `button_color`, `public_rating`, `rating_count`, `interval_between_appointments`, `status`, `plan_started_at`, `plan_expires_at`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Studio Joedna Oliveira', 'studio-joedna-oliveira', 'Estetica', '5511999999999', NULL, NULL, NULL, NULL, '#d9a7a7', 5.0, 0, 15, 'active', '2026-04-11', '2026-05-11', '2026-04-11 20:57:16', '2026-04-11 20:57:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendor_hours`
--

CREATE TABLE `vendor_hours` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `weekday` tinyint(4) NOT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT 0,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `vendor_hours`
--

INSERT INTO `vendor_hours` (`id`, `vendor_id`, `weekday`, `is_enabled`, `start_time`, `end_time`, `created_at`, `updated_at`) VALUES
(15, 1, 0, 0, '08:00:00', '18:00:00', '2026-04-11 20:57:16', '2026-04-11 20:57:16'),
(16, 1, 1, 1, '08:00:00', '18:00:00', '2026-04-11 20:57:16', '2026-04-11 20:57:16'),
(17, 1, 2, 1, '08:00:00', '18:00:00', '2026-04-11 20:57:16', '2026-04-11 20:57:16'),
(18, 1, 3, 1, '08:00:00', '18:00:00', '2026-04-11 20:57:16', '2026-04-11 20:57:16'),
(19, 1, 4, 1, '08:00:00', '18:00:00', '2026-04-11 20:57:16', '2026-04-11 20:57:16'),
(20, 1, 5, 1, '08:00:00', '18:00:00', '2026-04-11 20:57:16', '2026-04-11 20:57:16'),
(21, 1, 6, 0, '08:00:00', '13:00:00', '2026-04-11 20:57:16', '2026-04-11 20:57:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendor_special_days`
--

CREATE TABLE `vendor_special_days` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `special_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `is_available` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estrutura para tabela `vendor_users`
--

CREATE TABLE `vendor_users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role` enum('owner','manager','staff') NOT NULL DEFAULT 'staff',
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Despejando dados para a tabela `vendor_users`
--

INSERT INTO `vendor_users` (`id`, `vendor_id`, `user_id`, `role`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 'owner', '2026-04-11 20:57:16', '2026-04-11 20:57:16');

-- --------------------------------------------------------

--
-- Estrutura para tabela `waiting_list_entries`
--

CREATE TABLE `waiting_list_entries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vendor_id` bigint(20) UNSIGNED NOT NULL,
  `service_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(190) NOT NULL,
  `customer_phone` varchar(40) NOT NULL,
  `desired_date` date NOT NULL,
  `notes` text DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_appointments_vendor` (`vendor_id`),
  ADD KEY `fk_appointments_service` (`service_id`),
  ADD KEY `fk_appointments_client` (`client_id`);

--
-- Índices de tabela `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_vendor_phone` (`vendor_id`,`phone`);

--
-- Índices de tabela `financial_transactions`
--
ALTER TABLE `financial_transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_appointment_transaction` (`appointment_id`),
  ADD UNIQUE KEY `unique_product_sale_transaction` (`product_sale_id`),
  ADD KEY `fk_financial_vendor` (`vendor_id`),
  ADD KEY `fk_financial_product` (`product_id`);

--
-- Índices de tabela `notification_log`
--
ALTER TABLE `notification_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_notification_log_vendor` (`vendor_id`),
  ADD KEY `idx_notification_log_event` (`event_type`),
  ADD KEY `idx_notification_log_created` (`created_at`);

--
-- Índices de tabela `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `vendor_id` (`vendor_id`);

--
-- Índices de tabela `plans`
--
ALTER TABLE `plans`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `platform_users`
--
ALTER TABLE `platform_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `external_id` (`external_id`),
  ADD UNIQUE KEY `google_sub` (`google_sub`);

--
-- Índices de tabela `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_products_vendor` (`vendor_id`);

--
-- Índices de tabela `product_sales`
--
ALTER TABLE `product_sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_sales_vendor` (`vendor_id`),
  ADD KEY `fk_product_sales_product` (`product_id`);

--
-- Índices de tabela `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_role_permission` (`role`,`permission`);

--
-- Índices de tabela `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_services_vendor` (`vendor_id`);

--
-- Índices de tabela `service_returns`
--
ALTER TABLE `service_returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_vendor` (`vendor_id`),
  ADD KEY `idx_appointment` (`appointment_id`),
  ADD KEY `idx_customer` (`vendor_id`,`customer_phone`),
  ADD KEY `idx_status` (`vendor_id`,`status`),
  ADD KEY `idx_expires` (`vendor_id`,`expires_at`);

--
-- Índices de tabela `vendors`
--
ALTER TABLE `vendors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_vendors_plan` (`plan_id`);

--
-- Índices de tabela `vendor_hours`
--
ALTER TABLE `vendor_hours`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vendor_hours_vendor` (`vendor_id`);

--
-- Índices de tabela `vendor_special_days`
--
ALTER TABLE `vendor_special_days`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_vendor_special_days_vendor` (`vendor_id`);

--
-- Índices de tabela `vendor_users`
--
ALTER TABLE `vendor_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_vendor_user` (`vendor_id`,`user_id`),
  ADD KEY `idx_vendor_users_user` (`user_id`);

--
-- Índices de tabela `waiting_list_entries`
--
ALTER TABLE `waiting_list_entries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_waiting_vendor` (`vendor_id`),
  ADD KEY `fk_waiting_service` (`service_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `financial_transactions`
--
ALTER TABLE `financial_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `notification_log`
--
ALTER TABLE `notification_log`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `notification_settings`
--
ALTER TABLE `notification_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `plans`
--
ALTER TABLE `plans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `platform_users`
--
ALTER TABLE `platform_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `product_sales`
--
ALTER TABLE `product_sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `role_permissions`
--
ALTER TABLE `role_permissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `services`
--
ALTER TABLE `services`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT de tabela `service_returns`
--
ALTER TABLE `service_returns`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendors`
--
ALTER TABLE `vendors`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `vendor_hours`
--
ALTER TABLE `vendor_hours`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de tabela `vendor_special_days`
--
ALTER TABLE `vendor_special_days`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `vendor_users`
--
ALTER TABLE `vendor_users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de tabela `waiting_list_entries`
--
ALTER TABLE `waiting_list_entries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `fk_appointments_client` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_appointments_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_appointments_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `clients`
--
ALTER TABLE `clients`
  ADD CONSTRAINT `fk_clients_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `financial_transactions`
--
ALTER TABLE `financial_transactions`
  ADD CONSTRAINT `fk_financial_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `appointments` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_financial_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_financial_sale` FOREIGN KEY (`product_sale_id`) REFERENCES `product_sales` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_financial_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `notification_log`
--
ALTER TABLE `notification_log`
  ADD CONSTRAINT `fk_notification_log_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `notification_settings`
--
ALTER TABLE `notification_settings`
  ADD CONSTRAINT `fk_notification_settings_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `product_sales`
--
ALTER TABLE `product_sales`
  ADD CONSTRAINT `fk_product_sales_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_product_sales_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `services`
--
ALTER TABLE `services`
  ADD CONSTRAINT `fk_services_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `vendors`
--
ALTER TABLE `vendors`
  ADD CONSTRAINT `fk_vendors_plan` FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_vendors_user` FOREIGN KEY (`user_id`) REFERENCES `platform_users` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `vendor_hours`
--
ALTER TABLE `vendor_hours`
  ADD CONSTRAINT `fk_vendor_hours_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `vendor_special_days`
--
ALTER TABLE `vendor_special_days`
  ADD CONSTRAINT `fk_vendor_special_days_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `vendor_users`
--
ALTER TABLE `vendor_users`
  ADD CONSTRAINT `fk_vendor_users_user` FOREIGN KEY (`user_id`) REFERENCES `platform_users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_vendor_users_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `waiting_list_entries`
--
ALTER TABLE `waiting_list_entries`
  ADD CONSTRAINT `fk_waiting_service` FOREIGN KEY (`service_id`) REFERENCES `services` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_waiting_vendor` FOREIGN KEY (`vendor_id`) REFERENCES `vendors` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
