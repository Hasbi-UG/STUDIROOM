
<?php
session_start();
require_once '../config/database.php';

$message = '';
$resetLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Masukkan alamat email yang valid.';
    } else {
        $stmt = $pdo->prepare(
            "SELECT id FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Pesan umum agar keberadaan akun tidak mudah ditebak.
        $message = 'Jika email terdaftar, tautan reset password akan tersedia.';

        if ($user) {
            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);

            $expiresAt = date('Y-m-d H:i:s', time() + 1800);

            $delete = $pdo->prepare(
                "DELETE FROM password_resets WHERE user_id = ?"
            );
            $delete->execute([$user['id']]);

            $insert = $pdo->prepare(
                "INSERT INTO password_resets
                (user_id, token_hash, expires_at)
                VALUES (?, ?, ?)"
            );

            $insert->execute([
                $user['id'],
                $tokenHash,
                $expiresAt
            ]);

            // Khusus pengujian lokal XAMPP.
            // Pada website online, kirim link ini melalui email.
            $resetLink =
                'http://localhost/STUDIROOM/auth/reset-password.php?token='
                . urlencode($token);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password | STUDIROOM</title>
    <link rel="stylesheet" href="/STUDIROOM/assets/css/auth.css">
</head>
<body class="auth-page">

<div class="auth-layout">

    <section class="auth-visual">
        <div class="visual-top">
            <a href="../index.php" class="auth-logo">
                STUDI<span>ROOM.</span>
            </a>
            <span class="visual-label">ACCOUNT RECOVERY</span>
        </div>

        <div class="visual-content">
            <p class="eyebrow">NO WORRIES</p>
            <h1>A fresh start<br><span>begins here.</span></h1>
            <p class="visual-description">
                Lupa password bukan masalah.
                Ikuti langkah sederhana untuk mendapatkan
                kembali akses akun STUDIROOM.
            </p>
        </div>

        <div class="visual-footer">
            <span>STUDIROOM © 2026</span>
            <span>STUDY SMARTER, EVERY DAY.</span>
        </div>
    </section>

    <main class="auth-main">
        <div class="auth-form-wrap">

            <a href="login.php" class="back-link">
                <span>←</span> Kembali ke login
            </a>

            <div class="form-heading">
                <p class="eyebrow">ACCOUNT RECOVERY</p>
                <h2>Lupa password?</h2>
                <p>
                    Masukkan email yang terhubung dengan akunmu
                    untuk memulai proses reset password.
                </p>
            </div>

            <?php if ($message): ?>
                <div class="auth-alert">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="nama@email.com"
                        autocomplete="email"
                        required
                    >
                </div>

                <button type="submit" class="auth-submit">
                    <span>Kirim permintaan reset</span>
                    <span class="button-arrow">→</span>
                </button>
            </form>

            <?php if ($resetLink): ?>
                <div class="reset-dev-link">
                    <strong>Link reset untuk pengujian lokal:</strong>
                    <p>
                        <a href="<?= htmlspecialchars($resetLink, ENT_QUOTES, 'UTF-8') ?>">
                            Buka halaman buat password baru →
                        </a>
                    </p>
                    <small>
                        Link ini ditampilkan untuk pengembangan lokal.
                        Jangan tampilkan token seperti ini pada website produksi.
                    </small>
                </div>
            <?php endif; ?>

            <p class="auth-legal">
                STUDIROOM · ACCOUNT SUPPORT
            </p>

        </div>
    </main>

</div>

</body>
</html>
