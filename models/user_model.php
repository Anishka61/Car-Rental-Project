<?php
require_once 'database.php';

class UserModel {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function create($name, $email, $password) {
        // Check if email already exists
        if ($this->getUserByEmail($email)) {
            return false;
        }

        // Hash the password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $query = "INSERT INTO users (name, email, password) VALUES (?, ?, ?)";
        $params = [$name, $email, $hashed_password];

        return $this->db->execute($query, $params);
    }

    public function login($email, $password) {
        $user = $this->getUserByEmail($email);
        
        if ($user && password_verify($password, $user['password'])) {
            // Remove password from returned user data
            unset($user['password']);
            return $user;
        }

        return false;
    }

    public function getUserByEmail($email) {
        $query = "SELECT * FROM users WHERE email = ?";
        $params = [$email];
        
        $result = $this->db->query($query, $params);
        return $result ? $result[0] : false;
    }

    public function getById($id) {
        $query = "SELECT id, name, email, is_admin, created_at FROM users WHERE id = ?";
        $params = [$id];
        
        $result = $this->db->query($query, $params);
        return $result ? $result[0] : false;
    }

    public function update($id, $name, $email, $password = null) {
        // Check if email is being changed to one that already exists
        $current_user = $this->getById($id);
        if ($current_user['email'] !== $email && $this->getUserByEmail($email)) {
            return false;
        }

        if ($password) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $query = "UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?";
            $params = [$name, $email, $hashed_password, $id];
        } else {
            $query = "UPDATE users SET name = ?, email = ? WHERE id = ?";
            $params = [$name, $email, $id];
        }

        return $this->db->execute($query, $params);
    }
}
