<?php
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/fungsi.php';
if($_SESSION['role'] != 'penghuni') redirect('index.php');
$user_id = $_SESSION['user_id'];
$kamar_id = $_SESSION['kamar_id'];
if(!$kamar_id) redirect('pilih_kamar.php');

$stmt = $pdo->prepare("SELECT * FROM kamar WHERE id = ?");
$stmt->execute([$kamar_id]);
$kamar = $stmt->fetch();

$tahun = date('Y');
$stmt = $pdo->prepare("SELECT * FROM pembayaran WHERE penghuni_id = ? AND tahun = ? ORDER BY bulan");
$stmt->execute([$user_id, $tahun]);
$pembayaran = $stmt->fetchAll();
if(!$pembayaran) {
    for($b=1;$b<=12;$b++) {
        $jatuh = date('Y-m-d', strtotime("$tahun-$b-10"));
        $pdo->prepare("INSERT INTO pembayaran (penghuni_id, bulan, tahun, status, jatuh_tempo) VALUES (?,?,?, 'belum', ?)")->execute([$user_id, $b, $tahun, $jatuh]);
    }
    $stmt->execute([$user_id, $tahun]);
    $pembayaran = $stmt->fetchAll();
}

$stmt = $pdo->prepare("SELECT * FROM notifikasi WHERE user_id = ? AND dibaca = 0 ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$notifs = $stmt->fetchAll();

if(isset($_GET['read_notif'])) {
    $pdo->prepare("UPDATE notifikasi SET dibaca = 1 WHERE id = ?")->execute([$_GET['read_notif']]);
    redirect('dashboard_penghuni.php');
}

$cek = $pdo->prepare("SELECT * FROM pembayaran WHERE penghuni_id = ? AND status = 'belum' AND jatuh_tempo < CURDATE()");
$cek->execute([$user_id]);
$telat = $cek->fetchAll();
$bulan_nama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
foreach($telat as $t) {
    $notif_cek = $pdo->prepare("SELECT id FROM notifikasi WHERE user_id = ? AND pesan LIKE ? AND DATE(created_at) = CURDATE()");
    $notif_cek->execute([$user_id, "%Bulan {$t['bulan']}%"]);
    if($notif_cek->rowCount() == 0) {
        $pesan = "Tagihan bulan {$bulan_nama[$t['bulan']-1]} sudah melewati jatuh tempo. Segera bayar!";
        generate_notifikasi($user_id, $pesan, $pdo);
    }
}

$stmt = $pdo->prepare("SELECT * FROM keluhan WHERE penghuni_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$keluhans = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dashboard - FEMME MODERN HOUSE</title>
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
        <h2>👋 Selamat datang, <?= htmlspecialchars($_SESSION['nama']) ?></h2>
        <div class="info-bar">
            <p>Kamar: <strong><?= htmlspecialchars($kamar['nomor_kamar']) ?></strong> | Harga: <strong>Rp <?= number_format($kamar['harga'],0,',','.') ?>/bulan</strong></p>
        </div>
        <?php tampilkan_pesan(); ?>
        
        <div class="notifikasi">
            <h3>📢 Notifikasi <span class="notif-badge" id="notif-count"><?= count($notifs) ?></span></h3>
            <?php if(count($notifs) > 0): ?>
                <?php foreach($notifs as $n): ?>
                    <div class="notif-item" id="notif-<?= $n['id'] ?>">
                        <p><?= htmlspecialchars($n['pesan']) ?></p>
                        <small><?= date('d-m-Y H:i', strtotime($n['created_at'])) ?></small> | 
                        <a href="#" class="mark-read-btn" data-notif-id="<?= $n['id'] ?>">Tandai dibaca</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color:#999; text-align:center;">Tidak ada notifikasi baru</p>
            <?php endif; ?>
        </div>

        <h3>💰 Daftar Pembayaran <?= $tahun ?></h3>
        <table border="1">
            <thead><tr><th>Bulan</th><th>Jatuh Tempo</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $today = date('Y-m-d');
                foreach($pembayaran as $p):
                    $warna = $p['status']=='lunas'?'#d4edda':($p['jatuh_tempo']<$today?'#f8d7da':'#fff3cd');
                ?>
                <tr style="background:<?= $warna ?>">
                    <td><?= $bulan_nama[$p['bulan']-1] ?></td>
                    <td><?= $p['jatuh_tempo'] ?></td>
                    <td><?php if($p['status']=='lunas') echo '<span class="badge-success">✓ Lunas</span>'; else echo '<span class="badge-warning">⏳ Belum Bayar</span>'; ?></td>
                    <td><?php if($p['status']=='belum'): ?><button class="bayar-btn btn-small btn-primary" data-id="<?= $p['id'] ?>" data-bulan="<?= $bulan_nama[$p['bulan']-1] ?>">💳 Bayar</button><?php else: ?>—<?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div id="qris-modal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h3 style="text-align:center;">💳 Scan QRIS untuk bulan <span id="bulan-terpilih"></span></h3>
                <div style="text-align:center;"><img src="assets/images/qris.png" alt="QRIS" width="200"></div>
                <p style="text-align:center;">Setelah pembayaran, klik tombol di bawah.</p>
                <button id="konfirmasi-bayar" class="btn-primary btn-block">✓ Sudah Bayar (Simulasi)</button>
            </div>
        </div>

        <h3 style="margin-top:40px;">🐛 Pengajuan Keluhan</h3>
        <p><a href="keluhan.php" class="btn-primary">➕ Buat Keluhan Baru</a></p>
        <h4>Riwayat Keluhan</h4>
        <?php if(count($keluhans)>0): ?>
            <?php foreach($keluhans as $kel): ?>
                <div class="keluhan-item">
                    <strong><?= htmlspecialchars($kel['judul']) ?></strong>
                    <?php $badge = $kel['status']=='pending'?'badge-warning':($kel['status']=='dibaca'?'badge-info':'badge-success'); ?>
                    <span class="<?= $badge ?>"><?= ucfirst($kel['status']) ?></span>
                    <p><?= htmlspecialchars($kel['deskripsi']) ?></p>
                    <small><?= date('d-m-Y H:i', strtotime($kel['created_at'])) ?></small>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="color:#999;">Tidak ada keluhan</p>
        <?php endif; ?>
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
document.querySelectorAll('.bayar-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        currentPembayaranId = this.dataset.id;
        document.getElementById('bulan-terpilih').innerText = this.dataset.bulan;
        modal.style.display = 'block';
    });
});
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

// Handler untuk notifikasi "Tandai dibaca"
document.querySelectorAll('.mark-read-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.preventDefault();
        const notifId = this.dataset.notifId;
        const notifItem = document.getElementById('notif-' + notifId);
        const badge = document.getElementById('notif-count');
        
        fetch('mark_notifikasi_read.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `notif_id=${notifId}`
        })
        .then(res => res.json())
        .then(data => {
            if(data.success) {
                // Hapus item dari DOM
                notifItem.remove();
                // Kurangi badge counter
                let count = parseInt(badge.innerText);
                badge.innerText = count - 1;
                // Jika tidak ada notifikasi lagi, tampilkan pesan
                if(count - 1 === 0) {
                    document.querySelector('.notifikasi').innerHTML = '<h3>📢 Notifikasi <span class="notif-badge" id="notif-count">0</span></h3><p style="color:#999; text-align:center;">Tidak ada notifikasi baru</p>';
                }
            }
        });
    });
});

</script>
</body>
</html>