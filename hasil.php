<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$rq = mysqli_query($conn, "SELECT * FROM riwayat_diagnosa WHERE id=$id AND user_id=$user_id LIMIT 1");
$riw = mysqli_fetch_assoc($rq);
if (!$riw) {
    die("Hasil tidak ditemukan.");
}

$kat = $riw['kategori_hasil'] ?? $riw['hasil_diagnosa'] ?? 'umum';

// ambil judul/deskripsi/solusi dari tabel hasil_diagnosa
$hq = mysqli_query($conn, "SELECT * FROM hasil_diagnosa WHERE kategori='" . mysqli_real_escape_string($conn, $kat) . "' LIMIT 1");
$h = $hq ? mysqli_fetch_assoc($hq) : null;

$judul = $h['judul'] ?? strtoupper($kat);
$deskripsi = $h['deskripsi'] ?? "-";
$solusi = $h['solusi'] ?? "-";

// persen sesuai kategori hasil
$p = 0;
if ($kat === 'depresi') $p = (int)$riw['persen_depresi'];
elseif ($kat === 'cemas') $p = (int)$riw['persen_cemas'];
elseif ($kat === 'stres') $p = (int)$riw['persen_stres'];
else $p = (int)$riw['persen_umum'];
?>

<link rel="stylesheet" href="assets/dashboard.css">

<div class="hasil-wrapper">
  <div class="hasil-card">

    <h3 class="hasil-title">Hasil Diagnosa Anda</h3>

    <div class="hasil-item">
      <div class="hasil-left">
        <h3><?= htmlspecialchars($judul) ?> (<?= $p ?>%)</h3>
        <span><?= htmlspecialchars($riw['tanggal']) ?></span>
      </div>
      <div class="hasil-badge"><?= $p ?>%</div>
    </div>

    <p style="margin-top:14px;"><b>Deskripsi:</b><br><?= nl2br(htmlspecialchars($deskripsi)) ?></p>
    <p style="margin-top:10px; color:#16a34a;"><b>Solusi:</b><br><?= nl2br(htmlspecialchars($solusi)) ?></p>

    <p style="margin-top:14px; font-size:13px; color:#6b7280;">
      <b>Skor:</b>
      Depresi <?= (int)$riw['persen_depresi'] ?>% |
      Cemas <?= (int)$riw['persen_cemas'] ?>% |
      Stres <?= (int)$riw['persen_stres'] ?>% |
      Umum <?= (int)$riw['persen_umum'] ?>%
    </p>

    <div class="hasil-action">
      <!-- tombol baru: tips sesuai kategori -->
      <a href="tips.php?kategori=<?= urlencode($kat) ?>" class="btn-next">Baca Tips <?= ucfirst($kat) ?></a>

      <a href="konsultasi.php" class="btn-next">Diagnosa Ulang</a>
      <a href="riwayat.php" class="btn-next">Riwayat</a>
      <a href="dashboard.php" class="btn-cancel">Dashboard</a>
    </div>

  </div>
</div>
