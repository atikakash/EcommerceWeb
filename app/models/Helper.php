<?php
/**
 * Helper Functions
 * Common utility functions used throughout the application
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Generate CSRF token
 */
function csrf_token() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate CSRF token
 */
function validate_csrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Set flash message
 */
function set_flash($type, $message) {
    $_SESSION['flash'][$type] = $message;
}

/**
 * Get flash message
 */
function get_flash($type) {
    if (isset($_SESSION['flash'][$type])) {
        $message = $_SESSION['flash'][$type];
        unset($_SESSION['flash'][$type]);
        return $message;
    }
    return null;
}

/**
 * Check if user is logged in
 */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/**
 * Get current user id
 */
function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user data
 */
function get_user() {
    if (is_logged_in()) {
        $db = Database::getInstance();
        return $db->selectOne("SELECT * FROM users WHERE id = ?", [$_SESSION['user_id']]);
    }
    return null;
}

/**
 * Check if admin is logged in
 */
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}

/**
 * Redirect to URL
 */
function redirect($url) {
    header("Location: {$url}");
    exit;
}

/**
 * Sanitize output
 */
function sanitize($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate slug from string
 */
function slug($string) {
    $string = strtolower(trim($string));
    $string = preg_replace('/[^a-z0-9-]/', '-', $string);
    $string = preg_replace('/-+/', '-', $string);
    return trim($string, '-');
}

/**
 * Format price
 */
function format_price($price) {
    return '$' . number_format($price, 2);
}

/**
 * Generate random string
 */
function random_string($length = 10) {
    return bin2hex(random_bytes($length / 2));
}

/**
 * Upload image
 */
function upload_image($file, $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp']) {
    if ($file['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed_types)) {
            $new_name = uniqid() . '.' . $ext;
            $target = UPLOAD_PATH . '/' . $new_name;
            if (move_uploaded_file($file['tmp_name'], $target)) {
                return $new_name;
            }
        }
    }
    return null;
}

/**
 * Get cart items count
 */
function get_cart_count() {
    $db = Database::getInstance();
    $user_id = get_user_id();
    $session_id = session_id();

    if ($user_id) {
        $result = $db->selectOne(
            "SELECT SUM(quantity) as count FROM carts WHERE user_id = ?",
            [$user_id]
        );
    } else {
        $result = $db->selectOne(
            "SELECT SUM(quantity) as count FROM carts WHERE session_id = ? AND user_id IS NULL",
            [$session_id]
        );
    }

    return $result['count'] ?? 0;
}

/**
 * Generate order number
 */
function generate_order_number() {
    return 'ORD-' . date('Ymd') . '-' . random_string(6);
}
