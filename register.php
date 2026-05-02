<?php
session_start();
include 'db.php';

$error = '';
$success = '';

if(isset($_POST['register'])){
    $username = mysqli_real_escape_string($koneksi, $_POST['username']);
    $email    = mysqli_real_escape_string($koneksi, $_POST['email']);
    $password = $_POST['password'];
    $konfirm  = $_POST['konfirm'];
    if(empty($username) || empty($email) || empty($password) || empty($konfirm)){
        $error = 'Semua field wajib diisi!';
    } elseif($password !== $konfirm){
        $error = 'Password dan konfirmasi tidak cocok!';
    } elseif(strlen($password) < 6){
        $error = 'Password minimal 6 karakter!';
    } else {
        $cek = mysqli_query($koneksi,
        "SELECT id FROM users 
        WHERE username='$username' 
        OR email='$email'");
        if(mysqli_num_rows($cek) > 0){
            $error = 'Username atau email sudah terdaftar!';
        } else {
            mysqli_query($koneksi,
            "INSERT INTO users (username, email, password, role)
            VALUES ('$username', '$email', '$password', 'user')");
            echo "
            <script>
                alert('Akun berhasil dibuat!');
                window.location='login.php';
            </script>
            ";
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — BengkelKu</title>
    <link rel="stylesheet" href="style-auth.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-left">
            <div class="auth-brand">⚙️ BengkelKu</div>
            <h2>Bergabung &<br>Booking Servis<br><span>Lebih Mudah.</span></h2>
            <p>Daftarkan kendaraan Anda dan nikmati layanan bengkel profesional.</p>
        </div>
        <div class="auth-right">
            <div class="auth-card">
                <div class="auth-header">
                    <h3>Buat Akun Baru</h3>
                    <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-error">⚠️ <?= $error ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert alert-success">✅ <?= $success ?></div>
                <?php endif; ?>

                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="cth: budi123" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" placeholder="email@example.com" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Min. 6 karakter" required>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="konfirm" placeholder="Ulangi password" required>
                    </div>
                    <button type="submit" name="register" class="btn-submit">Daftar Sekarang</button>
                </form>

                <a href="index.php" class="back-link">← Kembali ke Beranda</a>
            </div>
        </div>
    </div>
</body>
</html>