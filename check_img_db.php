<?php
$conn = new mysqli('localhost', 'root', '', 'cartsystem');
$res = $conn->query('SELECT product_image FROM product LIMIT 1');
$row = $res->fetch_assoc();
echo "DB_VALUE: [" . $row['product_image'] . "]\n";
?>
