<?php
session_start();
include "db.php";

error_reporting(E_ALL);
ini_set('display_errors', 1);

$error = '';

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];

    if (!empty($username)) {
        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
    } elseif (!empty($email)) {
        $query = mysqli_query($koneksi, "SELECT * FROM users WHERE email='$email'");
    } else {
        $error = 'Isi username atau email!';
    }

    if (empty($error)) {
        $user = mysqli_fetch_assoc($query);
        if ($user) {
            if ($password == $user['password']) {
                $_SESSION['login']    = true;
                $_SESSION['username'] = $user['username'];
                $_SESSION['role']     = $user['role'];

                if ($user['role'] == "admin") {
                    header("Location: admin.php");
                } elseif ($user['role'] == "mekanik") {
                    header("Location: mekanik.php");
                } else {
                    header("Location: user.php");
                }
                exit;
            } else {
                $error = 'Password salah!';
            }
        } else {
            $error = 'User tidak ditemukan!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — BengkelKu</title>
    <link rel="stylesheet" href="style-auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-left">
            <div class="auth-brand">⚙️ BengkelKu</div>
            <h2>Selamat<br>Datang<br><span>Kembali.</span></h2>
            <p>Masuk ke akun Anda dan kelola booking servis kendaraan dengan mudah.</p>
        </div>
        <div class="auth-right">
            <div class="auth-card">
                <div class="auth-header">
                    <h3>Masuk ke Akun</h3>
                    <p>Belum punya akun? <a href="register.php">Daftar gratis</a></p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error">⚠️ <?= $error ?></div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="Masukkan username">
                    </div>
                    <div class="form-group">
                        <label>— atau gunakan Email —</label>
                        <input type="email" name="email" placeholder="email@example.com">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Password Anda" required>
                    </div>
                    <button type="submit" name="login" class="btn-submit">Login</button>
                </form>

                <a href="index.php" class="back-link">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>