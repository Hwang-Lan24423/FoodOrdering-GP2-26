<?php
require_once __DIR__ . '/../config/database.php';
$con = $conn;
$id=$_REQUEST['id'];

// Lấy thông tin ảnh trước khi xóa
$img_query = "SELECT image FROM inventory WHERE id=$id";
$img_res = mysqli_query($con, $img_query);
if($img_res && mysqli_num_rows($img_res) > 0) {
    $row = mysqli_fetch_assoc($img_res);
    $image_path = $row['image'];
    
    // Xóa file vật lý nếu không phải ảnh mặc định
    if(!empty($image_path) && strpos($image_path, 'p12.jpg') === false && file_exists("../" . $image_path)) {
        unlink("../" . $image_path);
    }
}

$query = "DELETE FROM inventory WHERE id=$id"; 
$result = mysqli_query($con,$query) or die ( mysqli_error($con));
header("Location: staff_inventory.php"); 
?>
