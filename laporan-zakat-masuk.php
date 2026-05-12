<?php
include "koneksi.php";

/*
  Ambil data transaksi masuk + nama muzakki + jenis zakat
*/
$query = mysqli_query($conn, "
    SELECT 
        tm.id_transaksi,
        tm.tanggal_bayar,
        tm.jumlah,
        m.nama AS nama_muzakki,
        j.nama_zakat
    FROM transaksi_masuk tm
    JOIN muzakki m ON tm.id_muzakki = m.id_muzakki
    JOIN jenis_zakat j ON tm.id_jenis = j.id_jenis
    ORDER BY tm.tanggal_bayar ASC
");

// Ringkasan laporan
$total_dana = 0;
$total_transaksi = mysqli_num_rows($query);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zakat | Laporan Zakat Masuk</title>
    <meta name="description" content="3D Glassmorphism Dashboard Template by TemplateMo">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="templatemo-glass-admin-style.css">
</head>

<body>
    <div class="background"></div>
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="dashboard">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div class="logo">Z</div>
                <span class="logo-text">Zakat</span>
            </div>

            <ul class="nav-menu">
                <li class="nav-section">
                    <span class="nav-section-title">Main Menu</span>
                    <ul>
                        <li class="nav-item"><a href="index.php" class="nav-link">Dashboard</a></li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Master Data <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="muzakki.php" class="nav-link sub-link">Data Pemberi Zakat (Muzakki)</a></li>
                                <li><a href="mustahik.php" class="nav-link sub-link">Data Penerima Zakat (Mustahik)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a href="jeniszakat.php" class="nav-link">Jenis Zakat</a></li>
                        <li class="nav-item has-submenu">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Transaksi <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="transaksi-masuk.php" class="nav-link sub-link">Data Transaksi Masuk</a></li>
                                <li><a href="transaksi-keluar.php" class="nav-link sub-link">Data Penyaluran Zakat (Keluar)</a></li>
                            </ul>
                        </li>
                        <li class="nav-item has-submenu active">
                            <a href="javascript:void(0)" class="nav-link toggle-submenu">
                                Laporan <span class="submenu-arrow">▾</span>
                            </a>
                            <ul class="submenu">
                                <li><a href="laporan-muzakki.php" class="nav-link sub-link">Laporan Data Pemberi (Muzakki)</a></li>
                                <li><a href="laporan-zakat-masuk.php" class="nav-link sub-link active">Laporan Zakat Masuk</a></li>
                                <li><a href="laporan-penyaluran.php" class="nav-link sub-link">Laporan Penyaluran Zakat</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li class="nav-section">
                    <ul>
                        <li class="nav-item">
                            <a href="login.php" class="nav-link">
                                <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4" />
                                    <polyline points="16 17 21 12 16 7" />
                                    <line x1="21" y1="12" x2="9" y2="12" />
                                </svg>
                                Logout
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </aside>

        <main class="main-content">
            <nav class="navbar">
                <h1 class="page-title">Laporan Zakat Masuk</h1>
            </nav>

            <div class="content-wrapper">
                <div class="summary-grid mb-4">
                    <div class="glass-card stat-card">
                        <span class="stat-label">Total Transaksi</span>
                        <h2 class="stat-value"><?php echo $total_transaksi; ?></h2>
                    </div>
                </div>

                <div class="report-controls glass-card mb-4">
                    <div class="control-left">
                        <h3>Rekapitulasi Database Transaksi</h3>
                        <p>Periode: <?php echo date('F Y'); ?></p>
                    </div>
                    <div class="control-right">
                        <button class="btn-print-report" onclick="window.print()">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right: 8px;">
                                <polyline points="6 9 6 2 18 2 18 9"></polyline>
                                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                                <rect x="6" y="14" width="12" height="8"></rect>
                            </svg>
                            Download Laporan (PDF)
                        </button>
                    </div>
                </div>

                <section class="glass-card printable-area">
                    <div class="table-container">
                        <table class="glass-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>No. Transaksi</th>
                                    <th>Tanggal</th>
                                    <th>Nama Muzakki</th>
                                    <th>Jenis Zakat</th>
                                    <th>Jumlah Bayar</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($total_transaksi > 0): ?>
                                    <?php $no = 1; ?>
                                    <?php while ($row = mysqli_fetch_assoc($query)): ?>
                                        <?php $total_dana += $row['jumlah']; ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $row['id_transaksi']; ?></td>
                                            <td><?= date('d-m-Y', strtotime($row['tanggal_bayar'])); ?></td>
                                            <td><?= htmlspecialchars($row['nama_muzakki']); ?></td>
                                            <td><?= htmlspecialchars($row['nama_zakat']); ?></td>
                                            <td class="text-amount">
                                                Rp <?= number_format($row['jumlah'], 0, ',', '.'); ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" style="text-align:center;">Tidak ada data transaksi</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>

                            <tfoot>
    <tr class="table-total">
        <td colspan="5" style="text-align:right; padding-right: 20px;">
            <strong>TOTAL DANA ZAKAT</strong>
        </td>
        <td>
            <strong>Rp <?= number_format($total_dana, 0, ',', '.'); ?></strong>
        </td>
    </tr>
</tfoot>

                    </div>
                </section>
            </div>
        </main>
    </div>

    <style>
        /* ... (Semua CSS yang kamu miliki tetap di sini) ... */
        .content-wrapper {
            padding: 25px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .stat-card {
            padding: 20px;
            text-align: center;
        }

        .stat-label {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.6);
        }

        .stat-value {
            color: #fff;
            margin-top: 10px;
            font-size: 1.5rem;
        }

        .report-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 30px;
        }

        .btn-print-report {
            background: #4caf50;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            transition: 0.3s;
        }

        .btn-print-report:hover {
            transform: translateY(-2px);
            background: #45a049;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
        }

        .glass-table {
            width: 100%;
            border-collapse: collapse;
            color: #fff;
        }

        .glass-table th {
            background: rgba(255, 255, 255, 0.1);
            padding: 15px;
            text-align: left;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.8);
        }

        .glass-table td {
            padding: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            font-size: 14px;
        }

        .text-amount {
            color: #81c784;
            font-weight: 600;
        }

        .table-total {
            background: rgba(76, 175, 80, 0.1);
        }

        .table-total td {
            border-top: 2px solid #4caf50;
            color: #fff;
            font-size: 16px;
        }

        .has-submenu .submenu {
            list-style: none;
            padding-left: 15px;
            margin: 0;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease;
        }

        .sub-link {
            font-size: 14px;
            opacity: 0.85;
        }

        .submenu-arrow {
            margin-left: auto;
            transition: transform 0.3s ease;
        }

        .has-submenu.active .submenu {
            max-height: 200px;
        }

        .has-submenu.active .submenu-arrow {
            transform: rotate(180deg);
        }

        @media print {
            body {
                background: white !important;
            }

            .sidebar,
            .navbar,
            .btn-print-report,
            .summary-grid,
            .site-footer {
                display: none !important;
            }

            .printable-area {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                background: white !important;
                color: black !important;
                box-shadow: none !important;
                border: none !important;
            }

            .glass-table th {
                background: #eee !important;
                color: #000 !important;
                border: 1px solid #ddd;
            }

            .glass-table td {
                color: #000 !important;
                border: 1px solid #ddd;
            }

            .text-amount {
                color: #000 !important;
            }

            .table-total {
                background: #f9f9f9 !important;
            }

            .table-total td {
                color: #000 !important;
                border-top: 2px solid #000 !important;
            }
        }

        .mb-4 {
            margin-bottom: 2rem;
        }
    </style>

    <script>
        document.querySelectorAll('.toggle-submenu').forEach(menu => {
            menu.addEventListener('click', function() {
                this.parentElement.classList.toggle('active');
            });
        });
    </script>
    <script src="templatemo-glass-admin-script.js"></script>
</body>

</html>