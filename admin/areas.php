
<?php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $name = trim($_POST['name'] ?? '');
        $category = $_POST['category'] ?? '';
        $description = trim($_POST['description'] ?? '');
        $capacity = filter_input(INPUT_POST, 'capacity', FILTER_VALIDATE_INT);
        $facilities = trim($_POST['facilities'] ?? '');
        $image = trim($_POST['image'] ?? '');

        if (
            $name === '' || $description === '' || !$capacity ||
            !in_array($category, ['Individual Study', 'Group Study'], true)
        ) {
            $error = 'Periksa kembali data ruang.';
        } else {
            $stmt = $pdo->prepare("
                INSERT INTO spaces
                (name, category, description, capacity, facilities, image)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $name, $category, $description, $capacity, $facilities, $image
            ]);

            header('Location: areas.php?added=1');
            exit;
        }
    }

    if ($action === 'toggle') {
        $id = filter_input(INPUT_POST, 'space_id', FILTER_VALIDATE_INT);

        if ($id) {
            $stmt = $pdo->prepare("
                UPDATE spaces
                SET status = IF(status = 'active', 'inactive', 'active')
                WHERE id = ?
            ");
            $stmt->execute([$id]);
        }

        header('Location: areas.php');
        exit;
    }
}

$spaces = $pdo->query("SELECT * FROM spaces ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manage Spaces | STUDIROOM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>

<nav class="navbar">
    <a href="../index.php" class="logo">STUDI<span>ROOM.</span></a>
    <div class="nav-links">
        <a href="dashboard.php">Dashboard</a>
        <a href="areas.php" class="active">Manage Spaces</a>
        <a href="bookings.php">Bookings</a>
    </div>
    <div class="nav-auth">
        <a href="../auth/logout.php" class="btn-primary">Logout</a>
    </div>
</nav>

<main class="dashboard-container">
    <div class="dashboard-heading">
        <h1>Manage Spaces</h1>
        <p>Tambahkan dan kelola ruang belajar STUDIROOM.</p>
    </div>

    <?php if ($error): ?>
        <div class="auth-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['added'])): ?>
        <div class="auth-success">Ruang baru berhasil ditambahkan.</div>
    <?php endif; ?>

    <section class="dashboard-panel">
        <h2>Add New Space</h2>

        <form method="POST" class="space-form">
            <input type="hidden" name="action" value="add">

            <label>Space Name</label>
            <input name="name" required>

            <label>Category</label>
            <select name="category" required>
                <option value="Individual Study">Individual Study</option>
                <option value="Group Study">Group Study</option>
            </select>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Capacity</label>
            <input type="number" name="capacity" min="1" required>

            <label>Facilities</label>
            <input name="facilities" placeholder="Wi-Fi, Power Outlet">

            <label>Image URL</label>
            <input type="url" name="image" placeholder="https://...">

            <button class="admin-confirm" type="submit">Add Space</button>
        </form>
    </section>

    <section class="dashboard-panel">
        <h2>Existing Spaces</h2>

        <div class="table-scroll">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($spaces as $space): ?>
                    <tr>
                        <td><?= htmlspecialchars($space['name']) ?></td>
                        <td><?= htmlspecialchars($space['category']) ?></td>
                        <td><?= (int)$space['capacity'] ?></td>
                        <td><?= htmlspecialchars($space['status']) ?></td>
                        <td>
                            <form method="POST">
                                <input type="hidden" name="action" value="toggle">
                                <input type="hidden" name="space_id"
                                       value="<?= (int)$space['id'] ?>">
                                <button class="admin-confirm" type="submit">
                                    <?= $space['status'] === 'active' ? 'Deactivate' : 'Activate' ?>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

</body>
</html>
