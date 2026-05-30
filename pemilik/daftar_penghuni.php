<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/fungsi.php';
if($_SESSION['role'] != 'pemilik') redirect('../index.php');

$stmt = $pdo->prepare("
    SELECT u.id, u.nama, u.email, k.nomor_kamar, k.harga, u.created_at
    FROM users u 
    LEFT JOIN kamar k ON u.kamar_id = k.id 
    WHERE u.role = 'penghuni' 
    ORDER BY u.created_at DESC
");
$stmt->execute();
$penghuni = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Penghuni - FEMME MODERN HOUSE</title>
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
        <h2>👥 Daftar Penghuni</h2>
        
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Kamar</th>
                    <th>Harga</th>
                    <th>Tanggal Bergabung</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($penghuni) > 0): ?>
                    <?php foreach($penghuni as $p): ?>
                        <tr>
                            <td><?= $p['id'] ?></td>
                            <td><strong><?= htmlspecialchars($p['nama']) ?></strong></td>
                            <td><?= htmlspecialchars($p['email']) ?></td>
                            <td>
                                <?php if($p['nomor_kamar']): ?>
                                    <span style="background:#28a745; color:white; padding:3px 8px; border-radius:3px;"><?= htmlspecialchars($p['nomor_kamar']) ?></span>
                                <?php else: ?>
                                    <span style="color:#999;">Belum memilih</span>
                                <?php endif; ?>
                            </td>
                            <td><?php if($p['harga']): ?>Rp <?= number_format($p['harga'], 0, ',', '.') ?><?php else: ?>—<?php endif; ?></td>
                            <td><?= date('d-m-Y', strtotime($p['created_at'])) ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" style="text-align:center; color:#999;">Tidak ada penghuni</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <p><strong>Total Penghuni:</strong> <?= count($penghuni) ?> orang</p>
            <p><strong>Penghuni Aktif (Memiliki Kamar):</strong> <?= count(array_filter($penghuni, fn($p) => $p['nomor_kamar'] !== null)) ?> orang</p>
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
