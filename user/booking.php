
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../explore.php');
    exit;
}

$spaceId = filter_input(INPUT_POST, 'space_id', FILTER_VALIDATE_INT);
$date = $_POST['booking_date'] ?? '';
$time = $_POST['start_time'] ?? '';
$duration = filter_input(INPUT_POST, 'duration', FILTER_VALIDATE_INT);

$validTimes = ['08:00','09:00','10:00','11:00','13:00','14:00','15:00','16:00'];
$validDurations = [1, 2, 3];

$dateObject = DateTime::createFromFormat('Y-m-d', $date);
$validDate = $dateObject && $dateObject->format('Y-m-d') === $date;

if (
    !$spaceId ||
    !$validDate ||
    $date < date('Y-m-d') ||
    !in_array($time, $validTimes, true) ||
    !in_array($duration, $validDurations, true)
) {
    die('Data booking tidak valid. <a href="../explore.php">Kembali</a>');
}

$spaceStmt = $pdo->prepare(
    "SELECT id FROM spaces WHERE id = ? AND status = 'active'"
);
$spaceStmt->execute([$spaceId]);

if (!$spaceStmt->fetch()) {
    die('Ruang tidak tersedia.');
}

// Cek jadwal yang bertabrakan.
$start = strtotime($time);
$end = $start + ($duration * 3600);

$check = $pdo->prepare("
    SELECT start_time, duration
    FROM bookings
    WHERE space_id = ?
      AND booking_date = ?
      AND status IN ('pending', 'confirmed')
");

$check->execute([$spaceId, $date]);
$existingBookings = $check->fetchAll();

foreach ($existingBookings as $booking) {
    $existingStart = strtotime($booking['start_time']);
    $existingEnd = $existingStart + ($booking['duration'] * 3600);

    if ($start < $existingEnd && $end > $existingStart) {
        die('Jadwal sudah digunakan. Silakan pilih waktu lain. <a href="../explore.php">Kembali</a>');
    }
}

$insert = $pdo->prepare("
    INSERT INTO bookings
    (user_id, space_id, booking_date, start_time, duration)
    VALUES (?, ?, ?, ?, ?)
");

$insert->execute([
    $_SESSION['user_id'],
    $spaceId,
    $date,
    $time,
    $duration
]);

header('Location: my-bookings.php?success=1');
exit;
