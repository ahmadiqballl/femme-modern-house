<?php
session_start();
require_once 'includes/db.php';

if(isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = trim($_POST['nama']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if(empty($nama) || empty($email) || empty($password)) {
        $error = "Semua field wajib diisi.";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid.";
    } elseif(strlen($password) < 4) {
        $error = "Password minimal 4 karakter.";
    } elseif($password !== $confirm) {
        $error = "Konfirmasi password tidak cocok.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0) {
            $error = "Email sudah terdaftar.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, 'penghuni')");
            if($stmt->execute([$nama, $email, $hashed])) {
                $success = "Pendaftaran berhasil! Silakan login.";
                $nama = $email = '';
            } else {
                $error = "Terjadi kesalahan, coba lagi.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar - FEMME MODERN HOUSE</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="navbar">
            <div class="navbar-brand">FEMME MODERN HOUSE</div>
            <div class="navbar-menu">
                <a href="index.php">Login</a>
                <a href="register.php">Daftar</a>
            </div>
        </div>
    </header>

    <div class="register-container">
        <h2>✨ Daftar Penghuni</h2>
        <p>Bergabunglah dengan keluarga besar FEMME MODERN HOUSE</p>
        <?php if($error): ?>
            <div class="alert error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if($success): ?>
            <div class="alert success"><?= htmlspecialchars($success) ?> <a href="index.php">Login</a></div>
        <?php endif; ?>
        <form method="POST">
            <label>👤 Nama Lengkap</label>
            <input type="text" name="nama" value="<?= htmlspecialchars($nama ?? '') ?>" required>
            <label>📧 Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($email ?? '') ?>" required>
            <label>🔐 Password</label>
            <input type="password" name="password" required>
            <label>🔐 Konfirmasi Password</label>
            <input type="password" name="confirm_password" required>
            <button type="submit" class="btn-primary btn-block">Daftar</button>
        </form>
        <p>Sudah punya akun? <a href="index.php">Login di sini</a></p>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-brand">FEMME MODERN HOUSE</div>
            <p>Kos Putri Modern dengan Fasilitas Lengkap & Terjangkau</p>
            <div class="footer-bottom">&copy; 2026 FEMME MODERN HOUSE</div>
        </div>
    </footer>
</body>
</html>