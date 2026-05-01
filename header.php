<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCare+ Smart Assistant</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="sidebar">
        <div class="sidebar-header">
            <!-- Clickable logo that goes to dashboard -->
            <a href="dashboard.php" style="text-decoration: none; color: inherit; display: block;">
                <h1><i class="fas fa-heartbeat"></i> MediCare+</h1>
            </a>
            <p>Smart Healthcare System</p>
        </div>
        <div class="sidebar-nav">
            <a href="dashboard.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''); ?>">
                <span class="nav-icon"><i class="fas fa-chart-line"></i></span>
                Dashboard
            </a>
            <a href="symptom_checker.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'symptom_checker.php' ? 'active' : ''); ?>">
                <span class="nav-icon"><i class="fas fa-stethoscope"></i></span>
                Symptom Checker
            </a>
            <a href="hospitals.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'hospitals.php' ? 'active' : ''); ?>">
                <span class="nav-icon"><i class="fas fa-hospital"></i></span>
                Hospitals
            </a>
            <a href="appointments.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'appointments.php' ? 'active' : ''); ?>">
                <span class="nav-icon"><i class="fas fa-calendar-check"></i></span>
                Appointments
            </a>
            <a href="expenses.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'expenses.php' ? 'active' : ''); ?>">
                <span class="nav-icon"><i class="fas fa-wallet"></i></span>
                Expenses
            </a>
            <a href="medicine_reminder.php" class="<?php echo (basename($_SERVER['PHP_SELF']) == 'medicine_reminder.php' ? 'active' : ''); ?>">
                <span class="nav-icon"><i class="fas fa-pills"></i></span>
                Medicine Schedule
            </a>

        </div>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="avatar"><?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?></div>
                <div class="user-details">
                    <h4><?php echo htmlspecialchars($_SESSION['user_name']); ?></h4>
                    <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($_SESSION['user_city'] ?? 'Not set'); ?></p>
                </div>
            </div>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </nav>

    <main class="main-content">
        <header class="top-header">
            <h2><?php echo $page_title ?? 'Dashboard'; ?></h2>
            <div class="header-right">
                <span class="date-display"><i class="far fa-calendar-alt"></i> <?php echo date('l, M d, Y'); ?></span>
                
                <?php
                // Get notification count for confirmed appointments
                $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE user_id = ? AND status = 'Confirmed'");
                $stmt->execute([$_SESSION['user_id']]);
                $notif_count = $stmt->fetch()['count'];
                ?>
                
                <a href="appointments.php" class="notifications" title="Confirmed Appointments">
                    <i class="far fa-bell"></i>
                    <?php if ($notif_count > 0): ?>
                        <span class="badge"><?php echo $notif_count; ?></span>
                    <?php endif; ?>
                </a>
            </div>
        </header>
        <div class="page-content">
