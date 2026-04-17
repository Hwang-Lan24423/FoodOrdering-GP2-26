<?php 
include("staffsession.php");
require_once __DIR__ . '/../config/database.php'; 

$msg = '';
$msgClass = '';

// Check if specific ID is set for modal2 (Edit)
$edit_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if(isset($_POST['submit'])){
    $original    = mysqli_real_escape_string($conn, $_POST['original']);
    $watermelon  = mysqli_real_escape_string($conn, $_POST['watermelon']);
    $mango       = mysqli_real_escape_string($conn, $_POST['mango']);
    $blueberry   = mysqli_real_escape_string($conn, $_POST['blueberry']);
    $apricot     = mysqli_real_escape_string($conn, $_POST['apricot']);
    $matcha      = mysqli_real_escape_string($conn, $_POST['matcha']);
    $horlicks    = mysqli_real_escape_string($conn, $_POST['horlicks']);
    $chocolate   = mysqli_real_escape_string($conn, $_POST['chocolate']);
    $taro        = mysqli_real_escape_string($conn, $_POST['taro']);
    $roasted     = mysqli_real_escape_string($conn, $_POST['roasted']);
    $strawberry  = mysqli_real_escape_string($conn, $_POST['strawberry']);

    $sql = "INSERT INTO sales(original, watermelon, mango, blueberry, apricot, matcha, horlicks, chocolate, taro, roasted, strawberry) VALUES('$original', '$watermelon', '$mango', '$blueberry', '$apricot', '$matcha', '$horlicks', '$chocolate', '$taro', '$roasted', '$strawberry')";
    if(mysqli_query($conn, $sql)) {
        $msg = "Thêm dữ liệu doanh thu thành công!";
        $msgClass="alert-success";
    } else {
        $msg = "Lỗi khi thêm dữ liệu!";
        $msgClass="alert-danger";
    }
}

if(isset($_POST['submit1'])){
    $id = intval($_POST['id']);
    $original    = mysqli_real_escape_string($conn, $_POST['original']);
    $watermelon  = mysqli_real_escape_string($conn, $_POST['watermelon']);
    $mango       = mysqli_real_escape_string($conn, $_POST['mango']);
    $blueberry   = mysqli_real_escape_string($conn, $_POST['blueberry']);
    $apricot     = mysqli_real_escape_string($conn, $_POST['apricot']);
    $matcha      = mysqli_real_escape_string($conn, $_POST['matcha']);
    $horlicks    = mysqli_real_escape_string($conn, $_POST['horlicks']);
    $chocolate   = mysqli_real_escape_string($conn, $_POST['chocolate']);
    $taro        = mysqli_real_escape_string($conn, $_POST['taro']);
    $roasted     = mysqli_real_escape_string($conn, $_POST['roasted']);
    $strawberry  = mysqli_real_escape_string($conn, $_POST['strawberry']);

    $sql = "UPDATE sales SET
    original='$original', watermelon='$watermelon', mango='$mango', blueberry='$blueberry',
    apricot='$apricot', matcha='$matcha', horlicks='$horlicks', chocolate='$chocolate',
    taro='$taro', roasted='$roasted', strawberry='$strawberry'
    WHERE id=$id";
    if(mysqli_query($conn, $sql)) {
        $msg = "Cập nhật dữ liệu thành công!";
        $msgClass="alert-success";
    } else {
        $msg = "Lỗi khi cập nhật!";
        $msgClass="alert-danger";
    }
}

if (isset($_POST['del_data'])) {
    $id = intval($_POST['id']);
    $query="DELETE FROM sales WHERE id=$id";
    if(mysqli_query($conn, $query)){
        $msg= "Đã xóa dữ liệu doanh thu!";
        $msgClass="alert-success";
    } else {
        $msg= "Lỗi khi xóa dữ liệu!";
        $msgClass="alert-danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Milk Tea Sales - Bake n Take</title>
    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <!-- Google Fonts Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Data Tables Modern -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.7/css/responsive.bootstrap4.min.css">
    <!-- jQuery UI for Datepicker -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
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
            max-width: 1300px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Sales Toolbar Card */
        .toolbar-card {
            background: white;
            border-radius: 1.25rem;
            padding: 2rem;
            margin-bottom: 2rem;
            border: 1px solid var(--slate-200);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .toolbar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .toolbar-title {
            font-size: 1.5rem;
            font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--slate-900);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .toolbar-title i { color: var(--primary-indigo); }

        .filter-controls {
            display: flex;
            align-items: flex-end;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .control-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .control-label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-modern {
            padding: 0.6rem 1rem;
            border: 1px solid var(--slate-200);
            border-radius: 0.75rem;
            font-size: 0.9rem;
            background-color: var(--slate-50);
            transition: all 0.2s;
            width: 170px;
        }

        .input-modern:focus {
            outline: none;
            border-color: var(--primary-indigo);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        }

        .btn-modern {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 1.75rem;
            border-radius: 0.75rem;
            font-weight: 700;
            font-size: 0.9rem;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
        }

        .btn-indigo {
            background: var(--primary-indigo);
            color: white;
        }

        .btn-indigo:hover {
            background: #4f46e5;
            transform: translateY(-1px);
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 1.25rem;
            border: 1px solid var(--slate-200);
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            overflow: hidden;
            padding: 1.5rem;
        }

        .table-responsive-modern {
            overflow-x: auto;
            border-radius: 1rem;
            border: 1px solid var(--slate-100);
        }

        #example {
            width: 100% !important;
            border: none !important;
        }

        #example thead th {
            background: var(--slate-50);
            color: var(--slate-600);
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.05em;
            padding: 1.25rem;
            border: none;
            white-space: nowrap;
        }

        #example tbody td {
            padding: 1.25rem;
            font-size: 0.9rem;
            color: var(--slate-700);
            vertical-align: middle;
            border-bottom: 1px solid var(--slate-50);
        }

        #example tbody tr:hover td {
            background-color: #f8fafc;
        }

        .action-cell {
            display: flex;
            gap: 0.5rem;
        }

        .btn-icon {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 0.5rem;
            transition: all 0.2s;
            border: none;
        }

        .btn-icon-success { background: #ecfdf5; color: #10b981; }
        .btn-icon-danger { background: #fef2f2; color: #ef4444; }
        
        .btn-icon:hover { transform: scale(1.1); }

        /* Modal Customization */
        .modal-content {
            border-radius: 1.25rem;
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            border-bottom: 1px solid var(--slate-100);
            padding: 1.5rem 2rem;
        }

        .modal-title {
            font-weight: 800;
            color: var(--slate-900);
        }

        .modal-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 1.25rem;
            margin-bottom: 1.5rem;
        }

        .flavor-field label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--slate-500);
            text-transform: uppercase;
            margin-bottom: 0.4rem;
            display: block;
        }

        .flavor-input {
            width: 100%;
            padding: 0.65rem 1rem;
            border: 1px solid var(--slate-200);
            border-radius: 0.75rem;
            font-size: 0.9rem;
            background: var(--slate-50);
        }

        /* Message Styling */
        .alert-floating {
            border-radius: 1rem;
            font-weight: 600;
            margin-bottom: 2rem;
            border: none;
            padding: 1rem 1.5rem;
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

    <div class="main-content">
        <?php if ($msg): ?>
            <div class="alert <?= $msgClass ?> alert-floating animate__animated animate__fadeInDown">
                <i data-lucide="<?= ($msgClass == 'alert-success' ? 'check-circle' : 'alert-circle') ?>" class="mr-2"></i>
                <?= $msg ?>
            </div>
        <?php endif; ?>

        <!-- Toolbar Section -->
        <div class="toolbar-card">
            <div class="toolbar-header">
                <h2 class="toolbar-title">
                    <i data-lucide="bar-chart-3"></i> Doanh thu Milk Tea
                </h2>
                <button type="button" class="btn-modern btn-indigo" data-toggle="modal" data-target="#modal1">
                    <i data-lucide="plus"></i> Nhập doanh thu mới
                </button>
            </div>

            <div class="filter-controls">
                <div class="control-group">
                    <span class="control-label">Từ ngày</span>
                    <input type="text" id="From" class="input-modern" placeholder="Chọn ngày bắt đầu">
                </div>
                <div class="control-group">
                    <span class="control-label">Đến ngày</span>
                    <input type="text" id="to" class="input-modern" placeholder="Chọn ngày kết thúc">
                </div>
                <button type="button" id="range" class="btn-modern btn-indigo">
                    <i data-lucide="search"></i> Tìm kiếm ngay
                </button>
            </div>
        </div>

        <!-- Table Section -->
        <div class="table-card">
            <div class="table-responsive-modern">
                <table id="example" class="table">
                    <thead>
                        <tr>
                            <th>STT</th>
                            <th>Thời gian</th>
                            <th>Original</th>
                            <th>Watermelon</th>
                            <th>Mango</th>
                            <th>Blueberry</th>
                            <th>Apricot</th>
                            <th>Matcha</th>
                            <th>Horlicks</th>
                            <th>Chocolate</th>
                            <th>Taro</th>
                            <th>Roasted</th>
                            <th>Strawberry</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $sql = "SELECT * FROM sales ORDER BY id DESC";
                            $result = mysqli_query($conn, $sql);
                            $i = 1;
                            while($row = mysqli_fetch_array($result)) {
                        ?>
                        <tr>
                            <td class="font-weight-bold">#<?= $i++ ?></td>
                            <td><?= date('H:i d/m/Y', strtotime($row['time'])) ?></td>
                            <td><?= $row['original'] ?></td>
                            <td><?= $row['watermelon'] ?></td>
                            <td><?= $row['mango'] ?></td>
                            <td><?= $row['blueberry'] ?></td>
                            <td><?= $row['apricot'] ?></td>
                            <td><?= $row['matcha'] ?></td>
                            <td><?= $row['horlicks'] ?></td>
                            <td><?= $row['chocolate'] ?></td>
                            <td><?= $row['taro'] ?></td>
                            <td><?= $row['roasted'] ?></td>
                            <td><?= $row['strawberry'] ?></td>
                            <td>
                                <div class="action-cell">
                                    <a href="staffsales.php?id=<?= $row['id'] ?>" class="btn-icon btn-icon-success" title="Chỉnh sửa">
                                        <i data-lucide="edit-3" style="width: 16px;"></i>
                                    </a>
                                    <form method="POST" onsubmit="return confirm('Bạn chắc chắn muốn xóa bản ghi này?')">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="del_data" class="btn-icon btn-icon-danger">
                                            <i data-lucide="trash-2" style="width: 16px;"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal 1: Add New Sales -->
    <div class="modal fade" id="modal1" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Nhập dữ liệu Milk Tea</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="post">
                    <div class="modal-body">
                        <div class="modal-grid">
                            <div class="flavor-field">
                                <label>Original</label>
                                <input type="number" name="original" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Watermelon</label>
                                <input type="number" name="watermelon" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Mango</label>
                                <input type="number" name="mango" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Blueberry</label>
                                <input type="number" name="blueberry" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Apricot</label>
                                <input type="number" name="apricot" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Matcha</label>
                                <input type="number" name="matcha" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Horlicks</label>
                                <input type="number" name="horlicks" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Chocolate</label>
                                <input type="number" name="chocolate" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Taro</label>
                                <input type="number" name="taro" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Roasted</label>
                                <input type="number" name="roasted" class="flavor-input" placeholder="0" required>
                            </div>
                            <div class="flavor-field">
                                <label>Strawberry</label>
                                <input type="number" name="strawberry" class="flavor-input" placeholder="0" required>
                            </div>
                        </div>
                        <button type="submit" name="submit" class="btn-modern btn-indigo w-100">
                            <i data-lucide="save"></i> Lưu dữ liệu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal 2: Edit Sales (triggered automatically if id in URL) -->
    <?php if ($edit_id > 0): 
        $query_edit = mysqli_query($conn, "SELECT * FROM sales WHERE id = $edit_id");
        $row_e = mysqli_fetch_array($query_edit);
        if ($row_e):
    ?>
    <div class="modal fade show" id="modal2" style="display: block; background: rgba(0,0,0,0.5);" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Cập nhật dữ liệu Milk Tea</h5>
                    <button type="button" class="close" onclick="window.location.href='staffsales.php'">&times;</button>
                </div>
                <form method="post">
                    <input type="hidden" name="id" value="<?= $row_e['id'] ?>">
                    <div class="modal-body">
                        <div class="modal-grid">
                            <?php 
                            $flavors = ['original', 'watermelon', 'mango', 'blueberry', 'apricot', 'matcha', 'horlicks', 'chocolate', 'taro', 'roasted', 'strawberry'];
                            foreach($flavors as $flavor): 
                            ?>
                                <div class="flavor-field">
                                    <label><?= ucfirst($flavor) ?></label>
                                    <input type="number" name="<?= $flavor ?>" value="<?= $row_e[$flavor] ?>" class="flavor-input" required>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="submit" name="submit1" class="btn-modern btn-indigo w-100">
                            <i data-lucide="check-circle"></i> Cập nhật thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php endif; endif; ?>

    <!-- JS Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>

    <script>
        $(document).ready(function() {
            lucide.createIcons();
            
            $('#example').DataTable({
                "pageLength": 10,
                "language": {
                    "search": "Tìm kiếm:",
                    "lengthMenu": "Hiển thị _MENU_ bản ghi",
                    "info": "Đang xem _START_ đến _END_ trong tổng số _TOTAL_ bản ghi",
                    "paginate": {
                        "previous": "Trước",
                        "next": "Sau"
                    }
                }
            });

            $.datepicker.setDefaults({ dateFormat: 'yy-mm-dd' });
            $("#From, #to").datepicker();

            $('#range').click(function(){
                var From = $('#From').val();
                var to = $('#to').val();
                if(From != '' && to != '') {
                    $.ajax({
                        url: "range.php",
                        method: "POST",
                        data: {From: From, to: to},
                        success: function(data) {
                            $('#example tbody').html(data);
                            lucide.createIcons();
                        }
                    });
                } else {
                    alert("Vui lòng chọn đầy đủ ngày Bắt đầu và Kết thúc.");
                }
            });
        });
    </script>
</body>
</html>
