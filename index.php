<?php
session_start();

if(isset($_SESSION['login'])){

    if($_SESSION['role'] == 'admin'){
        header("Location: admin.php");
    }

    elseif($_SESSION['role'] == 'mekanik'){
        header("Location: mekanik.php");
    }

    else{
        header("Location: user.php");
    }

    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BengkelKu</title>

    <link rel="stylesheet" href="index.css">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">⚙ BengkelKu</div>

        <div class="nav-menu">
            <a href="#layanan">Layanan</a>
            <a href="login.php" class="btn-login">Login</a>
            <a href="register.php" class="btn-register">Daftar</a>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">

        <div class="hero-text">
            <h1>Servis Kendaraan <span>Lebih Mudah</span></h1>

            <p>
                Bengkel terpercaya dengan teknisi berpengalaman,
                pelayanan cepat, dan sparepart berkualitas.
            </p>

            <div class="cta-btn">
                <a href="register.php" class="btn btn-main">Daftar</a>
                <a href="pendaftaran.php" class="btn btn-second">Booking</a>
            </div>
        </div>

        <div class="hero-card">
            <h3>1200+</h3>
            <p>Pelanggan sudah mempercayakan servis kendaraannya di BengkelKu.</p>
        </div>

    </section>

    <!-- LAYANAN -->
    <section class="layanan" id="layanan">

        <div class="title">
            <h2>Layanan Kami</h2>
            <p>Beberapa layanan yang tersedia di BengkelKu</p>
        </div>

        <div class="card-wrap">

            <div class="card">
                <h3>🔧 Tune Up</h3>
                <p>Pengecekan dan perawatan mesin agar performa tetap maksimal.</p>
            </div>

            <div class="card">
                <h3>🛞 Ganti Oli</h3>
                <p>Penggantian oli dan filter untuk menjaga kualitas mesin.</p>
            </div>

            <div class="card">
                <h3>⚡ Kelistrikan</h3>
                <p>Perbaikan sistem kelistrikan kendaraan dengan alat modern.</p>
            </div>

            <div class="card">
                <h3>🛠 Servis Rem</h3>
                <p>Pemeriksaan rem demi keamanan dan kenyamanan berkendara.</p>
            </div>

        </div>
    </section>

    <!-- FOOTER -->
     <footer class="footer">
        <div class="footer-brand">⚙ BengkelKu</div>
        <p>Servis kendaraan jadi lebih mudah dan praktis.</p>
        <div class="footer-links">
            <a href="#layanan">Layanan</a>
            <a href="#tentang">Tentang</a>
            <a href="login.php">Login</a>
        </div>
        <small>© 2026 BengkelKu</small>
    </footer>
</body>
</html>