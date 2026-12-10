<?php

declare(strict_types=1);

namespace App\Persistence;

use PDO;

class MysqlConnectionProvider implements IConnectionProvider
{
    private static ?MysqlConnectionProvider $instance = null;
    private static bool $locked = false;
    private PDO $connection;

    private function __construct()
    {
        $host = $_ENV['DB_HOST'] ?? getenv('DB_HOST');
        $database = $_ENV['MYSQL_DATABASE'] ?? getenv('MYSQL_DATABASE');
        $username = $_ENV['MYSQL_USER'] ?? getenv('MYSQL_USER');
        $password = $_ENV['MYSQL_PASSWORD'] ?? getenv('MYSQL_PASSWORD');

        $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";
        $this->connection = new PDO(
            $dsn,
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    }

    public static function getInstance(): MysqlConnectionProvider
    {
        if (self::$instance === null && !self::$locked) {
            self::$locked = true;
            self::$instance = new self();
            self::$locked = false;
        }
        return self::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }

    private function __clone()
    {
    }

    private function __wakeup()
    {
    }
}
