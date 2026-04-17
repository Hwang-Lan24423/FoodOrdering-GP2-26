<?php include("session.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1,shrink-to-fit=no">
    <title>Bake n Take Cart</title>
    <link rel="stylesheet" href="../css/bot.css">
    <style type="text/css">
/* Custom Scrollbar */
::-webkit-scrollbar {
    width: 6px;
}
::-webkit-scrollbar-track {
    background: #f1f5f9;
}
::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

/* Modern Table & Cart Styling */
.cart-card {
    background: #fff;
    border-radius: 1rem;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1);
    border: 1px solid #e2e8f0;
    overflow: hidden;
    margin-bottom: 2rem;
}

.cart-table thead th {
    background-color: #f8fafc;
    color: #64748b;
    font-size: 0.875rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.025em;
    padding: 1rem;
    border-bottom: 1px solid #e2e8f0;
}

.cart-table tbody td {
    padding: 1.25rem 1rem;
    vertical-align: middle;
    color: #1e293b;
    border-bottom: 1px solid #f1f5f9;
}

.cart-img {
    width: 64px !important;
    height: 64px !important;
    object-fit: cover !important;
    border-radius: 0.5rem;
    border: 1px solid #e2e8f0;
}

.cart-qty-input {
    width: 60px !important;
    text-align: center;
    border: 1px solid #e2e8f0;
    border-radius: 0.375rem;
    padding: 0.4rem;
}

.btn-indigo {
    background-color: #6366f1;
    color: white !important;
    border: none;
    border-radius: 0.5rem;
    padding: 0.6rem 1.2rem;
    font-weight: 600;
    transition: all 0.2s;
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-indigo:hover {
    background-color: #4f46e5;
    transform: translateY(-1px);
}

.cart-summary {
    background: #f8fafc;
    padding: 1.5rem;
    border-radius: 1rem;
    border: 1px solid #e2e8f0;
}

.grand-total-text {
    font-size: 1.25rem;
    font-weight: 700;
    color: #1e293b;
}

.grand-total-val {
    font-size: 1.5rem;
    font-weight: 800;
    color: #6366f1;
}
    </style>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ"crossorigin="annonymous">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>
<nav class="navbar navbar-expand-md bg-dark navbar-dark">
  <!-- Brand -->
  <a class="navbar-brand" href="cart.php">Bake n Take Cart</a>

  <!-- Toggler/collapsibe Button -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>

  <!-- Navbar links -->
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="menu_milktea.php">Milk Tea &nbsp;<i class='fas fa-glass-cheers'></i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="menu_cakes.php">Cakes  &nbsp;<i class="fas fa-birthday-cake"></i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="cart.php">Cart &nbsp;<i class="fas fa-shopping-cart"></i> <span id="cart-item" class="badge badge-danger"></span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="orderhistory.php">History &nbsp;<i class="fas fa-book"></i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="profile.php">Profile  &nbsp;<i class="fas fa-user"></i></a>
      </li>
      <li class="nav-item">
      <a href="index.php?logout=1" onclick="return confirm('Are you sure you want to logout?');" class="nav-link">Logout &nbsp;<i class="fas fa-sign-out-alt"></i></a>    
      </li>
    </ul>
  </div>
</nav>


<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div style="display:<?php if(isset($_SESSION['showAlert'])){echo $_SESSION['showAlert'];}else {echo 'none';} unset($_SESSION['showAlert']); ?>" class="alert alert-success alert-dismissible mt-3">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <strong><?php if(isset($_SESSION['message'])){echo $_SESSION['message'];} unset($_SESSION['showAlert']); ?></strong> 
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4 mt-4">
                <h3 class="m-0" style="font-weight: 700; color: #1e293b;">Giỏ hàng của bạn</h3>
                <a href="action.php?clear=all" class="btn btn-outline-danger btn-sm" onclick="return confirm('Bạn có chắc chắn muốn xóa toàn bộ giỏ hàng?');">
                    <i data-lucide="trash-2" style="width: 16px; height: 16px;"></i> Xóa giỏ hàng
                </a>
            </div>

            <div class="cart-card">
                <div class="table-responsive">
                    <table class="table text-center cart-table m-0">
                        <thead>
                            <tr>
                                <th>Sản phẩm</th>
                                <th></th> <!-- Image -->
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Ghi chú</th>
                                <th>Thành tiền</th>
                                <th></th> <!-- Action -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            require_once __DIR__ . '/../config/database.php';
                            $puserid = $_SESSION["id"];
                            $stmt = $conn->prepare("SELECT c.*, p.product_name, p.product_image, p.product_price, p.product_qty FROM cart c JOIN product p ON c.product_id = p.product_id WHERE c.userid=$puserid order by c.id ASC");
                            $stmt->execute();
                            $result = $stmt->get_result();
                            $grand_total = 0;
                            while($row = $result->fetch_assoc()):
                            ?>
                            <tr>
                                <input type="hidden" class="pid" value="<?= $row['product_id']?>">
                                <input type="hidden" class="pprice" value="<?= $row['product_price']?>">
                                
                                <td class="text-left font-weight-bold"><?= $row['product_name']?></td>
                                <td>
                                    <img src="../<?= $row['product_image']?>" class="cart-img" alt="<?= $row['product_name']?>">
                                </td>
                                <td>
                                    <?= number_format($row['product_price'], 0, ',', '.');?>₫
                                </td>
                                <td>
                                    <input type="number" name="qty" class="form-control cart-qty-input itemQty mx-auto" min="1" max="<?= $row['product_qty']?>" value="<?= $row['qty']?>">
                                </td>
                                <td>
                                    <input type="text" class="form-control itemNote mx-auto" value="<?= htmlspecialchars($row['notes']??'')?>" placeholder="Ít đá, không đường..." style="font-size: 0.85rem; max-width: 150px;">
                                </td>
                                <td class="font-weight-bold text-primary">
                                    <?= number_format($row['total_price'], 0, ',', '.');?>₫
                                </td>
                                <td>
                                    <a href="action.php?remove=<?= $row['product_id']?>" class="text-danger" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?');">
                                        <i data-lucide="x" style="width: 20px; height: 20px;"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php $grand_total +=$row['total_price'];?>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <?php if($grand_total > 0): ?>
            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="cart-summary">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <span class="grand-total-text">Tổng tiền thanh toán</span>
                            <span class="grand-total-val"><?= number_format($grand_total, 0, ',', '.');?>₫</span>
                        </div>
                        <div class="d-flex flex-column gap-3">
                            <a href="checkout.php" class="btn-indigo w-100 justify-content-center py-3">
                                <i data-lucide="credit-card" style="width: 20px; height: 20px;"></i> Tiến hành thanh toán
                            </a>
                            <a href="menu_milktea.php" class="btn btn-link text-center mt-2" style="color: #64748b; text-decoration: none;">
                                <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Tiếp tục mua hàng
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="text-center py-5">
                <i data-lucide="shopping-bag" style="width: 64px; height: 64px; color: #cbd5e1; margin-bottom: 1.5rem;"></i>
                <h4 style="color: #64748b;">Giỏ hàng của bạn đang trống</h4>
                <a href="menu_milktea.php" class="btn-indigo mt-3 px-5">Bắt đầu mua sắm ngay</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

    

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script type="text/javascript">

        
        $(document).ready(function(){

            $(".itemQty").on('change', function(){
                var $el = $(this).closest('tr');

                var pid = $el.find(".pid").val();
                var pprice = $el.find(".pprice").val();
                var qty = $el.find(".itemQty").val();
                if(qty<1){
                    alert('No negative quantity allowed!');
                    location.reload(true);
                }
                else {
                $.ajax({
                    url: 'action.php',
                    method: 'post',
                    cache: false,
                    data: {qty:qty,pid:pid,pprice:pprice},
                    success: function(response){
                        if(response.indexOf('error_stock:') !== -1) {
                            var errMsg = response.split('error_stock:')[1];
                            alert(errMsg.trim());
                        }
                        location.reload(true);
                    }
                });
                }
            });

            $(".itemNote").on('change', function(){
                var $el = $(this).closest('tr');
                var pid = $el.find(".pid").val();
                var note = $(this).val();
                
                $.ajax({
                    url: 'action.php',
                    method: 'post',
                    data: {pid:pid, note:note, update_note:1},
                    success: function(response){
                        // Ghi chú đã tự động được lưu
                    }
                });
            });
       
        load_cart_item_number();
        lucide.createIcons();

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
