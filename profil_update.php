<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int)$_SESSION['user_id'];
$nama = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap'] ?? ""));
$username = mysqli_real_escape_string($conn, trim($_POST['username'] ?? ""));

if ($nama === "") {
  $_SESSION['flash_error'] = "Nama lengkap wajib diisi.";
  header("Location: edit_profil.php");
  exit;
}

// cek username unik kalau diisi
if ($username !== "") {
  $cek = mysqli_query($conn, "SELECT id FROM users WHERE username='$username' AND id<>$user_id LIMIT 1");
  if ($cek && mysqli_num_rows($cek) > 0) {
    $_SESSION['flash_error'] = "Username sudah digunakan.";
    header("Location: edit_profil.php");
    exit;
  }
}

// foto lama
$q = mysqli_query($conn, "SELECT foto FROM users WHERE id=$user_id LIMIT 1");
$user = mysqli_fetch_assoc($q);
$fotoLama = $user['foto'] ?? "default.png";
$fotoBaru = $fotoLama;

// upload (optional)
if (!empty($_FILES['foto']['name'])) {
  $ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
  $allow = ['jpg','jpeg','png','webp'];

  if (!in_array($ext, $allow)) {
    $_SESSION['flash_error'] = "Format foto harus JPG/PNG/WEBP.";
    header("Location: edit_profil.php");
    exit;
  }

  if (!is_dir(__DIR__ . "/uploads")) mkdir(__DIR__ . "/uploads", 0777, true);

  $namaFile = time() . "_" . rand(1000,9999) . "." . $ext;
  $dest = __DIR__ . "/uploads/" . $namaFile;

  if (!move_uploaded_file($_FILES['foto']['tmp_name'], $dest)) {
    $_SESSION['flash_error'] = "Gagal upload foto.";
    header("Location: edit_profil.php");
    exit;
  }

  // hapus foto lama kalau bukan default
  if ($fotoLama && $fotoLama !== "default.png" && file_exists(__DIR__ . "/uploads/" . $fotoLama)) {
    @unlink(__DIR__ . "/uploads/" . $fotoLama);
  }

  $fotoBaru = $namaFile;
}

$sql = "UPDATE users SET
  nama_lengkap='$nama',
  username=" . ($username !== "" ? "'$username'" : "NULL") . ",
  foto=" . ($fotoBaru ? "'$fotoBaru'" : "'default.png'") . "
  WHERE id=$user_id";

if (mysqli_query($conn, $sql)) {
  $_SESSION['flash_success'] = "Profil berhasil diperbarui.";
  header("Location: profil.php");
  exit;
}

$_SESSION['flash_error'] = "Gagal update profil: " . mysqli_error($conn);
header("Location: edit_profil.php");
exit;
