<?php
// Bắt đầu session và gọi cấu hình database
session_start();
require_once __DIR__ . '/../config/database.php';

// Kiểm tra xem có nhận được ID của khách hàng để xóa hay không
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Câu lệnh SQL để xóa vĩnh viễn khách hàng (chỉ xóa khi có role = 1 tức là Khách hàng)
    // Các bảng như cart và orders liên kết với users thông qua khóa ngoại (Foreign Key)
    // có ON DELETE CASCADE nên các dữ liệu liên quan cũng sẽ bị xóa tự động.
    $delete_query = "DELETE FROM users WHERE id = $id AND role = 1";
    
    // Thực thi câu lệnh
    if(mysqli_query($conn, $delete_query)) {
        // Nếu xóa thành công
        echo "<script>
            alert('Đã xóa khách hàng thành công!');
            window.location.href = 'customer_management.php';
        </script>";
    } else {
        // Nếu có lỗi xảy ra
        echo "<script>
            alert('Lỗi: Không thể xóa khách hàng. Vui lòng thử lại!');
            window.location.href = 'customer_management.php';
        </script>";
    }
} else {
    // Nếu không có ID được truyền vào, chuyển hướng về trang danh sách
    header('Location: customer_management.php');
    exit();
}
?>
