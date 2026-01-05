<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int)$_SESSION['user_id'];

$q = mysqli_query($conn, "SELECT id, username, nama_lengkap, email, foto, created_at FROM users WHERE id=$user_id LIMIT 1");
if (!$q) die("Query gagal: " . mysqli_error($conn));

$user = mysqli_fetch_assoc($q);
if (!$user) die("User tidak ditemukan. Silakan login ulang.");

$nama = $user['nama_lengkap'] ?? '-';
$username = $user['username'] ?? '-';
$email = $user['email'] ?? '-';
$created = $user['created_at'] ?? '-';

$fotoDb = $user['foto'] ?? 'default.png';
$fotoPath = "img/default.png";
if ($fotoDb && file_exists(__DIR__ . "/uploads/" . $fotoDb)) {
  $fotoPath = "uploads/" . $fotoDb;
} elseif ($fotoDb && file_exists(__DIR__ . "/img/" . $fotoDb)) {
  $fotoPath = "img/" . $fotoDb;
}

$success = $_SESSION['flash_success'] ?? '';
$error   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<link rel="stylesheet" href="assets/dashboard.css">

<div class="box profile-page">
  <div class="profile-header">
    <div>
      <h2>Profil Saya</h2>
      <p class="muted">Data akun Anda</p>
    </div>
    <a class="btn-cancel" href="dashboard.php">Kembali</a>
  </div>

  <?php if ($success): ?>
    <div class="alert success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <div class="profile-card-pro">
    <div class="profile-left">
      <img class="avatar-lg" src="<?= htmlspecialchars($fotoPath) ?>" alt="Foto Profil">
      <div class="profile-actions">
        <a class="btn-primary-pro" href="edit_profil.php">Edit Profil</a>
        <a class="btn-outline-pro" href="edit_password.php">Edit Password</a>
      </div>
    </div>

    <div class="profile-right">
      <div class="profile-row">
        <span>Nama</span>
        <p><?= htmlspecialchars($nama) ?></p>
      </div>
      <div class="profile-row">
        <span>Username</span>
        <p><?= htmlspecialchars($username) ?></p>
      </div>
      <div class="profile-row">
        <span>Email</span>
        <p><?= htmlspecialchars($email) ?></p>
      </div>
      <div class="profile-row">
        <span>Tanggal Daftar</span>
        <p><?= htmlspecialchars($created) ?></p>
      </div>
    </div>
  </div>
</div>
