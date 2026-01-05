<?php
session_start();
include "config/database.php";

if (isset($_SESSION['users_id'])) {
    header("Location: dashboard.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE email='$email' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    // CEK QUERY
    if (!$result) {
        die("Query error: " . mysqli_error($conn));
    }

    $user = mysqli_fetch_assoc($result);

    // CEK USER & PASSWORD
    if ($user && $user['password'] === $password) {

        // SET SESSION
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['nama'] = $user['nama_lengkap'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['foto'] = $user['foto'] ?? 'default.png';

        // REDIRECT
        header("Location: index.php");
        exit;

    } else {
        $error = "Email atau password salah";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="assets/landing.css">
</head>
<body>

<div class="login-box">
    <h2>Login</h2>
    <p class="subtitle">Masuk ke akun Anda</p>

    <?php if ($error): ?>
        <p class="error-text"><?= $error ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <button type="submit" name="login" class="btn-login">Login</button>
    </form>

    <p class="register-text">
        Belum punya akun? <a href="register.php">Daftar</a>
    </p>
</div>

</body>
</html>
