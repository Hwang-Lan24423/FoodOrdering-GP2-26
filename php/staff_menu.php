<?php 
include("staffsession.php"); 
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Thực đơn - Staff</title>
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
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .page-header {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2.5rem;
            border: 1px solid var(--slate-200);
        }

        .page-title {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--slate-900);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        /* Product Card Styling */
        .product-card {
            background: white;
            border-radius: 1rem;
            overflow: hidden;
            border: 1px solid var(--slate-200);
            transition: all 0.2s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
        }

        .product-image-container {
            position: relative;
            height: 180px;
            overflow: hidden;
            background: var(--slate-100);
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.4rem 0.8rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            z-index: 10;
        }

        .status-available { background: #dcfce7; color: #15803d; }
        .status-soldout { background: #fee2e2; color: #b91c1c; }

        .product-info {
            padding: 1.25rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .product-name {
            font-weight: 700;
            font-size: 1.05rem;
            color: var(--slate-900);
            margin-bottom: 0.5rem;
        }

        .product-price {
            font-weight: 600;
            color: var(--primary-indigo);
            font-size: 1.1rem;
        }

        .toggle-container {
            padding: 1rem 1.25rem;
            background: var(--slate-50);
            border-top: 1px solid var(--slate-100);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Custom Toggle Switch */
        .switch {
            position: relative;
            display: inline-block;
            width: 44px;
            height: 24px;
        }

        .switch input { display: none; }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0; left: 0; right: 0; bottom: 0;
            background-color: #cbd5e1;
            transition: .3s;
            border-radius: 24px;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 18px; width: 18px;
            left: 3px; bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        input:checked + .slider { background-color: var(--primary-indigo); }
        input:checked + .slider:before { transform: translateX(20px); }

        .toast-notify {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #1e293b;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.2);
            transform: translateY(150%);
            transition: transform 0.3s;
            z-index: 9999;
            display: flex; align-items: center; gap: 0.75rem;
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
            <a href="staff_menu.php" class="nav-link-item active">
                <i data-lucide="cake" style="width: 18px;"></i> Thực đơn
            </a>
            <a href="staff_inventory.php" class="nav-link-item">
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
        <div class="page-header">
            <div class="page-title">
                <i data-lucide="cake" style="color: var(--primary-indigo);"></i>
                Quản lý trạng thái Thực đơn
            </div>
            <p class="text-muted mt-2 mb-0" style="font-size: 0.9rem;">Bật/tắt "Còn hàng" hoặc "Hết hàng" để khách hàng nắm bắt kịp thời.</p>
        </div>

        <div class="row">
            <?php
            $sql = "SELECT * FROM product ORDER BY product_id DESC";
            $result = mysqli_query($conn, $sql);
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_array($result)) {
                    $status = $row['status'];
                    $is_available = ($status == 'Available');
                    $img_path = str_replace('\\', '/', $row['product_image']);
                    if (!str_starts_with($img_path, 'image/')) {
                         // Some paths might be in assets/img etc, but checking typical structure
                    }
            ?>
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="product-card">
                    <div class="product-image-container">
                        <img src="../<?= htmlspecialchars($img_path) ?>" class="product-image" alt="<?= htmlspecialchars($row['product_name']) ?>" onerror="this.src='../assets/img/default.png'">
                        <span class="status-badge <?= $is_available ? 'status-available' : 'status-soldout' ?>" id="badge-<?= $row['product_id'] ?>">
                            <?= $is_available ? 'Còn hàng' : 'Hết hàng' ?>
                        </span>
                    </div>
                    <div class="product-info">
                        <div class="product-name"><?= htmlspecialchars($row['product_name']) ?></div>
                        <div class="product-price"><?= number_format($row['product_price'], 0, ',', '.') ?>₫</div>
                    </div>
                    <div class="toggle-container">
                        <span style="font-size: 0.8rem; font-weight: 600; color: var(--slate-500);">Đang bán:</span>
                        <label class="switch">
                            <input type="checkbox" class="status-toggle" data-id="<?= $row['product_id'] ?>" <?= $is_available ? 'checked' : '' ?>>
                            <span class="slider"></span>
                        </label>
                    </div>
                </div>
            </div>
            <?php 
                }
            } else {
                echo "<div class='col-12 text-center py-5'><p class='text-muted'>Không tìm thấy sản phẩm nào.</p></div>";
            }
            ?>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast-notify" class="toast-notify">
        <i data-lucide="check-circle" style="color: #22c55e;"></i> <span id="toast-msg">Đã cập nhật trạng thái!</span>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        lucide.createIcons();

        $('.status-toggle').change(function() {
            const id = $(this).data('id');
            const isChecked = $(this).is(':checked');
            const newStatus = isChecked ? 'Available' : 'Sold Out';
            const badge = $('#badge-' + id);
            
            const toggle = $(this);
            toggle.prop('disabled', true);

            $.post('toggle_menu_status.php', { id: id, new_status: newStatus }, function(res) {
                toggle.prop('disabled', false);
                try {
                    const data = JSON.parse(res);
                    if(data.success) {
                        badge.text(isChecked ? 'Còn hàng' : 'Hết hàng');
                        badge.removeClass('status-available status-soldout');
                        badge.addClass(isChecked ? 'status-available' : 'status-soldout');
                        
                        // Show toast
                        $('#toast-notify').css('transform', 'translateY(0)');
                        setTimeout(() => {
                            $('#toast-notify').css('transform', 'translateY(150%)');
                        }, 2500);
                    } else {
                        alert('Lỗi: ' + data.error);
                        toggle.prop('checked', !isChecked);
                    }
                } catch(e) {
                    alert('Đã xảy ra lỗi hệ thống!');
                    toggle.prop('checked', !isChecked);
                }
            });
        });
    </script>
</body>
</html>
