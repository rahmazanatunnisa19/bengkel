<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'mekanik') {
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
    <title>Mekanik — BengkelKu</title>
    <link rel="stylesheet" href="mekanik.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body class="role-mekanik has-sidebar">
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">🔧 BengkelKu</div>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active">🏠 Dashboard</a>
            <a href="#" class="nav-item">📋 Antrian Service</a>
            <a href="#" class="nav-item">✅ Riwayat Selesai</a>
            <a href="#" class="nav-item">📝 Catatan</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($username, 0, 1)) ?></div>
                <div>
                    <div class="user-name"><?= htmlspecialchars($username) ?></div>
                    <div class="user-role">Mekanik</div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        <div class="topbar">
            <div>
                <h1>Dashboard Mekanik</h1>
                <p>Halo, <strong><?= htmlspecialchars($username) ?></strong>! Siap servis hari ini?</p>
            </div>
            <div class="topbar-badge">MEKANIK</div>
        </div>

        <!-- STATUS CARDS -->
        <div class="stats-grid">
            <div class="stat-card highlight">
                <div class="stat-icon">⏳</div>
                <div class="stat-info">
                    <div class="stat-num">—</div>
                    <div class="stat-label">Antrian Hari Ini</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🔧</div>
                <div class="stat-info">
                    <div class="stat-num">—</div>
                    <div class="stat-label">Sedang Dikerjakan</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">✅</div>
                <div class="stat-info">
                    <div class="stat-num">—</div>
                    <div class="stat-label">Selesai Hari Ini</div>
                </div>
            </div>
        </div>

        <!-- ANTRIAN SECTION -->
        <div class="content-card">
            <div class="card-header">
                <h2>🔔 Antrian Service</h2>
                <span class="badge-status">Live</span>
            </div>
            <div class="empty-state">
                <div class="empty-icon">🛠️</div>
                <p>Belum ada antrian service. Data akan muncul setelah query database ditambahkan.</p>
            </div>
        </div>
    </main>
</body>
</html>