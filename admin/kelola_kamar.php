<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/fungsi.php';
if($_SESSION['role'] != 'admin') redirect('../index.php');

if(isset($_POST['tambah'])) {
    $pdo->prepare("INSERT INTO kamar (nomor_kamar, deskripsi, foto, harga) VALUES (?,?,?,?)")->execute([$_POST['nomor_kamar'], $_POST['deskripsi'], 'default.jpg', $_POST['harga']]);
    redirect('kelola_kamar.php');
}
if(isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    $cek = $pdo->prepare("SELECT status_isi FROM kamar WHERE id=?")->execute([$id])->fetch();
    if($cek && $cek['status_isi']==1) { $_SESSION['error']="Kamar sedang terisi, tidak bisa dihapus"; redirect('kelola_kamar.php'); }
    $pdo->prepare("DELETE FROM kamar WHERE id=?")->execute([$id]);
    redirect('kelola_kamar.php');
}
$kamars = $pdo->query("SELECT * FROM kamar ORDER BY id")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Kelola Kamar</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<header>
    <div class="navbar">
        <div class="navbar-brand">FEMME MODERN HOUSE - ADMIN</div>
        <div class="navbar-menu">
            <a href="daftar_penghuni.php">👥 Penghuni</a>
            <a href="kelola_kamar.php">🏠 Kamar</a>
            <a href="kelola_keluhan.php">📝 Keluhan</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>
</header>
<div class="dashboard"><div class="content-wrapper">
    <h2>Kelola Kamar</h2>
    <?php tampilkan_pesan(); ?>
    <div class="card"><div class="card-header"><h4>Tambah Kamar</h4></div><div class="card-body">
        <form method="POST"><input type="text" name="nomor_kamar" placeholder="Nomor Kamar" required><textarea name="deskripsi" placeholder="Deskripsi"></textarea><input type="number" name="harga" placeholder="Harga" required><button type="submit" name="tambah" class="btn-primary">Tambah</button></form>
    </div></div>
    <h3>Daftar Kamar</h3>
    <table border="1"><thead><tr><th>ID</th><th>Nomor</th><th>Deskripsi</th><th>Harga</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody><?php foreach($kamars as $k): ?><tr><td><?= $k['id'] ?></td><td><?= htmlspecialchars($k['nomor_kamar']) ?></td><td><?= htmlspecialchars(substr($k['deskripsi'],0,30)) ?>...</td><td>Rp <?= number_format($k['harga'],0,',','.') ?></td><td><?= $k['status_isi']?'Terisi':'Kosong' ?></td><td><a href="?hapus=<?= $k['id'] ?>" onclick="return confirm('Yakin?')" class="btn-small btn-danger">Hapus</a></td></tr><?php endforeach; ?></tbody></table>
    <a href="daftar_penghuni.php">← Kembali</a>
</div></div>
<footer>
    <div class="footer-content">
        <div class="footer-brand">FEMME MODERN HOUSE</div>
        <p>&copy; 2026 - All Rights Reserved</p>
    </div>
</footer>
</body></html>