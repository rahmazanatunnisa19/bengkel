<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit;
}
$username = $_SESSION['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — BengkelKu</title>
    <link rel="stylesheet" href="user.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="role-user has-topnav">
    <nav class="topnav">
        <div class="nav-brand">⚙️ BengkelKu</div>
        <div class="nav-right">
            <span class="nav-greeting">Halo, <strong><?= htmlspecialchars($username) ?></strong></span>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>

    <main class="container">
        <div class="hero-greeting">
            <h1>Selamat datang, <span><?= htmlspecialchars($username) ?>!</span></h1>
            <p>Apa yang ingin Anda lakukan hari ini?</p>
        </div>

        <div class="actions-grid">
            <a href="pendaftaran.php" class="action-card primary">
                <div class="action-icon">📋</div>
                <div class="action-info">
                    <h3>Booking Service</h3>
                    <p>Daftarkan kendaraan Anda untuk servis</p>
                </div>
                <div class="action-arrow">→</div>
            </a>
            <a href="#" class="action-card">
                <div class="action-icon">🕒</div>
                <div class="action-info">
                    <h3>Riwayat Service</h3>
                    <p>Lihat riwayat servis kendaraan Anda</p>
                </div>
                <div class="action-arrow">→</div>
            </a>
            <a href="#" class="action-card">
                <div class="action-icon">📍</div>
                <div class="action-info">
                    <h3>Status Antrian</h3>
                    <p>Pantau status antrian servis Anda</p>
                </div>
                <div class="action-arrow">→</div>
            </a>
        </div>

        <div class="info-card">
            <div class="info-icon">💡</div>
            <div>
                <h3>Tip Perawatan Kendaraan</h3>
                <p>Ganti oli mesin setiap 3.000–5.000 km untuk menjaga performa mesin tetap optimal.</p>
            </div>
        </div>
    </main>
</body>
</html>