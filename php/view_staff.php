<?php
// Bắt đầu session và gọi cấu hình
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

// Kiểm tra xem có nhận được ID của nhân viên để hiển thị hay không
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Câu lệnh SQL để lấy thông tin nhân viên
    $query = "SELECT * FROM users WHERE id = $id AND role = 2";
    $result = mysqli_query($conn, $query);
    
    // Nếu tìm thấy nhân viên
    if(mysqli_num_rows($result) > 0) {
        $staff = mysqli_fetch_assoc($result);
    } else {
        // Nếu không tìm thấy nhân viên
        echo "<script>alert('Không tìm thấy thông tin nhân viên!'); window.location.href = 'staff_management.php';</script>";
        exit();
    }
} else {
    // Nếu không có ID
    header('Location: staff_management.php');
    exit();
}

// Badge style cho position
$badge_styles = [
    'Cake Designer' => 'background: #fef3c7; color: #92400e;',
    'Executive Chef' => 'background: #dcfce7; color: #166534;',
    'Manager' => 'background: #e0f2fe; color: #075985;',
];
$pos = $staff['position'] ?? 'Chưa xác định';
$pos_style = $badge_styles[$pos] ?? 'background: #f1f5f9; color: #64748b;';

// Bắt đầu giao diện trang mới
render_admin_header('Chi tiết Nhân viên');
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <!-- Nút quay lại và Tiêu đề -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
            <i data-lucide="user-cog" style="width: 22px; color: var(--primary-color);"></i>
            Hồ sơ Nhân viên #<?php echo $staff['id']; ?>
        </h3>
        <a href="staff_management.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Quay lại
        </a>
    </div>

    <!-- Hiển thị thông tin dạng Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Họ và Tên</label>
            <div style="font-weight: 600; font-size: 1.05rem;"><?php echo htmlspecialchars($staff['username'] ?? 'Không có'); ?></div>
        </div>
        
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Email</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($staff['email'] ?? 'Không có'); ?></div>
        </div>

        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Số điện thoại</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($staff['contact'] ?? 'Không có'); ?></div>
        </div>

        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Giới tính</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($staff['gender'] ?? 'Không có'); ?></div>
        </div>

        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Vị trí công việc</label>
            <div>
                <span class="badge" style="<?php echo $pos_style; ?> font-size: 0.85rem; padding: 0.35rem 0.85rem;"><?php echo htmlspecialchars($pos); ?></span>
            </div>
        </div>

        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Ngày tham gia</label>
            <div style="font-weight: 500;"><?php echo date('d/m/Y H:i', strtotime($staff['joined'])); ?></div>
        </div>

        <div style="grid-column: span 2;">
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Địa chỉ</label>
            <div style="font-weight: 500; background: #f8fafc; padding: 1rem; border-radius: 0.5rem; border: 1px solid var(--border-color);">
                <?php echo htmlspecialchars($staff['address'] ?? 'Chưa cập nhật địa chỉ'); ?>
            </div>
        </div>

        <!-- Trạng thái tài khoản -->
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Trạng thái tài khoản</label>
            <div style="font-weight: 500;">
                <?php if($staff['verified'] == 1): ?>
                    <span style="color: var(--success-color); display: flex; align-items: center; gap: 0.35rem;">
                        <i data-lucide="check-circle" style="width: 16px;"></i> Đã xác minh
                    </span>
                <?php else: ?>
                    <span style="color: var(--warning-color); display: flex; align-items: center; gap: 0.35rem;">
                        <i data-lucide="clock" style="width: 16px;"></i> Chờ xác minh
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Nút thao tác dưới cùng -->
    <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
        <!-- Nút sửa thông tin -->
        <a href="edit_staff.php?id=<?php echo $id; ?>" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none;">
            <i data-lucide="edit-3" style="width: 16px;"></i> Chỉnh sửa
        </a>
        <!-- Nút xóa -->
        <a href="delete_staff.php?id=<?php echo $id; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa nhân viên này không?');" class="btn" style="background: var(--danger-color); color: white; display: flex; align-items: center; gap: 0.5rem; text-decoration: none;">
            <i data-lucide="trash-2" style="width: 16px;"></i> Xóa nhân viên
        </a>
    </div>
</div>

<?php 
render_admin_footer(); 
?>
