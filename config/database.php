<?php
/**
 * Database Configuration
 */
class Database {
    // Database credentials - change these according to your environment
    private $host = 'localhost';
    private $db_name = 'carocrate';
    private $username = 'root'; // Default XAMPP username
    private $password = '';     // Default XAMPP password (blank)
    private $conn;

    /**
     * Get the database connection
     */
    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $e) {
            // Log the error to a file
            error_log("Database Connection Error: " . $e->getMessage(), 0);
        }

        return $this->conn;
    }
}
