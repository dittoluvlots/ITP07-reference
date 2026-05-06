<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <style>
        :root {
            --bg: #f8f9fa;
            --text-main: #1a1a1a;
            --text-muted: #666666;
            --accent: #000000;
            --border: #e1e1e1;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: var(--bg);
            color: var(--text-main);
        }

        .container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            text-align: left; /* Minimalist designs often look better left-aligned */
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        p {
            font-size: 1rem;
            color: var(--text-muted);
            margin-bottom: 32px;
            line-height: 1.5;
        }

        .nav-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        a {
            display: block;
            text-decoration: none;
            font-weight: 500;
            padding: 14px 20px;
            border-radius: 8px;
            transition: all 0.2s ease;
            text-align: center;
        }

        /* Primary Action */
        .btn-primary {
            background: var(--accent);
            color: white;
            border: 1px solid var(--accent);
        }

        .btn-primary:hover {
            background: #333;
            transform: translateY(-1px);
        }

        /* Secondary Action */
        .btn-secondary {
            background: transparent;
            color: var(--text-main);
            border: 1px solid var(--border);
        }

        .btn-secondary:hover {
            background: #fff;
            border-color: #999;
        }

        .logout-link {
            margin-top: 20px;
            font-size: 0.85rem;
            color: #ff4d4d;
            text-align: center;
            display: block;
        }

        .logout-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h1>CaoileShop</h1>
        <?php if(isset($_SESSION['user_id'])): ?>
            <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['name']); ?></strong>.</p>
            
            <div class="nav-group">
                <a href="dashboard.php" class="btn-primary">Open Dashboard</a>
                <a href="auth/logout.php" class="logout-link">Sign out</a>
            </div>

        <?php else: ?>
            <p>A simple space for your projects. Please sign in to continue.</p>
            
            <div class="nav-group">
                <a href="auth/login.php" class="btn-primary">Login</a>
                <a href="auth/register.php" class="btn-secondary">Create Account</a>
            </div>
        <?php endif; ?>
    </header>
</div>

</body>
</html>