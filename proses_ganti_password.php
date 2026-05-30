<?php
require_once 'includes/db.php';
session_start();
if($_SESSION['role'] != 'penghuni') redirect('index.php');
$old = $_POST['old_password'];
$new = $_POST['new_password'];
$confirm = $_POST['confirm_password'];
if($new !== $confirm) { $_SESSION['error']="Password baru tidak cocok"; redirect('ganti_password.php'); }
if(strlen($new)<4) { $_SESSION['error']="Minimal 4 karakter"; redirect('ganti_password.php'); }
$stmt = $pdo->prepare("SELECT password FROM users WHERE id=?")->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if(!password_verify($old, $user['password'])) { $_SESSION['error']="Password lama salah"; redirect('ganti_password.php'); }
$hash = password_hash($new, PASSWORD_DEFAULT);
$pdo->prepare("UPDATE users SET password=? WHERE id=?")->execute([$hash, $_SESSION['user_id']]);
$_SESSION['success']="Password berhasil diubah";
redirect('dashboard_penghuni.php');
?>