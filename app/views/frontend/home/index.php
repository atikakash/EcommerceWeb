<?php 
$page_title = 'Home';
require_once __DIR__ . '/../../models/Category.php';
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1>Welcome to ShopMax</h1>
                <p>Discover amazing products at unbeatable prices. Shop now and enjoy exclusive deals!</p>
                <a href="<?php echo SITE_URL; ?>/shop" class="btn btn-primary btn-lg">Shop Now <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section py-5">
    <div class="container">
        <h2 class="section-title">Shop by Category</h2>
        <div class="row">
            <?php foreach ($categories as $category): ?>
                <div class="col-6 col-md-4 col-lg-2 mb-4">
                    <a href="<?php echo SITE_URL; ?>/category/<?php echo sanitize($category['slug']); ?>" class="category-card">
                        <div class="category-icon">
                            <i class="fas fa-<?php echo get_category_icon($category['slug']); ?>"></i>
                        </div>
                        <h5><?php echo sanitize($category['name']); ?></h5>
                        <span class="category-count"><?php echo $category['product_count']; ?> Products</span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="featured-products py-5">
    <div class="container">
        <h2 class="section-title">Featured Products</h2>
        <div class="row">
            <?php foreach ($featured_products as $product): ?>
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="product-card">
                        <div class="product-image">
                            <img src="<?php echo $product['image'] ? SITE_URL . '/public/assets/images/uploads/' . sanitize($product['image']) : SITE_URL . '/public/assets/images/products/product-placeholder.jpg'; ?>" 
                                 alt="<?php echo sanitize($product['name']); ?>">
                            <div class="product-overlay">
                                <a href="<?php echo SITE_URL; ?>/product/<?php echo sanitize($product['slug']); ?>" class="btn btn-light">
                                    <i class="fas fa-eye"></i> View
                                </a>
                                <form action="<?php echo SITE_URL; ?>/product/add-to-cart" method="POST" style="display: inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                                    <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-cart-plus"></i> Add</button>
                                </form>
                            </div>
                        </div>
                        <div class="product-info">
                            <span class="product-category"><?php echo sanitize($product['category_name']); ?></span>
                            <h4 class="product-title">
                                <a href="<?php echo SITE_URL; ?>/product/<?php echo sanitize($product['slug']); ?>">
                                    <?php echo sanitize($product['name']); ?>
                                </a>
                            </h4>
                            <div class="product-price">
                                <span class="current-price"><?php echo format_price($product['price']); ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="<?php echo SITE_URL; ?>/shop" class="btn btn-outline-primary btn-lg">View All Products</a>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="features-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="fas fa-shipping-fast"></i>
                    <h4>Free Shipping</h4>
                    <p>Free shipping on orders over $50</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="fas fa-undo"></i>
                    <h4>Easy Returns</h4>
                    <p>30-day return policy</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-box">
                    <i class="fas fa-lock"></i>
                    <h4>Secure Payment</h4>
                    <p>100% secure payment</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
function get_category_icon($slug) {
    $icons = [
        'electronics' => 'laptop',
        'clothing' => 'tshirt',
        'books' => 'book',
        'home-garden' => 'home',
        'sports' => 'football-ball',
        'beauty' => 'spa'
    ];
    return $icons[$slug] ?? 'box';
}
?>
