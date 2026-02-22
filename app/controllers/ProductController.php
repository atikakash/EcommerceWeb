<?php
/**
 * Product Controller
 * Handles product details
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Category.php';
require_once __DIR__ . '/../models/Cart.php';

class ProductController {
    private $product;
    private $category;
    private $cart;

    public function __construct() {
        $this->product = new Product();
        $this->category = new Category();
        $this->cart = new Cart();
    }

    /**
     * Show product details
     */
    public function details($slug) {
        $product = $this->product->getBySlug($slug);
        
        if (!$product) {
            redirect(SITE_URL . '/shop');
        }

        $related_products = $this->product->getByCategory($product['category_id'], 4, 0);
        
        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/product/details.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Add to cart
     */
    public function addToCart() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $product_id = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
            $quantity = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

            if ($product_id > 0 && $quantity > 0) {
                $this->cart->add($product_id, $quantity);
                set_flash('success', 'Product added to cart!');
            }
        }
        
        redirect(SITE_URL . '/cart');
    }
}
