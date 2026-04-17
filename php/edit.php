<?php
include("session(staffadmin).php");
require_once __DIR__ . '/../config/database.php';
require_once 'admin_layout.php';
$con = $conn;

$id=$_REQUEST['id'];
$query = "SELECT * from inventory where id='".$id."'"; 
$result = mysqli_query($con, $query) or die ( mysqli_error($con));
$row = mysqli_fetch_assoc($result);

$status = "";
if(isset($_POST['new']) && $_POST['new']==1) {
    $id = mysqli_real_escape_string($con, $_POST['id']);
    $quantity = mysqli_real_escape_string($con, $_POST["quantity"]);
    $item = mysqli_real_escape_string($con, $_POST['item']);
    
    // Logic cập nhật ảnh
    $image_update_sql = "";
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../assets/img/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $new_image_path = "assets/img/" . $file_name;
            $image_update_sql = ", image='$new_image_path'";
            
            // Xóa ảnh cũ nếu không phải ảnh mặc định
            if(!empty($row['image']) && strpos($row['image'], 'p12.jpg') === false && file_exists("../" . $row['image'])) {
                unlink("../" . $row['image']);
            }
        }
    }

    $update="update inventory set quantity='".$quantity."', item='".$item."' $image_update_sql where id='".$id."'";
    mysqli_query($con, $update) or die(mysqli_error($con));
    $status = "Cập nhật thành công!";
    // Refresh data
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($result);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật Kho hàng - <?php echo ($_SESSION['role'] == 3) ? 'Admin' : 'Staff'; ?></title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-indigo: #6366f1;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-500: #64748b;
            --slate-600: #475569;
            --slate-700: #334155;
            --slate-800: #1e293b;
            --slate-900: #0f172a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--slate-50);
            color: var(--slate-900);
            margin: 0; padding: 0;
        }

        .main-container {
            max-width: 600px;
            margin: 4rem auto;
            padding: 0 1.5rem;
        }

        .modern-card {
            background: white;
            border-radius: 1rem;
            border: 1px solid var(--slate-200);
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            padding: 2.5rem;
        }

        .page-title {
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            display: block;
            letter-spacing: 0.025em;
        }

        .modern-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--slate-200);
            border-radius: 0.75rem;
            background: var(--slate-50);
            outline: none;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .modern-input:focus {
            border-color: var(--primary-indigo);
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-update {
            background: var(--primary-indigo);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 0.75rem;
            font-weight: 700;
            cursor: pointer;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.2s;
            margin-top: 1rem;
        }

        .btn-update:hover {
            background: #4f46e5;
            transform: translateY(-1px);
        }

        .btn-back {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--slate-500);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            transition: color 0.2s;
        }

        .btn-back:hover { color: var(--primary-indigo); }

        .alert-success {
            background: #dcfce7;
            border-color: #bbf7d0;
            color: #15803d;
            border-radius: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        /* Modern Staff Navbar */
        .staff-navbar {
            background: white;
            border-bottom: 1px solid var(--slate-200);
            padding: 0.75rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--slate-900);
            font-weight: 800;
            font-size: 1.15rem;
            letter-spacing: -0.025em;
        }

        .brand-icon {
            background: var(--primary-indigo);
            color: white;
            padding: 0.5rem;
            border-radius: 0.75rem;
            display: flex;
        }

        .navbar-links {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .nav-link-item {
            text-decoration: none;
            color: var(--slate-600);
            padding: 0.6rem 1rem;
            border-radius: 0.5rem;
            font-size: 0.9rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
        }

        .nav-link-item:hover {
            background: var(--slate-50);
            color: var(--primary-indigo);
            text-decoration: none;
        }

        .nav-link-item.active {
            background: #f5f3ff;
            color: var(--primary-indigo);
        }

        .logout-link {
            color: #ef4444;
            margin-left: 1rem;
            border: 1px solid #fee2e2;
        }

        .logout-link:hover {
            background: #fef2f2;
            color: #dc2626;
            border-color: #fecaca;
        }
    </style>
</head>
<body>
    <?php 
    if ($_SESSION['role'] == 3) {
        render_admin_header('Cập nhật Mặt hàng');
    } else {
    ?>
    <!-- Modern Staff Navbar -->
    <nav class="staff-navbar">
        <a href="staff_view.php" class="navbar-brand">
            <div class="brand-icon">
                <i data-lucide="utensils-crossions" style="width: 20px; height: 20px;"></i>
            </div>
            <span>Staff Dashboard</span>
        </a>

        <div class="navbar-links">
            <a href="staff_view.php" class="nav-link-item">
                <i data-lucide="shopping-bag" style="width: 18px;"></i> Đơn hàng
            </a>
            <a href="staff_menu.php" class="nav-link-item">
                <i data-lucide="cake" style="width: 18px;"></i> Thực đơn
            </a>
            <a href="staff_inventory.php" class="nav-link-item active">
                <i data-lucide="package" style="width: 18px;"></i> Kho hàng
            </a>
            <a href="staff_analytics.php" class="nav-link-item">
                <i data-lucide="bar-chart-3" style="width: 18px;"></i> Thống kê
            </a>
            <a href="chatbot.php" class="nav-link-item">
                <i data-lucide="message-square" style="width: 18px;"></i> Chatbot
            </a>
            <a href="staff_tickets.php" class="nav-link-item">
                <i data-lucide="help-circle" style="width: 18px;"></i> Hỗ trợ
            </a>
            <a href="stafflogout.php" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')" class="nav-link-item logout-link">
                <i data-lucide="log-out" style="width: 18px;"></i> Thoát
            </a>
        </div>
    </nav>
    <?php } ?>

    <div class="main-container">
        <a href="<?php echo ($_SESSION['role'] == 3) ? 'admin_inventory.php' : 'staff_inventory.php'; ?>" class="btn-back">
            <i data-lucide="arrow-left" style="width: 16px;"></i> Quay lại Kho hàng
        </a>

        <div class="modern-card">
            <h2 class="page-title">
                <i data-lucide="edit-3" style="color: var(--primary-indigo);"></i>
                Cập nhật Mặt hàng
            </h2>
            <p class="text-muted mb-4" style="font-size: 0.9rem;">Chỉnh sửa thông tin nguyên liệu hoặc số lượng tồn kho.</p>

            <?php if($status): ?>
            <div class="alert-success">
                <i data-lucide="check-circle" style="width: 18px;"></i>
                <?= $status ?>
            </div>
            <?php endif; ?>

            <form name="form" method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="new" value="1" />
                <input name="id" type="hidden" value="<?php echo $row['id'];?>" />
                
                <div class="form-group mb-4">
                    <label class="form-label">Tên mặt hàng</label>
                    <input type="text" name="item" class="modern-input" required value="<?php echo htmlspecialchars($row['item']);?>" />
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Số lượng hiện tại</label>
                    <input type="text" name="quantity" class="modern-input" required value="<?php echo htmlspecialchars($row['quantity']);?>" />
                </div>

                <div class="form-group mb-4">
                    <label class="form-label">Hình ảnh hiện tại</label>
                    <div class="mb-3">
                        <img src="../<?php echo htmlspecialchars($row['image']); ?>" alt="current item" 
                             style="width: 120px; height: 120px; object-fit: cover; border-radius: 1rem; border: 2px solid var(--slate-200);">
                    </div>
                    <label class="form-label">Thay đổi hình ảnh</label>
                    <input type="file" name="image" class="modern-input" accept="image/*" style="padding: 0.5rem;" />
                    <p class="text-muted mt-1" style="font-size: 0.8rem;">Để trống nếu không muốn thay đổi ảnh.</p>
                </div>

                <button type="submit" class="btn-update">
                    <i data-lucide="save" style="width: 18px;"></i> Lưu thay đổi
                </button>
            </form>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
    <?php 
    if ($_SESSION['role'] == 3) {
        render_admin_footer();
    }
    ?>
</body>
</html>
