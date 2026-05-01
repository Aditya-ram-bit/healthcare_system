<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

$uid = $_SESSION['user_id'];
$page_title = "Dashboard";

// Stats
$stmt = $pdo->prepare("SELECT SUM(amount) as total FROM expenses WHERE user_id = ?");
$stmt->execute([$uid]);
$total_exp = $stmt->fetch()['total'] ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE user_id = ?");
$stmt->execute([$uid]);
$total_appts = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM appointments WHERE user_id = ? AND status = 'Pending'");
$stmt->execute([$uid]);
$pending_appts = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM expenses WHERE user_id = ?");
$stmt->execute([$uid]);
$total_exp_count = $stmt->fetch()['count'];

// Recent appointments
$stmt = $pdo->prepare("SELECT a.*, h.name as hosp_name, h.specialty FROM appointments a JOIN hospitals h ON a.hospital_id = h.id WHERE a.user_id = ? ORDER BY a.appt_date DESC LIMIT 5");
$stmt->execute([$uid]);
$recent_appts = $stmt->fetchAll();
?>
<?php include 'header.php'; ?>

<div class="info-box">
    <h3>👋 Welcome back, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h3>
    <p>Track your health journey with our Smart Healthcare Assistant. Book appointments, check symptoms, and manage medical expenses all in one place.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="icon-box teal"><i class="fas fa-wallet"></i></div>
        <div class="stat-info">
            <h4>Total Spent</h4>
            <h2>₹<?php echo number_format($total_exp, 2); ?></h2>
            <p>Medical expenses</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box green"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-info">
            <h4>Appointments</h4>
            <h2><?php echo $total_appts; ?></h2>
            <p><?php echo $pending_appts; ?> pending</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box orange"><i class="fas fa-receipt"></i></div>
        <div class="stat-info">
            <h4>Expenses</h4>
            <h2><?php echo $total_exp_count; ?></h2>
            <p>Records tracked</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="icon-box purple"><i class="fas fa-heartbeat"></i></div>
        <div class="stat-info">
            <h4>Health Score</h4>
            <h2>85</h2>
            <p>Keep it up!</p>
        </div>
    </div>
</div>

<div class="two-col">
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-clock"></i> Recent Appointments</h3>
            <a href="appointments.php" class="card-action">View All →</a>
        </div>
        <?php if (empty($recent_appts)): ?>
            <p style="color: var(--text-light); text-align: center; padding: 30px;">No appointments yet. <a href="hospitals.php" style="color: var(--primary);">Book one now!</a></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Hospital</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recent_appts as $a): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($a['hosp_name']); ?></strong><br>
                                <small style="color: var(--text-light);"><?php echo htmlspecialchars($a['specialty']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($a['appt_date']); ?></td>
                            <td><span class="status-badge <?php echo strtolower($a['status']); ?>"><?php echo htmlspecialchars($a['status']); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-bolt"></i> Quick Actions</h3>
        </div>
        <div style="display: flex; flex-direction: column; gap: 15px;">
            <a href="symptom_checker.php" class="btn btn-primary btn-block">
                <i class="fas fa-stethoscope"></i> Check Symptoms
            </a>
            <a href="hospitals.php" class="btn btn-primary btn-block">
                <i class="fas fa-hospital"></i> Book Appointment
            </a>
            <a href="expenses.php" class="btn btn-primary btn-block">
                <i class="fas fa-wallet"></i> Add Expense
            </a>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
