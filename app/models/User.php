<?php
/**
 * User Model
 * Handles user-related database operations
 */

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Helper.php';

class User {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Register a new user
     */
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        $data['created_at'] = date('Y-m-d H:i:s');

        return $this->db->insert('users', $data);
    }

    /**
     * Login user
     */
    public function login($email, $password) {
        $user = $this->db->selectOne(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        );

        if ($user && password_verify($password, $user['password'])) {
            return $user;
        }

        return false;
    }

    /**
     * Get user by ID
     */
    public function getById($id) {
        return $this->db->selectOne(
            "SELECT * FROM users WHERE id = ?",
            [$id]
        );
    }

    /**
     * Get user by email
     */
    public function getByEmail($email) {
        return $this->db->selectOne(
            "SELECT * FROM users WHERE email = ?",
            [$email]
        );
    }

    /**
     * Update user profile
     */
    public function update($id, $data) {
        if (isset($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        }

        $this->db->update('users', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Get all users (admin)
     */
    public function getAll($limit = 50, $offset = 0) {
        return $this->db->select(
            "SELECT * FROM users ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    /**
     * Count all users
     */
    public function count() {
        return $this->db->count('users');
    }

    /**
     * Check if email exists
     */
    public function emailExists($email, $exclude_id = null) {
        if ($exclude_id) {
            $user = $this->db->selectOne(
                "SELECT id FROM users WHERE email = ? AND id != ?",
                [$email, $exclude_id]
            );
        } else {
            $user = $this->db->selectOne(
                "SELECT id FROM users WHERE email = ?",
                [$email]
            );
        }

        return !empty($user);
    }
}
