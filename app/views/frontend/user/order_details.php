<?php 
$page_title = 'Order Details - ' . $order['order_number'];
?>

<!-- Order Details Section -->
<section class="order-details-section py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Order #<?php echo sanitize($order['order_number']); ?></h1>
            <a href="<?php echo SITE_URL; ?>/orders" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Order Items -->
                <div class="order-items-card mb-4">
                    <h4>Order Items</h4>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?php echo sanitize($item['product_name']); ?></td>
                                        <td><?php echo format_price($item['product_price']); ?></td>
                                        <td><?php echo $item['quantity']; ?></td>
                                        <td><?php echo format_price($item['subtotal']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-end">Total:</th>
                                    <th><?php echo format_price($order['total_amount']); ?></th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Order Status -->
                <div class="order-info-card mb-4">
                    <h4>Order Status</h4>
                    <div class="status-badge">
                        <span class="badge bg-<?php echo get_status_color($order['status']); ?> fs-6">
                            <?php echo ucfirst($order['status']); ?>
                        </span>
                    </div>
                    <p class="text-muted mt-2">Placed on <?php echo date('F j, Y, g:i A', strtotime($order['created_at'])); ?></p>
                </div>
                
                <!-- Shipping Info -->
                <div class="order-info-card mb-4">
                    <h4>Shipping Information</h4>
                    <div class="shipping-info">
                        <p><strong>Name:</strong> <?php echo sanitize($order['shipping_name']); ?></p>
                        <p><strong>Email:</strong> <?php echo sanitize($order['shipping_email']); ?></p>
                        <p><strong>Phone:</strong> <?php echo sanitize($order['shipping_phone']); ?></p>
                        <p><strong>Address:</strong> <?php echo nl2br(sanitize($order['shipping_address'])); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
function get_status_color($status) {
    $colors = [
        'pending' => 'warning',
        'processing' => 'info',
        'shipped' => 'primary',
        'delivered' => 'success',
        'cancelled' => 'danger'
    ];
    return $colors[$status] ?? 'secondary';
}
?>
