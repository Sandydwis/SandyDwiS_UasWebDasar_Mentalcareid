<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

$user_id = (int)$_SESSION['user_id'];

// Ambil data user berdasarkan ID
$user_q = mysqli_query($conn, "SELECT * FROM users WHERE id={$user_id} LIMIT 1");
if (!$user_q) {
  die("Query user error: " . mysqli_error($conn));
}
$user = mysqli_fetch_assoc($user_q) ?: [];

// Data user (kolom optional: username, foto)
$username = $user['username'] ?? "-";
$nama     = $user['nama_lengkap'] ?? "-";
$email    = $user['email'] ?? "-";
$foto_db  = $user['foto'] ?? "upload/default.png";

// Path foto (samakan dengan folder upload kamu)
$foto = "uploads/default.png" . $foto_db;

// Total pertanyaan kuesioner
$kues_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM kuisioner_pertanyaan");
$kues = $kues_q ? mysqli_fetch_assoc($kues_q) : ['total'=>0];
$total_pertanyaan = (int)($kues['total'] ?? 0);

// Total konsultasi/riwayat user
$riw_count_q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM riwayat_diagnosa WHERE user_id={$user_id}");
$riw_count = $riw_count_q ? mysqli_fetch_assoc($riw_count_q) : ['total'=>0];
$total_konsultasi = (int)($riw_count['total'] ?? 0);

// Hasil terakhir
$last_q = mysqli_query($conn, "SELECT *, COALESCE(kategori_hasil, hasil_diagnosa) AS hasil_final 
                              FROM riwayat_diagnosa 
                              WHERE user_id={$user_id} 
                              ORDER BY tanggal DESC LIMIT 1");
$last = $last_q ? mysqli_fetch_assoc($last_q) : null;
$hasil_terakhir = $last['hasil_final'] ?? "-";
$tanggal_terakhir = $last['tanggal'] ?? "-";

// Kategori dominan
$top_q = mysqli_query($conn, "SELECT COALESCE(kategori_hasil, hasil_diagnosa) AS kat, COUNT(*) AS jml
                             FROM riwayat_diagnosa
                             WHERE user_id={$user_id}
                             GROUP BY kat
                             ORDER BY jml DESC
                             LIMIT 1");
$top = $top_q ? mysqli_fetch_assoc($top_q) : null;
$kategori_dominan = $top['kat'] ?? "-";
$kategori_dominan_jml = (int)($top['jml'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | Mental Care</title>
    <link rel="stylesheet" href="assets/dashboard.css">
</head>
<body>

<div class="dashboard-wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h2>MentalCare</h2>
        <a href="index.php">Beranda</a>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="konsultasi.php">Kuesioner</a>
        <a href="riwayat.php">Riwayat Diagnosa</a>
        <a href="tips.php">Tips</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar">
            <h3>Dashboard</h3>

            <div class="user-dropdown">
                <div class="user-trigger">
                    <img src="<?= htmlspecialchars($foto) ?>" alt="Avatar" onerror="this.src='uploads/default.png'">
                    <span><?= htmlspecialchars($nama) ?></span>
                </div>
                <div class="dropdown-menu">
                    <a href="profil.php">Profil</a>
                    <a href="logout.php" class="logout">Logout</a>
                </div>
            </div>
        </div>
        <div class="card-grid">
            <div class="card">
                <span>Total Pertanyaan</span>
                <b><?= $total_pertanyaan ?></b>
            </div>
            <div class="card">
                <span>Total Konsultasi</span>
                <b><?= $total_konsultasi ?></b>
            </div>
            <div class="card">
                <span>Kategori Dominan</span>
                <b><?= htmlspecialchars($kategori_dominan) ?></b>
                <div style="margin-top:6px;font-size:12px;color:#6b7280;">
                    Muncul <?= $kategori_dominan_jml ?> kali
                </div>
            </div>
        </div>

        <!-- BOX INFO -->
        <div class="box dashboard-info" style="margin-top:20px;">
            <h3>Hasil Terakhir</h3>
            <p style="margin-top:10px;">
                <?= htmlspecialchars($hasil_terakhir) ?> <span style="color:#6b7280;font-size:12px;">(<?= htmlspecialchars($tanggal_terakhir) ?>)</span>
            </p>

            <div style="margin-top:18px;">
                <a href="konsultasi.php" class="btn-next" style="display:inline-block;width:auto;padding:12px 26px;text-decoration:none;">
                    Mulai Kuesioner
                </a>
            </div>

            <p style="margin-top:18px;">Selamat datang, <b><?= htmlspecialchars($nama) ?></b></p>
        </div>

    </div>
</div>

<script>
document.querySelector('.user-trigger')?.addEventListener('click', () => {
    document.querySelector('.dropdown-menu')?.classList.toggle('show');
});
</script>

</body>
</html>
