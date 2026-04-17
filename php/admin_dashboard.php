<?php
include("session(staffadmin).php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

// Fetch Statistics
$total_users_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM users WHERE role = 1");
$total_users = mysqli_fetch_assoc($total_users_res)['count'];

$total_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders");
$total_orders = mysqli_fetch_assoc($total_orders_res)['count'];

$revenue_res = mysqli_query($conn, "SELECT SUM(amount_paid) as total FROM orders");
$total_revenue = mysqli_fetch_assoc($revenue_res)['total'] ?? 0;

$pending_orders_res = mysqli_query($conn, "SELECT COUNT(*) as count FROM orders WHERE order_status = 'Pending'");
$pending_orders = mysqli_fetch_assoc($pending_orders_res)['count'];

// Fetch Recent Orders
$recent_orders_sql = "SELECT id, name, products, note, amount_paid, order_timestamp, order_status FROM orders ORDER BY order_timestamp DESC LIMIT 5";
$recent_orders = mysqli_query($conn, $recent_orders_sql);

// Fetch Chart Data
$chart_query = "SELECT order_timestamp, amount_paid FROM orders WHERE order_status = 'Delivered' ORDER BY order_timestamp ASC";
$chart_result = mysqli_query($conn, $chart_query);
$chart_data = '';
while($crow = mysqli_fetch_array($chart_result)) {
    $chart_data .= "{ period:'".$crow["order_timestamp"]."', revenue:".$crow["amount_paid"]."}, ";
}
$chart_data = substr($chart_data, 0, -2);

render_admin_header('Dashboard Overview');
?>

<!-- Morris.js Dependencies -->
<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.css">
<script src="//cdnjs.cloudflare.com/ajax/libs/raphael/2.1.0/raphael-min.js"></script>
<script src="//cdnjs.cloudflare.com/ajax/libs/morris.js/0.5.1/morris.min.js"></script>

<div class="stat-grid">
    <div class="card stat-card">
        <div class="stat-icon" style="background: #e0f2fe; color: #0369a1;">
            <i data-lucide="users"></i>
        </div>
        <div class="stat-info">
            <div class="label">Total Customers</div>
            <div class="value"><?php echo number_format($total_users); ?></div>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon" style="background: #fef9c3; color: #a16207;">
            <i data-lucide="shopping-cart"></i>
        </div>
        <div class="stat-info">
            <div class="label">Total Orders</div>
            <div class="value"><?php echo number_format($total_orders); ?></div>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon" style="background: #dcfce7; color: #15803d;">
            <i data-lucide="dollar-sign"></i>
        </div>
        <div class="stat-info">
            <div class="label">Total Revenue</div>
            <div class="value"><?php echo number_format($total_revenue, 0, ',', '.'); ?> ₫</div>
        </div>
    </div>
    
    <div class="card stat-card">
        <div class="stat-icon" style="background: #fee2e2; color: #b91c1c;">
            <i data-lucide="clock"></i>
        </div>
        <div class="stat-info">
            <div class="label">Pending Orders</div>
            <div class="value"><?php echo number_format($pending_orders); ?></div>
        </div>
    </div>
</div>

<div style="margin-bottom: 1.5rem;">
    <!-- Quick Actions -->
    <div class="card">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.125rem;">Quick Actions</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem;">
            <a href="admin_menu.php" class="btn btn-primary" style="text-align: center; text-decoration: none; display: block; padding: 0.75rem;">Add New Product</a>
            <a href="admin_inventory.php" class="btn" style="text-align: center; text-decoration: none; display: block; border: 1px solid var(--border-color); padding: 0.75rem;">Update Inventory</a>
            <a href="profit.php" class="btn" style="text-align: center; text-decoration: none; display: block; background: #f1f5f9; color: var(--text-main); padding: 0.75rem;">View Profit Reports</a>
        </div>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h3 style="margin-bottom: 1.5rem; font-size: 1.125rem;">Revenue Trend (VNĐ)</h3>
    <div id="revenue-chart" style="height: 300px;"></div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h3 style="margin-bottom: 1.25rem; font-size: 1.125rem;">Recent Orders</h3>
    <div class="table-container">
        <table class="modern-table">
            <thead>
                <tr>
                    <th>Order ID</th>
                    <th>Customer</th>
                    <th>Products</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Note</th>
                </tr>
            </thead>
            <tbody>
                <?php while($order = mysqli_fetch_assoc($recent_orders)): ?>
                <tr>
                    <td>#<?php echo $order['id']; ?></td>
                    <td><?php echo $order['name']; ?></td>
                    <td style="max-width: 250px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        <?php echo $order['products']; ?>
                    </td>
                    <td><?php echo number_format($order['amount_paid'], 0, ',', '.'); ?> ₫</td>
                    <td>
                        <?php 
                        $status = $order['order_status'];
                        $badgeClass = 'badge-info';
                        if($status == 'Delivered') $badgeClass = 'badge-success';
                        if($status == 'Cancelled') $badgeClass = 'badge-danger';
                        ?>
                        <span class="badge <?php echo $badgeClass; ?>"><?php echo $status; ?></span>
                    </td>
                    <td><?php echo date('M d, Y', strtotime($order['order_timestamp'])); ?></td>
                    <td style="font-size: 0.85rem; color: #e11d48; font-style: italic; min-width: 150px; word-wrap: break-word;">
                        <?php echo !empty($order['note']) ? nl2br(htmlspecialchars($order['note'])) : '-'; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>



<script>
$(document).ready(function() {
    if ("<?php echo $chart_data; ?>" !== "") {
        Morris.Line({
            element : 'revenue-chart',
            data:[<?php echo $chart_data; ?>],
            xkey:'period',
            ykeys:['revenue'],
            labels:['Doanh thu (₫)'],
            lineColors: ['#6366f1'],
            lineWidth: 3,
            pointSize: 4,
            hideHover:'auto',
            parseTime: true,
            resize: true,
            preUnits: '₫',
            gridLineColor: '#e2e8f0',
            gridTextColor: '#64748b'
        });
    }
});
</script>

<?php render_admin_footer(); ?>
