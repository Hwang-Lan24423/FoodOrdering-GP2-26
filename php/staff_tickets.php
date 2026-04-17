<?php
include("staffsession.php");
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hỗ trợ Khách hàng - Staff</title>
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
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .page-header {
            background: white;
            padding: 1.5rem 2rem;
            border-radius: 1rem;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border: 1px solid var(--slate-200);
            display: flex; justify-content: space-between; align-items: center;
        }

        .ticket-card {
            background: white;
            border-radius: 1rem;
            border: 1px solid var(--slate-200);
            margin-bottom: 1.5rem;
            transition: all 0.2s;
            overflow: hidden;
        }

        .ticket-card:hover { border-color: var(--primary-indigo); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }

        .ticket-header {
            padding: 1.25rem 1.5rem;
            background: var(--slate-50);
            border-bottom: 1px solid var(--slate-100);
            display: flex; justify-content: space-between; align-items: center;
        }

        .ticket-body { padding: 1.5rem; }

        .ticket-footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--slate-100);
            display: flex; justify-content: flex-end; gap: 1rem;
        }

        .badge-status {
            padding: 0.35rem 0.75rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-open { background: #fee2e2; color: #b91c1c; }
        .status-closed { background: #dcfce7; color: #15803d; }

        .btn-action {
            display: flex; align-items: center; gap: 0.5rem;
            padding: 0.5rem 1rem; border-radius: 0.5rem;
            font-weight: 600; font-size: 0.85rem; border: none; cursor: pointer;
            transition: all 0.2s;
        }

        .btn-close-ticket { background: #6366f1; color: white; }
        .btn-close-ticket:hover { background: #4f46e5; }
        .btn-close-ticket:disabled { opacity: 0.5; cursor: not_allowed; }

        .toast-notify {
            position: fixed; bottom: 2rem; right: 2rem;
            background: #1e293b; color: white;
            padding: 1rem 1.5rem; border-radius: 0.75rem;
            font-weight: 600; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.2);
            transform: translateY(200%); transition: transform 0.3s;
            z-index: 9999;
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
            <a href="staff_inventory.php" class="nav-link-item">
                <i data-lucide="package" style="width: 18px;"></i> Kho hàng
            </a>
            <a href="staff_analytics.php" class="nav-link-item">
                <i data-lucide="bar-chart-3" style="width: 18px;"></i> Thống kê
            </a>
            <a href="chatbot.php" class="nav-link-item">
                <i data-lucide="message-square" style="width: 18px;"></i> Chatbot
            </a>
            <a href="staff_tickets.php" class="nav-link-item active">
                <i data-lucide="help-circle" style="width: 18px;"></i> Hỗ trợ
            </a>
            <a href="stafflogout.php" onclick="return confirm('Bạn có chắc chắn muốn đăng xuất?')" class="nav-link-item logout-link">
                <i data-lucide="log-out" style="width: 18px;"></i> Thoát
            </a>
        </div>
    </nav>

    <div class="main-container">
        <div class="page-header">
            <div>
                <h4 style="font-weight: 800; margin: 0; display: flex; align-items: center; gap: 0.75rem;">
                    <i data-lucide="life-buoy" style="color: var(--primary-indigo);"></i>
                    Hỗ trợ Khách hàng
                </h4>
                <p class="text-muted mb-0 mt-1" style="font-size: 0.85rem;">Quản lý và phản hồi các yêu cầu từ phía khách hàng.</p>
            </div>
        </div>

        <?php
        $sql = "SELECT * FROM tickets ORDER BY status ASC, created_at DESC";
        $result = mysqli_query($conn, $sql);
        if(mysqli_num_rows($result) > 0) {
            while($row = mysqli_fetch_assoc($result)) {
                $isOpen = $row['status'] == 'Open';
        ?>
        <div class="ticket-card" id="ticket-<?= $row['id'] ?>">
            <div class="ticket-header">
                <div>
                    <span style="color: var(--slate-400); font-weight: 700; font-size: 0.85rem; margin-right: 0.5rem;">#<?= $row['id'] ?></span>
                    <span style="font-weight: 700; color: var(--slate-800);"><?= htmlspecialchars($row['subject']) ?></span>
                </div>
                <span class="badge-status <?= $isOpen ? 'status-open' : 'status-closed' ?>" id="status-badge-<?= $row['id'] ?>">
                    <?= $isOpen ? 'Đang mở' : 'Đã đóng' ?>
                </span>
            </div>
            <div class="ticket-body">
                <div style="display: flex; gap: 2rem; margin-bottom: 1.5rem; font-size: 0.85rem;">
                    <div>
                        <div style="color: var(--slate-400); font-weight: 600; margin-bottom: 2px;">Khách hàng</div>
                        <div style="font-weight: 700;"><?= htmlspecialchars($row['fullname']) ?></div>
                    </div>
                    <div>
                        <div style="color: var(--slate-400); font-weight: 600; margin-bottom: 2px;">Email</div>
                        <div style="font-weight: 700; color: var(--primary-indigo);"><?= htmlspecialchars($row['email']) ?></div>
                    </div>
                    <div>
                        <div style="color: var(--slate-400); font-weight: 600; margin-bottom: 2px;">Ngày gửi</div>
                        <div style="font-weight: 700;"><?= date('H:i d/m/Y', strtotime($row['created_at'])) ?></div>
                    </div>
                </div>
                <div style="background: var(--slate-50); padding: 1.25rem; border-radius: 0.75rem; border: 1px solid var(--slate-100); line-height: 1.6; color: var(--slate-700);">
                    <?= nl2br(htmlspecialchars($row['message'])) ?>
                </div>
            </div>
            <div class="ticket-footer">
                <?php if($isOpen): ?>
                <button class="btn-action btn-close-ticket" onclick="closeTicket(<?= $row['id'] ?>)" id="btn-close-<?= $row['id'] ?>">
                    <i data-lucide="check-square" style="width: 16px;"></i> Tiếp nhận & tiến hành xử lí yêu cầu hỗ trợ
                </button>
                <?php else: ?>
                <span class="text-muted" style="font-size: 0.85rem; font-style: italic; display: flex; align-items: center; gap: 0.4rem;">
                    <i data-lucide="lock" style="width: 14px;"></i> Ticket này đã được đóng
                </span>
                <?php endif; ?>
            </div>
        </div>
        <?php 
            }
        } else {
            echo '<div class="text-center py-5 background: white; border-radius: 1rem; border: 1px dashed var(--slate-200);">
                    <i data-lucide="shield-question" style="width: 48px; height: 48px; color: var(--slate-300); margin-bottom: 1rem;"></i>
                    <p class="text-muted">Chưa có yêu cầu hỗ trợ nào được gửi đến.</p>
                  </div>';
        }
        ?>
    </div>

    <!-- Toast -->
    <div id="toast" class="toast-notify">
        <i data-lucide="check-circle" style="color: #22c55e; margin-right: 0.5rem; display: inline-block;"></i> Đã xử lí yêu cầu thành công!
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script>
        lucide.createIcons();

        function closeTicket(id) {
            if(!confirm('Bạn có chắc chắn muốn tiếp nhận và tiến hành xử lý yêu cầu này?')) return;

            const btn = $('#btn-close-' + id);
            btn.prop('disabled', true).html('<i data-lucide="loader" class="animate-spin"></i> Đang xử lý...');
            lucide.createIcons();

            $.post('action_staff_tickets.php', { action: 'close', id: id }, function(res) {
                try {
                    const data = JSON.parse(res);
                    if(data.success) {
                        $('#status-badge-' + id).text('Đã đóng').removeClass('status-open').addClass('status-closed');
                        $('#btn-close-' + id).parent().html('<span class="text-muted" style="font-size: 0.85rem; font-style: italic; display: flex; align-items: center; gap: 0.4rem;"><i data-lucide="lock" style="width: 14px;"></i> Ticket này đã được đóng</span>');
                        lucide.createIcons();
                        
                        // Show toast
                        $('#toast').css('transform', 'translateY(0)');
                        setTimeout(() => $('#toast').css('transform', 'translateY(200%)'), 2500);
                    } else {
                        alert('Lỗi: ' + data.error);
                        btn.prop('disabled', false).html('<i data-lucide="check-square" style="width: 16px;"></i> Đánh dấu Đã giải quyết');
                        lucide.createIcons();
                    }
                } catch(e) {
                    alert('Lỗi phản hồi hệ thống!');
                    btn.prop('disabled', false).text('Đánh dấu Đã giải quyết');
                }
            });
        }
    </script>
</body>
</html>
