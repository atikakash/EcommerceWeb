<?php
/**
 * Admin Controller
 * Handles admin authentication and dashboard
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/Admin.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Order.php';

class AdminController {
    private $admin;
    private $user;
    private $product;
    private $category;
    private $order;

    public function __construct() {
        $this->admin = new Admin();
        $this->user = new User();
        $this->product = new Product();
        $this->category = new Category();
        $this->order = new Order();
    }

    /**
     * Check if admin is logged in
     */
    private function requireLogin() {
        if (!is_admin_logged_in()) {
            redirect(ADMIN_URL . '/login');
        }
    }

    /**
     * Show admin login form
     */
    public function login() {
        if (is_admin_logged_in()) {
            redirect(ADMIN_URL);
        }

        include __DIR__ . '/../views/admin/auth/login.php';
    }

    /**
     * Handle admin login
     */
    public function doLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = isset($_POST['username']) ? trim($_POST['username']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            if (empty($username) || empty($password)) {
                set_flash('error', 'Please enter username and password');
                redirect(ADMIN_URL . '/login');
            }

            $admin = $this->admin->login($username, $password);

            if ($admin) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_name'] = $admin['username'];
                set_flash('success', 'Welcome back, ' . $admin['username'] . '!');
                redirect(ADMIN_URL);
            } else {
                set_flash('error', 'Invalid username or password');
                redirect(ADMIN_URL . '/login');
            }
        }

        redirect(ADMIN_URL . '/login');
    }

    /**
     * Admin logout
     */
    public function logout() {
        unset($_SESSION['admin_id']);
        unset($_SESSION['admin_name']);
        set_flash('success', 'You have been logged out');
        redirect(ADMIN_URL . '/login');
    }

    /**
     * Show admin dashboard
     */
    public function index() {
        $this->requireLogin();

        $stats = [
            'total_users' => $this->user->count(),
            'total_products' => $this->product->count(),
            'total_orders' => $this->order->count(),
            'total_revenue' => $this->order->getTotalRevenue()
        ];

        $recent_orders = $this->order->getRecent(5);

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/dashboard/index.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * List all users
     */
    public function users() {
        $this->requireLogin();

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $users = $this->user->getAll($limit, $offset);
        $total_users = $this->user->count();
        $total_pages = ceil($total_users / $limit);

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/users/index.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * List all products
     */
    public function products() {
        $this->requireLogin();

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $products = $this->product->getAll($limit, $offset);
        $total_products = $this->product->count();
        $total_pages = ceil($total_products / $limit);

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/products/index.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Show add product form
     */
    public function createProduct() {
        $this->requireLogin();

        $categories = $this->category->getAll();

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/products/create.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Store new product
     */
    public function storeProduct() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $description = isset($_POST['description']) ? trim($_POST['description']) : '';
            $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
            $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
            $status = isset($_POST['status']) ? $_POST['status'] : 'active';

            if (empty($name) || $price <= 0 || $category_id <= 0) {
                set_flash('error', 'Please fill in all required fields');
                redirect(ADMIN_URL . '/products/create');
            }

            $slug = slug($name);
            $image = null;

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image = upload_image($_FILES['image']);
            }

            $data = [
                'name' => $name,
                'slug' => $slug,
                'description' => $description,
                'price' => $price,
                'quantity' => $quantity,
                'category_id' => $category_id,
                'status' => $status
            ];

            if ($image) {
                $data['image'] = $image;
            }

            $this->product->create($data);

            set_flash('success', 'Product created successfully');
            redirect(ADMIN_URL . '/products');
        }

        redirect(ADMIN_URL . '/products');
    }

    /**
     * Show edit product form
     */
    public function editProduct($id) {
        $this->requireLogin();

        $product = $this->product->getById($id);
        
        if (!$product) {
            set_flash('error', 'Product not found');
            redirect(ADMIN_URL . '/products');
        }

        $categories = $this->category->getAll();

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/products/edit.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Update product
     */
    public function updateProduct($id) {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $description = isset($_POST['description']) ? trim($_POST['description']) : '';
            $price = isset($_POST['price']) ? (float)$_POST['price'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 0;
            $category_id = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;
            $status = isset($_POST['status']) ? $_POST['status'] : 'active';

            if (empty($name) || $price <= 0 || $category_id <= 0) {
                set_flash('error', 'Please fill in all required fields');
                redirect(ADMIN_URL . '/products/edit/' . $id);
            }

            $data = [
                'name' => $name,
                'slug' => slug($name),
                'description' => $description,
                'price' => $price,
                'quantity' => $quantity,
                'category_id' => $category_id,
                'status' => $status
            ];

            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $image = upload_image($_FILES['image']);
                if ($image) {
                    $data['image'] = $image;
                }
            }

            $this->product->update($id, $data);

            set_flash('success', 'Product updated successfully');
            redirect(ADMIN_URL . '/products');
        }

        redirect(ADMIN_URL . '/products');
    }

    /**
     * Delete product
     */
    public function deleteProduct($id) {
        $this->requireLogin();

        $this->product->delete($id);

        set_flash('success', 'Product deleted successfully');
        redirect(ADMIN_URL . '/products');
    }

    /**
     * List all categories
     */
    public function categories() {
        $this->requireLogin();

        $categories = $this->category->getAll();

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/categories/index.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Show add category form
     */
    public function createCategory() {
        $this->requireLogin();

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/categories/create.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Store new category
     */
    public function storeCategory() {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $description = isset($_POST['description']) ? trim($_POST['description']) : '';

            if (empty($name)) {
                set_flash('error', 'Please enter category name');
                redirect(ADMIN_URL . '/categories/create');
            }

            $data = [
                'name' => $name,
                'slug' => slug($name),
                'description' => $description
            ];

            $this->category->create($data);

            set_flash('success', 'Category created successfully');
            redirect(ADMIN_URL . '/categories');
        }

        redirect(ADMIN_URL . '/categories');
    }

    /**
     * Show edit category form
     */
    public function editCategory($id) {
        $this->requireLogin();

        $category = $this->category->getById($id);
        
        if (!$category) {
            set_flash('error', 'Category not found');
            redirect(ADMIN_URL . '/categories');
        }

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/categories/edit.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Update category
     */
    public function updateCategory($id) {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = isset($_POST['name']) ? trim($_POST['name']) : '';
            $description = isset($_POST['description']) ? trim($_POST['description']) : '';

            if (empty($name)) {
                set_flash('error', 'Please enter category name');
                redirect(ADMIN_URL . '/categories/edit/' . $id);
            }

            $data = [
                'name' => $name,
                'slug' => slug($name),
                'description' => $description
            ];

            $this->category->update($id, $data);

            set_flash('success', 'Category updated successfully');
            redirect(ADMIN_URL . '/categories');
        }

        redirect(ADMIN_URL . '/categories');
    }

    /**
     * Delete category
     */
    public function deleteCategory($id) {
        $this->requireLogin();

        $this->category->delete($id);

        set_flash('success', 'Category deleted successfully');
        redirect(ADMIN_URL . '/categories');
    }

    /**
     * List all orders
     */
    public function orders() {
        $this->requireLogin();

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 20;
        $offset = ($page - 1) * $limit;

        $orders = $this->order->getAll($limit, $offset);
        $total_orders = $this->order->count();
        $total_pages = ceil($total_orders / $limit);

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/orders/index.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Show order details
     */
    public function orderDetails($id) {
        $this->requireLogin();

        $order = $this->order->getById($id);
        
        if (!$order) {
            set_flash('error', 'Order not found');
            redirect(ADMIN_URL . '/orders');
        }

        $items = $this->order->getItems($order['id']);

        include __DIR__ . '/../views/admin/layouts/header.php';
        include __DIR__ . '/../views/admin/layouts/sidebar.php';
        include __DIR__ . '/../views/admin/orders/details.php';
        include __DIR__ . '/../views/admin/layouts/footer.php';
    }

    /**
     * Update order status
     */
    public function updateOrderStatus($id) {
        $this->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $status = isset($_POST['status']) ? $_POST['status'] : '';

            $valid_statuses = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
            
            if (!in_array($status, $valid_statuses)) {
                set_flash('error', 'Invalid status');
                redirect(ADMIN_URL . '/orders/details/' . $id);
            }

            $this->order->updateStatus($id, $status);

            set_flash('success', 'Order status updated');
            redirect(ADMIN_URL . '/orders/details/' . $id);
        }

        redirect(ADMIN_URL . '/orders');
    }
}
