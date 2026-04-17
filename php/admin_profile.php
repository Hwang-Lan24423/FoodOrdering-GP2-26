<?php 
include("session(staffadmin).php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$id = $_SESSION['id'];
$query = "SELECT * FROM users WHERE id=$id";
$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) > 0) {
    $admin = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Không tìm thấy thông tin quản trị viên!'); window.location.href = 'admin_dashboard.php';</script>";
    exit();
}

render_admin_header('Thông tin Cá nhân');
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem;">Hồ sơ Quản trị viên</h3>
    </div>

    <!-- Avatar -->
    <div style="text-align: center; margin-bottom: 2rem;">
        <?php 
        $avatar = ($admin['gender'] == "Male") ? "../assets/img/male.png" : "../assets/img/female.png"; 
        ?>
        <img src="<?php echo $avatar; ?>" alt="Avatar" style="width: 120px; height: 120px; border-radius: 50%; background: #e2e8f0; border: 4px solid #f1f5f9; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); object-fit: contain;">
        <h4 style="margin-top: 1rem; color: var(--text-main);"><?php echo htmlspecialchars($admin['username'] ?? ''); ?></h4>
        <div style="color: var(--text-muted); font-size: 0.9rem;">Quản trị viên Hệ thống</div>
    </div>

    <!-- Info Grid -->
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 2rem;">
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Họ và tên</label>
            <div style="font-weight: 500; font-size: 1.05rem;"><?php echo htmlspecialchars($admin['username'] ?? 'Không có'); ?></div>
        </div>
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Email</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($admin['email'] ?? 'Không có'); ?></div>
        </div>
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Số điện thoại</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($admin['contact'] ?? 'Không có'); ?></div>
        </div>
        <div>
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Giới tính</label>
            <div style="font-weight: 500;"><?php echo htmlspecialchars($admin['gender'] ?? 'Không có'); ?></div>
        </div>
        <div style="grid-column: span 2;">
            <label style="display: block; font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.25rem;">Địa chỉ liên hệ</label>
            <div style="font-weight: 500; background: #f8fafc; padding: 1rem; border-radius: 0.5rem; border: 1px solid var(--border-color);">
                <?php echo htmlspecialchars($admin['address'] ?? 'Không có'); ?>
            </div>
        </div>
    </div>

    <!-- Nút Sửa -->
    <div style="text-align: right; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
        <a href="edit_profile.php" class="btn btn-primary" style="display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;">
            <i data-lucide="edit-3" style="width: 16px;"></i> Chỉnh sửa Hồ sơ
        </a>
    </div>
</div>

<?php render_admin_footer(); ?>
