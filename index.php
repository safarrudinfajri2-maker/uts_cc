<?php
session_start();
include "koneksi.php";

// CEK LOGIN
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Optional: set charset biar aman
mysqli_set_charset($conn, "utf8mb4");
/* =======================
   1. ZAKAT MASUK (TOTAL)
======================= */
$q_zakat_masuk = mysqli_query($conn, "SELECT SUM(jumlah) AS total_zakat_masuk FROM transaksi_masuk");
$data_zakat_masuk  = mysqli_fetch_assoc($q_zakat_masuk);
$total_zakat_masuk = $data_zakat_masuk['total_zakat_masuk'] ?? 0;

/* =======================
   2. PENYALURAN ZAKAT
======================= */
$q_penyaluran = mysqli_query($conn, "
    SELECT 
        SUM(nominal) AS total_penyaluran,
        COUNT(DISTINCT id_mustahik) AS total_mustahik
    FROM transaksi_keluar
");
$data_penyaluran  = mysqli_fetch_assoc($q_penyaluran);
$total_penyaluran = $data_penyaluran['total_penyaluran'] ?? 0;
$total_mustahik   = $data_penyaluran['total_mustahik'] ?? 0;

/* =======================
   3. DATA MUZAKKI (DENGAN FIX ERROR)
======================= */
// Cek apakah kolom created_at ada agar tidak error fatal
$check_col = mysqli_query($conn, "SHOW COLUMNS FROM muzakki LIKE 'created_at'");
$has_created_at = mysqli_num_rows($check_col) > 0;

if ($has_created_at) {
    $q_muzakki = mysqli_query($conn, "
        SELECT 
            COUNT(*) AS total_muzakki,
            SUM(DATE(created_at) = CURDATE()) AS muzakki_hari_ini
        FROM muzakki
    ");
} else {
    // Jika kolom tidak ada, set muzakki_hari_ini ke 0
    $q_muzakki = mysqli_query($conn, "SELECT COUNT(*) AS total_muzakki, 0 AS muzakki_hari_ini FROM muzakki");
}

$data_muzakki     = mysqli_fetch_assoc($q_muzakki);
$total_muzakki    = $data_muzakki['total_muzakki'] ?? 0;
$muzakki_hari_ini = $data_muzakki['muzakki_hari_ini'] ?? 0;

/* =======================
   4. TRANSAKSI MASUK TERBARU
======================= */
$q_transaksi_terbaru = mysqli_query($conn, "
    SELECT 
        tm.jumlah,
        tm.tanggal_bayar,
        m.nama AS nama_muzakki,
        j.nama_zakat
    FROM transaksi_masuk tm
    JOIN muzakki m ON tm.id_muzakki = m.id_muzakki
    JOIN jenis_zakat j ON tm.id_jenis = j.id_jenis
    ORDER BY tm.tanggal_bayar DESC, tm.id_transaksi DESC
    LIMIT 5
");

/* =======================
   5. DISTRIBUSI ASNAF
======================= */
$q_asnaf = mysqli_query($conn, "SELECT kategori, COUNT(*) AS total FROM mustahik GROUP BY kategori");
$asnaf = [];
while ($row = mysqli_fetch_assoc($q_asnaf)) {
    $asnaf[$row['kategori']] = $row['total'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
    <style>
        /* CSS INTERNAL UNTUK SUBMENU & LAYOUT */
        .has-submenu .submenu {
            list-style: none;
            padding-left: 15px;
            margin: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease;
        }
        .sub-link { font-size: 14px; opacity: 0.85; }
        .submenu-arrow { margin-left: auto; transition: transform 0.3s ease; }
        .has-submenu.active .submenu { max-height: 200px; }
        .has-submenu.active .submenu-arrow { transform: rotate(180deg); }
        
        .content-wrapper { padding: 20px; }
        .mb-4 { margin-bottom: 2rem; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 20px; }
        .stat-card { display: flex; align-items: center; padding: 25px; }
        .stat-icon { width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 24px; margin-right: 20px; background: rgba(255, 255, 255, 0.1); }
        .stat-icon.income { color: #81c784; border: 1px solid #81c784; }
        .stat-icon.outcome { color: #ff8a80; border: 1px solid #ff8a80; }
        .stat-icon.users { color: #64b5f6; border: 1px solid #64b5f6; }
        .stat-label { font-size: 14px; color: rgba(255, 255, 255, 0.6); }
        .stat-value { font-size: 22px; color: #fff; margin: 5px 0; }
        .stat-trend { font-size: 12px; color: rgba(255, 255, 255, 0.4); }
        .stat-trend.positive { color: #81c784; }
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; }
        @media (max-width: 992px) { .dashboard-grid { grid-template-columns: 1fr; } }
        .card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .card-header h3 { font-size: 18px; color: #fff; }
        .btn-link { color: #64b5f6; text-decoration: none; font-size: 14px; }
        .glass-table { width: 100%; border-collapse: collapse; color: #fff; }
        .glass-table th { text-align: left; padding: 12px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); font-size: 14px; color: rgba(255, 255, 255, 0.6); }
        .glass-table td { padding: 12px; border-bottom: 1px solid rgba(255, 255, 255, 0.05); font-size: 14px; }
        .text-success { color: #81c784; font-weight: 600; }
        .distribution-list { list-style: none; padding: 0; }
        .distribution-list li { margin-bottom: 20px; }
        .asnaf-name { display: block; font-size: 14px; color: #fff; margin-bottom: 8px; }
        .progress-bar { height: 8px; background: rgba(255, 255, 255, 0.1); border-radius: 4px; overflow: hidden; display: inline-block; width: calc(100% - 40px); }
        .progress { height: 100%; background: #64b5f6; border-radius: 4px; }
        .asnaf-percent { font-size: 12px; color: rgba(255, 255, 255, 0.6); margin-left: 10px; }
    </style>
</head>

<body>
    <div class="background"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="dashboard">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">Z</div>
                <span class="logo-text">Zakat</span>
            </div>

            <ul class="nav-menu">
                <li class="nav-section">
                    <span class="nav-section-title">Main Menu</span>
                    <ul>
                        <li class="nav-item"><a href="index.php" class="nav-link active">Dashboard</a></li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Master Data <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="muzakki.php" class="nav-link sub-link">Data Muzakki</a></li>
                                <li><a href="mustahik.php" class="nav-link sub-link">Data Mustahik</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a href="jeniszakat.php" class="nav-link">Jenis Zakat</a></li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Transaksi <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="transaksi-masuk.php" class="nav-link sub-link">Zakat Masuk</a></li>
                                <li><a href="transaksi-keluar.php" class="nav-link sub-link">Penyaluran</a></li>
                            </ul>
                        </li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Laporan <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="laporan-muzakki.php" class="nav-link sub-link">Lap. Muzakki</a></li>
                                <li><a href="laporan-zakat-masuk.php" class="nav-link sub-link">Lap. Zakat Masuk</a></li>
                                <li><a href="laporan-penyaluran.php" class="nav-link sub-link">Lap. Penyaluran</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a href="login.php" class="nav-link">Logout</a>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <nav class="navbar">
                <h1 class="page-title">Dashboard Overview</h1>
                <div class="navbar-right">
                    <span class="user-greeting">Halo, <strong>Admin Zakat</strong></span>
                </div>
            </nav>

            <div class="content-wrapper">
                <!-- Statistik Atas -->
                <div class="stats-grid mb-4">
                    <div class="glass-card stat-card">
                        <div class="stat-icon income">↓</div>
                        <div class="stat-details">
                            <span class="stat-label">Total Zakat Masuk</span>
                            <h2 class="stat-value">Rp <?= number_format($total_zakat_masuk, 0, ',', '.'); ?></h2>
                            <span class="stat-trend positive">Realtime database</span>
                        </div>
                    </div>

                    <div class="glass-card stat-card">
                        <div class="stat-icon outcome">↑</div>
                        <div class="stat-details">
                            <span class="stat-label">Total Penyaluran</span>
                            <h2 class="stat-value">Rp <?= number_format($total_penyaluran, 0, ',', '.'); ?></h2>
                            <span class="stat-trend"><?= $total_mustahik; ?> Mustahik terbantu</span>
                        </div>
                    </div>

                    <div class="glass-card stat-card">
                        <div class="stat-icon users">👤</div>
                        <div class="stat-details">
                            <span class="stat-label">Total Muzakki</span>
                            <h2 class="stat-value"><?= $total_muzakki; ?></h2>
                            <span class="stat-trend positive"><?= $muzakki_hari_ini; ?> pendaftar hari ini</span>
                        </div>
                    </div>
                </div>

                <div class="dashboard-grid">
                    <!-- Tabel Transaksi -->
                    <div class="glass-card">
                        <div class="card-header">
                            <h3>Transaksi Masuk Terbaru</h3>
                            <a href="transaksi-masuk.php" class="btn-link">Lihat Semua</a>
                        </div>
                        <div class="table-container">
                            <table class="glass-table">
                                <thead>
                                    <tr>
                                        <th>Muzakki</th>
                                        <th>Jenis Zakat</th>
                                        <th>Tanggal</th>
                                        <th>Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($q_transaksi_terbaru) > 0): ?>
                                        <?php while ($row = mysqli_fetch_assoc($q_transaksi_terbaru)): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($row['nama_muzakki']); ?></td>
                                                <td><?= htmlspecialchars($row['nama_zakat']); ?></td>
                                                <td><?= date('d M Y', strtotime($row['tanggal_bayar'])); ?></td>
                                                <td class="text-success">Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?></td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" style="text-align:center;">Belum ada data</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Distribusi Asnaf -->
                    <div class="glass-card">
                        <div class="card-header">
                            <h3>Distribusi Asnaf</h3>
                        </div>
                        <ul class="distribution-list">
                            <?php if ($total_mustahik > 0): ?>
                                <?php foreach ($asnaf as $kategori => $jumlah): 
                                    $persen = round(($jumlah / $total_mustahik) * 100);
                                ?>
                                    <li>
                                        <span class="asnaf-name"><?= htmlspecialchars($kategori); ?></span>
                                        <div class="progress-bar">
                                            <div class="progress" style="width: <?= $persen; ?>%;"></div>
                                        </div>
                                        <span class="asnaf-percent"><?= $persen; ?>%</span>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li style="text-align:center; opacity:0.7;">Belum ada data mustahik</li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <footer class="site-footer">
        <p>Copyright © 2026 Zakat.</p>
    </footer>

    <script>
        // Toggle Submenu
        document.querySelectorAll('.toggle-submenu').forEach(menu => {
            menu.addEventListener('click', function() {
                this.parentElement.classList.toggle('active');
            });
        });
    </script>
    <script src="templatemo-glass-admin-script.js"></script>
</body>
</html>