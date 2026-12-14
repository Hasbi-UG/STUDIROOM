
<?php
session_start();
require_once '../config/database.php';

$error = '';
$success = '';

$token = $_GET['token'] ?? $_POST['token'] ?? '';
$tokenHash = hash('sha256', $token);

$stmt = $pdo->prepare(
    "SELECT * FROM password_resets
     WHERE token_hash = ? AND expires_at > NOW()
     LIMIT 1"
);
$stmt->execute([$tokenHash]);
$reset = $stmt->fetch();

if (!$reset) {
    $error = 'Link reset password tidak valid atau sudah kedaluwarsa.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($password) < 8) {
        $error = 'Password minimal harus 8 karakter.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Konfirmasi password tidak sama.';
    } else {
        $newPassword = password_hash($password, PASSWORD_DEFAULT);

        $update = $pdo->prepare(
            "UPDATE users SET password = ? WHERE id = ?"
        );
        $update->execute([
            $newPassword,
            $reset['user_id']
        ]);

        $delete = $pdo->prepare(
            "DELETE FROM password_resets WHERE user_id = ?"
        );
        $delete->execute([$reset['user_id']]);

        $success = 'Password berhasil diperbarui. Silakan login kembali.';
        $reset = false;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | STUDIROOM</title>
    <link rel="stylesheet" href="/STUDIROOM/assets/css/auth.css">
</head>
<body class="auth-page">

<div class="auth-layout">

    <section class="auth-visual">
        <div class="visual-top">
            <a href="../index.php" class="auth-logo">
                STUDI<span>ROOM.</span>
            </a>
            <span class="visual-label">NEW PASSWORD</span>
        </div>

        <div class="visual-content">
            <p class="eyebrow">ONE MORE STEP</p>
            <h1>Secure your<br><span>account.</span></h1>
            <p class="visual-description">
                Buat password baru yang kuat agar akunmu
                tetap aman dan bisa digunakan kembali.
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
                <p class="eyebrow">CREATE NEW PASSWORD</p>
                <h2>Buat password baru.</h2>
                <p>Gunakan minimal 8 karakter untuk password barumu.</p>
            </div>

            <?php if ($error): ?>
                <div class="auth-alert">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="auth-success">
                    <?= htmlspecialchars($success) ?>
                </div>
                <a href="login.php" class="auth-submit success-link">
                    <span>Kembali ke login</span>
                    <span class="button-arrow">→</span>
                </a>

            <?php elseif ($reset): ?>

                <form method="POST" class="auth-form">
                    <input type="hidden" name="token"
                        value="<?= htmlspecialchars($token, ENT_QUOTES, 'UTF-8') ?>">

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <div class="password-field">
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button"
                                class="password-toggle"
                                data-toggle-password="password">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Konfirmasi Password</label>
                        <div class="password-field">
                            <input
                                type="password"
                                id="confirm_password"
                                name="confirm_password"
                                placeholder="Ulangi password baru"
                                minlength="8"
                                autocomplete="new-password"
                                required
                            >
                            <button type="button"
                                class="password-toggle"
                                data-toggle-password="confirm_password">
                                Lihat
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="auth-submit">
                        <span>Simpan password baru</span>
                        <span class="button-arrow">→</span>
                    </button>
                </form>

            <?php endif; ?>

        </div>
    </main>

</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
