<?php 
include("staffsession.php");
require_once __DIR__ . '/../config/database.php';

$status = "";
$status_class = "";

if(isset($_POST['new']) && $_POST['new'] == 1){
    $queries = mysqli_real_escape_string($conn, $_POST['queries']);
    $replies = mysqli_real_escape_string($conn, $_POST['replies']);
    
    $ins_query = "INSERT into chatbot (`queries`,`replies`) values ('$queries','$replies')";
    if(mysqli_query($conn, $ins_query)) {
        $status = "Đã thêm bộ câu hỏi mới thành công!";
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
    <title>Quản lý Chatbot - Staff</title>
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
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            margin-bottom: 0.5rem;
            display: block;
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
            outline: none;
            border-color: var(--primary-indigo);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-modern-primary {
            padding: 0.75rem 1.5rem;
            background: var(--primary-indigo);
            color: white;
            border: none;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-modern-primary:hover {
            background: #4f46e5;
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }

        /* Table Styling */
        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .modern-table th {
            text-align: left;
            padding: 1rem;
            color: var(--slate-500);
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            border-bottom: 1px solid var(--slate-200);
            letter-spacing: 0.05em;
        }

        .modern-table td {
            padding: 1.25rem 1rem;
            border-bottom: 1px solid var(--slate-100);
            font-size: 0.95rem;
            vertical-align: top;
        }

        .modern-table tr:hover td {
            background-color: var(--slate-50);
        }

        .action-btn {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            transition: all 0.2s;
            cursor: pointer;
            border: none;
        }

        .btn-edit { background: #eef2ff; color: var(--primary-indigo); }
        .btn-edit:hover { background: #e0e7ff; }

        .btn-delete { background: #fff1f2; color: #e11d48; }
        .btn-delete:hover { background: #ffe4e6; }

        .query-val { font-weight: 600; color: var(--slate-800); }
        .reply-val { color: var(--slate-600); line-height: 1.5; }

        .toast-notify {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: #22c55e;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            font-weight: 600;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
            transform: translateY(150%);
            transition: transform 0.3s;
            z-index: 9999;
            display: flex;
            align-items: center;
            gap: 0.5rem;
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
            <a href="chatbot.php" class="nav-link-item active">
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
        <!-- Add New Q&A -->
        <div class="section-card">
            <div class="section-title">
                <i data-lucide="plus-circle" style="color: var(--primary-indigo);"></i>
                Thêm Câu hỏi & Trả lời mới
            </div>

            <?php if($status): ?>
                <div class="alert alert-<?= $status_class ?> alert-dismissible fade show" role="alert">
                    <?= $status ?>
                    <button type="button" class="close" data-dismiss="alert">&times;</button>
                </div>
            <?php endif; ?>

            <form method="post" action="">
                <input type="hidden" name="new" value="1">
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Câu hỏi (Queries)</label>
                        <input type="text" name="queries" class="modern-input" placeholder="Ví dụ: hi | hello | chào" required>
                        <small class="text-muted mt-1 d-block">Dùng dấu gạch đứng (|) để ngăn cách các từ khóa.</small>
                    </div>
                    <div class="col-md-5 mb-3">
                        <label class="form-label">Câu trả lời (Replies)</label>
                        <textarea name="replies" class="modern-input" placeholder="Nhập nội dung phản hồi..." rows="1" required></textarea>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn-modern-primary w-100 justify-content-center">
                            <i data-lucide="plus" style="width: 18px;"></i> Thêm
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Q&A List -->
        <div class="section-card">
            <div class="section-title">
                <i data-lucide="message-square" style="color: var(--primary-indigo);"></i>
                Danh sách Câu hỏi & Trả lời
            </div>

            <div class="table-responsive">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th style="width: 35%;">Câu hỏi</th>
                            <th>Câu trả lời</th>
                            <th style="width: 100px; text-align: center;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sel_query = "SELECT * FROM chatbot ORDER BY id DESC";
                        $result = mysqli_query($conn, $sel_query);
                        $count = 1;
                        while($row = mysqli_fetch_assoc($result)) {
                        ?>
                        <tr id="row-<?= $row['id'] ?>">
                            <td class="text-muted"><?= $count ?></td>
                            <td>
                                <div class="query-val" id="query-text-<?= $row['id'] ?>"><?= htmlspecialchars($row['queries']) ?></div>
                            </td>
                            <td>
                                <div class="reply-val" id="reply-text-<?= $row['id'] ?>"><?= nl2br(htmlspecialchars($row['replies'])) ?></div>
                            </td>
                            <td>
                                <div class="d-flex justify-content-center" style="gap: 0.5rem;">
                                    <button class="action-btn btn-edit edit-trigger" data-id="<?= $row['id'] ?>" title="Sửa">
                                        <i data-lucide="edit-3" style="width: 16px;"></i>
                                    </button>
                                    <button class="action-btn btn-delete delete-trigger" data-id="<?= $row['id'] ?>" title="Xóa">
                                        <i data-lucide="trash-2" style="width: 16px;"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php $count++; } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal fade" id="editModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 1rem; border: none; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1);">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title font-weight-bold">Chỉnh sửa Q&A</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" id="edit-id">
                    <div class="form-group">
                        <label class="form-label">Câu hỏi (Queries)</label>
                        <input type="text" id="edit-queries" class="modern-input">
                    </div>
                    <div class="form-group mb-0">
                        <label class="form-label">Câu trả lời (Replies)</label>
                        <textarea id="edit-replies" class="modern-input" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-dismiss="modal" style="border-radius: 0.75rem; font-weight: 600;">Hủy</button>
                    <button type="button" id="save-edit" class="btn-modern-primary">Lưu thay đổi</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast-notify" class="toast-notify">
        <i data-lucide="check-circle" style="width: 18px;"></i> <span id="toast-msg">Thao tác thành công!</span>
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script>
        lucide.createIcons();

        function showToast(msg, type='success') {
            const toast = document.getElementById('toast-notify');
            const msgEl = document.getElementById('toast-msg');
            msgEl.innerText = msg;
            toast.style.background = type === 'success' ? '#22c55e' : '#ef4444';
            toast.style.transform = 'translateY(0)';
            setTimeout(() => {
                toast.style.transform = 'translateY(150%)';
            }, 3000);
        }

        // Handle Delete
        $('.delete-trigger').click(function() {
            if(!confirm('Bạn có chắc chắn muốn xóa bộ câu hỏi này?')) return;
            const id = $(this).data('id');
            const row = $('#row-' + id);

            $.post('action_chatbot.php', { action: 'delete', id: id }, function(res) {
                if(res.status === 'success') {
                    row.fadeOut(function() { $(this).remove(); });
                    showToast(res.message);
                } else {
                    alert(res.message);
                }
            });
        });

        // Handle Edit Trigger
        $('.edit-trigger').click(function() {
            const id = $(this).data('id');
            const queries = $('#query-text-' + id).text();
            const replies = $('#reply-text-' + id).text();

            $('#edit-id').val(id);
            $('#edit-queries').val(queries);
            $('#edit-replies').val(replies);
            $('#editModal').modal('show');
        });

        // Handle Save Edit
        $('#save-edit').click(function() {
            const id = $('#edit-id').val();
            const queries = $('#edit-queries').val();
            const replies = $('#edit-replies').val();

            $.post('action_chatbot.php', { 
                action: 'update', 
                id: id,
                queries: queries,
                replies: replies
            }, function(res) {
                if(res.status === 'success') {
                    $('#query-text-' + id).text(queries);
                    $('#reply-text-' + id).text(replies);
                    $('#editModal').modal('hide');
                    showToast(res.message);
                } else {
                    alert(res.message);
                }
            });
        });
    </script>
</body>
</html>
