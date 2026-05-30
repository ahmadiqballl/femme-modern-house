<?php
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/fungsi.php';
if($_SESSION['role'] != 'penghuni') redirect('index.php');

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT p.*, k.harga 
    FROM pembayaran p 
    JOIN users u ON p.penghuni_id = u.id 
    JOIN kamar k ON u.kamar_id = k.id 
    WHERE p.penghuni_id = ? 
    ORDER BY p.tahun DESC, p.bulan ASC
");
$stmt->execute([$user_id]);
$pembayaran_list = $stmt->fetchAll();
$bulan_nama = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pembayaran - FEMME MODERN HOUSE</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header>
    <div class="navbar">
        <div class="navbar-brand">FEMME MODERN HOUSE</div>
        <div class="navbar-menu">
            <a href="dashboard_penghuni.php">🏠 Dashboard</a>
            <a href="pembayaran.php">💳 Pembayaran</a>
            <a href="keluhan.php">📝 Keluhan</a>
            <a href="edit_profile.php">👤 Profil</a>
            <a href="logout.php">🚪 Logout</a>
        </div>
    </div>
</header>
<div class="dashboard">
    <div class="content-wrapper">
        <h2>💳 Daftar Pembayaran</h2>
        <table border="1">
            <thead><tr><th>Bulan</th><th>Tahun</th><th>Nominal</th><th>Status</th><th>Jatuh Tempo</th><th>Tanggal Bayar</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php foreach($pembayaran_list as $p): ?>
                <tr style="background:<?= $p['status']=='lunas'?'#d4edda':($p['status']=='ditolak'?'#f8d7da':'#fff3cd') ?>">
                    <td><?= $bulan_nama[$p['bulan']-1] ?></td>
                    <td><?= $p['tahun'] ?></td>
                    <td>Rp <?= number_format($p['harga']??0,0,',','.') ?></td>
                    <td><?php if($p['status']=='lunas') echo '<span class="badge-success">✓ Lunas</span>'; else echo '<span class="badge-warning">⏳ Belum</span>'; ?></td>
                    <td><?= $p['jatuh_tempo'] ?></td>
                    <td><?= $p['tanggal_bayar']??'—' ?></td>
                    <td><?php if($p['status']=='belum'): ?><button onclick="bayar(<?= $p['id'] ?>, '<?= $bulan_nama[$p['bulan']-1] ?>')" class="btn-small btn-primary">Bayar</button><?php else: ?>—<?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <a href="dashboard_penghuni.php" class="btn-secondary">← Kembali</a>
    </div>
</div>

<div id="qris-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h3 style="text-align:center;">💳 Scan QRIS untuk bulan <span id="bulan-terpilih"></span></h3>
        <div style="text-align:center;"><img src="assets/images/qris.png" alt="QRIS" width="200"></div>
        <p style="text-align:center;">Setelah pembayaran, klik tombol di bawah.</p>
        <button id="konfirmasi-bayar" class="btn-primary btn-block">✓ Sudah Bayar (Simulasi)</button>
    </div>
</div>

<footer>
    <div class="footer-content">
        <div class="footer-brand">FEMME MODERN HOUSE</div>
        <p>&copy; 2026 - All Rights Reserved</p>
    </div>
</footer>
<script>
const modal = document.getElementById('qris-modal');
const span = document.querySelector('#qris-modal .close');
const konfirmasiBtn = document.getElementById('konfirmasi-bayar');
let currentPembayaranId = null;

function bayar(id, bulan) {
    currentPembayaranId = id;
    document.getElementById('bulan-terpilih').innerText = bulan;
    modal.style.display = 'block';
}

span.onclick = () => modal.style.display = 'none';
window.onclick = (e) => { if(e.target == modal) modal.style.display = 'none'; }

konfirmasiBtn.addEventListener('click', function() {
    fetch('proses_bayar.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `pembayaran_id=${currentPembayaranId}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) { alert('✓ Pembayaran berhasil!'); location.reload(); }
        else alert('⚠️ Gagal: '+data.message);
    });
});
</script>
</body>
</html>