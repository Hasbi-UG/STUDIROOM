
<?php
session_start();
require_once 'config/database.php';

$id = filter_input(INPUT_GET, 'seat', FILTER_VALIDATE_INT);

$stmt = $pdo->prepare("SELECT * FROM spaces WHERE id = ? AND status = 'active'");
$stmt->execute([$id ?: 0]);
$space = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Space Details | STUDIROOM</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">STUDI<span>ROOM.</span></a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="explore.php" class="active">Explore</a>
    </div>
    <div class="nav-auth">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="user/my-bookings.php" class="login-link">My Bookings</a>
            <a href="auth/logout.php" class="btn-primary">Logout</a>
        <?php else: ?>
            <a href="auth/login.php" class="login-link">Log in</a>
            <a href="auth/register.php" class="btn-primary">Get Started</a>
        <?php endif; ?>
    </div>
</nav>

<?php if (!$space): ?>
    <section class="detail-not-found">
        <h1>Space Not Found</h1>
        <p>Ruang belajar tidak ditemukan atau sudah tidak aktif.</p>
        <a href="explore.php" class="btn-primary">Back to Explore</a>
    </section>
<?php else: ?>
    <main class="detail-container">
        <a href="explore.php" class="back-link">← Back to Explore</a>

        <div class="detail-layout">
            <div class="detail-main">
                <img class="detail-image"
                     src="<?= htmlspecialchars($space['image']) ?>"
                     alt="<?= htmlspecialchars($space['name']) ?>">

                <span class="detail-category">
                    <?= htmlspecialchars($space['category']) ?>
                </span>

                <h1><?= htmlspecialchars($space['name']) ?></h1>
                <p class="detail-description">
                    <?= htmlspecialchars($space['description']) ?>
                </p>

                <div class="detail-information">
                    <div>
                        <small>Capacity</small>
                        <strong><?= (int)$space['capacity'] ?> People</strong>
                    </div>
                    <div>
                        <small>Facilities</small>
                        <strong><?= htmlspecialchars($space['facilities']) ?></strong>
                    </div>
                </div>
            </div>

            <aside class="booking-card">
                <span class="booking-label">RESERVATION</span>
                <h2>Reserve Your Spot</h2>
                <p>Isi informasi berikut untuk mengajukan pemesanan.</p>

                <form action="user/booking.php" method="POST">
                    <input type="hidden" name="space_id" value="<?= (int)$space['id'] ?>">

                    <label>Booking Date</label>
                    <input type="date" name="booking_date"
                           min="<?= date('Y-m-d') ?>" required>

                    <label>Start Time</label>
                    <select name="start_time" required>
                        <option value="">Select time</option>
                        <?php foreach (['08:00','09:00','10:00','11:00','13:00','14:00','15:00','16:00'] as $time): ?>
                            <option value="<?= $time ?>"><?= $time ?></option>
                        <?php endforeach; ?>
                    </select>

                    <label>Duration</label>
                    <select name="duration" required>
                        <option value="">Select duration</option>
                        <option value="1">1 Hour</option>
                        <option value="2">2 Hours</option>
                        <option value="3">3 Hours</option>
                    </select>

                    <button type="submit" class="booking-button">
                        Continue Booking
                    </button>
                </form>

                <?php if (!isset($_SESSION['user_id'])): ?>
                    <small class="booking-note">Kamu harus login untuk menyelesaikan reservasi.</small>
                <?php endif; ?>
            </aside>
        </div>
    </main>
<?php endif; ?>

<footer class="footer">
    <p>© 2026 STUDIROOM. Find your space, focus better.</p>
</footer>

</body>
</html>
