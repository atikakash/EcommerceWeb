<?php
/**
 * Cart Controller
 * Handles cart operations
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/Cart.php';

class CartController {
    private $cart;

    public function __construct() {
        $this->cart = new Cart();
    }

    /**
     * Show cart
     */
    public function index() {
        $cart_items = $this->cart->getItems();
        $cart_total = $this->cart->getTotal();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/cart/index.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Update cart quantity
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

            if ($cart_id > 0) {
                $this->cart->updateQuantity($cart_id, $quantity);
            }
        }

        redirect(SITE_URL . '/cart');
    }

    /**
     * Remove item from cart
     */
    public function remove() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $cart_id = isset($_POST['cart_id']) ? (int)$_POST['cart_id'] : 0;

            if ($cart_id > 0) {
                $this->cart->remove($cart_id);
                set_flash('success', 'Item removed from cart');
            }
        }

        redirect(SITE_URL . '/cart');
    }

    /**
     * Clear cart
     */
    public function clear() {
        $this->cart->clear();
        set_flash('success', 'Cart cleared');
        redirect(SITE_URL . '/cart');
    }
}
