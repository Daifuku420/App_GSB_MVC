<?php
namespace App\Config;

use PDO;
use PDOException;

class Database
{
    private static ?PDO $instance = null;

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $host = $_ENV['DB_HOST'] ?? 'paulpax1.mysql.db';
            $port = $_ENV['DB_PORT'] ?? '3306';
            $db   = $_ENV['DB_NAME'] ?? 'paulpax1';
            $user = $_ENV['DB_USER'] ?? 'paulpax1';
            $pass = $_ENV['DB_PASS'] ?? 'GsbExam2026';

            try {
                self::$instance = new PDO(
                    "mysql:host={$host};port={$port};dbname={$db};charset=utf8mb4",
                    $user,
                    $pass
                );
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                self::$instance->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                self::$instance->setAttribute(PDO::ATTR_CASE, PDO::CASE_LOWER);
            } catch (PDOException $e) {
                die("Connexion à la base de données échouée : " . $e->getMessage());
            }
        }
        return self::$instance;
    }

    private function __construct() {}
    private function __clone() {}
}
