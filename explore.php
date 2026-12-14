

<?php
session_start();
require_once 'config/database.php';

$stmt = $pdo->query("SELECT * FROM spaces WHERE status = 'active' ORDER BY id DESC");
$spaces = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Explore Spaces | STUDIROOM</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>
<body>

<nav class="navbar">
    <a href="index.php" class="logo">STUDI<span>ROOM.</span></a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="explore.php" class="active">Explore</a>
        <a href="index.php#about">About</a>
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

<section class="explore-hero">
    <p class="hero-eyebrow">YOUR NEXT STUDY SPOT</p>
    <h1>Find a space that<br>fits your focus.</h1>
    <p>Explore pilihan ruang belajar yang tersedia.</p>
</section>

<main class="explore-container">
    <div class="explore-toolbar">
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Search study spaces...">
        </div>

        <div class="filter-group">
            <button class="filter-btn active" data-filter="all">All Spaces</button>
            <button class="filter-btn" data-filter="individual">Individual</button>
            <button class="filter-btn" data-filter="group">Group Study</button>
        </div>
    </div>

    <div class="results-heading">
        <h2>Available Spaces</h2>
        <span id="resultCount"><?= count($spaces) ?> spaces found</span>
    </div>

    <div class="space-grid" id="spaceGrid">
        <?php foreach ($spaces as $space): ?>
            <?php
                $category = strtolower($space['category']);
                $filterCategory = str_contains($category, 'group') ? 'group' : 'individual';
            ?>

            <article class="space-card"
                data-name="<?= htmlspecialchars($space['name']) ?>"
                data-category="<?= $filterCategory ?>">

                <div class="space-image">
                    <img src="<?= htmlspecialchars($space['image']) ?>"
                         alt="<?= htmlspecialchars($space['name']) ?>">
                    <span class="space-tag"><?= htmlspecialchars($space['category']) ?></span>
                </div>

                <div class="space-info">
                    <h3><?= htmlspecialchars($space['name']) ?></h3>
                    <p><?= htmlspecialchars($space['description']) ?></p>

                    <div class="space-meta">
                        <span><?= (int)$space['capacity'] ?> Person(s) max</span>
                    </div>

                    <a href="detail.php?seat=<?= (int)$space['id'] ?>" class="space-link">
                        View Details →
                    </a>
                </div>
            </article>
        <?php endforeach; ?>
    </div>

    <div class="empty-state" id="emptyState" style="display:none;">
        <h3>No spaces found</h3>
        <p>Try another search keyword.</p>
    </div>
</main>

<footer class="footer">
    <p>© 2026 STUDIROOM. Find your space, focus better.</p>
</footer>

</body>
</html>
