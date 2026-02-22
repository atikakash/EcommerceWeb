<?php
/**
 * Home Controller
 * Handles homepage and featured products
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';

class HomeController {
    private $product;
    private $category;

    public function __construct() {
        $this->product = new Product();
        $this->category = new Category();
    }

    /**
     * Index action - Show homepage
     */
    public function index() {
        $featured_products = $this->product->getFeatured(8);
        $categories = $this->category->getAllActive();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/home/index.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }
}
