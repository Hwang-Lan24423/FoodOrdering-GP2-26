<?php
require_once 'authController.php'; 

// verify the user login token
if (isset($_GET['token'])) {
    $token = $_GET['token']; 
    verifyUser($token);
}

// verify the user login token
if (isset($_GET['password-token'])) {
    $passwordToken = $_GET['password-token']; 
    resetPassword($passwordToken);
}

if (!isset($_SESSION['id'])) {
    header('location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực tài khoản - Food Ordering System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Custom Auth Styles -->
    <link rel="stylesheet" href="../assets/css/auth_style.css">
</head>
<body>

    <div class="auth-container">
        <div class="auth-header">
            <div class="icon-wrapper">
                <?php if(!$_SESSION['verified']): ?>
                    <i data-lucide="mail-warning" style="width: 32px; height: 32px;"></i>
                <?php else: ?>
                    <i data-lucide="user-check" style="width: 32px; height: 32px; color: var(--success-color);"></i>
                <?php endif; ?>
            </div>
            
            <?php if(!$_SESSION['verified']): ?>
                <h2>Xác thực tài khoản</h2>
                <p>Bạn cần xác thực tài khoản để tiếp tục sử dụng hệ thống.</p>
            <?php else: ?>
                <h2>Xác thực thành công!</h2>
                <p>Cảm ơn bạn đã xác thực tài khoản.</p>
            <?php endif; ?>
        </div>

        <?php if(isset($_SESSION['message'])): ?>
            <div class="alert-success">
                <li style="justify-content: center;"><i data-lucide="check-circle" style="width: 18px; height: 18px;"></i> <?php echo $_SESSION['message']; ?></li>
                <?php 
                    unset($_SESSION['message']);
                    unset($_SESSION['alert-class']);
                ?>
            </div>
        <?php endif; ?>

        <?php if(!$_SESSION['verified']): ?>
            <div style="text-align: center; margin-bottom: 2rem;">
                <p style="color: var(--text-muted); font-size: 0.95rem; line-height: 1.6;">
                    Chúng tôi đã gửi một liên kết xác nhận đến email:<br>
                    <strong><?php echo $_SESSION['email']; ?></strong>
                </p>
                <p style="color: var(--text-muted); font-size: 0.875rem; margin-top: 1rem;">
                    Vui lòng kiểm tra hộp thư đến (hoặc thư rác) và nhấn vào nút xác nhận.
                </p>
            </div>
        <?php endif; ?>

        <div class="links-wrapper" style="margin-top: 0;">
            <?php if($_SESSION['verified']): ?>
                <a href="menu_milktea.php" class="btn-primary" style="text-decoration: none;">
                    Truy cập trang chủ <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
                </a>
            <?php endif; ?>
            
            <a href="index.php?logout=1" style="color: var(--danger-color); font-weight: 600; margin-top: 1rem;">Đăng xuất</a>
        </div>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Tự động kiểm tra trạng thái xác thực mỗi 2 giây
        <?php if(!$_SESSION['verified']): ?>
        setInterval(function() {
            fetch('check_verification.php')
                .then(response => response.json())
                .then(data => {
                    if (data.verified) {
                        window.location.reload(); // Tự động reload để hiện trang thành công
                    }
                })
                .catch(error => console.log('Checking verification...'));
        }, 2000);
        <?php endif; ?>
    </script>
</body>
</html>
