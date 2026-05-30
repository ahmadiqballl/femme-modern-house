<?php
require_once 'includes/db.php';
session_start();
if($_SESSION['role'] != 'penghuni') exit;

$pembayaran_id = $_POST['pembayaran_id'];
$stmt = $pdo->prepare("SELECT * FROM pembayaran WHERE id = ?");
$stmt->execute([$pembayaran_id]);
$p = $stmt->fetch();

if($p && $p['status'] == 'belum') {
    $update = $pdo->prepare("UPDATE pembayaran SET status = 'lunas', tanggal_bayar = NOW() WHERE id = ?");
    $update->execute([$pembayaran_id]);
    
    $penghuni_stmt = $pdo->prepare("SELECT u.nama, u.kamar_id, k.nomor_kamar FROM users u LEFT JOIN kamar k ON u.kamar_id = k.id WHERE u.id = ?");
    $penghuni_stmt->execute([$p['penghuni_id']]);
    $penghuni = $penghuni_stmt->fetch();
    
    $bulan_nama = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
    $notifikasi_pesan = "Pembayaran dari {$penghuni['nama']} untuk bulan {$bulan_nama[$p['bulan']-1]} {$p['tahun']} telah diterima.";
    
    $pemilik_stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'pemilik' LIMIT 1");
    $pemilik_stmt->execute();
    $pemilik = $pemilik_stmt->fetch();
    if($pemilik) {
        $pdo->prepare("INSERT INTO notifikasi (user_id, pesan) VALUES (?, ?)")->execute([$pemilik['id'], $notifikasi_pesan]);
    }
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false, 'message'=>'Pembayaran sudah lunas atau tidak valid']);
}
?>