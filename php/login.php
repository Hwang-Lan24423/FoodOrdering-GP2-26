<?php 
require_once __DIR__ . '/../src/Controllers/AuthController.php';
$auth = new AuthController();
$errors = array();

if (isset($_POST['login-btn'])) {
    $response = $auth->login($_POST['username'], $_POST['password'], 1);
    if ($response['success']) {
        header('location: ' . $response['redirect']);
        exit();
    } else {
        $errors = $response['errors'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Login - Food Ordering System</title>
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
                <i data-lucide="user" style="width: 32px; height: 32px;"></i>
            </div>
            <h2>Customer Login</h2>
            <p>Welcome back! Please enter your details.</p>
        </div>

        <form action="login.php" method="post">
            
            <?php if(count($errors) > 0): ?>
                <div class="alert-danger">
                    <?php foreach($errors as $error): ?>
                        <li><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> <?php echo $error; ?></li>
                    <?php endforeach; ?> 
                </div>
            <?php endif; ?> 

            <div class="form-group">
                <label for="username">Username or Email</label>
                <div class="input-group">
                    <i data-lucide="mail" class="input-icon"></i>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" class="form-control form-control-with-icon" placeholder="customer@example.com" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <i data-lucide="lock" class="input-icon"></i>
                    <input type="password" name="password" id="myInput" class="form-control form-control-with-icon" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePasswordVisibility()" id="eyeIcon"></i>
                </div>
            </div>
            
            <button type="submit" name="login-btn" class="btn-primary">
                Login <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
            </button>
            
            <div class="links-wrapper">
                <span class="signup-text">Not yet a member? <a href="signup.php">Sign Up</a></span>
                <a href="forgot_password.php">Quên mật khẩu?</a>
                <a href="homepage.php" style="color: var(--text-muted);">Trở về Trang chủ Khách hàng</a>
            </div>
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
    </script>
</body>
</html>
