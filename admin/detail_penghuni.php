<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
if($_SESSION['role'] != 'admin') redirect('../index.php');
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
if(!$user) die('Tidak ditemukan');
$stmt = $pdo->prepare("SELECT * FROM pembayaran WHERE penghuni_id = ? ORDER BY tahun DESC, bulan ASC");
$stmt->execute([$id]);
$payments = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Detail Penghuni</title><link rel="stylesheet" href="../assets/css/style.css"></head>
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
    <h2>Detail Penghuni</h2>
    <div class="card"><div class="card-header"><h4><?= htmlspecialchars($user['nama']) ?></h4></div><div class="card-body">
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Kamar:</strong> <?php $stmt = $pdo->prepare("SELECT nomor_kamar FROM kamar WHERE id=?"); $stmt->execute([$user['kamar_id']]); $k = $stmt->fetch(); echo $k['nomor_kamar']??'Belum'; ?></p>
        <p><strong>Terdaftar:</strong> <?= date('d-m-Y H:i', strtotime($user['created_at'])) ?></p>
    </div></div>
    <h3>Riwayat Pembayaran</h3>
    <table border="1"><thead><tr><th>Tahun</th><th>Bulan</th><th>Status</th><th>Tanggal Bayar</th><th>Jatuh Tempo</th></tr></thead>
    <tbody><?php $bulan_nama=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des']; foreach($payments as $p): ?>
        <tr style="background:<?= $p['status']=='lunas'?'#d4edda':'#fff3cd' ?>"><td><?= $p['tahun'] ?></td><td><?= $bulan_nama[$p['bulan']-1] ?></td><td><?= $p['status']=='lunas'?'Lunas':'Belum' ?></td><td><?= $p['tanggal_bayar']??'-' ?></td><td><?= $p['jatuh_tempo'] ?></td></tr>
    <?php endforeach; ?></tbody></table>
    <a href="daftar_penghuni.php">← Kembali</a>
</div></div>
<footer>
    <div class="footer-content">
        <div class="footer-brand">FEMME MODERN HOUSE</div>
        <p>&copy; 2026 - All Rights Reserved</p>
    </div>
</footer>
</body></html>