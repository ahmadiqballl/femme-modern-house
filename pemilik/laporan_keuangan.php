<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
if($_SESSION['role'] != 'pemilik') redirect('../index.php');
$tahun = $_GET['tahun'] ?? date('Y');
$stmt = $pdo->prepare("SELECT p.bulan, SUM(k.harga) as total FROM pembayaran p JOIN users u ON p.penghuni_id = u.id JOIN kamar k ON u.kamar_id = k.id WHERE p.status='lunas' AND p.tahun = ? GROUP BY p.bulan ORDER BY p.bulan");
$stmt->execute([$tahun]);
$pendapatan = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
$bulan_nama = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
$total_tahunan = array_sum($pendapatan);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Laporan Keuangan</title>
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
    <h2>📊 Laporan Keuangan</h2>
    <form method="GET" style="margin-bottom: 20px;">
        <select name="tahun">
            <option value="2024" <?= $tahun==2024?'selected':'' ?>>2024</option>
            <option value="2025" <?= $tahun==2025?'selected':'' ?>>2025</option>
            <option value="2026" <?= $tahun==2026?'selected':'' ?>>2026</option>
        </select>
        <button type="submit" class="btn-primary">Tampilkan</button>
    </form>
    <table border="1">
        <thead>
            <tr>
                <th>Bulan</th>
                <th style="text-align:right;">Total Pemasukan</th>
            </tr>
        </thead>
        <tbody>
            <?php for($i=1;$i<=12;$i++): $total = $pendapatan[$i]??0; ?>
            <tr>
                <td><?= $bulan_nama[$i-1] ?></td>
                <td style="text-align:right;">Rp <?= number_format($total,0,',','.') ?></td>
            </tr>
            <?php endfor; ?>
            <tr style="background:#f0f0f0; font-weight:bold;">
                <td>TOTAL TAHUNAN</td>
                <td style="text-align:right;">Rp <?= number_format($total_tahunan,0,',','.') ?></td>
            </tr>
        </tbody>
    </table>
    <div style="margin-top: 20px;">
        <a href="export_pdf.php?tahun=<?= $tahun ?>" class="btn-primary">📥 Export PDF</a>
    </div>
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