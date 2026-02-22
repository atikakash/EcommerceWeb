<?php
/**
 * ShopMax - Main Entry Point
 * MVC Architecture Routing System
 */

// Error reporting for development
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Load configuration
require_once __DIR__ . '/config/database.php';

// Load helper functions
require_once __DIR__ . '/app/models/Helper.php';

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get the request URI
$request = $_SERVER['REQUEST_URI'];
$script_name = dirname($_SERVER['SCRIPT_NAME']);

// Remove the script name from the URI to get the path
$path = str_replace($script_name, '', $request);
$path = trim($path, '/');

// Remove query string from path
$path = strtok($path, '?');

// Route the request
$routes = explode('/', $path);

// Frontend Routes
if (empty($routes[0]) || $routes[0] === 'index.php') {
    // Home page
    require_once __DIR__ . '/app/controllers/HomeController.php';
    $controller = new HomeController();
    $controller->index();
} 
elseif ($routes[0] === 'shop') {
    require_once __DIR__ . '/app/controllers/ShopController.php';
    $controller = new ShopController();
    
    if (isset($routes[1]) && $routes[1] === 'index.php') {
        $controller->index();
    } else {
        $controller->index();
    }
} 
elseif ($routes[0] === 'category' && isset($routes[1])) {
    require_once __DIR__ . '/app/controllers/ShopController.php';
    $controller = new ShopController();
    $controller->category($routes[1]);
} 
elseif ($routes[0] === 'search') {
    require_once __DIR__ . '/app/controllers/ShopController.php';
    $controller = new ShopController();
    $controller->search();
} 
elseif ($routes[0] === 'product' && isset($routes[1]) && $routes[1] === 'add-to-cart') {
    require_once __DIR__ . '/app/controllers/ProductController.php';
    $controller = new ProductController();
    $controller->addToCart();
} 
elseif ($routes[0] === 'product' && isset($routes[1])) {
    require_once __DIR__ . '/app/controllers/ProductController.php';
    $controller = new ProductController();
    $controller->details($routes[1]);
} 
elseif ($routes[0] === 'cart') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once __DIR__ . '/app/controllers/CartController.php';
        $controller = new CartController();
        
        if (isset($_POST['_action'])) {
            switch ($_POST['_action']) {
                case 'update':
                    $controller->update();
                    break;
                case 'remove':
                    $controller->remove();
                    break;
                case 'clear':
                    $controller->clear();
                    break;
            }
        }
    } else {
        require_once __DIR__ . '/app/controllers/CartController.php';
        $controller = new CartController();
        $controller->index();
    }
} 
elseif ($routes[0] === 'checkout') {
    if (isset($routes[1]) && $routes[1] === 'process') {
        require_once __DIR__ . '/app/controllers/OrderController.php';
        $controller = new OrderController();
        $controller->doCheckout();
    } else {
        require_once __DIR__ . '/app/controllers/OrderController.php';
        $controller = new OrderController();
        $controller->checkout();
    }
} 
elseif ($routes[0] === 'order' && isset($routes[1]) && $routes[1] === 'success' && isset($routes[2])) {
    require_once __DIR__ . '/app/controllers/OrderController.php';
    $controller = new OrderController();
    $controller->success($routes[2]);
} 
elseif ($routes[0] === 'login') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once __DIR__ . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->doLogin();
    } else {
        require_once __DIR__ . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->login();
    }
} 
elseif ($routes[0] === 'register') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        require_once __DIR__ . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->doRegister();
    } else {
        require_once __DIR__ . '/app/controllers/AuthController.php';
        $controller = new AuthController();
        $controller->register();
    }
} 
elseif ($routes[0] === 'logout') {
    require_once __DIR__ . '/app/controllers/AuthController.php';
    $controller = new AuthController();
    $controller->logout();
} 
elseif ($routes[0] === 'orders') {
    require_once __DIR__ . '/app/controllers/OrderController.php';
    $controller = new OrderController();
    $controller->orders();
} 
elseif ($routes[0] === 'order' && isset($routes[1])) {
    require_once __DIR__ . '/app/controllers/OrderController.php';
    $controller = new OrderController();
    $controller->orderDetails($routes[1]);
} 
elseif ($routes[0] === 'dashboard') {
    require_once __DIR__ . '/app/controllers/UserController.php';
    $controller = new UserController();
    $controller->dashboard();
} 
elseif ($routes[0] === 'profile') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (isset($_POST['_action'])) {
            require_once __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            
            if ($_POST['_action'] === 'update_profile') {
                $controller->updateProfile();
            } elseif ($_POST['_action'] === 'change_password') {
                $controller->changePassword();
            }
        } else {
            require_once __DIR__ . '/app/controllers/UserController.php';
            $controller = new UserController();
            $controller->updateProfile();
        }
    } else {
        require_once __DIR__ . '/app/controllers/UserController.php';
        $controller = new UserController();
        $controller->profile();
    }
} 
// Admin Routes
elseif ($routes[0] === 'admin') {
    if (!isset($routes[1]) || $routes[1] === 'index.php') {
        // Admin dashboard
        require_once __DIR__ . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->index();
    } 
    elseif ($routes[1] === 'login') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->doLogin();
        } else {
            require_once __DIR__ . '/app/controllers/AdminController.php';
            $controller = new AdminController();
            $controller->login();
        }
    } 
    elseif ($routes[1] === 'logout') {
        require_once __DIR__ . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->logout();
    } 
    elseif ($routes[1] === 'products') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/app/controllers/AdminController.php';
            $controller = new AdminController();
            
            if (isset($_POST['_action'])) {
                switch ($_POST['_action']) {
                    case 'store':
                        $controller->storeProduct();
                        break;
                    case 'update':
                        if (isset($routes[2])) {
                            $controller->updateProduct($routes[2]);
                        }
                        break;
                    case 'delete':
                        if (isset($routes[2])) {
                            $controller->deleteProduct($routes[2]);
                        }
                        break;
                }
            }
        } else {
            if (isset($routes[2]) && $routes[2] === 'create') {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->createProduct();
            } elseif (isset($routes[2]) && $routes[2] === 'edit' && isset($routes[3])) {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->editProduct($routes[3]);
            } elseif (isset($routes[2]) && $routes[2] === 'delete' && isset($routes[3])) {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->deleteProduct($routes[3]);
            } else {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->products();
            }
        }
    } 
    elseif ($routes[1] === 'categories') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/app/controllers/AdminController.php';
            $controller = new AdminController();
            
            if (isset($_POST['_action'])) {
                switch ($_POST['_action']) {
                    case 'store':
                        $controller->storeCategory();
                        break;
                    case 'update':
                        if (isset($routes[2])) {
                            $controller->updateCategory($routes[2]);
                        }
                        break;
                    case 'delete':
                        if (isset($routes[2])) {
                            $controller->deleteCategory($routes[2]);
                        }
                        break;
                }
            }
        } else {
            if (isset($routes[2]) && $routes[2] === 'create') {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->createCategory();
            } elseif (isset($routes[2]) && $routes[2] === 'edit' && isset($routes[3])) {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->editCategory($routes[3]);
            } elseif (isset($routes[2]) && $routes[2] === 'delete' && isset($routes[3])) {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->deleteCategory($routes[3]);
            } else {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->categories();
            }
        }
    } 
    elseif ($routes[1] === 'orders') {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            require_once __DIR__ . '/app/controllers/AdminController.php';
            $controller = new AdminController();
            
            if (isset($_POST['_action']) && $_POST['_action'] === 'update_status' && isset($routes[2])) {
                $controller->updateOrderStatus($routes[2]);
            }
        } else {
            if (isset($routes[1]) && $routes[1] === 'orders' && isset($routes[2]) && $routes[2] === 'details' && isset($routes[3])) {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->orderDetails($routes[3]);
            } elseif (isset($routes[2]) && $routes[2] === 'update-status' && isset($routes[3])) {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->updateOrderStatus($routes[3]);
            } else {
                require_once __DIR__ . '/app/controllers/AdminController.php';
                $controller = new AdminController();
                $controller->orders();
            }
        }
    } 
    elseif ($routes[1] === 'users') {
        require_once __DIR__ . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->users();
    } 
    else {
        // 404 for admin
        require_once __DIR__ . '/app/controllers/AdminController.php';
        $controller = new AdminController();
        $controller->index();
    }
} 
else {
    // 404 - Page not found
    http_response_code(404);
    echo '<!DOCTYPE html>
    <html>
    <head>
        <title>404 - Page Not Found</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container text-center py-5">
            <h1 class="display-1">404</h1>
            <p class="lead">Page not found</p>
            <a href="' . SITE_URL . '" class="btn btn-primary">Go Home</a>
        </div>
    </body>
    </html>';
}
