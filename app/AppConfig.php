<?php
/**
 * Akses konfigurasi dari mana saja tanpa memuat ulang berkas config.
 */

class AppConfig
{
    private static array $config = [];

    public static function load(string $baseDir): void
    {
        self::$config = require $baseDir . '/app/config.php';
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $value = self::$config;

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }

        return $value;
    }

    public static function session(): array
    {
        return self::$config['session'] ?? ['name' => 'SMARTFINDER_SESS', 'lifetime' => 14400];
    }
}
