<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\User;

/**
 * Authentication Controller
 */
class AuthController
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    /**
     * Show login form
     */
    public function showLogin(): void
    {
        // Redirect if already logged in
        if (Session::has('user_id')) {
            header('Location: /teacher-management-system/public/');
            exit;
        }

        View::renderWithLayout('auth/login', [
            'title' => 'Login - Teacher Management System'
        ]);
    }

    /**
     * Handle login
     */
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /teacher-management-system/public/login');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        // Validate input
        if (empty($username) || empty($password)) {
            Session::flash('error', 'Please provide both username and password');
            header('Location: /teacher-management-system/public/login');
            exit;
        }

        // Authenticate
        $user = $this->userModel->authenticate($username, $password);

        if ($user) {
            // Set session data
            Session::set('user_id', $user['id']);
            Session::set('username', $user['username']);
            Session::set('full_name', $user['full_name']);
            Session::set('role', $user['role']);

            Session::flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            header('Location: /teacher-management-system/public/');
            exit;
        } else {
            Session::flash('error', 'Invalid username or password');
            header('Location: /teacher-management-system/public/login');
            exit;
        }
    }

    /**
     * Handle logout
     */
    public function logout(): void
    {
        $name = Session::get('full_name', 'User');
        Session::destroy();
        Session::start();
        Session::flash('success', 'Goodbye, ' . $name . '! You have been logged out.');
        header('Location: /teacher-management-system/public/login');
        exit;
    }

    /**
     * Check if user is authenticated
     */
    public static function isAuthenticated(): bool
    {
        return Session::has('user_id');
    }

    /**
     * Require authentication (middleware-like)
     */
    public static function requireAuth(): void
    {
        if (!self::isAuthenticated()) {
            Session::flash('error', 'Please login to access this page');
            header('Location: /teacher-management-system/public/login');
            exit;
        }
    }

    /**
     * Check if user has role
     */
    public static function hasRole(string $role): bool
    {
        return Session::get('role') === $role;
    }

    /**
     * Require specific role
     */
    public static function requireRole(string $role): void
    {
        self::requireAuth();
        
        if (!self::hasRole($role)) {
            Session::flash('error', 'You do not have permission to access this page');
            header('Location: /teacher-management-system/public/');
            exit;
        }
    }
}
