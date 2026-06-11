<?php

namespace BspEngine;

use PDO;

/**
 * Lazy PDO singleton for the SAP MM simulation database (sap_mm_portal).
 *
 * Reads connection details from the project's .env (DB_HOST, DB_PORT,
 * DB_DATABASE, DB_USERNAME, DB_PASSWORD), falling back to local defaults.
 * Analogous to the implicit DB connection a BSP application gets via
 * Open SQL against the SAP database.
 */
class Database
{
    private static ?PDO $connection = null;

    public static function connection(): PDO
    {
        if (self::$connection === null) {
            $config = self::loadConfig();

            $dsn = sprintf(
                'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
                $config['host'],
                $config['port'],
                $config['database']
            );

            self::$connection = new PDO($dsn, $config['username'], $config['password'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }

        return self::$connection;
    }

    /** @return array<string, string> */
    private static function loadConfig(): array
    {
        $config = [
            'host'     => '127.0.0.1',
            'port'     => '3306',
            'database' => 'sap_mm_portal',
            'username' => 'root',
            'password' => '',
        ];

        $envFile = PROJECT_ROOT . '/.env';

        if (!is_file($envFile)) {
            return $config;
        }

        $map = [
            'DB_HOST'     => 'host',
            'DB_PORT'     => 'port',
            'DB_DATABASE' => 'database',
            'DB_USERNAME' => 'username',
            'DB_PASSWORD' => 'password',
        ];

        foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = array_map('trim', explode('=', $line, 2));

            if (isset($map[$key])) {
                $config[$map[$key]] = trim($value, "\"' ");
            }
        }

        return $config;
    }
}
