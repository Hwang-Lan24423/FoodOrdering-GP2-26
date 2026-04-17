<?php
// Gọi tệp cấu hình cơ sở dữ liệu
require_once __DIR__ . '/../config/database.php';
$output='';

// Kiểm tra xem có nhận được chuỗi tìm kiếm từ AJAX không
if(isset($_POST['query'])){
    $search = $_POST['query'];
    // Tìm kiếm nhân viên theo ID, Tên hoặc Vị trí (chỉ lấy tài khoản staff role = 2)
    $stmt = $conn->prepare("SELECT * FROM users WHERE (id LIKE CONCAT('%',?,'%') OR username LIKE CONCAT('%',?,'%') OR position LIKE CONCAT('%',?,'%')) AND role = 2 ORDER BY id ASC");
    $stmt->bind_param("sss", $search, $search, $search);
}
else{
    // Mặc định lấy danh sách tất cả nhân viên
    $stmt = $conn->prepare("SELECT * FROM users WHERE role = 2 ORDER BY id ASC");
}
$stmt->execute();
$result = $stmt->get_result();

// Badge styles cho position
$badge_styles = [
    'Cake Designer' => 'background: #fef3c7; color: #92400e;',
    'Executive Chef' => 'background: #dcfce7; color: #166534;',
    'Manager' => 'background: #e0f2fe; color: #075985;',
];

// Nếu tìm thấy kết quả
if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $pos = $row['position'] ?? 'Chưa xác định';
        $style = $badge_styles[$pos] ?? 'background: #f1f5f9; color: #64748b;';
        
        $output .= "
        <tr>
            <td>#".$row['id']."</td>
            <td style='font-weight: 500;'>".htmlspecialchars($row['username'])."</td>  
            <td style='color: var(--text-muted);'>".htmlspecialchars($row['email'])."</td>
            <td><span class='badge' style='".$style."'>".htmlspecialchars($pos)."</span></td>
            <td style='text-align: right;'>
                <div style='display: flex; justify-content: flex-end; gap: 0.5rem;'>
                    <!-- Nút Xem chi tiết (Xanh dương) -->
                    <a href='view_staff.php?id=".$row['id']."' class='btn' style='background: #eff6ff; color: #3b82f6; padding: 0.4rem 0.6rem; text-decoration: none;' title='Xem chi tiết'>
                        <i data-lucide='eye' style='width: 16px;'></i>
                    </a>
                    <!-- Nút Chỉnh sửa (Cam) -->
                    <a href='edit_staff.php?id=".$row['id']."' class='btn' style='background: #fef3c7; color: #d97706; padding: 0.4rem 0.6rem; text-decoration: none;' title='Chỉnh sửa'>
                        <i data-lucide='edit' style='width: 16px;'></i>
                    </a>
                    <!-- Nút Xóa (Đỏ) -->
                    <a href='delete_staff.php?id=".$row['id']."' onclick=\"return confirm('Bạn có chắc chắn muốn xóa nhân viên này không?');\" class='btn' style='background: #fee2e2; color: #ef4444; padding: 0.4rem 0.6rem; text-decoration: none;' title='Xóa'>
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
    echo "<tr><td colspan='5' style='text-align:center; padding: 2rem; color: var(--text-muted);'>Không tìm thấy nhân viên nào!</td></tr>";
}
?>
