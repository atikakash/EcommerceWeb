<?php
/**
 * Auth Controller
 * Handles user authentication (login, register, logout)
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Cart.php';

class AuthController {
    private $user;
    private $cart;

    public function __construct() {
        $this->user = new User();
        $this->cart = new Cart();
    }

    /**
     * Show login form
     */
    public function login() {
        if (is_logged_in()) {
            redirect(SITE_URL);
        }

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/auth/login.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Handle login
     */
    public function doLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';

            if (empty($email) || empty($password)) {
                set_flash('error', 'Please fill in all fields');
                redirect(SITE_URL . '/login');
            }

            if (!validate_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Invalid CSRF token');
                redirect(SITE_URL . '/login');
            }

            $user = $this->user->login($email, $password);

            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];

                $this->cart->migrateToUser($user['id']);

                set_flash('success', 'Welcome back, ' . $user['first_name'] . '!');
                redirect(SITE_URL);
            } else {
                set_flash('error', 'Invalid email or password');
                redirect(SITE_URL . '/login');
            }
        }

        redirect(SITE_URL . '/login');
    }

    /**
     * Show register form
     */
    public function register() {
        if (is_logged_in()) {
            redirect(SITE_URL);
        }

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/auth/register.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Handle registration
     */
    public function doRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
            $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
            $email = isset($_POST['email']) ? trim($_POST['email']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

            if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
                set_flash('error', 'Please fill in all fields');
                redirect(SITE_URL . '/register');
            }

            if (!validate_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Invalid CSRF token');
                redirect(SITE_URL . '/register');
            }

            if ($password !== $confirm_password) {
                set_flash('error', 'Passwords do not match');
                redirect(SITE_URL . '/register');
            }

            if (strlen($password) < 6) {
                set_flash('error', 'Password must be at least 6 characters');
                redirect(SITE_URL . '/register');
            }

            if ($this->user->emailExists($email)) {
                set_flash('error', 'Email already registered');
                redirect(SITE_URL . '/register');
            }

            $data = [
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'password' => $password
            ];

            $user_id = $this->user->register($data);

            if ($user_id) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['user_email'] = $email;

                $this->cart->migrateToUser($user_id);

                set_flash('success', 'Registration successful! Welcome to ShopMax!');
                redirect(SITE_URL);
            } else {
                set_flash('error', 'Registration failed. Please try again.');
                redirect(SITE_URL . '/register');
            }
        }

        redirect(SITE_URL . '/register');
    }

    /**
     * Logout
     */
    public function logout() {
        session_destroy();
        set_flash('success', 'You have been logged out');
        redirect(SITE_URL . '/login');
    }
}
