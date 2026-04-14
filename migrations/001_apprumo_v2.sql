-- ============================================================
-- Apprumo — Migration v2.0
-- Execute no banco: u223253452_apprumo
-- ============================================================

-- ── 1. Retornos de serviços ──────────────────────────────────

ALTER TABLE services
    ADD COLUMN IF NOT EXISTS has_return      TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = possui retorno gratuito',
    ADD COLUMN IF NOT EXISTS return_quantity SMALLINT   NOT NULL DEFAULT 1 COMMENT 'Quantidade de retornos incluídos',
    ADD COLUMN IF NOT EXISTS return_days     SMALLINT   NOT NULL DEFAULT 30 COMMENT 'Prazo em dias para uso do retorno';

CREATE TABLE IF NOT EXISTS service_returns (
    id                    INT UNSIGNED NOT NULL AUTO_INCREMENT,
    vendor_id             INT UNSIGNED NOT NULL,
    appointment_id        INT UNSIGNED NOT NULL  COMMENT 'Atendimento original que gerou o retorno',
    service_id            INT UNSIGNED NOT NULL,
    customer_name         VARCHAR(160) NOT NULL DEFAULT '',
    customer_phone        VARCHAR(40)  NOT NULL DEFAULT '',
    quantity_total        SMALLINT     NOT NULL DEFAULT 1,
    quantity_used         SMALLINT     NOT NULL DEFAULT 0,
    expires_at            DATE         NOT NULL,
    return_appointment_id INT UNSIGNED          DEFAULT NULL COMMENT 'Agendamento do retorno',
    status ENUM('available','scheduled','used','expired') NOT NULL DEFAULT 'available',
    notes TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_vendor      (vendor_id),
    KEY idx_appointment (appointment_id),
    KEY idx_customer    (vendor_id, customer_phone),
    KEY idx_status      (vendor_id, status),
    KEY idx_expires     (vendor_id, expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 2. Permissões do Vendedor (seller) ───────────────────────
-- Somente se o projeto usa tabela de permissões dinâmicas

INSERT IGNORE INTO role_permissions (role, permission, created_at)
VALUES
    ('seller', 'clients.view',   NOW()),
    ('seller', 'clients.create', NOW()),
    ('seller', 'clients.edit',   NOW()),
    ('seller', 'agenda.view',    NOW()),
    ('seller', 'agenda.create',  NOW()),
    ('seller', 'agenda.edit',    NOW());

-- ── 3. Índices de performance para agenda ────────────────────

CREATE INDEX IF NOT EXISTS idx_appt_date_vendor
    ON appointments (vendor_id, appointment_date, start_time);

CREATE INDEX IF NOT EXISTS idx_appt_status
    ON appointments (vendor_id, status, appointment_date);

-- ── 4. Coluna end_time calculada (opcional) ──────────────────
-- Só aplicar se appointments tiver coluna duration_minutes
-- ALTER TABLE appointments
--     ADD COLUMN IF NOT EXISTS end_time TIME GENERATED ALWAYS AS
--         (ADDTIME(start_time, SEC_TO_TIME(duration_minutes * 60))) VIRTUAL;
