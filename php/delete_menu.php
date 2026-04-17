<?php
session_start();
require_once __DIR__ . '/../config/database.php';

if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Lấy tên ảnh trước khi xóa để xóa file ở thư mục image/
    $img_query = "SELECT product_image FROM product WHERE product_id = $id";
    $img_res = mysqli_query($conn, $img_query);
    if(mysqli_num_rows($img_res) > 0) {
        $row = mysqli_fetch_assoc($img_res);
        $image_path = $row['product_image'];
        
        // Xóa sản phẩm khỏi CSDL
        $del_query = "DELETE FROM product WHERE product_id = $id";
        if(mysqli_query($conn, $del_query)) {
            // Xóa file ảnh vật lý nếu không phải ảnh mặc định
            if(file_exists($image_path) && strpos($image_path, 'default.png') === false) {
                unlink($image_path);
            }
            echo "<script>alert('Đã xóa món ăn thành công!'); window.location.href = 'admin_menu.php';</script>";
        } else {
            echo "<script>alert('Lỗi: CSDL không cho phép xóa (có thể do ràng buộc giỏ hàng).'); window.location.href = 'admin_menu.php';</script>";
        }
    } else {
        echo "<script>alert('Không tìm thấy thông tin món ăn!'); window.location.href = 'admin_menu.php';</script>";
    }
} else {
    header('Location: admin_menu.php');
}
?>
