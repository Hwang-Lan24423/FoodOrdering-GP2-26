<?php
// Bắt đầu session và gọi cấu hình
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$msg = '';
$msgClass = '';

// Xử lý khi form sửa được gửi lên
if(isset($_POST['update_customer'])) {
    $id = intval($_POST['id']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    // Bản truy vấn cập nhật thông tin người dùng
    $update_query = "UPDATE users SET 
        username = '$username', 
        email = '$email', 
        contact = '$contact', 
        gender = '$gender', 
        address = '$address' 
        WHERE id = $id AND role = 1";

    if(mysqli_query($conn, $update_query)) {
        $msg = "Cập nhật thông tin khách hàng thành công!";
        $msgClass = "var(--success-color)";
    } else {
        $msg = "Lỗi: Không thể cập nhật thông tin.";
        $msgClass = "var(--danger-color)";
    }
}

// Kiểm tra và lấy dữ liệu khách hàng hiện tại
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
} elseif (isset($_POST['id'])) {
    $id = intval($_POST['id']);
} else {
    header('Location: customer_management.php');
    exit();
}

// Lấy thông tin khách hàng để điền vào form
$query = "SELECT * FROM users WHERE id = $id AND role = 1";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0) {
    $customer = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Không tìm thấy thông tin khách hàng!'); window.location.href = 'customer_management.php';</script>";
    exit();
}

// Bắt đầu giao diện
render_admin_header('Chỉnh sửa Khách hàng');
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <!-- Nút quay lại và Tiêu đề -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem;">Cập nhật thông tin #<?php echo $customer['id']; ?></h3>
        <a href="customer_management.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Danh sách
        </a>
    </div>

    <!-- Hiển thị thông báo (nếu có) -->
    <?php if ($msg): ?>
    <div style="padding: 1rem; border-left: 4px solid <?php echo $msgClass; ?>; background: #fff; border-radius: 0.5rem; border: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
        <i data-lucide="info" style="color: <?php echo $msgClass; ?>;"></i>
        <span style="font-weight: 500;"><?php echo $msg; ?></span>
    </div>
    <?php endif; ?>

    <!-- Form chỉnh sửa -->
    <form method="POST" action="edit_customer.php?id=<?php echo $id; ?>">
        <input type="hidden" name="id" value="<?php echo $customer['id']; ?>">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Họ và Tên -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Họ và Tên</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($customer['username']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
            
            <!-- Email -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($customer['email']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Số điện thoại -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Số điện thoại</label>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($customer['contact']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Giới tính -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Giới tính</label>
                <select name="gender" style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; background: white;">
                    <option value="Male" <?php if($customer['gender'] == 'Male') echo 'selected'; ?>>Nam</option>
                    <option value="Female" <?php if($customer['gender'] == 'Female') echo 'selected'; ?>>Nữ</option>
                    <option value="Other" <?php if($customer['gender'] == 'Other') echo 'selected'; ?>>Khác</option>
                </select>
            </div>

            <!-- Địa chỉ -->
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Địa chỉ giao hàng</label>
                <textarea name="address" rows="3" required
                          style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; resize: vertical;"><?php echo htmlspecialchars($customer['address']); ?></textarea>
            </div>
        </div>

        <!-- Nút lưu -->
        <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
            <a href="customer_management.php" class="btn" style="background: #f1f5f9; text-decoration: none; color: var(--text-main);">Hủy bỏ</a>
            <button type="submit" name="update_customer" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
                <i data-lucide="save" style="width: 16px;"></i> Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<?php 
// Làm mới lại icon Lucide sau khi hiển thị form
?>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>

<?php 
// Gọi footer
render_admin_footer(); 
?>
