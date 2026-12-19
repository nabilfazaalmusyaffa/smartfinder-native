<?php
/**
 * Pembungkus koneksi database memakai PDO (bukan ORM framework).
 * Semua query di aplikasi memakai prepared statement agar aman dari SQL injection.
 */

class Database
{
    private static ?PDO $pdo = null;

    public static function boot(array $config): void
    {
        self::$pdo = self::$pdo ?? self::connect($config);
    }

    public static function connect(array $config): ?PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            $config['host'],
            $config['port'],
            $config['name'],
            $config['charset']
        );

        try {
            return new PDO($dsn, $config['user'], $config['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('[SmartFinder] Koneksi database gagal: ' . $e->getMessage());
            return null;
        }
    }

    public static function pdo(): ?PDO
    {
        return self::$pdo;
    }

    /** Jalankan query dengan parameter terikat, kembalikan PDOStatement. */
    public static function run(string $sql, array $params = []): PDOStatement
    {
        $stmt = self::pdo()->prepare($sql);
        $stmt->execute($params);

        return $stmt;
    }

    public static function all(string $sql, array $params = []): array
    {
        return self::run($sql, $params)->fetchAll();
    }

    public static function first(string $sql, array $params = []): ?array
    {
        $row = self::run($sql, $params)->fetch();

        return $row === false ? null : $row;
    }

    public static function value(string $sql, array $params = []): mixed
    {
        $stmt = self::run($sql, $params);
        $value = $stmt->fetchColumn();

        return $value === false ? null : $value;
    }

    public static function insert(string $sql, array $params = []): int
    {
        self::run($sql, $params);

        return (int) self::pdo()->lastInsertId();
    }
}
