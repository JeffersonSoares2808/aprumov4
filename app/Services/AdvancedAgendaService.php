<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use RuntimeException;

final class AdvancedAgendaService
{
    public static function getCalendarData(int $vendorId, string $view = 'week', string $startDate = null): array
    {
        $startDate = $startDate ?: date('Y-m-d');
        
        switch ($view) {
            case 'day':
                return self::getDayView($vendorId, $startDate);
            case 'month':
                return self::getMonthView($vendorId, $startDate);
            case 'week':
            default:
                return self::getWeekView($vendorId, $startDate);
        }
    }

    private static function getWeekView(int $vendorId, string $startDate): array
    {
        $weekDates = self::getWeekDates($startDate);
        $professionals = ProfessionalService::listByVendor($vendorId);
        
        $calendar = [];
        $timeSlots = self::generateTimeSlots('08:00', '20:00', 30);
        
        foreach ($professionals as $professional) {
            $professionalData = [
                'id' => $professional['id'],
                'name' => $professional['name'],
                'color' => $professional['color'],
                'slots' => []
            ];
            
            foreach ($weekDates as $date) {
                $appointments = self::getAppointmentsForProfessionalAndDate($professional['id'], $date);
                $availableSlots = self::getAvailableSlotsForProfessional($professional, $date);
                
                $professionalData['slots'][$date] = [
                    'date' => $date,
                    'appointments' => $appointments,
                    'available_slots' => $availableSlots,
                    'working_hours' => self::getWorkingHoursForProfessional($professional['id'], $date)
                ];
            }
            
            $calendar[] = $professionalData;
        }
        
        return [
            'view' => 'week',
            'start_date' => $weekDates[0],
            'end_date' => $weekDates[6],
            'dates' => $weekDates,
            'professionals' => $calendar,
            'time_slots' => $timeSlots,
            'summary' => self::getWeekSummary($vendorId, $weekDates)
        ];
    }

    private static function getDayView(int $vendorId, string $date): array
    {
        $professionals = ProfessionalService::listByVendor($vendorId);
        $timeSlots = self::generateTimeSlots('08:00', '20:00', 30);
        
        $calendar = [];
        
        foreach ($professionals as $professional) {
            $appointments = self::getAppointmentsForProfessionalAndDate($professional['id'], $date);
            $availableSlots = self::getAvailableSlotsForProfessional($professional, $date);
            
            $calendar[] = [
                'id' => $professional['id'],
                'name' => $professional['name'],
                'color' => $professional['color'],
                'appointments' => $appointments,
                'available_slots' => $availableSlots,
                'working_hours' => self::getWorkingHoursForProfessional($professional['id'], $date)
            ];
        }
        
        return [
            'view' => 'day',
            'date' => $date,
            'professionals' => $calendar,
            'time_slots' => $timeSlots,
            'summary' => self::getDaySummary($vendorId, $date)
        ];
    }

    private static function getMonthView(int $vendorId, string $startDate): array
    {
        $monthDates = self::getMonthDates($startDate);
        $professionals = ProfessionalService::listByVendor($vendorId);
        
        $calendar = [];
        
        foreach ($monthDates as $week) {
            $weekData = [];
            
            foreach ($professionals as $professional) {
                $professionalWeekData = [
                    'id' => $professional['id'],
                    'name' => $professional['name'],
                    'color' => $professional['color'],
                    'days' => []
                ];
                
                foreach ($week as $date) {
                    $appointmentCount = self::getAppointmentCountForProfessionalAndDate($professional['id'], $date);
                    $hasAvailability = self::hasAvailabilityForProfessional($professional['id'], $date);
                    
                    $professionalWeekData['days'][] = [
                        'date' => $date,
                        'appointment_count' => $appointmentCount,
                        'has_availability' => $hasAvailability,
                        'is_today' => $date === date('Y-m-d')
                    ];
                }
                
                $weekData[] = $professionalWeekData;
            }
            
            $calendar[] = [
                'week' => $week,
                'professionals' => $weekData
            ];
        }
        
        return [
            'view' => 'month',
            'start_date' => $monthDates[0][0] ?? $startDate,
            'end_date' => $monthDates[count($monthDates) - 1][6] ?? $startDate,
            'calendar' => $calendar,
            'summary' => self::getMonthSummary($vendorId, $startDate)
        ];
    }

    private static function getWeekDates(string $startDate): array
    {
        $dates = [];
        $timestamp = strtotime($startDate);
        $sunday = strtotime('last sunday', $timestamp);
        
        if (date('w', $timestamp) == 0) {
            $sunday = $timestamp;
        }
        
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('Y-m-d', strtotime('+' . $i . ' days', $sunday));
        }
        
        return $dates;
    }

    private static function getMonthDates(string $startDate): array
    {
        $dates = [];
        $firstDay = date('Y-m-01', strtotime($startDate));
        $lastDay = date('Y-m-t', strtotime($startDate));
        $startTimestamp = strtotime($firstDay);
        $endTimestamp = strtotime($lastDay);
        
        // Adjust to first Sunday
        $sunday = strtotime('last sunday', $startTimestamp);
        if (date('w', $startTimestamp) == 0) {
            $sunday = $startTimestamp;
        }
        
        $current = $sunday;
        $week = [];
        
        while ($current <= $endTimestamp || count($week) > 0) {
            $week[] = date('Y-m-d', $current);
            
            if (count($week) == 7) {
                $dates[] = $week;
                $week = [];
            }
            
            $current = strtotime('+1 day', $current);
            
            if ($current > $endTimestamp && count($week) > 0) {
                // Fill remaining days with empty strings
                while (count($week) < 7) {
                    $week[] = '';
                }
                $dates[] = $week;
                break;
            }
        }
        
        return $dates;
    }

    private static function generateTimeSlots(string $startTime, string $endTime, int $intervalMinutes): array
    {
        $slots = [];
        $current = strtotime($startTime);
        $end = strtotime($endTime);
        
        while ($current < $end) {
            $slots[] = date('H:i', $current);
            $current = strtotime('+' . $intervalMinutes . ' minutes', $current);
        }
        
        return $slots;
    }

    private static function getAppointmentsForProfessionalAndDate(int $professionalId, string $date): array
    {
        return Database::select(
            'SELECT a.*, s.title AS service_title, c.name AS client_name, c.phone AS client_phone
             FROM appointments a
             LEFT JOIN services s ON s.id = a.service_id
             LEFT JOIN clients c ON c.id = a.client_id
             WHERE a.professional_id = :professional_id 
               AND a.appointment_date = :date
               AND a.status NOT IN ("cancelled", "no_show")
             ORDER BY a.start_time ASC',
            ['professional_id' => $professionalId, 'date' => $date]
        );
    }

    private static function getAvailableSlotsForProfessional(array $professional, string $date): array
    {
        $workingHours = self::getWorkingHoursForProfessional($professional['id'], $date);
        
        if (!$workingHours) {
            return [];
        }
        
        $appointments = self::getAppointmentsForProfessionalAndDate($professional['id'], $date);
        $services = VendorService::services((int) $professional['vendor_id']);
        
        $slots = [];
        $current = strtotime($date . ' ' . $workingHours['start_time']);
        $endBoundary = strtotime($date . ' ' . $workingHours['end_time']);
        $nowBoundary = strtotime(date('Y-m-d H:i'));
        
        // Default slot duration (can be customized per service)
        $slotDuration = 30; // minutes
        $buffer = 15; // minutes between appointments
        
        while ($current < $endBoundary) {
            $slotStart = date('H:i:s', $current);
            $slotEnd = date('H:i:s', strtotime('+' . $slotDuration . ' minutes', $current));
            $slotEndTimestamp = strtotime($date . ' ' . $slotEnd);
            
            if ($slotEndTimestamp > $endBoundary) {
                break;
            }
            
            if ($date === date('Y-m-d') && $current < $nowBoundary) {
                $current = strtotime('+' . ($slotDuration + $buffer) . ' minutes', $current);
                continue;
            }
            
            // Check for conflicts
            $hasConflict = false;
            foreach ($appointments as $appointment) {
                $appointmentStart = strtotime($date . ' ' . $appointment['start_time']);
                $appointmentEnd = strtotime($date . ' ' . $appointment['end_time']);
                
                if (($current < $appointmentEnd) && ($slotEndTimestamp > $appointmentStart)) {
                    $hasConflict = true;
                    break;
                }
            }
            
            if (!$hasConflict) {
                $slots[] = [
                    'time' => date('H:i', $current),
                    'start_time' => $slotStart,
                    'end_time' => $slotEnd,
                    'duration' => $slotDuration
                ];
            }
            
            $current = strtotime('+' . ($slotDuration + $buffer) . ' minutes', $current);
        }
        
        return $slots;
    }

    private static function getWorkingHoursForProfessional(int $professionalId, string $date): ?array
    {
        // Check for exceptions first
        $exception = Database::selectOne(
            'SELECT * FROM professional_exceptions 
             WHERE professional_id = :professional_id AND exception_date = :date
             LIMIT 1',
            ['professional_id' => $professionalId, 'date' => $date]
        );
        
        if ($exception) {
            if (!(int) $exception['is_available']) {
                return null;
            }
            
            return [
                'start_time' => $exception['start_time'],
                'end_time' => $exception['end_time'],
                'is_exception' => true,
                'reason' => $exception['reason']
            ];
        }
        
        // Check regular availability
        $weekday = (int) date('w', strtotime($date));
        $availability = Database::selectOne(
            'SELECT * FROM professional_availability 
             WHERE professional_id = :professional_id AND day_of_week = :day_of_week AND is_active = 1
             LIMIT 1',
            ['professional_id' => $professionalId, 'day_of_week' => $weekday]
        );
        
        if (!$availability) {
            return null;
        }
        
        return [
            'start_time' => $availability['start_time'],
            'end_time' => $availability['end_time'],
            'is_exception' => false
        ];
    }

    private static function getAppointmentCountForProfessionalAndDate(int $professionalId, string $date): int
    {
        $result = Database::selectOne(
            'SELECT COUNT(*) AS count
             FROM appointments 
             WHERE professional_id = :professional_id 
               AND appointment_date = :date
               AND status NOT IN ("cancelled", "no_show")',
            ['professional_id' => $professionalId, 'date' => $date]
        );
        
        return (int) ($result['count'] ?? 0);
    }

    private static function hasAvailabilityForProfessional(int $professionalId, string $date): bool
    {
        $workingHours = self::getWorkingHoursForProfessional($professionalId, $date);
        return $workingHours !== null;
    }

    private static function getWeekSummary(int $vendorId, array $dates): array
    {
        $dateRange = "'" . implode("','", $dates) . "'";
        
        $stats = Database::selectOne(
            "SELECT 
                COUNT(*) AS total_appointments,
                SUM(CASE WHEN status = 'confirmed' THEN 1 ELSE 0 END) AS confirmed,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) AS cancelled,
                SUM(price) AS total_revenue
             FROM appointments 
             WHERE vendor_id = :vendor_id 
               AND appointment_date IN ($dateRange)
               AND status NOT IN ('no_show')",
            ['vendor_id' => $vendorId]
        );
        
        return [
            'total_appointments' => (int) ($stats['total_appointments'] ?? 0),
            'confirmed' => (int) ($stats['confirmed'] ?? 0),
            'completed' => (int) ($stats['completed'] ?? 0),
            'cancelled' => (int) ($stats['cancelled'] ?? 0),
            'total_revenue' => (float) ($stats['total_revenue'] ?? 0)
        ];
    }

    private static function getDaySummary(int $vendorId, string $date): array
    {
        $stats = Database::selectOne(
            'SELECT 
                COUNT(*) AS total_appointments,
                SUM(CASE WHEN status = "confirmed" THEN 1 ELSE 0 END) AS confirmed,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) AS cancelled,
                SUM(price) AS total_revenue
             FROM appointments 
             WHERE vendor_id = :vendor_id 
               AND appointment_date = :date
               AND status NOT IN ("no_show")',
            ['vendor_id' => $vendorId, 'date' => $date]
        );
        
        return [
            'total_appointments' => (int) ($stats['total_appointments'] ?? 0),
            'confirmed' => (int) ($stats['confirmed'] ?? 0),
            'completed' => (int) ($stats['completed'] ?? 0),
            'cancelled' => (int) ($stats['cancelled'] ?? 0),
            'total_revenue' => (float) ($stats['total_revenue'] ?? 0)
        ];
    }

    private static function getMonthSummary(int $vendorId, string $startDate): array
    {
        $firstDay = date('Y-m-01', strtotime($startDate));
        $lastDay = date('Y-m-t', strtotime($startDate));
        
        $stats = Database::selectOne(
            'SELECT 
                COUNT(*) AS total_appointments,
                SUM(CASE WHEN status = "confirmed" THEN 1 ELSE 0 END) AS confirmed,
                SUM(CASE WHEN status = "completed" THEN 1 ELSE 0 END) AS completed,
                SUM(CASE WHEN status = "cancelled" THEN 1 ELSE 0 END) AS cancelled,
                SUM(price) AS total_revenue
             FROM appointments 
             WHERE vendor_id = :vendor_id 
               AND appointment_date BETWEEN :start_date AND :end_date
               AND status NOT IN ("no_show")',
            [
                'vendor_id' => $vendorId,
                'start_date' => $firstDay,
                'end_date' => $lastDay
            ]
        );
        
        return [
            'total_appointments' => (int) ($stats['total_appointments'] ?? 0),
            'confirmed' => (int) ($stats['confirmed'] ?? 0),
            'completed' => (int) ($stats['completed'] ?? 0),
            'cancelled' => (int) ($stats['cancelled'] ?? 0),
            'total_revenue' => (float) ($stats['total_revenue'] ?? 0)
        ];
    }

    public static function createAppointmentWithProfessional(int $vendorId, array $data): int
    {
        $professionalId = (int) ($data['professional_id'] ?? 0);
        $serviceId = (int) ($data['service_id'] ?? 0);
        
        // Validate professional belongs to vendor
        $professional = ProfessionalService::findById($vendorId, $professionalId);
        if (!$professional) {
            throw new RuntimeException('Profissional não encontrado.');
        }
        
        // Validate service
        $service = Database::selectOne(
            'SELECT * FROM services WHERE id = :id AND vendor_id = :vendor_id LIMIT 1',
            ['id' => $serviceId, 'vendor_id' => $vendorId]
        );
        
        if (!$service) {
            throw new RuntimeException('Serviço não encontrado.');
        }
        
        $appointmentDate = trim((string) ($data['appointment_date'] ?? ''));
        $startTime = trim((string) ($data['start_time'] ?? ''));
        $customerName = trim((string) ($data['customer_name'] ?? ''));
        $customerPhone = trim((string) ($data['customer_phone'] ?? ''));
        $customerEmail = trim((string) ($data['customer_email'] ?? ''));
        
        if ($appointmentDate === '' || $startTime === '' || $customerName === '' || $customerPhone === '') {
            throw new RuntimeException('Preencha nome, telefone, serviço, data e horário.');
        }
        
        $durationMinutes = (int) $service['duration_minutes'];
        $price = isset($data['price']) && $data['price'] !== '' ? (float) $data['price'] : (float) $service['price'];
        $normalizedStart = self::normalizeTime($startTime);
        $endTime = date('H:i:s', strtotime($appointmentDate . ' ' . $normalizedStart . ' +' . $durationMinutes . ' minutes'));
        
        // Check availability
        $workingHours = self::getWorkingHoursForProfessional($professionalId, $appointmentDate);
        if (!$workingHours) {
            throw new RuntimeException('Profissional não está disponível nesta data.');
        }
        
        // Check if slot is within working hours
        $appointmentStart = strtotime($appointmentDate . ' ' . $normalizedStart);
        $appointmentEnd = strtotime($appointmentDate . ' ' . $endTime);
        $workStart = strtotime($appointmentDate . ' ' . $workingHours['start_time']);
        $workEnd = strtotime($appointmentDate . ' ' . $workingHours['end_time']);
        
        if ($appointmentStart < $workStart || $appointmentEnd > $workEnd) {
            throw new RuntimeException('Horário fora do expediente do profissional.');
        }
        
        // Check for conflicts
        if (self::hasProfessionalConflict($professionalId, $appointmentDate, $normalizedStart, $endTime)) {
            throw new RuntimeException('Já existe um atendimento ocupando esse horário.');
        }
        
        return Database::transaction(function () use (
            $vendorId,
            $professionalId,
            $serviceId,
            $service,
            $appointmentDate,
            $normalizedStart,
            $endTime,
            $durationMinutes,
            $price,
            $customerName,
            $customerEmail,
            $customerPhone,
            $data
        ): int {
            $clientId = self::upsertClient($vendorId, $customerName, $customerPhone, $customerEmail);
            
            Database::statement(
                'INSERT INTO appointments (
                    vendor_id, professional_id, service_id, client_id, customer_name, customer_email, customer_phone, 
                    appointment_date, start_time, end_time, duration_minutes, price, status, source, lgpd_consent, 
                    notes, created_at, updated_at
                 ) VALUES (
                    :vendor_id, :professional_id, :service_id, :client_id, :customer_name, :customer_email, :customer_phone, 
                    :appointment_date, :start_time, :end_time, :duration_minutes, :price, "confirmed", "manual", :lgpd_consent, 
                    :notes, NOW(), NOW()
                 )',
                [
                    'vendor_id' => $vendorId,
                    'professional_id' => $professionalId,
                    'service_id' => $serviceId,
                    'client_id' => $clientId,
                    'customer_name' => $customerName,
                    'customer_email' => $customerEmail !== '' ? $customerEmail : null,
                    'customer_phone' => $customerPhone,
                    'appointment_date' => $appointmentDate,
                    'start_time' => $normalizedStart,
                    'end_time' => $endTime,
                    'duration_minutes' => $durationMinutes,
                    'price' => $price,
                    'lgpd_consent' => isset($data['lgpd_consent']) ? 1 : 0,
                    'notes' => trim((string) ($data['notes'] ?? '')),
                ]
            );
            
            $appointmentId = Database::lastInsertId();
            self::syncFinancialTransaction($appointmentId);
            
            return $appointmentId;
        });
    }

    private static function hasProfessionalConflict(int $professionalId, string $date, string $startTime, string $endTime, int $ignoreId = 0): bool
    {
        $sql = 'SELECT id
                FROM appointments
                WHERE professional_id = :professional_id
                  AND appointment_date = :appointment_date
                  AND status NOT IN ("cancelled", "no_show")
                  AND start_time < :end_time
                  AND end_time > :start_time';
        
        $params = [
            'professional_id' => $professionalId,
            'appointment_date' => $date,
            'start_time' => $startTime,
            'end_time' => $endTime,
        ];
        
        if ($ignoreId > 0) {
            $sql .= ' AND id != :ignore_id';
            $params['ignore_id'] = $ignoreId;
        }
        
        return Database::selectOne($sql . ' LIMIT 1', $params) !== null;
    }

    private static function normalizeTime(string $time): string
    {
        $time = trim($time);
        if (preg_match('/^\d{2}:\d{2}$/', $time)) {
            return $time . ':00';
        }
        
        return date('H:i:s', strtotime($time));
    }

    private static function upsertClient(int $vendorId, string $name, string $phone, string $email = ''): int
    {
        $existing = Database::selectOne(
            'SELECT * FROM clients WHERE vendor_id = :vendor_id AND phone = :phone LIMIT 1',
            ['vendor_id' => $vendorId, 'phone' => $phone]
        );
        
        if ($existing) {
            Database::statement(
                'UPDATE clients
                 SET name = :name, email = :email, updated_at = NOW()
                 WHERE id = :id',
                [
                    'name' => $name,
                    'email' => $email !== '' ? $email : $existing['email'],
                    'id' => $existing['id'],
                ]
            );
            
            return (int) $existing['id'];
        }
        
        Database::statement(
            'INSERT INTO clients (vendor_id, name, phone, email, created_at, updated_at)
             VALUES (:vendor_id, :name, :phone, :email, NOW(), NOW())',
            [
                'vendor_id' => $vendorId,
                'name' => $name,
                'phone' => $phone,
                'email' => $email !== '' ? $email : null,
            ]
        );
        
        return Database::lastInsertId();
    }

    private static function syncFinancialTransaction(int $appointmentId): void
    {
        $appointment = Database::selectOne(
            'SELECT a.*, s.title AS service_title
             FROM appointments a
             LEFT JOIN services s ON s.id = a.service_id
             WHERE a.id = :id
             LIMIT 1',
            ['id' => $appointmentId]
        );
        
        if (!$appointment) {
            return;
        }
        
        $kind = in_array($appointment['status'], ['cancelled', 'no_show'], true) ? 'loss' : 'income';
        $status = match ($appointment['status']) {
            'completed' => 'paid',
            'cancelled', 'no_show' => 'cancelled',
            default => 'open',
        };
        
        $existing = Database::selectOne(
            'SELECT id FROM financial_transactions WHERE appointment_id = :appointment_id LIMIT 1',
            ['appointment_id' => $appointmentId]
        );
        
        $payload = [
            'vendor_id' => $appointment['vendor_id'],
            'appointment_id' => $appointmentId,
            'kind' => $kind,
            'source' => 'appointment',
            'title' => 'Agendamento',
            'description' => trim(($appointment['service_title'] ?? 'Serviço') . ' - ' . ($appointment['customer_name'] ?? 'Cliente')),
            'amount' => $appointment['price'],
            'status' => $status,
            'transaction_date' => $appointment['appointment_date'],
        ];
        
        if ($existing) {
            $updatePayload = [
                'kind' => $payload['kind'],
                'source' => $payload['source'],
                'title' => $payload['title'],
                'description' => $payload['description'],
                'amount' => $payload['amount'],
                'status' => $payload['status'],
                'transaction_date' => $payload['transaction_date'],
                'id' => $existing['id'],
            ];
            
            Database::statement(
                'UPDATE financial_transactions
                 SET kind = :kind,
                     source = :source,
                     title = :title,
                     description = :description,
                     amount = :amount,
                     status = :status,
                     transaction_date = :transaction_date,
                     updated_at = NOW()
                 WHERE id = :id',
                $updatePayload
            );
            
            return;
        }
        
        Database::statement(
            'INSERT INTO financial_transactions (
                vendor_id, appointment_id, kind, source, title, description, amount, status, transaction_date, created_at, updated_at
             ) VALUES (
                :vendor_id, :appointment_id, :kind, :source, :title, :description, :amount, :status, :transaction_date, NOW(), NOW()
             )',
            $payload
        );
    }
}
