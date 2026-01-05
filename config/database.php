<?php
// config/database.php

class Database
{
    private static $instance = null;
    private $pdo;

    private function __construct()
    {
        $host = env('DB_HOST');
        $db   = env('DB_NAME');
        $user = env('DB_USER');
        $pass = env('DB_PASS');

        $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";

        try {
            $this->pdo = new PDO(
                $dsn,
                $user,
                $pass,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            if (APP_DEBUG) {
                die("DB Connection Failed: " . $e->getMessage());
            } else {
                die("Database error.");
            }
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function pdo()
    {
        return $this->pdo;
    }
}
