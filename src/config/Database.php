<?php

class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    private function __construct()
    {
        $host     = getenv('DB_HOST') ?: 'db';
        $dbname   = getenv('DB_NAME') ?: 'integrator';
        $username = getenv('DB_USER') ?: 'integrator';
        $password = getenv('DB_PASSWORD') ?: 'integrator';

        $dsn = "mysql:host={$host};dbname={$dbname};charset=utf8mb4";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        $this->connection = new PDO($dsn, $username, $password, $options);
    }

    public static function getInstance(): static
    {
        if (static::$instance === null) {
            static::$instance = new static();
        }

        return static::$instance;
    }

    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
