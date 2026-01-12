<?php

// Load Config & Helpers
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers.php';
require_once __DIR__ . '/../app/auth.php'; // Will create this next

// Simple Router
$page = $_GET['page'] ?? 'home';

// Language Switcher
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    header("Location: $redirect");
    exit;
}

// Route mapping
$routes = [
    'home' => '../views/home.php',
    'login' => '../views/auth/login.php',
    'register' => '../views/auth/register.php',
    'logout' => '../views/auth/logout.php',

    // Admin Routes
    'admin/dashboard' => '../views/admin/dashboard.php',
    'admin/companies' => '../views/admin/companies/index.php',
    'admin/companies/create' => '../views/admin/companies/create.php',
    'admin/companies/edit' => '../views/admin/companies/edit.php',

    // Driver Routes
    'driver/dashboard' => '../views/driver/dashboard.php',

    // User Routes
    'user/bookings' => '../views/user/bookings.php',
    'search' => '../views/search.php',
    'booking/create' => '../views/booking/create.php',
];

// Check if route exists
if (array_key_exists($page, $routes)) {
    // Check Auth Middleware for Admin/Driver/User routes
    if (strpos($page, 'admin/') === 0 && (!auth() || !has_role('admin'))) {
        redirect(url('login'));
    }
    if (strpos($page, 'driver/') === 0 && (!auth() || !has_role('driver'))) {
        redirect(url('login'));
    }
    if (strpos($page, 'user/') === 0 && !auth()) {
        redirect(url('login'));
    }

    require_once $routes[$page];
} else {
    // 404 Page
    echo "404 - Page Not Found";
}
