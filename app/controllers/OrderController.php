<?php
/**
 * Order Controller
 * Handles checkout, order creation, and order management
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/Cart.php';
require_once __DIR__ . '/../models/Order.php';

class OrderController {
    private $cart;
    private $order;

    public function __construct() {
        $this->cart = new Cart();
        $this->order = new Order();
    }

    /**
     * Show checkout form
     */
    public function checkout() {
        if (!is_logged_in()) {
            set_flash('error', 'Please login to checkout');
            redirect(SITE_URL . '/login');
        }

        $cart_items = $this->cart->getItems();
        
        if (empty($cart_items)) {
            set_flash('error', 'Your cart is empty');
            redirect(SITE_URL . '/cart');
        }

        $cart_total = $this->cart->getTotal();
        $user = get_user();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/checkout/index.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Process checkout
     */
    public function doCheckout() {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
            $address = isset($_POST['address']) ? trim($_POST['address']) : '';

            if (empty($name) || empty($email) || empty($phone) || empty($address)) {
                set_flash('error', 'Please fill in all shipping details');
                redirect(SITE_URL . '/checkout');
            }

            if (!validate_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Invalid CSRF token');
                redirect(SITE_URL . '/checkout');
            }

            $cart_items = $this->cart->getItems();
            
            if (empty($cart_items)) {
                set_flash('error', 'Your cart is empty');
                redirect(SITE_URL . '/cart');
            }

            $data = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
                'address' => $address
            ];

            $items = [];
            foreach ($cart_items as $item) {
                $items[] = [
                    'product_id' => $item['product_id'],
                    'name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity']
                ];
            }

            $user_id = get_user_id();
            $order_id = $this->order->create($user_id, $data, $items);

            if ($order_id) {
                $this->cart->clear();
                $order = $this->order->getById($order_id);
                
                redirect(SITE_URL . '/order/success/' . $order['order_number']);
            } else {
                set_flash('error', 'Order failed. Please try again.');
                redirect(SITE_URL . '/checkout');
            }
        }

        redirect(SITE_URL . '/checkout');
    }

    /**
     * Order success page
     */
    public function success($order_number) {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        $order = $this->order->getByOrderNumber($order_number);
        
        if (!$order || $order['user_id'] != get_user_id()) {
            redirect(SITE_URL . '/orders');
        }

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/checkout/success.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * User orders list
     */
    public function orders() {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        $user_id = get_user_id();
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 10;
        $offset = ($page - 1) * $limit;

        $orders = $this->order->getUserOrders($user_id, $limit, $offset);
        $total_orders = $this->order->countUserOrders($user_id);
        $total_pages = ceil($total_orders / $limit);

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/user/orders.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Order details
     */
    public function orderDetails($order_number) {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        $order = $this->order->getByOrderNumber($order_number);
        
        if (!$order || $order['user_id'] != get_user_id()) {
            redirect(SITE_URL . '/orders');
        }

        $items = $this->order->getItems($order['id']);

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/user/order_details.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }
}
