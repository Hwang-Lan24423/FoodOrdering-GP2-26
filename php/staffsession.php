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
}	
?>
