<?php
// Gọi tệp cấu hình cơ sở dữ liệu
require_once __DIR__ . '/../config/database.php';
$output='';

// Kiểm tra xem có nhận được chuỗi tìm kiếm từ AJAX không
if(isset($_POST['query'])){
    $search = $_POST['query'];
    // Tìm kiếm khách hàng theo ID hoặc Tên (chỉ lấy tài khoản khách hàng role = 1)
    $stmt = $conn->prepare("SELECT * FROM users WHERE (id LIKE CONCAT('%',?,'%') OR username LIKE CONCAT('%',?,'%') OR email LIKE CONCAT('%',?,'%')) AND role = 1 ORDER BY id ASC");
    $stmt->bind_param("sss", $search, $search, $search);
}
else{
    // Mặc định lấy danh sách tất cả khách hàng
    $stmt = $conn->prepare("SELECT * FROM users WHERE role = 1 ORDER BY id ASC");
}
$stmt->execute();
$result = $stmt->get_result();

// Nếu tìm thấy kết quả
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        // Tạo HTML cho mỗi dòng kết quả
        $joined_date = date('d/m/Y', strtotime($row['joined']));
        $contact = htmlspecialchars($row['contact'] ?? '-');
        $email = htmlspecialchars($row['email']);
        $username = htmlspecialchars($row['username']);
        
        $output .= "
        <tr>
            <td>#".$row['id']."</td>
            <td style='font-weight: 500;'>".$username."</td>  
            <td style='color: var(--text-muted);'>".$email."</td>
            <td>".$contact."</td>
            <td>".$joined_date."</td>
            <td style='text-align: right;'>
                <div style='display: flex; justify-content: flex-end; gap: 0.5rem;'>
                    <!-- Nút Xem chi tiết (Xanh dương) -->
                    <a href='view_customer.php?id=".$row['id']."' class='btn' style='background: #eff6ff; color: #3b82f6; padding: 0.4rem 0.6rem; text-decoration: none;' title='Xem chi tiết'>
                        <i data-lucide='eye' style='width: 16px;'></i>
                    </a>
                    <!-- Nút Chỉnh sửa (Cam) -->
                    <a href='edit_customer.php?id=".$row['id']."' class='btn' style='background: #fef3c7; color: #d97706; padding: 0.4rem 0.6rem; text-decoration: none;' title='Chỉnh sửa'>
                        <i data-lucide='edit' style='width: 16px;'></i>
                    </a>
                    <!-- Nút Xóa (Đỏ) -->
                    <a href='delete_customer.php?id=".$row['id']."' onclick=\"return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn khách hàng này không?');\" class='btn' style='background: #fee2e2; color: #ef4444; padding: 0.4rem 0.6rem; text-decoration: none;' title='Xóa'>
                        <i data-lucide='trash-2' style='width: 16px;'></i>
                    </a>
                </div>
            </td>
        </tr>";
    }
    echo $output;
}
else {
    // Nếu không tìm thấy kết quả
    echo "<tr><td colspan='6' style='text-align:center; padding: 2rem; color: var(--text-muted);'>Không tìm thấy hồ sơ nào!</td></tr>";
}
?>
