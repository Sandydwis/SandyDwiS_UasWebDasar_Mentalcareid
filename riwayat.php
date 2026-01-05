<?php
session_start();
include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Ambil riwayat user (projek 2)
$riwayat_q = mysqli_query($conn, "
    SELECT *
    FROM riwayat_diagnosa
    WHERE user_id = $user_id
    ORDER BY tanggal DESC
");
if (!$riwayat_q) {
    die("Query gagal: " . mysqli_error($conn));
}

// Ambil data user (opsional untuk header profil sederhana)
$user_q = mysqli_query($conn, "SELECT * FROM users WHERE id=$user_id LIMIT 1");
$user = $user_q ? mysqli_fetch_assoc($user_q) : null;

$nama  = $user['nama_lengkap'] ?? "-";
$email = $user['email'] ?? "-";
?>

<link rel="stylesheet" href="assets/dashboard.css">

<div class="box">

  <!-- Profil User (sederhana) -->
  <div class="profile-simple-card" style="margin-bottom:30px;">
    <div class="profile-data">
      <div><span>Nama:</span><p><?= htmlspecialchars($nama) ?></p></div>
      <div><span>Email:</span><p><?= htmlspecialchars($email) ?></p></div>
    </div>
  </div>

  <h3 style="margin-bottom:20px;">Riwayat Diagnosa</h3>

  <div class="riwayat-list">
  <?php if (mysqli_num_rows($riwayat_q) > 0): ?>
    <?php while($r = mysqli_fetch_assoc($riwayat_q)):

        $kat = $r['kategori_hasil'] ?? $r['hasil_diagnosa'] ?? 'umum';

        // persen sesuai kategori
        $persen = 0;
        if ($kat === 'depresi') $persen = (int)$r['persen_depresi'];
        elseif ($kat === 'cemas') $persen = (int)$r['persen_cemas'];
        elseif ($kat === 'stres') $persen = (int)$r['persen_stres'];
        else $persen = (int)$r['persen_umum'];

        $tanggal = $r['tanggal'] ?? "-";
    ?>
      <div class="riwayat-item" style="align-items:flex-start;">
        <div class="riwayat-left">
          <h4><?= htmlspecialchars(strtoupper($kat)) ?> (<?= $persen ?>%)</h4>
          <span><?= htmlspecialchars($tanggal) ?></span>

          <p style="margin-top:6px; font-size:13px; color:#6b7280;">
            <b>Skor:</b>
            Depresi <?= (int)$r['persen_depresi'] ?>% |
            Cemas <?= (int)$r['persen_cemas'] ?>% |
            Stres <?= (int)$r['persen_stres'] ?>% |
            Umum <?= (int)$r['persen_umum'] ?>%
          </p>

          <!-- tombol tips sesuai hasil -->
          <div style="margin-top:10px;">
            <a href="tips.php?kategori=<?= urlencode($kat) ?>" class="btn-beranda" style="display:inline-block;">
              Baca Tips <?= ucfirst($kat) ?>
            </a>
          </div>
        </div>

        <div class="cf-badge"><?= $persen ?>%</div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>Tidak ada riwayat diagnosa.</p>
  <?php endif; ?>
  </div>

</div>
