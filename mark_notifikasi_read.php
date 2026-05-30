<?php
require_once 'includes/db.php';
require_once 'includes/session.php';

if(!isset($_POST['notif_id'])) {
    echo json_encode(['success' => false, 'message' => 'ID tidak valid']);
    exit;
}

$notif_id = $_POST['notif_id'];
$user_id = $_SESSION['user_id'];

// Update notifikasi status menjadi dibaca
$stmt = $pdo->prepare("UPDATE notifikasi SET dibaca = 1 WHERE id = ? AND user_id = ?");
$result = $stmt->execute([$notif_id, $user_id]);

if($result) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal mengupdate notifikasi']);
}
?>
