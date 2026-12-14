
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);
    $status = $_POST['status'] ?? '';

    if ($id && in_array($status, ['confirmed', 'cancelled'], true)) {
        $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }

    header('Location: bookings.php');
    exit;
}

$stmt = $pdo->query("
    SELECT bookings.*, users.name AS user_name, users.email,
           spaces.name AS space_name
    FROM bookings
    JOIN users ON bookings.user_id = users.id
    JOIN spaces ON bookings.space_id = spaces.id
    ORDER BY bookings.created_at DESC
");
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Bookings | STUDIROOM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<nav class="navbar">
    <a href="../index.php" class="logo">STUDI<span>ROOM.</span></a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="areas.php">Manage Spaces</a>
        <a href="bookings.php" class="active">Bookings</a>
    </div>
    <div class="nav-auth">
        <a href="../auth/logout.php" class="btn-primary">Logout</a>
    </div>
</nav>

<main class="dashboard-container">
    <div class="dashboard-heading">
        <h1>Manage Bookings</h1>
        <p>Kelola permintaan reservasi pengguna.</p>
    </div>

    <section class="dashboard-panel">
        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Space</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Duration</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($bookings as $booking): ?>
                    <tr>
                        <td>
                            <?= htmlspecialchars($booking['user_name']) ?><br>
                            <small><?= htmlspecialchars($booking['email']) ?></small>
                        </td>
                        <td><?= htmlspecialchars($booking['space_name']) ?></td>
                        <td><?= htmlspecialchars($booking['booking_date']) ?></td>
                        <td><?= htmlspecialchars($booking['start_time']) ?></td>
                        <td><?= (int)$booking['duration'] ?> hour(s)</td>
                        <td><?= htmlspecialchars($booking['status']) ?></td>
                        <td>
                            <?php if ($booking['status'] === 'pending'): ?>
                            <form method="POST" class="admin-action-form">
                                <input type="hidden" name="booking_id"
                                       value="<?= (int)$booking['id'] ?>">
                                <button name="status" value="confirmed"
                                        class="admin-confirm">Confirm</button>
                                <button name="status" value="cancelled"
                                        class="admin-cancel">Cancel</button>
                            </form>
                            <?php else: ?>
                                <small>No action</small>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (!$bookings): ?>
                    <tr><td colspan="7">Belum ada data booking.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

</body>
</html>
