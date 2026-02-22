<?php
/**
 * Shop Controller
 * Handles product listing, filtering, search, and pagination
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class ShopController {
    private $product;
    private $category;

    public function __construct() {
        $this->product = new Product();
        $this->category = new Category();
    }

    /**
     * Index action - Show all products with pagination
     */
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $products = $this->product->getAllActive($limit, $offset);
        $total_products = $this->product->countActive();
        $total_pages = ceil($total_products / $limit);
        $categories = $this->category->getAllActive();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/shop/index.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Filter by category
     */
    public function category($slug) {
        $category = $this->category->getBySlug($slug);
        
        if (!$category) {
            redirect(SITE_URL . '/shop');
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $products = $this->product->getByCategory($category['id'], $limit, $offset);
        $total_products = $this->product->countByCategory($category['id']);
        $total_pages = ceil($total_products / $limit);
        $categories = $this->category->getAllActive();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/shop/index.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Search products
     */
    public function search() {
        $keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
        
        if (empty($keyword)) {
            redirect(SITE_URL . '/shop');
        }

        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $limit = 12;
        $offset = ($page - 1) * $limit;

        $products = $this->product->search($keyword, $limit, $offset);
        $total_products = $this->product->countSearch($keyword);
        $total_pages = ceil($total_products / $limit);
        $categories = $this->category->getAllActive();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/shop/index.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }
}
