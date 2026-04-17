<?php
include("session(staffadmin).php");
require_once __DIR__ . '/../config/database.php';
require 'admin_layout.php';

// Fetch Statistics for Orders
$status_counts = [
    'Pending' => 0, 'Received' => 0, 'Preparing' => 0, 
    'Shipped' => 0, 'Delivered' => 0, 'Cancelled' => 0, 'Total' => 0
];
$count_query = mysqli_query($conn, "SELECT order_status, COUNT(*) as c FROM orders GROUP BY order_status");
if ($count_query) {
    while($row_c = mysqli_fetch_assoc($count_query)) {
        $stat = empty($row_c['order_status']) ? 'Pending' : $row_c['order_status'];
        if (isset($status_counts[$stat])) {
            $status_counts[$stat] += $row_c['c'];
        }
        $status_counts['Total'] += $row_c['c'];
    }
}
$active_filter = $_GET['status'] ?? 'All';

render_admin_header('Order Management');
?>

<style>
    .status-tab {
        padding: 0.5rem 1.25rem;
        background: #f1f5f9;
        color: #64748b;
        border-radius: 999px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid transparent;
        display: inline-flex;
        align-items: center;
    }
    .status-tab:hover { background: #e2e8f0; color: #1e293b; text-decoration: none; }
    .status-tab.active { background: #eef2ff; color: #6366f1; border-color: #c7d2fe; }

    .order-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        position: relative;
    }
    .order-header {
        display: flex;
        justify-content: space-between;
        padding-bottom: 1rem;
        border-bottom: 1px dashed #e2e8f0;
        margin-bottom: 1rem;
    }
    .order-id { font-weight: 800; color: #6366f1; background: #eef2ff; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.85rem; }
    
    .order-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; }
    .info-label { font-size: 0.75rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; display: block; margin-bottom: 4px; }
    .info-value { font-weight: 600; color: #1e293b; font-size: 0.95rem; }
    
    .products-list { background: #f8fafc; padding: 1rem; border-radius: 0.75rem; margin-top: 0.5rem; font-size: 0.9rem; }
    .note-box { background: #fff1f2; color: #e11d48; padding: 0.75rem; border-radius: 0.75rem; border: 1px dashed #fda4af; margin-top: 0.75rem; font-style: italic; font-size: 0.85rem; }
    
    .status-select {
        width: 100%;
        padding: 0.6rem;
        border-radius: 0.5rem;
        border: 1px solid #c7d2fe;
        font-weight: 600;
        color: #6366f1;
        cursor: pointer;
    }
    .btn-cancel {
        color: #ef4444;
        background: #fee2e2;
        padding: 0.4rem 0.8rem;
        border-radius: 0.5rem;
        font-size: 0.8rem;
        font-weight: 700;
        text-decoration: none;
    }
</style>

<div class="card" style="margin-bottom: 2rem;">
    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
        <a href="admin_orders.php?status=All" class="status-tab <?= $active_filter=='All' ? 'active' : '' ?>">All (<?= $status_counts['Total'] ?>)</a>
        <a href="admin_orders.php?status=Pending" class="status-tab <?= $active_filter=='Pending' ? 'active' : '' ?>">Pending (<?= $status_counts['Pending'] ?>)</a>
        <a href="admin_orders.php?status=Received" class="status-tab <?= $active_filter=='Received' ? 'active' : '' ?>">Received</a>
        <a href="admin_orders.php?status=Preparing" class="status-tab <?= $active_filter=='Preparing' ? 'active' : '' ?>">Preparing</a>
        <a href="admin_orders.php?status=Shipped" class="status-tab <?= $active_filter=='Shipped' ? 'active' : '' ?>">Shipped</a>
        <a href="admin_orders.php?status=Delivered" class="status-tab <?= $active_filter=='Delivered' ? 'active' : '' ?>">Delivered</a>
        <a href="admin_orders.php?status=Cancelled" class="status-tab <?= $active_filter=='Cancelled' ? 'active' : '' ?>">Cancelled</a>
    </div>
</div>

<div id="orders-list">
    <?php
    $status_filter = "";
    if ($active_filter !== 'All') {
        $status_filter = "WHERE order_status = '" . mysqli_real_escape_string($conn, $active_filter) . "'";
    }
    $sql = "SELECT * FROM orders $status_filter ORDER BY order_timestamp DESC";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_assoc($result)) {
            $current_status = $row['order_status'];
            ?>
            <div class="order-card" id="order-<?= $row['id'] ?>">
                <div class="order-header">
                    <span class="order-id">#<?= $row['id'] ?></span>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        <span class="info-label" style="margin: 0;">Payment: <?= strtoupper($row['pmode']) ?></span>
                        <?php if($current_status != 'Cancelled' && $current_status != 'Delivered'): ?>
                            <a href="update_order_status.php?id=<?= $row['id'] ?>&action=cancel" class="btn-cancel" onclick="return confirm('Hủy đơn hàng này?')">Cancel</a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="order-grid">
                    <div>
                        <span class="info-label">Customer</span>
                        <div class="info-value"><?= htmlspecialchars($row['name']) ?></div>
                        <div style="font-size: 0.8rem; color: #64748b; margin-top: 4px;">
                            <?= htmlspecialchars($row['phone']) ?><br>
                            <?= htmlspecialchars($row['address']) ?>
                        </div>
                    </div>

                    <div>
                        <span class="info-label">Products</span>
                        <div class="products-list">
                            <div style="font-weight: 600;"><?= nl2br(htmlspecialchars($row['products'])) ?></div>
                            <?php if(!empty($row['note'])): ?>
                                <div class="note-box">
                                    <i data-lucide="info" style="width: 14px; height: 14px; vertical-align: text-bottom; margin-right: 4px;"></i>
                                    Note: <?= nl2br(htmlspecialchars($row['note'])) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div>
                        <span class="info-label">Order Info</span>
                        <div class="info-value" style="color: #6366f1; font-size: 1.1rem;"><?= number_format($row['amount_paid'], 0, ',', '.') ?>₫</div>
                        <div style="font-size: 0.8rem; color: #64748b; margin-top: 4px;">
                            Ordered: <?= date('H:i d/m/Y', strtotime($row['order_timestamp'])) ?>
                        </div>

                        <div style="margin-top: 1.5rem;">
                            <span class="info-label">Status</span>
                            <?php if($current_status == 'Cancelled'): ?>
                                <span class="badge badge-danger">CANCELLED</span>
                            <?php else: ?>
                                <select class="status-select ajax-status-select" data-id="<?= $row['id'] ?>" <?= ($current_status == 'Delivered') ? 'disabled style="background: #f0fdf4; color: #16a34a; border-color: #b7f6d9;"' : '' ?>>
                                    <option value="Pending" <?= $current_status=='Pending' ? 'selected' : '' ?>>🕒 Pending</option>
                                    <option value="Received" <?= $current_status=='Received' ? 'selected' : '' ?>>✔️ Received</option>
                                    <option value="Preparing" <?= $current_status=='Preparing' ? 'selected' : '' ?>>🔥 Preparing</option>
                                    <option value="Shipped" <?= $current_status=='Shipped' ? 'selected' : '' ?>>🚚 Shipped</option>
                                    <option value="Delivered" <?= $current_status=='Delivered' ? 'selected' : '' ?>>🎉 Delivered</option>
                                </select>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
    } else {
        echo "<div class='card' style='text-align: center; color: #94a3b8; padding: 3rem;'>No orders found.</div>";
    }
    ?>
</div>

<div id="toast-notify" style="position: fixed; bottom: 2rem; right: 2rem; background: #22c55e; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; font-weight: 600; box-shadow: 0 4px 12px rgba(0,0,0,0.15); transform: translateY(150%); transition: transform 0.3s; z-index: 9999; display: flex; align-items: center; gap: 0.5rem;">
    <i data-lucide="check-circle" style="width: 18px;"></i> <span>Updated order status successfully!</span>
</div>

<script>
document.querySelectorAll('.ajax-status-select').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = this.getAttribute('data-id');
        const newStatus = this.value;
        const selectEl = this;
        
        selectEl.disabled = true;

        fetch('update_order_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id=${orderId}&status_val=${newStatus}`
        })
        .then(res => res.json())
        .then(data => {
            selectEl.disabled = (data.new_status === 'Delivered');
            if(data.status === 'success') {
                if(data.new_status === 'Delivered') {
                    selectEl.style.background = '#f0fdf4';
                    selectEl.style.color = '#16a34a';
                    selectEl.style.borderColor = '#b7f6d9';
                }
                
                const toast = document.getElementById('toast-notify');
                toast.style.transform = 'translateY(0)';
                setTimeout(() => { toast.style.transform = 'translateY(150%)'; }, 3000);
            } else {
                alert('Error: ' + data.message);
                selectEl.disabled = false;
            }
        })
        .catch(err => {
            selectEl.disabled = false;
            console.error(err);
        });
    });
});
</script>

<?php render_admin_footer(); ?>
