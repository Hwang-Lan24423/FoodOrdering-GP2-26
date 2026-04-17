<?php
// Bắt đầu session và gọi cấu hình
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$msg = '';
$msgClass = '';
$msgIcon = '';

// Xử lý khi form được gửi lên
if(isset($_POST['add_staff'])) {
    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));
    $contact = mysqli_real_escape_string($conn, trim($_POST['contact']));
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $address = mysqli_real_escape_string($conn, trim($_POST['address']));
    $password = $_POST['password'];
    $passwordConf = $_POST['passwordConf'];

    // Validate dữ liệu
    $errors = [];
    
    if(empty($username)) $errors[] = "Vui lòng nhập họ và tên.";
    if(empty($email)) $errors[] = "Vui lòng nhập email.";
    if(empty($contact)) $errors[] = "Vui lòng nhập số điện thoại.";
    if(empty($password)) $errors[] = "Vui lòng nhập mật khẩu.";
    if($password !== $passwordConf) $errors[] = "Mật khẩu xác nhận không khớp.";
    if(strlen($password) < 6) $errors[] = "Mật khẩu phải có ít nhất 6 ký tự.";
    
    // Kiểm tra email trùng
    if(empty($errors)) {
        $check_email = mysqli_query($conn, "SELECT id FROM users WHERE email = '$email'");
        if(mysqli_num_rows($check_email) > 0) {
            $errors[] = "Email này đã được sử dụng.";
        }
    }

    if(empty($errors)) {
        // Hash mật khẩu
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Tạo token
        $token = bin2hex(random_bytes(16));
        
        // Insert nhân viên mới với role = 2
        $insert_query = "INSERT INTO users (username, email, contact, gender, position, address, password, token, role, verified) 
                         VALUES ('$username', '$email', '$contact', '$gender', '$position', '$address', '$hashed_password', '$token', 2, 1)";
        
        if(mysqli_query($conn, $insert_query)) {
            $msg = "Thêm nhân viên mới thành công!";
            $msgClass = "var(--success-color)";
            $msgIcon = "check-circle";
            // Reset form values
            $username = $email = $contact = $address = '';
        } else {
            $msg = "Lỗi: Không thể thêm nhân viên. " . mysqli_error($conn);
            $msgClass = "var(--danger-color)";
            $msgIcon = "alert-circle";
        }
    } else {
        $msg = implode("<br>", $errors);
        $msgClass = "var(--danger-color)";
        $msgIcon = "alert-circle";
    }
}

// Bắt đầu giao diện
render_admin_header('Thêm nhân viên mới');
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <!-- Nút quay lại và Tiêu đề -->
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem; display: flex; align-items: center; gap: 0.5rem;">
            <i data-lucide="user-plus" style="width: 22px; color: var(--primary-color);"></i>
            Thêm nhân viên mới
        </h3>
        <a href="staff_management.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Danh sách
        </a>
    </div>

    <!-- Hiển thị thông báo (nếu có) -->
    <?php if ($msg): ?>
    <div style="padding: 1rem; border-left: 4px solid <?php echo $msgClass; ?>; background: #fff; border-radius: 0.5rem; border: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; align-items: flex-start; gap: 0.75rem;">
        <i data-lucide="<?php echo $msgIcon; ?>" style="color: <?php echo $msgClass; ?>; flex-shrink: 0; margin-top: 2px;"></i>
        <span style="font-weight: 500;"><?php echo $msg; ?></span>
    </div>
    <?php endif; ?>

    <!-- Form thêm mới -->
    <form method="POST" action="add_staff.php">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Họ và Tên -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Họ và Tên <span style="color: var(--danger-color);">*</span></label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;"
                       placeholder="Nhập họ và tên">
            </div>
            
            <!-- Email -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Email <span style="color: var(--danger-color);">*</span></label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;"
                       placeholder="example@email.com">
            </div>

            <!-- Số điện thoại -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Số điện thoại <span style="color: var(--danger-color);">*</span></label>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($contact ?? ''); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;"
                       placeholder="0xx-xxx-xxxx">
            </div>

            <!-- Giới tính -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Giới tính</label>
                <select name="gender" style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; background: white;">
                    <option value="Male">Nam</option>
                    <option value="Female">Nữ</option>
                    <option value="Other">Khác</option>
                </select>
            </div>

            <!-- Vị trí -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Vị trí công việc <span style="color: var(--danger-color);">*</span></label>
                <select name="position" required style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; background: white;">
                    <option value="" disabled selected>-- Chọn vị trí --</option>
                    <option value="Cake Designer">Cake Designer</option>
                    <option value="Executive Chef">Executive Chef</option>
                    <option value="Manager">Manager</option>
                </select>
            </div>

            <!-- Placeholder for grid alignment -->
            <div></div>

            <!-- Địa chỉ -->
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Địa chỉ</label>
                <textarea name="address" rows="3"
                          style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; resize: vertical;"
                          placeholder="Nhập địa chỉ nhân viên"><?php echo htmlspecialchars($address ?? ''); ?></textarea>
            </div>

            <!-- Mật khẩu -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Mật khẩu <span style="color: var(--danger-color);">*</span></label>
                <input type="password" name="password" required minlength="6"
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;"
                       placeholder="Tối thiểu 6 ký tự">
            </div>

            <!-- Xác nhận mật khẩu -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Xác nhận mật khẩu <span style="color: var(--danger-color);">*</span></label>
                <input type="password" name="passwordConf" required minlength="6"
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;"
                       placeholder="Nhập lại mật khẩu">
            </div>
        </div>

        <!-- Nút hành động -->
        <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
            <a href="staff_management.php" class="btn" style="background: #f1f5f9; text-decoration: none; color: var(--text-main);">Hủy bỏ</a>
            <button type="submit" name="add_staff" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
                <i data-lucide="user-plus" style="width: 16px;"></i> Thêm nhân viên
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
