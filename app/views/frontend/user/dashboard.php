<?php 
$page_title = 'My Dashboard';
?>

<!-- Dashboard Section -->
<section class="dashboard-section py-5">
    <div class="container">
        <h1>Welcome, <?php echo sanitize($_SESSION['user_name']); ?>!</h1>
        
        <div class="row mt-4">
            <div class="col-md-4 mb-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h3>My Orders</h3>
                    <p>View and track your orders</p>
                    <a href="<?php echo SITE_URL; ?>/orders" class="btn btn-outline-primary">View Orders</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-user"></i>
                    </div>
                    <h3>My Profile</h3>
                    <p>Update your personal information</p>
                    <a href="<?php echo SITE_URL; ?>/profile" class="btn btn-outline-primary">Edit Profile</a>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="dashboard-card">
                    <div class="card-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <h3>My Cart</h3>
                    <p>View items in your cart</p>
                    <a href="<?php echo SITE_URL; ?>/cart" class="btn btn-outline-primary">View Cart</a>
                </div>
            </div>
        </div>
    </div>
</section>
