<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$success = $_SESSION['flash_success'] ?? '';
$error   = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<link rel="stylesheet" href="assets/dashboard.css">

<div class="box profile-page">
  <div class="profile-header">
    <div>
      <h2>Edit Password</h2>
      <p class="muted">Ubah kata sandi akun Anda</p>
    </div>
    <a class="btn-cancel" href="profil.php">Batal</a>
  </div>

  <?php if ($success): ?>
    <div class="alert success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

  <form class="form-pro" action="profil_password_update.php" method="POST">
    <div class="form-group">
      <label>Password Lama</label>
      <input type="password" name="old_password" required>
    </div>

    <div class="grid-2">
      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="new_password" required minlength="6">
      </div>
      <div class="form-group">
        <label>Ulangi Password Baru</label>
        <input type="password" name="confirm_password" required minlength="6">
      </div>
    </div>

    <button type="submit" class="btn-save">Simpan Password</button>
  </form>
</div>
