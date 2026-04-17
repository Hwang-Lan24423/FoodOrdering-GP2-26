<?php
require dirname(__FILE__) . '/../php/config.php';
$sql = "ALTER TABLE orders ADD note TEXT NULL AFTER products";
if($conn->query($sql)){
    echo "SUCCESS: Column 'note' added to 'orders' table.";
} else {
    echo "ERROR: " . $conn->error;
}
?>
