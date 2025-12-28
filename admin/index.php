<?php
// Start session FIRST - before any output
session_start();
ob_start();

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Define base path if not already defined
if (!defined('BASEPATH')) {
    define('BASEPATH', dirname(__DIR__));
}

require_once __DIR__ . '/../application/config/database.php';
require_once __DIR__ . '/../application/config/config.php';
require_once __DIR__ . '/../application/helpers/common_helper.php';

// Handle routing based on segments
$request_uri = $_SERVER['REQUEST_URI'];
$decoded_uri = urldecode($request_uri);

// Remove the base project path and "admin" from the URI
$project_base = '/multiple web';
$admin_base = $project_base . '/admin';

// Simplify path for routing
$path = str_replace([$project_base, '/multiple%20web'], '', $decoded_uri);
$path = trim($path, '/');

// segments: [admin, controller, action...]
$segments = explode('/', $path);
$controller_segment = '';

if (isset($segments[0]) && $segments[0] === 'admin') {
    $controller_segment = $segments[1] ?? 'dashboard';
} else {
    // If we're already in the admin folder and it's not and admin segment (shouldn't happen with proper apache)
    $controller_segment = $segments[0] ?? 'dashboard';
}

// Map segments to controllers
$controllers = [
    'login' => 'auth.php',
    'auth' => 'auth.php',
    'logout' => 'logout.php',
    'websites' => 'websites.php',
    'categories' => 'categories.php',
    'contents' => 'contents.php',
    'pages' => 'pages.php',
    'products' => 'products.php',
    'orders' => 'orders.php',
    'whatsapp' => 'whatsapp.php',
    'notifications' => 'notifications.php',
    'marketing' => 'marketing.php',
    'settings' => 'settings.php',
    'dashboard' => 'dashboard.php'
];

$controller_file = $controllers[$controller_segment] ?? 'dashboard.php';

// Force login if not logged in (and not already on login page)
if (!is_logged_in() && $controller_segment !== 'login' && $controller_segment !== 'auth') {
    require_once __DIR__ . '/controllers/auth.php';
} else {
    $controller_path = __DIR__ . '/controllers/' . $controller_file;
    if (file_exists($controller_path)) {
        require_once $controller_path;
    } else {
        require_once __DIR__ . '/controllers/dashboard.php';
    }
}
