<?php
/**
 * Cart Model
 * Handles cart-related database operations
 */

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Helper.php';

class Cart {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Add product to cart
     */
    public function add($product_id, $quantity = 1) {
        $user_id = get_user_id();
        $session_id = session_id();

        if ($user_id) {
            $existing = $this->db->selectOne(
                "SELECT * FROM carts WHERE user_id = ? AND product_id = ?",
                [$user_id, $product_id]
            );

            if ($existing) {
                $this->db->query(
                    "UPDATE carts SET quantity = quantity + ? WHERE id = ?",
                    [$quantity, $existing['id']]
                );
            } else {
                $this->db->query(
                    "INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, ?)",
                    [$user_id, $product_id, $quantity]
                );
            }
        } else {
            $existing = $this->db->selectOne(
                "SELECT * FROM carts WHERE session_id = ? AND product_id = ? AND user_id IS NULL",
                [$session_id, $product_id]
            );

            if ($existing) {
                $this->db->query(
                    "UPDATE carts SET quantity = quantity + ? WHERE id = ?",
                    [$quantity, $existing['id']]
                );
            } else {
                $this->db->query(
                    "INSERT INTO carts (session_id, product_id, quantity) VALUES (?, ?, ?)",
                    [$session_id, $product_id, $quantity]
                );
            }
        }
    }

    /**
     * Update cart item quantity
     */
    public function updateQuantity($cart_id, $quantity) {
        $user_id = get_user_id();
        $session_id = session_id();

        if ($quantity <= 0) {
            $this->remove($cart_id);
            return;
        }

        if ($user_id) {
            $this->db->query(
                "UPDATE carts SET quantity = ? WHERE id = ? AND user_id = ?",
                [$quantity, $cart_id, $user_id]
            );
        } else {
            $this->db->query(
                "UPDATE carts SET quantity = ? WHERE id = ? AND session_id = ? AND user_id IS NULL",
                [$quantity, $cart_id, $session_id]
            );
        }
    }

    /**
     * Remove item from cart
     */
    public function remove($cart_id) {
        $user_id = get_user_id();
        $session_id = session_id();

        if ($user_id) {
            $this->db->query(
                "DELETE FROM carts WHERE id = ? AND user_id = ?",
                [$cart_id, $user_id]
            );
        } else {
            $this->db->query(
                "DELETE FROM carts WHERE id = ? AND session_id = ? AND user_id IS NULL",
                [$cart_id, $session_id]
            );
        }
    }

    /**
     * Get cart items
     */
    public function getItems() {
        $user_id = get_user_id();
        $session_id = session_id();

        if ($user_id) {
            return $this->db->select(
                "SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.image, p.quantity as stock
                 FROM carts c
                 JOIN products p ON c.product_id = p.id
                 WHERE c.user_id = ?",
                [$user_id]
            );
        } else {
            return $this->db->select(
                "SELECT c.id as cart_id, c.quantity, p.id as product_id, p.name, p.price, p.image, p.quantity as stock
                 FROM carts c
                 JOIN products p ON c.product_id = p.id
                 WHERE c.session_id = ? AND c.user_id IS NULL",
                [$session_id]
            );
        }
    }

    /**
     * Get cart total
     */
    public function getTotal() {
        $items = $this->getItems();
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    /**
     * Get cart count
     */
    public function getCount() {
        $user_id = get_user_id();
        $session_id = session_id();

        if ($user_id) {
            $result = $this->db->selectOne(
                "SELECT SUM(quantity) as count FROM carts WHERE user_id = ?",
                [$user_id]
            );
        } else {
            $result = $this->db->selectOne(
                "SELECT SUM(quantity) as count FROM carts WHERE session_id = ? AND user_id IS NULL",
                [$session_id]
            );
        }

        return $result['count'] ?? 0;
    }

    /**
     * Clear cart
     */
    public function clear() {
        $user_id = get_user_id();
        $session_id = session_id();

        if ($user_id) {
            $this->db->query("DELETE FROM carts WHERE user_id = ?", [$user_id]);
        } else {
            $this->db->query("DELETE FROM carts WHERE session_id = ? AND user_id IS NULL", [$session_id]);
        }
    }

    /**
     * Migrate guest cart to user cart
     */
    public function migrateToUser($user_id) {
        $session_id = session_id();

        $guest_items = $this->db->select(
            "SELECT * FROM carts WHERE session_id = ? AND user_id IS NULL",
            [$session_id]
        );

        foreach ($guest_items as $item) {
            $existing = $this->db->selectOne(
                "SELECT * FROM carts WHERE user_id = ? AND product_id = ?",
                [$user_id, $item['product_id']]
            );

            if ($existing) {
                $this->db->query(
                    "UPDATE carts SET quantity = quantity + ? WHERE id = ?",
                    [$item['quantity'], $existing['id']]
                );
            } else {
                $this->db->query(
                    "INSERT INTO carts (user_id, product_id, quantity) VALUES (?, ?, ?)",
                    [$user_id, $item['product_id'], $item['quantity']]
                );
            }
        }

        $this->db->query("DELETE FROM carts WHERE session_id = ? AND user_id IS NULL", [$session_id]);
    }
}
