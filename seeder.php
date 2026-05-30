<?php
require_once 'includes/db.php';

$pdo->exec("SET FOREIGN_KEY_CHECKS=0");
$pdo->exec("TRUNCATE users");
$pdo->exec("TRUNCATE kamar");
$pdo->exec("TRUNCATE pembayaran");
$pdo->exec("TRUNCATE keluhan");
$pdo->exec("TRUNCATE notifikasi");
$pdo->exec("SET FOREIGN_KEY_CHECKS=1");

// Admin
$admin_pass = password_hash('admin123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)")->execute(['Admin Kos', 'admin@kos.com', $admin_pass, 'admin']);

// Pemilik
$pemilik_pass = password_hash('pemilik123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)")->execute(['Pemilik Kos', 'pemilik@kos.com', $pemilik_pass, 'pemilik']);

// Kamar
$kamar_data = [
    ['Kamar A1', 'Kamar dengan AC dan kasur springbed', 'kamar1.jpg', 850000],
    ['Kamar A2', 'Kamar standar dengan kipas angin', 'kamar2.jpg', 700000],
    ['Kamar A3', 'Kamar plus kamar mandi dalam', 'kamar3.jpg', 950000],
    ['Kamar B1', 'Kamar luas dengan balkon', 'kamar4.jpg', 1100000],
    ['Kamar B2', 'Kamar hemat listrik', 'kamar5.jpg', 600000],
    ['Kamar B3', 'Kamar dengan meja belajar', 'kamar6.jpg', 750000],
    ['Kamar C1', 'Kamar VIP AC+TV', 'kamar7.jpg', 1200000],
    ['Kamar C2', 'Kamar double bed', 'kamar8.jpg', 1000000]
];
foreach ($kamar_data as $k) {
    $pdo->prepare("INSERT INTO kamar (nomor_kamar, deskripsi, foto, harga, status_isi) VALUES (?,?,?,?,0)")->execute([$k[0], $k[1], $k[2], $k[3]]);
}

// Penghuni 1 (tanpa kamar)
$penghuni_pass = password_hash('penghuni123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (nama, email, password, role, kamar_id) VALUES (?,?,?, 'penghuni', NULL)")->execute(['Budi Santoso', 'penghuni1@example.com', $penghuni_pass]);

// Penghuni 2 (dengan kamar A1)
$penghuni2_pass = password_hash('penghuni123', PASSWORD_DEFAULT);
$pdo->prepare("INSERT INTO users (nama, email, password, role, kamar_id) VALUES (?,?,?, 'penghuni', 1)")->execute(['Siti Aisyah', 'penghuni2@example.com', $penghuni2_pass]);
$pdo->prepare("UPDATE kamar SET status_isi = 1, penghuni_id = (SELECT id FROM users WHERE email = 'penghuni2@example.com') WHERE id = 1")->execute();

// Pembayaran untuk Siti
$user_id = $pdo->query("SELECT id FROM users WHERE email = 'penghuni2@example.com'")->fetchColumn();
$tahun = date('Y');
for($b=1;$b<=12;$b++) {
    $jatuh = date('Y-m-d', strtotime("$tahun-$b-10"));
    $pdo->prepare("INSERT INTO pembayaran (penghuni_id, bulan, tahun, status, jatuh_tempo) VALUES (?,?,?, 'belum', ?)")->execute([$user_id, $b, $tahun, $jatuh]);
}

echo "Seeder selesai!<br>";
echo "Penghuni 1: penghuni1@example.com / penghuni123 (belum punya kamar)<br>";
echo "Penghuni 2: penghuni2@example.com / penghuni123 (sudah punya kamar A1)<br>";
echo "Admin: admin@kos.com / admin123<br>";
echo "Pemilik: pemilik@kos.com / pemilik123<br>";