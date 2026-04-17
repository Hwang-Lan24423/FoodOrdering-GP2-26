<?php
include("staffsession.php");
require_once __DIR__ . '/../config/database.php';

// Get today's range
$today_start = date('Y-m-d 00:00:00');
$today_end = date('Y-m-d 23:59:59');

// 1. Revenue Today
$rev_query = mysqli_query($conn, "SELECT SUM(amount_paid) as total FROM orders WHERE order_timestamp BETWEEN '$today_start' AND '$today_end' AND order_status != 'Cancelled'");
$revenue_today = mysqli_fetch_assoc($rev_query)['total'] ?? 0;

// 2. Pending Orders
$pending_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE order_status = 'Pending' OR order_status = ''");
$pending_count = mysqli_fetch_assoc($pending_query)['c'] ?? 0;

// 3. Delivered Today
$delivered_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders WHERE order_status = 'Delivered' AND order_timestamp BETWEEN '$today_start' AND '$today_end'");
$delivered_today = mysqli_fetch_assoc($delivered_query)['c'] ?? 0;

// 4. Total Orders (Ever)
$total_query = mysqli_query($conn, "SELECT COUNT(*) as c FROM orders");
$total_count = mysqli_fetch_assoc($total_query)['c'] ?? 0;

// Status Breakdown
$status_counts = [];
$breakdown_query = mysqli_query($conn, "SELECT order_status, COUNT(*) as c FROM orders GROUP BY order_status");
while($row = mysqli_fetch_assoc($breakdown_query)) {
    $stat = empty($row['order_status']) ? 'Pending' : $row['order_status'];
    $status_counts[$stat] = ($status_counts[$stat] ?? 0) + $row['c'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thống kê - Staff Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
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
            margin: 0; padding: 0;
        }

        .main-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 1rem;
            border: 1px solid var(--slate-200);
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            gap: 1.25rem;
            transition: transform 0.2s;
        }

        .stat-card:hover { transform: translateY(-2px); }

        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 0.75rem;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }

        .stat-info .label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 2px;
        }

        .stat-info .value {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--slate-900);
        }

        .chart-card {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            border: 1px solid var(--slate-200);
            margin-top: 2rem;
        }

        .section-title {
            font-weight: 800;
            font-size: 1.1rem;
            display: flex; align-items: center; gap: 0.75rem;
            margin-bottom: 2rem;
            color: var(--slate-800);
        }

        .status-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 0;
            border-bottom: 1px dashed var(--slate-100);
        }

        .status-item:last-child { border-bottom: none; }

        .status-label { display: flex; align-items: center; gap: 0.75rem; font-weight: 600; color: var(--slate-600); }
        .status-count { font-weight: 800; color: var(--slate-900); background: var(--slate-50); padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.85rem; }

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
            <a href="staff_inventory.php" class="nav-link-item">
                <i data-lucide="package" style="width: 18px;"></i> Kho hàng
            </a>
            <a href="staff_analytics.php" class="nav-link-item active">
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
        <div class="section-title">
            <i data-lucide="bar-chart-3" style="color: var(--primary-indigo);"></i>
            Tổng quan Hoạt động
        </div>

        <!-- Stat Grid -->
        <div class="row">
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #eef2ff; color: var(--primary-indigo);">
                        <i data-lucide="banknote"></i>
                    </div>
                    <div class="stat-info">
                        <div class="label">Doanh thu hôm nay</div>
                        <div class="value"><?= number_format($revenue_today, 0, ',', '.') ?>₫</div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #fffbeb; color: #d97706;">
                        <i data-lucide="clock"></i>
                    </div>
                    <div class="stat-info">
                        <div class="label">Đơn hàng chờ nhận</div>
                        <div class="value"><?= $pending_count ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #ecfdf5; color: #10b981;">
                        <i data-lucide="check-circle-2"></i>
                    </div>
                    <div class="stat-info">
                        <div class="label">Hoàn tất hôm nay</div>
                        <div class="value"><?= $delivered_today ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #f1f5f9; color: var(--slate-600);">
                        <i data-lucide="layers"></i>
                    </div>
                    <div class="stat-info">
                        <div class="label">Tổng đơn hàng</div>
                        <div class="value"><?= $total_count ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-2">
            <!-- Status Breakdown -->
            <div class="col-md-5 mb-4">
                <div class="chart-card">
                    <div class="section-title" style="margin-bottom: 1.5rem;">
                        <i data-lucide="pie-chart" style="color: var(--primary-indigo); width: 18px;"></i>
                        Phân bổ Trạng thái
                    </div>
                    <div class="status-item">
                        <div class="status-label"><i data-lucide="clock" style="width: 16px; color: #d97706;"></i> Chờ tiếp nhận</div>
                        <div class="status-count"><?= $status_counts['Pending'] ?? 0 ?></div>
                    </div>
                    <div class="status-item">
                        <div class="status-label"><i data-lucide="check-circle" style="width: 16px; color: #6366f1;"></i> Đã tiếp nhận</div>
                        <div class="status-count"><?= $status_counts['Received'] ?? 0 ?></div>
                    </div>
                    <div class="status-item">
                        <div class="status-label"><i data-lucide="coffee" style="width: 16px; color: #8b5cf6;"></i> Đang làm món</div>
                        <div class="status-count"><?= $status_counts['Preparing'] ?? 0 ?></div>
                    </div>
                    <div class="status-item">
                        <div class="status-label"><i data-lucide="map-pin" style="width: 16px; color: #3b82f6;"></i> Đang giao</div>
                        <div class="status-count"><?= $status_counts['Shipped'] ?? 0 ?></div>
                    </div>
                    <div class="status-item">
                        <div class="status-label"><i data-lucide="star" style="width: 16px; color: #10b981;"></i> Đã hoàn thành</div>
                        <div class="status-count"><?= $status_counts['Delivered'] ?? 0 ?></div>
                    </div>
                    <div class="status-item">
                        <div class="status-label"><i data-lucide="x-circle" style="width: 16px; color: #ef4444;"></i> Đã hủy</div>
                        <div class="status-count"><?= $status_counts['Cancelled'] ?? 0 ?></div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="col-md-7 mb-4">
                <div class="chart-card">
                    <div class="section-title" style="margin-bottom: 1.5rem;">
                        <i data-lucide="history" style="color: var(--primary-indigo); width: 18px;"></i>
                        Hoạt động Gần đây
                    </div>
                    <table class="table table-borderless" style="font-size: 0.9rem;">
                        <thead>
                            <tr style="border-bottom: 1px solid var(--slate-100);">
                                <th class="text-muted" style="font-size: 0.7rem; text-transform: uppercase;">ID</th>
                                <th class="text-muted" style="font-size: 0.7rem; text-transform: uppercase;">Khách hàng</th>
                                <th class="text-muted" style="font-size: 0.7rem; text-transform: uppercase;">Tổng cộng</th>
                                <th class="text-muted" style="font-size: 0.7rem; text-transform: uppercase;">Trạng thái</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recent_query = mysqli_query($conn, "SELECT * FROM orders ORDER BY id DESC LIMIT 6");
                            while($row = mysqli_fetch_assoc($recent_query)) {
                                $st_class = '';
                                if ($row['order_status'] == 'Delivered') $st_class = 'text-success';
                                elseif ($row['order_status'] == 'Cancelled') $st_class = 'text-danger';
                                elseif (empty($row['order_status']) || $row['order_status'] == 'Pending') $st_class = 'text-warning';
                                else $st_class = 'text-primary';
                            ?>
                            <tr style="border-bottom: 1px solid var(--slate-50);">
                                <td style="font-weight: 700;">#<?= $row['id'] ?></td>
                                <td style="font-weight: 600; color: var(--slate-700);"><?= htmlspecialchars($row['name']) ?></td>
                                <td style="font-weight: 800; color: var(--primary-indigo);"><?= number_format($row['amount_paid'], 0, ',', '.') ?>₫</td>
                                <td class="<?= $st_class ?>" style="font-weight: 700; font-size: 0.75rem;">
                                    <?= empty($row['order_status']) ? 'Pending' : $row['order_status'] ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
