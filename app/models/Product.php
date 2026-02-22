<?php
/**
 * Product Model
 * Handles product-related database operations
 */

require_once __DIR__ . '/Database.php';

class Product {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Create new product
     */
    public function create($data) {
        return $this->db->insert('products', $data);
    }

    /**
     * Get product by ID
     */
    public function getById($id) {
        return $this->db->selectOne(
            "SELECT p.*, c.name as category_name, c.slug as category_slug 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.id = ?",
            [$id]
        );
    }

    /**
     * Get product by slug
     */
    public function getBySlug($slug) {
        return $this->db->selectOne(
            "SELECT p.*, c.name as category_name, c.slug as category_slug 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.slug = ?",
            [$slug]
        );
    }

    /**
     * Update product
     */
    public function update($id, $data) {
        $this->db->update('products', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Delete product
     */
    public function delete($id) {
        $this->db->delete('products', 'id = :id', ['id' => $id]);
    }

    /**
     * Get all products with pagination
     */
    public function getAll($limit = 12, $offset = 0) {
        return $this->db->select(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             ORDER BY p.created_at DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    /**
     * Get all active products with pagination
     */
    public function getAllActive($limit = 12, $offset = 0) {
        return $this->db->select(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.status = 'active' 
             ORDER BY p.created_at DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    /**
     * Get featured products
     */
    public function getFeatured($limit = 8) {
        return $this->db->select(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.status = 'active' AND p.quantity > 0
             ORDER BY p.created_at DESC 
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get products by category
     */
    public function getByCategory($category_id, $limit = 12, $offset = 0) {
        return $this->db->select(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.category_id = ? AND p.status = 'active' 
             ORDER BY p.created_at DESC 
             LIMIT ? OFFSET ?",
            [$category_id, $limit, $offset]
        );
    }

    /**
     * Search products
     */
    public function search($keyword, $limit = 12, $offset = 0) {
        return $this->db->select(
            "SELECT p.*, c.name as category_name 
             FROM products p 
             LEFT JOIN categories c ON p.category_id = c.id 
             WHERE p.status = 'active' AND (p.name LIKE ? OR p.description LIKE ?) 
             ORDER BY p.created_at DESC 
             LIMIT ? OFFSET ?",
            ["%{$keyword}%", "%{$keyword}%", $limit, $offset]
        );
    }

    /**
     * Count all products
     */
    public function count() {
        return $this->db->count('products');
    }

    /**
     * Count active products
     */
    public function countActive() {
        return $this->db->count('products', "status = 'active'");
    }

    /**
     * Count products by category
     */
    public function countByCategory($category_id) {
        return $this->db->count('products', "category_id = ? AND status = 'active'", [$category_id]);
    }

    /**
     * Count search results
     */
    public function countSearch($keyword) {
        $result = $this->db->selectOne(
            "SELECT COUNT(*) as total FROM products 
             WHERE status = 'active' AND (name LIKE ? OR description LIKE ?)",
            ["%{$keyword}%", "%{$keyword}%"]
        );
        return $result['total'] ?? 0;
    }
}
