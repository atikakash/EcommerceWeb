<?php
/**
 * Admin Model
 * Handles admin-related database operations
 */

require_once __DIR__ . '/Database.php';

class Admin {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Login admin
     */
    public function login($username, $password) {
        $admin = $this->db->selectOne(
            "SELECT * FROM admins WHERE username = ? OR email = ?",
            [$username, $username]
        );

        if ($admin && password_verify($password, $admin['password'])) {
            return $admin;
        }

        return false;
    }

    /**
     * Get admin by ID
     */
    public function getById($id) {
        return $this->db->selectOne(
            "SELECT * FROM admins WHERE id = ?",
            [$id]
        );
    }

    /**
     * Get all admins
     */
    public function getAll() {
        return $this->db->select("SELECT * FROM admins ORDER BY created_at DESC");
    }
}
