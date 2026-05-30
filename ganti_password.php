<?php
require_once 'includes/session.php';
if($_SESSION['role'] != 'penghuni') redirect('index.php');
?>
<!DOCTYPE html>
<html>
<head><title>Ganti Password</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<header>...</header>
<div class="dashboard"><div class="content-wrapper">
    <h2>Ganti Password</h2>
    <?php tampilkan_pesan(); ?>
    <form action="proses_ganti_password.php" method="POST">
        <label>Password Lama</label><input type="password" name="old_password" required>
        <label>Password Baru (min 4 karakter)</label><input type="password" name="new_password" required>
        <label>Konfirmasi</label><input type="password" name="confirm_password" required>
        <button type="submit" class="btn-primary">Ganti</button>
    </form>
    <a href="edit_profile.php">Kembali</a>
</div></div>
</body>
</html>