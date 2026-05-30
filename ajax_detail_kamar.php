<?php
require_once 'includes/db.php';
session_start();
if(!isset($_SESSION['user_id'])) exit;
$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM kamar WHERE id = ?");
$stmt->execute([$id]);
$kamar = $stmt->fetch();
if($kamar) {
    echo json_encode([
        'success' => true,
        'nomor_kamar' => $kamar['nomor_kamar'],
        'deskripsi' => $kamar['deskripsi'],
        'harga_formatted' => number_format($kamar['harga'],0,',','.'),
        'foto' => $kamar['foto']
    ]);
} else {
    echo json_encode(['success'=>false]);
}
?>