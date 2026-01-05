<?php
session_start();

include __DIR__ . "/config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// kalau user akses langsung tanpa isi kuesioner
if (!isset($_SESSION['jawaban']) || empty($_SESSION['jawaban'])) {
    header("Location: konsultasi.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];
$jawaban = $_SESSION['jawaban']; // [id_pertanyaan => 0/1]

// ambil kategori tiap pertanyaan
$q = mysqli_query($conn, "SELECT id, kategori FROM kuisioner_pertanyaan ORDER BY id ASC");
if (!$q) die("Query gagal: " . mysqli_error($conn));

$kategoriMap = [];
$total = ['depresi'=>0,'cemas'=>0,'stres'=>0,'umum'=>0];

while ($r = mysqli_fetch_assoc($q)) {
    $id = (int)$r['id'];
    $kat = $r['kategori'];
    $kategoriMap[$id] = $kat;
    $total[$kat]++;
}

// hitung jumlah YA per kategori
$ya = ['depresi'=>0,'cemas'=>0,'stres'=>0,'umum'=>0];
foreach ($jawaban as $id => $val) {
    $id = (int)$id;
    $val = (int)$val;
    if (!isset($kategoriMap[$id])) continue;
    if ($val === 1) $ya[$kategoriMap[$id]]++;
}

// hitung persen
$persen = [];
foreach ($ya as $kat => $jumlah) {
    $persen[$kat] = (int) round(($jumlah / max(1, $total[$kat])) * 100);
}

// tentukan kategori hasil (ambil tertinggi di depresi/cemas/stres, umum jika rendah)
$hasil = 'umum';
$max = 0;
foreach (['depresi','cemas','stres'] as $kat) {
    if ($persen[$kat] > $max) {
        $max = $persen[$kat];
        $hasil = $kat;
    }
}
if ($max < 60) $hasil = 'umum';

// simpan ke riwayat_diagnosa
$jawaban_json = mysqli_real_escape_string($conn, json_encode($jawaban));

$sql = "
INSERT INTO riwayat_diagnosa
(user_id, hasil_diagnosa, kategori_hasil, persen_depresi, persen_cemas, persen_stres, persen_umum, jawaban_json, tanggal)
VALUES
($user_id, '$hasil', '$hasil', {$persen['depresi']}, {$persen['cemas']}, {$persen['stres']}, {$persen['umum']}, '$jawaban_json', NOW())
";
$ins = mysqli_query($conn, $sql);
if (!$ins) die("Gagal simpan riwayat: " . mysqli_error($conn));

$id_riwayat = mysqli_insert_id($conn);

// bersihkan session konsultasi
unset($_SESSION['index'], $_SESSION['jawaban']);

// arahkan ke halaman hasil
header("Location: hasil.php?id=" . $id_riwayat);
exit;
