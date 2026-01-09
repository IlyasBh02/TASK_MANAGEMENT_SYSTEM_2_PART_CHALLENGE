<?php

class Database{
    private static ?Database $instance = null;
    private PDO $pdo;

    private function __construct(){
        $dsn = "mysql:host=localhost;
                dbname=TASK_MANAGEMENT_SYSTEM;
                charset=utf8mb4";
        $this->pdo = new PDO($dsn, "root", "");
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public static function getInstance(): Database{
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection(): PDO{
        return $this->pdo; 
    }
}
