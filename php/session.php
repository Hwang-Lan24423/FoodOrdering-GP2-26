<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
} else {
    // If user is logged in but not verified, redirect to pending verification page
    if (isset($_SESSION['verified']) && $_SESSION['verified'] == 0) {
        // Allow logout even if not verified
        if (!isset($_GET['logout'])) {
            header("Location: pending_verification.php");
            exit();
        }
    }
    $id = $_SESSION["id"];
}
?>
