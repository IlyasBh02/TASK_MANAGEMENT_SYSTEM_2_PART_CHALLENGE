<?php
declare(strict_types=1);

namespace TASK_MANAGEMENT_SYSTEM\App\Core;

use PDO;
use PDOException;

class Database{
    private static ?Database $instance = null;
    private PDO $connection;

    /**
     * Private constructor (Singleton)
     */
    private function __construct(){
        $host = 'localhost';
        $db   = 'TASK_MANAGEMENT_SYSTEM'; 
        $user = 'root';
        $pass = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";

        try {
            $this->connection = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            throw new PDOException(
                "Database connection failed: " . $e->getMessage()
            );
        }
    }

    private function __clone() {}
    private function __wakeup() {}

    
    
    
    public static function getInstance(): Database{
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }


    public function getConnection(): PDO{
        return $this->connection;
    }
}
