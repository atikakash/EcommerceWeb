<?php 
$page_title = 'Order Details';
?>

<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1>Order #<?php echo sanitize($order['order_number']); ?></h1>
        <p>Placed on <?php echo date('F j, Y, g:i A', strtotime($order['created_at'])); ?></p>
    </div>
    <a href="<?php echo ADMIN_URL; ?>/orders" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Order Items</h5>
            </div>
            <div class="card-body">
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
        
        <!-- Update Status -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Update Order Status</h5>
            </div>
            <div class="card-body">
                <form action="<?php echo ADMIN_URL; ?>/orders/update-status/<?php echo $order['id']; ?>" method="POST">
                    <div class="row align-items-end">
                        <div class="col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select">
                                <option value="pending" <?php echo $order['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                <option value="processing" <?php echo $order['status'] == 'processing' ? 'selected' : ''; ?>>Processing</option>
                                <option value="shipped" <?php echo $order['status'] == 'shipped' ? 'selected' : ''; ?>>Shipped</option>
                                <option value="delivered" <?php echo $order['status'] == 'delivered' ? 'selected' : ''; ?>>Delivered</option>
                                <option value="cancelled" <?php echo $order['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-save"></i> Update Status
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Customer Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Customer Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo sanitize($order['first_name'] . ' ' . $order['last_name']); ?></p>
                <p><strong>Email:</strong> <?php echo sanitize($order['user_email']); ?></p>
            </div>
        </div>
        
        <!-- Shipping Info -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Shipping Information</h5>
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> <?php echo sanitize($order['shipping_name']); ?></p>
                <p><strong>Email:</strong> <?php echo sanitize($order['shipping_email']); ?></p>
                <p><strong>Phone:</strong> <?php echo sanitize($order['shipping_phone']); ?></p>
                <p><strong>Address:</strong> <?php echo nl2br(sanitize($order['shipping_address'])); ?></p>
            </div>
        </div>
        
        <!-- Order Status -->
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Order Status</h5>
            </div>
            <div class="card-body text-center">
                <span class="badge bg-<?php echo get_status_color($order['status']); ?> fs-5">
                    <?php echo ucfirst($order['status']); ?>
                </span>
            </div>
        </div>
    </div>
</div>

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
