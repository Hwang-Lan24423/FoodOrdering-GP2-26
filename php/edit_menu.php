<?php
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$msg = '';
$msgClass = '';

if(!isset($_GET['id']) && !isset($_POST['id'])) {
    header('Location: admin_menu.php');
    exit();
}

$id = isset($_GET['id']) ? intval($_GET['id']) : intval($_POST['id']);

// Xử lý cập nhật
if(isset($_POST['update_menu'])) {
    $p_name = mysqli_real_escape_string($conn, $_POST['pName']);
    $p_price = floatval($_POST['pPrice']);
    $p_code = mysqli_real_escape_string($conn, $_POST['pCode']);
    $p_qty = intval($_POST['pQty']);
    $current_image = $_POST['current_image'];
    
    $target_file = $current_image; // Mặc định giữ ảnh cũ
    
    // Nếu có chọn ảnh mới
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../assets/img/";
        $file_name = basename($_FILES['image']["name"]);
        $file_name = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file_name);
        $new_target_file = $target_dir . time() . "_" . $file_name;
        
        if(move_uploaded_file($_FILES['image']["tmp_name"], $new_target_file)) {
            $target_file = str_replace('../', '', $new_target_file);
            // Tùy chọn: Xóa ảnh cũ nếu nó không phải là default.png
            $old_file = "../" . $current_image;
            if(file_exists($old_file) && strpos($current_image, 'default.png') === false) {
                unlink($old_file);
            }
        } else {
            $msg = "Lỗi khi tải ảnh mới lên.";
            $msgClass = "var(--danger-color)";
        }
    }

    if(empty($msg)) {
        $update_query = "UPDATE product SET 
            product_name = '$p_name', 
            product_price = '$p_price', 
            product_qty = '$p_qty',
            product_code = '$p_code', 
            product_image = '$target_file' 
            WHERE product_id = $id";
            
        if(mysqli_query($conn, $update_query)) {
            $msg = "Cập nhật thành công!";
            $msgClass = "var(--success-color)";
        } else {
            $msg = "Lỗi: Không thể lưu thay đổi vào cơ sở dữ liệu.";
            $msgClass = "var(--danger-color)";
        }
    }
}

// Lấy dữ liệu sản phẩm
$query = "SELECT * FROM product WHERE product_id = $id";
$result = mysqli_query($conn, $query);
if(mysqli_num_rows($result) > 0) {
    $product = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Món ăn không tồn tại!'); window.location.href = 'admin_menu.php';</script>";
    exit();
}

render_admin_header('Sửa Món ăn');
?>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <h3 style="font-size: 1.25rem;">Cập nhật Món ăn: <?php echo htmlspecialchars($product['product_name']); ?></h3>
        <a href="admin_menu.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Quay lại
        </a>
    </div>

    <?php if ($msg): ?>
    <div style="padding: 1rem; border-left: 4px solid <?php echo $msgClass; ?>; background: #fff; border-radius: 0.5rem; border: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
        <i data-lucide="info" style="color: <?php echo $msgClass; ?>;"></i>
        <span style="font-weight: 500;"><?php echo $msg; ?></span>
    </div>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product['product_id']; ?>">
        <input type="hidden" name="current_image" value="<?php echo htmlspecialchars($product['product_image']); ?>">
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <!-- Xem trước ảnh -->
            <div style="grid-column: span 2; text-align: center; margin-bottom: 1rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Hình ảnh hiện tại</label>
                <img src="../<?php echo str_replace('\\', '/', htmlspecialchars($product['product_image'])); ?>" alt="Current Image" 
                     style="width: 150px; height: 150px; object-fit: cover; border-radius: 0.5rem; border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
            </div>

            <!-- Tên món -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Tên món</label>
                <input type="text" name="pName" value="<?php echo htmlspecialchars($product['product_name']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
            
            <!-- Mã sản phẩm -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Mã sản phẩm</label>
                <input type="text" name="pCode" value="<?php echo htmlspecialchars($product['product_code']); ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Giá tiền -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Giá tiền</label>
                <input type="number" min="1" step="0.01" name="pPrice" value="<?php echo $product['product_price']; ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Tồn kho -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Số lượng tồn kho</label>
                <input type="number" min="0" name="pQty" value="<?php echo $product['product_qty']; ?>" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <!-- Tải ảnh mới -->
            <div>
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Cập nhật Hình ảnh mới (Tùy chọn)</label>
                <input type="file" name="image" accept="image/*"
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; font-family: inherit; font-size: 0.9rem; background: white;">
            </div>
        </div>

        <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem; border-top: 1px solid var(--border-color); padding-top: 1.5rem;">
            <a href="admin_menu.php" class="btn" style="background: #f1f5f9; text-decoration: none; color: var(--text-main);">Hủy bỏ</a>
            <button type="submit" name="update_menu" class="btn btn-primary" style="display: flex; align-items: center; gap: 0.5rem;">
                <i data-lucide="save" style="width: 16px;"></i> Lưu thay đổi
            </button>
        </div>
    </form>
</div>

<?php render_admin_footer(); ?>
