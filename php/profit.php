<?php
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

render_admin_header('Revenue Analytics');
?>

<style>
    .date-filter { background: #fff; padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border-color); margin-bottom: 2rem; display: flex; align-items: flex-end; gap: 1rem; flex-wrap: wrap; }
    .filter-item { flex: 1; min-width: 200px; }
    .filter-item label { display: block; font-size: 0.875rem; font-weight: 600; margin-bottom: 0.5rem; color: var(--text-muted); }
    .filter-item input { width: 100%; padding: 0.625rem; border: 1px solid var(--border-color); border-radius: 0.5rem; outline: none; }
</style>

<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.css"/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.js"></script>

<div class="date-filter">
    <div class="filter-item">
        <label>Start Date</label>
        <input type="text" id="From" placeholder="DD/MM/YYYY">
    </div>
    <div class="filter-item">
        <label>End Date</label>
        <input type="text" id="to" placeholder="DD/MM/YYYY">
    </div>
    <button id="range" class="btn btn-primary" style="height: 42px; display: flex; align-items: center; gap: 0.5rem;">
        <i data-lucide="search" style="width: 18px;"></i> Search Profit
    </button>
</div>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
        <h3 style="font-size: 1.125rem;">Daily Profit Records</h3>
        <a href="profitchart.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="trending-up" style="width: 18px;"></i> Visual Report
        </a>
    </div>
    
    <div class="table-container">
        <table id="example" class="modern-table">
            <thead>
                <tr>
                    <th>No#</th>
                    <th>Date/Time</th>
                    <th>Revenue (VNĐ)</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT order_timestamp, amount_paid FROM orders WHERE order_status='Delivered' ORDER BY order_timestamp DESC";
                $result = mysqli_query($conn, $sql);
                $i = 1;
                while($row = mysqli_fetch_assoc($result)):
                ?>
                <tr>
                    <td><?php echo $i++; ?></td>
                    <td style="font-weight: 600;"><?php echo date('d/m/Y H:i:s', strtotime($row['order_timestamp'])); ?></td>
                    <td style="font-weight: 700; color: var(--success-color);"><?php echo number_format($row['amount_paid'], 0, ',', '.'); ?> ₫</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).ready(function() {
        if($.fn.DataTable) {
            $('#example').DataTable({ "order": [[ 0, "asc" ]] });
        }
        
        $("#From, #to").datepicker({ dateFormat: 'dd/mm/yy' });
        
        $('#range').click(function(){
            var From = $('#From').val();
            var to = $('#to').val();
            if(From != '' && to != '') {
                $.ajax({
                    url:"profit_filter.php",
                    method:"POST",
                    data:{From:From, to:to},
                    success:function(data) {
                        $('#example tbody').html(data);
                        if(typeof lucide !== 'undefined') lucide.createIcons();
                    }
                });
            } else { alert("Please select date range"); }
        });
    });
</script>

<?php render_admin_footer(); ?>
