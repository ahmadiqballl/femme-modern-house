<?php
function is_role($role) {
    return isset($_SESSION['role']) && $_SESSION['role'] == $role;
}

function redirect($url) {
    header("Location: $url");
    exit;
}

function generate_notifikasi($user_id, $pesan, $pdo) {
    $stmt = $pdo->prepare("INSERT INTO notifikasi (user_id, pesan) VALUES (?, ?)");
    $stmt->execute([$user_id, $pesan]);
}

function tampilkan_pesan() {
    if(isset($_SESSION['success'])) {
        echo '<div class="alert success">'.htmlspecialchars($_SESSION['success']).'</div>';
        unset($_SESSION['success']);
    }
    if(isset($_SESSION['error'])) {
        echo '<div class="alert error">'.htmlspecialchars($_SESSION['error']).'</div>';
        unset($_SESSION['error']);
    }
}
?>