<?php

/**
 * Register a new user
 */
function register_user($name, $email, $password, $phone, $role = 'user')
{
    global $pdo;

    // Validate email
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['error' => __('email_exists') ?? 'Email already exists'];
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, phone, role) VALUES (?, ?, ?, ?, ?)");
    if ($stmt->execute([$name, $email, $hashed_password, $phone, $role])) {
        return ['success' => true];
    }

    return ['error' => __('error')];
}

/**
 * Login user
 */
function login_user($email, $password)
{
    global $pdo;

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['name'] = $user['name'];
        return true;
    }

    return false;
}

/**
 * Logout user
 */
function logout_user()
{
    session_destroy();
    redirect(url('login'));
}

// Handle POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'login') {
            if (login_user($_POST['email'], $_POST['password'])) {
                $role = $_SESSION['role'];
                if ($role === 'admin') redirect(url('admin/dashboard'));
                elseif ($role === 'driver') redirect(url('driver/dashboard'));
                else redirect(url('home'));
            } else {
                $error = __('invalid_credentials') ?? 'Invalid email or password';
            }
        } elseif ($_POST['action'] === 'register') {
            $result = register_user($_POST['name'], $_POST['email'], $_POST['password'], $_POST['phone']);
            if (isset($result['success'])) {
                redirect(url('login'));
            } else {
                $error = $result['error'];
            }
        }
    }
}

// Handle Logout Route
if (isset($_GET['page']) && $_GET['page'] === 'logout') {
    logout_user();
}
