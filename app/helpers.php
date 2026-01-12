<?php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load language
$lang_code = $_SESSION['lang'] ?? 'ar';
$lang_file = __DIR__ . "/../lang/$lang_code.php";

if (file_exists($lang_file)) {
    $lang = include $lang_file;
} else {
    $lang = [];
}

/**
 * Translate a key
 */
function __($key)
{
    global $lang;
    return $lang[$key] ?? $key;
}

/**
 * Get current language direction
 */
function get_dir()
{
    return ($_SESSION['lang'] ?? 'ar') === 'ar' ? 'rtl' : 'ltr';
}

/**
 * Sanitize input
 */
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)));
}

/**
 * Redirect helper
 */
function redirect($url)
{
    header("Location: $url");
    exit;
}

/**
 * Check if user is logged in
 */
function auth()
{
    return isset($_SESSION['user_id']);
}

/**
 * Get current user
 */
function user()
{
    if (!auth()) return null;
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    return $stmt->fetch();
}

/**
 * Check user role
 */
function has_role($role)
{
    $user = user();
    return $user && $user['role'] === $role;
}

/**
 * Asset helper
 */
function asset($path)
{
    return "assets/" . ltrim($path, '/');
}

/**
 * URL helper
 */
function url($path)
{
    return "index.php?page=" . ltrim($path, '/');
}
