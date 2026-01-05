<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int)$_SESSION['user_id'];

$old = $_POST['old_password'] ?? "";
$new = $_POST['new_password'] ?? "";
$conf = $_POST['confirm_password'] ?? "";

if ($new !== $conf) {
  $_SESSION['flash_error'] = "Konfirmasi password baru tidak sama.";
  header("Location: edit_password.php");
  exit;
}
if (strlen($new) < 6) {
  $_SESSION['flash_error'] = "Password baru minimal 6 karakter.";
  header("Location: edit_password.php");
  exit;
}

$q = mysqli_query($conn, "SELECT password FROM users WHERE id=$user_id LIMIT 1");
$user = mysqli_fetch_assoc($q);

if (!$user) {
  $_SESSION['flash_error'] = "User tidak ditemukan.";
  header("Location: edit_password.php");
  exit;
}

if (md5($old) !== $user['password']) {
  $_SESSION['flash_error'] = "Password lama salah.";
  header("Location: edit_password.php");
  exit;
}

$newHash = md5($new);
$ok = mysqli_query($conn, "UPDATE users SET password='$newHash' WHERE id=$user_id");

if ($ok) {
  $_SESSION['flash_success'] = "Password berhasil diperbarui.";
  header("Location: profil.php");
  exit;
}

$_SESSION['flash_error'] = "Gagal update password: " . mysqli_error($conn);
header("Location: edit_password.php");
exit;
