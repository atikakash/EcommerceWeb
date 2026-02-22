<?php 
$page_title = $product['name'];
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1><?php echo sanitize($product['name']); ?></h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/shop">Shop</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/category/<?php echo sanitize($product['category_slug']); ?>"><?php echo sanitize($product['category_name']); ?></a></li>
                <li class="breadcrumb-item active"><?php echo sanitize($product['name']); ?></li>
            </ol>
        </nav>
    </div>
</section>

<!-- Product Details -->
<section class="product-details py-5">
    <div class="container">
        <div class="row">
            <!-- Product Image -->
            <div class="col-md-6 mb-4">
                <div class="product-image-large">
                    <img src="<?php echo $product['image'] ? SITE_URL . '/public/assets/images/uploads/' . sanitize($product['image']) : SITE_URL . '/public/assets/images/products/product-placeholder.jpg'; ?>" 
                         alt="<?php echo sanitize($product['name']); ?>" 
                         class="img-fluid">
                </div>
            </div>

            <!-- Product Info -->
            <div class="col-md-6 mb-4">
                <div class="product-info">
                    <span class="product-category"><?php echo sanitize($product['category_name']); ?></span>
                    <h2><?php echo sanitize($product['name']); ?></h2>
                    <div class="product-price-large">
                        <span class="price"><?php echo format_price($product['price']); ?></span>
                    </div>
                    
                    <p class="description"><?php echo nl2br(sanitize($product['description'])); ?></p>
                    
                    <div class="availability">
                        <p><strong>Availability:</strong> 
                            <?php if ($product['quantity'] > 0): ?>
                                <span class="text-success">In Stock (<?php echo $product['quantity']; ?> available)</span>
                            <?php else: ?>
                                <span class="text-danger">Out of Stock</span>
                            <?php endif; ?>
                        </p>
                    </div>

                    <?php if ($product['quantity'] > 0): ?>
                        <form action="<?php echo SITE_URL; ?>/product/add-to-cart" method="POST" class="add-to-cart-form">
                            <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label for="quantity">Quantity:</label>
                                    <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="<?php echo $product['quantity']; ?>">
                                </div>
                                <div class="col-md-8 mb-3 d-flex align-items-end">
                                    <button type="submit" class="btn btn-primary btn-lg w-100">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-lg w-100" disabled>
                            <i class="fas fa-times"></i> Out of Stock
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        <?php if (!empty($related_products)): ?>
            <div class="related-products mt-5">
                <h3>Related Products</h3>
                <div class="row">
                    <?php foreach ($related_products as $related): ?>
                        <?php if ($related['id'] != $product['id']): ?>
                            <div class="col-6 col-md-3 mb-4">
                                <div class="product-card">
                                    <div class="product-image">
                                        <img src="<?php echo $related['image'] ? SITE_URL . '/public/assets/images/uploads/' . sanitize($related['image']) : SITE_URL . '/public/assets/images/products/product-placeholder.jpg'; ?>" 
                                             alt="<?php echo sanitize($related['name']); ?>">
                                        <div class="product-overlay">
                                            <a href="<?php echo SITE_URL; ?>/product/<?php echo sanitize($related['slug']); ?>" class="btn btn-light">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </div>
                                    </div>
                                    <div class="product-info">
                                        <h4 class="product-title">
                                            <a href="<?php echo SITE_URL; ?>/product/<?php echo sanitize($related['slug']); ?>">
                                                <?php echo sanitize($related['name']); ?>
                                            </a>
                                        </h4>
                                        <div class="product-price">
                                            <span class="current-price"><?php echo format_price($related['price']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
