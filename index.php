<?php
session_start();
require_once 'includes/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['kamar_id'] = $user['kamar_id'];
        
        if ($user['role'] == 'penghuni') {
            if ($user['kamar_id']) {
                header("Location: dashboard_penghuni.php");
            } else {
                header("Location: pilih_kamar.php");
            }
        } elseif ($user['role'] == 'admin') {
            header("Location: admin/daftar_penghuni.php");
        } elseif ($user['role'] == 'pemilik') {
            header("Location: pemilik/laporan_keuangan.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - FEMME MODERN HOUSE</title>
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

    <div class="login-container">
        <h2>✨ Selamat Datang</h2>
        <p>Login ke Platform Manajemen Kos Putri Terbaik</p>
        
        <?php if($error): ?>
            <div class="alert error">⚠️ <?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <label>📧 Email</label>
            <input type="email" name="email" placeholder="Masukkan email Anda" required>
            <label>🔐 Password</label>
            <input type="password" name="password" placeholder="Masukkan password Anda" required>
            <button type="submit" class="btn-primary btn-block">Login</button>
        </form>
        <hr>
        <div style="background:#fff5f9; padding:15px; border-radius:8px;">
            <p><strong>📋 Akun Demo:</strong></p>
            <p>Penghuni: penghuni1@example.com / penghuni123</p>
            <p>Admin: admin@kos.com / admin123</p>
            <p>Pemilik: pemilik@kos.com / pemilik123</p>
        </div>
        <p>Belum punya akun? <a href="register.php">Daftar sebagai penghuni</a></p>
    </div>

    <footer>
        <div class="footer-content">
            <div class="footer-brand">FEMME MODERN HOUSE</div>
            <p>Kos Putri Modern dengan Fasilitas Lengkap & Terjangkau</p>
            <div class="footer-bottom">&copy; 2026 FEMME MODERN HOUSE - All Rights Reserved</div>
        </div>
    </footer>
</body>
</html>