<?php 
require_once __DIR__ . '/../src/Controllers/AuthController.php';
$auth = new AuthController();
$errors = array();

if (isset($_POST['login-btn'])) {
    $response = $auth->login($_POST['username'], $_POST['password'], 3);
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
    <title>Admin Login - Food Ordering System</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-color: #6366f1;
            --primary-hover: #4f46e5;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #0f172a;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            --danger-color: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .login-container {
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            background: var(--card-bg);
            border-radius: 1rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-header .icon-wrapper {
            display: inline-flex;
            justify-content: center;
            align-items: center;
            width: 56px;
            height: 56px;
            background: #e0e7ff;
            color: var(--primary-color);
            border-radius: 1rem;
            margin-bottom: 1rem;
        }

        .login-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .login-header p {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 0.5rem;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            width: 20px;
            height: 20px;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 2.5rem 0.75rem 1rem;
            font-family: 'Inter', sans-serif;
            font-size: 0.95rem;
            border: 1px solid var(--border-color);
            border-radius: 0.5rem;
            background-color: #f8fafc;
            color: var(--text-main);
            transition: all 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }

        .btn-primary {
            width: 100%;
            padding: 0.75rem 1.5rem;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.2s;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .alert-danger {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: var(--danger-color);
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
            list-style: none;
        }

        .alert-danger li {
            margin-bottom: 0.25rem;
        }

        .alert-danger li:last-child {
            margin-bottom: 0;
        }

        .links-wrapper {
            margin-top: 1.5rem;
            text-align: center;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            font-size: 0.875rem;
        }

        .links-wrapper a {
            color: var(--primary-color);
            text-decoration: none;
            transition: color 0.2s;
        }

        .links-wrapper a:hover {
            color: var(--primary-hover);
            text-decoration: underline;
        }
        
        .toggle-password {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            cursor: pointer;
            width: 20px;
            height: 20px;
        }
        .toggle-password:hover {
            color: var(--text-main);
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <div class="icon-wrapper">
                <i data-lucide="shield-check" style="width: 32px; height: 32px;"></i>
            </div>
            <h2>Admin Login</h2>
            <p>Welcome back! Please enter your details.</p>
        </div>

        <form action="adminlogin.php" method="post">
            
            <?php if(count($errors) > 0): ?>
                <div class="alert-danger">
                    <?php foreach($errors as $error): ?>
                        <li><i data-lucide="alert-circle" style="width: 14px; height: 14px; display: inline-block; vertical-align: middle; margin-right: 4px;"></i> <?php echo $error; ?></li>
                    <?php endforeach; ?> 
                </div>
            <?php endif; ?> 

            <div class="form-group">
                <label for="username">Username or Email</label>
                <div class="input-group">
                    <input type="text" name="username" value="<?php echo htmlspecialchars($username ?? ''); ?>" class="form-control" placeholder="admin / admin@example.com" required>
                </div>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-group">
                    <input type="password" name="password" id="myInput" class="form-control" placeholder="••••••••" required>
                    <i data-lucide="eye" class="toggle-password" onclick="togglePasswordVisibility()" id="eyeIcon"></i>
                </div>
            </div>
            
            <button type="submit" name="login-btn" class="btn-primary">
                Login <i data-lucide="arrow-right" style="width: 18px; height: 18px;"></i>
            </button>
            
            <div class="links-wrapper">
                <a href="forgot_password2.php">Forgot Password?</a>
                <a href="homepage.php" style="color: var(--text-muted);">Back to Homepage</a>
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
