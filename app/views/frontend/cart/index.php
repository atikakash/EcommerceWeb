<?php 
$page_title = 'Shopping Cart';
?>

<!-- Page Header -->
<section class="page-header">
    <div class="container">
        <h1>Shopping Cart</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo SITE_URL; ?>">Home</a></li>
                <li class="breadcrumb-item active">Cart</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Cart Section -->
<section class="cart-section py-5">
    <div class="container">
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart text-center py-5">
                <i class="fas fa-shopping-cart fa-4x text-muted"></i>
                <h3 class="mt-4">Your cart is empty</h3>
                <p>Looks like you haven't added any items to your cart yet.</p>
                <a href="<?php echo SITE_URL; ?>/shop" class="btn btn-primary btn-lg mt-3">Continue Shopping</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div class="cart-table">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="product-info">
                                                <img src="<?php echo $item['image'] ? SITE_URL . '/public/assets/images/uploads/' . sanitize($item['image']) : SITE_URL . '/public/assets/images/products/product-placeholder.jpg'; ?>" 
                                                     alt="<?php echo sanitize($item['name']); ?>" 
                                                     class="product-thumb">
                                                <div>
                                                    <h5><?php echo sanitize($item['name']); ?></h5>
                                                    <small class="text-muted">Stock: <?php echo $item['stock']; ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td><?php echo format_price($item['price']); ?></td>
                                        <td>
                                            <form action="<?php echo SITE_URL; ?>/cart/update" method="POST" class="d-inline">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                                <div class="quantity-input">
                                                    <input type="number" name="quantity" value="<?php echo $item['quantity']; ?>" 
                                                           min="1" max="<?php echo $item['stock']; ?>" 
                                                           class="form-control form-control-sm">
                                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-sync-alt"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td><?php echo format_price($item['price'] * $item['quantity']); ?></td>
                                        <td>
                                            <form action="<?php echo SITE_URL; ?>/cart/remove" method="POST" class="d-inline">
                                                <input type="hidden" name="cart_id" value="<?php echo $item['cart_id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Remove this item from cart?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="cart-actions mt-3">
                        <a href="<?php echo SITE_URL; ?>/shop" class="btn btn-outline-primary">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <form action="<?php echo SITE_URL; ?>/cart/clear" method="POST" class="d-inline">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Clear all items from cart?')">
                                <i class="fas fa-trash"></i> Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="cart-summary">
                        <h4>Cart Summary</h4>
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
                        <?php if ($cart_total < 50): ?>
                            <p class="text-muted small mt-2">Add <?php echo format_price(50 - $cart_total); ?> more for free shipping!</p>
                        <?php endif; ?>
                        <a href="<?php echo SITE_URL; ?>/checkout" class="btn btn-primary btn-lg w-100 mt-3">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
