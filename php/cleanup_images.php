<?php
require 'config.php';

// 1. Normalize slashes (convert \ to /)
$sql1 = "UPDATE product SET product_image = REPLACE(product_image, '\\\\', '/')";
if (mysqli_query($conn, $sql1)) {
    echo "Normalized slashes.\n";
}

// 2. Clean up corrupted extensions like .png.jpg"pg" or similar
// We'll use a more aggressive approach to find and fix common patterns
$result = mysqli_query($conn, "SELECT product_id, product_image FROM product");
while ($row = mysqli_fetch_assoc($result)) {
    $id = $row['product_id'];
    $path = $row['product_image'];
    
    // If the path contains a double quote or other weird characters after the extension
    if (preg_match('/(\.png|\.jpg|\.jpeg|\.webp)".*/i', $path, $matches)) {
        $clean_path = preg_replace('/(\.png|\.jpg|\.jpeg|\.webp)".*/i', '$1', $path);
        mysqli_query($conn, "UPDATE product SET product_image = '$clean_path' WHERE product_id = $id");
        echo "Cleaned ID $id: $path -> $clean_path\n";
    }
}

echo "Database cleanup complete.\n";
?>
