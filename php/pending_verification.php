<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verification Required - Food Ordering System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <!-- Custom Auth Styles -->
    <link rel="stylesheet" href="../assets/css/auth_style.css">
    <style>
        .verification-card {
            text-align: center;
            padding: 3rem 2rem;
        }
        .status-icon {
            width: 64px;
            height: 64px;
            background: rgba(99, 102, 241, 0.1);
            color: #6366f1;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        .email-display {
            background: #f1f5f9;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            color: #1e293b;
            margin: 1rem 0;
            display: inline-block;
        }
    </style>
</head>
<body>

    <div class="auth-container">
        <div class="auth-card verification-card">
            <div class="status-icon">
                <i data-lucide="mail-check" style="width: 32px; height: 32px;"></i>
            </div>
            
            <h2 style="margin-bottom: 0.5rem;">Xác thực Email</h2>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">
                Chúng tôi đã gửi một liên kết xác thực đến địa chỉ email của bạn. 
                Vui lòng kiểm tra hộp thư đến (và cả thư rác) để tiếp tục.
            </p>

            <?php if (isset($_SESSION['email'])): ?>
                <div class="email-display">
                    <?php echo htmlspecialchars($_SESSION['email']); ?>
                </div>
            <?php endif; ?>

            <div style="margin-top: 2rem; border-top: 1px solid #e2e8f0; pt-2;">
                <p style="font-size: 0.875rem; color: var(--text-muted); margin: 1.5rem 0;">
                    Sau khi xác thực xong, bạn có thể đăng nhập vào hệ thống.
                </p>
                <a href="login.php" class="btn-primary" style="display: block; text-decoration: none;">
                    Quay lại Đăng nhập
                </a>
                <br>
                <a href="index.php" style="color: var(--text-muted); font-size: 0.875rem; text-decoration: none;">
                    Quay về Trang chủ
                </a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
