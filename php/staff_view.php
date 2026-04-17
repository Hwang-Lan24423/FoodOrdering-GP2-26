<?php 
include("staffsession.php"); 
require_once __DIR__ . '/../config/database.php';
require_once 'authController.php';

// verify the user login token
if (isset($_GET['token'])) {
    $token = $_GET['token']; 
    verifyUser($token);
}

// PREPARE DATA FOR STAFF FEATURES
$status_counts = [
    'Pending' => 0, 'Received' => 0, 'Preparing' => 0, 
    'Shipped' => 0, 'Delivered' => 0, 'Cancelled' => 0, 'Total' => 0
];
$count_query = mysqli_query($conn, "SELECT order_status, COUNT(*) as c FROM orders GROUP BY order_status");
if ($count_query) {
    while($row_c = mysqli_fetch_assoc($count_query)) {
        $stat = empty($row_c['order_status']) ? 'Pending' : $row_c['order_status'];
        if (isset($status_counts[$stat])) {
            $status_counts[$stat] += $row_c['c'];
        }
        $status_counts['Total'] += $row_c['c'];
    }
}
$active_filter = $_GET['status'] ?? 'All';

$loyalty_counts = [];
// Chú ý: CSDL có chứa column userid. Chúng ta truy vấn đếm đơn 'Delivered'
$loy_q = mysqli_query($conn, "SELECT userid, COUNT(id) as total_orders FROM orders WHERE userid != 0 AND order_status='Delivered' GROUP BY userid");
if ($loy_q) {
    while($row_l = mysqli_fetch_assoc($loy_q)) {
        $loyalty_counts[$row_l['userid']] = $row_l['total_orders'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Đơn hàng - Staff</title>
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

        .search-section {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2.5rem;
        }

        .search-title {
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.025em;
            color: var(--slate-900);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .modern-search-box {
            position: relative;
            flex-grow: 1;
        }

        .modern-search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 3rem;
            border: 1px solid var(--slate-200);
            border-radius: 0.75rem;
            font-size: 0.95rem;
            transition: all 0.2s;
            background-color: var(--slate-50);
        }

        .modern-search-input:focus {
            outline: none;
            border-color: var(--primary-indigo);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .search-icon-inside {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--slate-400);
            width: 20px;
            height: 20px;
        }

        .btn-modern-search {
            padding: 0.75rem 2rem;
            background: var(--primary-indigo);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-modern-search:hover {
            background: #4f46e5;
            transform: translateY(-1px);
        }

        /* Order Cards Styling */
        .order-card {
            background: white;
            border-radius: 1.25rem;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--slate-200);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            position: relative;
            transition: transform 0.2s;
        }

        .order-card:hover {
            transform: translateY(-2px);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px dashed var(--slate-200);
        }

        .order-id-badge {
            background: #eef2ff;
            color: var(--primary-indigo);
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .order-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

        .info-item {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .info-icon-circle {
            width: 40px;
            height: 40px;
            background: var(--slate-50);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--slate-600);
            flex-shrink: 0;
        }

        .info-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            display: block;
            margin-bottom: 2px;
        }

        .info-value {
            font-weight: 600;
            color: var(--slate-800);
        }

        .products-list {
            background: var(--slate-50);
            padding: 1rem;
            border-radius: 0.75rem;
            margin-top: 0.5rem;
            font-size: 0.9rem;
            color: var(--slate-700);
            line-height: 1.5;
        }

        /* Status Styling */
        .status-badge-current {
            background: #eef2ff;
            color: var(--primary-indigo);
            padding: 0.6rem 1rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
            border: 1px solid #c7d2fe;
        }

        .status-actions {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        .btn-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.2s;
            background: var(--primary-indigo);
            color: white;
            box-shadow: 0 4px 6px -1px rgba(99, 102, 241, 0.2);
        }

        .btn-action:hover {
            background: #4f46e5;
            transform: translateY(-2px);
            color: white;
            text-decoration: none;
            box-shadow: 0 8px 15px -3px rgba(99, 102, 241, 0.3);
        }

        .btn-cancel { 
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 32px;
            height: 32px;
            background: #fff1f2;
            color: #e11d48;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.2s;
        }

        .btn-cancel:hover { background: #ffe4e6; color: #be123c; }

        .complete-badge {
            background: #ecfdf5;
            color: #059669;
            padding: 1rem;
            border-radius: 0.75rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            border: 1px solid #b7f6d9;
        }

        .empty-state {
            text-align: center;
            padding: 4rem;
            background: white;
            border-radius: 1rem;
            border: 2px dashed var(--slate-200);
        }

        /* Nút Tab Status */
        .status-tab {
            padding: 0.5rem 1.25rem;
            background: var(--slate-100);
            color: var(--slate-600);
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
            border: 1px solid transparent;
            display: inline-flex;
            align-items: center;
        }
        .status-tab:hover {
            background: var(--slate-200);
            text-decoration: none;
            color: var(--slate-800);
        }
        .status-tab.active {
            background: #eef2ff;
            color: var(--primary-indigo);
            border-color: #c7d2fe;
            box-shadow: 0 1px 2px rgba(99, 102, 241, 0.1);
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
            <a href="staff_view.php" class="nav-link-item active">
                <i data-lucide="shopping-bag" style="width: 18px;"></i> Đơn hàng
            </a>
            <a href="staff_menu.php" class="nav-link-item">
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
        <!-- Search Section -->
        <div class="search-section">
            <div class="search-title">
                <i data-lucide="layout-dashboard" style="color: var(--primary-indigo);"></i>
                Bảng quản trị đơn hàng
            </div>
            
            <form method="post" action="staff_view.php" class="d-flex" style="gap: 1rem;">
                <div class="modern-search-box">
                    <i data-lucide="search" class="search-icon-inside"></i>
                    <input type="text" name="id" class="modern-search-input" placeholder="Tìm kiếm theo mã đơn hàng (ID)..." value="<?= htmlspecialchars($_POST['id'] ?? '') ?>">
                </div>
                <button type="submit" name="searchBtn" class="btn-modern-search">
                    Tìm kiếm
                </button>
            </form>

            <!-- Status Tabs (Feature 1) -->
            <div style="display: flex; gap: 0.75rem; margin-top: 2rem; flex-wrap: wrap; border-top: 1px dashed var(--slate-200); padding-top: 1.5rem;">
                <a href="staff_view.php?status=All" class="status-tab <?= $active_filter=='All' ? 'active' : '' ?>"><i data-lucide="layers" style="width: 14px; margin-right: 4px;"></i>Tất cả (<?= $status_counts['Total'] ?>)</a>
                <a href="staff_view.php?status=Pending" class="status-tab <?= $active_filter=='Pending' ? 'active' : '' ?>">Chờ nhận (<?= $status_counts['Pending'] ?>)</a>
                <a href="staff_view.php?status=Received" class="status-tab <?= $active_filter=='Received' ? 'active' : '' ?>">Vừa nhận (<?= $status_counts['Received'] ?>)</a>
                <a href="staff_view.php?status=Preparing" class="status-tab <?= $active_filter=='Preparing' ? 'active' : '' ?>">Đang làm món (<?= $status_counts['Preparing'] ?>)</a>
                <a href="staff_view.php?status=Shipped" class="status-tab <?= $active_filter=='Shipped' ? 'active' : '' ?>">Đang giao (<?= $status_counts['Shipped'] ?>)</a>
                <a href="staff_view.php?status=Delivered" class="status-tab <?= $active_filter=='Delivered' ? 'active' : '' ?>">Hoàn tất (<?= $status_counts['Delivered'] ?>)</a>
                <a href="staff_view.php?status=Cancelled" class="status-tab <?= $active_filter=='Cancelled' ? 'active' : '' ?>" style="margin-left: auto;">Đã Hủy (<?= $status_counts['Cancelled'] ?>)</a>
            </div>
        </div>

        <!-- Orders List -->
        <?php
            if(isset($_POST['searchBtn'])) {
                $orderid = mysqli_real_escape_string($conn, $_POST['id']);
                $sql = "SELECT * FROM orders WHERE id LIKE '%$orderid%' ORDER BY id DESC";
            } else {
                $status_filter = "";
                if ($active_filter !== 'All') {
                    if ($active_filter === 'Pending') {
                        $status_filter = "WHERE order_status = 'Pending' OR order_status = ''";
                    } else {
                        $status_filter = "WHERE order_status = '" . mysqli_real_escape_string($conn, $active_filter) . "'";
                    }
                }
                $sql = "SELECT * FROM orders $status_filter ORDER BY id DESC";
            }
            
            $result = mysqli_query($conn, $sql);
            
            if ($result && mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_array($result)) {
                    // Logic xác định trạng thái và nút bấm kế tiếp
                    $status_text = "Chưa tiếp nhận";
                    $status_icon = "message-circle";
                    $next_btn = "";

                    $current_status = $row['order_status'];

                    if (empty($current_status) || $current_status == 'Pending') {
                        $status_text = "Chưa tiếp nhận";
                        $status_icon = "clock";
                    } elseif ($current_status == 'Received') {
                        $status_text = "Đã tiếp nhận đơn";
                        $status_icon = "check-circle";
                    } elseif ($current_status == 'Preparing') {
                        $status_text = "Đang chuẩn bị món";
                        $status_icon = "coffee";
                    } elseif ($current_status == 'Shipped') {
                        $status_text = "Đang giao hàng";
                        $status_icon = "map-pin";
                    } elseif ($current_status == 'Delivered') {
                        $status_text = "Đã hoàn thành";
                        $status_icon = "star";
                    } elseif ($current_status == 'Cancelled') {
                        $status_text = "Đã Hủy";
                        $status_icon = "x-circle";
                    }
                ?>
                <div class="order-card <?= ($current_status == 'Cancelled') ? 'opacity-50' : '' ?>" id="order-card-<?= $row['id'] ?>" style="<?= ($current_status == 'Cancelled') ? 'opacity: 0.7; pointer-events: none;' : '' ?>">
                    <a style="<?= ($current_status == 'Cancelled' || $current_status == 'Delivered') ? 'display: none;' : 'pointer-events: auto' ?>" href="update_order_status.php?id=<?= $row['id'] ?>&action=cancel" class="btn-cancel cancel-btn-<?= $row['id'] ?>" onclick="return confirm('Hủy đơn hàng #<?= $row['id'] ?>?')">
                        <i data-lucide="x"></i>
                    </a>

                    <div class="order-header">
                        <span class="order-id-badge">ID: #<?= $row['id'] ?></span>
                        <div>
                            <span class="info-label text-right">Phương thức</span>
                            <span class="badge badge-pill badge-<?= ($row['pmode'] == 'cod' ? 'secondary' : 'primary') ?> px-2 py-1">
                                <?= strtoupper(htmlspecialchars($row['pmode'])) ?>
                            </span>
                        </div>
                    </div>

                    <div class="order-grid">
                        <!-- Customer -->
                        <div>
                            <div class="info-item">
                                <div class="info-icon-circle"><i data-lucide="user"></i></div>
                                <div>
                                    <span class="info-label">Khách hàng</span>
                                    <div style="display: flex; align-items: center; flex-wrap: wrap; gap: 4px;">
                                        <span class="info-value"><?= htmlspecialchars($row['name']) ?></span>
                                        <?php
                                        $order_userid = $row['userid'] ?? 0;
                                        if ($order_userid > 0) {
                                            $completed_orders = $loyalty_counts[$order_userid] ?? 0;
                                            if ($completed_orders == 0) {
                                                echo '<div style="display:inline-flex; align-items:center; gap: 4px; background: #fefce8; color: #d97706; padding: 2px 8px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; border: 1px solid #fef3c7;"><i data-lucide="sparkles" style="width: 12px; height: 12px;"></i> Khách mới</div>';
                                            } elseif ($completed_orders >= 5) {
                                                echo '<div style="display:inline-flex; align-items:center; gap: 4px; background: #fff1f2; color: #e11d48; padding: 2px 8px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; border: 1px solid #ffe4e6;"><i data-lucide="crown" style="width: 12px; height: 12px;"></i> VIP ('.$completed_orders.' đơn)</div>';
                                            } else {
                                                echo '<div style="display:inline-flex; align-items:center; gap: 4px; background: #f0fdf4; color: #16a34a; padding: 2px 8px; border-radius: 999px; font-size: 0.7rem; font-weight: 700; border: 1px solid #dcfce7;"><i data-lucide="heart" style="width: 12px; height: 12px;"></i> Khách quen ('.$completed_orders.' đơn)</div>';
                                            }
                                        } else {
                                            echo '<span style="font-size: 0.7rem; color: #94a3b8; font-weight: 500; margin-left: 4px;">(Khách vãng lai)</span>';
                                        }
                                        ?>
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon-circle"><i data-lucide="phone"></i></div>
                                <div>
                                    <span class="info-label">Liên hệ</span>
                                    <span class="info-value"><?= htmlspecialchars($row['phone']) ?></span>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon-circle"><i data-lucide="map"></i></div>
                                <div>
                                    <span class="info-label">Địa chỉ</span>
                                    <span class="info-value"><?= htmlspecialchars($row['address']) ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Products -->
                        <div>
                            <div class="info-item">
                                <div class="info-icon-circle"><i data-lucide="shopping-bag"></i></div>
                                <div style="width: 100%;">
                                    <span class="info-label">Đơn hàng</span>
                                    <div class="products-list">
                                        <div style="font-weight: 700; color: var(--slate-800); margin-bottom: 4px;"><?= nl2br(htmlspecialchars($row['products'])) ?></div>
                                        <?php if(!empty($row['note'])): ?>
                                            <div style="background: #fff1f2; color: #e11d48; padding: 6px 10px; border-radius: 6px; font-style: italic; font-size: 0.85rem; border: 1px dashed #fda4af; margin-top: 8px;">
                                                <i data-lucide="info" style="width: 14px; height: 14px; vertical-align: text-bottom; margin-right: 4px;"></i>
                                                Ghi chú: <?= htmlspecialchars($row['note']) ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="info-item">
                                <div class="info-icon-circle" style="color: var(--primary-indigo);"><i data-lucide="banknote"></i></div>
                                <div>
                                    <span class="info-label">Tổng cộng</span>
                                    <span class="info-value" style="font-size: 1.1rem; color: var(--primary-indigo);"><?= number_format($row['amount_paid'], 0, ',', '.') ?>₫</span>
                                </div>
                            </div>
                        </div>

                        <!-- Actions & Timeline -->
                        <div>
                            <div class="info-item">
                                <div class="info-icon-circle"><i data-lucide="calendar"></i></div>
                                <div>
                                    <span class="info-label">Thời gian đặt</span>
                                    <span class="info-value" style="font-size: 0.85rem;"><?= date('H:i d/m/Y', strtotime($row['order_timestamp'])) ?></span>
                                </div>
                            </div>
                            
                            <span class="info-label">Trạng thái hiện tại:</span>
                            <div class="status-badge-current" id="badge-<?= $row['id'] ?>">
                                <i data-lucide="<?= $status_icon ?>" id="icon-<?= $row['id'] ?>"></i> <span id="text-<?= $row['id'] ?>"><?= $status_text ?></span>
                            </div>

                            <div class="status-actions">
                                <?php if ($current_status == 'Cancelled'): ?>
                                    <div class="complete-badge" style="background:#fff1f2; color:#e11d48; border-color:#fda4af;"><i data-lucide="x-circle"></i> Đơn hàng đã bị hủy</div>
                                <?php else: ?>
                                    <select class="modern-search-input ajax-status-select" data-id="<?= $row['id'] ?>" style="font-weight: 600; cursor: pointer; color: var(--primary-indigo); border-color: #c7d2fe; padding-left: 1rem; <?= ($current_status == 'Delivered') ? 'background-color: #ecfdf5; color: #059669; border-color: #b7f6d9; pointer-events: none;' : '' ?>">
                                        <option value="Pending" <?= (empty($current_status) || $current_status=='Pending') ? 'selected' : '' ?>>🕒 Chưa tiếp nhận</option>
                                        <option value="Received" <?= $current_status=='Received' ? 'selected' : '' ?>>✔️ Đã tiếp nhận đơn</option>
                                        <option value="Preparing" <?= $current_status=='Preparing' ? 'selected' : '' ?>>🔥 Đang chuẩn bị món</option>
                                        <option value="Shipped" <?= $current_status=='Shipped' ? 'selected' : '' ?>>🚚 Đang giao hàng</option>
                                        <option value="Delivered" <?= $current_status=='Delivered' ? 'selected' : '' ?>>🎉 Hoàn tất giao hàng</option>
                                    </select>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php
                }
            } else {
                ?>
                <div class="empty-state">
                    <i data-lucide="inbox" style="width: 48px; height: 48px; color: var(--slate-300); margin-bottom: 1.5rem;"></i>
                    <h5>Danh sách hiện đang trống</h5>
                </div>
                <?php
            }
        ?>
    </div>

    <!-- Toast Notification cho thao tác đổi trạng thái -->
    <div id="toast-notify" style="position: fixed; bottom: 2rem; right: 2rem; background: #22c55e; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; font-weight: 600; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); transform: translateY(150%); transition: transform 0.3s; z-index: 9999; display: flex; align-items: center; gap: 0.5rem;">
        <i data-lucide="check-circle" style="width: 18px;"></i> <span id="toast-msg">Đã cập nhật trạng thái đơn hàng!</span>
    </div>

    <script>
        lucide.createIcons();

        // AJAX Handle Select Status Change
        document.querySelectorAll('.ajax-status-select').forEach(select => {
            select.addEventListener('change', function() {
                const orderId = this.getAttribute('data-id');
                const newStatus = this.value;
                const selectEl = this;
                
                // Disable temporarily
                selectEl.disabled = true;

                fetch('update_order_status.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `id=${orderId}&status_val=${newStatus}`
                })
                .then(res => res.json())
                .then(data => {
                    selectEl.disabled = false;
                    if(data.status === 'success') {
                        // Cập nhật text & style trực quan
                        const badgeObj = document.getElementById('badge-' + orderId);
                        const textObj = document.getElementById('text-' + orderId);
                        const iconObj = document.getElementById('icon-' + orderId);
                        
                        let sText = '';
                        let sIcon = '';
                        switch(data.new_status) {
                            case 'Pending': sText = 'Chưa tiếp nhận'; sIcon = 'clock'; break;
                            case 'Received': sText = 'Đã tiếp nhận đơn'; sIcon = 'check-circle'; break;
                            case 'Preparing': sText = 'Đang chuẩn bị món'; sIcon = 'coffee'; break;
                            case 'Shipped': sText = 'Đang giao hàng'; sIcon = 'map-pin'; break;
                            case 'Delivered': sText = 'Đã hoàn thành'; sIcon = 'star'; break;
                        }

                        textObj.innerText = sText;
                        if(iconObj) {
                            // Tạo DOM icon mới của Lucide
                            const newI = document.createElement('i');
                            newI.setAttribute('data-lucide', sIcon);
                            newI.id = 'icon-' + orderId;
                            iconObj.parentNode.replaceChild(newI, iconObj);
                            lucide.createIcons();
                        }

                        if(data.new_status === 'Delivered') {
                            selectEl.style.backgroundColor = '#ecfdf5';
                            selectEl.style.color = '#059669';
                            selectEl.style.borderColor = '#b7f6d9';
                            selectEl.style.pointerEvents = 'none'; // Lock when completed
                            document.querySelector('.cancel-btn-' + orderId).style.display = 'none';
                        }

                        // Hiển thị thông báo Toast góc màn hình
                        const toast = document.getElementById('toast-notify');
                        toast.style.transform = 'translateY(0)';
                        setTimeout(() => {
                            toast.style.transform = 'translateY(150%)';
                        }, 3000);
                    } else {
                        alert('Có lỗi xảy ra: ' + data.message);
                    }
                })
                .catch(err => {
                    selectEl.disabled = false;
                    alert('Lỗi kết nối server!');
                    console.error(err);
                });
            });
        });
    </script>
</body>
</html>
