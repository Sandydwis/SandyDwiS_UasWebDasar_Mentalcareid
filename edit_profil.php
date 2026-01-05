<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int)$_SESSION['user_id'];

$q = mysqli_query($conn, "SELECT id, username, nama_lengkap, email, foto FROM users WHERE id=$user_id LIMIT 1");
if (!$q) die("Query gagal: " . mysqli_error($conn));

$user = mysqli_fetch_assoc($q);
if (!$user) die("User tidak ditemukan.");

$fotoDb = $user['foto'] ?? 'default.png';
$fotoPath = "img/default.png";
if ($fotoDb && file_exists(__DIR__ . "/uploads/" . $fotoDb)) {
  $fotoPath = "uploads/" . $fotoDb;
} elseif ($fotoDb && file_exists(__DIR__ . "/img/" . $fotoDb)) {
  $fotoPath = "img/" . $fotoDb;
}
?>

<link rel="stylesheet" href="assets/dashboard.css">

<div class="box profile-page">
  <div class="profile-header">
    <div>
      <h2>Edit Profil</h2>
      <p class="muted">Perbarui data profil Anda</p>
    </div>
    <a class="btn-cancel" href="profil.php">Batal</a>
  </div>

  <form class="form-pro" action="profil_update.php" method="POST" enctype="multipart/form-data">
    <div class="edit-grid">
      <div class="photo-box">
        <label class="label-title">Foto</label>
        <div class="photo-preview">
          <img id="previewImg" src="<?= htmlspecialchars($fotoPath) ?>" alt="Foto Profil">
        </div>
        <input type="file" name="foto" id="fotoInput" accept=".jpg,.jpeg,.png,.webp">
        <small class="muted">JPG/JPEG/PNG/WEBP</small>
      </div>

      <div class="fields-box">
        <div class="grid-2">
          <div class="form-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($user['nama_lengkap'] ?? '') ?>" required>
          </div>

          <div class="form-group">
            <label>Username (opsional)</label>
            <input type="text" name="username" value="<?= htmlspecialchars($user['username'] ?? '') ?>">
          </div>
        </div>

        <div class="form-group">
          <label>Email</label>
          <input type="text" value="<?= htmlspecialchars($user['email'] ?? '') ?>" disabled>
        </div>

        <button type="submit" class="btn-save">Simpan</button>
      </div>
    </div>
  </form>
</div>

<script>
const input = document.getElementById('fotoInput');
const preview = document.getElementById('previewImg');
if (input && preview) {
  input.addEventListener('change', (e) => {
    const file = e.target.files && e.target.files[0];
    if (!file) return;
    preview.src = URL.createObjectURL(file);
  });
}
</script>
