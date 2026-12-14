
<?php
session_start();
require_once '../config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Email dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header('Location: ../admin/dashboard.php');
            } else {
                header('Location: ../explore.php');
            }
            exit;
        } else {
            $error = 'Email atau password yang kamu masukkan salah.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | STUDIROOM</title>
    <link rel="stylesheet" href="/STUDIROOM/assets/css/auth.css">
</head>
<body class="auth-page">

<div class="auth-layout">

    <section class="auth-visual">
        <div class="visual-top">
            <a href="../index.php" class="auth-logo">
                STUDI<span>ROOM.</span>
            </a>
            <span class="visual-label">YOUR SPACE, YOUR FOCUS</span>
        </div>

        <div class="visual-content">
            <p class="eyebrow">A BETTER WAY TO STUDY</p>

            <h1>
                Find your space.<br>
                <span>Focus better.</span>
            </h1>

            <p class="visual-description">
                Temukan tempat belajar yang nyaman,
                atur waktu, dan fokus pada hal yang
                benar-benar penting.
            </p>

            <div class="visual-note">
                <span class="note-line"></span>
                <p>Make room for better ideas.</p>
            </div>
        </div>

        <div class="visual-footer">
            <span>STUDIROOM © 2026</span>
            <span>STUDY SMARTER, EVERY DAY.</span>
        </div>
    </section>

    <main class="auth-main">

        <div class="auth-form-wrap">

            <a href="../index.php" class="back-link">
                <span>←</span> Kembali ke beranda
            </a>

            <div class="form-heading">
                <p class="eyebrow">WELCOME BACK</p>
                <h2>Senang melihatmu lagi.</h2>
                <p>Masuk ke akunmu untuk melanjutkan aktivitas.</p>
            </div>

            <?php if ($error): ?>
                <div class="auth-alert">
                    <?= htmlspecialchars($error) ?>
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
                        value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <div class="password-heading">
                        <label for="password">Password</label>
                        <a href="forgot-password.php">Lupa password?</a>
                    </div>

                    <div class="password-field">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Masukkan password"
                            autocomplete="current-password"
                            required
                        >

                        <button
                            type="button"
                            class="password-toggle"
                            data-toggle-password="password"
                            aria-label="Lihat password"
                            aria-pressed="false"
                        >
                            Lihat
                        </button>
                    </div>
                </div>

                <button type="submit" class="auth-submit">
                    <span>Masuk ke akun</span>
                    <span class="button-arrow">→</span>
                </button>

            </form>

            <div class="auth-bottom">
                <p>Belum punya akun?
                    <a href="register.php">Daftar sekarang</a>
                </p>
            </div>

            <p class="auth-legal">
                Dengan masuk, kamu dapat menggunakan layanan STUDIROOM
                sesuai ketentuan yang berlaku.
            </p>

        </div>
    </main>

</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
