<?php 
$page_title = 'Login';
?>

<!-- Auth Section -->
<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="auth-card">
                    <div class="auth-header text-center">
                        <h2>Login to Your Account</h2>
                        <p>Welcome back! Please enter your details.</p>
                    </div>
                    
                    <form action="<?php echo SITE_URL; ?>/login" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" id="email" name="email" class="form-control" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" id="password" name="password" class="form-control" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 btn-lg">Login</button>
                    </form>
                    
                    <div class="auth-footer text-center mt-4">
                        <p>Don't have an account? <a href="<?php echo SITE_URL; ?>/register">Register here</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
