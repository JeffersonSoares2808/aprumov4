<?php

declare(strict_types=1);

namespace App\Core;

final class Cache
{
    private static array $cache = [];
    private static array $ttl = [];
    private static ?string $driver = null;
    private static ?array $config = null;

    public static function initialize(?array $config = null): void
    {
        self::$config = $config ?? [
            'driver' => 'array', // array, file, redis
            'ttl' => 3600, // 1 hour default
            'prefix' => 'apprumo_',
            'file_path' => __DIR__ . '/../../storage/cache/',
        ];

        self::$driver = self::$config['driver'];

        if (self::$driver === 'file') {
            self::ensureCacheDirectory();
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $prefixedKey = self::$config['prefix'] . $key;

        switch (self::$driver) {
            case 'array':
                return self::getFromArray($prefixedKey, $default);
            case 'file':
                return self::getFromFile($prefixedKey, $default);
            case 'redis':
                return self::getFromRedis($prefixedKey, $default);
            default:
                return $default;
        }
    }

    public static function set(string $key, mixed $value, ?int $ttl = null): bool
    {
        $prefixedKey = self::$config['prefix'] . $key;
        $ttl = $ttl ?? self::$config['ttl'];

        switch (self::$driver) {
            case 'array':
                return self::setInArray($prefixedKey, $value, $ttl);
            case 'file':
                return self::setInFile($prefixedKey, $value, $ttl);
            case 'redis':
                return self::setInRedis($prefixedKey, $value, $ttl);
            default:
                return false;
        }
    }

    public static function delete(string $key): bool
    {
        $prefixedKey = self::$config['prefix'] . $key;

        switch (self::$driver) {
            case 'array':
                return self::deleteFromArray($prefixedKey);
            case 'file':
                return self::deleteFromFile($prefixedKey);
            case 'redis':
                return self::deleteFromRedis($prefixedKey);
            default:
                return false;
        }
    }

    public static function clear(): bool
    {
        switch (self::$driver) {
            case 'array':
                self::$cache = [];
                self::$ttl = [];
                return true;
            case 'file':
                return self::clearFromFile();
            case 'redis':
                return self::clearFromRedis();
            default:
                return false;
        }
    }

    public static function remember(string $key, callable $callback, ?int $ttl = null): mixed
    {
        $value = self::get($key);
        
        if ($value !== null) {
            return $value;
        }

        $value = $callback();
        self::set($key, $value, $ttl);
        
        return $value;
    }

    public static function rememberForever(string $key, callable $callback): mixed
    {
        return self::remember($key, $callback, 86400 * 365); // 1 year
    }

    // Array driver implementation
    private static function getFromArray(string $key, mixed $default): mixed
    {
        if (!isset(self::$cache[$key])) {
            return $default;
        }

        if (isset(self::$ttl[$key]) && time() > self::$ttl[$key]) {
            unset(self::$cache[$key]);
            unset(self::$ttl[$key]);
            return $default;
        }

        return self::$cache[$key];
    }

    private static function setInArray(string $key, mixed $value, int $ttl): bool
    {
        self::$cache[$key] = $value;
        self::$ttl[$key] = time() + $ttl;
        return true;
    }

    private static function deleteFromArray(string $key): bool
    {
        unset(self::$cache[$key]);
        unset(self::$ttl[$key]);
        return true;
    }

    // File driver implementation
    private static function getFromFile(string $key, mixed $default): mixed
    {
        $filePath = self::getCacheFilePath($key);
        
        if (!file_exists($filePath)) {
            return $default;
        }

        $data = include $filePath;
        
        if (!is_array($data) || !isset($data['expires']) || time() > $data['expires']) {
            @unlink($filePath);
            return $default;
        }

        return $data['value'];
    }

    private static function setInFile(string $key, mixed $value, int $ttl): bool
    {
        $filePath = self::getCacheFilePath($key);
        $data = [
            'value' => $value,
            'expires' => time() + $ttl,
        ];

        $result = file_put_contents($filePath, '<?php return ' . var_export($data, true) . ';');
        
        return $result !== false;
    }

    private static function deleteFromFile(string $key): bool
    {
        $filePath = self::getCacheFilePath($key);
        return @unlink($filePath);
    }

    private static function clearFromFile(): bool
    {
        $cacheDir = self::$config['file_path'];
        $files = glob($cacheDir . '*.php');
        
        foreach ($files as $file) {
            @unlink($file);
        }
        
        return true;
    }

    // Redis driver implementation (placeholder)
    private static function getFromRedis(string $key, mixed $default): mixed
    {
        // Redis implementation would go here
        return $default;
    }

    private static function setInRedis(string $key, mixed $value, int $ttl): bool
    {
        // Redis implementation would go here
        return false;
    }

    private static function deleteFromRedis(string $key): bool
    {
        // Redis implementation would go here
        return false;
    }

    private static function clearFromRedis(): bool
    {
        // Redis implementation would go here
        return false;
    }

    // Helper methods
    private static function getCacheFilePath(string $key): string
    {
        return self::$config['file_path'] . md5($key) . '.php';
    }

    private static function ensureCacheDirectory(): void
    {
        $cacheDir = self::$config['file_path'];
        
        if (!is_dir($cacheDir)) {
            mkdir($cacheDir, 0755, true);
        }
    }

    // Cache warming methods
    public static function warmVendorCache(int $vendorId): void
    {
        // Cache vendor data
        self::remember("vendor.{$vendorId}", function () use ($vendorId) {
            return \App\Services\VendorService::findById($vendorId);
        }, 3600);

        // Cache vendor services
        self::remember("vendor.{$vendorId}.services", function () use ($vendorId) {
            return \App\Services\VendorService::services($vendorId);
        }, 3600);

        // Cache vendor professionals
        self::remember("vendor.{$vendorId}.professionals", function () use ($vendorId) {
            return \App\Services\ProfessionalService::listByVendor($vendorId);
        }, 3600);
    }

    public static function warmAppointmentCache(int $vendorId, string $date): void
    {
        // Cache appointments for date
        self::remember("vendor.{$vendorId}.appointments.{$date}", function () use ($vendorId, $date) {
            return \App\Services\AppointmentService::appointmentsForDate($vendorId, $date);
        }, 1800); // 30 minutes

        // Cache agenda data
        self::remember("vendor.{$vendorId}.agenda.{$date}", function () use ($vendorId, $date) {
            return \App\Services\AppointmentService::agendaData($vendorId, $date);
        }, 1800);
    }

    public static function invalidateVendorCache(int $vendorId): void
    {
        $patterns = [
            "vendor.{$vendorId}",
            "vendor.{$vendorId}.services",
            "vendor.{$vendorId}.professionals",
        ];

        foreach ($patterns as $pattern) {
            self::delete($pattern);
        }
    }

    public static function invalidateAppointmentCache(int $vendorId, string $date): void
    {
        self::delete("vendor.{$vendorId}.appointments.{$date}");
        self::delete("vendor.{$vendorId}.agenda.{$date}");
    }
}
