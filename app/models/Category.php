<?php
/**
 * Category Model
 * Handles category-related database operations
 */

require_once __DIR__ . '/Database.php';

class Category {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Create new category
     */
    public function create($data) {
        return $this->db->insert('categories', $data);
    }

    /**
     * Get category by ID
     */
    public function getById($id) {
        return $this->db->selectOne(
            "SELECT * FROM categories WHERE id = ?",
            [$id]
        );
    }

    /**
     * Get category by slug
     */
    public function getBySlug($slug) {
        return $this->db->selectOne(
            "SELECT * FROM categories WHERE slug = ?",
            [$slug]
        );
    }

    /**
     * Update category
     */
    public function update($id, $data) {
        $this->db->update('categories', $data, 'id = :id', ['id' => $id]);
    }

    /**
     * Delete category
     */
    public function delete($id) {
        $this->db->delete('categories', 'id = :id', ['id' => $id]);
    }

    /**
     * Get all categories
     */
    public function getAll() {
        return $this->db->select("SELECT * FROM categories ORDER BY name ASC");
    }

    /**
     * Get all active categories
     */
    public function getAllActive() {
        return $this->db->select(
            "SELECT c.*, COUNT(p.id) as product_count 
             FROM categories c 
             LEFT JOIN products p ON c.id = p.category_id AND p.status = 'active' 
             GROUP BY c.id 
             ORDER BY c.name ASC"
        );
    }

    /**
     * Count all categories
     */
    public function count() {
        return $this->db->count('categories');
    }

    /**
     * Check if name exists
     */
    public function nameExists($name, $exclude_id = null) {
        $sql = "SELECT id FROM categories WHERE name = ?";
        $params = [$name];

        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
        }

        $category = $this->db->selectOne($sql, $params);
        return !empty($category);
    }
}
