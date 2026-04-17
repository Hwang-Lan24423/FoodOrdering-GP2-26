<?php
require dirname(__FILE__) . '/../php/config.php';
$result = $conn->query("DESCRIBE sales");
while($row = $result->fetch_assoc()){
    print_r($row);
}
?>
