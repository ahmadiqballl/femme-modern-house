<?php
require_once 'includes/db.php';
session_start();
if($_SESSION['role'] != 'penghuni') exit;
$user_id = $_SESSION['user_id'];
$kamar_id = $_POST['kamar_id'];

$stmt = $pdo->prepare("SELECT * FROM kamar WHERE id = ? AND status_isi = 0");
$stmt->execute([$kamar_id]);
if($stmt->rowCount() == 0) {
    echo json_encode(['success'=>false, 'message'=>'Kamar sudah diambil orang lain']);
    exit;
}

$pdo->prepare("UPDATE kamar SET status_isi = 1, penghuni_id = ? WHERE id = ?")->execute([$user_id, $kamar_id]);
$pdo->prepare("UPDATE users SET kamar_id = ? WHERE id = ?")->execute([$kamar_id, $user_id]);
$_SESSION['kamar_id'] = $kamar_id;

$tahun = date('Y');
for($bulan=1; $bulan<=12; $bulan++) {
    $jatuh_tempo = date('Y-m-d', strtotime("$tahun-$bulan-10"));
    $pdo->prepare("INSERT INTO pembayaran (penghuni_id, bulan, tahun, status, jatuh_tempo) VALUES (?, ?, ?, 'belum', ?)")->execute([$user_id, $bulan, $tahun, $jatuh_tempo]);
}
echo json_encode(['success'=>true]);
?>