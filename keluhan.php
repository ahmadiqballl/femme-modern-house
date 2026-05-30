<?php
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/fungsi.php';
if($_SESSION['role'] != 'penghuni') redirect('index.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = trim($_POST['judul']);
    $deskripsi = trim($_POST['deskripsi']);
    $foto = '';
    if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target = 'assets/uploads/';
        if(!is_dir($target)) mkdir($target, 0777, true);
        $foto = time().'_'.basename($_FILES['foto']['name']);
        move_uploaded_file($_FILES['foto']['tmp_name'], $target.$foto);
    }
    $stmt = $pdo->prepare("INSERT INTO keluhan (penghuni_id, judul, deskripsi, foto) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $judul, $deskripsi, $foto]);
    $_SESSION['success'] = "Keluhan berhasil dikirim.";
    redirect('dashboard_penghuni.php');
}
?>
<!DOCTYPE html>
<html>
<head><title>Buat Keluhan - FEMME MODERN HOUSE</title><link rel="stylesheet" href="assets/css/style.css"></head>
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
    <h2>🐛 Form Pengajuan Keluhan</h2>
    <?php tampilkan_pesan(); ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Judul</label><input type="text" name="judul" required>
        <label>Deskripsi</label><textarea name="deskripsi" rows="5" required></textarea>
        <label>Foto (opsional)</label><input type="file" name="foto" accept="image/*">
        <button type="submit" class="btn-primary">Kirim Keluhan</button>
    </form>
    <a href="dashboard_penghuni.php">← Kembali</a>
</div></div>
<footer>
    <div class="footer-content">
        <div class="footer-brand">FEMME MODERN HOUSE</div>
        <p>&copy; 2026 - All Rights Reserved</p>
    </div>
</footer>
</body>
</html>