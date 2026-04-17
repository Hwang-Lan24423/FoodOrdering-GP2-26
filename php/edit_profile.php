<?php
include("session(staffadmin).php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$id = $_SESSION['id'];
$msg = '';
$msgClass = '';

// Khởi tạo CSRF Token đơn giản
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

// Xử lý khi Submit form
if(isset($_POST['update_profile'])) {
    if(!hash_equals($_SESSION['token'], $_POST['token'])) {
        $msg = "Lỗi xác thực (CSRF failed).";
        $msgClass = "var(--danger-color)";
    } else {
        $username = mysqli_real_escape_string($conn, $_POST['username']);
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $contact = mysqli_real_escape_string($conn, $_POST['contact']);
        $gender = mysqli_real_escape_string($conn, $_POST['gender']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $password = $_POST['password'];
        $passwordConf = $_POST['passwordConf'];
        
        // Kiểm tra mật khẩu (nếu có nhập)
        if(!empty($password)) {
            if($password !== $passwordConf) {
                $msg = "Mật khẩu xác nhận không khớp!";
                $msgClass = "var(--danger-color)";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $update_query = "UPDATE users SET username=?, email=?, contact=?, gender=?, address=?, password=? WHERE id=?";
                $stmt = mysqli_prepare($conn, $update_query);
                mysqli_stmt_bind_param($stmt, "ssssssi", $username, $email, $contact, $gender, $address, $hashed_password, $id);
            }
        } else {
            // Không đổi mật khẩu
            $update_query = "UPDATE users SET username=?, email=?, contact=?, gender=?, address=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, "sssssi", $username, $email, $contact, $gender, $address, $id);
        }

        if(empty($msg)) {
            if(mysqli_stmt_execute($stmt)) {
                $msg = "Cập nhật thông tin thành công!";
                $msgClass = "var(--success-color)";
                $_SESSION['username'] = $username; // Cập nhật session name
            } else {
                $msg = "Lỗi: Không thể lưu thông tin vào CSDL.";
                $msgClass = "var(--danger-color)";
            }
        }
    }
}

// Lấy thông tin hiện tại
$query = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $query);
if(mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Không tìm thấy thông tin quản trị viên!'); window.location.href = 'admin_dashboard.php';</script>";
    exit();
}

render_admin_header('Chỉnh sửa Hồ sơ');
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem;">Cập nhật Thông tin Cá nhân</h3>
        <a href="admin_profile.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Trở về Hồ sơ
        </a>
    </div>

    <?php if ($msg): ?>
    <div style="padding: 1rem; border-left: 4px solid <?php echo $msgClass; ?>; background: #fff; border-radius: 0.5rem; border: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
        <i data-lucide="info" style="color: <?php echo $msgClass; ?>;"></i>
        <span style="font-weight: 500;"><?php echo $msg; ?></span>
    </div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="hidden" name="token" value="<?php echo $_SESSION['token']; ?>">

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Họ và Tên -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Họ và Tên</label>
                <input type="text" name="username" value="<?php echo htmlspecialchars($admin['username']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
            
            <!-- Email -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($admin['email']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Số điện thoại -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Số điện thoại</label>
                <input type="text" name="contact" value="<?php echo htmlspecialchars($admin['contact']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Giới tính -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Giới tính</label>
                <select name="gender" style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; background: white;">
                    <option value="Male" <?php if($admin['gender'] == 'Male') echo 'selected'; ?>>Nam</option>
                    <option value="Female" <?php if($admin['gender'] == 'Female') echo 'selected'; ?>>Nữ</option>
                </select>
            </div>

            <!-- Địa chỉ -->
            <div style="grid-column: span 2;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Địa chỉ liên hệ</label>
                <textarea name="address" rows="3" required
                          style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit; resize: vertical;"><?php echo htmlspecialchars($admin['address']); ?></textarea>
            </div>

            <!-- Mật khẩu -->
            <div style="grid-column: span 2;">
                <h4 style="font-size: 1rem; margin-top: 1rem; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; color: var(--primary-color);">Đổi Mật Khẩu (Tuỳ chọn)</h4>
                <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">Nếu không muốn đổi mật khẩu, hãy để trống 2 ô bên dưới.</p>
            </div>

            <!-- Mật khẩu mới -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Mật khẩu Mới</label>
                <input type="password" name="password" placeholder="Bỏ trống nếu không đổi"
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Mật khẩu xác nhận -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Xác nhận Mật khẩu Mới</label>
                <input type="password" name="passwordConf" placeholder="Nhập lại mật khẩu mới"
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
        </div>

        <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
            <a href="admin_profile.php" class="btn" style="background: #f1f5f9; text-decoration: none; color: var(--text-main);">Hủy bỏ</a>
            <button type="submit" name="update_profile" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
                <i data-lucide="save" style="width: 16px;"></i> Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<?php render_admin_footer(); ?>
