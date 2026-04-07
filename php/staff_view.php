<?php 
include("staffsession.php"); 
require_once 'config.php';
require_once 'authController1.php';

// verify the user login token
if (isset($_GET['token'])) {
    $token = $_GET['token']; 
    verifyUser($token);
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
    </style>
</head>
<body>
    
    <?php include("header8.php"); ?>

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
        </div>

        <!-- Orders List -->
        <?php
            if(isset($_POST['searchBtn'])) {
                $orderid = mysqli_real_escape_string($conn, $_POST['id']);
                $sql = "SELECT * FROM orders WHERE id LIKE '%$orderid%' ORDER BY id DESC";
            } else {
                $sql = "SELECT * FROM orders ORDER BY id DESC";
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
                        $next_btn = '<a href="done.php?id='.$row['id'].'" class="btn-action" onclick="return confirm(\'Xác nhận tiếp nhận đơn này?\')"><i data-lucide="check-circle"></i> Tiếp nhận đơn hàng</a>';
                    } elseif ($current_status == 'Received') {
                        $status_text = "Đã tiếp nhận đơn";
                        $status_icon = "check-circle";
                        $next_btn = '<a href="done4.php?id='.$row['id'].'" class="btn-action" onclick="return confirm(\'Bắt đầu chế biến món ăn?\')"><i data-lucide="flame"></i> Đang chuẩn bị món</a>';
                    } elseif ($current_status == 'Preparing') {
                        $status_text = "Đang chuẩn bị món";
                        $status_icon = "coffee";
                        $next_btn = '<a href="done5.php?id='.$row['id'].'" class="btn-action" onclick="return confirm(\'Xác nhận bàn giao cho nhân viên giao hàng?\')"><i data-lucide="truck"></i> Bắt đầu giao hàng</a>';
                    } elseif ($current_status == 'Shipped') {
                        $status_text = "Đang giao hàng";
                        $status_icon = "map-pin";
                        $next_btn = '<a href="done6.php?id='.$row['id'].'" class="btn-action" onclick="return confirm(\'Xác nhận đơn hàng đã đến tay khách?\')"><i data-lucide="award"></i> Hoàn tất giao hàng</a>';
                    } elseif ($current_status == 'Delivered') {
                        $status_text = "Đã hoàn thành";
                        $status_icon = "star";
                        $next_btn = '<div class="complete-badge"><i data-lucide="party-popper"></i> Đơn hàng đã hoàn tất</div>';
                    }
                ?>
                <div class="order-card">
                    <a href="done1.php?id=<?= $row['id'] ?>" class="btn-cancel" onclick="return confirm('Đóng đơn hàng #<?= $row['id'] ?>?')">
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
                                    <span class="info-value"><?= htmlspecialchars($row['name']) ?></span>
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
                                    <div class="products-list"><?= nl2br(htmlspecialchars($row['products'])) ?></div>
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
                            <div class="status-badge-current">
                                <i data-lucide="<?= $status_icon ?>"></i> <?= $status_text ?>
                            </div>

                            <div class="status-actions">
                                <?= $next_btn ?>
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

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
