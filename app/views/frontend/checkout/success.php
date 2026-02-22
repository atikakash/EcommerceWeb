<?php 
$page_title = 'Order Confirmed';
?>

<!-- Success Section -->
<section class="success-section py-5">
    <div class="container">
        <div class="success-message text-center">
            <div class="success-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h1>Thank You!</h1>
            <p class="lead">Your order has been placed successfully.</p>
            
            <div class="order-info-box mt-4">
                <p><strong>Order Number:</strong> <span class="text-primary"><?php echo sanitize($order['order_number']); ?></span></p>
                <p><strong>Order Status:</strong> <span class="badge bg-warning"><?php echo ucfirst($order['status']); ?></span></p>
                <p><strong>Total Amount:</strong> <span class="text-success"><?php echo format_price($order['total_amount']); ?></span></p>
            </div>

            <p class="mt-4">A confirmation email has been sent to <strong><?php echo sanitize($order['shipping_email']); ?></strong></p>
            
            <div class="success-actions mt-5">
                <a href="<?php echo SITE_URL; ?>/orders" class="btn btn-primary">
                    <i class="fas fa-list"></i> View My Orders
                </a>
                <a href="<?php echo SITE_URL; ?>/shop" class="btn btn-outline-primary">
                    <i class="fas fa-shopping-bag"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>
</section>
