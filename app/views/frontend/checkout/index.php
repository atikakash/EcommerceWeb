<?php 
$page_title = 'Checkout';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Checkout</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>/cart">Cart</a></li>
                <li class="breadcrumb-item active">Checkout</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Checkout Section -->
<section class="checkout-section py-5">
    <div class="container">
        <form action="<?php echo SITE_URL; ?>/checkout/process" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            
            <div class="row">
                <!-- Shipping Form -->
                <div class="col-lg-8">
                    <div class="checkout-form">
                        <h4>Shipping Information</h4>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" class="form-control" 
                                       value="<?php echo sanitize($user['first_name'] . ' ' . $user['last_name']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" class="form-control" 
                                       value="<?php echo sanitize($user['email']); ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" class="form-control" 
                                       value="<?php echo sanitize($user['phone'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-12 mb-3">
                                <label for="address">Shipping Address *</label>
                                <textarea id="address" name="address" class="form-control" rows="3" required><?php echo sanitize($user['address'] ?? ''); ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="col-lg-4">
                    <div class="order-summary">
                        <h4>Order Summary</h4>
                        <div class="order-items">
                            <?php foreach ($cart_items as $item): ?>
                                <div class="order-item">
                                    <div class="item-info">
                                        <img src="<?php echo $item['image'] ? SITE_URL . '/public/assets/images/uploads/' . sanitize($item['image']) : SITE_URL . '/public/assets/images/products/product-placeholder.jpg'; ?>" 
                                             alt="<?php echo sanitize($item['name']); ?>">
                                        <div>
                                            <h6><?php echo sanitize($item['name']); ?></h6>
                                            <small>Qty: <?php echo $item['quantity']; ?></small>
                                        </div>
                                    </div>
                                    <div class="item-price">
                                        <?php echo format_price($item['price'] * $item['quantity']); ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <hr>
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span><?php echo format_price($cart_total); ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span><?php echo $cart_total >= 50 ? '<span class="text-success">Free</span>' : '$5.00'; ?></span>
                        </div>
                        <hr>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span><?php echo format_price($cart_total + ($cart_total >= 50 ? 0 : 5)); ?></span>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 mt-4">
                            <i class="fas fa-lock"></i> Place Order
                        </button>
                        <p class="text-muted small mt-3 text-center">
                            <i class="fas fa-shield-alt"></i> Secure checkout
                        </p>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
