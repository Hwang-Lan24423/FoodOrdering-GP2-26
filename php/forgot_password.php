<?php require_once 'authController.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recover Password - Food Ordering System</title>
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
            <h2>Recover Password</h2>
            <p>Enter your email address to receive a recovery link.</p>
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
                    <input type="email" name="email" class="form-control form-control-with-icon" placeholder="john@example.com" required>
                </div>
            </div>

            <button type="submit" name="forgot-password" class="btn-primary">
                Send Recovery Link <i data-lucide="send" style="width: 18px; height: 18px;"></i>
            </button>
            
            <div class="links-wrapper">
                <span style="color: var(--text-muted);">Remember your password? <a href="login.php">Sign In</a></span>
                <a href="userrole.php" style="color: var(--text-muted);">Back to Homepage</a>
            </div>
        </form>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>
