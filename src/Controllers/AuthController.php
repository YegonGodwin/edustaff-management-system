<?php

namespace App\Controllers;

use App\Core\View;
use App\Core\Session;
use App\Models\User;
use App\Models\School;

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
            $dest = Session::get('role') === 'teacher' ? '/teacher-management-system/public/teacher/dashboard' : '/teacher-management-system/public/';
            header('Location: ' . $dest);
            exit;
        }

        // Pull lightweight live stats for the sign-in showcase panel
        $portalStats = [
            'active_schools' => 0,
            'counties_count' => 0,
            'total_capacity' => 0,
        ];

        try {
            $schoolSummary = (new School())->getCapacitySummary();
            $portalStats = [
                'active_schools' => $schoolSummary['active_schools'],
                'counties_count' => $schoolSummary['counties_count'],
                'total_capacity' => $schoolSummary['total_capacity'],
            ];
        } catch (\Throwable) {
            // Keep graceful defaults if DB is temporarily unavailable
        }

        View::renderWithLayout('auth/login', [
            'title' => 'Sign In - Teacher Management System',
            'fullBleedGuest' => true,
            'portalStats' => $portalStats,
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
            Session::set('old_username', $username);
            Session::flash('error', 'Please provide both username and password');
            header('Location: /teacher-management-system/public/login');
            exit;
        }

        // Authenticate
        $user = $this->userModel->authenticate($username, $password);

        if ($user) {
            Session::remove('old_username');
            // Set session data
            Session::set('user_id', $user['id']);
            Session::set('username', $user['username']);
            Session::set('full_name', $user['full_name']);
            Session::set('role', $user['role']);

            Session::flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            $dest = $user['role'] === 'teacher' ? '/teacher-management-system/public/teacher/dashboard' : '/teacher-management-system/public/';
            header('Location: ' . $dest);
            exit;
        } else {
            Session::set('old_username', $username);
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
