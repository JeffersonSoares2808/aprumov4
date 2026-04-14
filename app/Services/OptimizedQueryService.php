<?php

declare(strict_types=1);

namespace App\Services;

use App\Core\Cache;
use App\Core\Database;
use RuntimeException;

final class OptimizedQueryService
{
    // Cache TTL constants
    const CACHE_SHORT = 300;      // 5 minutes
    const CACHE_MEDIUM = 1800;    // 30 minutes
    const CACHE_LONG = 3600;      // 1 hour

    /**
     * Get paginated appointments with optimized query
     */
    public static function getPaginatedAppointments(int $vendorId, int $page = 1, int $limit = 20, array $filters = []): array
    {
        $cacheKey = "vendor.{$vendorId}.appointments.page." . md5(serialize($filters) . $page . $limit);
        
        return Cache::remember($cacheKey, function () use ($vendorId, $page, $limit, $filters) {
            $offset = ($page - 1) * $limit;
            
            $whereConditions = ['a.vendor_id = :vendor_id'];
            $params = ['vendor_id' => $vendorId];
            
            // Apply filters
            if (!empty($filters['status'])) {
                $whereConditions[] = 'a.status = :status';
                $params['status'] = $filters['status'];
            }
            
            if (!empty($filters['professional_id'])) {
                $whereConditions[] = 'a.professional_id = :professional_id';
                $params['professional_id'] = $filters['professional_id'];
            }
            
            if (!empty($filters['date_from'])) {
                $whereConditions[] = 'a.appointment_date >= :date_from';
                $params['date_from'] = $filters['date_from'];
            }
            
            if (!empty($filters['date_to'])) {
                $whereConditions[] = 'a.appointment_date <= :date_to';
                $params['date_to'] = $filters['date_to'];
            }
            
            $whereClause = implode(' AND ', $whereConditions);
            
            // Count query for pagination
            $countSql = "SELECT COUNT(*) as total 
                        FROM appointments a 
                        WHERE {$whereClause}";
            
            $totalResult = Database::selectOne($countSql, $params);
            $total = (int) ($totalResult['total'] ?? 0);
            
            // Data query with optimized joins
            $dataSql = "SELECT a.id, a.appointment_date, a.start_time, a.end_time, a.duration_minutes, 
                             a.price, a.status, a.source, a.created_at,
                             s.title as service_title, s.duration_minutes as service_duration,
                             c.name as client_name, c.phone as client_phone, c.email as client_email,
                             p.name as professional_name, p.color as professional_color
                      FROM appointments a
                      LEFT JOIN services s ON s.id = a.service_id
                      LEFT JOIN clients c ON c.id = a.client_id
                      LEFT JOIN professionals p ON p.id = a.professional_id
                      WHERE {$whereClause}
                      ORDER BY a.appointment_date DESC, a.start_time DESC
                      LIMIT :limit OFFSET :offset";
            
            $params['limit'] = $limit;
            $params['offset'] = $offset;
            
            $appointments = Database::select($dataSql, $params);
            
            return [
                'data' => $appointments,
                'pagination' => [
                    'current_page' => $page,
                    'per_page' => $limit,
                    'total' => $total,
                    'last_page' => max(1, (int) ceil($total / $limit)),
                    'from' => $offset + 1,
                    'to' => min($offset + $limit, $total),
                ]
            ];
        }, self::CACHE_MEDIUM);
    }

    /**
     * Get dashboard data with optimized queries and caching
     */
    public static function getDashboardData(int $vendorId): array
    {
        $cacheKey = "vendor.{$vendorId}.dashboard";
        
        return Cache::remember($cacheKey, function () use ($vendorId) {
            $today = date('Y-m-d');
            $monthStart = date('Y-m-01');
            $monthEnd = date('Y-m-t');
            
            // Use a single query with subqueries instead of multiple queries
            $dashboardSql = "
                SELECT 
                    -- Today's stats
                    (SELECT COUNT(*) FROM appointments 
                     WHERE vendor_id = :vendor_id AND appointment_date = :today) as today_total,
                    (SELECT COUNT(*) FROM appointments 
                     WHERE vendor_id = :vendor_id AND appointment_date = :today AND status = 'confirmed') as today_confirmed,
                    
                    -- Month stats
                    (SELECT COALESCE(SUM(price), 0) FROM appointments 
                     WHERE vendor_id = :vendor_id AND status = 'completed' 
                     AND appointment_date BETWEEN :month_start AND :month_end) as completed_revenue,
                    (SELECT COALESCE(SUM(price), 0) FROM appointments 
                     WHERE vendor_id = :vendor_id AND status IN ('cancelled', 'no_show') 
                     AND appointment_date BETWEEN :month_start AND :month_end) as month_losses,
                    
                    -- Other counts
                    (SELECT COUNT(*) FROM products 
                     WHERE vendor_id = :vendor_id AND stock_quantity <= min_stock_quantity) as low_stock_count,
                    (SELECT COUNT(*) FROM waiting_list_entries 
                     WHERE vendor_id = :vendor_id AND desired_date = :today) as waiting_count
            ";
            
            $params = [
                'vendor_id' => $vendorId,
                'today' => $today,
                'month_start' => $monthStart,
                'month_end' => $monthEnd,
            ];
            
            $stats = Database::selectOne($dashboardSql, $params);
            
            // Get upcoming appointments with optimized query
            $upcomingSql = "
                SELECT a.id, a.appointment_date, a.start_time, a.status,
                       s.title as service_title,
                       c.name as customer_name
                FROM appointments a
                LEFT JOIN services s ON s.id = a.service_id
                LEFT JOIN clients c ON c.id = a.client_id
                WHERE a.vendor_id = :vendor_id
                  AND CONCAT(a.appointment_date, ' ', a.start_time) >= NOW()
                  AND a.status IN ('confirmed', 'completed')
                ORDER BY a.appointment_date ASC, a.start_time ASC
                LIMIT 5
            ";
            
            $upcoming = Database::select($upcomingSql, ['vendor_id' => $vendorId]);
            
            return [
                'counts' => $stats + [
                    'today_total' => 0,
                    'today_confirmed' => 0,
                    'completed_revenue' => 0,
                    'month_losses' => 0,
                    'low_stock_count' => 0,
                    'waiting_count' => 0,
                ],
                'upcoming' => $upcoming,
            ];
        }, self::CACHE_SHORT);
    }

    /**
     * Get calendar data with optimized queries
     */
    public static function getCalendarData(int $vendorId, string $view, string $startDate): array
    {
        $cacheKey = "vendor.{$vendorId}.calendar.{$view}.{$startDate}";
        
        return Cache::remember($cacheKey, function () use ($vendorId, $view, $startDate) {
            $professionals = ProfessionalService::listByVendor($vendorId);
            
            if (empty($professionals)) {
                return [
                    'view' => $view,
                    'start_date' => $startDate,
                    'professionals' => [],
                    'dates' => [],
                    'summary' => []
                ];
            }
            
            // Get all relevant data in a single query per date range
            $dateRange = self::getDateRange($view, $startDate);
            
            $appointmentsSql = "
                SELECT a.*, s.title as service_title, c.name as client_name, c.phone as client_phone,
                       p.name as professional_name, p.color as professional_color, p.id as professional_id
                FROM appointments a
                LEFT JOIN services s ON s.id = a.service_id
                LEFT JOIN clients c ON c.id = a.client_id
                LEFT JOIN professionals p ON p.id = a.professional_id
                WHERE a.vendor_id = :vendor_id
                  AND a.appointment_date BETWEEN :start_date AND :end_date
                  AND a.status NOT IN ('cancelled', 'no_show')
                ORDER BY a.appointment_date, a.start_time
            ";
            
            $appointments = Database::select($appointmentsSql, [
                'vendor_id' => $vendorId,
                'start_date' => $dateRange['start'],
                'end_date' => $dateRange['end'],
            ]);
            
            // Group appointments by professional and date
            $groupedAppointments = [];
            foreach ($appointments as $appointment) {
                $professionalId = $appointment['professional_id'];
                $date = $appointment['appointment_date'];
                
                if (!isset($groupedAppointments[$professionalId])) {
                    $groupedAppointments[$professionalId] = [];
                }
                
                if (!isset($groupedAppointments[$professionalId][$date])) {
                    $groupedAppointments[$professionalId][$date] = [];
                }
                
                $groupedAppointments[$professionalId][$date][] = $appointment;
            }
            
            // Build calendar structure
            $calendarData = [
                'view' => $view,
                'start_date' => $dateRange['start'],
                'end_date' => $dateRange['end'],
                'dates' => $dateRange['dates'],
                'professionals' => [],
                'summary' => self::calculateSummary($appointments)
            ];
            
            foreach ($professionals as $professional) {
                $professionalData = [
                    'id' => $professional['id'],
                    'name' => $professional['name'],
                    'color' => $professional['color'],
                    'slots' => []
                ];
                
                foreach ($dateRange['dates'] as $date) {
                    $professionalAppointments = $groupedAppointments[$professional['id']][$date] ?? [];
                    $workingHours = ProfessionalService::getWorkingHoursForProfessional($professional['id'], $date);
                    $availableSlots = [];
                    
                    if ($workingHours) {
                        $availableSlots = AdvancedAgendaService::getAvailableSlotsForProfessional($professional, $date);
                    }
                    
                    $professionalData['slots'][$date] = [
                        'date' => $date,
                        'appointments' => $professionalAppointments,
                        'available_slots' => $availableSlots,
                        'working_hours' => $workingHours
                    ];
                }
                
                $calendarData['professionals'][] = $professionalData;
            }
            
            return $calendarData;
        }, self::CACHE_MEDIUM);
    }

    /**
     * Get financial data with optimized queries
     */
    public static function getFinancialData(int $vendorId, string $startDate, string $endDate): array
    {
        $cacheKey = "vendor.{$vendorId}.financial." . md5($startDate . $endDate);
        
        return Cache::remember($cacheKey, function () use ($vendorId, $startDate, $endDate) {
            // Single query for all financial data
            $financialSql = "
                SELECT 
                    DATE(transaction_date) as date,
                    kind,
                    status,
                    SUM(amount) as total_amount,
                    COUNT(*) as transaction_count
                FROM financial_transactions
                WHERE vendor_id = :vendor_id
                  AND transaction_date BETWEEN :start_date AND :end_date
                GROUP BY DATE(transaction_date), kind, status
                ORDER BY date DESC
            ";
            
            $transactions = Database::select($financialSql, [
                'vendor_id' => $vendorId,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ]);
            
            // Calculate summary
            $summary = [
                'total_income' => 0,
                'total_expense' => 0,
                'total_loss' => 0,
                'paid_amount' => 0,
                'pending_amount' => 0,
            ];
            
            foreach ($transactions as $transaction) {
                $amount = (float) $transaction['total_amount'];
                
                switch ($transaction['kind']) {
                    case 'income':
                        $summary['total_income'] += $amount;
                        break;
                    case 'expense':
                        $summary['total_expense'] += $amount;
                        break;
                    case 'loss':
                        $summary['total_loss'] += $amount;
                        break;
                }
                
                if ($transaction['status'] === 'paid') {
                    $summary['paid_amount'] += $amount;
                } else {
                    $summary['pending_amount'] += $amount;
                }
            }
            
            return [
                'transactions' => $transactions,
                'summary' => $summary,
                'period' => [
                    'start_date' => $startDate,
                    'end_date' => $endDate,
                ]
            ];
        }, self::CACHE_MEDIUM);
    }

    /**
     * Bulk insert for better performance
     */
    public static function bulkInsert(string $table, array $data): bool
    {
        if (empty($data)) {
            return false;
        }
        
        $columns = array_keys($data[0]);
        $placeholders = [];
        $values = [];
        
        foreach ($data as $row) {
            $rowPlaceholders = [];
            foreach ($columns as $column) {
                $rowPlaceholders[] = ':' . $column . '_' . count($values);
                $values[$column . '_' . count($values)] = $row[$column] ?? null;
            }
            $placeholders[] = '(' . implode(',', $rowPlaceholders) . ')';
        }
        
        $sql = sprintf(
            'INSERT INTO %s (%s) VALUES %s',
            $table,
            implode(',', $columns),
            implode(',', $placeholders)
        );
        
        return Database::statement($sql, $values);
    }

    /**
     * Get date range based on view type
     */
    private static function getDateRange(string $view, string $startDate): array
    {
        switch ($view) {
            case 'day':
                return [
                    'start' => $startDate,
                    'end' => $startDate,
                    'dates' => [$startDate]
                ];
                
            case 'week':
                $dates = [];
                $timestamp = strtotime($startDate);
                $sunday = strtotime('last sunday', $timestamp);
                if (date('w', $timestamp) == 0) {
                    $sunday = $timestamp;
                }
                
                for ($i = 0; $i < 7; $i++) {
                    $dates[] = date('Y-m-d', strtotime('+' . $i . ' days', $sunday));
                }
                
                return [
                    'start' => $dates[0],
                    'end' => $dates[6],
                    'dates' => $dates
                ];
                
            case 'month':
                $firstDay = date('Y-m-01', strtotime($startDate));
                $lastDay = date('Y-m-t', strtotime($startDate));
                
                return [
                    'start' => $firstDay,
                    'end' => $lastDay,
                    'dates' => self::getMonthDates($firstDay)
                ];
                
            default:
                return [
                    'start' => $startDate,
                    'end' => $startDate,
                    'dates' => [$startDate]
                ];
        }
    }

    /**
     * Get all dates in a month
     */
    private static function getMonthDates(string $startDate): array
    {
        $dates = [];
        $firstDay = new \DateTime($startDate);
        $lastDay = new \DateTime($firstDay->format('Y-m-t'));
        
        $period = new \DatePeriod($firstDay, new \DateInterval('P1D'), $lastDay->modify('+1 day'));
        
        foreach ($period as $date) {
            $dates[] = $date->format('Y-m-d');
        }
        
        return $dates;
    }

    /**
     * Calculate summary statistics
     */
    private static function calculateSummary(array $appointments): array
    {
        $summary = [
            'total_appointments' => count($appointments),
            'confirmed' => 0,
            'completed' => 0,
            'cancelled' => 0,
            'total_revenue' => 0,
        ];
        
        foreach ($appointments as $appointment) {
            $status = $appointment['status'];
            
            switch ($status) {
                case 'confirmed':
                    $summary['confirmed']++;
                    break;
                case 'completed':
                    $summary['completed']++;
                    $summary['total_revenue'] += (float) $appointment['price'];
                    break;
                case 'cancelled':
                    $summary['cancelled']++;
                    break;
            }
        }
        
        return $summary;
    }

    /**
     * Invalidate cache when data changes
     */
    public static function invalidateCache(int $vendorId, string $type = 'all'): void
    {
        switch ($type) {
            case 'appointments':
                Cache::invalidateAppointmentCache($vendorId, date('Y-m-d'));
                break;
            case 'dashboard':
                Cache::delete("vendor.{$vendorId}.dashboard");
                break;
            case 'calendar':
                // Clear calendar cache for all views
                $views = ['day', 'week', 'month'];
                foreach ($views as $view) {
                    for ($i = -7; $i <= 7; $i++) {
                        $date = date('Y-m-d', strtotime($i . ' days'));
                        Cache::delete("vendor.{$vendorId}.calendar.{$view}.{$date}");
                    }
                }
                break;
            case 'all':
            default:
                Cache::invalidateVendorCache($vendorId);
                break;
        }
    }
}
