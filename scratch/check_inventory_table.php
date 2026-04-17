<?php
require 'config.php';
$res = mysqli_query($conn, "DESCRIBE inventory");
while($row = mysqli_fetch_assoc($res)) {
    print_r($row);
}
?>
