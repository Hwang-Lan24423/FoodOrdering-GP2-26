<?php
include("session.php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

$query = "SELECT order_timestamp, amount_paid FROM orders WHERE order_status = 'Delivered' ORDER BY order_timestamp ASC";
$result = mysqli_query($conn, $query);
$chart_data = '';
while($row = mysqli_fetch_array($result))
{
    $chart_data .= "{ order_timestamp:'".$row["order_timestamp"]."', amount_paid:".$row["amount_paid"]."}, ";
}
$chart_data = substr($chart_data, 0, -2);

render_admin_header('Visual Profit Report');
?>

<style>
    .chart-container {
        background: white;
        padding: 2rem;
        border-radius: 1rem;
        border: 1px solid var(--border-color);
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        margin-top: 1rem;
    }
    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }
    #chart {
        height: 400px;
        width: 100%;
    }
</style>

<!-- Morris.js Dependencies -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
<script src="https://code.jquery.com/jquery-3.4.0.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>

<div class="chart-container">
    <div class="chart-header">
        <h3 style="font-size: 1.125rem; font-weight: 700;">Revenue Trend (VNĐ)</h3>
        <a href="profit.php" class="btn" style="background: #f1f5f9; display: flex; align-items: center; gap: 0.5rem; text-decoration: none; color: var(--text-main);">
            <i data-lucide="arrow-left" style="width: 18px;"></i> Back to Records
        </a>
    </div>
    
    <div id="chart"></div>
    
    <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); color: var(--text-muted); font-size: 0.875rem;">
        <p><i data-lucide="info" style="width: 14px; vertical-align: middle; margin-right: 4px;"></i> Biểu đồ hiển thị tổng số tiền thu được từ các đơn hàng đã giao thành công qua từng thời điểm.</p>
    </div>
</div>

<script>
$(document).ready(function() {
    Morris.Line({
        element : 'chart',
        data:[<?php echo $chart_data; ?>],
        xkey:'order_timestamp',
        ykeys:['amount_paid'],
        labels:['Doanh thu (₫)'],
        lineColors: ['#6366f1'],
        lineWidth: 3,
        pointSize: 4,
        hideHover:'auto',
        parseTime: true,
        resize: true,
        preUnits: '₫',
        goals: [0],
        gridLineColor: '#e2e8f0',
        gridTextColor: '#64748b'
    });
    
    lucide.createIcons();
});
</script>

<?php render_admin_footer(); ?>
