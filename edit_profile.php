<?php
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/fungsi.php';
if($_SESSION['role'] != 'penghuni') redirect('index.php');
$stmt = $pdo->prepare("SELECT nama, email FROM users WHERE id=?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html>
<head><title>Edit Profil</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<header>
    <div class="navbar">
        <div class="navbar-brand">FEMME MODERN HOUSE</div>
        <div class="navbar-menu">
            <a href="dashboard_penghuni.php">🏠 Dashboard</a>
            <a href="pembayaran.php">💳 Pembayaran</a>
            <a href="keluhan.php">📝 Keluhan</a>
            <a href="edit_profile.php">👤 Profil</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</header>
<div class="dashboard"><div class="content-wrapper">
    <h2>Edit Profil</h2>
    <?php tampilkan_pesan(); ?>
    <form action="proses_edit_profile.php" method="POST">
        <label>Nama</label><input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>
        <label>Email</label><input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
        <button type="submit" class="btn-primary">Simpan</button>
    </form>
    <a href="ganti_password.php">Ganti Password</a> | <a href="dashboard_penghuni.php">Kembali</a>
</div></div>
<footer>
    <div class="footer-content">
        <div class="footer-brand">FEMME MODERN HOUSE</div>
        <p>&copy; 2026 - All Rights Reserved</p>
    </div>
</footer>
</body>
</html>