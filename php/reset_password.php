<?php require_once 'authController1.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Food Ordering System</title>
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
                <i data-lucide="refresh-cw" style="width: 32px; height: 32px;"></i>
            </div>
            <h2>Reset Password</h2>
            <p>Please enter your new password below.</p>
        </div>

        <form action="reset_password.php" method="post">
            
            <?php if(count($errors) > 0): ?>
                <div class="alert-danger">
                    <?php foreach($errors as $error): ?>
                        <li><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> <?php echo $error; ?></li>
                    <?php endforeach; ?> 
                </div>
            <?php endif; ?> 

            <div class="form-group">
                <label for="password">New Password</label>
                <div class="input-group">
                    <i data-lucide="lock" class="input-icon"></i>
                    <input type="password" name="password" id="myInput" class="form-control form-control-with-icon" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePasswordVisibility()" id="eyeIcon"></i>
                </div>
            </div>
            
            <div class="form-group">
                <label for="passwordConf">Confirm New Password</label>
                <div class="input-group">
                    <i data-lucide="lock" class="input-icon"></i>
                    <input type="password" name="passwordConf" id="myInputConf" class="form-control form-control-with-icon" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePasswordVisibilityConf()" id="eyeIconConf"></i>
                </div>
            </div>
            
            <button type="submit" name="reset-password-btn" class="btn-primary" style="margin-top: 1rem;">
                Reset Password <i data-lucide="check-circle" style="width: 18px; height: 18px;"></i>
            </button>
        </form>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Toggle Password Visibility
        function togglePasswordVisibility() {
            var x = document.getElementById("myInput");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
        function togglePasswordVisibilityConf() {
            var x = document.getElementById("myInputConf");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
</body>
</html>
