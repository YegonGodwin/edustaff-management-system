<?php

/**
 * Application Entry Point
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define paths
define('ROOT_PATH', dirname(__DIR__));
define('PUBLIC_PATH', __DIR__);

// Autoloader
require_once ROOT_PATH . '/vendor/autoload.php';

// Start session
App\Core\Session::start();

// Initialize router
$router = new App\Core\Router('/teacher-management-system/public');

// Load routes
require_once ROOT_PATH . '/routes/web.php';

// Dispatch request
$router->dispatch();
