<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id']))
{
		echo "<script>alert('Please login!'); window.location.href='stafflogin.php';</script>";
}
else{
	$id = $_SESSION["id"];
    // Tự động gán role cho Staff nếu chưa có (Role 2) để tương thích với session(staffadmin).php
    if (!isset($_SESSION['role'])) {
        $_SESSION['role'] = 2;
    }
}	
?>
