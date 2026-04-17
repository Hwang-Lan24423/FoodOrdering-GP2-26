<?php 
include("staffsession.php");
require_once __DIR__ . '/../config/database.php'; 

$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_POST['searchBtn']) ? mysqli_real_escape_string($conn, $_POST['product_name']) : '';

// Build Query
$sql = "SELECT * FROM product";
$where_clauses = [];

if ($category == 'milktea') {
    $where_clauses[] = "product_name LIKE '%Milk Tea%'";
} elseif ($category == 'cake') {
    $where_clauses[] = "(product_name LIKE '%Cake%' OR product_name LIKE '%Cupcake%' OR product_name LIKE '%Macaron%')";
}

if (!empty($search)) {
    $where_clauses[] = "product_name LIKE '%$search%'";
}

if (!empty($where_clauses)) {
    $sql .= " WHERE " . implode(' AND ', $where_clauses);
}

$sql .= " ORDER BY product_id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Sản phẩm - Bake n Take</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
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
            --slate-300: #cbd5e1;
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

        .main-content {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Toolbar Section */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .page-title {
            font-size: 1.75rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--slate-900);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .page-title i { color: var(--primary-indigo); }

        /* Filter Controls */
        .controls-card {
            background: white;
            border-radius: 1.25rem;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 1px solid var(--slate-200);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        /* Category Tabs */
        .category-tabs {
            display: flex;
            background: var(--slate-100);
            padding: 0.25rem;
            border-radius: 0.85rem;
            gap: 0.25rem;
        }

        .tab-item {
            padding: 0.6rem 1.5rem;
            border-radius: 0.75rem;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--slate-500);
            text-decoration: none !important;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tab-item:hover { color: var(--primary-indigo); }

        .tab-item.active {
            background: white;
            color: var(--primary-indigo);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        /* Search Form */
        .search-form {
            display: flex;
            gap: 0.75rem;
            flex: 1;
            max-width: 400px;
        }

        .search-input {
            flex: 1;
            padding: 0.65rem 1.25rem;
            border: 1px solid var(--slate-200);
            border-radius: 0.75rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-indigo);
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-search {
            background: var(--primary-indigo);
            color: white;
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 0.75rem;
            font-weight: 700;
            transition: all 0.2s;
        }

        .btn-search:hover { filter: brightness(1.1); transform: translateY(-1px); }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .product-card {
            background: white;
            border-radius: 1.5rem;
            border: 1px solid var(--slate-200);
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            flex-direction: column;
            position: relative;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-indigo);
        }

        .image-container {
            width: 100%;
            height: 200px;
            background: var(--slate-100);
            position: relative;
            overflow: hidden;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .product-card:hover .product-image { transform: scale(1.1); }

        .status-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            padding: 0.4rem 0.8rem;
            border-radius: 2rem;
            font-size: 0.7rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            backdrop-filter: blur(8px);
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .status-available { background: rgba(16, 185, 129, 0.9); color: white; }
        .status-soldout { background: rgba(239, 68, 68, 0.9); color: white; }

        .product-body {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .product-code {
            font-size: 0.7rem;
            font-weight: 800;
            color: var(--slate-400);
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 0.25rem;
        }

        .product-name {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--slate-900);
            margin-bottom: 1rem;
            line-height: 1.3;
        }

        .product-price-tag {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--primary-indigo);
            margin-top: auto;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .product-price-tag span {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--slate-400);
        }

        .action-row {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .btn-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            padding: 0.65rem;
            border-radius: 0.85rem;
            font-size: 0.85rem;
            font-weight: 700;
            transition: all 0.2s;
            text-decoration: none !important;
            border: none;
            cursor: pointer;
        }

        .btn-edit { background: var(--slate-100); color: var(--slate-700); }
        .btn-edit:hover { background: var(--slate-200); color: var(--slate-900); }

        .status-actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }

        .btn-available { background: #f0fdf4; color: #16a34a; }
        .btn-available:hover { background: #dcfce7; }

        .btn-soldout { background: #fef2f2; color: #dc2626; }
        .btn-soldout:hover { background: #fee2e2; }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 5rem 2rem;
            background: white;
            border-radius: 1.5rem;
            border: 1px dashed var(--slate-300);
        }

        .empty-icon {
            width: 64px;
            height: 64px;
            background: var(--slate-50);
            color: var(--slate-300);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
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

    <div class="main-content">
        <div class="page-header">
            <h1 class="page-title">
                <i data-lucide="package"></i> Quản lý Sản phẩm & Giá
            </h1>
        </div>

        <!-- Controls Section -->
        <div class="controls-card">
            <div class="category-tabs">
                <a href="updateprice.php?category=all" class="tab-item <?= ($category == 'all' ? 'active' : '') ?>">
                    <i data-lucide="layout-grid" style="width: 16px;"></i> Tất cả
                </a>
                <a href="updateprice.php?category=milktea" class="tab-item <?= ($category == 'milktea' ? 'active' : '') ?>">
                    <i data-lucide="coffee" style="width: 16px;"></i> Trà sữa
                </a>
                <a href="updateprice.php?category=cake" class="tab-item <?= ($category == 'cake' ? 'active' : '') ?>">
                    <i data-lucide="cake" style="width: 16px;"></i> Bánh & Cupcake
                </a>
            </div>

            <form method="post" class="search-form">
                <input type="text" name="product_name" class="search-input" placeholder="Tìm theo tên sản phẩm..." value="<?= htmlspecialchars($search) ?>">
                <button type="submit" name="searchBtn" class="btn-search">
                    <i data-lucide="search" style="width: 18px;"></i>
                </button>
            </form>
        </div>

        <!-- Product Grid -->
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="product-grid">
                <?php 
                while($row = mysqli_fetch_array($result)) { 
                    // Handle image path replacement for Windows/Web compatibility
                    $img_path = str_replace('\\', '/', $row['product_image']);
                    $status_class = ($row['status'] == 'Available' ? 'status-available' : 'status-soldout');
                    $status_text = ($row['status'] == 'Available' ? 'Đang bán' : 'Hết hàng');
                ?>
                <div class="product-card">
                    <div class="image-container">
                        <img src="../<?= $img_path ?>" class="product-image" alt="<?= $row['product_name'] ?>" onerror="this.src='../image/placeholder.png'">
                        <span class="status-badge <?= $status_class ?>"><?= $status_text ?></span>
                    </div>
                    <div class="product-body">
                        <span class="product-code"><?= $row['product_code'] ?></span>
                        <h3 class="product-name"><?= $row['product_name'] ?></h3>
                        
                        <div class="product-price-tag">
                            <?= number_format($row['product_price'], 0, ',', '.') ?> <span>đ</span>
                        </div>

                        <div class="action-row">
                            <a href="priceedit.php?id=<?= $row['product_id'] ?>" class="btn-action btn-edit">
                                <i data-lucide="edit-2" style="width: 16px;"></i> Sửa thông tin & Giá
                            </a>
                            <div class="status-actions">
                                <a href="done7.php?id=<?= $row['product_id'] ?>" 
                                   class="btn-action btn-available" 
                                   onclick="return confirm('Mở bán sản phẩm [<?= $row['product_name'] ?>]?')">
                                    <i data-lucide="check" style="width: 16px;"></i> Còn hàng
                                </a>
                                <a href="done2.php?id=<?= $row['product_id'] ?>" 
                                   class="btn-action btn-soldout" 
                                   onclick="return confirm('Xác nhận sản phẩm [<?= $row['product_name'] ?>] đã Hết hàng?')">
                                    <i data-lucide="x" style="width: 16px;"></i> Hết hàng
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-icon">
                    <i data-lucide="search-x"></i>
                </div>
                <h3 class="text-muted">Không tìm thấy sản phẩm nào</h3>
                <p class="text-slate-400">Thử thay đổi bộ lọc hoặc từ khóa tìm kiếm của bạn.</p>
                <a href="updateprice.php" class="btn btn-link">Xem tất cả sản phẩm</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Initialize Lucide -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
