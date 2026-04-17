<?php include("session.php");
require_once __DIR__ . '/../config/database.php'; ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1,shrink-to-fit=no">
    <title>User Profile</title>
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
            overflow-y: visible;
        }
        .btn-indigo {
            background-color: #6366f1;
            color: white !important;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.2s;
            text-decoration: none !important;
        }
        .btn-indigo:hover {
            background-color: #4f46e5;
            transform: translateY(-1px);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }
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
  <a class="navbar-brand" href="profile.php">Bake n Take Profile</a>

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
        <a class="nav-link" href="cart.php">Cart &nbsp;<i class="fas fa-shopping-cart"></i> <span id="cart-item" class="badge badge-danger"></span></a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="orderhistory.php">History &nbsp;<i class="fas fa-book"></i></a>
      </li>
      <li class="nav-item">
        <a class="nav-link active" href="profile.php">Profile  &nbsp;<i class="fas fa-user"></i></a>
      </li>
      <li class="nav-item">
      <a href="index.php?logout=1" onclick="return confirm('Are you sure you want to logout?');" class="nav-link">Logout &nbsp;<i class="fas fa-sign-out-alt"></i></a>   
      </li>
    </ul>
  </div>
</nav>




    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script type="text/javascript">

    
    $(document).ready(function(){
        $(".addItemBtn").click(function(e){
            e.preventDefault();
            var $form = $(this).closest(".form-submit");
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
    </script>


<?php
    $id = $_SESSION['id'];
    $sql = "SELECT username, email, contact, cardnumber, address, gender, id from users WHERE id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $avatarUrl = ($row['gender'] == "Male") ? "../assets/img/boy.png" : "../assets/img/girl.png";
            ?>
            <div class="profile-card">
                <div class="avatar-circle" style="overflow: hidden; border-radius: 50%; display: flex; align-items: center; justify-content: center; background: #e2e8f0; border: 4px solid #fff; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                    <img src="<?= $avatarUrl ?>" alt="Avatar" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <h3 class="text-center mb-5" style="font-weight: 800; color: #1e293b; letter-spacing: -0.025em;"><?= $row['username'] ?></h3>

                <div class="profile-info-row">
                    <div class="info-icon"><i data-lucide="mail" style="width: 20px; height: 20px;"></i></div>
                    <div class="info-content">
                        <span class="info-label">Email</span>
                        <span class="info-value"><?= $row['email'] ?></span>
                    </div>
                </div>

                <div class="profile-info-row">
                    <div class="info-icon"><i data-lucide="phone" style="width: 20px; height: 20px;"></i></div>
                    <div class="info-content">
                        <span class="info-label">Số điện thoại</span>
                        <span class="info-value"><?= $row['contact'] ?></span>
                    </div>
                </div>

                <div class="profile-info-row">
                    <div class="info-icon"><i data-lucide="map-pin" style="width: 20px; height: 20px;"></i></div>
                    <div class="info-content">
                        <span class="info-label">Địa chỉ giao hàng</span>
                        <span class="info-value"><?= !empty($row['address']) ? $row['address'] : 'Chưa cập nhật' ?></span>
                    </div>
                </div>

                <div class="d-flex flex-column" style="gap: 12px; margin-top: 2.5rem;">
                    <a href="user_edit_profile.php" class="btn-indigo w-100 justify-content-center py-2 shadow-sm">
                        <i data-lucide="edit-3" style="width: 18px; height: 18px;"></i> Cập nhật thông tin
                    </a>
                </div>
            </div>
            <?php
        }
    } else {
        echo '<div class="text-center py-5"><p>Không tìm thấy thông tin người dùng.</p></div>';
    }
    $conn->close();
?>
<script>
    lucide.createIcons();
</script>
</body> 


</html> 
