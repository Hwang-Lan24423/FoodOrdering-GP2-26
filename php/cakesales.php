<?php 
include("session.php");
require 'config.php';
require 'admin_layout.php';

$msg = '';
$msgClass = '';

$fields = [
    'ChocolateCake' => 'Chocolate Cake',
    'StrawberryCake' => 'Strawberry Cake',
    'OreoCake' => 'Oreo Cake',
    'CaramelCake' => 'Caramel Cake',
    'TiramisuCake' => 'Tiramisu Cake',
    'Cheesecake' => 'Cheesecake',
    'Macarons' => 'Macarons',
    'YamCupcake' => 'Yam Cupcake'
];

if(isset($_POST['submit'])){
    $vals = [];
    foreach(array_keys($fields) as $col) $vals[] = mysqli_real_escape_string($conn, $_POST[$col]);
    $sql = "INSERT INTO cakesales(".implode(', ', array_keys($fields)).") VALUES('".implode("', '", $vals)."')";
    if(mysqli_query($conn, $sql)) {
        $msg = "Data inserted successfully"; $msgClass="badge-success";
    } else {
        $msg = "Error inserting data"; $msgClass="badge-danger";
    }
}

if(isset($_POST['submit1'])){
    $id = intval($_POST['id']);
    $updates = [];
    foreach(array_keys($fields) as $col) $updates[] = "$col='".mysqli_real_escape_string($conn, $_POST[$col])."'";
    $sql = "UPDATE cakesales SET ".implode(', ', $updates)." WHERE id=$id";
    if(mysqli_query($conn, $sql)) {
        $msg = "Data updated successfully"; $msgClass="badge-success";
    } else {
        $msg = "Error updating data"; $msgClass="badge-danger";
    }
}

if (isset($_POST['del_data'])) {
    $id = intval($_POST['id']);
    if(mysqli_query($conn, "DELETE FROM cakesales WHERE id=$id")) {
        $msg = "Data deleted successfully"; $msgClass="badge-success";
    } else {
        $msg = "Error deleting data"; $msgClass="badge-danger";
    }
}

render_admin_header('Cake Sales');
?>

<style>
    .sales-form-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; }
    .date-filter { background: #fff; padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border-color); margin-bottom: 2rem; display: flex; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
    .filter-item { flex: 1; min-width: 200px; }
    .filter-item label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted); }
    .filter-item input { width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; }
</style>

<?php if ($msg): ?>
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
        <input type="text" id="From" placeholder="YYYY-MM-DD">
    </div>
    <div class="filter-item">
        <label>To Date</label>
        <input type="text" id="to" placeholder="YYYY-MM-DD">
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
        <h3 style="font-size: 1.125rem;">Cake Sales Records</h3>
        <a href="cakechart.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="bar-chart-2" style="width: 18px;"></i> Graphical Report
        </a>
    </div>
    
    <div class="table-container">
        <table id="example" class="modern-table">
            <thead>
                <tr>
                    <th>No#</th>
                    <th>Date/Time</th>
                    <?php foreach($fields as $label): ?>
                    <th><?php echo substr($label, 0, 3); ?></th>
                    <?php endforeach; ?>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM cakesales ORDER BY id DESC");
                $i = 1;
                while($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td style="font-size: 0.8rem;"><?php echo $row['time']; ?></td>
                    <?php foreach(array_keys($fields) as $key): ?>
                    <td><?php echo $row[$key]; ?></td>
                    <?php endforeach; ?>
                    <td>
                        <div style="display: flex; gap: 0.5rem;">
                            <a href="cakesales.php?edit_id=<?php echo $row['id']; ?>" class="btn btn-primary" style="padding: 0.25rem 0.5rem;">
                                <i data-lucide="edit-3" style="width: 14px;"></i>
                            </a>
                            <form action="" method="POST" onsubmit="return confirm('Delete record?');">
                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                <button type="submit" name="del_data" class="btn" style="padding: 0.25rem 0.5rem; background: var(--danger-color); color: #fff;">
                                    <i data-lucide="trash-2" style="width: 14px;"></i>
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

<!-- Insert Modal -->
<div id="modalInsert" class="modal-overlay">
    <div class="modal-content-custom" style="width: 800px;">
        <div class="modal-close" onclick="$('#modalInsert').fadeOut()">
            <i data-lucide="x"></i>
        </div>
        <h3 style="margin-bottom: 2rem;">Insert Cake Sales</h3>
        <form method="POST" action="">
            <div class="sales-form-grid">
                <?php foreach($fields as $id=>$label): ?>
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
    $edit_data = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM cakesales WHERE id=$edit_id"));
    if ($edit_data):
?>
<div id="modalEdit" class="modal-overlay" style="display: flex;">
    <div class="modal-content-custom" style="width: 800px;">
        <div class="modal-close" onclick="window.location.href='cakesales.php'">
            <i data-lucide="x"></i>
        </div>
        <h3 style="margin-bottom: 2rem;">Update Cake Sales Record (#<?php echo $edit_id; ?>)</h3>
        <form method="POST" action="cakesales.php">
            <input type="hidden" name="id" value="<?php echo $edit_id; ?>">
            <div class="sales-form-grid">
                <?php foreach($fields as $id=>$label): ?>
                <div class="filter-item">
                    <label><?php echo $label; ?></label>
                    <input type="number" name="<?php echo $id; ?>" value="<?php echo $edit_data[$id]; ?>" required>
                </div>
                <?php endforeach; ?>
            </div>
            <div style="margin-top: 2.5rem; display: flex; justify-content: flex-end; gap: 1rem;">
                <button type="button" class="btn" onclick="window.location.href='cakesales.php'" style="background: #f1f5f9;">Cancel</button>
                <button type="submit" name="submit1" class="btn btn-primary">Update Record</button>
            </div>
        </form>
    </div>
</div>
<?php endif; endif; ?>

<script>
    $(document).ready(function() {
        $('#example').DataTable({ "order": [[ 0, "desc" ]] });
        $("#From, #to").datepicker({ dateFormat: 'yy-mm-dd' });
        
        $('#range').click(function(){
            var From = $('#From').val();
            var to = $('#to').val();
            if(From != '' && to != '') {
                $.ajax({
                    url:"range2.php",
                    method:"POST",
                    data:{From:From, to:to},
                    success:function(data) {
                        $('#example tbody').html(data);
                        lucide.createIcons();
                    }
                });
            } else { alert("Please select date range"); }
        });
    });
</script>

<?php render_admin_footer(); ?>
