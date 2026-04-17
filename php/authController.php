<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';

$auth = new AuthController();
$errors = array();
$username = "";
$email = "";

// SIGN UP
if (isset($_POST['signup-btn'])) {
    $result = $auth->signup($_POST);
    if ($result['success']) {
        header('location: ' . $result['redirect']);
        exit();
    } else {
        $errors = $result['errors'];
        $username = $_POST['username'] ?? '';
        $email = $_POST['email'] ?? '';
    }
}

// LOGIN
if (isset($_POST['login-btn'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    $result = $auth->login($username, $password, 1); // Customer role
    
    if ($result['success']) {
        header('location: ' . $result['redirect']);
        exit();
    } else {
        $errors = $result['errors'];
    }
}

// LOGOUT
if (isset($_GET['logout'])) {
    $auth->logout($_SESSION['role'] ?? 1);
}

// Verification function expected by index.php
function verifyUser($token) {
    global $auth;
    $auth->verify($token, $_SESSION['role'] ?? 1);
}

// Reset Password function expected by index.php
function resetPassword($token) {
    // Basic logic for reset password routing
    $_SESSION['password-token'] = $token;
    header('location: reset_password.php');
    exit();
}

// Staff Login
if (isset($_POST['staff-login-btn'])) {
    $result = $auth->login($_POST['username'], $_POST['password'], 2); // Staff role
    if ($result['success']) {
        header('location: ' . $result['redirect']);
        exit();
    } else {
        $errors = $result['errors'];
    }
}

// Admin Login
if (isset($_POST['admin-login-btn'])) {
    $result = $auth->login($_POST['username'], $_POST['password'], 3); // Admin role
    if ($result['success']) {
        header('location: ' . $result['redirect']);
        exit();
    } else {
        $errors = $result['errors'];
    }
}

// FORGOT PASSWORD
if (isset($_POST['forgot-password'])) {
    $result = $auth->forgotPassword($_POST['email']);
    if ($result['success']) {
        header('location: ' . $result['redirect']);
        exit();
    } else {
        $errors = $result['errors'];
    }
}

// RESET PASSWORD
if (isset($_POST['reset-password-btn'])) {
    $result = $auth->updatePassword($_POST['password'], $_POST['passwordConf'], $_SESSION['email']);
    if ($result['success']) {
        $_SESSION['message'] = "Password has been reset successfully!";
        header('location: ' . $result['redirect']);
        exit();
    } else {
        $errors = $result['errors'];
    }
}
?>
