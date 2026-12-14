
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: my-bookings.php');
    exit;
}

$bookingId = filter_input(INPUT_POST, 'booking_id', FILTER_VALIDATE_INT);

if ($bookingId) {
    $stmt = $pdo->prepare("
        UPDATE bookings
        SET status = 'cancelled'
        WHERE id = ?
          AND user_id = ?
          AND status IN ('pending', 'confirmed')
    ");

    $stmt->execute([$bookingId, $_SESSION['user_id']]);
}

header('Location: my-bookings.php');
exit;
