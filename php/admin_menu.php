<?php
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$msg = '';
$msgClass = '';

// Handle Add Product
if(isset($_POST['submit'])){
    $p_name = mysqli_real_escape_string($conn, $_POST['pName']);
    $p_price = floatval($_POST['pPrice']);
    $p_code = mysqli_real_escape_string($conn, $_POST['pCode']);
    $p_qty = intval($_POST['pQty']);
    
    $error = '';
    
    // Default image if none uploaded properly
    $target_file = "image/default.png";
    
    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../assets/img/";
        $file_name = basename($_FILES['image']["name"]);
        $file_name = preg_replace('/[^a-zA-Z0-9_\.-]/', '_', $file_name);
        $target_file = $target_dir . time() . "_" . $file_name;
        
        if(!move_uploaded_file($_FILES['image']["tmp_name"], $target_file)) {
            $error = "Lỗi khi tải ảnh lên.";
        }
    }

    if(empty($error)) {
        $db_image_path = str_replace('../', '', $target_file);
        $sql = "INSERT INTO product (product_name, product_price, product_qty, product_image, product_code, status) VALUES ('$p_name', '$p_price', '$p_qty', '$db_image_path', '$p_code', 'Available')";
        if(mysqli_query($conn, $sql)){
            $_SESSION['admin_msg'] = "Thêm món mới thành công!";
            $_SESSION['admin_msg_type'] = "var(--success-color)";
        } else {
            $_SESSION['admin_msg'] = "Lỗi khi lưu vào cơ sở dữ liệu.";
            $_SESSION['admin_msg_type'] = "var(--danger-color)";
        }
    } else {
        $_SESSION['admin_msg'] = $error;
        $_SESSION['admin_msg_type'] = "var(--danger-color)";
    }
    
    // Redirect to self using GET
    header("Location: admin_menu.php");
    exit();
}

// Get message from session if exists
$msg = $_SESSION['admin_msg'] ?? '';
$msgClass = $_SESSION['admin_msg_type'] ?? '';
unset($_SESSION['admin_msg'], $_SESSION['admin_msg_type']);

render_admin_header('Quản lý Menu');
?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 2rem;">
    <!-- Add Product Form -->
    <div class="card" style="align-self: start;">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.125rem;">Thêm Món Mới</h3>
        
        <?php if ($msg): ?>
        <div style="padding: 1rem; border-left: 4px solid <?php echo $msgClass; ?>; background: #fff; border-radius: 0.5rem; border: 1px solid var(--border-color); margin-bottom: 1.5rem; display: flex; align-items: center; gap: 0.75rem;">
            <i data-lucide="info" style="color: <?php echo $msgClass; ?>;"></i>
            <span style="font-weight: 500;"><?php echo $msg; ?></span>
        </div>
        <?php endif; ?>

        <form action="" method="post" enctype="multipart/form-data">
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Tên món</label>
                <input type="text" name="pName" placeholder="VD: Trà đào cam sả" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
            
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Giá tiền</label>
                <input type="number" min="1" step="0.01" name="pPrice" placeholder="VD: 15.00" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
            
            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Mã sản phẩm</label>
                <input type="text" name="pCode" placeholder="VD: M01" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Số lượng tồn kho</label>
                <input type="number" min="0" name="pQty" placeholder="VD: 50" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; font-family: inherit;">
            </div>
            
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.5rem;">Hình ảnh</label>
                <input type="file" name="image" accept="image/*" required
                       style="width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; font-family: inherit; font-size: 0.9rem;">
            </div>
            
            <button type="submit" name="submit" class="btn btn-primary" style="width: 100%; display: flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.75rem;">
                <i data-lucide="plus-circle" style="width: 18px;"></i> Thêm vào Menu
            </button>
        </form>
    </div>

    <!-- Product List -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.125rem;">Danh sách Menu Hiện tại</h3>
        
        <div class="table-container">
            <table id="menu-table" class="modern-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">IMG</th>
                        <th>Thông tin</th>
                        <th style="width: 100px;">Trạng thái</th>
                        <th style="text-align: right; width: 100px;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $res = mysqli_query($conn, "SELECT * FROM product ORDER BY product_id ASC");
                    while($row = mysqli_fetch_assoc($res)):
                    ?>
                    <tr>
                        <td>
                            <img src="../<?php echo str_replace('\\', '/', htmlspecialchars($row['product_image'])); ?>" alt="product" 
                                 style="width: 50px; height: 50px; object-fit: cover; border-radius: 0.5rem; border: 1px solid var(--border-color);">
                        </td>
                        <td>
                            <div style="font-weight: 600; color: var(--text-main); margin-bottom: 0.25rem;">
                                <?php echo htmlspecialchars($row['product_name']); ?>
                            </div>
                            <div style="font-size: 0.85rem; color: var(--text-muted);">
                                Mã: <span style="font-weight: 500;"><?php echo htmlspecialchars($row['product_code']); ?></span> | 
                                Giá: <span style="font-weight: 600; color: var(--primary-color);"><?php echo number_format($row['product_price'], 0, ',', '.'); ?> ₫</span> |
                                Tồn kho: <span style="font-weight: 600;"><?php echo htmlspecialchars($row['product_qty']); ?></span>
                            </div>
                        </td>
                        <td>
                            <select class="status-dropdown" data-id="<?php echo $row['product_id']; ?>"
                                    style="padding: 0.25rem 0.5rem; font-size: 0.85rem; font-weight: 500; border-radius: 0.5rem; border: 1px solid var(--border-color); outline: none; background: white; <?php echo $row['status'] == 'Available' ? 'color: var(--success-color);' : 'color: var(--danger-color);'; ?>">
                                <option value="Available" <?php if($row['status'] == 'Available') echo 'selected'; ?>>Còn hàng</option>
                                <option value="Sold Out" <?php if($row['status'] == 'Sold Out') echo 'selected'; ?>>Hết hàng</option>
                            </select>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; justify-content: flex-end; gap: 0.5rem;">
                                <a href="edit_menu.php?id=<?php echo $row['product_id']; ?>" class="btn" style="background: #fef3c7; color: #d97706; padding: 0.4rem 0.6rem; text-decoration: none;" title="Chỉnh sửa">
                                    <i data-lucide="edit" style="width: 14px;"></i>
                                </a>
                                <a href="delete_menu.php?id=<?php echo $row['product_id']; ?>" onclick="return confirm('Bạn có chắc muốn xóa món này không?');" class="btn" style="background: #fee2e2; color: #ef4444; padding: 0.4rem 0.6rem; text-decoration: none;" title="Xóa">
                                    <i data-lucide="trash-2" style="width: 14px;"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#menu-table').DataTable({
        "pageLength": 10,
        "language": {
            "search": "Tìm kiếm:",
            "info": "Đang hiển thị _START_ đến _END_ trong _TOTAL_ món",
            "paginate": { "previous": "Trước", "next": "Sau" }
        }
    });
    
    // AJAX Update Status via Dropdown
    $('.status-dropdown').change(function() {
        var dropdown = $(this);
        var id = dropdown.data('id');
        var newStatus = dropdown.val();
        
        $.ajax({
            url: 'toggle_menu_status.php',
            method: 'POST',
            data: { id: id, new_status: newStatus },
            success: function(response) {
                var res = JSON.parse(response);
                if(res.success) {
                    if(res.new_status == 'Available') {
                        dropdown.css('color', 'var(--success-color)');
                    } else {
                        dropdown.css('color', 'var(--danger-color)');
                    }
                } else {
                    alert('Lỗi: Không thể thay đổi trạng thái.');
                }
            }
        });
    });
});
</script>

<?php render_admin_footer(); ?>
