<?php 
$page_title = 'My Orders';
?>

<!-- Orders Section -->
<section class="orders-section py-5">
    <div class="container">
        <h1>My Orders</h1>
        
        <?php if (empty($orders)): ?>
            <div class="text-center py-5">
                <i class="fas fa-shopping-bag fa-4x text-muted"></i>
                <h3 class="mt-4">No orders yet</h3>
                <p>Start shopping to see your orders here!</p>
                <a href="<?php echo SITE_URL; ?>/shop" class="btn btn-primary mt-3">Shop Now</a>
            </div>
        <?php else: ?>
            <div class="orders-list mt-4">
                <?php foreach ($orders as $order): ?>
                    <div class="order-card">
                        <div class="order-header">
                            <div class="order-info">
                                <h5>Order #<?php echo sanitize($order['order_number']); ?></h5>
                                <span class="order-date"><?php echo date('F j, Y, g:i A', strtotime($order['created_at'])); ?></span>
                            </div>
                            <div class="order-status">
                                <span class="badge bg-<?php echo get_status_color($order['status']); ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </div>
                        </div>
                        <div class="order-body">
                            <div class="order-details">
                                <span><strong>Total:</strong> <?php echo format_price($order['total_amount']); ?></span>
                                <span class="ms-4"><strong>Items:</strong> 
                                    <?php
                                    $db = Database::getInstance();
                                    $count = $db->selectOne("SELECT SUM(quantity) as total FROM order_items WHERE order_id = ?", [$order['id']]);
                                    echo $count['total'] ?? 0;
                                    ?>
                                </span>
                            </div>
                            <a href="<?php echo SITE_URL; ?>/order/<?php echo sanitize($order['order_number']); ?>" class="btn btn-outline-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($total_pages > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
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
        <?php endif; ?>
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
