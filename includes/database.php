<?php

declare(strict_types=1);

final class Database
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {
        if (self::$instance instanceof PDO) {
            return self::$instance;
        }

        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', DB_HOST, DB_PORT, DB_NAME);

        try {
            self::$instance = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
        } catch (PDOException $exception) {
            $driverMessage = strtolower($exception->getMessage());
            error_log('Forge database connection failed: ' . $exception->getMessage());

            $message = 'Database connection failed. Please review your PostgreSQL configuration.';

            if (str_contains($driverMessage, 'could not find driver')) {
                $message = 'Database connection failed. The PostgreSQL PHP driver is not loaded in the current web server runtime. On WAMP with PHP 8.3, enable pdo_pgsql and pgsql, then restart Apache or WAMP.';
            }

            throw new RuntimeException($message, 0, $exception);
        }

        return self::$instance;
    }

    public static function get(): PDO
    {
        return self::getInstance();
    }
}
