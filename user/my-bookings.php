
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT bookings.*, spaces.name AS space_name, spaces.category
    FROM bookings
    JOIN spaces ON bookings.space_id = spaces.id
    WHERE bookings.user_id = ?
    ORDER BY bookings.created_at DESC
");

$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Bookings | STUDIROOM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="../index.php" class="logo">STUDI<span>ROOM.</span></a>
    <div class="nav-links">
        <a href="../index.php">Home</a>
        <a href="../explore.php">Explore</a>
    </div>
    <div class="nav-auth">
        <a href="../auth/logout.php" class="btn-primary">Logout</a>
    </div>
</nav>

<main class="explore-container">
    <div class="results-heading">
        <h2>My Bookings</h2>
        <a href="../explore.php" class="space-link">Find another space →</a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="auth-success">Booking berhasil dibuat.</div>
    <?php endif; ?>

    <?php if (!$bookings): ?>
        <div class="empty-state">
            <h3>No bookings yet</h3>
            <p>Kamu belum memiliki reservasi ruang.</p>
            <a href="../explore.php" class="space-link">Explore Spaces →</a>
        </div>
    <?php else: ?>
        <div class="space-grid">
            <?php foreach ($bookings as $booking): ?>
                <article class="space-card">
                    <div class="space-info">
                        <span class="detail-category">
                            <?= htmlspecialchars($booking['status']) ?>
                        </span>

                        <h3><?= htmlspecialchars($booking['space_name']) ?></h3>
                        <p><?= htmlspecialchars($booking['category']) ?></p>
                        <p>Date: <?= htmlspecialchars($booking['booking_date']) ?></p>
                        <p>Time: <?= htmlspecialchars($booking['start_time']) ?></p>
                        <p>Duration: <?= (int)$booking['duration'] ?> hour(s)</p>

                        <?php if (in_array($booking['status'], ['pending', 'confirmed'], true)): ?>
                            <form action="cancel-booking.php" method="POST"
                                  onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                <input type="hidden" name="booking_id"
                                       value="<?= (int)$booking['id'] ?>">
                                <button type="submit" class="booking-button">
                                    Cancel Booking
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<footer class="footer">
    <p>© 2026 STUDIROOM.</p>
</footer>

</body>
</html>
