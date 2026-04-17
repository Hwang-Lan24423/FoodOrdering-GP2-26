
<?php
include("staffsession.php");
require_once __DIR__ . '/../config/database.php'; 

// Database connection already provided by config.php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    header("Location: updateprice.php");
    exit;
}

$result = mysqli_query($conn, "SELECT * FROM product WHERE product_id = $id");
$row = mysqli_fetch_array($result);

if (!$row) {
    header("Location: updateprice.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa Sản phẩm - Bake n Take</title>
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
            min-height: 100vh;
        }

        .main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 4rem 1.5rem;
        }

        .edit-card {
            background: white;
            width: 100%;
            max-width: 550px;
            border-radius: 1.5rem;
            border: 1px solid var(--slate-200);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card-header-modern {
            padding: 2.5rem 2.5rem 1rem;
            text-align: center;
        }

        .icon-circle {
            width: 60px;
            height: 60px;
            background: #eef2ff;
            color: var(--primary-indigo);
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--slate-900);
            margin-bottom: 0.5rem;
        }

        .card-subtitle {
            font-size: 0.875rem;
            color: var(--slate-500);
        }

        .form-content {
            padding: 2rem 2.5rem 3rem;
        }

        .form-group-modern {
            margin-bottom: 1.5rem;
        }

        .label-modern {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.6rem;
            display: block;
        }

        .input-modern {
            width: 100%;
            padding: 0.8rem 1.25rem;
            border: 1px solid var(--slate-200);
            border-radius: 1rem;
            font-size: 0.95rem;
            background: var(--slate-50);
            color: var(--slate-800);
            transition: all 0.2s ease;
        }

        .input-modern:focus {
            outline: none;
            border-color: var(--primary-indigo);
            background: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-modern {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem;
            border-radius: 1rem;
            font-weight: 700;
            font-size: 1rem;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 2rem;
        }

        .btn-indigo {
            background: var(--primary-indigo);
            color: white;
            box-shadow: 0 10px 15px -3px rgba(99, 102, 241, 0.3);
        }

        .btn-indigo:hover {
            transform: translateY(-1px);
            background: #4f46e5;
            box-shadow: 0 12px 20px -3px rgba(99, 102, 241, 0.4);
        }

        .btn-outline {
            background: white;
            border: 1px solid var(--slate-200);
            color: var(--slate-600);
            margin-top: 1rem;
        }

        .btn-outline:hover {
            background: var(--slate-50);
            color: var(--slate-900);
            border-color: var(--slate-300);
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
        <div class="edit-card">
            <div class="card-header-modern">
                <div class="icon-circle">
                    <i data-lucide="edit-3"></i>
                </div>
                <h2 class="card-title">Chỉnh sửa Sản phẩm</h2>
                <p class="card-subtitle">Mã sản phẩm: <strong><?= $row['product_code'] ?></strong></p>
            </div>

            <div class="form-content">
                <form action="u3.php" method="post">
                    <input type="hidden" name="id" value="<?= $row['product_id'] ?>">
                    
                    <div class="form-group-modern">
                        <label class="label-modern">Tên sản phẩm</label>
                        <input type="text" name="name" class="input-modern" value="<?= htmlspecialchars($row['product_name']) ?>" required>
                    </div>

                    <div class="form-group-modern">
                        <label class="label-modern">Giá sản phẩm (VNĐ)</label>
                        <input type="number" name="price" class="input-modern" min="1" value="<?= $row['product_price'] ?>" required>
                    </div>

                    <button type="submit" class="btn-modern btn-indigo">
                        <i data-lucide="save" style="width: 20px;"></i> Lưu thay đổi
                    </button>

                    <a href="updateprice.php" class="btn-modern btn-outline">
                        <i data-lucide="arrow-left" style="width: 20px;"></i> Quay lại danh sách
                    </a>
                </form>
            </div>
        </div>
    </div>

    <!-- Initialize Lucide -->
    <script>
        lucide.createIcons();
    </script>
</body>
</html>

