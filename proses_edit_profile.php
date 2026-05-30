<?php
require_once 'includes/db.php';
require_once 'includes/session.php';
require_once 'includes/fungsi.php';
if($_SESSION['role'] != 'penghuni') redirect('index.php');
$nama = trim($_POST['nama']);
$email = trim($_POST['email']);
$user_id = $_SESSION['user_id'];
if(empty($nama) || empty($email)) { $_SESSION['error']="Nama/email kosong"; redirect('edit_profile.php'); }
$cek = $pdo->prepare("SELECT id FROM users WHERE email=? AND id!=?");
$cek->execute([$email, $user_id]);
if($cek->rowCount()>0) { $_SESSION['error']="Email sudah dipakai"; redirect('edit_profile.php'); }
$pdo->prepare("UPDATE users SET nama=?, email=? WHERE id=?")->execute([$nama, $email, $user_id]);
$_SESSION['nama'] = $nama;
$_SESSION['success']="Profil berhasil diupdate";
redirect('dashboard_penghuni.php');
?>