
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$totalUsers = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$totalSpaces = $pdo->query("SELECT COUNT(*) FROM spaces")->fetchColumn();
$totalBookings = $pdo->query("SELECT COUNT(*) FROM bookings")->fetchColumn();
$pendingBookings = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'pending'")->fetchColumn();

$stmt = $pdo->query("
    SELECT bookings.*, users.name AS user_name, spaces.name AS space_name
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN spaces ON bookings.space_id = spaces.id
    ORDER BY bookings.created_at DESC
    LIMIT 10
");
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | STUDIROOM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<nav class="navbar">
    <a href="../index.php" class="logo">STUDI<span>ROOM.</span></a>
    <div class="nav-links">
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="areas.php">Manage Spaces</a>
        <a href="bookings.php">Bookings</a>
    </div>
    <div class="nav-auth">

    <button type="button" id="theme-toggle" class="theme-toggle">
        <span class="theme-icon">☾</span>
        <span class="theme-text">Dark</span>
    </button>

    <a href="../auth/logout.php" class="btn-primary">Logout</a>

</div><div class="nav-auth">
        <a href="../auth/logout.php" class="btn-primary">Logout</a>
    </div>
</nav>

<main class="dashboard-container">
    <div class="dashboard-heading">
        <div>
            <p class="hero-eyebrow">ADMINISTRATION</p>
            <h1>Dashboard Overview</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['user_name']) ?>.</p>
        </div>
    </div>

    <section class="stat-grid">
        <div class="stat-card">
            <span>Total Users</span>
            <strong><?= (int)$totalUsers ?></strong>
        </div>
        <div class="stat-card">
            <span>Total Spaces</span>
            <strong><?= (int)$totalSpaces ?></strong>
        </div>
        <div class="stat-card">
            <span>Total Bookings</span>
            <strong><?= (int)$totalBookings ?></strong>
        </div>
        <div class="stat-card">
            <span>Pending Bookings</span>
            <strong><?= (int)$pendingBookings ?></strong>
        </div>
    </section>

    <section class="dashboard-panel">
        <div class="panel-heading">
            <h2>Recent Bookings</h2>
            <a href="bookings.php">View all →</a>
        </div>

        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Space</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td><?= htmlspecialchars($booking['user_name']) ?></td>
                        <td><?= htmlspecialchars($booking['space_name']) ?></td>
                        <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                        <td><?= htmlspecialchars($booking['start_time']) ?></td>
                        <td>
                            <span class="status-label">
                                <?= htmlspecialchars($booking['status']) ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                    <?php if (!$bookings): ?>
                    <tr><td colspan="5">Belum ada pemesanan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<footer class="footer">
    <p>© 2026 STUDIROOM. Admin Panel.</p>
</footer>

<script src="../assets/js/script.js"></script>

</body>
</html>