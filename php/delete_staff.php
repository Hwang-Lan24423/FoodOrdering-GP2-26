<?php
// Bắt đầu session và gọi cấu hình database
session_start();
require_once __DIR__ . '/../config/database.php';

// Kiểm tra xem có nhận được ID của nhân viên để xóa hay không
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Câu lệnh SQL để xóa nhân viên (chỉ xóa khi có role = 2 tức là Staff)
    $delete_query = "DELETE FROM users WHERE id = $id AND role = 2";
    
    // Thực thi câu lệnh
    if(mysqli_query($conn, $delete_query)) {
        // Kiểm tra xem có dòng nào bị ảnh hưởng không
        if(mysqli_affected_rows($conn) > 0) {
            echo "<script>
                alert('Đã xóa nhân viên thành công!');
                window.location.href = 'staff_management.php';
            </script>";
        } else {
            echo "<script>
                alert('Không tìm thấy nhân viên để xóa!');
                window.location.href = 'staff_management.php';
            </script>";
        }
    } else {
        // Nếu có lỗi xảy ra
        echo "<script>
            alert('Lỗi: Không thể xóa nhân viên. Vui lòng thử lại!');
            window.location.href = 'staff_management.php';
        </script>";
    }
} else {
    // Nếu không có ID được truyền vào, chuyển hướng về trang danh sách
    header('Location: staff_management.php');
    exit();
}
?>
