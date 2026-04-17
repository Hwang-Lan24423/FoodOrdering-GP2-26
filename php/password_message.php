<?php require_once 'authController.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Sent - Food Ordering System</title>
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
        <div class="auth-card" style="text-align: center; padding: 3rem 2rem;">
            <div class="icon-wrapper" style="width: 64px; height: 64px; background: rgba(99, 102, 241, 0.1); color: #6366f1; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                <i data-lucide="mail-check" style="width: 32px; height: 32px;"></i>
            </div>
            
            <h2 style="margin-bottom: 0.5rem;">Recovery Email Sent</h2>
            <p style="color: var(--text-muted); margin-bottom: 2rem;">
                An email has been sent to your address with a link to reset your password. 
                Please check your inbox (and spam folder).
            </p>

            <a href="login.php" class="btn-primary" style="display: block; text-decoration: none;">
                Back to Login
            </a>
            
            <div class="links-wrapper" style="margin-top: 1.5rem;">
                <a href="userrole.php" style="color: var(--text-muted);">Back to Homepage</a>
            </div>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
