<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['role'] != 'admin') {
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
    <title>Admin — BengkelKu</title>
    <link rel="stylesheet" href="admin.css">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-brand">⚙️ BengkelKu</div>
        <nav class="sidebar-nav">
            <a href="#" class="nav-item active">🏠 Dashboard</a>
            <a href="#" class="nav-item">👥 Data User</a>
            <a href="#" class="nav-item">🔧 Data Mekanik</a>
            <a href="pendaftaran.php" class="nav-item">📋 Pendaftaran</a>
            <a href="#" class="nav-item">📊 Laporan</a>
        </nav>
        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><?= strtoupper(substr($username, 0, 1)) ?></div>
                <div>
                    <div class="user-name"><?= htmlspecialchars($username) ?></div>
                    <div class="user-role">Administrator</div>
                </div>
            </div>
            <a href="logout.php" class="btn-logout">Logout</a>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main-content">
        <div class="topbar">
            <div>
                <h1>Dashboard Admin</h1>
                <p>Selamat datang, <strong><?= htmlspecialchars($username) ?></strong>!</p>
            </div>
            <div class="topbar-badge">ADMIN</div>
        </div>

        <!-- STAT CARDS -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <div class="stat-num">—</div>
                    <div class="stat-label">Total User</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🔧</div>
                <div class="stat-info">
                    <div class="stat-num">—</div>
                    <div class="stat-label">Total Mekanik</div>
                </div>
            </div>
            <div class="stat-card highlight">
                <div class="stat-icon">📋</div>
                <div class="stat-info">
                    <div class="stat-num">—</div>
                    <div class="stat-label">Antrian Service</div>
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

        <!-- CONTENT PLACEHOLDER -->
        <div class="content-card">
            <div class="card-header">
                <h2>Pendaftaran Terbaru</h2>
                <a href="pendaftaran.php" class="btn-sm">Lihat Semua →</a>
            </div>
            <div class="empty-state">
                <div class="empty-icon">📋</div>
                <p>Data akan ditampilkan di sini setelah query database ditambahkan.</p>
            </div>
        </div>
    </main>
</body>
</html>