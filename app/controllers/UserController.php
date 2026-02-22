<?php
/**
 * User Controller
 * Handles user profile management
 */

require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/Helper.php';
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    /**
     * User dashboard
     */
    public function dashboard() {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        $user = get_user();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/user/dashboard.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Edit profile
     */
    public function profile() {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        $user = get_user();

        include __DIR__ . '/../views/frontend/layouts/header.php';
        include __DIR__ . '/../views/frontend/user/profile.php';
        include __DIR__ . '/../views/frontend/layouts/footer.php';
    }

    /**
     * Update profile
     */
    public function updateProfile() {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = isset($_POST['first_name']) ? trim($_POST['first_name']) : '';
            $last_name = isset($_POST['last_name']) ? trim($_POST['last_name']) : '';
            $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
            $address = isset($_POST['address']) ? trim($_POST['address']) : '';

            if (empty($first_name) || empty($last_name)) {
                set_flash('error', 'Please fill in required fields');
                redirect(SITE_URL . '/profile');
            }

            if (!validate_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Invalid CSRF token');
                redirect(SITE_URL . '/profile');
            }

            $data = [
                'first_name' => $first_name,
                'last_name' => $last_name,
                'phone' => $phone,
                'address' => $address
            ];

            $this->user->update($_SESSION['user_id'], $data);

            $_SESSION['user_name'] = $first_name . ' ' . $last_name;

            set_flash('success', 'Profile updated successfully');
            redirect(SITE_URL . '/profile');
        }

        redirect(SITE_URL . '/profile');
    }

    /**
     * Change password
     */
    public function changePassword() {
        if (!is_logged_in()) {
            redirect(SITE_URL . '/login');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
            $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
            $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

            if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
                set_flash('error', 'Please fill in all password fields');
                redirect(SITE_URL . '/profile');
            }

            if (!validate_csrf($_POST['csrf_token'] ?? '')) {
                set_flash('error', 'Invalid CSRF token');
                redirect(SITE_URL . '/profile');
            }

            if ($new_password !== $confirm_password) {
                set_flash('error', 'New passwords do not match');
                redirect(SITE_URL . '/profile');
            }

            if (strlen($new_password) < 6) {
                set_flash('error', 'Password must be at least 6 characters');
                redirect(SITE_URL . '/profile');
            }

            $user = $this->user->getById($_SESSION['user_id']);
            
            if (!password_verify($current_password, $user['password'])) {
                set_flash('error', 'Current password is incorrect');
                redirect(SITE_URL . '/profile');
            }

            $this->user->update($_SESSION['user_id'], ['password' => $new_password]);

            set_flash('success', 'Password changed successfully');
            redirect(SITE_URL . '/profile');
        }

        redirect(SITE_URL . '/profile');
    }
}
