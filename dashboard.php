<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
            text-align: center;
        }

        .avatar-circle {
            width: 64px;
            height: 64px;
            background: var(--accent);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin: 0 auto 24px auto;
        }

        h1 {
            font-size: 2rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        p {
            font-size: 1.1rem;
            color: var(--text-muted);
            margin-bottom: 40px;
        }

        .actions {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .btn-logout {
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            color: #ff4d4d;
            padding: 10px;
            transition: opacity 0.2s;
        }

        .btn-logout:hover {
            text-decoration: underline;
            opacity: 0.8;
        }

        /* Subtle fade-in for the card */
        .fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="container fade-in">
    <!-- Generates a simple initial based on name -->
    <div class="avatar-circle">
        <?php echo strtoupper(substr($_SESSION['name'], 0, 1)); ?>
    </div>

    <h1>Welcome back.</h1>
    <p><?php echo htmlspecialchars($_SESSION['name']); ?></p>
    
    <div class="actions">
        <a href="auth/logout.php" class="btn-logout">LOGOUT</a>
    </div>
</div>

</body>
</html>