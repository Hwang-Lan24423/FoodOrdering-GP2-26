<?php 
require_once __DIR__ . '/../src/Controllers/AuthController.php';
$auth = new AuthController();
$errors = array();

if (isset($_POST['signup-btn'])) {
    $response = $auth->signup($_POST, 1);
    if ($response['success']) {
        header('location: ' . $response['redirect']);
        exit();
    } else {
        $errors = $response['errors'];
        $username = $_POST['username'];
        $email = $_POST['email'];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Register - Food Ordering System</title>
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

    <div class="auth-container" style="margin: 2rem 0;">
        <div class="auth-header">
            <div class="icon-wrapper">
                <i data-lucide="user-plus" style="width: 32px; height: 32px;"></i>
            </div>
            <h2>Create Account</h2>
            <p>Join us to enjoy delicious food delivered to your door.</p>
        </div>

        <form action="signup.php" method="post">
            
            <?php if(count($errors) > 0): ?>
                <div class="alert-danger">
                    <?php foreach($errors as $error): ?>
                        <li><i data-lucide="alert-circle" style="width: 14px; height: 14px;"></i> <?php echo $error; ?></li>
                    <?php endforeach; ?> 
                </div>
            <?php endif; ?> 

            <div class="form-group">
                <label for="username">Username</label>
                <div class="input-group">
                    <i data-lucide="user" class="input-icon"></i>
                    <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" class="form-control form-control-with-icon" placeholder="johndoe" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-group">
                    <i data-lucide="mail" class="input-icon"></i>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($email ?? ''); ?>" class="form-control form-control-with-icon" placeholder="john@example.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="contact">Contact Number</label>
                <div class="input-group">
                    <i data-lucide="phone" class="input-icon"></i>
                    <input type="tel" name="contact" class="form-control form-control-with-icon" placeholder="0123456789" required>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Delivery Address</label>
                <div class="input-group">
                    <i data-lucide="map-pin" class="input-icon"></i>
                    <input type="text" name="address" class="form-control form-control-with-icon" placeholder="123 Street, City" required>
                </div>
            </div>

            <div class="form-group">
                <label>Gender</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Male" required> Male
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="gender" value="Female"> Female
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <i data-lucide="lock" class="input-icon"></i>
                    <input type="password" name="password" id="password" class="form-control form-control-with-icon" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePassword('password', 'eyeIcon1')" id="eyeIcon1"></i>
                </div>
            </div>

            <div class="form-group">
                <label for="passwordConf">Confirm Password</label>
                <div class="input-group">
                    <i data-lucide="shield-check" class="input-icon"></i>
                    <input type="password" name="passwordConf" id="passwordConf" class="form-control form-control-with-icon" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePassword('passwordConf', 'eyeIcon2')" id="eyeIcon2"></i>
                </div>
            </div>

            <button type="submit" name="signup-btn" class="btn-primary">
                Create Account <i data-lucide="user-check" style="width: 18px; height: 18px;"></i>
            </button>
            
            <div class="links-wrapper">
                <span style="color: var(--text-muted);">Already a member? <a href="login.php">Sign In</a></span>
                <a href="homepage.php" style="color: var(--text-muted);">Back to Homepage</a>
            </div>
        </form>
    </div>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();

        // Toggle Password Visibility
        function togglePassword(inputId, iconId) {
            var input = document.getElementById(inputId);
            var icon = document.getElementById(iconId);
            
            if (input.type === "password") {
                input.type = "text";
            } else {
                input.type = "password";
            }
        }
    </script>
</body>
</html>
