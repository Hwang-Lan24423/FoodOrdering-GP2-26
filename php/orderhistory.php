<?php
include("session.php");
require_once __DIR__ . '/../config/database.php';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử đơn hàng - Food Ordering System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Frameworks & Icons -->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="../assets/css/bot.css">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        .container {
            max-width: 800px;
        }
        .navbar {
            background-color: #1e293b !important;
            padding: 1rem 0;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark">
  <div class="container">
    <a class="navbar-brand font-weight-bold" href="orderhistory.php">Food Ordering</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="menu_milktea.php">Milk Tea</a></li>
            <li class="nav-item"><a class="nav-link" href="menu_cakes.php">Cakes</a></li>
            <li class="nav-item">
                <a class="nav-link" href="cart.php">Cart <span id="cart-item" class="badge badge-danger"></span></a>
            </li>
            <li class="nav-item"><a class="nav-link active" href="orderhistory.php">History</a></li>
            <li class="nav-item"><a class="nav-link" href="profile.php">Profile</a></li>
            <li class="nav-item">
                <a href="index.php?logout=1" onclick="return confirm('Are you sure?');" class="nav-link">Logout</a>   
            </li>
        </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
    <div class="text-center mb-5">
        <h2 style="font-weight: 800; color: #1e293b; letter-spacing: -0.025em;">Lịch sử đơn hàng</h2>
        <p style="color: #64748b;">Xem lại tất cả các đơn hàng bạn đã đặt thành công.</p>
    </div>

    <form method="post" action="orderhistory.php" class="search-container">
        <i data-lucide="search" style="width: 20px; height: 20px; color: #94a3b8;"></i>
        <input type="text" name="products" class="search-input" placeholder="Tìm kiếm theo đơn hàng..." value="<?= htmlspecialchars($_POST['products'] ?? '') ?>">
        <button type="submit" name="searchBtn" class="btn-indigo">Tìm kiếm</button>
    </form>

    <?php
    $puserid = $_SESSION['id'];
    if(isset($_POST['searchBtn'])) {
        $products = mysqli_real_escape_string($conn, $_POST['products']);
        $sql = "SELECT * FROM orders WHERE products LIKE '%$products%' AND userid=$puserid ORDER BY id DESC";
    } else {
        $sql = "SELECT * FROM orders WHERE userid=$puserid ORDER BY id DESC";
    }
    
    $result = mysqli_query($conn, $sql);
    
    if(mysqli_num_rows($result) > 0) {
        while($row = mysqli_fetch_array($result)) {
            $statusClass = 'status-pending';
            $status_lower = strtolower($row['order_status']);
            if($status_lower == 'delivered') $statusClass = 'status-delivered';
            if($status_lower == 'cancelled') $statusClass = 'status-cancelled';
            ?>
            <div class="order-card">
                <div class="order-card-header">
                    <div class="d-flex align-items-center" style="gap: 12px;">
                        <div style="background: #f1f5f9; padding: 10px; border-radius: 12px;">
                          <i data-lucide="package" style="width: 20px; height: 20px; color: #6366f1;"></i>
                        </div>
                        <div>
                          <span style="font-weight: 700; color: #1e293b; display: block; line-height: 1.2;">Đơn hàng</span>
                          <span class="order-id-chip">#<?= $row['id'] ?></span>
                        </div>
                    </div>
                    <span class="status-badge <?= $statusClass ?>"><?= $row['order_status'] ?></span>
                </div>
                
                <div class="order-info-row">
                    <div class="order-info-item" style="flex-basis: 100%;">
                        <span class="order-info-label">Chi tiết món ăn</span>
                        <span class="order-info-value" style="font-size: 1.1rem; color: #334155; font-weight: 600;"><?= $row['products'] ?></span>
                        <?php if(!empty($row['note'])): ?>
                            <div style="margin-top: 8px; font-size: 0.85rem; color: #e11d48; font-style: italic;">
                                <strong>Ghi chú:</strong> <?= htmlspecialchars($row['note']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="order-info-row">
                    <div class="order-info-item">
                        <span class="order-info-label">Ngày đặt</span>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <i data-lucide="calendar" style="width: 14px; height: 14px; color: #94a3b8;"></i>
                            <span class="order-info-value"><?= date('d/m/Y H:i', strtotime($row['order_timestamp'])) ?></span>
                        </div>
                    </div>
                    <div class="order-info-item">
                        <span class="order-info-label">Tổng tiền</span>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <i data-lucide="banknote" style="width: 14px; height: 14px; color: #6366f1;"></i>
                            <span class="order-info-value" style="color: #6366f1; font-weight: 700; font-size: 1.2rem;">
                                <?= number_format($row['amount_paid'], 0, ',', '.') ?>₫
                            </span>
                        </div>
                    </div>
                    <?php if(!empty($row['deliver_timestamp']) && $row['deliver_timestamp'] != '0000-00-00 00:00:00'): ?>
                    <div class="order-info-item">
                        <span class="order-info-label">Hoàn thành lúc</span>
                        <div class="d-flex align-items-center" style="gap: 6px;">
                            <i data-lucide="check-circle" style="width: 14px; height: 14px; color: #059669;"></i>
                            <span class="order-info-value"><?= date('d/m/Y H:i', strtotime($row['deliver_timestamp'])) ?></span>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <?php
        }
    } else {
        ?>
        <div class="no-orders-state">
            <div style="background: #f1f5f9; width: 80px; height: 80px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <i data-lucide="history" style="width: 40px; height: 40px; color: #cbd5e1;"></i>
            </div>
            <h4 style="color: #475569; font-weight: 700;">Chưa có lịch sử</h4>
            <p style="color: #94a3b8;">Bạn chưa thực hiện bất kỳ đơn hàng nào.</p>
            <a href="menu_milktea.php" class="btn-indigo mt-3 px-5">Đặt món ngay</a>
        </div>
        <?php
    }
    ?>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<script type="text/javascript">
    $(document).ready(function(){
        lucide.createIcons();
        load_cart_item_number();

        function load_cart_item_number(){
            $.ajax({
                url: 'action.php',
                method:'get',
                data: {cartItem:"cart_item"},
                success:function(response){
                    $("#cart-item").html(response);
                }
            });
        }
    });
</script>
</body>
</html>
