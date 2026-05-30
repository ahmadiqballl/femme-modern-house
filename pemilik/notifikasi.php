<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/fungsi.php';
if($_SESSION['role'] != 'pemilik') redirect('../index.php');

$user_id = $_SESSION['user_id'];

// Get pemilik ID from users table
$stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'pemilik' LIMIT 1");
$stmt->execute();
$pemilik = $stmt->fetch();
$pemilik_id = $pemilik['id'] ?? null;

if(isset($_GET['read_notif'])) {
    $pdo->prepare("UPDATE notifikasi SET dibaca = 1 WHERE id = ?")->execute([$_GET['read_notif']]);
    redirect('notifikasi.php');
}

// Get all notifications for pemilik
$stmt = $pdo->prepare("SELECT * FROM notifikasi WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$pemilik_id]);
$notifikasi = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM notifikasi WHERE user_id = ? AND dibaca = 0 ORDER BY created_at DESC");
$stmt->execute([$pemilik_id]);
$notifikasi_baru = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Notifikasi - FEMME MODERN HOUSE</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .notif-item {
            background: white;
            border: 1px solid #ddd;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 5px;
            border-left: 4px solid #0066cc;
        }
        .notif-item.dibaca {
            background: #f9f9f9;
            border-left-color: #999;
        }
        .notif-item p {
            margin: 10px 0;
            line-height: 1.5;
        }
        .notif-time {
            color: #666;
            font-size: 12px;
        }
    </style>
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
        <h2>🔔 Notifikasi</h2>
        
        <div style="margin-bottom: 20px;">
            <p><strong>Notifikasi Baru: <span style="background:#ff6b6b; color:white; padding:3px 8px; border-radius:3px;"><?= count($notifikasi_baru) ?></span></strong></p>
        </div>

        <?php if(count($notifikasi) > 0): ?>
            <?php foreach($notifikasi as $n): ?>
                <div class="notif-item <?= $n['dibaca']==1?'dibaca':'' ?>">
                    <p><?= htmlspecialchars($n['pesan']) ?></p>
                    <small class="notif-time">
                        📅 <?= date('d-m-Y H:i', strtotime($n['created_at'])) ?>
                        <?php if($n['dibaca'] == 0): ?>
                            | <a href="?read_notif=<?= $n['id'] ?>">Tandai dibaca</a>
                        <?php else: ?>
                            | <span style="color:#999;">✓ Sudah dibaca</span>
                        <?php endif; ?>
                    </small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div style="text-align:center; padding:40px; color:#999;">
                <p>📭 Tidak ada notifikasi</p>
            </div>
        <?php endif; ?>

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
