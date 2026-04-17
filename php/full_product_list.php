<?php
require_once __DIR__ . '/../config/database.php';
$r = mysqli_query($conn, 'SELECT * FROM product');
while ($row = mysqli_fetch_assoc($r)) {
    echo "ID: " . $row['product_id'] . " | Name: " . $row['product_name'] . " | Price: " . $row['product_price'] . "\n";
}
?>
