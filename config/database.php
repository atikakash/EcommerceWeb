<?php
/**
 * Database Configuration
 * Contains database connection settings
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'shopmax_db');
define('DB_USER', 'root');
define('DB_PASS', '');

define('SITE_NAME', 'ShopMax');
define('SITE_URL', 'http://localhost/EcommerceWeb');

define('ADMIN_URL', SITE_URL . '/admin');
define('UPLOAD_PATH', __DIR__ . '/../public/assets/images/uploads');
define('UPLOAD_URL', SITE_URL . '/public/assets/images/uploads');
