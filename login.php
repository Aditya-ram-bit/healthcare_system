<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare+ - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <h1><span>🌿</span></h1>
        <h1>MediCare+</h1>
        <p class="subtitle">Smart Healthcare Assistant System</p>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-success" style="background: #ffebee; color: #c62828; border-color: #f44336;">
                ❌ Invalid credentials. Please try again.
            </div>
        <?php endif; ?>
        
        <form action="auth_action.php" method="POST">
            <input type="hidden" name="action" value="login">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="your@email.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter password">
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 10px;">Login</button>
        </form>
        <p style="text-align: center; margin-top: 20px; color: var(--text-light);">
            Don't have an account? <a href="register.php" style="color: var(--primary); font-weight: 600;">Register here</a>
        </p>
    </div>
</body>
</html>
