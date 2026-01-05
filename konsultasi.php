<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$q = mysqli_query($conn, "SELECT id, pertanyaan, kategori FROM kuisioner_pertanyaan ORDER BY id ASC");
if (!$q) die("Query gagal: " . mysqli_error($conn));
$pertanyaan = mysqli_fetch_all($q, MYSQLI_ASSOC);

$error = "";

// kalau form disubmit
if (isset($_POST['submit'])) {
  if (!isset($_POST['jawaban']) || count($_POST['jawaban']) != count($pertanyaan)) {
    $error = "Semua pertanyaan wajib dijawab.";
  } else {
    // simpan jawaban ke session, lanjut proses diagnosa
    $_SESSION['jawaban'] = array_map('intval', $_POST['jawaban']);
    header("Location: proses_diagnosa.php");
    exit;
  }
}
?>
<link rel="stylesheet" href="assets/dashboard.css">

<div class="quiz-page">
  <div class="quiz-container">

    <div class="quiz-header">
      <div class="quiz-title">
        <h2>Kuesioner Diagnosa</h2>
        <p>Pilih <b>Ya</b> atau <b>Tidak</b> sesuai kondisi Anda.</p>
      </div>
      <div class="quiz-meta">
        Total pertanyaan: <b><?= count($pertanyaan) ?></b>
      </div>
    </div>

    <?php if ($error): ?>
      <div class="box" style="border-left:5px solid #dc2626;">
        <p class="error-text" style="margin:0;">
          <?= htmlspecialchars($error) ?>
        </p>
      </div>
    <?php endif; ?>

    <form method="POST">
      <?php foreach ($pertanyaan as $p): 
        $id = (int)$p['id'];
      ?>
        <div class="q-card">
          <div class="q-text">
            <h4><?= $id ?>. <?= htmlspecialchars($p['pertanyaan']) ?></h4>
            <span class="kat">Kategori: <?= htmlspecialchars($p['kategori']) ?></span>
          </div>

          <div class="q-opsi">
            <label class="pill">
              <input type="radio" name="jawaban[<?= $id ?>]" value="1" required>
              Ya
            </label>
            <label class="pill">
              <input type="radio" name="jawaban[<?= $id ?>]" value="0" required>
              Tidak
            </label>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="quiz-actions">
        <button type="submit" name="submit" class="btn-next">
          Proses Diagnosa
        </button>
        <a href="dashboard.php" class="btn-cancel">Kembali</a>
      </div>
    </form>

  </div>
</div>
