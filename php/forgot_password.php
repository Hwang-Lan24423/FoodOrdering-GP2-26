<?php require_once 'authController1.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Food Ordering System</title>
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
                <i data-lucide="key-round" style="width: 32px; height: 32px;"></i>
            </div>
            <h2>Forgot Password</h2>
            <p>Enter your email address to recover your password.</p>
        </div>

        <form action="forgot_password.php" method="post">
            
            <?php if(count($errors) > 0): ?>
                <div class="alert-danger">
                    <?php foreach($errors as $error): ?>
                        <li><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> <?php echo $error; ?></li>
                    <?php endforeach; ?> 
                </div>
            <?php endif; ?> 

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-group">
                    <i data-lucide="mail" class="input-icon"></i>
                    <input type="email" name="email" class="form-control form-control-with-icon" placeholder="your@email.com" required>
                </div>
                <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.75rem;">
                    We will assist you in recovering your password via this email.
                </p>
            </div>
            
            <button type="submit" name="forgot-password" class="btn-primary" style="margin-top: 1rem;">
                Recover password <i data-lucide="send" style="width: 18px; height: 18px;"></i>
            </button>
            
            <div class="links-wrapper">
                <a href="login.php" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; color: var(--text-muted);">
                    <i data-lucide="arrow-left" style="width: 16px; height: 16px;"></i> Back to Login
                </a>
            </div>
        </form>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>
</body>
</html>
