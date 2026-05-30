<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/fungsi.php';
if($_SESSION['role'] != 'admin') redirect('../index.php');

$penghunis = $pdo->query("SELECT u.*, k.nomor_kamar as kamar_nama FROM users u LEFT JOIN kamar k ON u.kamar_id = k.id WHERE u.role = 'penghuni' ORDER BY u.id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Daftar Penghuni - Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body>
<header><div class="navbar"><div class="navbar-brand">FEMME MODERN HOUSE - ADMIN</div><div class="navbar-menu"><a href="daftar_penghuni.php">👥 Penghuni</a><a href="kelola_kamar.php">🏠 Kamar</a><a href="kelola_keluhan.php">📝 Keluhan</a><a href="../logout.php">🚪 Logout</a></div></div></header>
<div class="dashboard"><div class="content-wrapper"><h2>👥 Daftar Penghuni</h2>
<table border="1"><thead><tr><th>ID</th><th>Nama</th><th>Email</th><th>Kamar</th><th>Aksi</th></tr></thead>
<tbody><?php foreach($penghunis as $p): ?><tr><td><?= $p['id'] ?></td><td><?= htmlspecialchars($p['nama']) ?></td><td><?= htmlspecialchars($p['email']) ?></td><td><?= $p['kamar_nama']??'<i>Belum</i>' ?></td><td><a href="detail_penghuni.php?id=<?= $p['id'] ?>" class="btn-small btn-primary">Detail</a></td></tr><?php endforeach; ?></tbody></table>
<a href="../index.php">← Kembali</a></div></div>
<footer>
    <div class="footer-content">
        <div class="footer-brand">FEMME MODERN HOUSE</div>
        <p>&copy; 2026 - All Rights Reserved</p>
    </div>
</footer>
</body></html>