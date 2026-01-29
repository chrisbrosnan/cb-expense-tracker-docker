<?php
namespace App;

use PDO;

class Database
{
    private static ?PDO $pdo = null;

    // Default configuration, in practice, load from env or config file
    private static array $config = [
        'DB_HOST' => 'mysql',
        'DB_NAME' => 'app',
        'DB_USER' => 'app',
        'DB_PASS' => 'secret',
    ];

    public static function setConfig(array $config): void
    {
        self::$config = $config;
    }

    public static function getConfig(): array
    {
        return self::$config;
    }

    public static function getConnection(): PDO
    {
        if (self::$pdo === null) {
            self::$pdo = new PDO(
                'mysql:host=' . self::$config['DB_HOST'] . ';dbname=' . self::$config['DB_NAME'],
                self::$config['DB_USER'],
                self::$config['DB_PASS'],
                [\PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION]
            );
        }
        return self::$pdo;
    }
}
