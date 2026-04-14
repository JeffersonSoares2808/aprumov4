<?php
/**
 * Apprumo — Migration: Retornos de Serviços + Fix Permissões Vendedor
 * 
 * COMO APLICAR:
 * 1. Execute este SQL no seu banco de dados (phpMyAdmin ou terminal MySQL)
 * 2. Substitua o arquivo de permissões conforme instruído abaixo
 * 
 * Banco: u223253452_apprumo
 */

// ============================================================
// SQL — Copie e execute no banco de dados
// ============================================================
$sql = <<<SQL

-- ── 1. Retornos de serviços ──────────────────────────────────
-- Adiciona colunas na tabela services (se ainda não existirem)

ALTER TABLE services
    ADD COLUMN IF NOT EXISTS has_return        TINYINT(1)   NOT NULL DEFAULT 0       COMMENT '1 = serviço possui retorno gratuito',
    ADD COLUMN IF NOT EXISTS return_quantity   SMALLINT     NOT NULL DEFAULT 1       COMMENT 'Número de retornos incluídos',
    ADD COLUMN IF NOT EXISTS return_days       SMALLINT     NOT NULL DEFAULT 30      COMMENT 'Prazo em dias para usar o retorno';

-- Tabela de retornos vinculados a atendimentos
CREATE TABLE IF NOT EXISTS service_returns (
    id                  INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    vendor_id           INT UNSIGNED    NOT NULL,
    appointment_id      INT UNSIGNED    NOT NULL  COMMENT 'Atendimento original',
    service_id          INT UNSIGNED    NOT NULL,
    customer_name       VARCHAR(160)    NOT NULL  DEFAULT '',
    customer_phone      VARCHAR(40)     NOT NULL  DEFAULT '',
    quantity_total      SMALLINT        NOT NULL  DEFAULT 1,
    quantity_used       SMALLINT        NOT NULL  DEFAULT 0,
    expires_at          DATE            NOT NULL,
    return_appointment_id INT UNSIGNED            DEFAULT NULL COMMENT 'Agendamento de retorno, se marcado',
    status              ENUM('available','scheduled','used','expired') NOT NULL DEFAULT 'available',
    notes               TEXT,
    created_at          DATETIME        NOT NULL  DEFAULT CURRENT_TIMESTAMP,
    updated_at          DATETIME        NOT NULL  DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_vendor      (vendor_id),
    KEY idx_appointment (appointment_id),
    KEY idx_customer    (vendor_id, customer_phone),
    KEY idx_status      (vendor_id, status),
    KEY idx_expires     (vendor_id, expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ── 2. Fix permissões do Vendedor ───────────────────────────
-- Garante que o papel 'seller' pode criar e editar clientes

-- Verifica se a tabela de permissões existe e insere/atualiza
INSERT IGNORE INTO role_permissions (role, permission, created_at)
VALUES
    ('seller', 'clients.view',   NOW()),
    ('seller', 'clients.create', NOW()),
    ('seller', 'clients.edit',   NOW());

-- Alternativa: se não houver tabela role_permissions, 
-- o ajuste é feito diretamente no PHP (ver arquivo de permissões abaixo)

-- ── 3. Agenda contínua — índices de performance ─────────────
-- Garante queries rápidas para busca por data (agenda)

ALTER TABLE appointments
    ADD COLUMN IF NOT EXISTS end_time TIME GENERATED ALWAYS AS 
        (ADDTIME(start_time, SEC_TO_TIME(duration_minutes * 60))) VIRTUAL
        COMMENT 'Hora de término calculada automaticamente';

-- Índices para agenda
CREATE INDEX IF NOT EXISTS idx_appointments_date_vendor 
    ON appointments (vendor_id, appointment_date, start_time);

CREATE INDEX IF NOT EXISTS idx_appointments_status 
    ON appointments (vendor_id, status, appointment_date);

SQL;

echo "SQL para executar no banco de dados:\n\n";
echo $sql;
?>
