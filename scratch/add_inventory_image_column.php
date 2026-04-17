<?php
require 'config.php';
$sql = "ALTER TABLE inventory ADD COLUMN image VARCHAR(255) DEFAULT 'assets/img/670165975_p12.jpg'";
if(mysqli_query($conn, $sql)) {
    echo "Thêm cột image thành công!";
} else {
    echo "Lỗi: " . mysqli_error($conn);
}
?>
