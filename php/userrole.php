<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select User Role - Food Ordering System</title>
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
            flex-direction: column;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .header-section {
            text-align: center;
            margin-bottom: 3rem;
        }

        .header-section h1 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 0.5rem;
        }

        .header-section p {
            font-size: 1rem;
            color: var(--text-muted);
        }

        .roles-container {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            justify-content: center;
        }

        .role-card {
            background-color: var(--card-bg);
            border-radius: 1.5rem;
            padding: 2.5rem 2rem;
            width: 250px;
            text-align: center;
            text-decoration: none;
            color: var(--text-main);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            align-items: center;
            border: 2px solid transparent;
        }

        .role-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            border-color: var(--primary-color);
        }

        .icon-wrapper {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 1.5rem;
            background-color: #e0e7ff;
            color: var(--primary-color);
            transition: all 0.3s ease;
        }

        .role-card:hover .icon-wrapper {
            background-color: var(--primary-color);
            color: white;
        }

        .role-card h2 {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .role-card p {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .home-link {
            margin-top: 3rem;
            color: var(--text-muted);
            text-decoration: none;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: color 0.2s;
        }

        .home-link:hover {
            color: var(--primary-color);
        }
    </style>
</head>
<body>

    <div class="header-section">
        <h1>Select Your User Role</h1>
        <p>Choose your account type to proceed to the login portal</p>
    </div>

    <div class="roles-container">
        <!-- Customer -->
        <a href="login.php" class="role-card">
            <div class="icon-wrapper">
                <i data-lucide="user" style="width: 40px; height: 40px;"></i>
            </div>
            <h2>Customer</h2>
            <p>Access your orders and find delicious food</p>
        </a>

        <!-- Staff -->
        <a href="stafflogin.php" class="role-card">
            <div class="icon-wrapper">
                <i data-lucide="briefcase" style="width: 40px; height: 40px;"></i>
            </div>
            <h2>Staff</h2>
            <p>Manage active orders and restaurant operations</p>
        </a>

        <!-- Admin -->
        <a href="adminlogin.php" class="role-card">
            <div class="icon-wrapper">
                <i data-lucide="shield-check" style="width: 40px; height: 40px;"></i>
            </div>
            <h2>Admin</h2>
            <p>Full access to dashboard and system management</p>
        </a>
    </div>

    <a href="homepage.php" class="home-link">
        <i data-lucide="arrow-left" style="width: 20px; height: 20px;"></i> Back to Homepage
    </a>

    <script>
        // Initialize Lucide Icons
        lucide.createIcons();
    </script>
</body>
</html>
