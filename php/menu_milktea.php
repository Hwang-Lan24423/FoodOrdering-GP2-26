<?php include("session.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1,shrink-to-fit=no">
    <title>Bake n Take Boba Menu</title>
    <link rel="stylesheet" href="../assets/css/bot.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css" integrity="sha384-lZN37f5QGtY3VHgisS14W3ExzMWZxybE1SJSEsQp9S+oqd12jhcu+A56Ebc1zFSJ"crossorigin="annonymous">
    <style>
        .sold-out-overlay {
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0,0,0,0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 800;
            font-size: 0.9rem;
            z-index: 5;
            text-transform: uppercase;
        }
        .product-img-container { position: relative; }
    </style>
</head>
<body>
 
<nav class="navbar navbar-expand-md bg-dark navbar-dark">
  <!--/ wrapper -->
  <script src="https://code.jquery.com/jquery-3.4.1.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
  <script src="../assets/js/scripts.js">
  </script>
  
  <!-- Brand -->
  <a class="navbar-brand" href="menu_milktea.php">Bake n Take Milk Tea Menu</a>

  <!-- Toggler/collapsibe Button -->
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
    <span class="navbar-toggler-icon"></span>
  </button>

  <!-- Navbar links -->
  <div class="collapse navbar-collapse" id="collapsibleNavbar">
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link active" href="menu_milktea.php">Milk Tea &nbsp;<i class='fas fa-glass-cheers'></i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="menu_cakes.php">Cakes  &nbsp;<i class="fas fa-birthday-cake"></i></a>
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



<div class="container">
    <div id="message"></div>
    <div class="row">
        <?php
        require_once __DIR__ . '/../config/database.php';
        $stmt = $conn->prepare("SELECT * FROM product where product_price < 100000");
        $stmt->execute();
        $result = $stmt->get_result();
        while($row = $result->fetch_assoc()):
            $is_sold_out = ($row['status'] == 'Sold Out');
        ?>
        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="product-card">
                <div class="product-img-container">
                    <img src="<?= '../' . $row['product_image'] ?>" alt="<?= $row['product_name'] ?>">
                    <?php if($is_sold_out): ?>
                        <div class="sold-out-overlay">Mặt hàng này hiện đang hết</div>
                    <?php endif; ?>
                </div>
                <div class="product-details">
                    <h4 class="product-title"><?= $row['product_name']?></h4>
                    <h5 class="product-price"><?= number_format($row['product_price'], 0, ',', '.') ?>₫</h5>
                    
                    <form action="" class="form-submit">
                        <input type="hidden" class="pid" value="<?= $row['product_id']?>">
                        <input type="hidden" class="pname" value="<?= $row['product_name']?>">
                        <input type="hidden" class="pprice" value="<?= $row['product_price']?>">
                        <input type="hidden" class="pimage" value="<?= $row['product_image']?>">
                        <input type="hidden" class="pcode" value="<?= $row['product_code']?>">
                        <input type="hidden" class="pstatus" value="<?= $row['status']?>">
                        <button class="addItemBtn" <?= $is_sold_out ? 'style="opacity: 0.5; background: #94a3b8;"' : '' ?>><i class="fas fa-cart-plus"></i> Thêm vào giỏ</button>
                    </form>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
    </div>
</div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script type="text/javascript">

    $(document).ready(function(){
            $("#send-btn").on("click", function(){
                $value = $("#data").val();
                $msg = '<div class="user-inbox inbox"><div class="msg-header"><p>'+ $value +'</p></div></div>';
                $(".form").append($msg);
                $("#data").val('');
                
                // start ajax code
                $.ajax({
                    url: 'message.php',
                    type: 'POST',
                    data: 'text='+$value,
                    success: function(result){
                        $replay = '<div class="bot-inbox inbox"><div class="icon"><i class="fas fa-user"></i></div><div class="msg-header"><p>'+ result +'</p></div></div>';
                        $(".form").append($replay);
                        // when chat goes down the scroll bar automatically comes to the bottom
                        $(".form").scrollTop($(".form")[0].scrollHeight);
                    }
                });
            });
        });

    $(document).ready(function(){
        $(".addItemBtn").click(function(e){
            e.preventDefault();
            var $form = $(this).closest(".form-submit");
            var status = $form.find(".pstatus").val();
            
            if(status === 'Sold Out') {
                alert('Mặt hàng này hiện đang hết');
                return;
            }

            var pid = $form.find(".pid").val();
            var pname = $form.find(".pname").val();
            var pprice = $form.find(".pprice").val();
            var pimage = $form.find(".pimage").val();
            var pcode = $form.find(".pcode").val();

            $.ajax({
                url: 'action.php',
                method: 'post',
                data: {pid:pid,pname:pname,pprice:pprice,pimage:pimage,pcode:pcode},
                success:function(response){
                    $("#message").html(response);
                    window.scrollTo(0,0);
                    load_cart_item_number();
                }
            });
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
        }

        )
    }
    </script>
    <?php include('customer_chat_widget.php'); ?>
</body> 


</html> 
