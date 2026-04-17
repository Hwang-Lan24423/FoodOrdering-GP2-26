<?php 
include("staffsession.php"); 
require_once __DIR__ . '/../config/database.php';

$status = "";
$status_class = "";

// Xử lý thêm mới (Staff cũng có thể nhập thêm nguyên liệu mới nếu cần)
if(isset($_POST['new']) && $_POST['new'] == 1){
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $item = mysqli_real_escape_string($conn, $_POST['item']);
    
    // Default image if none uploaded
    $image_path = 'assets/img/670165975_p12.jpg'; 
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $target_dir = "../assets/img/";
        $file_name = time() . "_" . basename($_FILES["image"]["name"]);
        $target_file = $target_dir . $file_name;
        if(move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)){
            $image_path = "assets/img/" . $file_name;
        }
    }

    $ins_query = "INSERT INTO inventory (`quantity`,`item`, `image`) VALUES ('$quantity','$item', '$image_path')";
    if(mysqli_query($conn, $ins_query)) {
        $status = "Đã thêm nguyên liệu mới thành công!";
        $status_class = "success";
    } else {
        $status = "Lỗi khi thêm: " . mysqli_error($conn);
        $status_class = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Kho - Staff</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-indigo: #6366f1;
            --slate-50: #f8fafc;
            --slate-100: #f1f5f9;
            --slate-200: #e2e8f0;
            --slate-400: #94a3b8;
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
            margin: 0;
            padding: 0;
        }

        .main-container {
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .section-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2.5rem;
            border: 1px solid var(--slate-200);
        }

        .section-title {
            font-weight: 800;
            font-size: 1.25rem;
            color: var(--slate-900);
            display: flex;
            align-items: center; gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700; color: var(--slate-500);
            text-transform: uppercase; margin-bottom: 0.5rem; display: block;
        }

        .modern-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid var(--slate-200);
            border-radius: 0.75rem;
            font-size: 0.95rem;
            transition: all 0.2s;
            background-color: var(--slate-50);
        }

        .modern-input:focus {
            outline: none; border-color: var(--primary-indigo);
            background-color: white; box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-modern {
            padding: 0.75rem 1.5rem;
            background: var(--primary-indigo);
            color: white; border: none; border-radius: 0.75rem;
            font-weight: 600; transition: all 0.2s; cursor: pointer;
            display: flex; align-items: center; gap: 0.5rem;
        }

        .btn-modern:hover { background: #4f46e5; transform: translateY(-1px); color: white; text-decoration: none; }

        /* Table Styling */
        .modern-table { width: 100%; border-collapse: separate; border-spacing: 0; }
        .modern-table th {
            text-align: left; padding: 1rem; color: var(--slate-500);
            font-weight: 700; font-size: 0.75rem; text-transform: uppercase;
            border-bottom: 1px solid var(--slate-200); letter-spacing: 0.05em;
        }
        .modern-table td { padding: 1.25rem 1rem; border-bottom: 1px solid var(--slate-100); font-size: 0.95rem; }
        .modern-table tr:hover td { background-color: var(--slate-50); }

        .qty-badge {
            background: #eef2ff; color: var(--primary-indigo);
            padding: 0.4rem 0.8rem; border-radius: 0.5rem; font-weight: 700;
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

    <div class="main-container">
        <!-- Add Section -->
        <div class="section-card">
            <div class="section-title">
                <i data-lucide="package-plus" style="color: var(--primary-indigo);"></i>
                Nhập nguyên liệu mới
            </div>

            <?php if($status): ?>
                <div class="alert alert-<?= $status_class ?> alert-dismissible fade show">
                    <?= $status ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <form method="post" action="" enctype="multipart/form-data">
                <input type="hidden" name="new" value="1">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tên nguyên liệu / Vật dụng</label>
                        <input type="text" name="item" class="modern-input" placeholder="Ví dụ: Bột mì, Trân châu..." required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Số lượng</label>
                        <input type="text" name="quantity" class="modern-input" placeholder="Ví dụ: 50 kg, 10 túi..." required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Hình ảnh</label>
                        <input type="file" name="image" class="modern-input" accept="image/*" style="padding: 0.5rem;">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn-modern w-100 justify-content-center">
                            <i data-lucide="save"></i> Lưu kho
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- List Section -->
        <div class="section-card">
            <div class="section-title">
                <i data-lucide="box" style="color: var(--primary-indigo);"></i>
                Tồn kho hiện tại
            </div>

            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width: 80px;">NO</th>
                            <th style="width: 100px;">Ảnh</th>
                            <th>Tên mặt hàng</th>
                            <th>Số lượng hiện tại</th>
                            <th style="text-align: right;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $count = 1;
                        $sel_query = "SELECT * FROM inventory ORDER BY id DESC";
                        $result = mysqli_query($conn, $sel_query);
                        while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr>
                            <td class="text-muted">#<?= $count ?></td>
                            <td>
                                <img src="../<?= htmlspecialchars($row['image']) ?>" alt="item" 
                                     style="width: 60px; height: 60px; object-fit: cover; border-radius: 0.75rem; border: 1px solid var(--slate-200);">
                            </td>
                            <td style="font-weight: 600; color: var(--slate-800);"><?= htmlspecialchars($row['item']) ?></td>
                            <td><span class="qty-badge"><?= htmlspecialchars($row['quantity']) ?></span></td>
                            <td style="text-align: right;">
                                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-light" style="border-radius: 0.5rem; font-weight: 600; color: var(--slate-600); margin-right: 0.5rem;">
                                    <i data-lucide="edit-2" style="width: 14px; margin-right: 4px;"></i> Sửa
                                </a>
                                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-danger" style="border-radius: 0.5rem; font-weight: 600;" onclick="return confirm('Bạn có chắc chắn muốn xóa nguyên liệu này?');">
                                    <i data-lucide="trash-2" style="width: 14px; margin-right: 4px;"></i> Xóa
                                </a>
                            </td>
                        </tr>
                        <?php $count++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
