<?php
/**
 * Modern Admin Layout Components - Sidebar Version
 */

function render_admin_header($title = 'Admin Panel') {
    $current_page = basename($_SERVER['SCRIPT_NAME']);
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?> - Food Ordering System</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Dependencies (jQuery & DataTables) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
    
    <!-- Styles -->
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --bg-neutral: #f8fafc;
            --sidebar-bg: #1e293b;
            --sidebar-active: #334155;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --success-color: #22c55e;
            --danger-color: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-neutral); color: var(--text-main); display: flex; min-height: 100vh; }

        /* Sidebar Styling */
        .sidebar {
            width: 260px;
            background-color: var(--sidebar-bg);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            left: 0;
            top: 0;
            z-index: 1000;
        }

        .sidebar-brand {
            padding: 2rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: white;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand .brand-logo {
            background-color: var(--primary-color);
            padding: 0.5rem;
            border-radius: 0.75rem;
            display: flex;
        }

        .sidebar-brand span {
            font-weight: 800;
            font-size: 1.1rem;
            letter-spacing: -0.025em;
        }

        .sidebar-nav {
            padding: 1.5rem 0.75rem;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .nav-item {
            text-decoration: none;
            color: #94a3b8;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item:hover {
            color: white;
            background-color: rgba(255,255,255,0.05);
        }

        .nav-item.active {
            background-color: var(--primary-color);
            color: white;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .logout-btn {
            width: 100%;
            padding: 0.75rem;
            border-radius: 0.5rem;
            background-color: rgba(239, 68, 68, 0.1);
            color: #fca5a5;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .logout-btn:hover {
            background-color: #ef4444;
            color: white;
        }

        /* Main Content Styling */
        .main-content {
            flex: 1;
            margin-left: 260px;
            padding: 2rem 3rem;
            min-height: 100vh;
        }

        .page-header {
            margin-bottom: 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-header h1 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--text-main);
            letter-spacing: -0.025em;
        }

        /* Card Styling */
        .card { 
            background: white; 
            border-radius: 1rem; 
            border: 1px solid var(--border-color); 
            padding: 1.5rem; 
            box-shadow: 0 1px 3px rgba(0,0,0,0.05); 
            margin-bottom: 1.5rem; 
        }

        /* Modern Table */
        .modern-table { width: 100%; border-collapse: collapse; }
        .modern-table th { text-align: left; padding: 1rem; color: var(--text-muted); font-weight: 600; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid var(--border-color); letter-spacing: 0.05em; }
        .modern-table td { padding: 1rem; border-bottom: 1px solid var(--border-color); font-size: 0.9rem; }
        
        .badge { padding: 0.25rem 0.6rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600; }
        .badge-info { background: #e0f2fe; color: #0369a1; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }

        .btn { padding: 0.6rem 1.2rem; border-radius: 0.5rem; font-weight: 600; font-size: 0.9rem; cursor: pointer; border: none; transition: all 0.2s; text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem; }
        .btn-primary { background: var(--primary-color); color: white; }
        .btn-primary:hover { background: var(--primary-hover); transform: translateY(-1px); }
        
        .stat-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; margin-bottom: 2.5rem; }
        .stat-card { display: flex; align-items: center; gap: 1.25rem; }
        .stat-icon { padding: 0.75rem; border-radius: 0.75rem; }
        .stat-info .label { font-size: 0.875rem; color: var(--text-muted); font-weight: 500; }
        .stat-info .value { font-size: 1.5rem; font-weight: 800; color: var(--text-main); }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a href="admin_dashboard.php" class="sidebar-brand">
            <div class="brand-logo">
                <i data-lucide="utensils-crossions" style="width: 20px; height: 20px; color: white;"></i>
            </div>
            <span>Admin Dashboard</span>
        </a>

        <nav class="sidebar-nav">
            <a href="admin_dashboard.php" class="nav-item <?php echo ($current_page == 'admin_dashboard.php') ? 'active' : ''; ?>">
                <i data-lucide="layout-dashboard"></i> Overview
            </a>
            <a href="admin_orders.php" class="nav-item <?php echo ($current_page == 'admin_orders.php') ? 'active' : ''; ?>">
                <i data-lucide="shopping-bag"></i> Orders
            </a>
            <a href="admin_menu.php" class="nav-item <?php echo ($current_page == 'admin_menu.php') ? 'active' : ''; ?>">
                <i data-lucide="cake"></i> Menu Management
            </a>
            <a href="admin_inventory.php" class="nav-item <?php echo ($current_page == 'admin_inventory.php') ? 'active' : ''; ?>">
                <i data-lucide="package"></i> Inventory
            </a>
            <a href="customer_management.php" class="nav-item <?php echo ($current_page == 'customer_management.php' || strpos($current_page, 'customer') !== false) ? 'active' : ''; ?>">
                <i data-lucide="users-round"></i> Customer Management
            </a>
            <a href="staff_management.php" class="nav-item <?php echo (strpos($current_page, 'staff') !== false) ? 'active' : ''; ?>">
                <i data-lucide="users"></i> Staff Management
            </a>
            <a href="product_sales.php" class="nav-item <?php echo ($current_page == 'product_sales.php') ? 'active' : ''; ?>">
                <i data-lucide="bar-chart-3"></i> Sales Reports
            </a>
            <a href="profit.php" class="nav-item <?php echo ($current_page == 'profit.php') ? 'active' : ''; ?>">
                <i data-lucide="trending-up"></i> Revenue Analytics
            </a>
            <a href="admin_profile.php" class="nav-item <?php echo ($current_page == 'admin_profile.php') ? 'active' : ''; ?>">
                <i data-lucide="user-cog"></i> My Profile
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="index.php?logout=1" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')" class="logout-btn">
                <i data-lucide="log-out"></i> Logout
            </a>
        </div>
    </aside>

    <main class="main-content">
        <div class="page-header">
            <h1><?php echo $title; ?></h1>
        </div>
    <?php
}

function render_admin_footer() {
    ?>
    </main>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
    <?php
}
?>
