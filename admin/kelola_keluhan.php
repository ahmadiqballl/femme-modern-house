<?php
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/fungsi.php';
if($_SESSION['role'] != 'admin') redirect('../index.php');

if(isset($_POST['update_status'])) {
    $keluhan_id = $_POST['keluhan_id'];
    $status = $_POST['status'];
    $pdo->prepare("UPDATE keluhan SET status = ? WHERE id = ?")->execute([$status, $keluhan_id]);
    $stmt = $pdo->prepare("SELECT penghuni_id FROM keluhan WHERE id = ?");
    $stmt->execute([$keluhan_id]);
    $get = $stmt->fetch();
    $pesan = "Keluhan Anda (ID $keluhan_id) status berubah menjadi $status";
    $pdo->prepare("INSERT INTO notifikasi (user_id, pesan) VALUES (?, ?)")->execute([$get['penghuni_id'], $pesan]);
    redirect('kelola_keluhan.php');
}

$keluhans = $pdo->query("SELECT k.*, u.nama as penghuni_nama FROM keluhan k JOIN users u ON k.penghuni_id = u.id ORDER BY k.created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Kelola Keluhan</title><link rel="stylesheet" href="../assets/css/style.css"></head>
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
    <h2>Kelola Keluhan</h2>
    <table border="1"><thead><tr><th>Penghuni</th><th>Judul</th><th>Deskripsi</th><th>Gambar</th><th>Status</th><th>Aksi</th></tr></thead>
    <tbody><?php foreach($keluhans as $kel): ?>
        <tr><td><?= htmlspecialchars($kel['penghuni_nama']) ?></td><td><strong><?= htmlspecialchars($kel['judul']) ?></strong></td><td><?= nl2br(htmlspecialchars(substr($kel['deskripsi'],0,50))) ?>...</td><td><?php if($kel['foto']): ?><img src="../assets/uploads/<?= htmlspecialchars($kel['foto']) ?>" width="50" height="50" style="object-fit:cover;" alt="Keluhan"> <?php else: ?>Tidak ada<?php endif; ?></td>
        <td><span class="badge-<?= $kel['status']=='pending'?'warning':($kel['status']=='dibaca'?'info':'success') ?>"><?= ucfirst($kel['status']) ?></span></td>
        <td><form method="POST"><input type="hidden" name="keluhan_id" value="<?= $kel['id'] ?>"><select name="status"><option value="pending" <?= $kel['status']=='pending'?'selected':'' ?>>Pending</option><option value="dibaca" <?= $kel['status']=='dibaca'?'selected':'' ?>>Dibaca</option><option value="selesai" <?= $kel['status']=='selesai'?'selected':'' ?>>Selesai</option></select><button type="submit" name="update_status" class="btn-small btn-primary">Update</button></form></td></tr>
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