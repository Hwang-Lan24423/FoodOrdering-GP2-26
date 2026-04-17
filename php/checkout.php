<?php
    session_start();
    require_once __DIR__ . '/../config/database.php';

    $grand_total = 0;
    $allItems = '';
    $items = array(); 
    $puserid = $_SESSION["id"];

    $sql = "SELECT p.product_name, c.qty, c.notes, c.total_price FROM cart c JOIN product p ON c.product_id = p.product_id WHERE c.userid=$puserid";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $product_items = array();
    $note_items = array();
    
    while($row = $result->fetch_assoc()){
        $grand_total += $row['total_price'];
        
        // Chuỗi sản phẩm sạch (Tên + Số lượng)
        $product_items[] = $row['product_name'] . '(' . $row['qty'] . ')';
        
        // Chuỗi ghi chú (Tên + Note)
        if (!empty($row['notes'])) {
            $note_items[] = $row['product_name'] . ': ' . $row['notes'];
        }
    }
    
    $allItems = implode(", ", $product_items);  
    $allNotes = implode("; ", $note_items);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1,shrink-to-fit=no">
    <title>Checkout</title>
    <link rel="stylesheet" href="../assets/css/bot.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-md bg-dark navbar-dark">
  <!-- Brand -->
  <a class="navbar-brand" href="checkout.php">Bake n Take Checkout</a>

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
        <a class="nav-link active" href="checkout.php">Checkout &nbsp;<i class="fa fa-credit-card"></i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="cart.php">Cart &nbsp;<i class="fas fa-shopping-cart"></i> <span id="cart-item" class="badge badge-danger"></span></a>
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


<div class="container py-5">
    <div id="order">
        <?php
        require_once __DIR__ . '/../config/database.php';
        $id = $_SESSION['id'];
        $sql = "SELECT * FROM users WHERE id=$id";
        $result = mysqli_query($conn,$sql);
        while($row=mysqli_fetch_array($result)) {
            ?>
            <form action="" method="post" id="placeOrder">
            <input type="hidden" name="products" value="<?= $allItems; ?>">
            <input type="hidden" name="note" value="<?= $allNotes; ?>">
            <input type="hidden" name="grand_total" value="<?= $grand_total; ?>">
            
            <div class="checkout-wrapper">
                <!-- Left Column: Delivery Details -->
                <div class="modern-form-card" style="margin: 0; max-width: none;">
                    <div class="checkout-section-title">
                        <i data-lucide="truck" style="width: 20px; height: 20px; color: #6366f1;"></i>
                        Thông tin giao hàng
                    </div>
                    
                    <div class="form-group-modern">
                        <label class="form-label-modern">Họ tên người nhận</label>
                        <input type="text" name="name" class="modern-input" value="<?= htmlspecialchars($row['username']) ?>" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 form-group-modern">
                            <label class="form-label-modern">Email</label>
                            <input type="email" name="email" class="modern-input" value="<?= htmlspecialchars($row['email']) ?>" required>
                        </div>
                        <div class="col-md-6 form-group-modern">
                            <label class="form-label-modern">Số điện thoại</label>
                            <input type="tel" name="phone" class="modern-input" value="<?= htmlspecialchars($row['contact']) ?>" required>
                        </div>
                    </div>

                    <div class="form-group-modern">
                        <label class="form-label-modern">Địa chỉ giao hàng</label>
                        <textarea name="address" class="modern-input modern-textarea" required><?= htmlspecialchars($row['address']) ?></textarea>
                    </div>

                    <div class="checkout-section-title mt-5">
                        <i data-lucide="credit-card" style="width: 20px; height: 20px; color: #6366f1;"></i>
                        Phương thức thanh toán
                    </div>

                    <select id="pmode" name="pmode" class="modern-input" onchange="checkBankTransfer(this)" required>
                        <option value="" selected disabled>-- Chọn phương thức thanh toán --</option>
                        <option value="cod">Thanh toán khi nhận hàng (COD)</option>
                        <option value="bank_transfer">Chuyển khoản (có Mã QR)</option>
                    </select>
                    
                    <div id="bank-transfer-info" class="mt-4 p-4 animate__animated animate__fadeIn" style="display: none; background: #f8fafc; border: 2px dashed #cbd5e1; border-radius: 12px; text-align: center;">
                        <h5 style="color: #334155; font-weight: 700; margin-bottom: 1rem;"><i data-lucide="qr-code" style="width: 24px; height: 24px; margin-right: 8px;"></i>Quét mã QR để thanh toán nhanh</h5>
                        <img src="https://img.vietqr.io/image/bidv-5601780121-compact2.jpg?amount=<?= $grand_total ?>&addInfo=Thanh toan don hang cua <?= urlencode($row['username']) ?>&accountName=LE NGUYEN HOANG LAN" alt="VietQR" style="max-width: 250px; border-radius: 8px; margin-bottom: 1rem; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);">
                        <div style="font-size: 0.9rem; color: #475569; text-align: left; background: #fff; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0; display: inline-block; width: 100%;">
                            <div class="d-flex justify-content-between mb-2">
                                <strong style="white-space: nowrap;">Ngân hàng:</strong> <span style="text-align: right; padding-left: 1rem;">BIDV</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong style="white-space: nowrap;">Số tài khoản:</strong> <span style="color: #6366f1; font-weight: 700; text-align: right; padding-left: 1rem;">5601780121</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <strong style="white-space: nowrap;">Tên người nhận:</strong> <span style="text-align: right; padding-left: 1rem;">LE NGUYEN HOANG LAN</span>
                            </div>
                            <div class="d-flex justify-content-between border-top pt-2 mt-2">
                                <strong style="white-space: nowrap;">Sẽ chuyển:</strong> <span style="color: #e11d48; font-weight: 800; text-align: right; padding-left: 1rem; font-size: 1.1rem;"><?= number_format($grand_total, 0, ',', '.') ?>₫</span>
                            </div>
                        </div>
                        <p style="margin-top: 1rem; font-size: 0.8rem; color: #94a3b8; font-style: italic;">* Vui lòng chuyển đúng số tiền trên để đơn hàng được duyệt tự động.</p>
                    </div>
                </div>

                <!-- Right Column: Order Summary -->
                <div class="summary-card">
                    <div class="summary-title">
                        <i data-lucide="receipt" style="width: 20px; height: 20px; color: #6366f1;"></i>
                        Tóm tắt đơn hàng
                    </div>
                    
                    <div class="summary-list">
                        <?php 
                        $itemArray = explode(',', $allItems);
                        foreach($itemArray as $item): 
                            preg_match('/^(.*?)\((\d+)\)(?:\s*\[(.*?)\])?$/', trim($item), $matches);
                            $name = $matches[1] ?? $item;
                            $qty = $matches[2] ?? '';
                            $note = $matches[3] ?? '';
                        ?>
                        <div class="summary-item" style="flex-direction: column; align-items: flex-start;">
                            <div style="display: flex; justify-content: space-between; width: 100%;">
                                <span class="sum-item-name">
                                    <?= htmlspecialchars(trim($name)) ?>
                                </span>
                                <?php if($qty): ?><span class="sum-item-qty">x<?= $qty ?></span><?php endif; ?>
                            </div>
                            <?php if($note): ?>
                            <span style="font-size: 0.8rem; color: #64748b; font-style: italic; margin-top: 2px;">Ghi chú: <?= htmlspecialchars($note) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="summary-total-row">
                        <span class="total-label">Tổng cộng</span>
                        <span class="total-value"><?= number_format($grand_total, 0, ',', '.') ?>₫</span>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn-indigo w-100 justify-content-center py-3 shadow-sm" style="font-size: 1rem; border-radius: 8px; font-weight: 600; transition: all 0.2s ease;">
                            <i data-lucide="shield-check" style="width: 20px; height: 20px; margin-right: 6px;"></i>
                            Xác nhận Đặt hàng
                        </button>
                    </div>

                    <div class="text-center mt-4" style="opacity: 0.6;">
                        <p style="font-size: 0.75rem; line-height: 1.4; margin: 0; color: #475569;">
                            <i data-lucide="lock" style="width: 14px; height: 14px; display: inline-block; vertical-align: text-bottom; margin-right: 4px;"></i>
                            Đơn hàng được bảo mật và mã hóa an toàn
                        </p>
                    </div>
                </div>
            </div>

            </form>
            <?php
        }
        mysqli_close($conn);
        ?>
    </div>
</div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script>
    function checkBankTransfer(select) {
        if(select.value === 'bank_transfer') {
            $('#bank-transfer-info').slideDown();
        } else {
            $('#bank-transfer-info').slideUp();
        }
    }

    $(document).ready(function(){
      lucide.createIcons();

      $("#placeOrder").submit(function(e){
        e.preventDefault();
        $.ajax({
          url: 'action.php',
          method:'post',
          data: $(this).serialize()+"&action=order",
          success: function(response){
            $("#order").html(response);
          }
        });
      });
       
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
