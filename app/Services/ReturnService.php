<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use RuntimeException;

/**
 * ReturnService — gerencia retornos gratuitos de serviços.
 *
 * Fluxo:
 *  1. Ao concluir atendimento → ReturnService::createFromAppointment()
 *  2. Cliente pode agendar retorno → ReturnService::scheduleReturn()
 *  3. Retorno vencido é marcado automaticamente → ReturnService::expireOld()
 */
final class ReturnService
{
    // ── Criação de retorno após atendimento ──────────────────

    /**
     * Cria registro de retorno se o serviço possui retorno incluído.
     * Chamado após conclusão do atendimento.
     */
    public static function createFromAppointment(int $vendorId, int $appointmentId): ?int
    {
        $appt = Database::selectOne(
            'SELECT a.*, s.has_return, s.return_quantity, s.return_days, s.title as service_title
             FROM appointments a
             JOIN services s ON s.id = a.service_id AND s.vendor_id = a.vendor_id
             WHERE a.id = :id AND a.vendor_id = :vendor_id
             LIMIT 1',
            ['id' => $appointmentId, 'vendor_id' => $vendorId]
        );

        if (!$appt || !$appt['has_return']) {
            return null;
        }

        // Verifica se já foi criado retorno para este atendimento
        $existing = Database::selectOne(
            'SELECT id FROM service_returns WHERE appointment_id = :id AND vendor_id = :vendor_id LIMIT 1',
            ['id' => $appointmentId, 'vendor_id' => $vendorId]
        );

        if ($existing) {
            return (int) $existing['id'];
        }

        $expiresAt = date('Y-m-d', strtotime("+{$appt['return_days']} days"));

        Database::statement(
            'INSERT INTO service_returns
                (vendor_id, appointment_id, service_id, customer_name, customer_phone,
                 quantity_total, quantity_used, expires_at, status, created_at, updated_at)
             VALUES
                (:vendor_id, :appointment_id, :service_id, :customer_name, :customer_phone,
                 :quantity_total, 0, :expires_at, "available", NOW(), NOW())',
            [
                'vendor_id'      => $vendorId,
                'appointment_id' => $appointmentId,
                'service_id'     => (int) $appt['service_id'],
                'customer_name'  => $appt['customer_name'] ?? '',
                'customer_phone' => $appt['customer_phone'] ?? '',
                'quantity_total' => (int) $appt['return_quantity'],
                'expires_at'     => $expiresAt,
            ]
        );

        return (int) Database::lastInsertId();
    }

    // ── Agendamento de retorno ────────────────────────────────

    /**
     * Vincula um agendamento de retorno ao registro de retorno.
     */
    public static function scheduleReturn(int $vendorId, int $returnId, int $returnAppointmentId): void
    {
        $ret = self::find($vendorId, $returnId);
        if (!$ret) {
            throw new RuntimeException('Retorno não encontrado.');
        }
        if ($ret['status'] === 'used' || $ret['status'] === 'expired') {
            throw new RuntimeException('Este retorno já foi utilizado ou expirou.');
        }
        if ($ret['quantity_used'] >= $ret['quantity_total']) {
            throw new RuntimeException('Quantidade de retornos esgotada.');
        }

        Database::statement(
            'UPDATE service_returns
             SET return_appointment_id = :appt_id, status = "scheduled", updated_at = NOW()
             WHERE id = :id AND vendor_id = :vendor_id',
            [
                'appt_id'   => $returnAppointmentId,
                'id'        => $returnId,
                'vendor_id' => $vendorId,
            ]
        );
    }

    /**
     * Marca retorno como utilizado.
     */
    public static function markUsed(int $vendorId, int $returnId): void
    {
        $ret = self::find($vendorId, $returnId);
        if (!$ret) {
            throw new RuntimeException('Retorno não encontrado.');
        }

        $newUsed = (int) $ret['quantity_used'] + 1;
        $status  = $newUsed >= (int) $ret['quantity_total'] ? 'used' : 'available';

        Database::statement(
            'UPDATE service_returns
             SET quantity_used = :used, status = :status, updated_at = NOW()
             WHERE id = :id AND vendor_id = :vendor_id',
            [
                'used'      => $newUsed,
                'status'    => $status,
                'id'        => $returnId,
                'vendor_id' => $vendorId,
            ]
        );
    }

    // ── Consultas ─────────────────────────────────────────────

    public static function find(int $vendorId, int $returnId): ?array
    {
        return Database::selectOne(
            'SELECT r.*, s.title as service_title
             FROM service_returns r
             LEFT JOIN services s ON s.id = r.service_id
             WHERE r.id = :id AND r.vendor_id = :vendor_id
             LIMIT 1',
            ['id' => $returnId, 'vendor_id' => $vendorId]
        );
    }

    /**
     * Lista retornos disponíveis/pendentes do vendor.
     */
    public static function listActive(int $vendorId, int $limit = 50, int $offset = 0): array
    {
        return Database::select(
            "SELECT r.*, s.title as service_title,
                    a.appointment_date as original_date,
                    a.start_time as original_time
             FROM service_returns r
             LEFT JOIN services s ON s.id = r.service_id
             LEFT JOIN appointments a ON a.id = r.appointment_id
             WHERE r.vendor_id = :vendor_id
               AND r.status IN ('available', 'scheduled')
               AND r.expires_at >= CURDATE()
             ORDER BY r.expires_at ASC
             LIMIT :limit OFFSET :offset",
            ['vendor_id' => $vendorId, 'limit' => $limit, 'offset' => $offset]
        );
    }

    /**
     * Busca retornos disponíveis por telefone do cliente.
     */
    public static function findByPhone(int $vendorId, string $phone): array
    {
        return Database::select(
            "SELECT r.*, s.title as service_title
             FROM service_returns r
             LEFT JOIN services s ON s.id = r.service_id
             WHERE r.vendor_id = :vendor_id
               AND r.customer_phone = :phone
               AND r.status IN ('available', 'scheduled')
               AND r.expires_at >= CURDATE()
             ORDER BY r.expires_at ASC",
            ['vendor_id' => $vendorId, 'phone' => $phone]
        );
    }

    /**
     * Expira retornos vencidos — rodar via cron diário.
     */
    public static function expireOld(): int
    {
        Database::statement(
            "UPDATE service_returns
             SET status = 'expired', updated_at = NOW()
             WHERE status IN ('available', 'scheduled')
               AND expires_at < CURDATE()"
        );

        return (int) Database::selectOne('SELECT ROW_COUNT() AS n')['n'];
    }

    /**
     * Conta retornos disponíveis para exibir no dashboard.
     */
    public static function countActive(int $vendorId): int
    {
        $row = Database::selectOne(
            "SELECT COUNT(*) AS n FROM service_returns
             WHERE vendor_id = :vendor_id
               AND status IN ('available', 'scheduled')
               AND expires_at >= CURDATE()",
            ['vendor_id' => $vendorId]
        );
        return (int) ($row['n'] ?? 0);
    }
}
