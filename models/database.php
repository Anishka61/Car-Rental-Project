<?php
class Database {
    private PDO $conn;  // Explicitly declare the property
    
    private string $host = '127.0.0.1';
    private string $db_name = 'carocrate';
    private string $username = 'car_user';
    private string $password = 'car_pass';
    private string $port = '3306';

    public function __construct() {
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};port={$this->port};dbname={$this->db_name}", 
                $this->username, 
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            error_log("Connection failed: " . $e->getMessage());
            throw $e;  // Re-throw the exception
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
