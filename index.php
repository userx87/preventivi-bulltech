<?php
/**
 * MSP Preventivi - Bulltech Informatica Srl
 * Main entry point for the application
 */

// Constants are defined in config.php

// Include error configuration first
require_once 'config/error_config.php';

// Include configuration first
require_once 'config/config.php';

// Start session with secure settings
ini_set('session.cookie_httponly', 1);
ini_set('session.cookie_secure', 0); // Set to 1 in production with HTTPS
ini_set('session.cookie_samesite', 'Strict');
ini_set('session.gc_maxlifetime', SESSION_LIFETIME);
session_start();

// Include database connection and functions
require_once 'src/includes/database.php';
require_once 'src/includes/functions.php';

// Simple routing based on GET parameters
$page = isset($_GET['page']) ? $_GET['page'] : 'login';
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

// Check authentication for protected pages
$public_pages = ['login', 'logout'];
if (!in_array($page, $public_pages) && !isset($_SESSION['user_id'])) {
    header('Location: index.php?page=login');
    exit;
}

// Check session timeout for authenticated users
if (isset($_SESSION['user_id']) && isset($_SESSION['login_time'])) {
    if (time() - $_SESSION['login_time'] > SESSION_LIFETIME) {
        logActivity('session_timeout', "User ID: {$_SESSION['user_id']}, Session ID: " . session_id());
        session_destroy();
        header('Location: index.php?page=login&error=session_expired');
        exit;
    }
}

// Route to appropriate controller
switch ($page) {
    case 'login':
        require_once 'src/controllers/AuthController.php';
        $controller = new AuthController();
        break;

    case 'dashboard':
        require_once 'src/controllers/DashboardController.php';
        $controller = new DashboardController();
        break;

    case 'clients':
        require_once 'src/controllers/ClientController.php';
        $controller = new ClientController();
        break;

    case 'quotes':
        require_once 'src/controllers/QuoteController.php';
        $controller = new QuoteController();
        break;

    case 'wizard':
        require_once 'src/controllers/WizardController.php';
        $controller = new WizardController();
        break;

    case 'logout':
        session_destroy();
        header('Location: index.php?page=login');
        exit;

    default:
        require_once 'src/controllers/DashboardController.php';
        $controller = new DashboardController();
        $action = 'index';
        break;
}

// Execute the requested action
if (method_exists($controller, $action)) {
    $controller->$action();
} else {
    // Handle 404 or invalid action
    http_response_code(404);
    echo "Page not found";
}
?>