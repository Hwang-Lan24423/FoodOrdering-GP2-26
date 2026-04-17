<?php
require 'php/config.php';
$res = $conn->query("SELECT COUNT(*) as count FROM sales");
$count = $res->fetch_assoc()['count'];
echo "Total records in sales: " . $count . "\n";

$res = $conn->query("SELECT * FROM sales LIMIT 1");
if ($row = $res->fetch_assoc()) {
    print_r($row);
} else {
    echo "No data found in sales table.";
}
?>
