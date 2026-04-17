<?php
// Bắt đầu session và gọi cấu hình
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

// Kiểm tra xem có nhận được ID của khách hàng để hiển thị hay không
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
    
    // Câu lệnh SQL để lấy thông tin khách hàng
    $query = "SELECT * FROM users WHERE id = $id AND role = 1";
    $result = mysqli_query($conn, $query);
    
    // Nếu tìm thấy khách hàng
    if(mysqli_num_rows($result) > 0) {
        $customer = mysqli_fetch_assoc($result);
    } else {
        // Nếu không tìm thấy khách hàng
        echo "<script>alert('Không tìm thấy thông tin khách hàng!'); window.location.href = 'customerprofile.php';</script>";
        exit();
    }
} else {
    // Nếu không có ID
    header('Location: customerprofile.php');
    exit();
}

// Bắt đầu giao diện trang mới
render_admin_header('Chi tiết Khách hàng');
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <!-- Nút quay lại và Tiêu đề -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem;">Hồ sơ Khách hàng #<?php echo $customer['id']; ?></h3>
        <a href="customer_management.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Quay lại
        </a>
    </div>

    <!-- Hiển thị thông tin dạng Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Họ và Tên</label>
            <div style="font-weight: 600; font-size: 1.05rem;"><?php echo htmlspecialchars($customer['username'] ?? 'Không có'); ?></div>
        </div>
        
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Email</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($customer['email'] ?? 'Không có'); ?></div>
        </div>

        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Số điện thoại</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($customer['contact'] ?? 'Không có'); ?></div>
        </div>

        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Giới tính</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($customer['gender'] ?? 'Không có'); ?></div>
        </div>

        <div style="grid-column: span 2;">
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Địa chỉ giao hàng</label>
            <div style="font-weight: 500; background: #f8fafc; padding: 1rem; border-radius: 0.5rem; border: 1px solid var(--border-color);">
                <?php echo htmlspecialchars($customer['address'] ?? 'Chưa cập nhật địa chỉ'); ?>
            </div>
        </div>

        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Ngày tham gia</label>
            <div style="font-weight: 500;"><?php echo date('d/m/Y H:i', strtotime($customer['joined'])); ?></div>
        </div>

        <!-- Tình trạng Card (Chỉ hiển thị cơ bản để bảo mật) -->
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Thông tin thanh toán</label>
            <div style="font-weight: 500;">
                <?php if(!empty($customer['cardnumber'])): ?>
                    <span style="color: var(--primary-color);">Đã liên kết thẻ</span>
                <?php else: ?>
                    <span style="color: var(--text-muted);">Chưa liên kết thẻ</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Nút thao tác dưới cùng -->
    <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
        <!-- Nút sửa thông tin -->
        <a href="edit_customer.php?id=<?php echo $id; ?>" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem; text-decoration: none;">
            <i data-lucide="edit-3" style="width: 16px;"></i> Chỉnh sửa
        </a>
        <!-- Nút xóa tài khoản -->
        <a href="delete_customer.php?id=<?php echo $id; ?>" onclick="return confirm('Bạn có chắc chắn muốn xóa vĩnh viễn khách hàng này không?');" class="btn" style="background: var(--danger-color); color: white; display: flex; align-items: center; gap: 0.5rem; text-decoration: none;">
            <i data-lucide="trash-2" style="width: 16px;"></i> Xóa khách hàng
        </a>
    </div>
</div>

<?php 
// Gọi footer
render_admin_footer(); 
?>
