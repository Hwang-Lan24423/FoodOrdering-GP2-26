<?php
require dirname(__FILE__) . '/../php/config.php';

// 1. Drop the old milk tea only table
$conn->query("DROP TABLE IF EXISTS sales");

// 2. Rename cakesales to sales
$conn->query("RENAME TABLE cakesales TO sales");

// 3. Add milk tea columns to the new sales table
$columns = [
    'original', 'watermelon', 'mango', 'blueberry', 'apricot', 
    'matcha', 'horlicks', 'chocolate', 'taro', 'roasted', 'strawberry'
];

foreach ($columns as $col) {
    $conn->query("ALTER TABLE sales ADD COLUMN $col INT(100) NOT NULL DEFAULT 0 AFTER time");
}

echo "Database migration completed successfully!";
?>
