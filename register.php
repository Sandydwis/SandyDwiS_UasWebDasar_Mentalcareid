<?php
session_start();
include "config/database.php";

$error = "";
$success = "";

if (isset($_POST['register'])) {

    $username = mysqli_real_escape_string($conn, trim($_POST['username']));
    $nama     = mysqli_real_escape_string($conn, trim($_POST['nama_lengkap']));
    $email    = mysqli_real_escape_string($conn, trim($_POST['email']));
    $password = md5($_POST['password']); // WAJIB md5

    // CEK EMAIL SUDAH ADA
    $cek = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
    if (mysqli_num_rows($cek) > 0) {
        $error = "Email sudah terdaftar";
    } else {

        // INSERT USER
        $sql = "INSERT INTO users 
            (username, nama_lengkap, email, password, foto) 
            VALUES 
            ('$username', '$nama', '$email', '$password', 'default.png')";

        $insert = mysqli_query($conn, $sql);

        if ($insert) {
            $success = "Registrasi berhasil, silakan login";
        } else {
            $error = "Gagal daftar: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Akun</title>
    <link rel="stylesheet" href="assets/landing.css">
</head>
<body>

<div class="login-box">
    <h2>Daftar</h2>
    <p class="subtitle">Buat akun baru</p>

    <?php if ($error): ?>
        <p class="error-text"><?= $error ?></p>
    <?php endif; ?>

    <?php if ($success): ?>
        <p style="color:green;font-size:13px"><?= $success ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>

        <div class="input-group">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="register" class="btn-login">
            Daftar
        </button>
    </form>

    <p class="register-text">
        Sudah punya akun? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
