<?php 
$page_title = 'Shop';
$search_term = isset($_GET['q']) ? sanitize($_GET['q']) : '';
$current_category = isset($category) ? $category : null;
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>
            <?php if ($current_category): ?>
                <?php echo sanitize($current_category['name']); ?>
            <?php elseif ($search_term): ?>
                Search Results for "<?php echo $search_term; ?>"
            <?php else: ?>
                All Products
            <?php endif; ?>
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
                <li class="breadcrumb-item active">Shop</li>
                <?php if ($current_category): ?>
                    <li class="breadcrumb-item active"><?php echo sanitize($current_category['name']); ?></li>
                <?php endif; ?>
            </ol>
        </nav>
    </div>
</section>

<!-- Shop Section -->
<section class="shop-section py-5">
    <div class="container">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="shop-sidebar">
                    <!-- Categories -->
                    <div class="sidebar-widget">
                        <h4>Categories</h4>
                        <ul class="category-list">
                            <li><a href="<?php echo SITE_URL; ?>/shop" class="<?php echo !$current_category && !$search_term ? 'active' : ''; ?>">All Products</a></li>
                            <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a href="<?php echo SITE_URL; ?>/category/<?php echo sanitize($cat['slug']); ?>" 
                                       class="<?php echo $current_category && $current_category['id'] == $cat['id'] ? 'active' : ''; ?>">
                                        <?php echo sanitize($cat['name']); ?>
                                        <span class="count">(<?php echo $cat['product_count']; ?>)</span>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Products -->
            <div class="col-lg-9">
                <!-- Results Info -->
                <div class="results-info mb-4">
                    <p>Showing <?php echo count($products); ?> of <?php echo $total_products; ?> products</p>
                </div>

                <!-- Product Grid -->
                <?php if (empty($products)): ?>
                    <div class="alert alert-info">
                        <p>No products found. Try a different search or category.</p>
                    </div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($products as $product): ?>
                            <div class="col-6 col-md-4 col-lg-4 mb-4">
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
                <?php endif; ?>

                <!-- Pagination -->
                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Page navigation">
                        <ul class="pagination justify-content-center">
                            <?php if ($page > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page - 1; ?>">Previous</a>
                                </li>
                            <?php endif; ?>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?php echo $i == $page ? 'active' : ''; ?>">
                                    <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <?php if ($page < $total_pages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?page=<?php echo $page + 1; ?>">Next</a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
