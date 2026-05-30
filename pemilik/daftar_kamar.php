<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/fungsi.php';
if($_SESSION['role'] != 'pemilik') redirect('../index.php');

$stmt = $pdo->prepare("SELECT k.*, COUNT(u.id) as penghuni_aktif FROM kamar k LEFT JOIN users u ON k.id = u.kamar_id GROUP BY k.id ORDER BY k.nomor_kamar");
$stmt->execute();
$kamars = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Kamar - FEMME MODERN HOUSE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<header>
    <div class="navbar">
        <div class="navbar-brand">FEMME MODERN HOUSE - PEMILIK</div>
        <div class="navbar-menu">
            <a href="laporan_keuangan.php">📊 Laporan</a>
            <a href="daftar_kamar.php">🏠 Kamar</a>
            <a href="daftar_penghuni.php">👥 Penghuni</a>
            <a href="notifikasi.php">🔔 Notifikasi</a>
            <a href="../logout.php">🚪 Logout</a>
        </div>
    </div>
</header>

<div class="dashboard">
    <div class="content-wrapper">
        <h2>🏠 Daftar Kamar</h2>
        
        <table border="1">
            <thead>
                <tr>
                    <th>No. Kamar</th>
                    <th>Deskripsi</th>
                    <th>Harga/Bulan</th>
                    <th>Status</th>
                    <th>Penghuni</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($kamars as $k): ?>
                    <tr style="background:<?= $k['status_isi']==1?'#d4edda':'#fff3cd' ?>">
                        <td><strong><?= htmlspecialchars($k['nomor_kamar']) ?></strong></td>
                        <td><?= htmlspecialchars(substr($k['deskripsi']??'', 0, 50)) ?></td>
                        <td>Rp <?= number_format($k['harga'], 0, ',', '.') ?></td>
                        <td>
                            <?php if($k['status_isi'] == 1): ?>
                                <span style="background:#28a745; color:white; padding:5px 10px; border-radius:3px;">✓ Terisi</span>
                            <?php else: ?>
                                <span style="background:#ffc107; color:black; padding:5px 10px; border-radius:3px;">⊘ Kosong</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $k['penghuni_aktif'] ?> penghuni</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <p><strong>Total Kamar:</strong> <?= count($kamars) ?> unit</p>
            <p><strong>Kamar Terisi:</strong> <?= count(array_filter($kamars, fn($k) => $k['status_isi'] == 1)) ?> unit</p>
            <p><strong>Kamar Kosong:</strong> <?= count(array_filter($kamars, fn($k) => $k['status_isi'] == 0)) ?> unit</p>
        </div>

        <a href="laporan_keuangan.php" class="btn-secondary">← Kembali</a>
    </div>
</div>

<footer>
    <div class="footer-content">
        <div class="footer-brand">FEMME MODERN HOUSE</div>
        <p>&copy; 2026 - All Rights Reserved</p>
    </div>
</footer>
</body>
</html>
