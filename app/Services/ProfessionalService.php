<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use RuntimeException;

final class ProfessionalService
{
    public static function listByVendor(int $vendorId): array
    {
        return Database::select(
            'SELECT p.*, u.email, u.full_name
             FROM professionals p
             INNER JOIN platform_users u ON u.id = p.user_id
             WHERE p.vendor_id = :vendor_id AND p.is_active = 1
             ORDER BY p.name ASC',
            ['vendor_id' => $vendorId]
        );
    }

    public static function create(int $vendorId, array $data): int
    {
        $name = trim((string) ($data['name'] ?? ''));
        $email = trim((string) ($data['email'] ?? ''));
        $phone = trim((string) ($data['phone'] ?? ''));
        $color = trim((string) ($data['color'] ?? '#0e2b47'));
        $commissionRate = (float) ($data['commission_rate'] ?? 0);

        if ($name === '' || $email === '') {
            throw new RuntimeException('Nome e e-mail são obrigatórios.');
        }

        // Verificar se usuário existe
        $user = Database::selectOne(
            'SELECT id FROM platform_users WHERE email = :email LIMIT 1',
            ['email' => $email]
        );

        if (!$user) {
            throw new RuntimeException('Usuário não encontrado com este e-mail.');
        }

        // Verificar se já é profissional deste vendor
        $existing = Database::selectOne(
            'SELECT id FROM professionals WHERE vendor_id = :vendor_id AND user_id = :user_id LIMIT 1',
            ['vendor_id' => $vendorId, 'user_id' => $user['id']]
        );

        if ($existing) {
            throw new RuntimeException('Este usuário já é um profissional deste negócio.');
        }

        Database::statement(
            'INSERT INTO professionals (vendor_id, user_id, name, email, phone, color, commission_rate, created_at, updated_at)
             VALUES (:vendor_id, :user_id, :name, :email, :phone, :color, :commission_rate, NOW(), NOW())',
            [
                'vendor_id' => $vendorId,
                'user_id' => $user['id'],
                'name' => $name,
                'email' => $email,
                'phone' => $phone ?: null,
                'color' => $color,
                'commission_rate' => $commissionRate,
            ]
        );

        $professionalId = Database::lastInsertId();

        // Criar disponibilidade padrão (segunda a sexta, 8h-18h)
        $defaultAvailability = [
            ['day_of_week' => 1, 'start_time' => '08:00:00', 'end_time' => '18:00:00'], // Segunda
            ['day_of_week' => 2, 'start_time' => '08:00:00', 'end_time' => '18:00:00'], // Terça
            ['day_of_week' => 3, 'start_time' => '08:00:00', 'end_time' => '18:00:00'], // Quarta
            ['day_of_week' => 4, 'start_time' => '08:00:00', 'end_time' => '18:00:00'], // Quinta
            ['day_of_week' => 5, 'start_time' => '08:00:00', 'end_time' => '18:00:00'], // Sexta
        ];

        foreach ($defaultAvailability as $availability) {
            Database::statement(
                'INSERT INTO professional_availability (professional_id, day_of_week, start_time, end_time, is_active, created_at, updated_at)
                 VALUES (:professional_id, :day_of_week, :start_time, :end_time, 1, NOW(), NOW())',
                [
                    'professional_id' => $professionalId,
                    'day_of_week' => $availability['day_of_week'],
                    'start_time' => $availability['start_time'],
                    'end_time' => $availability['end_time'],
                ]
            );
        }

        return $professionalId;
    }

    public static function update(int $vendorId, int $professionalId, array $data): void
    {
        $professional = self::findById($vendorId, $professionalId);
        if (!$professional) {
            throw new RuntimeException('Profissional não encontrado.');
        }

        $name = trim((string) ($data['name'] ?? ''));
        $phone = trim((string) ($data['phone'] ?? ''));
        $color = trim((string) ($data['color'] ?? '#0e2b47'));
        $commissionRate = (float) ($data['commission_rate'] ?? 0);

        if ($name === '') {
            throw new RuntimeException('Nome é obrigatório.');
        }

        Database::statement(
            'UPDATE professionals 
             SET name = :name, phone = :phone, color = :color, commission_rate = :commission_rate, updated_at = NOW()
             WHERE id = :id AND vendor_id = :vendor_id',
            [
                'id' => $professionalId,
                'vendor_id' => $vendorId,
                'name' => $name,
                'phone' => $phone ?: null,
                'color' => $color,
                'commission_rate' => $commissionRate,
            ]
        );
    }

    public static function toggle(int $vendorId, int $professionalId): void
    {
        $professional = self::findById($vendorId, $professionalId);
        if (!$professional) {
            throw new RuntimeException('Profissional não encontrado.');
        }

        $newStatus = !(int) $professional['is_active'];

        Database::statement(
            'UPDATE professionals 
             SET is_active = :is_active, updated_at = NOW()
             WHERE id = :id AND vendor_id = :vendor_id',
            [
                'id' => $professionalId,
                'vendor_id' => $vendorId,
                'is_active' => $newStatus,
            ]
        );
    }

    public static function delete(int $vendorId, int $professionalId): void
    {
        $professional = self::findById($vendorId, $professionalId);
        if (!$professional) {
            throw new RuntimeException('Profissional não encontrado.');
        }

        // Verificar se existem agendamentos futuros
        $futureAppointments = Database::selectOne(
            'SELECT COUNT(*) AS total 
             FROM appointments 
             WHERE professional_id = :professional_id 
               AND appointment_date >= CURDATE() 
               AND status NOT IN ("cancelled", "no_show")',
            ['professional_id' => $professionalId]
        );

        if ((int) $futureAppointments['total'] > 0) {
            throw new RuntimeException('Não é possível excluir um profissional com agendamentos futuros.');
        }

        Database::transaction(function () use ($professionalId): void {
            Database::statement('DELETE FROM professional_exceptions WHERE professional_id = :professional_id', [
                'professional_id' => $professionalId,
            ]);

            Database::statement('DELETE FROM professional_availability WHERE professional_id = :professional_id', [
                'professional_id' => $professionalId,
            ]);

            Database::statement('DELETE FROM professionals WHERE id = :professional_id', [
                'professional_id' => $professionalId,
            ]);
        });
    }

    public static function findById(int $vendorId, int $professionalId): ?array
    {
        return Database::selectOne(
            'SELECT p.*, u.email, u.full_name
             FROM professionals p
             INNER JOIN platform_users u ON u.id = p.user_id
             WHERE p.id = :id AND p.vendor_id = :vendor_id
             LIMIT 1',
            ['id' => $professionalId, 'vendor_id' => $vendorId]
        );
    }

    public static function getAvailability(int $professionalId): array
    {
        return Database::select(
            'SELECT * FROM professional_availability 
             WHERE professional_id = :professional_id AND is_active = 1
             ORDER BY day_of_week ASC',
            ['professional_id' => $professionalId]
        );
    }

    public static function updateAvailability(int $vendorId, int $professionalId, array $availabilityData): void
    {
        $professional = self::findById($vendorId, $professionalId);
        if (!$professional) {
            throw new RuntimeException('Profissional não encontrado.');
        }

        Database::transaction(function () use ($professionalId, $availabilityData): void {
            // Remover disponibilidades existentes
            Database::statement('DELETE FROM professional_availability WHERE professional_id = :professional_id', [
                'professional_id' => $professionalId,
            ]);

            // Inserir novas disponibilidades
            foreach ($availabilityData as $data) {
                $dayOfWeek = (int) ($data['day_of_week'] ?? 0);
                $startTime = trim((string) ($data['start_time'] ?? ''));
                $endTime = trim((string) ($data['end_time'] ?? ''));
                $isActive = (int) ($data['is_active'] ?? 1);

                if ($dayOfWeek < 0 || $dayOfWeek > 6) {
                    continue;
                }

                if ($isActive && $startTime !== '' && $endTime !== '') {
                    Database::statement(
                        'INSERT INTO professional_availability (professional_id, day_of_week, start_time, end_time, is_active, created_at, updated_at)
                         VALUES (:professional_id, :day_of_week, :start_time, :end_time, :is_active, NOW(), NOW())',
                        [
                            'professional_id' => $professionalId,
                            'day_of_week' => $dayOfWeek,
                            'start_time' => $startTime,
                            'end_time' => $endTime,
                            'is_active' => $isActive,
                        ]
                    );
                }
            }
        });
    }

    public static function getExceptions(int $professionalId, string $startDate, string $endDate): array
    {
        return Database::select(
            'SELECT * FROM professional_exceptions 
             WHERE professional_id = :professional_id 
               AND exception_date BETWEEN :start_date AND :end_date
             ORDER BY exception_date ASC',
            [
                'professional_id' => $professionalId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]
        );
    }

    public static function addException(int $vendorId, int $professionalId, array $data): void
    {
        $professional = self::findById($vendorId, $professionalId);
        if (!$professional) {
            throw new RuntimeException('Profissional não encontrado.');
        }

        $exceptionDate = trim((string) ($data['exception_date'] ?? ''));
        $isAvailable = (int) ($data['is_available'] ?? 1);
        $startTime = trim((string) ($data['start_time'] ?? ''));
        $endTime = trim((string) ($data['end_time'] ?? ''));
        $reason = trim((string) ($data['reason'] ?? ''));

        if ($exceptionDate === '') {
            throw new RuntimeException('Data da exceção é obrigatória.');
        }

        if ($isAvailable && ($startTime === '' || $endTime === '')) {
            throw new RuntimeException('Horários são obrigatórios quando disponível.');
        }

        Database::statement(
            'INSERT INTO professional_exceptions (professional_id, exception_date, is_available, start_time, end_time, reason, created_at, updated_at)
             VALUES (:professional_id, :exception_date, :is_available, :start_time, :end_time, :reason, NOW(), NOW())
             ON DUPLICATE KEY UPDATE 
             is_available = VALUES(is_available),
             start_time = VALUES(start_time),
             end_time = VALUES(end_time),
             reason = VALUES(reason),
             updated_at = NOW()',
            [
                'professional_id' => $professionalId,
                'exception_date' => $exceptionDate,
                'is_available' => $isAvailable,
                'start_time' => $isAvailable ? $startTime : null,
                'end_time' => $isAvailable ? $endTime : null,
                'reason' => $reason ?: null,
            ]
        );
    }

    public static function deleteException(int $vendorId, int $professionalId, string $exceptionDate): void
    {
        $professional = self::findById($vendorId, $professionalId);
        if (!$professional) {
            throw new RuntimeException('Profissional não encontrado.');
        }

        Database::statement(
            'DELETE FROM professional_exceptions 
             WHERE professional_id = :professional_id AND exception_date = :exception_date',
            [
                'professional_id' => $professionalId,
                'exception_date' => $exceptionDate,
            ]
        );
    }
}
