<?php
require_once 'includes/db.php';
require_once 'includes/session.php';
if($_SESSION['role'] != 'penghuni') redirect('index.php');
if($_SESSION['kamar_id']) redirect('dashboard_penghuni.php');

$stmt = $pdo->query("SELECT * FROM kamar WHERE status_isi = 0 ORDER BY id");
$kamars = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pilih Kamar - FEMME MODERN HOUSE</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/script.js" defer></script>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="navbar-brand">FEMME MODERN HOUSE</div>
            <div class="navbar-menu">
                <a href="logout.php">🚪 Logout</a>
            </div>
        </div>
    </header>
    <div class="container">
        <h2>Pilih Kamar Kos</h2>
        <div class="kamar-list">
            <?php foreach($kamars as $kamar): ?>
                <div class="kamar-card">
                    <?php 
                    $foto = 'assets/images/' . htmlspecialchars($kamar['foto']);
                    if(!file_exists($foto)) $foto = 'assets/images/default.jpg';
                    ?>
                    <img src="<?= $foto ?>" alt="Kamar">
                    <h3><?= htmlspecialchars($kamar['nomor_kamar']) ?></h3>
                    <p>Harga: Rp <?= number_format($kamar['harga'],0,',','.') ?> / bulan</p>
                    <button class="detail-btn btn-primary" data-id="<?= $kamar['id'] ?>">Lihat Detail</button>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div id="modal-detail" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="detail-info"></div>
            <button id="pilih-kamar-btn" class="btn-primary">Pilih Kamar Ini</button>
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