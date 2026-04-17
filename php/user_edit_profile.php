<?php 
include("session.php");
require_once __DIR__ . '/../config/database.php';

$id = $_SESSION['id'];
$status = $_SESSION['profile_status'] ?? "";
$statusClass = $_SESSION['profile_status_class'] ?? "";
unset($_SESSION['profile_status'], $_SESSION['profile_status_class']);

// Xử lý cập nhật thông tin
if(isset($_POST['update_profile'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);

    $update_query = "UPDATE users SET 
        username = '$username', 
        email = '$email', 
        contact = '$contact', 
        gender = '$gender', 
        address = '$address' 
        WHERE id = $id";

    if(mysqli_query($conn, $update_query)) {
        $_SESSION['profile_status'] = "Cập nhật thông tin thành công!";
        $_SESSION['profile_status_class'] = "alert-success";
        // Cập nhật lại session nếu cần
        $_SESSION['username'] = $username;
        header("Location: user_edit_profile.php");
        exit();
    } else {
        $status = "Lỗi: Không thể cập nhật thông tin.";
        $statusClass = "alert-danger";
    }
}

// Lấy thông tin hiện tại
$query = "SELECT * FROM users WHERE id = $id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cập nhật hồ sơ - Bake n Take</title>
    <link rel="stylesheet" href="../assets/css/bot.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.0/css/all.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
        }
        .btn-indigo {
            background-color: #6366f1;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
            cursor: pointer;
        }
        .btn-indigo:hover {
            background-color: #4f46e5;
            color: white;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-md bg-dark navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="profile.php">Bake n Take Profile</a>
    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="collapsibleNavbar">
      <ul class="navbar-nav ml-auto">
        <li class="nav-item"><a class="nav-link" href="menu_milktea.php">Milk Tea</a></li>
        <li class="nav-item"><a class="nav-link" href="menu_cakes.php">Cakes</a></li>
        <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
        <li class="nav-item"><a class="nav-link" href="orderhistory.php">History</a></li>
        <li class="nav-item"><a class="nav-link active" href="profile.php">Profile</a></li>
        <li class="nav-item"><a href="index.php?logout=1" class="nav-link">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
    <div class="modern-form-card" style="max-width: 600px; margin: 0 auto; background: white; padding: 2.5rem; border-radius: 1.5rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
        <div class="mb-4">
            <h2 style="font-weight: 800; color: #1e293b; letter-spacing: -0.025em; display: flex; align-items: center; gap: 0.75rem;">
                <i data-lucide="user-cog" style="color: #6366f1;"></i> Chỉnh sửa hồ sơ
            </h2>
            <p class="text-muted">Cập nhật thông tin cá nhân của bạn để chúng tôi phục vụ tốt hơn.</p>
        </div>

        <?php if($status): ?>
            <div class="alert <?= $statusClass ?> alert-dismissible fade show" role="alert">
                <?= $status ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group-modern mb-4">
                <label class="form-label-modern">Họ và Tên</label>
                <input type="text" name="username" class="modern-input" value="<?= htmlspecialchars($user['username']) ?>" required>
            </div>

            <div class="grid-form" style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div class="form-group-modern mb-4">
                    <label class="form-label-modern">Email</label>
                    <input type="email" name="email" class="modern-input" value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="form-group-modern mb-4">
                    <label class="form-label-modern">Số điện thoại</label>
                    <input type="text" name="contact" class="modern-input" value="<?= htmlspecialchars($user['contact']) ?>" required>
                </div>
            </div>

            <div class="form-group-modern mb-4">
                <label class="form-label-modern">Giới tính</label>
                <div class="radio-group-modern">
                    <label class="radio-item-modern">
                        <input type="radio" name="gender" value="Male" <?= ($user['gender'] == 'Male') ? 'checked' : '' ?>> Nam
                    </label>
                    <label class="radio-item-modern">
                        <input type="radio" name="gender" value="Female" <?= ($user['gender'] == 'Female') ? 'checked' : '' ?>> Nữ
                    </label>
                    <label class="radio-item-modern">
                        <input type="radio" name="gender" value="Other" <?= ($user['gender'] == 'Other') ? 'checked' : '' ?>> Khác
                    </label>
                </div>
            </div>

            <div class="form-group-modern mb-4">
                <label class="form-label-modern">Địa chỉ giao hàng</label>
                <textarea name="address" class="modern-input modern-textarea" rows="3"><?= htmlspecialchars($user['address']) ?></textarea>
            </div>

            <div class="d-flex gap-3 mt-4">
                <a href="profile.php" class="btn btn-light py-2 px-4 mr-2" style="border-radius: 0.75rem; font-weight: 600;">Hủy bỏ</a>
                <button type="submit" name="update_profile" class="btn-indigo flex-grow-1">
                    <i data-lucide="check" style="width: 18px; height: 18px; vertical-align: middle; margin-right: 4px;"></i> Lưu thay đổi
                </button>
            </div>
        </form>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.0/js/bootstrap.min.js"></script>
<script>
    lucide.createIcons();
</script>
</body>
</html>
