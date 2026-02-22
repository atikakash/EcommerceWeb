<?php
/**
 * Order Model
 * Handles order-related database operations
 */

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/Helper.php';

class Order {
    private $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    /**
     * Create new order
     */
    public function create($user_id, $data, $items) {
        $order_number = generate_order_number();
        $total_amount = 0;

        foreach ($items as $item) {
            $total_amount += $item['price'] * $item['quantity'];
        }

        $order_data = [
            'user_id' => $user_id,
            'order_number' => $order_number,
            'total_amount' => $total_amount,
            'shipping_name' => $data['name'],
            'shipping_email' => $data['email'],
            'shipping_phone' => $data['phone'],
            'shipping_address' => $data['address'],
            'status' => 'pending'
        ];

        $order_id = $this->db->insert('orders', $order_data);

        foreach ($items as $item) {
            $subtotal = $item['price'] * $item['quantity'];
            $order_item = [
                'order_id' => $order_id,
                'product_id' => $item['product_id'],
                'product_name' => $item['name'],
                'product_price' => $item['price'],
                'quantity' => $item['quantity'],
                'subtotal' => $subtotal
            ];
            $this->db->insert('order_items', $order_item);
        }

        return $order_id;
    }

    /**
     * Get order by ID
     */
    public function getById($id) {
        return $this->db->selectOne(
            "SELECT o.*, u.first_name, u.last_name, u.email as user_email 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             WHERE o.id = ?",
            [$id]
        );
    }

    /**
     * Get order by order number
     */
    public function getByOrderNumber($order_number) {
        return $this->db->selectOne(
            "SELECT o.*, u.first_name, u.last_name, u.email as user_email 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             WHERE o.order_number = ?",
            [$order_number]
        );
    }

    /**
     * Get order items
     */
    public function getItems($order_id) {
        return $this->db->select(
            "SELECT * FROM order_items WHERE order_id = ?",
            [$order_id]
        );
    }

    /**
     * Update order status
     */
    public function updateStatus($id, $status) {
        $this->db->query(
            "UPDATE orders SET status = ? WHERE id = ?",
            [$status, $id]
        );
    }

    /**
     * Get user orders
     */
    public function getUserOrders($user_id, $limit = 10, $offset = 0) {
        return $this->db->select(
            "SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC LIMIT ? OFFSET ?",
            [$user_id, $limit, $offset]
        );
    }

    /**
     * Get all orders
     */
    public function getAll($limit = 20, $offset = 0) {
        return $this->db->select(
            "SELECT o.*, u.first_name, u.last_name, u.email as user_email 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             ORDER BY o.created_at DESC 
             LIMIT ? OFFSET ?",
            [$limit, $offset]
        );
    }

    /**
     * Count all orders
     */
    public function count() {
        return $this->db->count('orders');
    }

    /**
     * Count user orders
     */
    public function countUserOrders($user_id) {
        return $this->db->count('orders', 'user_id = ?', [$user_id]);
    }

    /**
     * Get total revenue
     */
    public function getTotalRevenue() {
        $result = $this->db->selectOne(
            "SELECT SUM(total_amount) as total FROM orders WHERE status != 'cancelled'"
        );
        return $result['total'] ?? 0;
    }

    /**
     * Get recent orders
     */
    public function getRecent($limit = 5) {
        return $this->db->select(
            "SELECT o.*, u.first_name, u.last_name 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             ORDER BY o.created_at DESC 
             LIMIT ?",
            [$limit]
        );
    }

    /**
     * Get orders by status
     */
    public function getByStatus($status, $limit = 20, $offset = 0) {
        return $this->db->select(
            "SELECT o.*, u.first_name, u.last_name, u.email as user_email 
             FROM orders o 
             JOIN users u ON o.user_id = u.id 
             WHERE o.status = ? 
             ORDER BY o.created_at DESC 
             LIMIT ? OFFSET ?",
            [$status, $limit, $offset]
        );
    }
}
