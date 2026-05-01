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
    <title>MediCare+ - Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">
    <div class="login-card">
        <h1><span>🌿</span></h1>
        <h1>Create Account</h1>
        <p class="subtitle">Join MediCare+ Healthcare System</p>
        
        <?php if (isset($_GET['error'])): ?>
            <div class="alert" style="background: #ffebee; color: #c62828; border: 1px solid #f44336;">
                ⚠️ <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>
        
        <form action="auth_action.php" method="POST">
            <input type="hidden" name="action" value="register">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" required placeholder="Enter your name">
            </div>
            <div class="form-group">
                <label>Select Your City</label>
                <select name="city" required>
                    <option value="">-- Select City --</option>
                    <option value="Delhi">Delhi/NCR</option>
                    <option value="Mumbai">Mumbai</option>
                    <option value="Bangalore">Bangalore</option>
                    <option value="Chennai">Chennai</option>
                    <option value="Hyderabad">Hyderabad</option>
                    <option value="Kolkata">Kolkata</option>
                    <option value="Pune">Pune</option>
                    <option value="Gurgaon">Gurgaon</option>
                    <option value="Chandigarh">Chandigarh</option>
                    <option value="Lucknow">Lucknow</option>
                    <option value="Jaipur">Jaipur</option>
                    <option value="Kochi">Kochi</option>
                    <option value="Vellore">Vellore</option>
                    <option value="Faridabad">Faridabad</option>
                    <option value="Patna">Patna</option>
                    <option value="Ranchi">Ranchi</option>
                    <option value="Nagercoil">Nagercoil</option>
                </select>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" required placeholder="your@email.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Create password">
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top: 10px;">Create Account</button>
        </form>
        <p style="text-align: center; margin-top: 20px; color: var(--text-light);">
            Already have an account? <a href="login.php" style="color: var(--primary); font-weight: 600;">Login here</a>
        </p>
    </div>
</body>
</html>
