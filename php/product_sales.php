<?php 
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$msg = '';
$msgClass = '';

// Grouped Fields
$milktea_fields = [
    'original' => 'Original',
    'watermelon' => 'Watermelon',
    'mango' => 'Mango',
    'blueberry' => 'Blueberry',
    'apricot' => 'Apricot',
    'matcha' => 'Matcha',
    'horlicks' => 'Horlicks',
    'chocolate' => 'Chocolate',
    'taro' => 'Taro',
    'roasted' => 'Roasted',
    'strawberry' => 'Strawberry'
];

$cake_fields = [
    'ChocolateCake' => 'Chocolate Cake',
    'StrawberryCake' => 'Strawberry Cake',
    'OreoCake' => 'Oreo Cake',
    'CaramelCake' => 'Caramel Cake',
    'TiramisuCake' => 'Tiramisu Cake',
    'Cheesecake' => 'Cheesecake',
    'Macarons' => 'Macarons',
    'YamCupcake' => 'Yam Cupcake'
];

$all_fields = array_merge($milktea_fields, $cake_fields);

if(isset($_POST['submit'])){
    $sale_date_raw = mysqli_real_escape_string($conn, $_POST['sale_time']);
    // Chuyển từ dd/mm/yyyy sang yyyy-mm-dd cho MySQL
    $date_parts = explode('/', $sale_date_raw);
    if(count($date_parts) == 3) {
        $sale_time = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
    } else {
        $sale_time = date('Y-m-d');
    }
    
    $vals = [];
    foreach(array_keys($all_fields) as $col) $vals[] = mysqli_real_escape_string($conn, $_POST[$col]);
    
    $sql = "INSERT INTO sales(time, ".implode(', ', array_keys($all_fields)).") VALUES('$sale_time', '".implode("', '", $vals)."')";
    if(mysqli_query($conn, $sql)) {
        $_SESSION['msg'] = "Product sales data inserted successfully"; $_SESSION['msgClass']="badge-success";
    } else {
        $_SESSION['msg'] = "Error inserting data: " . mysqli_error($conn); $_SESSION['msgClass']="badge-danger";
    }
    header('Location: product_sales.php');
    exit();
}

if(isset($_POST['submit1'])){
    $id = intval($_POST['id']);
    $sale_date_raw = mysqli_real_escape_string($conn, $_POST['sale_time']);
    // Chuyển từ dd/mm/yyyy sang yyyy-mm-dd
    $date_parts = explode('/', $sale_date_raw);
    if(count($date_parts) == 3) {
        $sale_time = $date_parts[2] . '-' . $date_parts[1] . '-' . $date_parts[0];
    } else {
        $sale_time = date('Y-m-d');
    }
    
    $updates = ["time='$sale_time'"];
    foreach(array_keys($all_fields) as $col) $updates[] = "$col='".mysqli_real_escape_string($conn, $_POST[$col])."'";
    
    $sql = "UPDATE sales SET ".implode(', ', $updates)." WHERE id=$id";
    if(mysqli_query($conn, $sql)) {
        $_SESSION['msg'] = "Sales record updated successfully"; $_SESSION['msgClass']="badge-success";
    } else {
        $_SESSION['msg'] = "Error updating data"; $_SESSION['msgClass']="badge-danger";
    }
    header('Location: product_sales.php');
    exit();
}

if (isset($_POST['del_data'])) {
    $id = intval($_POST['id']);
    if(mysqli_query($conn, "DELETE FROM sales WHERE id=$id")) {
        $_SESSION['msg'] = "Record deleted successfully"; $_SESSION['msgClass']="badge-success";
    } else {
        $_SESSION['msg'] = "Error deleting data"; $_SESSION['msgClass']="badge-danger";
    }
    header('Location: product_sales.php');
    exit();
}

render_admin_header('Product Sales Report');
?>

<style>
    /* Modal Styles - Fix for "Useless empty details" issue */
    .modal-overlay { 
        display: none; 
        position: fixed; 
        top: 0; left: 0; width: 100%; height: 100%; 
        background: rgba(15, 23, 42, 0.6); 
        backdrop-filter: blur(4px); 
        z-index: 9999; 
        justify-content: center; 
        align-items: center; 
    }
    .modal-content-custom { 
        background: white; 
        border-radius: 1.25rem; 
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); 
        max-height: 90vh; 
        overflow-y: auto; 
    }

    .sales-form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .date-filter { background: #fff; padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border-color); margin-bottom: 2rem; display: flex; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
    .filter-item { flex: 1; min-width: 200px; }
    .filter-item label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted); }
    .filter-item input { width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; }
    
    .section-title { font-size: 0.75rem; font-weight: 800; color: #6366f1; text-transform: uppercase; letter-spacing: 0.05em; margin: 1.5rem 0 1rem 0; padding-bottom: 0.5rem; border-bottom: 2px solid #eef2ff; display: block; }
    .section-title:first-child { margin-top: 0; }

    .badge-summary { padding: 0.4rem 0.8rem; border-radius: 2rem; font-weight: 700; font-size: 0.85rem; display: inline-flex; align-items: center; gap: 0.4rem; }
    .mt-badge { background: #eef2ff; color: #4f46e5; border: 1px solid #c7d2fe; }
    .cake-badge { background: #fff1f2; color: #e11d48; border: 1px solid #fecdd3; }
    
    .eye-details-btn { 
        cursor: pointer; 
        color: var(--text-muted); 
        transition: all 0.2s; 
        display: inline-flex; 
        padding: 0.25rem; 
        border-radius: 0.4rem;
        margin-left: 0.5rem;
    }
    .eye-details-btn:hover { color: var(--primary-color); background: #eef2ff; }

    .quick-view-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.5rem; }
    .quick-view-item { display: flex; justify-content: space-between; border-bottom: 1px dashed #e2e8f0; padding-bottom: 0.25rem; font-size: 0.9rem; }
    .quick-view-item .qty { font-weight: 800; color: #1e293b; }
</style>

<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>

<?php 
if (isset($_SESSION['msg'])): 
    $msg = $_SESSION['msg'];
    $msgClass = $_SESSION['msgClass'];
    unset($_SESSION['msg']);
    unset($_SESSION['msgClass']);
?>
<div class="card" style="padding: 1rem; border-left: 4px solid <?php echo strpos($msgClass, 'success') !== false ? 'var(--success-color)' : 'var(--danger-color)'; ?>; margin-bottom: 1.5rem;">
    <div style="display: flex; align-items: center; gap: 0.75rem;">
        <i data-lucide="<?php echo strpos($msgClass, 'success') !== false ? 'check-circle' : 'alert-circle'; ?>" 
           style="color: <?php echo strpos($msgClass, 'success') !== false ? 'var(--success-color)' : 'var(--danger-color)'; ?>;"></i>
        <span style="font-weight: 500;"><?php echo $msg; ?></span>
    </div>
</div>
<?php endif; ?>

<div class="date-filter">
    <div class="filter-item">
        <label>From Date</label>
        <input type="text" id="From" placeholder="DD/MM/YYYY">
    </div>
    <div class="filter-item">
        <label>To Date</label>
        <input type="text" id="to" placeholder="DD/MM/YYYY">
    </div>
    <button id="range" class="btn btn-primary" style="height: 42px; display: flex; align-items: center; gap: 0.5rem;">
        <i data-lucide="search" style="width: 18px;"></i> Filter Sales
    </button>
    <button class="btn" style="height: 42px; background: #dcfce7; color: #15803d; display: flex; align-items: center; gap: 0.5rem;" onclick="$('#modalInsert').fadeIn().css('display', 'flex')">
        <i data-lucide="plus" style="width: 18px;"></i> Insert Sales
    </button>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.125rem;">Daily Sales Records</h3>
        <a href="product_chart.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="bar-chart-2" style="width: 18px;"></i> Graphical Report
        </a>
    </div>
    
    <div class="table-container">
        <table id="example" class="modern-table" style="font-size: 0.9rem;">
            <thead>
                <tr>
                    <th style="width: 60px;">No#</th>
                    <th style="width: 180px;">Date/Time</th>
                    <th>Milk Tea Sales</th>
                    <th>Cake Sales</th>
                    <th style="width: 120px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM sales ORDER BY id DESC");
                $i = 1;
                while($row = mysqli_fetch_assoc($result)):
                    $total_mt = 0; $mt_details = [];
                    foreach($milktea_fields as $key=>$label) {
                        $total_mt += $row[$key]; $mt_details[$label] = $row[$key];
                    }
                    $total_cakes = 0; $cake_details = [];
                    foreach($cake_fields as $key=>$label) {
                        $total_cakes += $row[$key]; $cake_details[$label] = $row[$key];
                    }
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td style="white-space: nowrap; font-weight: 600;"><?php echo date('d/m/Y H:i', strtotime($row['time'])); ?></td>
                    <td>
                        <div class="badge-summary mt-badge">
                            <i data-lucide="beaker" style="width: 14px;"></i> <?php echo $total_mt; ?> ly
                        </div>
                        <span class="eye-details-btn show-details" data-json='<?php echo json_encode(["title"=>"Chi tiết Trà sữa", "items"=>$mt_details]); ?>' title="Xem chi tiết">
                            <i data-lucide="eye" style="width: 16px;"></i>
                        </span>
                    </td>
                    <td>
                        <div class="badge-summary cake-badge">
                            <i data-lucide="cake" style="width: 14px;"></i> <?php echo $total_cakes; ?> bánh
                        </div>
                        <span class="eye-details-btn show-details" data-json='<?php echo json_encode(["title"=>"Chi tiết Bánh", "items"=>$cake_details]); ?>' title="Xem chi tiết">
                            <i data-lucide="eye" style="width: 16px;"></i>
                        </span>
                    </td>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="product_sales.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-primary" style="padding: 0.4rem;" title="Chỉnh sửa">
                                <i data-lucide="edit-3" style="width: 16px;"></i>
                            </a>
                            <form action="" method="POST" onsubmit="return confirm('Delete record?');">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="del_data" class="btn" style="padding: 0.4rem; background: var(--danger-color); color: #fff;" title="Xóa">
                                    <i data-lucide="trash-2" style="width: 16px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal xem chi tiết nhanh -->
<div id="modalDetails" class="modal-overlay">
    <div class="modal-content-custom" style="width: 500px; padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; border-bottom: 2px solid #f1f5f9; padding-bottom: 1rem;">
            <h3 id="detailsTitle" style="font-size: 1.25rem; font-weight: 800; color: var(--text-main);">Chi tiết</h3>
            <button class="btn" style="background: #f1f5f9; padding: 0.4rem;" onclick="$('#modalDetails').fadeOut()"><i data-lucide="x" style="width: 20px;"></i></button>
        </div>
        <div id="detailsContent" class="quick-view-grid">
            <!-- Nội dung sẽ được điền bằng JS -->
        </div>
    </div>
</div>

<!-- Insert Modal -->
<div id="modalInsert" class="modal-overlay">
    <div class="modal-content-custom" style="width: 850px; padding: 2.5rem;">
        <h3 style="margin-bottom: 1.5rem;">Insert Product Sales</h3>
        <form method="POST" action="">
            <div class="filter-item" style="margin-bottom: 2rem; max-width: 300px;">
                <label style="color: #6366f1; font-weight: 800;">Select Date</label>
                <div style="position: relative;">
                    <i data-lucide="calendar" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); width: 18px; color: var(--text-muted);"></i>
                    <input type="text" name="sale_time" class="datepicker-input" value="<?php echo date('d/m/Y'); ?>" required
                           style="width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.8rem; border: 2px solid #eef2ff; border-radius: 0.75rem; font-family: inherit; font-weight: 600; outline: none; background: white;">
                </div>
            </div>

            <span class="section-title">1. Milk Tea Sales</span>
            <div class="sales-form-grid">
                <?php foreach($milktea_fields as $id=>$label): ?>
                <div class="filter-item">
                    <label><?php echo $label; ?></label>
                    <input type="number" name="<?php echo $id; ?>" value="0" required>
                </div>
                <?php endforeach; ?>
            </div>

            <span class="section-title">2. Cake Sales</span>
            <div class="sales-form-grid">
                <?php foreach($cake_fields as $id=>$label): ?>
                <div class="filter-item">
                    <label><?php echo $label; ?></label>
                    <input type="number" name="<?php echo $id; ?>" value="0" required>
                </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn" onclick="$('#modalInsert').fadeOut()" style="background: #f1f5f9;">Cancel</button>
                <button type="submit" name="submit" class="btn btn-primary">Save Sales</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<?php if (isset($_GET['edit_id'])): 
    $edit_id = intval($_GET['edit_id']);
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM sales WHERE id=$edit_id"));
    if ($edit_data):
?>
<div id="modalEdit" class="modal-overlay" style="display: flex;">
    <div class="modal-content-custom" style="width: 850px; padding: 2.5rem;">
        <h3 style="margin-bottom: 1.5rem;">Update Sales Record</h3>
        <form method="POST" action="product_sales.php">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            
            <div class="filter-item" style="margin-bottom: 2rem; max-width: 300px;">
                <label style="color: #6366f1; font-weight: 800;">Select Date</label>
                <div style="position: relative;">
                    <i data-lucide="calendar" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); width: 18px; color: var(--text-muted);"></i>
                    <input type="text" name="sale_time" class="datepicker-input" value="<?php echo date('d/m/Y', strtotime($edit_data['time'])); ?>" required
                           style="width: 100%; padding: 0.75rem 0.75rem 0.75rem 2.8rem; border: 2px solid #eef2ff; border-radius: 0.75rem; font-family: inherit; font-weight: 600; outline: none; background: white;">
                </div>
            </div>

            <span class="section-title">1. Milk Tea Sales</span>
            <div class="sales-form-grid">
                <?php foreach($milktea_fields as $id=>$label): ?>
                <div class="filter-item">
                    <label><?php echo $label; ?></label>
                    <input type="number" name="<?php echo $id; ?>" value="<?php echo $edit_data[$id]; ?>" required>
                </div>
                <?php endforeach; ?>
            </div>

            <span class="section-title">2. Cake Sales</span>
            <div class="sales-form-grid">
                <?php foreach($cake_fields as $id=>$label): ?>
                <div class="filter-item">
                    <label><?php echo $label; ?></label>
                    <input type="number" name="<?php echo $id; ?>" value="<?php echo $edit_data[$id]; ?>" required>
                </div>
                <?php endforeach; ?>
            </div>

            <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn" onclick="window.location.href='product_sales.php'" style="background: #f1f5f9;">Cancel</button>
                <button type="submit" name="submit1" class="btn btn-primary">Update Record</button>
            </div>
        </form>
    </div>
</div>
<?php endif; endif; ?>

<script>
    $(document).ready(function() {
        if($.fn.DataTable) {
            $('#example').DataTable({ "order": [[ 0, "desc" ]] });
        }
        
        $(".datepicker-input, #From, #to").datepicker({ 
            dateFormat: 'dd/mm/yy',
            changeMonth: true,
            changeYear: true
        });
        
        // Xử lý xem chi tiết
        $(document).on('click', '.show-details', function() {
            var data = $(this).data('json');
            $('#detailsTitle').text(data.title);
            var html = '';
            for (var label in data.items) {
                html += '<div class="quick-view-item"><span>' + label + '</span><span class="qty">' + data.items[label] + '</span></div>';
            }
            $('#detailsContent').html(html);
            $('#modalDetails').fadeIn().css('display', 'flex');
            lucide.createIcons();
        });

        $('#range').click(function(){
            var From = $('#From').val();
            var to = $('#to').val();
            if(From != '' && to != '') {
                $.ajax({
                    url:"product_range.php",
                    method:"POST",
                    data:{From:From, to:to},
                    success:function(data) {
                        $('#example tbody').html(data);
                        if(typeof lucide !== 'undefined') lucide.createIcons();
                    }
                });
            } else { alert("Please select date range"); }
        });

        // Đóng modal khi nhấn ra ngoài
        $(window).click(function(event) {
            if ($(event.target).hasClass('modal-overlay')) {
                $('.modal-overlay').fadeOut();
            }
        });
    });
</script>

<?php render_admin_footer(); ?>
