<?php
// Bắt đầu session và gọi cấu hình
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$msg = '';
$msgClass = '';
$msgIcon = '';

// Xử lý khi form sửa được gửi lên
if(isset($_POST['update_staff'])) {
    $id = intval($_POST['id']);
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));

    // Kiểm tra email trùng (ngoại trừ user hiện tại)
    $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email' AND id != $id");
    if(mysqli_num_rows($check_email) > 0) {
        $msg = "Email này đã được sử dụng bởi tài khoản khác.";
        $msgClass = "var(--danger-color)";
        $msgIcon = "alert-circle";
    } else {
        // Câu truy vấn cập nhật thông tin nhân viên
        $update_query = "UPDATE users SET 
            username = '$username', 
            email = '$email', 
            contact = '$contact', 
            gender = '$gender', 
            position = '$position',
            address = '$address' 
            WHERE id = $id AND role = 2";

        if(mysqli_query($conn, $update_query)) {
            $msg = "Cập nhật thông tin nhân viên thành công!";
            $msgClass = "var(--success-color)";
            $msgIcon = "check-circle";
        } else {
            $msg = "Lỗi: Không thể cập nhật thông tin.";
            $msgClass = "var(--danger-color)";
            $msgIcon = "alert-circle";
        }
    }
}

// Kiểm tra và lấy dữ liệu nhân viên hiện tại
if(isset($_GET['id'])) {
    $id = intval($_GET['id']);
} elseif (isset($_POST['id'])) {
    $id = intval($_POST['id']);
} else {
    header('Location: staff_management.php');
    exit();
}

// Lấy thông tin nhân viên để điền vào form
$query = "SELECT * FROM users WHERE id = $id AND role = 2";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0) {
    $staff = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Không tìm thấy thông tin nhân viên!'); window.location.href = 'staff_management.php';</script>";
    exit();
}

// Bắt đầu giao diện
render_admin_header('Chỉnh sửa Nhân viên');
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <!-- Nút quay lại và Tiêu đề -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
            <i data-lucide="edit-3" style="width: 22px; color: var(--primary-color);"></i>
            Cập nhật thông tin #<?php echo $staff['id']; ?>
        </h3>
        <a href="staff_management.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Danh sách
        </a>
    </div>

    <!-- Hiển thị thông báo (nếu có) -->
    <?php if ($msg): ?>
    <div style="padding: 1rem; border-left: 4px solid <?php echo $msgClass; ?>; background: #fff; border-radius: 0.5rem; border: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
        <i data-lucide="<?php echo $msgIcon; ?>" style="color: <?php echo $msgClass; ?>;"></i>
        <span style="font-weight: 500;"><?php echo $msg; ?></span>
    </div>
    <?php endif; ?>

    <!-- Form chỉnh sửa -->
    <form method="POST" action="edit_staff.php?id=<?php echo $id; ?>">
        <input type="hidden" name="id" value="<?php echo $staff['id']; ?>">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Họ và Tên -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Họ và Tên</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($staff['username']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
            
            <!-- Email -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($staff['email']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Số điện thoại -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Số điện thoại</label>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($staff['contact']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Giới tính -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Giới tính</label>
                <select name="gender" style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; background: white;">
                    <option value="Male" <?php if($staff['gender'] == 'Male') echo 'selected'; ?>>Nam</option>
                    <option value="Female" <?php if($staff['gender'] == 'Female') echo 'selected'; ?>>Nữ</option>
                    <option value="Other" <?php if($staff['gender'] == 'Other') echo 'selected'; ?>>Khác</option>
                </select>
            </div>

            <!-- Vị trí -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Vị trí công việc</label>
                <select name="position" required style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; background: white;">
                    <option value="Cake Designer" <?php if($staff['position'] == 'Cake Designer') echo 'selected'; ?>>Cake Designer</option>
                    <option value="Executive Chef" <?php if($staff['position'] == 'Executive Chef') echo 'selected'; ?>>Executive Chef</option>
                    <option value="Manager" <?php if($staff['position'] == 'Manager') echo 'selected'; ?>>Manager</option>
                </select>
            </div>

            <!-- Placeholder -->
            <div></div>

            <!-- Địa chỉ -->
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Địa chỉ</label>
                <textarea name="address" rows="3" required
                          style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; resize: vertical;"><?php echo htmlspecialchars($staff['address']); ?></textarea>
            </div>
        </div>

        <!-- Ghi chú bảo mật -->
        <div style="margin-top: 1.5rem; padding: 0.75rem 1rem; background: #eff6ff; border-radius: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: #1e40af;">
            <i data-lucide="shield" style="width: 16px; flex-shrink: 0;"></i>
            <span>Vì lý do bảo mật, mật khẩu không thể thay đổi từ trang này.</span>
        </div>

        <!-- Nút lưu -->
        <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
            <a href="staff_management.php" class="btn" style="background: #f1f5f9; text-decoration: none; color: var(--text-main);">Hủy bỏ</a>
            <button type="submit" name="update_staff" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
                <i data-lucide="save" style="width: 16px;"></i> Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (typeof lucide !== 'undefined') {
            lucide.createIcons();
        }
    });
</script>

<?php 
render_admin_footer(); 
?>
