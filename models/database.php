<?php
class Database {
    private PDO $conn;  // Explicitly declare the property


    public function __construct() {
        // Load environment variables with defaults
        $host = $_ENV['DB_HOST'] ?? 'db'; // 'db' matches docker-compose service name
        $db_name = $_ENV['DB_NAME'] ?? 'carocrate';
        $username = $_ENV['DB_USER'] ?? 'car_user';
        $password = $_ENV['DB_PASS'] ?? 'car_pass';
        $port = $_ENV['DB_PORT'] ?? '3306';

        // Verify we have all required values
        if (empty($host) || empty($db_name) || empty($username)) {
            throw new Exception("Missing required database configuration");
        }

        $dsn = "mysql:host=$host;port=$port;dbname=$db_name;charset=utf8mb4";

        try {
            $this->conn = new PDO(
                $dsn,
                $username,
                $password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch(PDOException $e) {
            error_log("Database connection failed: " . $e->getMessage());
            throw new Exception("Database connection failed. Please try again later.");
        }
    }
    public function query($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            // Log error in production
            error_log("Query error: " . $e->getMessage());
            return false;
        }
    }

    public function execute($sql, $params = []) {
        try {
            $stmt = $this->conn->prepare($sql);
            return $stmt->execute($params);
        } catch(PDOException $e) {
            // Log error in production
            error_log("Execute error: " . $e->getMessage());
            return false;
        }
    }

    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }
}
