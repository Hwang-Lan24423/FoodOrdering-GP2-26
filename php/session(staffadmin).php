<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Roles: 1=Customer, 2=Staff, 3=Admin
if (!isset($_SESSION['id']) || !isset($_SESSION['role']) || $_SESSION['role'] < 2) {
    echo "<script>alert('Please login as Staff or Admin!'); window.location.href='userrole.php';</script>";
    exit();
} else {
    $id = $_SESSION["id"];
    $role = $_SESSION["role"];
}
?>
